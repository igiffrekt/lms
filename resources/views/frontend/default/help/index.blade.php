@extends('layouts.default')
@push('title', get_phrase('Segitseg'))
@push('meta')@endpush
@push('css')
<style>
    .help-category-card {
        background: #fff;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        height: 100%;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .help-category-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
    .help-category-icon {
        width: 56px;
        height: 56px;
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
    }
    .help-category-icon i {
        font-size: 24px;
        color: #fff;
    }
    .help-category-title {
        font-size: 20px;
        font-weight: 600;
        color: #192335;
        margin-bottom: 16px;
    }
    .help-article-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .help-article-list li {
        margin-bottom: 8px;
    }
    .help-article-list a {
        color: #6b7385;
        text-decoration: none;
        font-size: 15px;
        display: flex;
        align-items: center;
        transition: color 0.2s;
    }
    .help-article-list a:hover {
        color: #6366f1;
    }
    .help-article-list a i {
        margin-right: 8px;
        font-size: 12px;
    }
    .help-intro {
        max-width: 700px;
        margin: 0 auto 48px;
        text-align: center;
    }
    .help-intro p {
        color: #6b7385;
        font-size: 16px;
        line-height: 1.7;
    }
</style>
@endpush
@section('content')
    <!-- Start Breadcrumb -->
    <section class="py-56" data-background="{{ asset('assets/frontend/images/breadcrumb.png') }}">
        <div class="container">
            <ul class="ul-ol d-flex align-items-center cg-17 pb-20">
                <li class="d-flex align-items-center cg-12">
                    <div class="d-flex">
                        <img src="{{ asset('assets/frontend/images/icon/home.svg') }}" alt="" />
                    </div>
                    <a href="{{ route('home') }}" class="fz-16 fw-500 lh-30 text-white">{{ get_phrase('Home') }}</a>
                </li>
                <li class="d-flex align-items-center cg-12">
                    <div class="d-flex">
                        <img src="{{ asset('assets/frontend/images/icon/arrow-right-white.svg') }}" alt="" />
                    </div>
                    <p class="fz-16 fw-500 lh-30 text-white">{{ get_phrase('Segitseg') }}</p>
                </li>
            </ul>
            <h4 class="fz-56 fw-600 lh-64 text-white">{{ get_phrase('Felhasznaloi utmutato') }}</h4>
        </div>
    </section>
    <!-- End Breadcrumb -->

    <!-- Help Categories Section -->
    <section class="py-5">
        <div class="container">
            <div class="help-intro">
                <h2 class="mb-3">{{ get_phrase('Miben segithetunk?') }}</h2>
                <p>
                    {{ get_phrase('Valasszon az alabbi kategoriak kozul, hogy megtalalhassa a keresett informaciokat. Ha tovabbra is kerdesei vannak, keressen minket bizalommal.') }}
                </p>
            </div>

            <div class="row g-4">
                @foreach($categories as $slug => $category)
                    <div class="col-lg-3 col-md-6">
                        <div class="help-category-card">
                            <div class="help-category-icon">
                                <i class="{{ $category['icon'] }}"></i>
                            </div>
                            <h3 class="help-category-title">{{ get_phrase($category['title']) }}</h3>
                            <ul class="help-article-list">
                                @foreach($category['articles'] as $articleSlug => $article)
                                    <li>
                                        <a href="{{ route('help.show', [$slug, $articleSlug]) }}">
                                            <i class="fi-rr-angle-small-right"></i>
                                            {{ get_phrase($article['title']) }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- End Help Categories Section -->

    <!-- Quick Links Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mx-auto text-center">
                    <h3 class="mb-4">{{ get_phrase('Nem talalta amit keresett?') }}</h3>
                    <p class="text-muted mb-4">
                        {{ get_phrase('Ha nem talalta meg a valaszt a kerdesere, lepjen kapcsolatba velunk es szivesen segitunk.') }}
                    </p>
                    <a href="{{ route('contact.us') }}" class="eBtn btn gradient">
                        {{ get_phrase('Kapcsolatfelvetel') }}
                        <i class="fa-solid fa-arrow-right-long ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('js')@endpush
