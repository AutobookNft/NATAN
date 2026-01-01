<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ConnectionRequest;
use App\Models\Aggregation;
use App\Models\AggregationMember;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConnectionController extends Controller
{
    /**
     * List connection requests for a tenant
     * 
     * GET /api/connections?tenant_id=xxx&direction=incoming|outgoing|all
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'tenant_id' => 'required|string',
            'direction' => 'nullable|string|in:incoming,outgoing,all',
            'status' => 'nullable|string|in:pending,accepted,rejected',
        ]);

        $query = ConnectionRequest::forTenant($request->tenant_id);

        if ($request->direction === 'incoming') {
            $query = ConnectionRequest::incoming($request->tenant_id);
        } elseif ($request->direction === 'outgoing') {
            $query = ConnectionRequest::outgoing($request->tenant_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $requests = $query->orderByDesc('created_at')->get();

        return response()->json([
            'success' => true,
            'data' => $requests,
        ]);
    }

    /**
     * Create a connection request
     * 
     * POST /api/connections
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'from_tenant_id' => 'required|string',
            'from_tenant_name' => 'required|string',
            'to_tenant_id' => 'required|string',
            'to_tenant_name' => 'required|string',
            'project_code' => 'required|string',
            'message' => 'nullable|string|max:1000',
            'requester_user_id' => 'required|integer',
        ]);

        // Check if already exists
        $existing = ConnectionRequest::where('from_tenant_id', $request->from_tenant_id)
            ->where('to_tenant_id', $request->to_tenant_id)
            ->where('project_code', $request->project_code)
            ->pending()
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Richiesta già in attesa',
            ], 409);
        }

        $connectionRequest = ConnectionRequest::create($request->only([
            'from_tenant_id',
            'from_tenant_name',
            'to_tenant_id',
            'to_tenant_name',
            'project_code',
            'message',
            'requester_user_id',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Richiesta di connessione inviata',
            'data' => $connectionRequest,
        ], 201);
    }

    /**
     * Accept a connection request
     * 
     * POST /api/connections/{id}/accept
     */
    public function accept(Request $request, ConnectionRequest $connection): JsonResponse
    {
        $request->validate([
            'responder_user_id' => 'required|integer',
            'aggregation_id' => 'nullable|integer|exists:aggregations,id',
        ]);

        if (!$connection->isPending()) {
            return response()->json([
                'success' => false,
                'message' => 'Richiesta già elaborata',
            ], 409);
        }

        $connection->accept($request->responder_user_id);

        // If aggregation_id provided, add both tenants to it
        if ($request->aggregation_id) {
            $aggregation = Aggregation::find($request->aggregation_id);
            
            if (!$aggregation->hasTenant($connection->from_tenant_id)) {
                $aggregation->addTenant(
                    $connection->from_tenant_id,
                    $connection->from_tenant_name,
                    $connection->project_code
                );
            }
            
            if (!$aggregation->hasTenant($connection->to_tenant_id)) {
                $aggregation->addTenant(
                    $connection->to_tenant_id,
                    $connection->to_tenant_name,
                    $connection->project_code
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Connessione accettata',
            'data' => $connection->fresh(),
        ]);
    }

    /**
     * Reject a connection request
     * 
     * POST /api/connections/{id}/reject
     */
    public function reject(Request $request, ConnectionRequest $connection): JsonResponse
    {
        $request->validate([
            'responder_user_id' => 'required|integer',
        ]);

        if (!$connection->isPending()) {
            return response()->json([
                'success' => false,
                'message' => 'Richiesta già elaborata',
            ], 409);
        }

        $connection->reject($request->responder_user_id);

        return response()->json([
            'success' => true,
            'message' => 'Connessione rifiutata',
        ]);
    }
}
