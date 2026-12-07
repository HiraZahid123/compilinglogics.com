@extends('layouts.site')

@section('title', $project['name'].' — Case Study — Compiling Logics')
@section('description', \Illuminate\Support\Str::limit($project['text'], 155))
@section('robots', 'noindex, nofollow')
@section('landing-chrome', 'true')

@php
    $assetUrl = fn (string $path): string => asset($path).(is_file(public_path($path)) ? '?v='.filemtime(public_path($path)) : '');
    $heroImageUrl = $assetUrl($project['image']);
    $videoUrl = !empty($project['video']) ? $assetUrl($project['video']) : null;
    $chapters = $project['chapters'] ?? [];
    $chaptersPayload = array_map(fn ($c) => [
        'badge' => $c['badge'],
        'timecode' => $c['timecode'],
        'progress' => $c['progress'],
        'caption' => $c['caption'],
        'image' => $assetUrl($c['image']),
    ], $chapters);
    $gallery = $project['gallery'] ?? [];
    $architecture = $project['architecture'] ?? [];
    $deliverables = $project['deliverables'] ?? [];
@endphp

@section('content')
<div class="font-electrolize text-black">
    {{-- ============ HERO ============ --}}
    <section class="relative overflow-hidden border-b border-[#2B2F40] bg-black text-white">
        <img src="{{ asset('images/about/about.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 size-full object-cover object-center opacity-35">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-black/55 via-[#001858]/30 to-black/85" aria-hidden="true"></div>

        <div class="relative z-10 mx-auto flex max-w-7xl flex-col gap-10 px-6 py-16 lg:py-24">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#2B2F40] pb-6">
                <a href="{{ route('work') }}" class="inline-flex items-center gap-2 font-label text-xs tracking-[0.08em] text-[#DDE1FF] uppercase transition-colors hover:text-white">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    Back to Portfolio
                </a>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-2 rounded-sm border border-eccentric-blue bg-[#181B26] px-3 py-1 font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">
                        <span class="size-1.5 bg-eccentric-blue" aria-hidden="true"></span>
                        CASE STUDY // {{ $project['label'] }}
                    </span>
                    @if (!empty($project['url']))
                        <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-sm border border-[#2B2F40] bg-[#181B26] px-3 py-1 font-label text-[11px] tracking-[0.1em] text-white uppercase transition-colors hover:border-eccentric-blue hover:text-[#DDE1FF]">
                            Live Site
                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">arrow_outward</span>
                        </a>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                <div class="flex flex-col gap-6 lg:col-span-6">
                    <h1 class="font-headline text-4xl leading-[1.12] tracking-[-0.02em] text-balance text-white md:text-[48px]">
                        {{ $project['name'] }} <span class="text-[#DDE1FF]">Case Study</span>
                    </h1>
                    <p class="max-w-prose font-body text-base leading-[26px] text-pretty text-[#E2E5F0]">
                        {{ $project['text'] }}
                    </p>
                    <div class="flex flex-wrap items-center gap-4 pt-1">
                        <a href="#video-walkthrough" class="inline-flex items-center justify-center gap-2 rounded-sm bg-eccentric-blue px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase transition-colors hover:bg-[#002388]">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">play_circle</span>
                            Interactive Walkthrough
                        </a>
                        <a href="#visual-gallery" class="inline-flex items-center justify-center gap-2 rounded-sm border border-white/80 bg-[#181B26] px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase transition-colors hover:bg-white hover:text-black">
                            View Product Screens ({{ count($gallery) }})
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="overflow-hidden rounded-sm border border-[#2B2F40] bg-[#11131B] shadow-2xl">
                        <div class="flex items-center justify-between border-b border-[#2B2F40] bg-[#181B26] px-4 py-2.5">
                            <div class="flex items-center gap-1.5" aria-hidden="true">
                                <span class="size-2.5 rounded-full bg-[#3A3F54]"></span>
                                <span class="size-2.5 rounded-full bg-[#3A3F54]"></span>
                                <span class="size-2.5 rounded-full bg-eccentric-blue"></span>
                            </div>
                            <span class="font-label text-[10px] tracking-[0.14em] text-[#B8BCCB] uppercase">
                                {{ parse_url($project['url'] ?? '', PHP_URL_HOST) ?: $project['slug'].'.com' }}
                            </span>
                        </div>
                        <div class="aspect-[16/10] w-full overflow-hidden bg-black">
                            <img src="{{ $heroImageUrl }}" alt="{{ $project['name'] }} platform hero interface" class="size-full object-cover object-top">
                        </div>
                    </div>
                </div>
            </div>

            <dl class="grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['OUTCOME', $project['metric'], 'Measured project impact', true],
                    ['INDUSTRY', $project['label'], 'Domain specialization', false],
                    ['UPTIME SLA', $project['uptime'] ?? '99.98%', '24/7 platform availability', true],
                    ['TIMELINE', $project['timeline'] ?? '8 Weeks', $project['role'] ?? 'Discovery to rollout', false],
                ] as [$label, $value, $subtext, $accent])
                    <div class="flex flex-col justify-between gap-2 rounded-sm border {{ $loop->first ? 'border-eccentric-blue' : 'border-[#2B2F40]' }} bg-[#181B26]/95 p-6">
                        <dt class="font-label text-[11px] tracking-[0.15em] {{ $accent ? 'text-[#DDE1FF]' : 'text-[#B8BCCB]' }} uppercase">{{ $label }}</dt>
                        <dd class="font-headline text-2xl tabular-nums {{ $accent ? 'text-[#DDE1FF]' : 'text-white' }}">{{ $value }}</dd>
                        <dd class="font-body text-sm text-[#B8BCCB]">{{ $subtext }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- ============ INTERACTIVE WALKTHROUGH ============ --}}
    @if ($chapters !== [])
    <section id="video-walkthrough" class="scroll-mt-20 border-b border-[#D5D8E4] bg-white py-20 lg:py-24">
        <div class="mx-auto flex max-w-7xl flex-col gap-10 px-6">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="flex max-w-2xl flex-col gap-3">
                    <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">INTERACTIVE DEMO // PRODUCT WALKTHROUGH</span>
                    <h2 class="font-headline text-[28px] leading-[34px] text-black lg:text-[36px] lg:leading-[43px]">
                        See {{ $project['name'] }} in <span class="text-eccentric-blue">Live Operation</span>
                    </h2>
                </div>
                <p class="max-w-md font-body text-sm leading-[21px] text-[#454651]">
                    Select a workflow chapter to inspect how the product interface, core logic, and user experience come together.
                </p>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-12">
                @if ($videoUrl)
                    <div class="relative flex min-h-[380px] flex-col justify-between overflow-hidden rounded-sm border border-[#2B2F40] bg-black text-white lg:col-span-8">
                        <div class="flex items-center justify-between gap-4 border-b border-[#2B2F40] bg-[#181B26] px-5 py-3">
                            <span id="demo-chapter-badge" class="rounded-sm bg-eccentric-blue px-2.5 py-1 font-label text-[11px] tracking-[0.15em] text-white uppercase">
                                {{ $chapters[0]['badge'] }}
                            </span>
                            <span class="font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">HD VIDEO WALKTHROUGH</span>
                        </div>
                        <div class="relative flex flex-1 items-center justify-center bg-black">
                            <video
                                src="{{ $videoUrl }}"
                                poster="{{ $heroImageUrl }}"
                                controls
                                playsinline
                                preload="metadata"
                                class="aspect-video w-full bg-black object-contain"
                            ></video>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#2B2F40] bg-[#11131B] px-5 py-3.5">
                            <span id="demo-caption" class="font-body text-sm text-white">{{ $chapters[0]['caption'] }}</span>
                            <span id="demo-timecode" class="font-label text-[11px] tracking-[0.12em] text-[#B8BCCB] uppercase tabular-nums">{{ $project['name'] }} Demo</span>
                        </div>
                    </div>
                @else
                    <div class="relative flex min-h-[380px] flex-col justify-between overflow-hidden rounded-sm border border-[#2B2F40] bg-black text-white lg:col-span-8">
                        <img
                            id="demo-preview-img"
                            src="{{ $assetUrl($chapters[0]['image']) }}"
                            alt="{{ $project['name'] }} live product walkthrough"
                            class="absolute inset-0 size-full object-cover object-top transition-opacity duration-300"
                        >
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/95 via-black/25 to-black/60"></div>

                        <div class="relative z-10 flex items-center justify-between gap-4 p-5 sm:p-6">
                            <span id="demo-chapter-badge" class="rounded-sm bg-eccentric-blue px-2.5 py-1 font-label text-[11px] tracking-[0.15em] text-white uppercase">
                                {{ $chapters[0]['badge'] }}
                            </span>
                            <span id="demo-timecode" class="rounded-sm border border-[#2B2F40] bg-black/85 px-2.5 py-1 font-label text-xs text-white tabular-nums">
                                {{ $chapters[0]['timecode'] }}
                            </span>
                        </div>

                        <div class="relative z-10 flex justify-center py-6">
                            <button
                                id="demo-play-btn"
                                type="button"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-sm bg-eccentric-blue px-6 py-3 font-label text-xs tracking-[0.06em] text-white uppercase shadow-lg transition-colors hover:bg-[#002388]"
                            >
                                <span id="demo-play-icon" class="material-symbols-outlined text-[22px]" aria-hidden="true">play_arrow</span>
                                <span id="demo-play-label">Auto-Cycle Screens</span>
                            </button>
                        </div>

                        <div class="relative z-10 flex flex-col gap-3 border-t border-[#2B2F40] bg-black/85 p-5 backdrop-blur-xs sm:p-6">
                            <div class="h-1.5 overflow-hidden rounded-sm bg-[#2B2F40]">
                                <div id="demo-progress" class="h-full bg-eccentric-blue transition-all duration-300" style="width: {{ $chapters[0]['progress'] }}"></div>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <span id="demo-caption" class="font-body text-sm text-white">{{ $chapters[0]['caption'] }}</span>
                                <span class="font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">PRODUCT PREVIEW</span>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="flex flex-col justify-between gap-4 lg:col-span-4">
                    @foreach ($chapters as $chapter)
                        <button
                            type="button"
                            data-chapter="{{ $loop->index }}"
                            class="chapter-btn flex cursor-pointer flex-col gap-1.5 rounded-sm border {{ $loop->first ? 'border-eccentric-blue bg-[#EDF1FF]' : 'border-[#D5D8E4] bg-[#F8F9FC] hover:border-eccentric-blue' }} p-5 text-left transition-colors"
                        >
                            <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">
                                {{ sprintf('%02d', $loop->iteration) }} // {{ explode(' / ', $chapter['timecode'])[0] }}
                            </span>
                            <span class="chapter-title font-title text-lg {{ $loop->first ? 'text-[#002388]' : 'text-black' }}">
                                {{ $chapter['title'] }}
                            </span>
                            <span class="chapter-summary font-body text-sm leading-[20px] {{ $loop->first ? 'text-[#002388]' : 'text-[#454651]' }}">
                                {{ $chapter['summary'] }}
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- ============ PRODUCT VISUALS & SCREENS GALLERY ============ --}}
    @if ($gallery !== [])
    <section id="visual-gallery" class="modular-grid-bg scroll-mt-20 border-b border-[#D5D8E4] py-20 lg:py-24">
        <div class="mx-auto flex max-w-7xl flex-col gap-12 px-6">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="flex max-w-2xl flex-col gap-3">
                    <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">PRODUCT VISUALS // {{ count($gallery) }} {{ count($gallery) === 1 ? 'SCREEN' : 'SCREENS' }}</span>
                    <h2 class="font-headline text-[28px] leading-[34px] text-black lg:text-[36px] lg:leading-[43px]">
                        Delivered <span class="text-eccentric-blue">Interfaces &amp; Screens</span>
                    </h2>
                </div>
                <p class="max-w-md font-body text-sm leading-[21px] text-[#454651]">
                    Click any interface screen below to inspect it in full resolution.
                </p>
            </div>

            <div @class([
                'grid grid-cols-1 items-stretch gap-6',
                'lg:grid-cols-1 max-w-5xl' => count($gallery) === 1,
                'md:grid-cols-2 lg:grid-cols-3' => count($gallery) >= 3,
                'md:grid-cols-2' => count($gallery) === 2,
            ])>
                @foreach ($gallery as $item)
                    @php
                        $screenUrl = $assetUrl($item['image']);
                        $isFeaturedFirst = count($gallery) >= 4 && $loop->first;
                    @endphp
                    <figure @class([
                        'group flex flex-col overflow-hidden rounded-sm border border-[#D5D8E4] bg-white transition-all hover:border-eccentric-blue hover:shadow-lg',
                        'md:col-span-2 lg:col-span-2' => $isFeaturedFirst,
                    ])>
                        <button
                            type="button"
                            data-lightbox-trigger
                            data-lightbox-src="{{ $screenUrl }}"
                            data-lightbox-title="{{ $item['title'] }}"
                            data-lightbox-caption="{{ $item['caption'] }}"
                            class="relative block w-full cursor-zoom-in overflow-hidden bg-[#11131B] text-left"
                        >
                            <div @class([
                                'w-full overflow-hidden',
                                'aspect-[16/9]' => $isFeaturedFirst || count($gallery) === 1,
                                'aspect-[16/10]' => ! $isFeaturedFirst && count($gallery) > 1,
                            ])>
                                <img
                                    src="{{ $screenUrl }}"
                                    alt="{{ $project['name'] }} — {{ $item['title'] }}"
                                    loading="lazy"
                                    class="size-full object-cover object-top transition-transform duration-500 group-hover:scale-[1.03]"
                                >
                            </div>
                            <span class="absolute top-3 right-3 inline-flex items-center gap-1 rounded-sm border border-white/20 bg-black/75 px-2.5 py-1 font-label text-[10px] tracking-[0.12em] text-white uppercase opacity-0 transition-opacity group-hover:opacity-100">
                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">zoom_in</span>
                                Expand
                            </span>
                        </button>
                        <figcaption class="flex flex-1 flex-col justify-between gap-2 border-t border-[#D5D8E4] bg-white p-5">
                            <div class="flex flex-col gap-1.5">
                                <span class="font-label text-[10px] tracking-[0.15em] text-eccentric-blue uppercase">{{ $item['tag'] }}</span>
                                <h3 class="font-title text-lg leading-snug text-black">{{ $item['title'] }}</h3>
                                <p class="font-body text-sm leading-[20px] text-[#454651]">{{ $item['caption'] }}</p>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ============ CHALLENGE, SOLUTION & DELIVERABLES ============ --}}
    <section class="border-b border-[#D5D8E4] bg-white py-20 lg:py-24">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-6 lg:grid-cols-12">
            <div class="flex flex-col gap-6 lg:col-span-8">
                <div class="flex flex-col gap-3 rounded-sm border border-[#D5D8E4] bg-[#F8F9FC] p-8">
                    <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">01 // THE CHALLENGE</span>
                    <h3 class="font-headline text-2xl text-black">{{ $project['challenge_title'] }}</h3>
                    <p class="font-body text-sm leading-[22px] text-[#454651]">{{ $project['challenge_text'] }}</p>
                </div>

                <div class="flex flex-col gap-3 rounded-sm border border-eccentric-blue bg-white p-8">
                    <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">02 // ENGINEERED SOLUTION</span>
                    <h3 class="font-headline text-2xl text-black">{{ $project['solution_title'] }}</h3>
                    <p class="font-body text-sm leading-[22px] text-[#454651]">{{ $project['solution_text'] }}</p>
                </div>

                @if ($deliverables !== [])
                <div class="flex flex-col gap-4 rounded-sm border border-[#D5D8E4] bg-[#F8F9FC] p-8">
                    <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">03 // KEY DELIVERABLES</span>
                    <ul class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach ($deliverables as $deliverable)
                            <li class="flex items-start gap-2.5 font-body text-sm text-black">
                                <span class="material-symbols-outlined mt-0.5 text-[18px] text-eccentric-blue" aria-hidden="true">check_circle</span>
                                <span>{{ $deliverable }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>

            <aside class="flex flex-col gap-6 lg:col-span-4">
                <div class="flex flex-col gap-4 rounded-sm border border-[#2B2F40] bg-black p-8 text-white">
                    <span class="font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">ENGINEERING VERDICT</span>
                    <p class="font-title text-xl leading-relaxed">“{{ $project['verdict_quote'] }}”</p>
                    <span class="font-body text-sm text-[#B8BCCB]">{{ $project['verdict_author'] }}</span>
                </div>

                <div class="flex flex-col gap-4 rounded-sm border border-[#D5D8E4] bg-[#F8F9FC] p-8">
                    <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">TECH STACK</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($project['stack'] as $technology)
                            <span class="rounded-sm border border-[#D5D8E4] bg-white px-3 py-1.5 font-label text-xs text-black">{{ $technology }}</span>
                        @endforeach
                    </div>
                </div>

                @if (!empty($project['url']))
                <div class="flex flex-col gap-4 rounded-sm border border-[#D5D8E4] bg-white p-8">
                    <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">PRODUCTION DEPLOYMENT</span>
                    <p class="font-body text-sm text-[#454651]">Inspect the live production environment built and shipped for {{ $project['name'] }}.</p>
                    <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-sm border border-black bg-black px-5 py-3 font-label text-xs tracking-[0.06em] text-white uppercase transition-colors hover:bg-eccentric-blue hover:border-eccentric-blue">
                        Visit {{ parse_url($project['url'], PHP_URL_HOST) }}
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_outward</span>
                    </a>
                </div>
                @endif
            </aside>
        </div>
    </section>

    {{-- ============ SYSTEM ARCHITECTURE FLOW ============ --}}
    @if ($architecture !== [])
    <section class="border-b border-[#D5D8E4] bg-[#F8F9FC] py-20 lg:py-24">
        <div class="mx-auto flex max-w-7xl flex-col gap-10 px-6">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="flex max-w-2xl flex-col gap-3">
                    <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">SYSTEM ARCHITECTURE // {{ strtoupper($project['name']) }}</span>
                    <h2 class="font-headline text-[28px] leading-[34px] text-black lg:text-[36px] lg:leading-[43px]">
                        End-to-End <span class="text-eccentric-blue">Production Pipeline</span>
                    </h2>
                </div>
                <p class="max-w-md font-body text-sm text-[#454651]">
                    Deterministic data flow engineered for speed, reliability, and zero-friction user handoffs.
                </p>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-4 lg:grid-cols-11">
                @foreach ($architecture as [$node, $title, $text])
                    @php
                        $isCore = $loop->iteration === 2;
                        $isLast = $loop->last;
                    @endphp
                    <div @class([
                        'lg:col-span-2 flex h-full flex-col gap-3 rounded-sm border p-6',
                        'border-eccentric-blue bg-[#EDF1FF]' => $isCore,
                        'border-black bg-black text-white' => $isLast,
                        'border-[#D5D8E4] bg-white' => ! $isCore && ! $isLast,
                    ])>
                        <span @class([
                            'font-label text-[11px] tracking-[0.15em] uppercase',
                            'text-[#DDE1FF]' => $isLast,
                            'text-eccentric-blue' => ! $isLast,
                        ])>{{ $node }}</span>
                        <h3 @class(['font-title text-lg', 'text-white' => $isLast, 'text-black' => ! $isLast])>{{ $title }}</h3>
                        <p @class(['font-body text-sm leading-[20px]', 'text-[#B8BCCB]' => $isLast, 'text-[#454651]' => ! $isLast])>{{ $text }}</p>
                    </div>
                    @unless ($loop->last)
                        <div class="hidden items-center justify-center lg:col-span-1 lg:flex">
                            <span class="text-2xl text-eccentric-blue" aria-hidden="true">→</span>
                        </div>
                    @endunless
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ============ NEXT / PREVIOUS CASE STUDY ============ --}}
    @isset($adjacent)
    <section class="border-b border-[#D5D8E4] bg-white py-10">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-4 px-6 sm:grid-cols-2">
            <a href="{{ route('case-study', $adjacent['prev']['slug']) }}" class="group flex items-center justify-between gap-4 rounded-sm border border-[#D5D8E4] bg-[#F8F9FC] p-6 transition-colors hover:border-eccentric-blue">
                <div class="flex flex-col gap-1">
                    <span class="font-label text-[10px] tracking-[0.15em] text-[#454651] uppercase">Previous Case Study</span>
                    <span class="font-title text-lg text-black transition-colors group-hover:text-eccentric-blue">{{ $adjacent['prev']['name'] }}</span>
                </div>
                <span class="material-symbols-outlined text-[22px] text-eccentric-blue" aria-hidden="true">arrow_back</span>
            </a>

            <a href="{{ route('case-study', $adjacent['next']['slug']) }}" class="group flex items-center justify-between gap-4 rounded-sm border border-[#D5D8E4] bg-[#F8F9FC] p-6 text-right transition-colors hover:border-eccentric-blue">
                <span class="material-symbols-outlined text-[22px] text-eccentric-blue" aria-hidden="true">arrow_forward</span>
                <div class="flex flex-col gap-1">
                    <span class="font-label text-[10px] tracking-[0.15em] text-[#454651] uppercase">Next Case Study</span>
                    <span class="font-title text-lg text-black transition-colors group-hover:text-eccentric-blue">{{ $adjacent['next']['name'] }}</span>
                </div>
            </a>
        </div>
    </section>
    @endisset

    {{-- ============ CTA ============ --}}
    <section class="py-12">
        <div class="mx-auto max-w-7xl px-6">
            <div class="flex flex-col items-center gap-5 rounded-sm bg-eccentric-blue p-10 text-center text-white lg:p-14">
                <span class="font-label text-[11px] tracking-[0.15em] uppercase">BUILD YOUR CASE STUDY</span>
                <h2 class="font-headline text-[28px] leading-[34px] lg:text-[36px] lg:leading-[43px]">Want Results Like {{ $project['name'] }}?</h2>
                <p class="max-w-prose font-body text-base leading-[26px]">Book a discovery call with our engineering leads to scope your AI automation, SaaS platform, or custom build.</p>
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 rounded-sm bg-black px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase transition-colors hover:bg-[#181B26]">
                    Schedule Discovery Call
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_outward</span>
                </a>
            </div>
        </div>
    </section>
</div>

{{-- ============ LIGHTBOX MODAL FOR PRODUCT SCREENS ============ --}}
<div id="screen-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/85 p-4 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="lightbox-title">
    <div class="relative flex max-h-[92vh] w-full max-w-5xl flex-col overflow-hidden rounded-sm border border-[#2B2F40] bg-[#11131B] text-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-[#2B2F40] bg-[#181B26] px-5 py-3">
            <div class="min-w-0 pr-4">
                <h3 id="lightbox-title" class="truncate font-title text-base text-white"></h3>
                <p id="lightbox-caption" class="truncate font-body text-xs text-[#B8BCCB]"></p>
            </div>
            <button id="lightbox-close" type="button" class="inline-flex cursor-pointer items-center justify-center rounded-sm border border-[#2B2F40] p-1.5 text-white transition-colors hover:border-eccentric-blue hover:bg-eccentric-blue" aria-label="Close screen preview">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
            </button>
        </div>
        <div class="flex flex-1 items-center justify-center overflow-auto bg-black p-3 sm:p-5">
            <img id="lightbox-img" src="" alt="" class="max-h-[76vh] w-auto rounded-sm object-contain">
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chapters = @json($chaptersPayload);

        const buttons = document.querySelectorAll('[data-chapter]');
        const previewImg = document.getElementById('demo-preview-img');
        const badgeEl = document.getElementById('demo-chapter-badge');
        const timecodeEl = document.getElementById('demo-timecode');
        const progressEl = document.getElementById('demo-progress');
        const captionEl = document.getElementById('demo-caption');
        const playBtn = document.getElementById('demo-play-btn');
        const playIcon = document.getElementById('demo-play-icon');
        const playLabel = document.getElementById('demo-play-label');

        let activeIndex = 0;
        let cycleTimer = null;

        function selectChapter(index) {
            if (!chapters[index]) return;
            activeIndex = index;
            const chapter = chapters[index];

            buttons.forEach(function (item, idx) {
                const isActive = idx === index;
                item.classList.toggle('border-eccentric-blue', isActive);
                item.classList.toggle('bg-[#EDF1FF]', isActive);
                item.classList.toggle('border-[#D5D8E4]', !isActive);
                item.classList.toggle('bg-[#F8F9FC]', !isActive);

                const title = item.querySelector('.chapter-title');
                const summary = item.querySelector('.chapter-summary');
                if (title) {
                    title.classList.toggle('text-[#002388]', isActive);
                    title.classList.toggle('text-black', !isActive);
                }
                if (summary) {
                    summary.classList.toggle('text-[#002388]', isActive);
                    summary.classList.toggle('text-[#454651]', !isActive);
                }
            });

            if (previewImg && previewImg.src !== chapter.image) {
                previewImg.src = chapter.image;
            }
            if (badgeEl) badgeEl.textContent = chapter.badge;
            if (timecodeEl) timecodeEl.textContent = chapter.timecode;
            if (progressEl) progressEl.style.width = chapter.progress;
            if (captionEl) captionEl.textContent = chapter.caption;
        }

        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                if (cycleTimer) {
                    clearInterval(cycleTimer);
                    cycleTimer = null;
                    if (playIcon) playIcon.textContent = 'play_arrow';
                    if (playLabel) playLabel.textContent = 'Auto-Cycle Screens';
                }
                selectChapter(Number(button.dataset.chapter));
            });
        });

        playBtn?.addEventListener('click', function () {
            if (cycleTimer) {
                clearInterval(cycleTimer);
                cycleTimer = null;
                if (playIcon) playIcon.textContent = 'play_arrow';
                if (playLabel) playLabel.textContent = 'Auto-Cycle Screens';
                return;
            }

            if (playIcon) playIcon.textContent = 'pause';
            if (playLabel) playLabel.textContent = 'Pause Walkthrough';

            cycleTimer = setInterval(function () {
                selectChapter((activeIndex + 1) % chapters.length);
            }, 3500);
        });

        // Lightbox
        const lightbox = document.getElementById('screen-lightbox');
        const lightboxImg = document.getElementById('lightbox-img');
        const lightboxTitle = document.getElementById('lightbox-title');
        const lightboxCaption = document.getElementById('lightbox-caption');
        const lightboxClose = document.getElementById('lightbox-close');

        function closeLightbox() {
            lightbox?.classList.add('hidden');
            lightbox?.classList.remove('flex');
        }

        document.querySelectorAll('[data-lightbox-trigger]').forEach(function (trigger) {
            trigger.addEventListener('click', function () {
                if (!lightbox || !lightboxImg) return;
                lightboxImg.src = trigger.dataset.lightboxSrc || '';
                lightboxImg.alt = trigger.dataset.lightboxTitle || '';
                if (lightboxTitle) lightboxTitle.textContent = trigger.dataset.lightboxTitle || '';
                if (lightboxCaption) lightboxCaption.textContent = trigger.dataset.lightboxCaption || '';
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
            });
        });

        lightboxClose?.addEventListener('click', closeLightbox);
        lightbox?.addEventListener('click', function (event) {
            if (event.target === lightbox) closeLightbox();
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeLightbox();
        });
    });
</script>
@endsection
