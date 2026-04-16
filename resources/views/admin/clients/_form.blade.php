{{-- Shared client form fields --}}
<div class="form-grid">
    <div class="form-group span-2">
        <label for="name">اسم الشريك / الشركة <span class="required">*</span></label>
        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $client->name ?? '') }}" required placeholder="مثال: شركة الأفق">
        @error('name')<div class="field-error">{{ $message }}</div>@enderror
    </div>

    <div class="form-group span-2">
        <label for="logo_file">شعار الشريك (صورة)</label>
        <input type="file" id="logo_file" name="logo_file"
               class="form-control @error('logo_file') is-invalid @enderror"
               accept="image/jpeg,image/png,image/jpg,image/webp,image/svg+xml">
        <small class="help-text">الصيغ المدعومة: JPEG, PNG, JPG, WebP, SVG — بحد أقصى 2 ميجابايت</small>
        @error('logo_file')<div class="field-error">{{ $message }}</div>@enderror

        {{-- Show current logo --}}
        @php
            $logoSrc = null;
            if (!empty($client->logo_path ?? '')) {
                $logoSrc = asset('storage/' . $client->logo_path);
            } elseif (!empty($client->logo_url ?? '')) {
                $logoSrc = $client->logo_url;
            }
        @endphp
        @if($logoSrc)
            <div class="preview-img mt-2">
                <p class="help-text mb-1">الشعار الحالي:</p>
                <img src="{{ $logoSrc }}" alt="{{ $client->name ?? '' }}"
                     style="max-height:80px;max-width:160px;border-radius:8px;border:1px solid #eee;padding:4px;background:#fff;">
            </div>
        @endif
    </div>

    <div class="form-group">
        <label for="sort_order">الترتيب</label>
        <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
               value="{{ old('sort_order', $client->sort_order ?? 0) }}">
    </div>

    <div class="form-group">
        <div class="toggle-wrap">
            <label class="toggle-label">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                    {{ old('is_active', ($client->is_active ?? true) ? '1' : '0') == '1' ? 'checked' : '' }}>
                <span class="toggle-slider"></span>
            </label>
            <label for="is_active" style="cursor:pointer;">نشط (يظهر في الموقع)</label>
        </div>
    </div>
</div>
