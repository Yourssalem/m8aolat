@extends('layouts.admin')

@section('content')
<div class="section-title-wrap">
    <h2>إضافة مشروع جديد</h2>
    <p>أدخل تفاصيل المشروع الجديد</p>
</div>

@include('admin.partials.alerts')

<div class="admin-card">
    <div class="card-header flex-between">
        <h3>بيانات المشروع</h3>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-outline btn-sm">
            <i class="fas fa-arrow-right"></i> العودة للقائمة
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.projects.store') }}" method="POST" class="admin-form" enctype="multipart/form-data">
            @csrf
            @include('admin.projects._form')
            <div class="form-actions mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> حفظ المشروع
                </button>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-outline">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
