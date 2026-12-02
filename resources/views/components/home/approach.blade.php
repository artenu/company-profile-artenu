<!-- SECTION OUR APPROACH & PROJECT DELIVERY PROCESS -->
<section id="pendekatan" class="overflow-hidden border-b border-slate-200/80 bg-[#F8FAFC] py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- Section Header: Our Approach -->
        <div class="mb-14 max-w-3xl">
            <div class="mb-3 flex items-center gap-2">
                <span class="text-brand-primary font-mono text-xs font-bold uppercase tracking-widest">
                    {{ __('messages.approach.tag') }}
                </span>
            </div>
            <h2 class="text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl lg:text-5xl">
                {{ __('messages.approach.title') }}
            </h2>
            <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg">
                {{ __('messages.approach.subtitle') }}
            </p>
        </div>

        <!-- 5 Steps Process Flow Cards (Matching Slide 12) -->
        <div class="flex flex-col gap-4 lg:flex-row lg:items-stretch lg:gap-3">

            <!-- Step 01: Requirements -->
            <div
                class="shadow-xs hover:border-brand-primary/50 group relative flex flex-1 flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-6 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl">
                <div>
                    <div class="mb-6 flex items-start justify-between">
                        <!-- Navy Icon Circle -->
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-full bg-[#002B66] text-white shadow-md shadow-[#002B66]/20 transition-transform duration-300 group-hover:scale-105 sm:h-14 sm:w-14">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>
                        <span
                            class="group-hover:text-brand-primary/40 font-mono text-2xl font-black text-slate-300 transition-colors">
                            {{ __('messages.approach.steps.1.num') }}
                        </span>
                    </div>
                    <h3
                        class="group-hover:text-brand-primary text-xl font-bold tracking-tight text-slate-900 transition-colors">
                        {{ __('messages.approach.steps.1.title') }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        {{ __('messages.approach.steps.1.desc') }}
                    </p>
                </div>
            </div>

            <!-- Flow Arrow 1 -> 2 (Down on mobile, Right on desktop) -->
            <div class="flex items-center justify-center py-0.5 text-slate-300 lg:py-0">
                <svg class="h-4 w-4 lg:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
                <svg class="hidden h-5 w-5 lg:block" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </div>

            <!-- Step 02: Design -->
            <div
                class="shadow-xs hover:border-brand-primary/50 group relative flex flex-1 flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-6 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl">
                <div>
                    <div class="mb-6 flex items-start justify-between">
                        <!-- Navy Icon Circle -->
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-full bg-[#002B66] text-white shadow-md shadow-[#002B66]/20 transition-transform duration-300 group-hover:scale-105 sm:h-14 sm:w-14">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="5" r="2" />
                                <path d="m10.5 7-6 13.5M13.5 7l6 13.5M7 16h10" />
                            </svg>
                        </div>
                        <span
                            class="group-hover:text-brand-primary/40 font-mono text-2xl font-black text-slate-300 transition-colors">
                            {{ __('messages.approach.steps.2.num') }}
                        </span>
                    </div>
                    <h3
                        class="group-hover:text-brand-primary text-xl font-bold tracking-tight text-slate-900 transition-colors">
                        {{ __('messages.approach.steps.2.title') }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        {{ __('messages.approach.steps.2.desc') }}
                    </p>
                </div>
            </div>

            <!-- Flow Arrow 2 -> 3 (Down on mobile, Right on desktop) -->
            <div class="flex items-center justify-center py-0.5 text-slate-300 lg:py-0">
                <svg class="h-4 w-4 lg:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
                <svg class="hidden h-5 w-5 lg:block" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </div>

            <!-- Step 03: Implementation -->
            <div
                class="shadow-xs hover:border-brand-primary/50 group relative flex flex-1 flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-6 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl">
                <div>
                    <div class="mb-6 flex items-start justify-between">
                        <!-- Navy Icon Circle -->
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-full bg-[#002B66] text-white shadow-md shadow-[#002B66]/20 transition-transform duration-300 group-hover:scale-105 sm:h-14 sm:w-14">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="16 18 22 12 16 6" />
                                <polyline points="8 6 2 12 8 18" />
                                <line x1="14" y1="4" x2="10" y2="20" stroke-width="1.8" />
                            </svg>
                        </div>
                        <span
                            class="group-hover:text-brand-primary/40 font-mono text-2xl font-black text-slate-300 transition-colors">
                            {{ __('messages.approach.steps.3.num') }}
                        </span>
                    </div>
                    <h3
                        class="group-hover:text-brand-primary text-xl font-bold tracking-tight text-slate-900 transition-colors">
                        {{ __('messages.approach.steps.3.title') }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        {{ __('messages.approach.steps.3.desc') }}
                    </p>
                </div>
            </div>

            <!-- Flow Arrow 3 -> 4 (Down on mobile, Right on desktop) -->
            <div class="flex items-center justify-center py-0.5 text-slate-300 lg:py-0">
                <svg class="h-4 w-4 lg:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
                <svg class="hidden h-5 w-5 lg:block" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </div>

            <!-- Step 04: Validation -->
            <div
                class="shadow-xs hover:border-brand-primary/50 group relative flex flex-1 flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-6 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl">
                <div>
                    <div class="mb-6 flex items-start justify-between">
                        <!-- Navy Icon Circle -->
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-full bg-[#002B66] text-white shadow-md shadow-[#002B66]/20 transition-transform duration-300 group-hover:scale-105 sm:h-14 sm:w-14">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                                <path d="m9 14 2 2 4-4" />
                            </svg>
                        </div>
                        <span
                            class="group-hover:text-brand-primary/40 font-mono text-2xl font-black text-slate-300 transition-colors">
                            {{ __('messages.approach.steps.4.num') }}
                        </span>
                    </div>
                    <h3
                        class="group-hover:text-brand-primary text-xl font-bold tracking-tight text-slate-900 transition-colors">
                        {{ __('messages.approach.steps.4.title') }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        {{ __('messages.approach.steps.4.desc') }}
                    </p>
                </div>
            </div>

            <!-- Flow Arrow 4 -> 5 (Down on mobile, Right on desktop) -->
            <div class="flex items-center justify-center py-0.5 text-slate-300 lg:py-0">
                <svg class="h-4 w-4 lg:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
                <svg class="hidden h-5 w-5 lg:block" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </div>

            <!-- Step 05: Release & Handover -->
            <div
                class="shadow-xs hover:border-brand-primary/50 group relative flex flex-1 flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-6 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl">
                <div>
                    <div class="mb-6 flex items-start justify-between">
                        <!-- Navy Icon Circle -->
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-full bg-[#002B66] text-white shadow-md shadow-[#002B66]/20 transition-transform duration-300 group-hover:scale-105 sm:h-14 sm:w-14">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z" />
                                <path
                                    d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z" />
                                <path d="M9 12H4s.55-3.03 2-4.5c1.62-1.63 5-2.5 5-2.5" />
                                <path d="M12 15v5s3.03-.55 4.5-2c1.63-1.62 2.5-5 2.5-5" />
                            </svg>
                        </div>
                        <span
                            class="group-hover:text-brand-primary/40 font-mono text-2xl font-black text-slate-300 transition-colors">
                            {{ __('messages.approach.steps.5.num') }}
                        </span>
                    </div>
                    <h3
                        class="group-hover:text-brand-primary text-xl font-bold tracking-tight text-slate-900 transition-colors">
                        {{ __('messages.approach.steps.5.title') }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        {{ __('messages.approach.steps.5.desc') }}
                    </p>
                </div>
            </div>

        </div>

        <!-- TECHNOLOGIES WE WORK WITH (WITHIN OUR APPROACH SECTION) -->
        <div class="mt-20 border-t border-slate-200/80 pt-16">

            <!-- Section Header with Interactive Navigation Controls -->
            <div class="mb-8 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <span class="text-brand-primary mb-2 block font-mono text-xs font-bold uppercase tracking-widest">
                        {{ __('messages.approach.tech_tag') }}
                    </span>
                    <h3 class="text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">
                        {{ __('messages.approach.tech_title') }}
                    </h3>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600">
                        {{ __('messages.approach.tech_subtitle') }}
                    </p>
                </div>

                <!-- Controls & Interaction Badge -->
                <div class="flex items-center gap-3">
                    <span
                        class="shadow-2xs hidden items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1 font-mono text-[11px] font-medium text-slate-600 sm:inline-flex">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500"></span>
                        <span>{{ __('messages.approach.tech_badge') }}</span>
                    </span>

                    <div class="flex items-center gap-1.5">
                        <button id="tech-carousel-prev" type="button" aria-label="Scroll left"
                            class="shadow-xs hover:border-brand-primary hover:text-brand-primary flex h-9 w-9 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-50 active:scale-95">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button id="tech-carousel-next" type="button" aria-label="Scroll right"
                            class="shadow-xs hover:border-brand-primary hover:text-brand-primary flex h-9 w-9 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-50 active:scale-95">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Carousel Wrapper with Left & Right Gradient Shadows -->
            <div class="relative overflow-hidden py-2">
                <!-- Left Gradient Fade Mask -->
                <div
                    class="pointer-events-none absolute inset-y-0 left-0 z-10 w-12 bg-gradient-to-r from-[#F8FAFC] to-transparent sm:w-24">
                </div>
                <!-- Right Gradient Fade Mask -->
                <div
                    class="pointer-events-none absolute inset-y-0 right-0 z-10 w-12 bg-gradient-to-l from-[#F8FAFC] to-transparent sm:w-24">
                </div>

                <!-- Track Row 1: Backend, Frontend & Mobile (Scrollable & Draggable) -->
                <div id="tech-track-1"
                    class="tech-scroll-track scrollbar-none flex cursor-grab select-none items-center gap-4 overflow-x-auto py-2 active:cursor-grabbing">
                    @php
                        $row1 = [
                            [
                                'name' => 'Node JS',
                                'cat' => 'Backend & Integration',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 32 32" fill="none"><path d="M16 2.5L3.88 9.5v13L16 29.5l12.12-7V9.5L16 2.5z" fill="#5FA04E"/><path d="M16 6.2l8.8 5.08v9.44L16 25.8l-8.8-5.08v-9.44L16 6.2z" fill="#339933"/><path d="M16 11l4.5 2.6v5.2L16 21.4l-4.5-2.6v-5.2L16 11z" fill="#FFFFFF"/></svg>',
                            ],
                            [
                                'name' => 'React JS',
                                'cat' => 'Frontend',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none"><ellipse cx="12" cy="12" rx="10" ry="4.2" stroke="#61DAFB" stroke-width="1.5"/><ellipse cx="12" cy="12" rx="10" ry="4.2" transform="rotate(60 12 12)" stroke="#61DAFB" stroke-width="1.5"/><ellipse cx="12" cy="12" rx="10" ry="4.2" transform="rotate(120 12 12)" stroke="#61DAFB" stroke-width="1.5"/><circle cx="12" cy="12" r="1.8" fill="#61DAFB"/></svg>',
                            ],
                            [
                                'name' => 'GoLang',
                                'cat' => 'Backend & Integration',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="#00ADD8"><path d="M1.81 10.19c.12-.5.35-.95.69-1.32.33-.37.76-.64 1.25-.79.49-.15 1.01-.17 1.51-.06.5.11.97.35 1.34.7.13.12.24.26.34.41-.33.15-.64.33-.94.54-.15-.17-.32-.3-.52-.39-.2-.09-.42-.12-.64-.09-.22.03-.43.12-.6.26-.17.14-.29.33-.35.54-.08.28-.06.58.05.85.11.27.32.48.58.6.26.12.56.14.83.06.27-.08.5-.26.65-.49.27.22.57.4.89.55-.17.33-.42.6-.74.79-.31.19-.68.28-1.05.26-.37-.02-.73-.14-1.03-.36-.3-.22-.53-.52-.66-.87-.16-.43-.19-.9-.09-1.35zm6.85-2.82c.22-.05.45-.05.67 0 .22.05.42.15.58.3.16.15.28.34.35.55.07.21.08.44.03.66-.05.22-.16.42-.31.58-.15.16-.34.28-.55.35-.21.07-.44.07-.66.02-.22-.05-.42-.16-.58-.31-.16-.15-.28-.34-.35-.55-.07-.21-.07-.44-.02-.66.05-.22.16-.42.31-.58.16-.15.34-.27.55-.34.2-.02.48-.02.48-.02zm6.75 3.39c-.06-.5-.25-.97-.55-1.36-.3-.39-.71-.68-1.18-.83-.47-.15-.97-.17-1.45-.06-.48.11-.92.36-1.27.72-.09.1-.18.2-.26.31.33.16.63.35.91.58.12-.17.27-.3.45-.4.18-.1.39-.14.6-.12.21.02.41.1.58.23.16.13.28.31.34.52.07.27.05.56-.05.82-.11.26-.31.46-.56.58-.25.12-.54.14-.8.06-.26-.08-.49-.24-.63-.47-.28.21-.58.39-.9.53.16.32.41.59.72.78.31.19.67.28 1.04.26.37-.02.72-.14 1.02-.35.3-.21.53-.5.67-.84.18-.42.22-.88.13-1.33v-.1zm4.8 2.37c-.12.43-.33.82-.62 1.15-.29.33-.65.58-1.07.72-.41.15-.86.18-1.29.11-.44-.08-.84-.27-1.17-.56-.12-.11-.23-.23-.33-.37.31-.18.6-.39.87-.63.15.17.34.29.56.36.22.07.45.07.67.01.22-.06.41-.18.55-.34.14-.17.22-.38.23-.6 0-.25-.09-.5-.26-.69-.17-.18-.4-.29-.65-.3-.38-.02-.76-.02-1.14 0-.15-.28-.24-.6-.25-.93.01-.36.14-.71.37-.99.23-.28.55-.47.9-.55.36-.08.73-.04 1.07.1.33.15.61.39.8.71.18.31.25.68.2 1.04-.37.07-.74.1-1.11.08-.02.16.03.32.13.44.1.13.25.21.41.23.23.03.46.03.68 0 .15.34.22.7.2 1.06z"/></svg>',
                            ],
                            [
                                'name' => 'Vue JS',
                                'cat' => 'Frontend',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none"><polygon points="12,19.2 1.6,2.4 6.8,2.4 12,10.8 17.2,2.4 22.4,2.4" fill="#42B883"/><polygon points="12,19.2 6.8,2.4 10.4,2.4 12,5 13.6,2.4 17.2,2.4" fill="#35495E"/></svg>',
                            ],
                            [
                                'name' => 'Java',
                                'cat' => 'Backend & Integration',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 32 32" fill="none"><path d="M11.5 23.2c-2.4.3-4.1-.5-4.1-.5s1.1.8 3.1 1.1c3.2.4 7.2.1 9.6-.8 0 0-1.1.5-3.3.7-1.7.1-3.5 0-5.3-.5z" fill="#5382A1"/><path d="M10.8 21.1c-3.1.4-5.2-.5-5.2-.5s1.3.8 3.7 1.1c3.9.4 8.9.3 12-1 0 0-1.3.5-4.1.7-2.3.1-4.4.1-6.4-.3z" fill="#E76F00"/><path d="M17 16.5c2 2 .7 3.7.7 3.7s1.1-1.1.4-2.8c-.7-1.5-2.4-2.3-1.3-4.5 1.5-2.9-2.1-5.6-2.1-5.6s.7 1.5.3 3.1c-.5 1.7-2.1 2.8-1.1 4.7 1 1.7 2.3 1.5 3.1 1.4z" fill="#EA2D2E"/><path d="M22.5 24c-.5.4-1.3.7-2.3.9 3.5.2 6.5-.9 6.5-.9s-1.3.8-4.2 1.1c-3.7.4-8.8.2-12-.7 0 0 2.2.8 6.5.8 4 0 7.8-.5 9.8-1.4 1.5-.7 2.1-1.6 2.1-1.6s-.9 1.1-6.4 1.8z" fill="#5382A1"/></svg>',
                            ],
                            [
                                'name' => 'Angular JS',
                                'cat' => 'Frontend',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none"><polygon points="12,2 2,5.6 3.6,17.4 12,22 20.4,17.4 22,5.6" fill="#DD0031"/><polygon points="12,2 12,22 20.4,17.4 22,5.6" fill="#C3002F"/><polygon points="12,6.5 7.8,16 10,16 10.8,14 13.2,14 14,16 16.2,16" fill="#FFFFFF"/><polygon points="12,10.8 11.2,12.6 12.8,12.6" fill="#DD0031"/></svg>',
                            ],
                            [
                                'name' => 'Talend ESB',
                                'cat' => 'Backend & Integration',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#FF5D5B"/><path d="M8.5 8h7v2.5h-2.2v6.5h-2.6v-6.5H8.5V8z" fill="#FFFFFF"/></svg>',
                            ],
                            [
                                'name' => 'Flutter',
                                'cat' => 'Mobile',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none"><polygon points="14,2 4,12 7.2,15.2 20.4,2" fill="#54C5F8"/><polygon points="13.8,12 8.4,17.4 13,22 18.4,22 13.8,17.4" fill="#02569B"/><polygon points="9.5,16.3 12,13.8 16.6,18.4 14.1,20.9" fill="#0175C2"/></svg>',
                            ],
                        ];
                    @endphp

                    {{-- 4x Repeated sets for buffer-protected infinite looping --}}
                    @for ($set = 0; $set < 4; $set++)
                        @foreach ($row1 as $item)
                            <div draggable="false"
                                class="hover:border-brand-primary/50 flex shrink-0 select-none items-center gap-3 rounded-xl border border-slate-200/90 bg-white px-4 py-2.5 shadow-sm transition-all duration-300 hover:scale-105 hover:shadow-lg">
                                <div class="flex h-7 w-7 shrink-0 items-center justify-center">
                                    {!! $item['svg'] !!}
                                </div>
                                <div class="flex flex-col">
                                    <span
                                        class="whitespace-nowrap text-sm font-bold tracking-tight text-slate-900">{{ $item['name'] }}</span>
                                    <span
                                        class="whitespace-nowrap font-mono text-[10px] font-medium text-slate-500">{{ $item['cat'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    @endfor
                </div>

                <!-- Track Row 2: Mobile, Database & Cloud (Scrollable & Draggable) -->
                <div id="tech-track-2"
                    class="tech-scroll-track scrollbar-none mt-3 flex cursor-grab select-none items-center gap-4 overflow-x-auto py-2 active:cursor-grabbing">
                    @php
                        $row2 = [
                            [
                                'name' => 'KMP',
                                'cat' => 'Mobile',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none"><polygon points="22,2 2,2 2,22 22,22 12,12" fill="url(#kmp-grad-app)"/><defs><linearGradient id="kmp-grad-app" x1="2" y1="2" x2="22" y2="22" gradientUnits="userSpaceOnUse"><stop stop-color="#C711E1"/><stop offset="0.5" stop-color="#7F52FF"/><stop offset="1" stop-color="#E4485D"/></linearGradient></defs></svg>',
                            ],
                            [
                                'name' => 'PostgreSQL',
                                'cat' => 'Database',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none"><path d="M12 2C6.48 2 2 6.48 2 12c0 4.14 2.53 7.69 6.13 9.17.4.07.55-.17.55-.38v-1.35c-2.48.54-3-1.2-3-1.2-.4-1.03-1-1.3-1-1.3-.82-.56.06-.55.06-.55.9.06 1.38.93 1.38.93.8 1.38 2.11.98 2.62.75.08-.58.31-.98.57-1.2-1.98-.23-4.06-.99-4.06-4.41 0-.97.35-1.77.92-2.4-.09-.23-.4-1.13.09-2.36 0 0 .75-.24 2.45.91.71-.2 1.47-.3 2.23-.3.76 0 1.52.1 2.23.3 1.7-1.15 2.45-.91 2.45-.91.49 1.23.18 2.13.09 2.36.57.63.92 1.43.92 2.4 0 3.43-2.09 4.18-4.07 4.4.32.28.61.83.61 1.67v2.48c0 .22.14.46.55.38C19.47 19.69 22 16.14 22 12c0-5.52-4.48-10-10-10z" fill="#336791"/></svg>',
                            ],
                            [
                                'name' => 'Cloudflare',
                                'cat' => 'Cloud & Infrastructure',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none"><path d="M18.2 11.2c-.3-2.3-2.3-4.1-4.7-4.1-1.9 0-3.6 1.1-4.4 2.8-.4-.2-.9-.3-1.4-.3-1.8 0-3.3 1.4-3.5 3.2C2.7 13.1 2 14.2 2 15.5 2 17.4 3.6 19 5.5 19h12.8c2 0 3.7-1.6 3.7-3.7 0-1.9-1.5-3.5-3.4-3.7-.1-.1-.3-.3-.4-.4z" fill="#F38020"/><path d="M17.5 19c1.5 0 2.8-1 3.2-2.5-.4-.1-.8-.2-1.3-.2-1.7 0-3.1 1.1-3.6 2.7h1.7z" fill="#FAAE40"/></svg>',
                            ],
                            [
                                'name' => 'MongoDB',
                                'cat' => 'Database',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none"><path d="M12 2C11.5 2 11 3.5 11 4.5c0 4.5-4 7.5-4 11.5 0 3.5 2.5 6 5 6 2.5 0 5-2.5 5-6 0-4-4-7-4-11.5 0-1-.5-2.5-1-2.5z" fill="#47A248"/><path d="M12 2.5v19c1.8 0 3.5-1.5 3.5-5 0-3.5-3-6-3-9.5 0-2.5-.3-4-.5-4.5z" fill="#499D4A"/><path d="M12 22c-.2 0-.4 0-.5-.1v-19c.1 0 .2.1.3.3.3.6.7 2.2.7 4.3 0 3.5-3 6-3 9.5 0 3.3 1.5 4.8 3.5 5z" fill="#3FA037"/><path d="M11.5 21.8c.2.1.4.1.5.2v-20s-.2 0-.3.1c-.2.5-.5 1.5-.5 2.4 0 4.5-4 7.5-4 11.5 0 3.5 2 5.5 4.3 5.8z" fill="#13AA52"/></svg>',
                            ],
                            [
                                'name' => 'AWS',
                                'cat' => 'Cloud & Infrastructure',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none"><path d="M6.3 11.2c0-.7.2-1.3.5-1.8.4-.5.9-.8 1.5-.8.5 0 .9.2 1.2.5.3.3.4.8.4 1.4v2.9h1.6V10c0-1.1-.3-1.9-.9-2.5-.6-.6-1.4-.9-2.4-.9-1.6 0-2.8.9-3.2 2.3l1.3.3zm6.2 2.2l1.6-4.7h1.6l-2.4 6.2h-1.5l-1.4-3.8-1.4 3.8H7.7L5.3 8.7h1.6l1.6 4.7 1.4-3.9h1.3l1.3 3.9zm6.1-2.4c.5 0 .9-.1 1.2-.4.3-.3.5-.7.5-1.1 0-.4-.2-.8-.5-1-.3-.3-.7-.4-1.3-.4-.5 0-1 .1-1.4.4-.4.2-.7.6-.8 1.1l-1.4-.2c.2-.9.7-1.6 1.4-2.1.8-.5 1.7-.7 2.7-.7 1.1 0 2 .3 2.7.9.6.6 1 1.4 1 2.3v3.7h-1.5v-.8c-.3.3-.7.6-1.1.7-.4.2-.9.2-1.5.2-.9 0-1.6-.2-2.1-.7-.5-.5-.8-1.2-.8-1.9 0-.8.3-1.5.9-2 .6-.4 1.4-.7 2.4-.7h1.4v-.3c0-.4-.1-.7-.4-.9-.3-.2-.7-.3-1.1-.3-.4 0-.8.1-1.1.3-.3.2-.5.5-.6.8l-1.4-.3c.2-.7.6-1.2 1.2-1.6.6-.4 1.4-.6 2.3-.6 1.1 0 1.9.3 2.5.8.6.5.9 1.3.9 2.2v4.8h-1.5v-.8c-.4.3-.8.6-1.2.7-.5.2-1 .3-1.6.3-.9 0-1.7-.2-2.3-.7-.6-.5-.9-1.2-.9-2.1 0-.9.3-1.6 1-2.1.6-.5 1.5-.7 2.5-.7h1.5v-.2c0-.4-.1-.7-.4-.9-.3-.2-.7-.3-1.2-.3-.4 0-.8.1-1.1.3-.3.2-.5.5-.6.9l-1.4-.4z" fill="#232F3E"/><path d="M19.8 17.5c-2.8 2-6.5 2.5-9.9 1.5-2.4-.7-4.4-2-6-3.7-.2-.2 0-.5.2-.4 3.7 2 8 2.3 12.1.8.6-.2 1.1.4.6.8-.2.2-.4.3-.6.4l3.6.6z" fill="#FF9900"/><path d="M20.8 16.5l-3.2-.5c-.3 0-.4-.3-.2-.5l1.6-1.6c.2-.2.5-.1.5.2l1.3 2.4z" fill="#FF9900"/></svg>',
                            ],
                            [
                                'name' => 'Oracle',
                                'cat' => 'Database',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none"><path d="M16.5 4h-9a8 8 0 000 16h9a8 8 0 000-16zm-.3 12.8h-8.4a4.8 4.8 0 010-9.6h8.4a4.8 4.8 0 010 9.6z" fill="#F80000"/></svg>',
                            ],
                            [
                                'name' => 'GCP',
                                'cat' => 'Cloud & Infrastructure',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none"><path d="M18.8 10.8c-.4-2.2-2.3-3.8-4.6-3.8-1.5 0-2.9.7-3.8 1.9l2.4 2.4c.4-.5.9-.8 1.5-.8 1.1 0 2 .9 2 2v.5h1.2c.9 0 1.6.7 1.6 1.6 0 .9-.7 1.6-1.6 1.6H7.5c-1.4 0-2.5-1.1-2.5-2.5 0-1.3.9-2.3 2.2-2.5l-.2-1.4C5.3 9.6 4 11.1 4 12.9c0 1.9 1.6 3.5 3.5 3.5h10.8c1.7 0 3.2-1.4 3.2-3.2 0-1.6-1.2-2.9-2.7-3.1z" fill="#4285F4"/><path d="M14.2 7c-1.5 0-2.9.7-3.8 1.9l1.7 1.7c.6-.7 1.3-1.2 2.1-1.2v-2.4z" fill="#EA4335"/><path d="M8.7 10.9l-1.7-1.7C6.1 10 5.4 11.3 5.1 12.8l2.4.4c.2-.9.6-1.7 1.2-2.3z" fill="#FBBC05"/><path d="M7.5 16.4h10.8c.8 0 1.6-.3 2.2-.9l-1.7-1.7c-.1.1-.3.2-.5.2H7.5c-.6 0-1.1-.5-1.1-1.1 0-.4.2-.7.5-.9l-1.7-1.7C4.5 10.9 4 11.8 4 12.9c0 1.9 1.6 3.5 3.5 3.5z" fill="#34A853"/></svg>',
                            ],
                            [
                                'name' => 'SQL Server',
                                'cat' => 'Database',
                                'svg' =>
                                    '<svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none"><path d="M12 3c-4.42 0-8 1.34-8 3v12c0 1.66 3.58 3 8 3s8-1.34 8-3V6c0-1.66-3.58-3-8-3z" fill="#E23528"/><path d="M20 10c0 1.66-3.58 3-8 3s-8-1.34-8-3M20 14c0 1.66-3.58 3-8 3s-8-1.34-8-3" stroke="#FFFFFF" stroke-width="1.2"/><path d="M4 6c0 1.66 3.58 3 8 3s8-1.34 8-3" fill="#FF5252"/></svg>',
                            ],
                        ];
                    @endphp

                    {{-- 4x Repeated sets for buffer-protected infinite looping --}}
                    @for ($set = 0; $set < 4; $set++)
                        @foreach ($row2 as $item)
                            <div draggable="false"
                                class="hover:border-brand-primary/50 flex shrink-0 select-none items-center gap-3 rounded-xl border border-slate-200/90 bg-white px-4 py-2.5 shadow-sm transition-all duration-300 hover:scale-105 hover:shadow-lg">
                                <div class="flex h-7 w-7 shrink-0 items-center justify-center">
                                    {!! $item['svg'] !!}
                                </div>
                                <div class="flex flex-col">
                                    <span
                                        class="whitespace-nowrap text-sm font-bold tracking-tight text-slate-900">{{ $item['name'] }}</span>
                                    <span
                                        class="whitespace-nowrap font-mono text-[10px] font-medium text-slate-500">{{ $item['cat'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    @endfor
                </div>
            </div>
        </div>

    </div>
</section>
