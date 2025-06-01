@extends('admin_layout')
@section('admin_content')
    <h2>Thông tin hồ sơ</h2>
    <p><strong>Tên admin:</strong> {{ $admin->admin_name }}</p>
    <p><strong>Email:</strong> {{ $admin->admin_email }}</p>
    <p><strong>Số điện thoại:</strong> {{ $admin->admin_phone }}</p>
@endsection
