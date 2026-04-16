@extends('layouts.admin')

@section('content')
<div class="section-title-wrap">
    <h2>رسائل التواصل</h2>
    <p>جميع الرسائل الواردة من نموذج التواصل</p>
</div>

@include('admin.partials.alerts')

<div class="admin-card">
    <div class="card-header flex-between">
        <h3>
            الرسائل ({{ $messages->total() }})
            @php $unread = $messages->getCollection()->where('status', 'new')->count(); @endphp
            @if($unread > 0)
                <span class="notification-badge" style="position:static;display:inline-flex;font-size:0.75rem;padding:2px 8px;">{{ $unread }} جديدة</span>
            @endif
        </h3>
    </div>
    <div class="card-body table-responsive">
        @if($messages->isEmpty())
            <div class="empty-state">
                <i class="fas fa-envelope-open fa-3x"></i>
                <p>لا توجد رسائل حتى الآن.</p>
            </div>
        @else
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>البريد</th>
                    <th>الجوال</th>
                    <th>الرسالة</th>
                    <th>التاريخ</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($messages as $msg)
                <tr class="{{ $msg->status === 'new' ? 'row-unread' : '' }}">
                    <td>{{ $msg->id }}</td>
                    <td><strong>{{ $msg->name }}</strong></td>
                    <td><a href="mailto:{{ $msg->email }}">{{ $msg->email }}</a></td>
                    <td><a href="tel:{{ $msg->phone }}">{{ $msg->phone }}</a></td>
                    <td>{{ Str::limit($msg->message, 50) }}</td>
                    <td>{{ $msg->created_at->format('Y/m/d H:i') }}</td>
                    <td>
                        <span class="badge {{ $msg->status_color }}">{{ $msg->status_label }}</span>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.messages.show', $msg) }}" class="action-btn edit" title="عرض">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', $msg->phone) }}" target="_blank"
                               class="action-btn" style="color:#25d366;" title="واتساب">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            {{-- Quick status change --}}
                            <form action="{{ route('admin.messages.status', $msg) }}" method="POST" style="display:inline;">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="form-control"
                                        style="display:inline;width:auto;font-size:0.75rem;padding:2px 6px;">
                                    <option value="new"       {{ $msg->status === 'new'       ? 'selected' : '' }}>جديدة</option>
                                    <option value="read"      {{ $msg->status === 'read'      ? 'selected' : '' }}>مقروءة</option>
                                    <option value="completed" {{ $msg->status === 'completed' ? 'selected' : '' }}>مكتملة</option>
                                </select>
                            </form>
                            <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST"
                                  onsubmit="return confirm('هل تريد حذف هذه الرسالة نهائياً؟')">
                                @csrf @method('DELETE')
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
        <div class="pagination-wrap mt-4">{{ $messages->links() }}</div>
        @endif
    </div>
</div>
@endsection
