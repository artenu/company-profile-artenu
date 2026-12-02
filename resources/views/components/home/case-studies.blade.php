<!-- SECTION PRODUK UNGGULAN & SOLUSI ENTERPRISE (OPTION A: INTERACTIVE TABBED STAGE) -->
<section id="portofolio" class="overflow-hidden border-b border-slate-200/80 bg-[#FBFBFA] py-24">
    <div id="products-showcase" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="mb-12 max-w-3xl">
            <div class="mb-3 flex items-center gap-2">
                <span class="text-brand-primary font-mono text-xs font-bold uppercase tracking-widest">
                    {{ __('messages.products.tag') }}
                </span>
            </div>
            <h2 class="text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl lg:text-5xl">
                {{ __('messages.products.title') }}
            </h2>
            <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg">
                {{ __('messages.products.subtitle') }}
            </p>
        </div>

        @php
            $products = [
                'atms' => [
                    'key' => 'atms',
                    'icon' =>
                        '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="2" width="12" height="20" rx="6" /><circle cx="12" cy="7" r="1.8" fill="currentColor" /><circle cx="12" cy="12" r="1.8" fill="currentColor" /><circle cx="12" cy="17" r="1.8" fill="currentColor" /></svg>',
                    'url_mock' => 'atms.artenuteknologi.com/dashboard',
                    'data' => __('messages.products.items.atms'),
                ],
                'fms' => [
                    'key' => 'fms',
                    'icon' =>
                        '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2" /><path d="M15 18H9" /><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.62l-3.48-4.35A1 1 0 0 0 17.52 8H14v10" /><circle cx="7" cy="18" r="2" /><circle cx="17" cy="18" r="2" /></svg>',
                    'url_mock' => 'fms.artenuteknologi.com/digital-twin',
                    'data' => __('messages.products.items.fms'),
                ],
                'ass' => [
                    'key' => 'ass',
                    'icon' =>
                        '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2" /><polyline points="2 17 12 22 22 17" /><polyline points="2 12 12 17 22 12" /></svg>',
                    'url_mock' => 'ass.artenuteknologi.com/hr-radar',
                    'data' => __('messages.products.items.ass'),
                ],
                'monitoring' => [
                    'key' => 'monitoring',
                    'icon' =>
                        '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18" /><path d="m19 9-5 5-4-4-3 3" /><circle cx="19" cy="9" r="1.5" fill="currentColor" /></svg>',
                    'url_mock' => 'grafana.artenuteknologi.com/single-dashboard',
                    'data' => __('messages.products.items.monitoring'),
                ],
            ];
        @endphp

        <!-- 4 Product Category Selector Tabs -->
        <div class="mb-8 grid grid-cols-2 gap-2.5 sm:grid-cols-4 sm:gap-3">
            @foreach ($products as $key => $p)
                @php $isFirst = $loop->first; @endphp
                <button type="button" data-product="{{ $key }}" role="tab"
                    aria-selected="{{ $isFirst ? 'true' : 'false' }}"
                    class="product-tab-btn active:scale-98 {{ $isFirst ? 'bg-[#002B66] text-white border-[#002B66] shadow-md' : 'bg-white text-slate-700 border-slate-200/90 hover:border-slate-300' }} group flex items-center gap-2.5 rounded-xl border p-2.5 text-left transition-all duration-200 sm:gap-3.5 sm:rounded-2xl sm:p-4">
                    <div
                        class="tab-icon-box {{ $isFirst ? 'bg-white/20 text-white' : 'bg-slate-100 text-[#002B66]' }} flex h-9 w-9 shrink-0 items-center justify-center rounded-lg transition-all duration-200 sm:h-11 sm:w-11 sm:rounded-xl">
                        {!! $p['icon'] !!}
                    </div>
                    <div class="min-w-0 flex-1">
                        <span class="block truncate font-mono text-xs font-bold tracking-tight sm:text-sm">
                            {{ $p['data']['code'] }}
                        </span>
                        <span class="block truncate text-[10px] font-medium opacity-80 sm:text-[11px]">
                            {{ $p['data']['badge'] }}
                        </span>
                    </div>
                </button>
            @endforeach
        </div>

        <!-- Product Panels Container -->
        <div class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-sm sm:rounded-3xl sm:p-8 lg:p-10">
            @foreach ($products as $key => $p)
                @php
                    $isFirst = $loop->first;
                    $item = $p['data'];
                    $subviews = $item['subviews'];
                    $firstSub = $subviews[0];
                @endphp

                <div class="product-panel {{ $isFirst ? 'block' : 'hidden' }}" data-panel="{{ $key }}">
                    <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-12 lg:gap-10">

                        <!-- Left Visual Showcase Stage (60% on desktop) -->
                        <div class="flex flex-col justify-between lg:col-span-7">
                            <div>
                                <!-- Feature Subview Switcher Pills -->
                                @if (count($subviews) > 1)
                                    <div class="mb-4 flex flex-wrap items-center gap-2">
                                        <span class="mr-1 text-xs font-semibold text-slate-500">Views:</span>
                                        @foreach ($subviews as $idx => $sub)
                                            <button type="button" data-img="{{ asset($sub['image']) }}"
                                                data-caption="{{ $sub['desc'] }}" data-label="{{ $sub['label'] }}"
                                                class="subview-pill {{ $loop->first ? 'bg-[#002B66] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 font-mono text-xs font-medium transition-all duration-200">
                                                <span
                                                    class="{{ $loop->first ? 'bg-sky-400' : 'bg-slate-400' }} h-1.5 w-1.5 rounded-full"></span>
                                                <span>{{ $sub['label'] }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                @endif

                                <!-- Application Browser Window Frame -->
                                <div
                                    class="overflow-hidden rounded-2xl border border-slate-200/90 bg-slate-900 shadow-xl shadow-slate-900/10">
                                    <!-- Window Header Bar -->
                                    <div
                                        class="flex items-center justify-between border-b border-slate-800 bg-slate-950/80 px-3 py-2.5 sm:px-4 sm:py-3">
                                        <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
                                            <span class="h-2.5 w-2.5 rounded-full bg-rose-500/80 sm:h-3 sm:w-3"></span>
                                            <span class="h-2.5 w-2.5 rounded-full bg-amber-500/80 sm:h-3 sm:w-3"></span>
                                            <span
                                                class="h-2.5 w-2.5 rounded-full bg-emerald-500/80 sm:h-3 sm:w-3"></span>
                                        </div>
                                        <div
                                            class="flex min-w-0 items-center gap-1.5 rounded-md bg-slate-900 px-2 py-1 font-mono text-[10px] text-slate-400 sm:gap-2 sm:px-3 sm:text-[11px]">
                                            <svg class="h-3 w-3 shrink-0 text-slate-500" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                            </svg>
                                            <span
                                                class="max-w-[160px] truncate sm:max-w-xs md:max-w-none">https://{{ $p['url_mock'] }}</span>
                                        </div>
                                        <div class="hidden w-12 sm:block"></div>
                                    </div>

                                    <!-- Mockup Screenshot Container with Interactive Zoom Trigger -->
                                    <div class="preview-zoom-btn group/img relative cursor-zoom-in bg-slate-950"
                                        title="{{ __('messages.products.zoom_hint') }}">
                                        <img src="{{ asset($firstSub['image']) }}" alt="{{ $firstSub['label'] }}"
                                            class="preview-screen-img h-auto w-full object-cover transition-all duration-300 group-hover/img:scale-[1.01]" />

                                        <!-- Zoom Hint Overlay Badge -->
                                        <div
                                            class="group-hover/img:bg-brand-primary pointer-events-none absolute bottom-3 right-3 flex items-center gap-1.5 rounded-lg border border-white/20 bg-slate-950/80 px-3 py-1.5 font-mono text-xs font-semibold text-white backdrop-blur-sm transition-all duration-200">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                                            </svg>
                                            <span>{{ __('messages.products.zoom_hint') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Image Caption -->
                            <div class="mt-3 flex items-center justify-between text-xs text-slate-500">
                                <p class="preview-screen-caption font-medium italic text-slate-600">
                                    {{ $firstSub['desc'] }}
                                </p>
                            </div>
                        </div>

                        <!-- Right Details Column (40% on desktop) -->
                        <div class="flex flex-col justify-between lg:col-span-5">
                            <div>
                                <!-- Product Badge -->
                                <span
                                    class="text-brand-primary mb-2 inline-block font-mono text-xs font-bold uppercase tracking-wider">
                                    {{ $item['badge'] }}
                                </span>
                                <h3
                                    class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl lg:text-3xl">
                                    {{ $item['name'] }}
                                </h3>

                                <!-- Tagline / Impact Statement -->
                                <p class="mt-3 text-sm font-semibold leading-relaxed text-slate-700">
                                    {{ $item['tagline'] }}
                                </p>

                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                    {{ $item['desc'] }}
                                </p>

                                <!-- Core Capabilities List -->
                                <div class="mt-6 border-t border-slate-100 pt-5">
                                    <span
                                        class="block font-mono text-xs font-bold uppercase tracking-wider text-slate-900">
                                        {{ $item['features_title'] }}
                                    </span>
                                    <ul class="mt-3 space-y-2.5">
                                        @foreach ($item['features'] as $feat)
                                            <li class="flex items-start gap-2.5 text-xs text-slate-600 sm:text-sm">
                                                <div
                                                    class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                                                    <svg class="h-2.5 w-2.5" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="3">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </div>
                                                <span>{{ $feat }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            <!-- Consultation / Demo CTA Button -->
                            <div class="mt-5 border-t border-slate-100 pt-6">
                                <a href="#kontak"
                                    class="group/cta bg-brand-primary shadow-brand-primary/20 hover:bg-brand-hover flex items-center justify-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:shadow-lg">
                                    <span>{{ __('messages.products.discuss') }}</span>
                                    <span
                                        class="transition-transform duration-200 group-hover/cta:translate-x-1">&rarr;</span>
                                </a>
                            </div>

                        </div>

                    </div>
                </div>
            @endforeach
        </div>

    </div>

    <!-- Lightbox Modal for Crisp Full-Screen UI Inspection -->
    <div id="product-lightbox"
        class="lightbox-backdrop fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/85 p-2 backdrop-blur-md sm:p-4"
        role="dialog" aria-modal="true">
        <div
            class="relative max-h-[92vh] w-full max-w-6xl overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-2 shadow-2xl">
            <!-- Modal Header / Controls -->
            <div class="flex items-center justify-between border-b border-slate-800 px-3 py-2 sm:px-4 sm:py-2.5">
                <span id="lightbox-caption" class="truncate pr-2 font-mono text-xs font-bold text-slate-300"></span>
                <button id="lightbox-close" type="button"
                    class="flex min-h-[36px] min-w-[36px] shrink-0 items-center justify-center rounded-lg p-2 text-slate-400 transition hover:bg-slate-800 hover:text-white"
                    aria-label="{{ __('messages.products.close') }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <!-- Expanded Image -->
            <div class="max-h-[82vh] overflow-auto">
                <img id="lightbox-img" src="" alt="Full-Screen Preview"
                    class="h-auto w-full rounded-b-xl object-contain" />
            </div>
        </div>
    </div>
</section>
