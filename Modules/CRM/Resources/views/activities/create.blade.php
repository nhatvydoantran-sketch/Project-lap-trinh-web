@extends('crm::activities.base')

@section('activity-content')
<div class="ac-row" style="justify-content:space-between;align-items:center">
    <div><h1>Đặt lịch chăm sóc</h1><p class="ac-muted">Múi giờ: {{ $timezone }}</p></div>
    <a class="ac-button ac-secondary" href="{{ route('crm.activities.index') }}">Về danh sách</a>
</div>

@if(!$contextReady)
    <div class="ac-alert">Chưa cấu hình ánh xạ phạm vi và đội.</div>
@elseif($opportunities->isEmpty())
    <div class="ac-alert">Không có cơ hội hợp lệ được giao cho bạn. Kiểm tra dữ liệu cơ hội và cấu hình CRM.</div>
@endif
@if($errors->any())
    <div class="ac-alert" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<form class="ac-panel" method="POST" action="{{ route('crm.activities.store') }}">
    @csrf
    <div style="display:flex;align-items:center;gap:15px;
            padding-bottom:20px;margin-bottom:20px;
            border-bottom:1px solid #DCE68A">

    <span style="background:#F1FF51;color:black;
                 padding:15px;border-radius:12px">

        <i class="fa-solid fa-calendar-plus"></i>

    </span>

    <h2 style="margin:0;color:#555D18;font-size:20px">
        Thông tin hoạt động
    </h2>

</div>
    <input type="hidden" name="request_id" value="{{ old('request_id', $requestId) }}">
    <div class="ac-field">
        <label for="opportunity_id">Cơ hội / Khách hàng *</label>
        <select required id="opportunity_id" name="opportunity_id">
            <option value="">-- Chọn cơ hội --</option>
            @foreach($opportunities as $opportunity)
                <option value="{{ $opportunity->id }}" @selected((string)old('opportunity_id', $selectedOpportunity) === (string)$opportunity->id)>
                    {{ $opportunity->title }} — KH #{{ $opportunity->customer_id }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="ac-row">
        <div class="ac-field">
            <label for="type">Loại hoạt động *</label>
            <select id="type" name="type" required>
                @foreach($types as $value => $label)
                    <option value="{{ $value }}" @selected(old('type', 'call') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="ac-field">
            <label for="assignee">Người thực hiện</label>
            <select id="assignee" disabled><option>{{ $assignee->name }}</option></select>
            <span class="ac-muted">Tạm thời chỉ đặt lịch cho chính mình; quyền phân công đội đang chờ xác nhận.</span>
        </div>
    </div>
    <div class="ac-row">
        <div class="ac-field">
            <label for="start_at">Giờ bắt đầu *</label>
            <input required type="datetime-local" id="start_at" name="start_at" value="{{ old('start_at') }}">
        </div>
        <div class="ac-field">
            <label for="due_at">Giờ kết thúc *</label>
            <input required type="datetime-local" id="due_at" name="due_at" value="{{ old('due_at') }}">
        </div>
    </div>
    <div class="ac-field">
        <label for="objective">Mục tiêu *</label>
        <textarea required maxlength="2000" id="objective" name="objective" rows="3">{{ old('objective') }}</textarea>
    </div>
    <div class="ac-field">
        <label for="private_note">Ghi chú riêng</label>
        <textarea maxlength="4000" id="private_note" name="private_note" rows="3">{{ old('private_note') }}</textarea>
    </div>
    <p class="ac-muted">Trạng thái ban đầu: Dự kiến. Hệ thống sẽ kiểm tra trùng giờ khi lưu.</p>
    <button class="ac-button" type="submit" @disabled(!$contextReady || $opportunities->isEmpty())>Lưu lịch hẹn</button>
    <a class="ac-button ac-secondary" href="{{ route('crm.activities.index') }}">Hủy</a>
</form>
@endsection
