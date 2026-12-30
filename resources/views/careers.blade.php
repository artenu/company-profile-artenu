@php
    $pageTitle = __('messages.careers.page_title');
    $pageDesc = __('messages.careers.page_desc');
@endphp
<x-layout :title="$pageTitle" :description="$pageDesc" page="careers">
    <!-- CAREERS HERO SECTION -->
    <section
        class="border-brand-border/40 bg-brand-dark relative flex min-h-[calc(100vh-5rem)] flex-col justify-center overflow-hidden border-b text-start">
        <!-- Subtle Ambient Background Glows & Grid -->
        <div class="bg-brand-primary/20 pointer-events-none absolute -left-24 top-0 h-96 w-96 rounded-full blur-3xl">
        </div>
        <div class="pointer-events-none absolute -right-24 bottom-0 h-96 w-96 rounded-full bg-sky-500/10 blur-3xl"></div>
        <div
            class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_right,#ffffff08_1px,transparent_1px),linear-gradient(to_bottom,#ffffff08_1px,transparent_1px)] bg-[size:32px_32px]">
        </div>

        <div class="relative z-10 mx-auto flex h-screen w-full max-w-7xl flex-col justify-center px-4 text-start">
            <div class="max-w-3xl">
                <h1 class="text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                    {{ __('messages.careers.title') }}
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                    {{ __('messages.careers.subtitle') }}
                </p>

                <!-- Culture Highlights Strip -->
                <div class="mt-8 flex flex-wrap gap-2.5 sm:gap-3">
                    @foreach (__('messages.careers.highlights') as $highlight)
                        <span
                            class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3.5 py-2 text-xs font-medium text-slate-200 sm:text-sm">
                            <svg class="h-4 w-4 shrink-0 text-sky-400" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>{{ $highlight }}</span>
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- JOB OPENINGS FROM ASS (filled and shown by resources/js/pages/careers/openings.js) -->
    <section id="careers-openings" aria-labelledby="careers-openings-title"
        data-permanent="{{ __('messages.careers.openings.permanent') }}"
        data-contract="{{ __('messages.careers.openings.contract') }}"
        data-closes="{{ __('messages.careers.openings.closes') }}"
        data-subject="{{ __('messages.careers.openings.subject') }}"
        class="hidden border-b border-slate-200/80 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 id="careers-openings-title" class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                {{ __('messages.careers.openings.title') }}
            </h2>
            <div data-openings class="mt-8 space-y-4"></div>
        </div>
        <template>
            <details
                class="group rounded-2xl border border-slate-200/90 bg-white shadow-sm transition-colors open:border-slate-300 hover:border-slate-300">
                <summary
                    class="flex cursor-pointer list-none flex-col gap-4 rounded-2xl p-6 sm:flex-row sm:items-center sm:justify-between md:px-8 [&::-webkit-details-marker]:hidden">
                    <div>
                        <p data-field="company" class="text-brand-primary text-sm font-bold"></p>
                        <h3 data-field="title" class="mt-1 text-xl font-bold text-slate-900"></h3>
                        <p data-field="meta" class="mt-2 text-sm text-slate-600"></p>
                    </div>
                    <span class="flex shrink-0 items-center gap-2 text-sm font-bold text-[#00296B]">
                        <span class="group-open:hidden">{{ __('messages.careers.openings.view_details') }}</span>
                        <span class="hidden group-open:inline">{{ __('messages.careers.openings.hide_details') }}</span>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="h-5 w-5 transition-transform group-open:rotate-180 motion-reduce:transition-none">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </span>
                </summary>
                <div class="mx-6 border-t border-slate-200 py-6 md:mx-8 md:py-8">
                    <div class="grid gap-8 text-sm leading-relaxed text-slate-600 lg:grid-cols-2 lg:gap-12">
                        <div>
                            <h4 class="text-base font-bold text-slate-900">{{ __('messages.careers.openings.about') }}
                            </h4>
                            <div data-field="description" class="mt-4 space-y-3"></div>
                        </div>
                        <div data-field="requirements-block">
                            <h4 class="text-base font-bold text-slate-900">
                                {{ __('messages.careers.openings.requirements') }}</h4>
                            <div data-field="requirements" class="mt-4"></div>
                        </div>
                    </div>
                    <div class="mt-8 border-t border-slate-200 pt-6">
                        <p class="text-sm text-slate-600">
                            {{ __('messages.careers.openings.send_to') }}
                            <span data-field="email" class="break-all font-bold text-slate-900"></span>
                        </p>
                        <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-3">
                            <a data-field="apply-gmail" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center justify-center rounded-xl bg-[#00296B] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#051026]">
                                {{ __('messages.careers.openings.apply_gmail') }}
                            </a>
                            <a data-field="apply" class="text-sm font-bold text-[#00296B] underline underline-offset-4">
                                {{ __('messages.careers.openings.apply') }}
                            </a>
                        </div>
                    </div>
                </div>
            </details>
        </template>
    </section>

    <!-- OPEN APPLICATION & GENERAL INTEREST SELECTOR -->
    @php
        $careersEmail = __('messages.careers.email');
        $defaultSubject = __('messages.careers.mail_subject_prefix');
        $bodyTemplate = __('messages.careers.mail_body_template');
        $defaultBody = str_replace(':area', '-', $bodyTemplate);
        $defaultMailto =
            'mailto:' .
            $careersEmail .
            '?subject=' .
            rawurlencode($defaultSubject) .
            '&body=' .
            rawurlencode($defaultBody);

        $areaIcons = [
            'engineering' =>
                '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6" /><polyline points="8 6 2 12 8 18" /><line x1="14" y1="4" x2="10" y2="20" /></svg>',
            'cloud' =>
                '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" /></svg>',
            'product' =>
                '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" /></svg>',
            'consulting' =>
                '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" /></svg>',
        ];
    @endphp

    <section id="careers-apply" data-email="{{ $careersEmail }}" data-subject-prefix="{{ $defaultSubject }}"
        data-body-template="{{ $bodyTemplate }}"
        class="overflow-hidden border-b border-slate-200/80 bg-[#FBFBFA] py-16 sm:py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">

                <!-- Left Column: Intro & Interactive General Disciplines -->
                <div class="lg:col-span-7">
                    <span class="text-brand-primary mb-3 block font-mono text-xs font-bold uppercase tracking-widest">
                        {{ __('messages.careers.apply_tag') }}
                    </span>
                    <h2 class="text-2xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                        {{ __('messages.careers.apply_title') }}
                    </h2>
                    <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
                        {{ __('messages.careers.apply_desc') }}
                    </p>

                    <div class="mt-8">
                        <p class="mb-4 font-mono text-xs font-bold uppercase tracking-wider text-slate-500">
                            {{ __('messages.careers.areas_label') }}
                        </p>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @foreach (__('messages.careers.areas') as $key => $area)
                                <button type="button" data-area-key="{{ $key }}"
                                    data-area-title="{{ $area['title'] }}" aria-pressed="false"
                                    class="career-area-btn group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-5 text-left shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-md">
                                    <div>
                                        <div class="mb-3.5 flex items-center justify-between">
                                            <div
                                                class="area-num-badge flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-[#00296B] transition-colors duration-200">
                                                {!! $areaIcons[$key] ?? '' !!}
                                            </div>
                                            <span
                                                class="font-mono text-xs font-bold text-slate-400 transition-colors group-hover:text-[#00296B]">
                                                {{ $area['num'] }}
                                            </span>
                                        </div>
                                        <h3
                                            class="text-base font-bold text-slate-900 transition-colors group-hover:text-[#00296B]">
                                            {{ $area['title'] }}
                                        </h3>
                                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                            {{ $area['desc'] }}
                                        </p>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Right Column: Direct Talent Channel Card -->
                <div class="lg:col-span-5">
                    <div
                        class="bg-brand-dark relative overflow-hidden rounded-3xl border border-slate-800 p-6 text-white shadow-2xl shadow-slate-900/15 sm:p-8">
                        <div
                            class="bg-brand-primary/30 pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full blur-3xl">
                        </div>

                        <div class="relative z-10">
                            <div class="mb-4 flex items-center justify-between gap-2">
                                <span id="careers-selected-area"
                                    class="hidden truncate rounded-full border border-sky-400/30 bg-sky-400/10 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-sky-300">
                                </span>
                            </div>

                            <h3 class="text-xl font-extrabold tracking-tight text-white sm:text-2xl">
                                {{ __('messages.careers.card_title') }}
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-300">
                                {{ __('messages.careers.card_subtitle') }}
                            </p>

                            <!-- Email Box + Copy Action -->
                            <div
                                class="mt-6 flex flex-col gap-3 rounded-2xl border border-white/10 bg-white/5 p-4 sm:flex-row sm:items-center sm:justify-between">
                                <span class="break-all font-mono text-base font-bold text-white sm:text-lg">
                                    {{ $careersEmail }}
                                </span>
                                <button id="careers-copy-email" type="button"
                                    data-copied-text="{{ __('messages.careers.copied_btn') }}"
                                    class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-xs font-semibold text-slate-200 transition hover:bg-white/20 active:scale-95">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                    <span id="careers-copy-label">{{ __('messages.careers.copy_btn') }}</span>
                                </button>
                            </div>

                            <!-- Primary Mailto CTA -->
                            <a id="careers-mailto-btn" href="{{ $defaultMailto }}"
                                class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-[#051026] shadow-lg transition hover:bg-sky-50 active:scale-[0.99]">
                                <span>{{ __('messages.careers.send_btn') }}</span>
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M7 17L17 7M17 7H7M17 7V17" />
                                </svg>
                            </a>

                            <p class="mt-3 text-center text-xs text-slate-400">
                                {{ __('messages.careers.mail_note') }}
                            </p>

                            <!-- What to Include Checklist -->
                            <div class="mt-6 border-t border-white/10 pt-5">
                                <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-slate-300">
                                    {{ __('messages.careers.checklist_title') }}
                                </p>
                                <ul class="mt-3 space-y-2.5">
                                    @foreach (__('messages.careers.checklist') as $item)
                                        <li class="flex items-start gap-2.5 text-xs leading-relaxed text-slate-300">
                                            <span
                                                class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-400">
                                                <svg class="h-2.5 w-2.5" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="3">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M5 13l4 4L19 7" />
                                                </svg>
                                            </span>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</x-layout>
