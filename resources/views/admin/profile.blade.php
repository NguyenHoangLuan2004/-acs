@extends('admin_layout')

@section('admin_content')
    <div class="container-fluid" style="font-size: 20px;">
        <h2 class="mb-4 fw-bold">Thông tin hồ sơ</h2>
        
        <div class="card shadow-sm" style="max-width: 600px;">
            <div class="card-body p-4">
                <div class="row mb-3">
                    <div class="col-4">
                        <strong class="text-muted">Tên admin:</strong>
                    </div>
                    <div class="col-8">
                        {{ $admin->admin_name }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-4">
                        <strong class="text-muted">Email:</strong>
                    </div>
                    <div class="col-8">
                        {{ $admin->admin_email }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-4">
                        <strong class="text-muted">Số điện thoại:</strong>
                    </div>
                    <div class="col-8">
                        {{ $admin->admin_phone }}
                    </div>
                </div>
                
                <hr class="my-3">
                
                <div class="row">
                    <div class="col-4">
                        <strong class="text-muted">Lần đăng nhập cuối:</strong>
                    </div>
                    <div class="col-8">
                        <small class="text-secondary">{{ date('d/m/Y') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection