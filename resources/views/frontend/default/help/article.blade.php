@extends('layouts.default')
@push('title', get_phrase($articleData['title']) . ' - ' . get_phrase('Segítség'))
@push('meta')@endpush
@push('css')
<style>
    .help-sidebar {
        background: #fff;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        position: sticky;
        top: 100px;
    }
    .help-sidebar-title {
        font-size: 14px;
        font-weight: 600;
        color: #6b7385;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 16px;
    }
    .help-sidebar-category {
        margin-bottom: 20px;
    }
    .help-sidebar-category-title {
        font-size: 15px;
        font-weight: 600;
        color: #192335;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
    }
    .help-sidebar-category-title i {
        margin-right: 8px;
        color: #6366f1;
    }
    .help-sidebar-articles {
        list-style: none;
        padding: 0;
        margin: 0 0 0 24px;
    }
    .help-sidebar-articles li {
        margin-bottom: 6px;
    }
    .help-sidebar-articles a {
        font-size: 14px;
        color: #6b7385;
        text-decoration: none;
        transition: color 0.2s;
    }
    .help-sidebar-articles a:hover,
    .help-sidebar-articles a.active {
        color: #6366f1;
    }
    .help-sidebar-articles a.active {
        font-weight: 600;
    }
    .help-content {
        background: #fff;
        border-radius: 12px;
        padding: 32px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .help-content-title {
        font-size: 28px;
        font-weight: 600;
        color: #192335;
        margin-bottom: 8px;
    }
    .help-content-category {
        font-size: 14px;
        color: #6366f1;
        margin-bottom: 24px;
    }
    .help-content-body {
        color: #4a5568;
        font-size: 16px;
        line-height: 1.8;
    }
    .help-content-body h2 {
        font-size: 20px;
        font-weight: 600;
        color: #192335;
        margin-top: 32px;
        margin-bottom: 16px;
    }
    .help-content-body h3 {
        font-size: 18px;
        font-weight: 600;
        color: #192335;
        margin-top: 24px;
        margin-bottom: 12px;
    }
    .help-content-body ul, .help-content-body ol {
        margin-bottom: 16px;
        padding-left: 24px;
    }
    .help-content-body li {
        margin-bottom: 8px;
    }
    .help-content-body p {
        margin-bottom: 16px;
    }
    .help-step {
        background: #f8fafc;
        border-left: 4px solid #6366f1;
        padding: 16px 20px;
        margin-bottom: 16px;
        border-radius: 0 8px 8px 0;
    }
    .help-step-number {
        font-weight: 700;
        color: #6366f1;
        margin-right: 8px;
    }
    .help-tip {
        background: #fef3c7;
        border-left: 4px solid #f59e0b;
        padding: 16px 20px;
        margin: 24px 0;
        border-radius: 0 8px 8px 0;
    }
    .help-tip-title {
        font-weight: 600;
        color: #92400e;
        margin-bottom: 8px;
    }
    .help-back-link {
        display: inline-flex;
        align-items: center;
        color: #6366f1;
        text-decoration: none;
        font-weight: 500;
        margin-bottom: 24px;
    }
    .help-back-link:hover {
        color: #4f46e5;
    }
    .help-back-link i {
        margin-right: 8px;
    }
</style>
@endpush
@section('content')
    <!-- Start Breadcrumb -->
    <section class="py-56" data-background="{{ asset('assets/frontend/images/breadcrumb.png') }}">
        <div class="container">
            <ul class="ul-ol d-flex align-items-center cg-17 pb-20 flex-wrap">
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
                    <a href="{{ route('help.index') }}" class="fz-16 fw-500 lh-30 text-white">{{ get_phrase('Segítség') }}</a>
                </li>
                <li class="d-flex align-items-center cg-12">
                    <div class="d-flex">
                        <img src="{{ asset('assets/frontend/images/icon/arrow-right-white.svg') }}" alt="" />
                    </div>
                    <p class="fz-16 fw-500 lh-30 text-white">{{ get_phrase($categoryData['title']) }}</p>
                </li>
                <li class="d-flex align-items-center cg-12">
                    <div class="d-flex">
                        <img src="{{ asset('assets/frontend/images/icon/arrow-right-white.svg') }}" alt="" />
                    </div>
                    <p class="fz-16 fw-500 lh-30 text-white">{{ get_phrase($articleData['title']) }}</p>
                </li>
            </ul>
            <h4 class="fz-56 fw-600 lh-64 text-white">{{ get_phrase($articleData['title']) }}</h4>
        </div>
    </section>
    <!-- End Breadcrumb -->

    <!-- Help Article Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3 mb-4 mb-lg-0">
                    <div class="help-sidebar">
                        <h4 class="help-sidebar-title">{{ get_phrase('Kategóriák') }}</h4>
                        @foreach($allCategories as $catSlug => $cat)
                            <div class="help-sidebar-category">
                                <div class="help-sidebar-category-title">
                                    <i class="{{ $cat['icon'] }}"></i>
                                    {{ get_phrase($cat['title']) }}
                                </div>
                                <ul class="help-sidebar-articles">
                                    @foreach($cat['articles'] as $artSlug => $art)
                                        <li>
                                            <a href="{{ route('help.show', [$catSlug, $artSlug]) }}"
                                               class="{{ $catSlug === $category && $artSlug === $article ? 'active' : '' }}">
                                                {{ get_phrase($art['title']) }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9">
                    <div class="help-content">
                        <a href="{{ route('help.index') }}" class="help-back-link">
                            <i class="fi-rr-arrow-left"></i>
                            {{ get_phrase('Vissza a Segítséghez') }}
                        </a>

                        <h1 class="help-content-title">{{ get_phrase($articleData['title']) }}</h1>
                        <div class="help-content-category">
                            <i class="{{ $categoryData['icon'] }}"></i>
                            {{ get_phrase($categoryData['title']) }}
                        </div>

                        <div class="help-content-body">
                            @include('frontend.default.' . $articleData['content'])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('js')@endpush
