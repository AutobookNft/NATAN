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
        Schema::create('aggregations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('project_code'); // 'NATAN_LOC', 'NATAN_COMPANY'
            $table->unsignedBigInteger('created_by_tenant_id');
            $table->string('status')->default('active'); // active, inactive, archived
            $table->json('settings')->nullable();
            $table->boolean('share_documents')->default(true);
            $table->boolean('share_analytics')->default(false);
            $table->boolean('share_templates')->default(false);
            $table->boolean('members_can_invite')->default(false);
            $table->unsignedInteger('max_members')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['project_code', 'status']);
            $table->index('created_by_tenant_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aggregations');
    }
};
