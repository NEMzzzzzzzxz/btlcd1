@extends('layouts.admin')

@section('title', 'Thêm xe máy mới - MotoZone')
@section('page-title', 'Thêm xe máy mới')

@section('content')
<form method="POST" action="{{ route('admin.motorcycles.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.motorcycles._form', ['submitLabel' => 'Lưu mẫu xe mới'])
</form>
@endsection
