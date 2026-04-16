@extends('layouts.admin')

@section('content')
<div class="section-title-wrap">
    <h2>تفاصيل الرسالة</h2>
</div>

@include('admin.partials.alerts')

<div class="admin-card">
    <div class="card-header flex-between">
        <h3>
            رسالة من: {{ $message->name }}
            <span class="badge {{ $message->status_color }} ms-2">{{ $message->status_label }}</span>
        </h3>
        <a href="{{ route('admin.messages.index') }}" class="btn btn-outline btn-sm">
            <i class="fas fa-arrow-right"></i> العودة للرسائل
        </a>
    </div>
    <div class="card-body">
        <div class="message-detail-grid">
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-user"></i> الاسم</span>
                <span class="detail-value">{{ $message->name }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-envelope"></i> البريد الإلكتروني</span>
                <span class="detail-value">
                    <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-phone"></i> رقم الجوال</span>
                <span class="detail-value">
                    <a href="tel:{{ $message->phone }}">{{ $message->phone }}</a>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-clock"></i> وقت الإرسال</span>
                <span class="detail-value">{{ $message->created_at->format('Y/m/d — H:i') }}</span>
            </div>
            <div class="detail-row span-2">
                <span class="detail-label"><i class="fas fa-comment-dots"></i> نص الرسالة</span>
                <div class="detail-message">{{ $message->message }}</div>
            </div>
        </div>

        {{-- Status Change Panel --}}
        <div class="admin-card mt-4" style="border:1px solid #e5e7eb;">
            <div class="card-header" style="padding:0.75rem 1rem;">
                <h4 style="margin:0;font-size:0.95rem;"><i class="fas fa-tags"></i> تغيير حالة الرسالة</h4>
            </div>
            <div class="card-body" style="padding:1rem;">
                <form action="{{ route('admin.messages.status', $message) }}" method="POST" class="d-flex" style="gap:0.75rem;align-items:center;flex-wrap:wrap;">
                    @csrf @method('PATCH')
                    <label style="font-weight:600;margin:0;">الحالة الحالية:</label>
                    <select name="status" class="form-control" style="width:auto;min-width:150px;">
                        <option value="new"       {{ $message->status === 'new'       ? 'selected' : '' }}>🔔 جديدة</option>
                        <option value="read"      {{ $message->status === 'read'      ? 'selected' : '' }}>👁 مقروءة</option>
                        <option value="completed" {{ $message->status === 'completed' ? 'selected' : '' }}>✅ مكتملة</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> حفظ الحالة</button>
                </form>
            </div>
        </div>

        <div class="message-actions mt-4">
            <a href="https://wa.me/{{ preg_replace('/\D/', '', $message->phone) }}?text={{ rawurlencode('السلام عليكم ' . $message->name . '، شكراً لتواصلك معنا.') }}"
               target="_blank" class="btn btn-primary">
                <i class="fab fa-whatsapp"></i> رد عبر واتساب
            </a>
            <a href="mailto:{{ $message->email }}" class="btn btn-outline">
                <i class="fas fa-envelope"></i> رد عبر البريد
            </a>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" style="display:inline;"
                  onsubmit="return confirm('هل تريد حذف هذه الرسالة؟')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger-outline">
                    <i class="fas fa-trash"></i> حذف الرسالة
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
