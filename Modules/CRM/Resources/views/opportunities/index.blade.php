@extends('crm::layouts.app')

@section('title', 'Cơ hội kinh doanh - CRM')

@php
    // Giữ riêng từng loại tiền, không cộng VND với USD.
    $money = fn ($value, $currency) => number_format((float) $value, fmod((float) $value, 1) ? 2 : 0, ',', '.')
        . ' ' . ($currency === 'VND' ? '₫' : $currency);
    $hasFilter = !empty($filters['q']) || !empty($filters['stage']);
@endphp

@section('crm-content')
    <link rel="stylesheet" href="{{ asset('modules/crm/css/opportunities.css') }}">
    @include('crm::partials.toolbar')

    <div class="crm-opp-page">
        <div class="opp-head">
            <div>
                <h1>Cơ hội kinh doanh</h1>
                <p class="opp-muted">Cơ hội được giao. Số tiền là giá trị dự kiến, chưa phải doanh thu.</p>
            </div>
        </div>

        <form class="opp-filters" method="GET" action="{{ route('crm.opportunities.index') }}">
            <div class="opp-field">
                <label for="q">Tên cơ hội</label>
                <input id="q" type="search" name="q" maxlength="100" value="{{ $filters['q'] ?? '' }}">
            </div>
            <div class="opp-field">
                <label for="stage">Giai đoạn</label>
                <select id="stage" name="stage">
                    <option value="">Tất cả</option>
                    @foreach(\Modules\CRM\Models\Opportunity::STAGE_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['stage'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="opp-actions">
                <button class="opp-btn" type="submit">Lọc</button>
                @if($hasFilter)
                    <a class="opp-btn opp-btn-alt" href="{{ route('crm.opportunities.index') }}">Xóa lọc</a>
                @endif
            </div>
        </form>

        @if($isEmpty && $hasFilter)
            <div class="opp-empty">
                <h2>Không có cơ hội phù hợp</h2>
                <p>Thử bỏ bớt điều kiện lọc.</p>
            </div>
        @else
            <p class="opp-muted opp-note">{{ $isEmpty ? 'Bạn chưa có cơ hội nào.' : 'Chức năng chuyển bước chưa mở.' }}</p>
            <div @class(['opp-board', 'opp-board-one' => count($stages) === 1])>
                @foreach($stages as $stage => $label)
                    @php($cards = $columns->get($stage, collect()))
                    <section class="opp-col" aria-label="{{ $label }}">
                        <header>
                            <h2>{{ $label }} <span>({{ $cards->count() }})</span></h2>
                            @foreach($cards->groupBy('currency') as $currency => $items)
                                <p>{{ $money($items->sum('expected_value'), $currency) }}</p>
                            @endforeach
                        </header>

                        @forelse($cards as $opportunity)
                            <article class="opp-card">
                                <h3>{{ $opportunity->title }}</h3>
                                <p>KH #{{ $opportunity->customer_id }}</p>
                                <p class="opp-value">{{ $money($opportunity->expected_value, $opportunity->currency) }}</p>
                                <p>{{ $opportunity->owner?->name }}</p>
                                @if($opportunity->expected_close_date)
                                    <p>Dự kiến chốt {{ $opportunity->expected_close_date->format('d/m/Y') }}</p>
                                @endif
                                @unless(in_array($stage, $closedStages, true))
                                    <button type="button" class="opp-btn" title="Chức năng chuyển bước chưa mở">Chuyển bước</button>
                                @endunless
                            </article>
                        @empty
                            @if($isEmpty)
                                {{-- Thẻ khung, chỉ hiện khi cả bảng chưa có dữ liệu. --}}
                                <article class="opp-card opp-card-blank">
                                    <p>Chưa có cơ hội.</p>
                                    @unless(in_array($stage, $closedStages, true))
                                        <button type="button" class="opp-btn" title="Chức năng chuyển bước chưa mở">Chuyển bước</button>
                                    @endunless
                                </article>
                            @else
                                <p class="opp-muted">Chưa có cơ hội.</p>
                            @endif
                        @endforelse
                    </section>
                @endforeach
            </div>
        @endif
    </div>
@endsection
