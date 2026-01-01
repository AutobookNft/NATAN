<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConnectionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_tenant_id',
        'from_tenant_name',
        'to_tenant_id',
        'to_tenant_name',
        'project_code',
        'status',
        'message',
        'requester_user_id',
        'responder_user_id',
        'responded_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    // ==========================================
    // CONSTANTS
    // ==========================================

    public const STATUS_PENDING = 'pending';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeForTenant($query, string $tenantId)
    {
        return $query->where(function ($q) use ($tenantId) {
            $q->where('from_tenant_id', $tenantId)
              ->orWhere('to_tenant_id', $tenantId);
        });
    }

    public function scopeIncoming($query, string $tenantId)
    {
        return $query->where('to_tenant_id', $tenantId);
    }

    public function scopeOutgoing($query, string $tenantId)
    {
        return $query->where('from_tenant_id', $tenantId);
    }

    // ==========================================
    // HELPERS
    // ==========================================

    public function accept(int $responderUserId): void
    {
        $this->update([
            'status' => self::STATUS_ACCEPTED,
            'responder_user_id' => $responderUserId,
            'responded_at' => now(),
        ]);
    }

    public function reject(int $responderUserId): void
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
            'responder_user_id' => $responderUserId,
            'responded_at' => now(),
        ]);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isAccepted(): bool
    {
        return $this->status === self::STATUS_ACCEPTED;
    }
}
