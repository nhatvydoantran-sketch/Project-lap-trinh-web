@extends('crm::activities.base')

@section('activity-content')
<div class="ac-row" style="justify-content:space-between;align-items:center">
    <div>
        <h1>Hoạt động chăm sóc</h1>
        <p class="ac-muted">Lịch hẹn được giao cho bạn, trong phạm vi CRM được cấu hình.</p>
    </div>
    @can('crm.activities.create')
        <a class="ac-button" href="{{ route('crm.activities.create') }}">+ Đặt lịch</a>
    @endcan
</div>

@if(session('success'))
    <div class="ac-alert ac-success" role="status">{{ session('success') }}</div>
@endif
@if(!$contextReady)
    <div class="ac-alert">Chưa cấu hình ánh xạ phạm vi và đội. Liên hệ nhóm trưởng trước khi tạo lịch.</div>
@endif
@if($errors->any())
    <div class="ac-alert" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<div class="ac-stats">

    <div class="ac-stat ac-stat-pink">
        <i class="fa-solid fa-clipboard-list"></i>
        <p>Hoạt động trên trang</p>
        <h2>{{ $activities->count() }}</h2>
    </div>

    <div class="ac-stat ac-stat-yellow">
        <i class="fa-regular fa-clock"></i>
        <p>Dự kiến trên trang</p>
        <h2>{{ $activities->getCollection()->where('status', 'scheduled')->count() }}</h2>
    </div>

    <div class="ac-stat ac-stat-mint">
        <i class="fa-regular fa-circle-check"></i>
        <p>Hoàn thành trên trang</p>
        <h2>{{ $activities->getCollection()->where('status', 'completed')->count() }}</h2>
    </div>

</div>
<form class="ac-panel ac-row" method="GET" action="{{ route('crm.activities.index') }}">
    <div class="ac-field">
        <label for="date">Ngày hẹn</label>
        <input id="date" type="date" name="date" value="{{ $filters['date'] ?? '' }}">
    </div>
    <div class="ac-field">
        <label for="assignee_id">Nhân viên</label>
        <select id="assignee_id" name="assignee_id">
            <option value="">Tất cả trong phạm vi của tôi</option>
            <option value="{{ $assignee->id }}" @selected((string)($filters['assignee_id'] ?? '') === (string)$assignee->id)>{{ $assignee->name }}</option>
        </select>
    </div>
    <div class="ac-field">
        <label for="status">Trạng thái</label>
        <select id="status" name="status">
            <option value="">Tất cả</option>
            @foreach($statuses as $value => $label)
                <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <button class="ac-button" type="submit">Lọc</button>
    <a class="ac-button ac-secondary" href="{{ route('crm.activities.index') }}">Xóa lọc</a>
</form>

<div class="ac-panel">
    <div class="ac-scroll">
        <table>
            <thead>
            <tr><th>Cơ hội / Khách hàng</th><th>Hoạt động</th><th>Người thực hiện</th><th>Thời gian (VN)</th><th>Trạng thái</th></tr>
            </thead>
            <tbody>
                @forelse($activities as $activity)
                    <tr>
                        <td>{{ $activity->opportunity?->title ?? '—' }}<br><span class="ac-muted">KH #{{ $activity->customer_id }}</span></td>
                        <td>{{ $types[$activity->type] ?? $activity->type }}<br><span class="ac-muted">{{ $activity->objective }}</span></td>
                        <td>{{ $activity->assignee?->name ?? '—' }}</td>
                        <td>
                            {{ \Carbon\CarbonImmutable::parse($activity->getRawOriginal('start_at'), 'UTC')->setTimezone($timezone)->format('d/m/Y H:i') }}<br>
                            {{ \Carbon\CarbonImmutable::parse($activity->getRawOriginal('due_at'), 'UTC')->setTimezone($timezone)->format('d/m/Y H:i') }}
                        </td>
                        <td><span class="ac-status ac-status-{{ $activity->status }}">{{ $statuses[$activity->status] ?? $activity->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5">Không có lịch hẹn phù hợp.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="ac-row" style="justify-content:space-between;align-items:center;margin-top:12px">
        <span class="ac-muted">Trang {{ $activities->currentPage() }}/{{ $activities->lastPage() }} · {{ $activities->total() }} hoạt động</span>
        @if($activities->previousPageUrl())<a class="ac-button ac-secondary" href="{{ $activities->previousPageUrl() }}">Trang trước</a>@endif
        @if($activities->nextPageUrl())<a class="ac-button ac-secondary" href="{{ $activities->nextPageUrl() }}">Trang sau</a>@endif
    </div>
</div>
@endsection
