@extends('layouts.admin')

@section('content')
<div class="section-title-wrap">
    <h2>الإعدادات العامة</h2>
    <p>تحكم في معلومات الموقع، التواصل، والمحتوى الرئيسي</p>
</div>

@include('admin.partials.alerts')

<form action="{{ route('admin.settings.update') }}" method="POST" class="admin-form">
    @csrf

    {{-- Contact Info --}}
    <div class="admin-card mb-4">
        <div class="card-header"><h3><i class="fas fa-info-circle"></i> معلومات الموقع والتواصل</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group span-2">
                    <label for="site_name">اسم الموقع / المؤسسة <span class="required">*</span></label>
                    <input type="text" id="site_name" name="site_name" class="form-control @error('site_name') is-invalid @enderror"
                           value="{{ old('site_name', $settings['site_name']) }}" required>
                    @error('site_name')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="phone">رقم الهاتف <span class="required">*</span></label>
                    <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $settings['phone']) }}" dir="ltr" required>
                    @error('phone')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="whatsapp">رقم الواتساب (أرقام فقط) <span class="required">*</span></label>
                    <input type="text" id="whatsapp" name="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror"
                           value="{{ old('whatsapp', $settings['whatsapp']) }}" dir="ltr" placeholder="966500000000" required>
                    <small class="help-text">بدون + أو مسافات. مثال: 966500000000</small>
                    @error('whatsapp')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="email">البريد الإلكتروني <span class="required">*</span></label>
                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $settings['email']) }}" dir="ltr" required>
                    @error('email')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group span-2">
                    <label for="address">العنوان</label>
                    <input type="text" id="address" name="address" class="form-control"
                           value="{{ old('address', $settings['address']) }}">
                </div>
            </div>
        </div>
    </div>

    {{-- Social Media --}}
    <div class="admin-card mb-4">
        <div class="card-header"><h3><i class="fas fa-share-alt"></i> روابط التواصل الاجتماعي</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label for="twitter_url"><i class="fab fa-twitter text-primary"></i> تويتر / X</label>
                    <input type="url" id="twitter_url" name="twitter_url" class="form-control"
                           value="{{ old('twitter_url', $settings['twitter_url']) }}" dir="ltr" placeholder="https://twitter.com/...">
                    @error('twitter_url')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="instagram_url"><i class="fab fa-instagram text-primary"></i> انستجرام</label>
                    <input type="url" id="instagram_url" name="instagram_url" class="form-control"
                           value="{{ old('instagram_url', $settings['instagram_url']) }}" dir="ltr" placeholder="https://instagram.com/...">
                    @error('instagram_url')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="linkedin_url"><i class="fab fa-linkedin text-primary"></i> لينكد إن</label>
                    <input type="url" id="linkedin_url" name="linkedin_url" class="form-control"
                           value="{{ old('linkedin_url', $settings['linkedin_url']) }}" dir="ltr" placeholder="https://linkedin.com/...">
                    @error('linkedin_url')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="snapchat_url"><i class="fab fa-snapchat text-primary"></i> سناب شات</label>
                    <input type="url" id="snapchat_url" name="snapchat_url" class="form-control"
                           value="{{ old('snapchat_url', $settings['snapchat_url']) }}" dir="ltr" placeholder="https://snapchat.com/...">
                    @error('snapchat_url')<div class="field-error">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Site Content --}}
    <div class="admin-card mb-4">
        <div class="card-header"><h3><i class="fas fa-edit"></i> محتوى الصفحة الرئيسية</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group span-2">
                    <label for="hero_title">عنوان البانر الرئيسي</label>
                    <input type="text" id="hero_title" name="hero_title" class="form-control"
                           value="{{ old('hero_title', $settings['hero_title']) }}">
                </div>
                <div class="form-group span-2">
                    <label for="hero_desc">وصف البانر الرئيسي</label>
                    <textarea id="hero_desc" name="hero_desc" rows="2" class="form-control">{{ old('hero_desc', $settings['hero_desc']) }}</textarea>
                </div>
                <div class="form-group span-2">
                    <label for="about_text">نص قسم "نبذة عنّا"</label>
                    <textarea id="about_text" name="about_text" rows="4" class="form-control">{{ old('about_text', $settings['about_text']) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary btn-large">
            <i class="fas fa-save"></i> حفظ جميع الإعدادات
        </button>
    </div>
</form>
@endsection
