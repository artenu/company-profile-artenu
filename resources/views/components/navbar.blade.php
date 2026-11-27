<header class="fixed inset-0 left-0 right-0 z-50 h-fit border-b border-slate-200/80 bg-[#FBFBFA]/90 backdrop-blur-md">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">

        <!-- Brand Logo -->
        <a href="{{ route('home') }}" class="group flex items-center transition-opacity hover:opacity-90"
            aria-label="Artenu">
            <img src="{{ asset('images/logo.png') }}" alt="Artenu"
                class="h-8 w-auto transition-transform duration-200 group-hover:scale-[1.02] sm:h-9">
        </a>

        @php
            $homePrefix = request()->routeIs('home') ? '' : route('home');
            $isCareers = request()->routeIs('careers');
        @endphp

        <!-- Desktop Navigation -->
        <nav class="hidden items-center gap-8 text-sm font-medium text-slate-700 md:flex">
            <a href="{{ $homePrefix }}#hero"
                class="hover:text-brand-primary transition-colors">{{ __('messages.nav.home') }}</a>

            <!-- About Us Dropdown -->
            <div class="group relative" id="desktop-about-dropdown">
                <button id="desktop-about-btn" type="button" aria-expanded="false" aria-haspopup="true"
                    class="{{ $isCareers ? 'text-brand-primary font-semibold' : '' }} hover:text-brand-primary inline-flex items-center gap-1 py-2 transition-colors">
                    <span>{{ __('messages.nav.about') }}</span>
                    <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:rotate-180" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div id="desktop-about-menu"
                    class="invisible absolute left-0 top-full z-50 w-48 translate-y-1 rounded-2xl border border-slate-200/90 bg-white p-1.5 opacity-0 shadow-xl shadow-slate-900/10 transition-all duration-150 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
                    <a href="{{ $homePrefix }}#tentang"
                        class="hover:text-brand-primary flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-50">
                        <span>{{ __('messages.nav.about_company') }}</span>
                    </a>
                    <a href="{{ route('careers') }}"
                        class="{{ $isCareers ? 'bg-slate-50 text-brand-primary font-semibold' : 'text-slate-700' }} hover:text-brand-primary flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors hover:bg-slate-50">
                        <span>{{ __('messages.nav.careers') }}</span>

                    </a>
                </div>
            </div>

            <a href="{{ $homePrefix }}#pendekatan"
                class="hover:text-brand-primary transition-colors">{{ __('messages.nav.approach') }}</a>
            <a href="{{ $homePrefix }}#layanan"
                class="hover:text-brand-primary transition-colors">{{ __('messages.nav.services') }}</a>
            <a href="{{ $homePrefix }}#portofolio"
                class="hover:text-brand-primary transition-colors">{{ __('messages.nav.case_studies') }}</a>
            <a href="{{ $homePrefix }}#kontak"
                class="hover:text-brand-primary transition-colors">{{ __('messages.nav.contact') }}</a>
        </nav>

        <!-- CTA Actions & Language Switcher -->
        <div class="flex items-center gap-3">
            <!-- Language Switcher Pill -->
            <div
                class="shadow-xs flex items-center rounded-xl border border-slate-200/90 bg-white p-1 text-xs font-bold">
                <a href="{{ route('lang.switch', 'id') }}"
                    class="lang-switch-link {{ app()->getLocale() === 'id' ? 'bg-brand-primary text-white shadow-xs' : 'text-slate-700 hover:text-brand-primary' }} rounded-lg px-2.5 py-1 transition-all"
                    title="Bahasa Indonesia">
                    ID
                </a>
                <a href="{{ route('lang.switch', 'en') }}"
                    class="lang-switch-link {{ app()->getLocale() === 'en' ? 'bg-brand-primary text-white shadow-xs' : 'text-slate-700 hover:text-brand-primary' }} rounded-lg px-2.5 py-1 transition-all"
                    title="English">
                    EN
                </a>
            </div>

            <a href="{{ $homePrefix }}#kontak"
                class="bg-brand-primary hover:bg-brand-hover hidden items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:shadow sm:inline-flex">
                {{ __('messages.nav.cta') }}
            </a>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" type="button" aria-label="Toggle Menu"
                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:bg-slate-50 md:hidden">
                <svg id="hamburger-icon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg id="close-icon" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-menu" class="hidden border-b border-slate-200/80 bg-[#FBFBFA] px-4 pb-6 pt-2 md:hidden">
        <nav class="flex flex-col space-y-1.5 font-medium text-slate-700">
            <a href="{{ $homePrefix }}#hero"
                class="mobile-nav-link hover:text-brand-primary rounded-lg px-3.5 py-2.5 transition hover:bg-slate-100">{{ __('messages.nav.home') }}</a>

            <!-- Mobile About Us Accordion -->
            <div class="rounded-lg">
                <button id="mobile-about-btn" type="button" aria-expanded="{{ $isCareers ? 'true' : 'false' }}"
                    class="hover:text-brand-primary {{ $isCareers ? 'text-brand-primary font-semibold' : '' }} flex w-full items-center justify-between rounded-lg px-3.5 py-2.5 transition hover:bg-slate-100">
                    <span>{{ __('messages.nav.about') }}</span>
                    <svg id="mobile-about-chevron"
                        class="{{ $isCareers ? 'rotate-180' : '' }} h-4 w-4 transition-transform duration-200"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div id="mobile-about-submenu"
                    class="{{ $isCareers ? 'flex' : 'hidden' }} ml-3.5 mt-1 flex-col space-y-1 border-l-2 border-slate-200 pl-3">
                    <a href="{{ $homePrefix }}#tentang"
                        class="mobile-nav-link hover:text-brand-primary rounded-lg px-3 py-2 text-sm transition hover:bg-slate-100">{{ __('messages.nav.about_company') }}</a>
                    <a href="{{ route('careers') }}"
                        class="mobile-nav-link {{ $isCareers ? 'text-brand-primary bg-slate-100 font-semibold' : '' }} hover:text-brand-primary flex items-center justify-between rounded-lg px-3 py-2 text-sm transition hover:bg-slate-100">
                        <span>{{ __('messages.nav.careers') }}</span>

                    </a>
                </div>
            </div>

            <a href="{{ $homePrefix }}#pendekatan"
                class="mobile-nav-link hover:text-brand-primary rounded-lg px-3.5 py-2.5 transition hover:bg-slate-100">{{ __('messages.nav.approach') }}</a>
            <a href="{{ $homePrefix }}#layanan"
                class="mobile-nav-link hover:text-brand-primary rounded-lg px-3.5 py-2.5 transition hover:bg-slate-100">{{ __('messages.nav.services') }}</a>
            <a href="{{ $homePrefix }}#portofolio"
                class="mobile-nav-link hover:text-brand-primary rounded-lg px-3.5 py-2.5 transition hover:bg-slate-100">{{ __('messages.nav.case_studies') }}</a>
            <a href="{{ $homePrefix }}#kontak"
                class="mobile-nav-link hover:text-brand-primary rounded-lg px-3.5 py-2.5 transition hover:bg-slate-100">{{ __('messages.nav.contact') }}</a>

            <div class="flex items-center justify-between border-t border-slate-200/80 pt-3">
                <span class="text-xs font-semibold text-slate-700">Bahasa / Language:</span>
                <div
                    class="shadow-xs flex items-center rounded-xl border border-slate-200 bg-white p-1 text-xs font-bold">
                    <a href="{{ route('lang.switch', 'id') }}"
                        class="lang-switch-link {{ app()->getLocale() === 'id' ? 'bg-brand-primary text-white' : 'text-slate-700 hover:text-brand-primary' }} rounded-lg px-2.5 py-1 transition-all">
                        ID
                    </a>
                    <a href="{{ route('lang.switch', 'en') }}"
                        class="lang-switch-link {{ app()->getLocale() === 'en' ? 'bg-brand-primary text-white' : 'text-slate-700 hover:text-brand-primary' }} rounded-lg px-2.5 py-1 transition-all">
                        EN
                    </a>
                </div>
            </div>

            <div class="pt-2">
                <a href="{{ $homePrefix }}#kontak"
                    class="mobile-nav-link bg-brand-primary hover:bg-brand-hover flex w-full items-center justify-center rounded-xl py-2.5 text-sm font-semibold text-white shadow-sm transition">
                    {{ __('messages.nav.cta') }}
                </a>
            </div>
        </nav>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const hamburgerIcon = document.getElementById('hamburger-icon');
            const closeIcon = document.getElementById('close-icon');

            if (btn && menu) {
                btn.addEventListener('click', function() {
                    const isClosed = menu.classList.contains('hidden');
                    menu.classList.toggle('hidden');
                    hamburgerIcon.classList.toggle('hidden', isClosed);
                    closeIcon.classList.toggle('hidden', !isClosed);
                });

                document.querySelectorAll('.mobile-nav-link').forEach(link => {
                    link.addEventListener('click', () => {
                        menu.classList.add('hidden');
                        hamburgerIcon.classList.remove('hidden');
                        closeIcon.classList.add('hidden');
                    });
                });
            }

            // Mobile About Us Accordion
            const mobileAboutBtn = document.getElementById('mobile-about-btn');
            const mobileAboutSub = document.getElementById('mobile-about-submenu');
            const mobileAboutChevron = document.getElementById('mobile-about-chevron');

            if (mobileAboutBtn && mobileAboutSub) {
                mobileAboutBtn.addEventListener('click', function() {
                    const isHidden = mobileAboutSub.classList.contains('hidden');
                    mobileAboutSub.classList.toggle('hidden', !isHidden);
                    mobileAboutSub.classList.toggle('flex', isHidden);
                    mobileAboutBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                    if (mobileAboutChevron) {
                        mobileAboutChevron.classList.toggle('rotate-180', isHidden);
                    }
                });
            }

            // Preserve scroll position across language switches
            const savedScrollY = sessionStorage.getItem('artenu_restore_scroll');
            if (savedScrollY !== null) {
                sessionStorage.removeItem('artenu_restore_scroll');
                const targetY = parseInt(savedScrollY, 10);
                if (!Number.isNaN(targetY) && targetY > 0) {
                    requestAnimationFrame(() => {
                        window.scrollTo({ top: targetY, behavior: 'instant' });
                    });
                }
            }

            document.querySelectorAll('.lang-switch-link').forEach(link => {
                link.addEventListener('click', () => {
                    sessionStorage.setItem('artenu_restore_scroll', String(window.scrollY));
                });
            });
        });
    </script>
</header>

