<!-- SECTION TENTANG KAMI -->
<section id="tentang"
    class="border-brand-border/40 bg-brand-dark relative flex min-h-fit flex-col justify-center overflow-hidden border-b py-16 sm:py-20 lg:py-28">
    <!-- Subtle Ambient Background Glows -->
    <div class="bg-brand-primary/10 pointer-events-none absolute -left-24 top-1/4 h-96 w-96 rounded-full blur-3xl"></div>
    <div class="pointer-events-none absolute -right-24 bottom-1/4 h-96 w-96 rounded-full bg-sky-500/10 blur-3xl"></div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- Company Philosophy & Values -->
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-14">

            <!-- Left Column: Story & Metrics -->
            <div class="lg:col-span-5">
                <div class="mb-3 flex items-center gap-2">
                    <span class="font-mono text-xs font-bold uppercase tracking-widest text-sky-400">
                        {{ __("messages.about.tag") }}
                    </span>
                </div>
                <h2 class="text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl">
                    {{ __("messages.about.title") }}
                </h2>
                <p class="mt-5 text-sm leading-relaxed text-slate-300 sm:text-base">
                    {{ __("messages.about.desc_1") }}
                </p>
                <p class="mt-3 text-sm leading-relaxed text-slate-400 sm:text-base">
                    {{ __("messages.about.desc_2") }}
                </p>
            </div>

            <!-- Right Column: 4 Engineering Pillars Cards -->
            <div class="lg:col-span-7">
                @php
                    $pillars = [
                        [
                            "tag" => __("messages.about.pillars.p1_tag"),
                            "title" => __("messages.about.pillars.p1_title"),
                            "desc" => __("messages.about.pillars.p1_desc"),
                            "svg" =>
                                '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>',
                        ],
                        [
                            "tag" => __("messages.about.pillars.p2_tag"),
                            "title" => __("messages.about.pillars.p2_title"),
                            "desc" => __("messages.about.pillars.p2_desc"),
                            "svg" =>
                                '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>',
                        ],
                        [
                            "tag" => __("messages.about.pillars.p3_tag"),
                            "title" => __("messages.about.pillars.p3_title"),
                            "desc" => __("messages.about.pillars.p3_desc"),
                            "svg" =>
                                '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>',
                        ],
                        [
                            "tag" => __("messages.about.pillars.p4_tag"),
                            "title" => __("messages.about.pillars.p4_title"),
                            "desc" => __("messages.about.pillars.p4_desc"),
                            "svg" =>
                                '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" /></svg>',
                        ],
                    ];
                @endphp

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5">
                    @foreach ($pillars as $pillar)
                        <div
                            class="hover:border-brand-primary/50 group relative flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-[#FBFBFA] p-5 sm:p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-xl">
                            <div>
                                <div class="mb-4 flex items-center justify-between">
                                    <div
                                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#002B66] text-white shadow-md shadow-[#002B66]/20 transition-transform duration-300 group-hover:scale-105">
                                        {!! $pillar["svg"] !!}
                                    </div>
                                    <span
                                        class="text-brand-primary font-mono text-xs font-bold uppercase tracking-wider">
                                        {{ $pillar["tag"] }}
                                    </span>
                                </div>
                                <h3
                                    class="group-hover:text-brand-primary text-base font-bold text-slate-900 transition-colors">
                                    {{ $pillar["title"] }}
                                </h3>
                                <p class="mt-2 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                    {{ $pillar["desc"] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

