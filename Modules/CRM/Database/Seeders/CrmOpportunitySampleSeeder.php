<?php

namespace Modules\CRM\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\CRM\Models\Opportunity;
use Modules\CRM\Models\StageHistory;
use RuntimeException;

/**
 * Seeder dữ liệu mẫu cho bước B02 (chỉ chạy ở local/testing, chạy lại không nhân đôi).
 * Cung cấp customer_id & opportunity_id mẫu để Vy (C) thử đặt lịch và bàn giao Sales.
 */
final class CrmOpportunitySampleSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('CrmOpportunitySampleSeeder chỉ được chạy trong môi trường local hoặc testing.');
        }

        $owner = User::where('email', 'crm.lab.sales@erp.test')->first()
            ?? User::where('email', 'sv.crm.01@erp.test')->first()
            ?? User::query()->orderBy('id')->first();

        if (! $owner) {
            throw new RuntimeException('Chưa có tài khoản User mẫu. Hãy chạy php artisan examples:seed-students trước.');
        }

        $samples = [
            [
                'key' => 'SEED-CRM-OPP-001',
                'data' => [
                    'lead_id' => 101,
                    'customer_id' => 501,
                    'owner_id' => $owner->id,
                    'team_id' => 'team-sales-a',
                    'title' => 'Mua 10 máy in văn phòng — Cty TNHH Sao Việt',
                    'demand' => 'Cần mua 10 máy in laser đen trắng, giao trong tháng 1/2026.',
                    'stage' => Opportunity::STAGE_PROPOSAL,
                    'expected_value' => '50000000.00',
                    'currency' => 'VND',
                    'probability' => 65,
                    'expected_close_date' => '2026-01-15',
                    'next_step' => 'Họp demo cấu hình máy in và gửi báo giá sơ bộ',
                    'outcome_reason' => null,
                    'version' => 2,
                ],
                'histories' => [
                    [
                        'from_stage' => null,
                        'to_stage' => Opportunity::STAGE_DISCOVERY,
                        'reason' => 'Chuyển đổi từ Lead #101 (nguồn website WEB-001)',
                        'source_version' => 1,
                        'changed_at' => now()->subDays(2),
                    ],
                    [
                        'from_stage' => Opportunity::STAGE_DISCOVERY,
                        'to_stage' => Opportunity::STAGE_PROPOSAL,
                        'reason' => 'Đã xác minh ngân sách 50 triệu và gửi đề xuất cấu hình 10 máy in',
                        'source_version' => 2,
                        'changed_at' => now()->subDay(),
                    ],
                ],
            ],
            [
                'key' => 'SEED-CRM-OPP-002',
                'data' => [
                    'lead_id' => 102,
                    'customer_id' => 502,
                    'owner_id' => $owner->id,
                    'team_id' => 'team-sales-a',
                    'title' => 'Cung cấp 8 máy chiếu phòng họp — Cty Alpha',
                    'demand' => 'Trang bị 8 máy chiếu độ sáng cao cho chi nhánh mới.',
                    'stage' => Opportunity::STAGE_DISCOVERY,
                    'expected_value' => '80000000.00',
                    'currency' => 'VND',
                    'probability' => 30,
                    'expected_close_date' => '2026-01-25',
                    'next_step' => 'Khảo sát kích thước phòng họp',
                    'outcome_reason' => null,
                    'version' => 1,
                ],
                'histories' => [
                    [
                        'from_stage' => null,
                        'to_stage' => Opportunity::STAGE_DISCOVERY,
                        'reason' => 'Khởi tạo cơ hội mẫu sau đánh giá Lead #102',
                        'source_version' => 1,
                        'changed_at' => now()->subHours(12),
                    ],
                ],
            ],
            [
                'key' => 'SEED-CRM-OPP-003',
                'data' => [
                    'lead_id' => 103,
                    'customer_id' => 503,
                    'owner_id' => $owner->id,
                    'team_id' => 'team-sales-a',
                    'title' => 'Bản quyền phần mềm Cloud 1 năm — Global Tech',
                    'demand' => 'Triển khai 100 tài khoản Cloud cho văn phòng khu vực.',
                    'stage' => Opportunity::STAGE_NEGOTIATION,
                    'expected_value' => '12000.00',
                    'currency' => 'USD',
                    'probability' => 75,
                    'expected_close_date' => '2026-01-30',
                    'next_step' => 'Thương lượng điều khoản bảo hành và tiến độ thanh toán',
                    'outcome_reason' => null,
                    'version' => 2,
                ],
                'histories' => [
                    [
                        'from_stage' => null,
                        'to_stage' => Opportunity::STAGE_DISCOVERY,
                        'reason' => 'Khởi tạo cơ hội mẫu tiền tệ USD để kiểm thử tách tiền tệ',
                        'source_version' => 1,
                        'changed_at' => now()->subDays(3),
                    ],
                    [
                        'from_stage' => Opportunity::STAGE_DISCOVERY,
                        'to_stage' => Opportunity::STAGE_NEGOTIATION,
                        'reason' => 'Khách đồng ý phương án kỹ thuật và chuyển sang đàm phán',
                        'source_version' => 2,
                        'changed_at' => now()->subHours(6),
                    ],
                ],
            ],
        ];

        DB::transaction(function () use ($samples, $owner): void {
            foreach ($samples as $sample) {
                $opportunity = Opportunity::firstOrCreate(
                    [
                        'scope_key' => 'default',
                        'conversion_request_key' => $sample['key'],
                    ],
                    $sample['data']
                );

                if ($opportunity->stageHistories()->count() === 0) {
                    foreach ($sample['histories'] as $history) {
                        StageHistory::create([
                            'opportunity_id' => $opportunity->id,
                            'from_stage' => $history['from_stage'],
                            'to_stage' => $history['to_stage'],
                            'actor_id' => $owner->id,
                            'reason' => $history['reason'],
                            'source_version' => $history['source_version'],
                            'changed_at' => $history['changed_at'],
                        ]);
                    }
                }
            }
        });

        $this->command?->info('Đã seed 3 cơ hội mẫu + lịch sử giai đoạn (chạy lại không nhân đôi).');
    }
}
