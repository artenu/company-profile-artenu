<!-- SECTION LAYANAN -->
<section id="layanan"
    class="border-brand-border/40 bg-brand-dark relative min-h-fit overflow-hidden border-b py-16 sm:py-20 lg:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- Header Layanan -->
        <div class="mb-10 max-w-2xl sm:mb-16">
            <span
                class="mb-2 block font-mono text-xs font-bold uppercase tracking-widest text-sky-400">{{ __('messages.services.tag') }}</span>
            <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                {{ __('messages.services.title') }}
            </h2>
            <p class="mt-3 text-sm text-slate-300 sm:text-base">{{ __('messages.services.subtitle') }}</p>
        </div>

        <!-- 3 Core Services Cards -->
        <div class="grid max-w-6xl grid-cols-1 gap-6 sm:gap-8 md:grid-cols-3">

            <!-- 01: Web, App Development & EAI -->
            <a href="#kontak"
                class="hover:border-brand-primary/40 hover:shadow-brand-primary/10 group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-[#FBFBFA] p-6 shadow-sm transition-all duration-300 hover:-translate-y-2 hover:bg-white hover:shadow-2xl sm:p-8">
                <div>
                    <!-- Icon: Web & Mobile App Development -->
                    <div
                        class="bg-brand-primary shadow-brand-primary/20 group-hover:shadow-brand-primary/30 mb-6 flex h-12 w-12 items-center justify-center rounded-xl text-white shadow-md transition-all duration-300 group-hover:scale-110 group-hover:shadow-lg">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="3" width="13" height="9" rx="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15h7M8.5 12v3" />
                            <rect x="14" y="8" width="8" height="13" rx="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <circle cx="18" cy="18.5" r="0.75" fill="currentColor" />
                        </svg>
                    </div>
                    <h3 class="group-hover:text-brand-primary mb-3 text-xl font-bold text-slate-900 transition-colors">
                        {{ __('messages.services.items.web.title') }}
                    </h3>
                    <p class="text-sm leading-relaxed text-slate-600">
                        {{ __('messages.services.items.web.desc') }}
                    </p>
                </div>
                <div
                    class="text-brand-primary mt-8 flex items-center justify-between border-t border-slate-200/60 pt-4 text-xs font-semibold">
                    <span>{{ __('messages.services.items.web.tags') }}</span>
                    <span
                        class="group-hover:text-brand-primary inline-flex items-center gap-1 font-bold text-slate-900 transition-all duration-200 group-hover:translate-x-1">
                        {{ __('messages.services.consult') }} &rarr;
                    </span>
                </div>
            </a>

            <!-- 02: IT Consulting -->
            <a href="#kontak"
                class="hover:border-brand-primary/40 hover:shadow-brand-primary/10 group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-[#FBFBFA] p-6 shadow-sm transition-all duration-300 hover:-translate-y-2 hover:bg-white hover:shadow-2xl sm:p-8">
                <div>
                    <!-- Icon: Strategic Advisory & Consulting -->
                    <div
                        class="group-hover:bg-brand-primary group-hover:shadow-brand-primary/30 mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-900 text-white shadow-md shadow-slate-900/10 transition-all duration-300 group-hover:scale-110 group-hover:shadow-lg">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <h3 class="group-hover:text-brand-primary mb-3 text-xl font-bold text-slate-900 transition-colors">
                        {{ __('messages.services.items.integration.title') }}
                    </h3>
                    <p class="text-sm leading-relaxed text-slate-600">
                        {{ __('messages.services.items.integration.desc') }}
                    </p>
                </div>
                <div
                    class="text-brand-primary mt-8 flex items-center justify-between border-t border-slate-200/60 pt-4 text-xs font-semibold">
                    <span>{{ __('messages.services.items.integration.tags') }}</span>
                    <span
                        class="group-hover:text-brand-primary inline-flex items-center gap-1 font-bold text-slate-900 transition-all duration-200 group-hover:translate-x-1">
                        {{ __('messages.services.consult') }} &rarr;
                    </span>
                </div>
            </a>

            <!-- 03: IT Outsourcing & Recruitment -->
            <a href="#kontak"
                class="hover:border-brand-primary/40 hover:shadow-brand-primary/10 group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-[#FBFBFA] p-6 shadow-sm transition-all duration-300 hover:-translate-y-2 hover:bg-white hover:shadow-2xl sm:p-8">
                <div>
                    <!-- Icon: IT Talent Pool, Team & Recruitment -->
                    <div
                        class="group-hover:bg-brand-primary group-hover:shadow-brand-primary/30 mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-900 text-white shadow-md shadow-slate-900/10 transition-all duration-300 group-hover:scale-110 group-hover:shadow-lg">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="group-hover:text-brand-primary mb-3 text-xl font-bold text-slate-900 transition-colors">
                        {{ __('messages.services.items.dashboard.title') }}
                    </h3>
                    <p class="text-sm leading-relaxed text-slate-600">
                        {{ __('messages.services.items.dashboard.desc') }}
                    </p>
                </div>
                <div
                    class="text-brand-primary mt-8 flex items-center justify-between border-t border-slate-200/60 pt-4 text-xs font-semibold">
                    <span>{{ __('messages.services.items.dashboard.tags') }}</span>
                    <span
                        class="group-hover:text-brand-primary inline-flex items-center gap-1 font-bold text-slate-900 transition-all duration-200 group-hover:translate-x-1">
                        {{ __('messages.services.consult') }} &rarr;
                    </span>
                </div>
            </a>
        </div>
    </div>
</section>
