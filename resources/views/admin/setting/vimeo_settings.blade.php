@extends('layouts.admin')
@push('title', get_phrase('Vimeo Beallitasok'))
@push('meta')@endpush
@push('css')@endpush
@section('content')
    <!-- Main section header and breadcrumb -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-4 px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-play-alt me-2"></i>
                    {{ get_phrase('Vimeo Beallitasok') }}
                </h4>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Domain Settings Form -->
        <div class="col-xl-6">
            <div class="ol-card p-4">
                <h3 class="title text-14px mb-3">{{ get_phrase('Domain Beallitasok') }}</h3>
                <div class="ol-card-body">
                    <form class="required-form" action="{{ route('admin.vimeo.settings.update') }}" method="post">
                        @csrf
                        <div class="fpb-7 mb-3">
                            <label class="form-label ol-form-label" for="vimeo_allowed_domains">
                                {{ get_phrase('Engedelyezett Domainek') }}<span>*</span>
                            </label>
                            <textarea name="vimeo_allowed_domains" id="vimeo_allowed_domains" class="form-control ol-form-control" rows="5" required>{{ get_settings('vimeo_allowed_domains') ?? parse_url(config('app.url'), PHP_URL_HOST) }}</textarea>
                            <small class="text-muted">
                                {{ get_phrase('Ezek a domainek szerepeljenek a Vimeo video privacy beallitasaiban') }}<br>
                                {{ get_phrase('Soronkent egy domain') }}
                            </small>
                        </div>

                        <button type="submit" class="btn ol-btn-primary">
                            {{ get_phrase('Mentes') }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- URL Format Information -->
            <div class="ol-card p-4 mt-4">
                <h3 class="title text-14px mb-3">{{ get_phrase('Vimeo URL Formatum') }}</h3>
                <div class="ol-card-body">
                    <p class="mb-2">{{ get_phrase('Elfogadott URL formatumok') }}:</p>
                    <ul class="list-unstyled ms-3">
                        <li class="mb-2">
                            <code class="bg-light p-1 rounded">https://vimeo.com/VIDEO_ID</code>
                        </li>
                        <li class="mb-2">
                            <code class="bg-light p-1 rounded">https://player.vimeo.com/video/VIDEO_ID</code>
                        </li>
                    </ul>
                    <div class="alert alert-info mt-3 mb-0">
                        <i class="fi-rr-info me-2"></i>
                        <strong>{{ get_phrase('Privat videok') }}:</strong>
                        {{ get_phrase('Privat videokhoz hash szukseges az URL-ben') }}:
                        <code class="bg-light p-1 rounded">https://vimeo.com/VIDEO_ID/HASH</code>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vimeo Privacy Guide -->
        <div class="col-xl-6">
            <div class="ol-card p-4">
                <h3 class="title text-14px mb-3">
                    <i class="fi-rr-shield-check me-2"></i>
                    {{ get_phrase('Vimeo Domain Korlatozas Beallitasa') }}
                </h3>
                <div class="ol-card-body">
                    <div class="alert alert-warning mb-4">
                        <i class="fi-rr-exclamation me-2"></i>
                        <strong>{{ get_phrase('Fontos') }}:</strong>
                        {{ get_phrase('Minden uj videonal be kell allitani a domain korlatozast') }}!
                    </div>

                    <p class="mb-3">{{ get_phrase('Kovesse az alabbi lepeseket minden feloltott videon') }}:</p>

                    <ol class="list-group list-group-numbered mb-4">
                        <li class="list-group-item border-0 ps-0">
                            {{ get_phrase('Jelentkezzen be a Vimeo fiokjaba') }}
                            <a href="https://vimeo.com/log_in" target="_blank" class="text-primary ms-1">
                                <i class="fi-rr-external-link-alt"></i>
                            </a>
                        </li>
                        <li class="list-group-item border-0 ps-0">
                            {{ get_phrase('Valassza ki a videot, majd kattintson a Settings gombra') }}
                        </li>
                        <li class="list-group-item border-0 ps-0">
                            {{ get_phrase('A Privacy fulre navigaljon') }}
                        </li>
                        <li class="list-group-item border-0 ps-0">
                            {{ get_phrase('A Where can this video be embedded opcional valassza') }}: <strong>"Specific domains"</strong>
                        </li>
                        <li class="list-group-item border-0 ps-0">
                            {{ get_phrase('Adja hozza a kovetkezo domaineket') }}:
                            <div class="bg-light p-2 rounded mt-2">
                                @php
                                    $domains = get_settings('vimeo_allowed_domains') ?? parse_url(config('app.url'), PHP_URL_HOST);
                                    $domainList = array_filter(array_map('trim', explode("\n", $domains)));
                                @endphp
                                @foreach($domainList as $domain)
                                    <code class="d-block mb-1">{{ $domain }}</code>
                                @endforeach
                            </div>
                        </li>
                        <li class="list-group-item border-0 ps-0">
                            {{ get_phrase('Mentse a beallitasokat') }}
                        </li>
                    </ol>

                    <div class="border-top pt-3">
                        <p class="mb-2"><strong>{{ get_phrase('Tovabbi informacio') }}:</strong></p>
                        <a href="https://help.vimeo.com/hc/en-us/articles/12426612046865-Privacy-settings-overview" target="_blank" class="btn btn-outline-secondary btn-sm">
                            <i class="fi-rr-external-link-alt me-1"></i>
                            {{ get_phrase('Vimeo Privacy dokumentacio') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Copy Section -->
            <div class="ol-card p-4 mt-4">
                <h3 class="title text-14px mb-3">{{ get_phrase('Gyors masolas') }}</h3>
                <div class="ol-card-body">
                    <p class="mb-2">{{ get_phrase('Masolja ki az engedelyezett domaineket') }}:</p>
                    <div class="input-group">
                        <input type="text" id="domains-copy" class="form-control ol-form-control"
                               value="{{ implode(', ', $domainList) }}" readonly>
                        <button class="btn ol-btn-secondary" type="button" onclick="copyDomains()">
                            <i class="fi-rr-copy"></i>
                        </button>
                    </div>
                    <small class="text-muted">{{ get_phrase('Kattintson a gombra a masolashoz') }}</small>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
<script>
    "use strict";

    function copyDomains() {
        var copyText = document.getElementById("domains-copy");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(copyText.value);

        // Show feedback
        toastr.success('{{ get_phrase("Domainek masolva a vagolapra") }}');
    }
</script>
@endpush
