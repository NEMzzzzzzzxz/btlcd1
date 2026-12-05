@extends('layouts.admin')

@section('title', 'Tạo khuyến mãi - MotoZone')
@section('page-title', 'Tạo chương trình khuyến mãi mới')

@section('content')
<form method="POST" action="{{ route('admin.promotions.store') }}">
    @csrf
    @include('admin.promotions._form', ['submitLabel' => 'Lưu khuyến mãi'])
</form>
@endsection
