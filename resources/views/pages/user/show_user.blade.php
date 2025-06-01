@extends('welcome')
@section('content')
<header>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</header>

@php
    $info = [
        'Họ và tên' => $customer->customer_name ?? 'Chưa cập nhật',
        'Email' => $customer->customer_email ?? 'Chưa cập nhật',
        'Số điện thoại' => $customer->customer_phone ?? 'Chưa cập nhật',
        'Ngày sinh' => $customer->customer_birthday ?? 'Chưa cập nhật', 
    ];
@endphp

<div class="container py-4">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="bi bi-person-circle me-2"></i>Thông tin tài khoản</h4>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                @foreach($info as $label => $value)
                    <div class="col-md-6">
                        <div class="profile-field">
                            <label class="form-label fw-bold"><i class="bi bi-tag-fill me-1 text-secondary"></i>{{ $label }}</label>
                            <p class="form-control bg-light">{{ $value }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection