@extends('layouts.admin')

@section('title', 'Sửa khuyến mãi - MotoZone')
@section('page-title', 'Cập nhật khuyến mãi: ' . $promotion->name)

@section('content')
<form method="POST" action="{{ route('admin.promotions.update', $promotion) }}">
    @csrf
    @method('PUT')
    @include('admin.promotions._form', ['submitLabel' => 'Cập nhật khuyến mãi'])
</form>
@endsection
