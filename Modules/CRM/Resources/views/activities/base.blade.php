@extends('layout')

@section('title', 'Hoạt động chăm sóc - CRM')

@section('content')
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<link rel="stylesheet" href="{{ asset('modules/crm/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('modules/crm/css/permissions.css') }}">
<div class="crm-wrapper">
    @include('crm::partials.nav')
    @include('crm::partials.toolbar')
    <p class="crm-feedback" role="status" hidden></p>
    <div class="crm-activity-page {{ request()->routeIs('crm.activities.create') ? 'ac-theme-create' : 'ac-theme-list' }}">
        @yield('activity-content')
    </div>
</div>
<style>

/* Biến màu chủ đề */

.crm-activity-page {
    --primary: #FF92D9;
    --hover: #FF89BF;
    --light: #FFF0F6;
    --border: #F2DCE8;
    --heading: #88496B;

    padding: 30px;
    color: #403743;
    max-width: 1600px;
    margin: 0 auto;
}

/* Theme vàng cho trang tạo hoạt động */

.crm-activity-page.ac-theme-create {
    --primary: #F1FF51;
    --hover: #DDFB25;
    --light: #FCFFF0;
    --border: #DCE68A;
    --heading: #555D18;

    max-width: 1100px;
}

.crm-activity-page * {
    box-sizing: border-box;
}

/* Tiêu đề */

.crm-activity-page h1 {
    font-size: 28px;
    color: var(--heading);
    margin: 0 0 8px;
    font-weight: 700;
}

.crm-activity-page p {
    margin: 8px 0;
}

/* Khung nội dung */

.crm-activity-page .ac-panel {
    background: white;
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 24px;
    margin: 22px 0;
    box-shadow: 0 5px 20px #00000008;
}

/* Bố cục */

.crm-activity-page .ac-row {
    display: flex;
    align-items: flex-end;
    gap: 18px;
    flex-wrap: wrap;
}

.crm-activity-page .ac-field {
    flex: 1;
    min-width: 175px;
    display: flex;
    flex-direction: column;
    gap: 9px;
    margin: 10px 0;
}

/* Label */

.crm-activity-page label {
    font-size: 14px;
    font-weight: 600;
    color: var(--heading);
}

/* Các ô nhập liệu */

.crm-activity-page input,
.crm-activity-page select,
.crm-activity-page textarea {
    font: inherit;
    width: 100%;
    padding: 12px 15px;
    border: 1px solid var(--border);
    border-radius: 10px;
    background: var(--light);
    color: #403743;
    outline: none;
    transition: 0.2s;
}

.crm-activity-page input:focus,
.crm-activity-page select:focus,
.crm-activity-page textarea:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px var(--light);
}

.crm-activity-page textarea {
    resize: vertical;
    min-height: 80px;
}

.crm-activity-page select:disabled {
    opacity: 0.65;
    cursor: not-allowed;
}

/* Dropdown pastel */

.crm-activity-page select,
.crm-activity-page select::picker(select) {
    appearance: base-select;
}

.crm-activity-page select::picker(select) {
    background: var(--light);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 6px;
    margin-top: 8px;
    box-shadow: 0 5px 18px #00000015;
}

.crm-activity-page option {
    padding: 12px 15px;
    border-radius: 8px;
    transition: background-color 0.2s;
}

.crm-activity-page option:hover {
    background: var(--primary);
    color: black;
}

.crm-activity-page option:checked {
    background: var(--primary);
}

@keyframes crmActivityDropdown {
    from {
        opacity: 0;
        transform: translateY(-8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.crm-activity-page select:open::picker(select) {
    animation: crmActivityDropdown 0.2s ease-out;
}

.crm-activity-page select::picker-icon {
    transition: transform 0.25s;
}

.crm-activity-page select:open::picker-icon {
    transform: rotate(180deg);
}

/* Các nút */

.crm-activity-page .ac-button {
    display: inline-block;
    padding: 12px 20px;
    background: var(--primary);
    color: black;
    border: none;
    border-radius: 10px;
    font: inherit;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: 0.2s;
}

.crm-activity-page .ac-button:not(:disabled):hover {
    background: var(--hover);
    transform: translateY(-2px);
}

.crm-activity-page .ac-button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.crm-activity-page .ac-secondary {
    background: #F2EDF1;
    color: #665963;
}

/* Bảng dữ liệu */

.crm-activity-page .ac-scroll {
    overflow-x: auto;
}

.crm-activity-page table {
    width: 100%;
    min-width: 750px;
    border-collapse: collapse;
    font-size: 14px;
}

.crm-activity-page th,
.crm-activity-page td {
    text-align: left;
    padding: 18px 15px;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}

.crm-activity-page th {
    background: var(--light);
    color: var(--heading);
    white-space: nowrap;
}

.crm-activity-page tbody tr:hover {
    background: #FFF5FA;
}

/* Thông báo */

.crm-activity-page .ac-alert {
    padding: 15px;
    border-radius: 12px;
    background: #FFF4DB;
    color: #664619;
    margin: 12px 0;
}

.crm-activity-page .ac-success {
    background: #D5F6EB;
    color: #17633E;
}

/* Trạng thái */

.crm-activity-page .ac-status {
    display: inline-block;
    padding: 7px 14px;
    border-radius: 20px;
    background: #FFF0C3;
    color: #947119;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.crm-activity-page .ac-status-completed {
    background: #D5F6EB;
    color: #258B77;
}

.crm-activity-page .ac-status-cancelled,
.crm-activity-page .ac-status-canceled {
    background: #FFE1EF;
    color: #B64B83;
}

.crm-activity-page .ac-muted {
    color: #91818C;
    font-size: 13px;
}

/* Thẻ thống kê */

.ac-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin: 25px 0;
}

.ac-stat {
    padding: 22px;
    border-radius: 18px;
    transition: 0.25s;
}

.ac-stat:hover {
    transform: translateY(-4px);
}

.ac-stat i {
    font-size: 24px;
}

.ac-stat h2 {
    font-size: 28px;
    margin: 8px 0 0;
}

.ac-stat-pink {
    background: #FFE1EF;
    color: #B64B83;
}

.ac-stat-yellow {
    background: #F0FA85;
    color: #60651E;
}

.ac-stat-mint {
    background: #D5F6EB;
    color: #258B77;
}

/* Responsive */

@media (max-width: 640px) {

    .crm-activity-page {
        padding: 15px;
    }

    .crm-activity-page .ac-field {
        min-width: 100%;
    }

    .ac-stat {
        padding: 12px;
    }
}

@media (max-width: 480px) {

    .ac-stats {
        grid-template-columns: 1fr;
    }
}

</style>
<script defer src="{{ asset('modules/crm/js/scripts.js') }}"></script>
@endsection
