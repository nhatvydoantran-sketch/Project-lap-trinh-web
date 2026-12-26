@extends('crm::layouts.app')

@section('crm-content')
    <section class="crm-preview">
        <h1>{{ $title }}</h1>
        <p>{{ auth()->user()->name }} có quyền mở trang này.</p>
        <p>Trang kiểm tra quyền. Chưa đọc hoặc ghi dữ liệu nghiệp vụ.</p>
        <a href="{{ route('crm.workspace') }}">Quay lại CRM Workspace</a>
    </section>
@endsection
