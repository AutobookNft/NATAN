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
        Schema::create('connection_requests', function (Blueprint $table) {
            $table->id();
            $table->string('from_tenant_id');
            $table->string('from_tenant_name');
            $table->string('to_tenant_id');
            $table->string('to_tenant_name');
            $table->string('project_code');
            $table->string('status')->default('pending'); // 'pending', 'accepted', 'rejected'
            $table->text('message')->nullable();
            $table->unsignedBigInteger('requester_user_id');
            $table->unsignedBigInteger('responder_user_id')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
            
            $table->index(['from_tenant_id', 'status']);
            $table->index(['to_tenant_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('connection_requests');
    }
};
