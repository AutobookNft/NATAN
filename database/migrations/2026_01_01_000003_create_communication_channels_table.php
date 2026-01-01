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
        Schema::create('communication_channels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aggregation_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('type'); // 'direct', 'group', 'broadcast'
            $table->string('name')->nullable();
            $table->string('status')->default('active'); // 'pending', 'active', 'closed'
            $table->json('participants'); // Array of tenant_ids
            $table->string('created_by_tenant_id');
            $table->json('metadata')->nullable();
            $table->timestamps();
            
            $table->index('aggregation_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('communication_channels');
    }
};
