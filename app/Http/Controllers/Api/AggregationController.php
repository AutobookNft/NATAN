<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aggregation;
use App\Models\AggregationMember;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AggregationController extends Controller
{
    /**
     * List aggregations for a project
     * 
     * GET /api/aggregations?project_code=NATAN_LOC
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'project_code' => 'required|string',
            'type' => 'nullable|string',
        ]);

        $query = Aggregation::forProject($request->project_code)
            ->with('activeMembers');

        if ($request->type) {
            $query->ofType($request->type);
        }

        $aggregations = $query->get();

        return response()->json([
            'success' => true,
            'data' => $aggregations,
        ]);
    }

    /**
     * Get aggregations for a specific tenant
     * 
     * GET /api/aggregations/tenant/{tenantId}?project_code=NATAN_LOC
     */
    public function forTenant(Request $request, string $tenantId): JsonResponse
    {
        $request->validate([
            'project_code' => 'required|string',
        ]);

        $aggregationIds = AggregationMember::forTenant($tenantId)
            ->forProject($request->project_code)
            ->active()
            ->pluck('aggregation_id');

        $aggregations = Aggregation::whereIn('id', $aggregationIds)
            ->with('activeMembers')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $aggregations,
        ]);
    }

    /**
     * Create a new aggregation
     * 
     * POST /api/aggregations
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:region,company,custom',
            'project_code' => 'required|string',
            'is_default' => 'nullable|boolean',
            'created_by_type' => 'required|string|in:staff,tenant_admin',
            'created_by_user_id' => 'required|integer',
            'metadata' => 'nullable|array',
        ]);

        $aggregation = Aggregation::create($request->only([
            'name',
            'type',
            'project_code',
            'is_default',
            'created_by_type',
            'created_by_user_id',
            'metadata',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Aggregazione creata',
            'data' => $aggregation,
        ], 201);
    }

    /**
     * Get a single aggregation
     * 
     * GET /api/aggregations/{id}
     */
    public function show(Aggregation $aggregation): JsonResponse
    {
        $aggregation->load('activeMembers');

        return response()->json([
            'success' => true,
            'data' => $aggregation,
        ]);
    }

    /**
     * Update an aggregation
     * 
     * PUT /api/aggregations/{id}
     */
    public function update(Request $request, Aggregation $aggregation): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'metadata' => 'nullable|array',
        ]);

        $aggregation->update($request->only(['name', 'metadata']));

        return response()->json([
            'success' => true,
            'message' => 'Aggregazione aggiornata',
            'data' => $aggregation,
        ]);
    }

    /**
     * Delete an aggregation
     * 
     * DELETE /api/aggregations/{id}
     */
    public function destroy(Aggregation $aggregation): JsonResponse
    {
        $aggregation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Aggregazione eliminata',
        ]);
    }

    /**
     * Add a tenant to an aggregation
     * 
     * POST /api/aggregations/{id}/members
     */
    public function addMember(Request $request, Aggregation $aggregation): JsonResponse
    {
        $request->validate([
            'tenant_id' => 'required|string',
            'tenant_name' => 'required|string',
            'project_code' => 'required|string',
            'role' => 'nullable|string|in:owner,admin,member',
        ]);

        if ($aggregation->hasTenant($request->tenant_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Tenant già presente nell\'aggregazione',
            ], 409);
        }

        $member = $aggregation->addTenant(
            $request->tenant_id,
            $request->tenant_name,
            $request->project_code,
            $request->role ?? 'member'
        );

        return response()->json([
            'success' => true,
            'message' => 'Membro aggiunto',
            'data' => $member,
        ], 201);
    }

    /**
     * Remove a tenant from an aggregation
     * 
     * DELETE /api/aggregations/{id}/members/{tenantId}
     */
    public function removeMember(Aggregation $aggregation, string $tenantId): JsonResponse
    {
        $deleted = $aggregation->members()
            ->where('tenant_id', $tenantId)
            ->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Tenant non trovato nell\'aggregazione',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Membro rimosso',
        ]);
    }
}
