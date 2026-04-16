{{-- Reusable alert component for admin views --}}
@if(session('success'))
    <div class="alert-banner alert-success-banner" role="alert" id="flashAlert">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
        <button class="alert-close" onclick="document.getElementById('flashAlert').remove()" aria-label="إغلاق">
            <i class="fas fa-times"></i>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert-banner alert-error-banner" role="alert" id="flashAlert">
        <i class="fas fa-exclamation-circle"></i>
        <span>{{ session('error') }}</span>
        <button class="alert-close" onclick="document.getElementById('flashAlert').remove()" aria-label="إغلاق">
            <i class="fas fa-times"></i>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="alert-banner alert-error-banner" role="alert">
        <i class="fas fa-exclamation-triangle"></i>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
