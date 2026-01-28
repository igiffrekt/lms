<input type="hidden" name="lesson_type" value="vimeo-url">
<input type="hidden" name="lesson_provider" value="vimeo">

<!-- Domain restriction reminder (TAN-01) -->
<div class="alert alert-info mb-3">
    <i class="fi-rr-info me-2"></i>
    <strong>{{ get_phrase('Emlekeztetõ') }}:</strong>
    {{ get_phrase('Allitsa be a video domain korlatozasat a Vimeo-n') }}!
    <a href="{{ route('admin.vimeo.settings') }}" class="alert-link">
        {{ get_phrase('Vimeo beallitasok megtekintese') }} <i class="fi-rr-external-link-alt"></i>
    </a>
</div>

<div class="form-group mb-2">
    <label class="form-label ol-form-label">{{ get_phrase('Video url') }}</label>
    <input value="{{ $lessons->lesson_src }}" type="text" id="video_url" onblur="ajax_get_video_details(this.value); validateVimeoUrl(this);" name="lesson_src" class="form-control ol-form-control" placeholder="https://vimeo.com/VIDEO_ID">
    <small class="form-label text-muted text-12px mb-0">
        {{ get_phrase('Hasznaljon Vimeo URL-t') }}: https://vimeo.com/VIDEO_ID {{ get_phrase('vagy') }} https://player.vimeo.com/video/VIDEO_ID
    </small>
    <small class="form-label text-danger text-12px d-hidden mb-0" id="invalid_url">{{ get_phrase('Ervenytelen Vimeo URL formatum') }}</small>
    <small class="form-label text-success text-12px d-hidden mb-0" id="valid_url"><i class="fi-rr-check"></i> {{ get_phrase('Ervenyes Vimeo URL') }}</small>
</div>

<div class="form-group mb-2">
    <label class="form-label ol-form-label">{{ get_phrase('Duration') }}</label>
    <small class="form-label text-12px d-hidden mb-0" id="perloader"><i class="fi-rr-loading mdi-loading "></i> {{get_phrase('Analyzing')}}....</small>
    <input default-seconds="{{ duration_to_seconds($lessons->duration) }}" type="text" name="duration" id="duration" class="form-control ol-form-control" readonly>
</div>

<script>
    "use strict";
    initializeDurationPickers(["#duration"]);

    /**
     * Client-side Vimeo URL validation
     * Validates URL format before form submission
     */
    function validateVimeoUrl(input) {
        var url = input.value.trim();
        var invalidEl = document.getElementById('invalid_url');
        var validEl = document.getElementById('valid_url');

        // Vimeo URL regex pattern - matches vimeo.com/ID or player.vimeo.com/video/ID
        // Also supports private video URLs with hash: vimeo.com/ID/HASH
        var vimeoPattern = /^https?:\/\/(www\.)?(vimeo\.com|player\.vimeo\.com)\/(video\/)?[\d]+(\/[a-zA-Z0-9]+)?(\?.*)?$/;

        if (url === '') {
            invalidEl.classList.add('d-hidden');
            validEl.classList.add('d-hidden');
            return true;
        }

        if (vimeoPattern.test(url)) {
            invalidEl.classList.add('d-hidden');
            validEl.classList.remove('d-hidden');
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
            return true;
        } else {
            invalidEl.classList.remove('d-hidden');
            validEl.classList.add('d-hidden');
            input.classList.add('is-invalid');
            input.classList.remove('is-valid');
            return false;
        }
    }

    // Validate existing URL on page load
    document.addEventListener('DOMContentLoaded', function() {
        var urlInput = document.getElementById('video_url');
        if (urlInput && urlInput.value.trim() !== '') {
            validateVimeoUrl(urlInput);
        }

        // Validate on form submit
        var form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                if (urlInput && urlInput.value.trim() !== '' && !validateVimeoUrl(urlInput)) {
                    e.preventDefault();
                    toastr.error('{{ get_phrase("Ervenytelen Vimeo URL formatum") }}');
                }
            });
        }
    });
</script>