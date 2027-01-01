<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_activities', function (Blueprint $table) {

            // 1. Khóa chính
            $table->id();

            // 2. Phạm vi dữ liệu - chờ nhóm thống nhất khóa chung
            $table->unsignedBigInteger('scope_id');
            $table->unsignedBigInteger('team_id');

            // 3. Liên kết khách hàng và cơ hội
            $table->unsignedBigInteger('customer_id');

            $table->unsignedBigInteger('opportunity_id')
                ->nullable();

            // 4. Người thực hiện và người tạo
            $table->foreignId('assignee_id');
            $table->foreignId('created_by');

            // 5. Thông tin hoạt động
            $table->string('type', 32);
            $table->text('objective');

            // 6. Thời gian thực hiện
            $table->dateTime('start_at');
            $table->dateTime('due_at');

            $table->string('timezone', 64)
                ->default('Asia/Ho_Chi_Minh');

            // 7. Ghi chú riêng tư
            $table->text('private_note')
                ->nullable();

            // 8. Trạng thái và kết quả
            $table->string('status', 24)
                ->default('scheduled');

            $table->text('result')
                ->nullable();

            // 9. Liên kết hoạt động trước đó
            $table->foreignId('previous_activity_id')
                ->nullable();

            // 10. Chống tạo trùng
            $table->string('request_id', 64);

            // 11. Kiểm soát phiên bản
            $table->unsignedInteger('version')
                ->default(1);

            // 12. Thời gian tạo và cập nhật
            $table->timestamps();

            // Khóa ngoại người thực hiện
            $table->foreign('assignee_id', 'crm_act_assignee_fk')
                ->references('id')
                ->on('users')
                ->onDelete('no action');

            // Khóa ngoại người tạo
            $table->foreign('created_by', 'crm_act_creator_fk')
                ->references('id')
                ->on('users')
                ->onDelete('no action');

            // Khóa ngoại tự tham chiếu
            $table->foreign(
                'previous_activity_id',
                'crm_act_previous_fk'
            )
                ->references('id')
                ->on('crm_activities')
                ->onDelete('no action');

            // Ràng buộc chống trùng
            $table->unique(
                'request_id',
                'crm_act_request_uq'
            );

            // Chỉ mục hỗ trợ tìm kiếm
            $table->index(
                ['scope_id', 'assignee_id', 'status', 'due_at'],
                'crm_act_schedule_idx'
            );

            $table->index(
                ['scope_id', 'customer_id'],
                'crm_act_customer_idx'
            );

            $table->index(
                'opportunity_id',
                'crm_act_opportunity_idx'
            );

            $table->index(
                ['scope_id', 'team_id'],
                'crm_act_team_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_activities');
    }
};