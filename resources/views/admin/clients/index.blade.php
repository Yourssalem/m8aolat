@extends('layouts.admin')

@section('content')
<div class="section-title-wrap">
    <h2>إدارة شركاء النجاح</h2>
    <p>تحكم في الشركاء الظاهرين في شريط الشركاء على الصفحة الرئيسية</p>
</div>

@include('admin.partials.alerts')

<div class="admin-card">
    <div class="card-header flex-between">
        <h3>قائمة الشركاء ({{ $clients->total() }})</h3>
        <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> إضافة شريك
        </a>
    </div>
    <div class="card-body table-responsive">
        @if($clients->isEmpty())
            <div class="empty-state">
                <i class="fas fa-handshake fa-3x"></i>
                <p>لا يوجد شركاء حتى الآن. <a href="{{ route('admin.clients.create') }}">أضف أول شريك</a></p>
            </div>
        @else
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الأيقونة</th>
                    <th>الاسم</th>
                    <th>الترتيب</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clients as $client)
                <tr>
                    <td>{{ $client->id }}</td>
                    <td>
                        @php
                            $logoSrc = null;
                            if ($client->logo_path) {
                                $logoSrc = asset('storage/' . $client->logo_path);
                            } elseif ($client->logo_url) {
                                $logoSrc = $client->logo_url;
                            }
                        @endphp
                        @if($logoSrc)
                            <img src="{{ $logoSrc }}" alt="{{ $client->name }}"
                                 style="max-height:40px;max-width:80px;object-fit:contain;border-radius:4px;background:#f9f9f9;padding:2px;">
                        @else
                            <i class="{{ $client->icon ?? 'fas fa-building' }} fa-2x text-primary"></i>
                        @endif
                    </td>
                    <td><strong>{{ $client->name }}</strong></td>
                    <td>{{ $client->sort_order }}</td>
                    <td>
                        @if($client->is_active)
                            <span class="badge badge-success">نشط</span>
                        @else
                            <span class="badge badge-warning">مخفي</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.clients.edit', $client) }}" class="action-btn edit" title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.clients.destroy', $client) }}" method="POST"
                                  onsubmit="return confirm('هل أنت متأكد من حذف شريك «{{ $client->name }}»؟')">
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
        <div class="pagination-wrap mt-4">{{ $clients->links() }}</div>
        @endif
    </div>
</div>
@endsection
