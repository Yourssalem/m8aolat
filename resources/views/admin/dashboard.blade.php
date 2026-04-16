@extends('layouts.admin')

@section('content')
<div class="section-title-wrap">
    <h2>نظرة عامة على لوحة التحكم</h2>
    <p>ملخص سريع لأداء ومحتوى موقعك</p>
</div>

@include('admin.partials.alerts')

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-project-diagram"></i></div>
        <div class="stat-details">
            <h3>المشاريع</h3>
            <h2>{{ $stats['projects'] }}</h2>
            <span><a href="{{ route('admin.projects.index') }}" style="color:inherit;">عرض الكل</a></span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-handshake"></i></div>
        <div class="stat-details">
            <h3>شركاء النجاح</h3>
            <h2>{{ $stats['clients'] }}</h2>
            <span><a href="{{ route('admin.clients.index') }}" style="color:inherit;">إدارة الشركاء</a></span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-envelope"></i></div>
        <div class="stat-details">
            <h3>رسائل التواصل</h3>
            <h2>{{ $stats['messages'] }}</h2>
            @if($stats['unread'] > 0)
                <span class="text-warning">{{ $stats['unread'] }} رسائل غير مقروءة</span>
            @else
                <span class="text-success">لا توجد رسائل جديدة</span>
            @endif
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-cog"></i></div>
        <div class="stat-details">
            <h3>الإعدادات</h3>
            <h2><i class="fas fa-check-circle" style="font-size:1.4rem;color:var(--success);"></i></h2>
            <span><a href="{{ route('admin.settings.index') }}" style="color:inherit;">تعديل الإعدادات</a></span>
        </div>
    </div>
</div>

<div class="overview-charts-grid mt-4">
    {{-- Recent Projects --}}
    <div class="admin-card">
        <div class="card-header flex-between">
            <h3>أحدث المشاريع</h3>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-sm btn-outline">عرض الكل</a>
        </div>
        <div class="card-body">
            @if($recentProjects->isEmpty())
                <div class="empty-state" style="padding:20px;">
                    <i class="fas fa-folder-open fa-2x"></i>
                    <p>لا توجد مشاريع. <a href="{{ route('admin.projects.create') }}">أضف الآن</a></p>
                </div>
            @else
            <ul class="recent-list">
                @foreach($recentProjects as $project)
                <li>
                    <div class="recent-item">
                        <div class="item-icon bg-light-primary">
                            <i class="fas {{ $project->type === 'video' ? 'fa-video' : 'fa-image' }} text-primary"></i>
                        </div>
                        <div class="item-info">
                            <h4>{{ $project->title }}</h4>
                            <p>{{ $project->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <div class="actions">
                        <a href="{{ route('admin.projects.edit', $project) }}" class="action-btn edit" title="تعديل">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST"
                              onsubmit="return confirm('هل تريد حذف هذا المشروع؟')">
                            @csrf @method('DELETE')
                            <button class="action-btn delete" title="حذف"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </li>
                @endforeach
            </ul>
            @endif
        </div>
    </div>

    {{-- Recent Messages --}}
    <div class="admin-card">
        <div class="card-header flex-between">
            <h3>أحدث الرسائل</h3>
            <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-outline">عرض الكل</a>
        </div>
        <div class="card-body">
            @if($recentMessages->isEmpty())
                <div class="empty-state" style="padding:20px;">
                    <i class="fas fa-envelope-open fa-2x"></i>
                    <p>لا توجد رسائل بعد.</p>
                </div>
            @else
            <ul class="recent-list">
                @foreach($recentMessages as $msg)
                <li>
                    <div class="recent-item">
                        <div class="item-icon bg-light-primary">
                            <i class="fas fa-user text-primary"></i>
                        </div>
                        <div class="item-info">
                            <h4>{{ $msg->name }} @if(!$msg->is_read)<span class="badge badge-warning" style="font-size:0.65rem;">جديد</span>@endif</h4>
                            <p>{{ Str::limit($msg->message, 45) }}</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.messages.show', $msg) }}" class="action-btn edit" title="عرض">
                        <i class="fas fa-eye"></i>
                    </a>
                </li>
                @endforeach
            </ul>
            @endif
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="admin-card mt-4">
    <div class="card-header"><h3>إجراءات سريعة</h3></div>
    <div class="card-body">
        <div class="quick-actions-grid">
            <a href="{{ route('admin.projects.create') }}" class="quick-action-btn">
                <i class="fas fa-plus-circle"></i>
                <span>إضافة مشروع</span>
            </a>
            <a href="{{ route('admin.clients.create') }}" class="quick-action-btn">
                <i class="fas fa-handshake"></i>
                <span>إضافة شريك</span>
            </a>
            <a href="{{ route('admin.messages.index') }}" class="quick-action-btn">
                <i class="fas fa-envelope"></i>
                <span>الرسائل</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="quick-action-btn">
                <i class="fas fa-cog"></i>
                <span>الإعدادات</span>
            </a>
            <a href="{{ route('home') }}" target="_blank" class="quick-action-btn">
                <i class="fas fa-eye"></i>
                <span>معاينة الموقع</span>
            </a>
        </div>
    </div>
</div>
@endsection