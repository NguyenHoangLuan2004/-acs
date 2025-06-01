@extends('admin_layout')
@section('admin_content')
<h3>Thông tin khách hàng</h3>
<ul>
    <li><strong>Họ và tên:</strong> {{ $customer->customer_name }}</li>
    <li><strong>Email:</strong> {{ $customer->customer_email }}</li>
    <li><strong>SĐT:</strong> {{ $customer->customer_phone }}</li>
    <li><strong>Ngày sinh:</strong> {{ $customer->customer_birthday }}</li>
</ul>
@endsection
