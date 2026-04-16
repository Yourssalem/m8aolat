@extends('layouts.admin')

@section('content')
<div class="section-title-wrap">
    <h2>إدارة المشاريع</h2>
    <p>عرض، إضافة، تعديل وحذف المشاريع المعروضة في الصفحة الرئيسية</p>
</div>

@include('admin.partials.alerts')

<div class="admin-card">
    <div class="card-header flex-between">
        <h3>قائمة المشاريع ({{ $projects->total() }})</h3>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> إضافة مشروع جديد
        </a>
    </div>
    <div class="card-body table-responsive">
        @if($projects->isEmpty())
            <div class="empty-state">
                <i class="fas fa-folder-open fa-3x"></i>
                <p>لا توجد مشاريع حتى الآن. <a href="{{ route('admin.projects.create') }}">أضف أول مشروع</a></p>
            </div>
        @else
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الصورة</th>
                    <th>اسم المشروع</th>
                    <th>النوع</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($projects as $project)
                <tr>
                    <td>{{ $project->id }}</td>
                    <td>
                        @php
                            $thumbSrc = null;
                            if ($project->thumbnail_path) {
                                $thumbSrc = asset('storage/' . $project->thumbnail_path);
                            } elseif ($project->thumbnail) {
                                $thumbSrc = $project->thumbnail;
                            }
                        @endphp
                        @if($thumbSrc)
                            <img src="{{ $thumbSrc }}" class="table-img" alt="{{ $project->title }}">
                        @else
                            <div class="table-img-placeholder"><i class="fas fa-image"></i></div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $project->title }}</strong>
                        @if($project->description)
                            <br><small class="text-muted">{{ Str::limit($project->description, 60) }}</small>
                        @endif
                    </td>
                    <td>
                        @if($project->type === 'video')
                            <span class="badge badge-primary"><i class="fas fa-video"></i> فيديو</span>
                        @else
                            <span class="badge badge-info"><i class="fas fa-image"></i> صورة</span>
                        @endif
                    </td>
                    <td>
                        @if($project->is_published)
                            <span class="badge badge-success">منشور</span>
                        @else
                            <span class="badge badge-warning">مخفي</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="action-btn edit" title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST"
                                  onsubmit="return confirm('هل أنت متأكد من حذف مشروع «{{ $project->title }}» نهائياً؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn delete" title="حذف">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="pagination-wrap mt-4">
            {{ $projects->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
