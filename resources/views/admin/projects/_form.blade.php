{{-- Shared form fields for create & edit --}}
<div class="form-grid">
    <div class="form-group span-2">
        <label for="title">اسم المشروع <span class="required">*</span></label>
        <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $project->title ?? '') }}" required placeholder="مثال: مشروع مجمع سكني الفخامة">
        @error('title')<div class="field-error">{{ $message }}</div>@enderror
    </div>

    <div class="form-group span-2">
        <label for="description">وصف المشروع</label>
        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror"
                  placeholder="وصف مختصر للمشروع...">{{ old('description', $project->description ?? '') }}</textarea>
        @error('description')<div class="field-error">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="type">نوع الوسائط <span class="required">*</span></label>
        <select id="type" name="type" class="form-control @error('type') is-invalid @enderror" required>
            <option value="image" {{ old('type', $project->type ?? '') === 'image' ? 'selected' : '' }}>📷 صورة</option>
            <option value="video" {{ old('type', $project->type ?? '') === 'video' ? 'selected' : '' }}>🎬 فيديو</option>
        </select>
        @error('type')<div class="field-error">{{ $message }}</div>@enderror
    </div>

    {{-- Thumbnail --}}
    <div class="form-group span-2">
        <label>الصورة المصغرة (Thumbnail)</label>
        <div class="upload-tabs">
            <button type="button" class="upload-tab-btn active" data-target="thumb-file-wrap">📁 رفع من الجهاز</button>
            <button type="button" class="upload-tab-btn" data-target="thumb-url-wrap">🔗 رابط خارجي</button>
        </div>
        <div id="thumb-file-wrap" class="upload-tab-content mt-2">
            <input type="file" id="thumbnail_file" name="thumbnail_file" class="form-control @error('thumbnail_file') is-invalid @enderror"
                   accept="image/jpeg,image/png,image/jpg,image/webp">
            <small class="help-text">الصيغ المدعومة: JPEG, PNG, JPG, WebP — بحد أقصى 5 ميجابايت</small>
            @error('thumbnail_file')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div id="thumb-url-wrap" class="upload-tab-content mt-2" style="display:none;">
            <input type="url" id="thumbnail" name="thumbnail" class="form-control @error('thumbnail') is-invalid @enderror"
                   value="{{ old('thumbnail', $project->thumbnail ?? '') }}" placeholder="https://...">
            @error('thumbnail')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        {{-- show current thumbnail --}}
        @php
            $currentThumb = null;
            if (!empty($project->thumbnail_path ?? '')) {
                $currentThumb = asset('storage/' . $project->thumbnail_path);
            } elseif (!empty($project->thumbnail ?? '')) {
                $currentThumb = $project->thumbnail;
            }
        @endphp
        @if($currentThumb)
            <div class="preview-img mt-2">
                <p class="help-text mb-1">الصورة الحالية:</p>
                <img src="{{ $currentThumb }}" alt="preview" style="max-height:120px;border-radius:8px;">
            </div>
        @endif
    </div>

    {{-- Media (Video for video type / Image for image type) --}}
    <div class="form-group span-2" id="media-section">
        <label id="media-label">الوسائط الرئيسية</label>
        <div class="upload-tabs" id="video-tabs">
            <button type="button" class="upload-tab-btn active" data-target="media-file-wrap">📁 رفع فيديو من الجهاز</button>
            <button type="button" class="upload-tab-btn" data-target="media-url-wrap">🔗 رابط YouTube أو خارجي</button>
        </div>
        <div id="media-file-wrap" class="upload-tab-content mt-2">
            <input type="file" id="media_file" name="media_file" class="form-control @error('media_file') is-invalid @enderror"
                   accept="video/mp4,video/mov,video/avi,video/webm">
            <small class="help-text">الصيغ المدعومة: MP4, MOV, AVI, WebM — بحد أقصى 100 ميجابايت</small>
            @error('media_file')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div id="media-url-wrap" class="upload-tab-content mt-2" style="display:none;">
            <input type="url" id="media_url" name="media_url" class="form-control @error('media_url') is-invalid @enderror"
                   value="{{ old('media_url', $project->media_url ?? '') }}" placeholder="https://youtube.com/... أو رابط مباشر">
            <small class="help-text">للفيديو: رابط يوتيوب أو MP4 مباشر. للصورة: رابط مباشر للصورة.</small>
            @error('media_url')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        @if(!empty($project->media_url ?? ''))
            <p class="help-text mt-1">الوسائط الحالية: <code>{{ Str::limit($project->media_url, 60) }}</code></p>
        @endif
    </div>

    <div class="form-group">
        <div class="toggle-wrap">
            <label class="toggle-label">
                <input type="checkbox" name="is_published" id="is_published" value="1"
                    {{ old('is_published', ($project->is_published ?? true) ? '1' : '0') == '1' ? 'checked' : '' }}>
                <span class="toggle-slider"></span>
            </label>
            <label for="is_published" style="cursor:pointer;">نشر المشروع على الموقع</label>
        </div>
    </div>
</div>

<script>
// Upload tab toggle
document.querySelectorAll('.upload-tab-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const targetId = this.dataset.target;
        // find siblings (parent .upload-tabs > buttons)
        const tabsContainer = this.parentElement;
        tabsContainer.querySelectorAll('.upload-tab-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        // hide all tab content siblings (next siblings of tabsContainer)
        const parent = tabsContainer.parentElement;
        parent.querySelectorAll('.upload-tab-content').forEach(el => el.style.display = 'none');
        document.getElementById(targetId).style.display = '';
    });
});

// Toggle video vs image media section label based on type
const typeSelect = document.getElementById('type');
function updateMediaSection() {
    const isVideo = typeSelect.value === 'video';
    document.getElementById('video-tabs').style.display = isVideo ? '' : 'none';
    document.getElementById('media-label').textContent = isVideo ? 'الفيديو الرئيسي' : 'الصورة الرئيسية (رابط)';
    // For image type: only URL input matters (no file upload for image media)
    document.getElementById('media-file-wrap').style.display = isVideo ? '' : 'none';
    if (!isVideo) {
        document.getElementById('media-url-wrap').style.display = '';
    }
}
if (typeSelect) {
    typeSelect.addEventListener('change', updateMediaSection);
    updateMediaSection();
}
</script>
