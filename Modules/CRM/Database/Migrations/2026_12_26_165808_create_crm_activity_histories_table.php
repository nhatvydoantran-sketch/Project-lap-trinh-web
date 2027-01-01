<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_activity_histories', function (Blueprint $table) {

            // 1. Khóa chính
            $table->id();

            // 2. Hoạt động liên quan
            $table->foreignId('activity_id');

            // 3. Loại hành động
            $table->string('event', 32);

            // 4. Người thực hiện thao tác
            $table->foreignId('actor_id');

            // 5. Trạng thái trước và sau
            $table->string('old_status', 24)->nullable();
            $table->string('new_status', 24);

            // 6. Người phụ trách trước và sau khi chuyển giao
            $table->foreignId('from_user_id')->nullable();
            $table->foreignId('to_user_id')->nullable();

            // 7. Lý do thay đổi
            $table->text('reason')->nullable();

            // 8. Phiên bản hoạt động
            $table->unsignedInteger('activity_version');

            // 9. Thời điểm xảy ra sự kiện
            $table->dateTime('occurred_at');

            // 10. Thời điểm lưu lịch sử
            $table->timestamp('created_at')->useCurrent();

            // Khóa ngoại liên kết hoạt động
            $table->foreign('activity_id', 'crm_hist_activity_fk')
                ->references('id')
                ->on('crm_activities')
                ->onDelete('no action');

            // Khóa ngoại người thao tác
            $table->foreign('actor_id', 'crm_hist_actor_fk')
                ->references('id')
                ->on('users')
                ->onDelete('no action');

            // Người phụ trách cũ
            $table->foreign('from_user_id', 'crm_hist_from_fk')
                ->references('id')
                ->on('users')
                ->onDelete('no action');

            // Người phụ trách mới
            $table->foreign('to_user_id', 'crm_hist_to_fk')
                ->references('id')
                ->on('users')
                ->onDelete('no action');

            // Chỉ mục tra cứu lịch sử hoạt động
            $table->index(
                ['activity_id', 'occurred_at'],
                'crm_hist_activity_time_idx'
            );

            // Chỉ mục tra cứu theo người thao tác
            $table->index(
                ['actor_id', 'occurred_at'],
                'crm_hist_actor_time_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_activity_histories');
    }
};