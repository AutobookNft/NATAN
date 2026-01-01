<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommunicationChannel extends Model
{
    use HasFactory;

    protected $fillable = [
        'aggregation_id',
        'type',
        'name',
        'status',
        'participants',
        'created_by_tenant_id',
        'metadata',
    ];

    protected $casts = [
        'participants' => 'array',
        'metadata' => 'array',
    ];

    // ==========================================
    // CONSTANTS
    // ==========================================

    public const TYPE_DIRECT = 'direct';
    public const TYPE_GROUP = 'group';
    public const TYPE_BROADCAST = 'broadcast';

    public const STATUS_PENDING = 'pending';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_CLOSED = 'closed';

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    public function aggregation(): BelongsTo
    {
        return $this->belongsTo(Aggregation::class);
    }

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeForTenant($query, string $tenantId)
    {
        return $query->whereJsonContains('participants', $tenantId);
    }

    // ==========================================
    // HELPERS
    // ==========================================

    public function hasParticipant(string $tenantId): bool
    {
        return in_array($tenantId, $this->participants ?? []);
    }

    public function addParticipant(string $tenantId): void
    {
        $participants = $this->participants ?? [];
        if (!in_array($tenantId, $participants)) {
            $participants[] = $tenantId;
            $this->update(['participants' => $participants]);
        }
    }

    public function removeParticipant(string $tenantId): void
    {
        $participants = array_filter($this->participants ?? [], fn($id) => $id !== $tenantId);
        $this->update(['participants' => array_values($participants)]);
    }
}
