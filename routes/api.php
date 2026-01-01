<?php

use App\Http\Controllers\Api\AggregationController;
use App\Http\Controllers\Api\ConnectionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| NATAN Federation API Routes
|--------------------------------------------------------------------------
|
| Routes for the NATAN Federation Layer.
| These endpoints are consumed by NATAN_LOC, NATAN_COMPANY, and other
| NATAN_* projects to manage cross-tenant aggregations and communications.
|
*/

// ==========================================
// AGGREGATIONS
// ==========================================

Route::prefix('aggregations')->group(function () {
    // List all aggregations for a project
    Route::get('/', [AggregationController::class, 'index']);
    
    // Get aggregations for a specific tenant
    Route::get('/tenant/{tenantId}', [AggregationController::class, 'forTenant']);
    
    // CRUD
    Route::post('/', [AggregationController::class, 'store']);
    Route::get('/{aggregation}', [AggregationController::class, 'show']);
    Route::put('/{aggregation}', [AggregationController::class, 'update']);
    Route::delete('/{aggregation}', [AggregationController::class, 'destroy']);
    
    // Membership
    Route::post('/{aggregation}/members', [AggregationController::class, 'addMember']);
    Route::delete('/{aggregation}/members/{tenantId}', [AggregationController::class, 'removeMember']);
});

// ==========================================
// CONNECTION REQUESTS
// ==========================================

Route::prefix('connections')->group(function () {
    // List connection requests
    Route::get('/', [ConnectionController::class, 'index']);
    
    // Create connection request
    Route::post('/', [ConnectionController::class, 'store']);
    
    // Accept/Reject
    Route::post('/{connection}/accept', [ConnectionController::class, 'accept']);
    Route::post('/{connection}/reject', [ConnectionController::class, 'reject']);
});

// ==========================================
// HEALTH CHECK
// ==========================================

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'service' => 'NATAN Federation Layer',
        'timestamp' => now()->toIso8601String(),
    ]);
});
