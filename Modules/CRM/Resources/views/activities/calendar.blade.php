@extends('crm::activities.base')

@section('activity-content')

<div class="ac-row"
     style="justify-content:space-between;align-items:center">

    <div>
        <h1 style="color:#248B79">Lịch hẹn chăm sóc</h1>
        <p class="ac-muted">Múi giờ: {{ $timezone }}</p>
    </div>

    @if(auth()->user()->can('crm.activities.create'))
        <a class="ac-button"
           href="{{ route('crm.activities.create') }}">
            + Đặt lịch
        </a>
    @endif

</div>

@if(!$contextReady)
    <div class="ac-alert">
        Chưa cấu hình ánh xạ phạm vi CRM.
    </div>
@endif

<div class="ac-calendar-box">

    <div class="ac-calendar-header">

        <div class="ac-calendar-navigation">

            <a href="{{ route('crm.activities.calendar', [
                'month' => $monthStart->subMonth()->format('Y-m')
            ]) }}" aria-label="Tháng trước">

                <i class="fa-solid fa-chevron-left"></i>

            </a>

            <h2>Tháng {{ $monthStart->format('m/Y') }}</h2>

            <a href="{{ route('crm.activities.calendar', [
                'month' => $monthStart->addMonth()->format('Y-m')
            ]) }}" aria-label="Tháng sau">

                <i class="fa-solid fa-chevron-right"></i>

            </a>

        </div>

        <a href="{{ route('crm.activities.calendar') }}">
            Hôm nay
        </a>

    </div>

    <div class="ac-calendar-scroll">

        <div class="ac-calendar-weekdays">

            @foreach(['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5',
                      'Thứ 6', 'Thứ 7', 'Chủ nhật'] as $weekday)

                <div>{{ $weekday }}</div>

            @endforeach

        </div>

        <div class="ac-calendar-grid">

            @foreach($days as $day)

                <div class="ac-calendar-day
                    {{ !$day['currentMonth'] ? 'ac-other-month' : '' }}
                    {{ $day['date']->isToday() ? 'ac-today' : '' }}">

                    <strong>{{ $day['date']->day }}</strong>

                    @foreach($day['activities'] as $activity)

                        <div class="ac-calendar-event
                                    ac-event-{{ $activity->type }}">

                            <b>
                                {{ \Carbon\CarbonImmutable::parse(
                                    $activity->getRawOriginal('start_at'),
                                    'UTC'
                                )->setTimezone($timezone)->format('H:i') }}
                            </b>

                            {{ $activity->opportunity?->title ?? 'KH #' . $activity->customer_id }}

                            <small>
                                {{ $types[$activity->type] ?? $activity->type }}
                                ·
                                {{ $statuses[$activity->status] ?? $activity->status }}
                            </small>

                        </div>

                    @endforeach

                </div>

            @endforeach

        </div>

    </div>

</div>

<style>

.ac-calendar-box {
    background: white;
    border: 1px solid #CCEBE4;
    border-radius: 18px;
    margin-top: 25px;
    overflow: hidden;
    box-shadow: 0 5px 20px #D5F6EB70;
}

.ac-calendar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 20px;
}

.ac-calendar-navigation {
    display: flex;
    align-items: center;
    gap: 15px;
}

.ac-calendar-navigation h2 {
    font-size: 20px;
    margin: 0;
    color: #248B79;
}

.ac-calendar-header a {
    padding: 10px 15px;
    border-radius: 10px;
    background: #D5F6EB;
    color: #248B79;
    text-decoration: none;
    transition: 0.2s;
}

.ac-calendar-header a:hover {
    background: #39CDBB;
    color: black;
}

.ac-calendar-scroll {
    overflow-x: auto;
}

.ac-calendar-weekdays,
.ac-calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    min-width: 850px;
}

.ac-calendar-weekdays div {
    background: #D5F6EB;
    color: #248B79;
    text-align: center;
    font-weight: bold;
    padding: 15px 5px;
}

.ac-calendar-day {
    min-height: 125px;
    padding: 10px;
    border-right: 1px solid #E2EEE9;
    border-bottom: 1px solid #E2EEE9;
    transition: 0.2s;
}

.ac-calendar-day:hover {
    background: #F4FFF9;
}

.ac-other-month {
    background: #FAFAFA;
    color: #B9C4BF;
}

.ac-today {
    background: #FCFFD9;
}

.ac-today > strong {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    width: 30px;
    height: 30px;
    background: #F1FF51;
    color: black;
    border-radius: 50%;
}

.ac-calendar-event {
    margin-top: 6px;
    padding: 8px;
    font-size: 12px;
    background: #E8D9FF;
    color: #654890;
    border-radius: 8px;
    overflow-wrap: anywhere;
}

.ac-calendar-event small {
    display: block;
    margin-top: 4px;
}

.ac-event-call {
    background: #FFE1EF;
    color: #A34577;
}

.ac-event-meeting {
    background: #D5F6EB;
    color: #248B79;
}

.ac-event-email {
    background: #F0FA85;
    color: #535B18;
}

</style>

@endsection