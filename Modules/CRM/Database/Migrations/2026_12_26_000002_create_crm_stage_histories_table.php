<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_stage_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('opportunity_id')
                ->constrained('crm_opportunities')
                ->restrictOnDelete();
            $table->string('from_stage', 32)->nullable();
            $table->string('to_stage', 32);
            $table->foreignId('actor_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->text('reason')->nullable();
            $table->unsignedInteger('source_version');
            $table->timestamp('changed_at');
            $table->timestamps();

            $table->index(['opportunity_id', 'changed_at'], 'crm_stage_hist_opp_time_idx');
            $table->index('actor_id', 'crm_stage_hist_actor_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_stage_histories');
    }
};
