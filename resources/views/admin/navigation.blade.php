@php $current_route = Route::currentRouteName(); @endphp

<div class="sidebar-logo-area">
    <a href="#" class="sidebar-logos">
        <img class="sidebar-logo-lg" height="50px" src="{{ get_image(get_frontend_settings('dark_logo')) }}"
            alt="">
        <img class="sidebar-logo-sm" height="40px" src="{{ get_image(get_frontend_settings('favicon')) }}" alt="">
    </a>
    <button class="sidebar-cross menu-toggler d-block d-lg-none">
        <span class="fi-rr-cross"></span>
    </button>
</div>
<h3 class="sidebar-title fs-12px px-30px pb-20px text-uppercase mt-4">{{ get_phrase('Main Menu') }}</h3>
<div class="sidebar-nav-area">
    <nav class="sidebar-nav">
        <ul class="px-14px pb-24px">

            @if (has_permission('admin.dashboard'))
                <li class="sidebar-first-li {{ $current_route == 'admin.dashboard' ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <span class="icon fi-rr-house-blank"></span>
                        <div class="text">
                            <span>{{ get_phrase('Dashboard') }}</span>
                        </div>
                    </a>
                </li>
            @endif


            @if (has_permission('admin.categories'))
                <li class="sidebar-first-li {{ $current_route == 'admin.categories' ? 'active' : '' }}">
                    <a href="{{ route('admin.categories') }}">
                        <span class="icon fi-rr-chart-tree-map"></span>
                        <div class="text">
                            <span>{{ get_phrase('Category') }}</span>
                        </div>
                    </a>
                </li>
            @endif


            @if (has_permission('admin.courses'))
                <li class="sidebar-first-li first-li-have-sub @if (
                    $current_route == 'admin.courses' ||
                        $current_route == 'admin.course.create' ||
                        $current_route == 'admin.course.edit' ||
                        $current_route == 'admin.coupons' ||
                        $current_route == 'admin.course-requirements.index' ||
                        $current_route == 'admin.course-requirements.create' ||
                        $current_route == 'admin.course-requirements.edit') active showMenu @endif">
                    <a href="javascript:void(0);">
                        <span class="icon fi fi-rr-e-learning"></span>
                        <div class="text">
                            <span>{{ get_phrase('Course') }}</span>
                        </div>
                    </a>
                    <ul class="first-sub-menu">
                        <li class="first-sub-menu-title fs-14px mb-18px">{{ get_phrase('Course') }}</li>
                        <li class="sidebar-second-li {{ $current_route == 'admin.courses' || $current_route == 'admin.course.edit' ? 'active' : '' }}">
                            <a href="{{ route('admin.courses') }}">{{ get_phrase('Manage Courses') }}</a>
                        </li>
                        <li class="sidebar-second-li {{ $current_route == 'admin.course.create' ? 'active' : '' }}">
                            <a href="{{ route('admin.course.create') }}">{{ get_phrase('Add New Course') }}</a>
                        </li>
                        <li class="sidebar-second-li {{ $current_route == 'admin.coupons' ? 'active' : '' }}">
                            <a href="{{ route('admin.coupons') }}">{{ get_phrase('Coupons') }}</a>
                        </li>
                        <li class="sidebar-second-li {{ $current_route == 'admin.course-requirements.index' || $current_route == 'admin.course-requirements.create' || $current_route == 'admin.course-requirements.edit' ? 'active' : '' }}">
                            <a href="{{ route('admin.course-requirements.index') }}">{{ get_phrase('Kötelező tananyagok') }}</a>
                        </li>
                    </ul>
                </li>
            @endif

            @if (has_permission('admin.enroll.history') || has_permission('admin.student.enroll'))
                <li
                    class="sidebar-first-li first-li-have-sub {{ $current_route == 'admin.student.enroll' || $current_route == 'admin.enroll.history' ? 'active' : '' }}">
                    <a href="javascript:void(0);">
                        <span class="icon fi-rr-elevator"></span>
                        <div class="text">
                            <span>{{ get_phrase('Student enrollment') }}</span>
                        </div>
                    </a>
                    <ul class="first-sub-menu">
                        <li class="first-sub-menu-title fs-14px mb-18px">{{ get_phrase('Course enrollment') }}</li>

                        <li class="sidebar-second-li disabled-menu-item">
                            <span class="disabled-link">{{ get_phrase('Enrollment History') }}</span>
                        </li>
                        <li class="sidebar-second-li disabled-menu-item">
                            <span class="disabled-link">{{ get_phrase('Enroll student') }}</span>
                        </li>
                    </ul>
                </li>
            @endif


            @if (has_permission('admin.offline.payments') ||
                    has_permission('admin.revenue') ||
                    has_permission('admin.instructor.revenue') ||
                    has_permission('admin.purchase.history'))
                <li
                    class="sidebar-first-li first-li-have-sub {{ $current_route == 'admin.offline.payments' || $current_route == 'admin.revenue' || $current_route == 'admin.instructor.revenue' || $current_route == 'admin.purchase.history' || $current_route == 'admin.purchase.history.invoice' ? 'active' : '' }}">
                    <a href="javascript:void(0);">
                        <span class="icon fi-rr-comment-dollar"></span>
                        <div class="text">
                            <span>{{ get_phrase('Payment Report') }}</span>
                        </div>
                    </a>
                    <ul class="first-sub-menu">
                        <li class="first-sub-menu-title fs-14px mb-18px">{{ get_phrase('Payment Report') }}</li>

                        <li class="sidebar-second-li disabled-menu-item">
                            <span class="disabled-link">{{ get_phrase('Offline payments') }}</span>
                        </li>
                        <li class="sidebar-second-li disabled-menu-item">
                            <span class="disabled-link">{{ get_phrase('Admin Revenue') }}</span>
                        </li>
                        <li class="sidebar-second-li disabled-menu-item">
                            <span class="disabled-link">{{ get_phrase('Instructor Revenue') }}</span>
                        </li>
                        <li class="sidebar-second-li disabled-menu-item">
                            <span class="disabled-link">{{ get_phrase('Payment History') }}</span>
                        </li>
                    </ul>
                </li>
            @endif

            @if (has_permission('admin.admins.index') ||
                    has_permission('admin.instructor.index') ||
                    has_permission('admin.student.index') ||
                    has_permission('admin.user-groups.index'))
                <li class="sidebar-first-li first-li-have-sub @if (
                    $current_route == 'admin.instructor.index' ||
                        $current_route == 'admin.instructor.create' ||
                        $current_route == 'admin.instructor.edit' ||
                        $current_route == 'admin.instructor.setting' ||
                        $current_route == 'admin.admins.index' ||
                        $current_route == 'admin.admins.create' ||
                        $current_route == 'admin.admins.edit' ||
                        $current_route == 'admin.admins.permission' ||
                        $current_route == 'admin.student.index' ||
                        $current_route == 'admin.student.edit' ||
                        $current_route == 'admin.student.create' ||
                        $current_route == 'admin.user-groups.index' ||
                        $current_route == 'admin.user-group.create' ||
                        $current_route == 'admin.user-group.edit') active @endif">
                    <a href="javascript:void(0);">
                        <span class="icon fi-rr-users"></span>
                        <div class="text">
                            <span>{{ get_phrase('Users') }}</span>
                        </div>
                    </a>
                    <ul class="first-sub-menu">
                        <li class="first-sub-menu-title fs-14px mb-18px">{{ get_phrase('Users') }}</li>
                        @if (has_permission('admin.admins.index'))
                            <li
                                class="sidebar-second-li second-li-have-sub @if (
                                    $current_route == 'admin.admins.index' ||
                                        $current_route == 'admin.admins.create' ||
                                        $current_route == 'admin.admins.edit' ||
                                        $current_route == 'admin.admins.permission') active @endif">
                                <a href="javascript:void(0);">{{ get_phrase('Admin') }}</a>
                                <ul class="second-sub-menu">
                                    <li class="sidebar-third-li @if (
                                        $current_route == 'admin.admins.index' ||
                                            $current_route == 'admin.admins.permission' ||
                                            $current_route == 'admin.admins.edit') active @endif">
                                        <a
                                            href="{{ route('admin.admins.index') }}">{{ get_phrase('Manage Admin') }}</a>
                                    </li>
                                    <li class="sidebar-third-li @if ($current_route == 'admin.admins.create') active @endif">
                                        <a
                                            href="{{ route('admin.admins.create') }}">{{ get_phrase('Add New Admin') }}</a>
                                    </li>
                                </ul>
                            </li>
                        @endif

                        @if (has_permission('admin.instructor.index'))
                            <li
                                class="sidebar-second-li second-li-have-sub @if (
                                    $current_route == 'admin.instructor.index' ||
                                        $current_route == 'admin.instructor.create' ||
                                        $current_route == 'admin.instructor.edit' ||
                                        $current_route == 'admin.instructor.setting') active @endif">
                                <a href="javascript:void(0);">{{ get_phrase('Instructor') }}</a>
                                <ul class="second-sub-menu">
                                    <li class="sidebar-third-li @if ($current_route == 'admin.instructor.index' || $current_route == 'admin.instructor.edit') active @endif">
                                        <a
                                            href="{{ route('admin.instructor.index') }}">{{ get_phrase('Manage Instructors') }}</a>
                                    </li>
                                    <li class="sidebar-third-li @if ($current_route == 'admin.instructor.create') active @endif">
                                        <a
                                            href="{{ route('admin.instructor.create') }}">{{ get_phrase('Add new Instructor') }}</a>
                                    </li>
                                    <li class="sidebar-third-li @if ($current_route == 'admin.instructor.setting') active @endif">
                                        <a
                                            href="{{ route('admin.instructor.setting') }}">{{ get_phrase('Instructor Setting') }}</a>
                                    </li>
                                </ul>
                            </li>
                        @endif
                        @if (has_permission('admin.student.index'))
                            <li
                                class="sidebar-second-li second-li-have-sub @if (
                                    $current_route == 'admin.student.index' ||
                                        $current_route == 'admin.student.edit' ||
                                        $current_route == 'admin.student.create') active @endif">
                                <a href="javascript:void(0);">{{ get_phrase('Student') }}</a>
                                <ul class="second-sub-menu">
                                    <li class="sidebar-third-li @if ($current_route == 'admin.student.index' || $current_route == 'admin.student.edit') active @endif">
                                        <a
                                            href="{{ route('admin.student.index') }}">{{ get_phrase('Manage Students') }}</a>
                                    </li>
                                    <li class="sidebar-third-li @if ($current_route == 'admin.student.create') active @endif">
                                        <a
                                            href="{{ route('admin.student.create') }}">{{ get_phrase('Add new Student') }}</a>
                                    </li>
                                </ul>
                            </li>
                        @endif
                        @if (has_permission('admin.user-groups.index'))
                            <li class="sidebar-second-li @if ($current_route == 'admin.user-groups.index' || $current_route == 'admin.user-group.create' || $current_route == 'admin.user-group.edit') active @endif">
                                <a href="{{ route('admin.user-groups.index') }}">{{ get_phrase('Felhasználói csoportok') }}</a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            <li class="sidebar-first-li disabled-menu-item">
                <span class="disabled-link-parent">
                    <span class="icon fi-rr-messages"></span>
                    <div class="text">
                        <span>{{ get_phrase('Message') }}</span>
                    </div>
                </span>
            </li>

            <li class="sidebar-first-li disabled-menu-item">
                <span class="disabled-link-parent">
                    <span class="icon fi fi-br-portrait"></span>
                    <div class="text">
                        <span>{{ get_phrase('Contacts') }}</span>
                    </div>
                </span>
            </li>

            <li class="sidebar-first-li first-li-have-sub disabled-menu-item">
                <a href="javascript:void(0);">
                    <span class="icon fi fi-rr-blog-text"></span>
                    <div class="text">
                        <span>{{ get_phrase('Blogs') }}</span>
                    </div>
                </a>
                <ul class="first-sub-menu">
                    <li class="first-sub-menu-title fs-14px mb-18px">{{ get_phrase('Blogs') }}</li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Manage Blogs') }}</span>
                    </li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Pending Blogs') }}</span>
                    </li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Category') }}</span>
                    </li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Settings') }}</span>
                    </li>
                </ul>
            </li>

            <li class="sidebar-first-li disabled-menu-item">
                <span class="disabled-link-parent">
                    <span class="icon fi-rr-brain"></span>
                    <div class="text">
                        <span>{{ get_phrase('Knowledge Base') }}</span>
                    </div>
                </span>
            </li>

            {{-- Vizsgák (Advanced Exam System) --}}
            <li class="sidebar-first-li first-li-have-sub disabled-menu-item">
                <a href="javascript:void(0);">
                    <span class="icon fi-rr-clipboard-list-check"></span>
                    <div class="text">
                        <span>{{ get_phrase('Vizsgák') }}</span>
                    </div>
                </a>
                <ul class="first-sub-menu">
                    <li class="first-sub-menu-title fs-14px mb-18px">{{ get_phrase('Vizsgák') }}</li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Vizsgák kezelése') }}</span>
                    </li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Új vizsga') }}</span>
                    </li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Kategóriák') }}</span>
                    </li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Kérdések') }}</span>
                    </li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Kérdés importálás') }}</span>
                    </li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Visszajelzések') }}</span>
                    </li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Riportok') }}</span>
                    </li>
                </ul>
            </li>

            {{-- Licencek (License & Credit System) --}}
            <li class="sidebar-first-li first-li-have-sub disabled-menu-item">
                <a href="javascript:void(0);">
                    <span class="icon fi-rr-id-badge"></span>
                    <div class="text">
                        <span>{{ get_phrase('Licencek') }}</span>
                    </div>
                </a>
                <ul class="first-sub-menu">
                    <li class="first-sub-menu-title fs-14px mb-18px">{{ get_phrase('Licencek') }}</li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Licenc típusok') }}</span>
                    </li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Felhasználói licencek') }}</span>
                    </li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Keretek') }}</span>
                    </li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Keretbesorolások') }}</span>
                    </li>
                    <li class="sidebar-second-li disabled-menu-item">
                        <span class="disabled-link">{{ get_phrase('Személyes képzések') }}</span>
                    </li>
                </ul>
            </li>

        </ul>
    </nav>



    @if (has_permission('admin.system.settings') ||
            has_permission('admin.website.settings') ||
            has_permission('admin.payment.settings') ||
            has_permission('admin.manage.language') ||
            has_permission('admin.notification.settings') ||
            has_permission('admin.live.class.settings') ||
            has_permission('admin.certificate.settings') ||
            has_permission('admin.player.settings') ||
            has_permission('admin.open.ai.settings') ||
            has_permission('admin.pages') ||
            has_permission('admin.seo.settings') ||
            has_permission('admin.about'))
        <nav class="sidebar-nav">
            <h3 class="sidebar-title fs-12px px-30px text-uppercase pb-3">{{ get_phrase('Settings') }}</h3>
            <ul class="px-14px pb-24px mb-5 pb-5">
                <li
                    class="sidebar-first-li first-li-have-sub {{ $current_route == 'admin.system.settings' || $current_route == 'admin.website.settings' || $current_route == 'admin.language.phrase.edit' || $current_route == 'admin.payment.settings' || $current_route == 'admin.manage.language' || $current_route == 'admin.notification.settings' || $current_route == 'admin.live.class.settings' || $current_route == 'admin.live.class.settings' || $current_route == 'admin.certificate.settings' || $current_route == 'admin.player.settings' || $current_route == 'admin.vimeo.settings' || $current_route == 'admin.open.ai.settings' || $current_route == 'admin.pages' || $current_route == 'admin.seo.settings' || $current_route == 'admin.about' ? 'active' : '' }}">
                    <a href="javascript:void(0);">
                        <span class="icon fi fi-rr-settings"></span>
                        <div class="text">
                            <span>{{ get_phrase('System Settings') }}</span>
                        </div>
                    </a>
                    <ul class="first-sub-menu">
                        <li class="first-sub-menu-title fs-14px mb-18px">{{ get_phrase('System Settings') }}</li>
                        @if (has_permission('admin.system.settings'))
                            <li
                                class="sidebar-second-li {{ $current_route == 'admin.system.settings' ? 'active' : '' }}">
                                <a
                                    href="{{ route('admin.system.settings') }}">{{ get_phrase('System Settings') }}</a>
                            </li>
                        @endif
                        @if (has_permission('admin.website.settings'))
                            <li
                                class="sidebar-second-li {{ $current_route == 'admin.website.settings' ? 'active' : '' }}">
                                <a
                                    href="{{ route('admin.website.settings') }}">{{ get_phrase('Website Settings') }}</a>
                            </li>
                        @endif
                        @if (has_permission('admin.payment.settings'))
                            <li
                                class="sidebar-second-li {{ $current_route == 'admin.payment.settings' ? 'active' : '' }}">
                                <a
                                    href="{{ route('admin.payment.settings') }}">{{ get_phrase('Payment Settings') }}</a>
                            </li>
                        @endif
                        @if (has_permission('admin.manage.language'))
                            <li
                                class="sidebar-second-li {{ $current_route == 'admin.manage.language' || $current_route == 'admin.language.phrase.edit' ? 'active' : '' }}">
                                <a
                                    href="{{ route('admin.manage.language') }}">{{ get_phrase('Manage Language') }}</a>
                            </li>
                        @endif
                        @if (has_permission('admin.live.class.settings'))
                            <li
                                class="sidebar-second-li {{ $current_route == 'admin.live.class.settings' ? 'active' : '' }}">
                                <a
                                    href="{{ route('admin.live.class.settings') }}">{{ get_phrase('Live Class Settings') }}</a>
                            </li>
                        @endif
                        @if (has_permission('admin.notification.settings'))
                            <li
                                class="sidebar-second-li {{ $current_route == 'admin.notification.settings' ? 'active' : '' }}">
                                <a
                                    href="{{ route('admin.notification.settings') }}">{{ get_phrase('SMTP Settings') }}</a>
                            </li>
                        @endif
                        @if (has_permission('admin.certificate.settings'))
                            <li
                                class="sidebar-second-li {{ $current_route == 'admin.certificate.settings' ? 'active' : '' }}">
                                <a
                                    href="{{ route('admin.certificate.settings') }}">{{ get_phrase('Certificate Settings') }}</a>
                            </li>
                        @endif
                        @if (has_permission('admin.player.settings'))
                            <li
                                class="sidebar-second-li {{ $current_route == 'admin.player.settings' ? 'active' : '' }}">
                                <a
                                    href="{{ route('admin.player.settings') }}">{{ get_phrase('Player Settings') }}</a>
                            </li>
                        @endif
                        @if (has_permission('admin.vimeo.settings'))
                            <li
                                class="sidebar-second-li {{ $current_route == 'admin.vimeo.settings' ? 'active' : '' }}">
                                <a
                                    href="{{ route('admin.vimeo.settings') }}">{{ get_phrase('Vimeo Beallitasok') }}</a>
                            </li>
                        @endif
                        @if (has_permission('admin.open.ai.settings'))
                            <li
                                class="sidebar-second-li {{ $current_route == 'admin.open.ai.settings' ? 'active' : '' }}">
                                <a
                                    href="{{ route('admin.open.ai.settings') }}">{{ get_phrase('Open AI Settings') }}</a>
                            </li>
                        @endif
                        @if (has_permission('admin.pages'))
                            <li class="sidebar-second-li {{ $current_route == 'admin.pages' ? 'active' : '' }}"><a
                                    href="{{ route('admin.pages') }}">{{ get_phrase('Home Page Builder') }}</a>
                            </li>
                        @endif
                        @if (has_permission('admin.seo.settings'))
                            <li
                                class="sidebar-second-li {{ $current_route == 'admin.seo.settings' ? 'active' : '' }}">
                                <a href="{{ route('admin.seo.settings') }}">{{ get_phrase('SEO Settings') }}</a>
                            </li>
                        @endif
                        @if (has_permission('admin.about'))
                            <li class="sidebar-second-li {{ $current_route == 'admin.about' ? 'active' : '' }}"><a
                                    href="{{ route('admin.about') }}">{{ get_phrase('About') }}</a></li>
                        @endif
                    </ul>
                </li>

                @if (has_permission('admin.manage.profile'))
                    <li class="sidebar-first-li {{ $current_route == 'admin.manage.profile' ? 'active' : '' }}">
                        <a href="{{ route('admin.manage.profile') }}">
                            <span class="icon fi-rr-circle-user"></span>
                            <div class="text">
                                <span>{{ get_phrase('Manage Profile') }}</span>
                            </div>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
    @endif
</div>

<script>
    "use strict";
    document.addEventListener("DOMContentLoaded", function() {
        // Restore scroll position if it exists in localStorage
        const scrollPos = localStorage.getItem('navScrollPos');
        const sidebarNavArea = document.querySelector('.sidebar-nav-area');
        if (scrollPos) {
            sidebarNavArea.scrollTop = scrollPos;
        }

        // Ensure the active element is visible
        const activeElement = document.querySelector('.sidebar-nav-area .active');
        if (activeElement) {
            const activeElementTop = activeElement.getBoundingClientRect().top;
            const navAreaTop = sidebarNavArea.getBoundingClientRect().top;
            const navAreaBottom = navAreaTop + sidebarNavArea.clientHeight;

            if (activeElementTop < navAreaTop || activeElementTop > navAreaBottom) {
                sidebarNavArea.scrollTop = activeElement.offsetTop - sidebarNavArea.offsetTop;
            }
        }

        // Save scroll position before page unload
        window.addEventListener('beforeunload', function() {
            localStorage.setItem('navScrollPos', sidebarNavArea.scrollTop);
        });
    });
</script>
