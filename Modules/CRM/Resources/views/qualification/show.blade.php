@extends('crm::layouts.app')

@section('title', 'Đánh giá lead - CRM')

@section('crm-content')
    <link rel="stylesheet" href="{{ asset('modules/crm/css/opportunities.css') }}">
    @include('crm::partials.toolbar')

    <div class="crm-opp-page">
        <div class="opp-head">
            <div>
                <h1>Đánh giá lead</h1>
                <p class="opp-muted">{{ $lead?->name ?? 'Tên khách, công ty, mã lead và nguồn' }}</p>
            </div>
        </div>

        @unless($lead)
            <div class="opp-alert">Chưa kết nối dữ liệu lead nên trang này chưa lưu được.</div>
        @endunless

        <div class="opp-two">
            <div>
                <section class="opp-panel">
                    <h2>Thông tin từ lead</h2>
                    <dl>
                        <dt>Điện thoại</dt><dd>{{ $lead?->phone }}</dd>
                        <dt>Email</dt><dd>{{ $lead?->email }}</dd>
                        <dt>Đồng ý liên hệ</dt><dd>{{ $lead ? ($lead->consent ? 'Có' : 'Không') : '' }}</dd>
                        <dt>Phụ trách</dt><dd>{{ $lead?->owner?->name }}</dd>
                    </dl>
                </section>

                <section class="opp-panel">
                    <h2>Lịch sử trao đổi</h2>
                    @forelse($histories as $history)
                        <div class="opp-log"><time>{{ $history['at'] }}</time><p>{{ $history['content'] }}</p></div>
                    @empty
                        <p class="opp-muted">Chưa có trao đổi nào.</p>
                    @endforelse
                </section>

                <section class="opp-panel">
                    <h2>Gợi ý từ AI</h2>
                    <dl>
                        <dt>Khả năng thắng</dt><dd></dd>
                        <dt>Độ tin cậy</dt><dd></dd>
                        <dt>Yếu tố chính</dt><dd></dd>
                        <dt>Thời điểm chấm</dt><dd></dd>
                    </dl>
                    <p class="opp-muted">Chỉ để tham khảo, không thay quyết định của bạn.</p>
                    <div class="opp-actions">
                        <button type="button" class="opp-btn opp-btn-alt" disabled>Ghi nhận gợi ý</button>
                        <button type="button" class="opp-btn opp-btn-alt" disabled>Từ chối, nêu lý do</button>
                    </div>
                </section>
            </div>

            <form class="opp-panel" id="qualification-form">
                <h2>Kết quả đánh giá</h2>
                <div class="opp-field">
                    <label for="demand">Nhu cầu</label>
                    <textarea id="demand" name="demand" rows="3" maxlength="2000" data-required="Nhu cầu">{{ old('demand', $lead?->demand) }}</textarea>
                </div>
                <div class="opp-fields">
                    <div class="opp-field">
                        <label for="timing">Thời điểm cần mua</label>
                        <select id="timing" name="timing" data-required="Thời điểm cần mua">
                            <option value="">Chưa biết</option>
                            <option value="within_1_month">Trong 1 tháng</option>
                            <option value="within_3_months">1 đến 3 tháng</option>
                            <option value="later">Sau 3 tháng</option>
                        </select>
                    </div>
                    <div class="opp-field">
                        <label for="fit">Mức phù hợp</label>
                        <select id="fit" name="fit" data-required="Mức phù hợp">
                            <option value="">Chưa đánh giá</option>
                            <option value="high">Phù hợp</option>
                            <option value="medium">Phù hợp một phần</option>
                            <option value="low">Ít phù hợp</option>
                        </select>
                    </div>
                </div>
                <div class="opp-field">
                    <label for="customer_choice">Khách hàng</label>
                    <select id="customer_choice" name="customer_choice" data-required="Xác minh khách hàng">
                        <option value="">Chưa xác minh</option>
                        <option value="existing">Dùng khách có sẵn</option>
                        <option value="new">Tạo khách mới từ lead này</option>
                    </select>
                </div>

                <p class="opp-alert" id="qualification-missing" role="status" hidden></p>

                <fieldset class="opp-choice">
                    <legend>Quyết định</legend>
                    <label><input type="radio" name="decision" value="pending" checked> Chờ bổ sung</label>
                    <label><input type="radio" name="decision" value="qualified"> Đủ điều kiện</label>
                    <label><input type="radio" name="decision" value="rejected"> Không phù hợp</label>
                </fieldset>

                <div class="opp-field">
                    <label for="reason" id="reason-label">Căn cứ của bạn</label>
                    <textarea id="reason" name="reason" rows="3" maxlength="2000"></textarea>
                </div>

                {{-- Mở hai nút khi có bảng Lead, route lưu đánh giá (B04) và chuyển đổi (B05). --}}
                <div class="opp-actions">
                    <button type="submit" class="opp-btn" disabled>Lưu quyết định</button>
                    <button type="button" class="opp-btn opp-btn-alt" disabled>Chuyển thành cơ hội</button>
                </div>
            </form>
        </div>
    </div>

    <script defer src="{{ asset('modules/crm/js/qualification.js') }}"></script>
@endsection
