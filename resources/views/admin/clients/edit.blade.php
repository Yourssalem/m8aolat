@extends('layouts.admin')

@section('content')
<div class="section-title-wrap">
    <h2>تعديل الشريك</h2>
</div>

@include('admin.partials.alerts')

<div class="admin-card">
    <div class="card-header flex-between">
        <h3>تعديل: {{ $client->name }}</h3>
        <a href="{{ route('admin.clients.index') }}" class="btn btn-outline btn-sm">
            <i class="fas fa-arrow-right"></i> العودة
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.clients.update', $client) }}" method="POST" class="admin-form" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.clients._form')
            <div class="form-actions mt-4">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
                <a href="{{ route('admin.clients.index') }}" class="btn btn-outline">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
