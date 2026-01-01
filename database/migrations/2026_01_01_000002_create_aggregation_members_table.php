<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('aggregation_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aggregation_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('invited_by_tenant_id')->nullable();
            $table->string('status')->default('pending'); // pending, accepted, rejected, left, removed, expired
            $table->string('role')->default('member'); // admin, member, readonly
            $table->json('permissions')->nullable();
            $table->timestamp('invited_at')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('joined_at')->nullable();
            $table->timestamp('left_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->text('invitation_message')->nullable();
            $table->text('response_message')->nullable();
            $table->text('leave_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->unique(['aggregation_id', 'tenant_id']);
            $table->index('tenant_id');
            $table->index(['status', 'tenant_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aggregation_members');
    }
};
