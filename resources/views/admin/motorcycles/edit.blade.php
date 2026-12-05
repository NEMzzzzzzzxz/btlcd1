@extends('layouts.admin')

@section('title', 'Sửa xe máy - MotoZone')
@section('page-title', 'Cập nhật xe: ' . $motorcycle->name)

@section('content')
<form method="POST" action="{{ route('admin.motorcycles.update', $motorcycle) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.motorcycles._form', ['submitLabel' => 'Cập nhật thông tin xe'])
</form>
@endsection
