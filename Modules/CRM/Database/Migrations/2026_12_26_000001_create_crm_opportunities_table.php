<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_opportunities', function (Blueprint $table): void {
            $table->id();
            $table->string('scope_key', 64)->default('default');
            // lead_id và customer_id dùng unsignedBigInteger + index;
            // khóa ngoại cứng sẽ bổ sung sau khi bảng crm_leads (A) và nguồn khách gốc được chốt/gộp.
            $table->unsignedBigInteger('lead_id')->nullable();
            $table->unsignedBigInteger('customer_id');
            $table->foreignId('owner_id')->constrained('users')->restrictOnDelete();
            $table->string('team_id', 64)->nullable();

            $table->string('title', 200);
            $table->text('demand')->nullable();
            // Không dùng ENUM để tương thích MySQL 8.0, PostgreSQL 15 và SQL Server 2022.
            $table->string('stage', 32)->default('discovery');
            // Giá trị dự kiến trên Pipeline (dùng decimal, không ghi nhận là doanh thu).
            $table->decimal('expected_value', 15, 2)->default(0);
            $table->string('currency', 10)->default('VND');
            $table->unsignedSmallInteger('probability')->default(0);
            $table->date('expected_close_date')->nullable();
            $table->string('next_step', 255)->nullable();
            $table->text('outcome_reason')->nullable();

            // Khóa chống chuyển đổi lặp (CRM-AC-02); luôn bắt buộc chuỗi duy nhất để an toàn cả trên SQL Server.
            $table->string('conversion_request_key', 64);
            // Phiên bản khóa lạc quan chống ghi đè đồng thời 409 (CRM-AC-03).
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();

            $table->unique(['scope_key', 'conversion_request_key'], 'crm_opp_scope_conv_key_uq');
            $table->index(['scope_key', 'owner_id', 'stage'], 'crm_opp_scope_owner_stage_idx');
            $table->index(['scope_key', 'team_id', 'stage'], 'crm_opp_scope_team_stage_idx');
            $table->index('customer_id', 'crm_opp_customer_idx');
            $table->index('lead_id', 'crm_opp_lead_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_opportunities');
    }
};
