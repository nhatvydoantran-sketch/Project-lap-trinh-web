<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_activity_reminders', function (Blueprint $table) {

            // 1. Khóa chính
            $table->id();

            // 2. Hoạt động cần nhắc
            $table->foreignId('activity_id');

            // 3. Người nhận thông báo
            $table->foreignId('recipient_id');

            // 4. Thời gian nhắc việc
            $table->dateTime('remind_at');

            // 5. Kênh gửi thông báo
            $table->string('channel', 32)
                ->default('in_app');

            // 6. Trạng thái nhắc việc
            $table->string('status', 24)
                ->default('pending');

            // 7. Thời gian gửi thành công
            $table->dateTime('sent_at')
                ->nullable();

            // 8. Số lần thử gửi
            $table->unsignedInteger('attempts')
                ->default(0);

            // 9. Mã chống tạo trùng lời nhắc
            $table->string('dedupe_key', 128);

            // 10. Nội dung lỗi gần nhất
            $table->text('last_error')
                ->nullable();

            // 11. Thời gian tạo và cập nhật
            $table->timestamps();

            // Khóa ngoại liên kết hoạt động
            $table->foreign(
                'activity_id',
                'crm_rem_activity_fk'
            )
                ->references('id')
                ->on('crm_activities')
                ->onDelete('no action');

            // Khóa ngoại liên kết người nhận
            $table->foreign(
                'recipient_id',
                'crm_rem_recipient_fk'
            )
                ->references('id')
                ->on('users')
                ->onDelete('no action');

            // Ràng buộc chống trùng
            $table->unique(
                'dedupe_key',
                'crm_rem_dedupe_uq'
            );

            // Chỉ mục tìm lời nhắc đến hạn
            $table->index(
                ['status', 'remind_at'],
                'crm_rem_status_time_idx'
            );

            // Chỉ mục tìm lời nhắc theo người nhận
            $table->index(
                ['recipient_id', 'status', 'remind_at'],
                'crm_rem_recipient_idx'
            );

            // Chỉ mục tìm lời nhắc theo hoạt động
            $table->index(
                ['activity_id', 'remind_at'],
                'crm_rem_activity_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_activity_reminders');
    }
};