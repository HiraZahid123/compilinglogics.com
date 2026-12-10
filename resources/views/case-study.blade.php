@extends('layouts.site')

@section('title', $project['name'].' — Case Study — Compiling Logics')
@section('description', \Illuminate\Support\Str::limit($project['text'], 155))
@section('robots', 'noindex, nofollow')
@section('landing-chrome', 'true')

@php
    $assetUrl = fn (string $path): string => asset($path).(is_file(public_path($path)) ? '?v='.filemtime(public_path($path)) : '');
    $heroImageUrl = $assetUrl($project['image']);
    $videoUrl = ! empty($project['video']) ? $assetUrl($project['video']) : null;
    $chapters = $project['chapters'] ?? [];
    $toSeconds = function (string $timecode): int {
        [$current] = explode(' / ', $timecode);
        [$minutes, $seconds] = array_pad(explode(':', $current), 2, 0);

        return ((int) $minutes * 60) + (int) $seconds;
    };
    $chaptersPayload = array_map(fn (array $chapter): array => [
        'badge' => $chapter['badge'],
        'timecode' => $chapter['timecode'],
        'progress' => $chapter['progress'],
        'caption' => $chapter['caption'],
        'image' => $assetUrl($chapter['image']),
        'start' => $toSeconds($chapter['timecode']),
    ], $chapters);
    $gallery = $project['gallery'] ?? [];
    $galleryItems = array_map(function (array $item): array {
        $isMobile = str_contains($item['image'], '-mobile') || str_contains($item['tag'], 'MOBILE');

        return [
            ...$item,
            'url' => asset($item['image']).(is_file(public_path($item['image'])) ? '?v='.filemtime(public_path($item['image'])) : ''),
            'type' => $isMobile ? 'mobile' : 'desktop',
        ];
    }, $gallery);
    $desktopScreens = count(array_filter($galleryItems, fn (array $item): bool => $item['type'] === 'desktop'));
    $mobileScreens = count(array_filter($galleryItems, fn (array $item): bool => $item['type'] === 'mobile'));
    $architecture = $project['architecture'] ?? [];
    $deliverables = $project['deliverables'] ?? [];
    $liveHost = ! empty($project['url']) ? parse_url($project['url'], PHP_URL_HOST) : null;
@endphp

@section('content')
<div class="font-electrolize text-black">
    {{-- ============ HERO ============ --}}
    <section class="relative overflow-hidden border-b border-[#2B2F40] bg-black text-white">
        <img src="{{ asset('images/about/about.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 size-full object-cover object-center opacity-30">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-black/60 via-[#001858]/35 to-black/90" aria-hidden="true"></div>

        <div class="relative z-10 mx-auto flex max-w-7xl flex-col gap-10 px-6 py-16 lg:py-24">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 pb-6">
                <a href="{{ route('work') }}" class="inline-flex items-center gap-2 font-label text-xs tracking-[0.08em] text-[#DDE1FF] uppercase transition-colors hover:text-white">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    Back to Portfolio
                </a>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-2 rounded-sm border border-eccentric-blue bg-[#181B26] px-3 py-1 font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">
                        <span class="size-1.5 bg-eccentric-blue" aria-hidden="true"></span>
                        CASE STUDY // {{ $project['label'] }}
                    </span>

                    @if (! empty($project['url']))
                        <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-sm border border-white/15 bg-[#181B26] px-3 py-1 font-label text-[11px] tracking-[0.1em] text-white uppercase transition-colors hover:border-eccentric-blue hover:text-[#DDE1FF]">
                            Live Site
                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">arrow_outward</span>
                        </a>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                <div class="flex flex-col gap-6 lg:col-span-6">
                    <div class="flex flex-col gap-4">
                        <span class="font-label text-[11px] tracking-[0.2em] text-[#DDE1FF] uppercase">{{ $project['name'] }} // {{ $project['role'] ?? 'Product Engineering' }}</span>
                        <h1 class="font-headline text-4xl leading-[1.12] tracking-[-0.02em] text-balance text-white md:text-[48px]">
                            {{ $project['name'] }} <span class="text-[#DDE1FF]">Case Study</span>
                        </h1>
                        <p class="max-w-prose font-body text-base leading-[26px] text-pretty text-[#E2E5F0]">
                            {{ $project['text'] }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-4">
                        <a href="#video-walkthrough" class="inline-flex items-center justify-center gap-2 rounded-sm bg-eccentric-blue px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase transition-colors hover:bg-[#002388]">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">play_circle</span>
                            Interactive Walkthrough
                        </a>
                        <a href="#visual-gallery" class="inline-flex items-center justify-center gap-2 rounded-sm border border-white/70 bg-[#181B26] px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase transition-colors hover:bg-white hover:text-black">
                            View Product Screens ({{ count($galleryItems) }})
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-6 gap-y-3 pt-2 font-label text-[11px] tracking-[0.12em] text-[#B8BCCB] uppercase">
                        <span class="inline-flex items-center gap-2"><span class="size-1.5 bg-eccentric-blue" aria-hidden="true"></span>{{ count($galleryItems) }} production screens</span>
                        <span class="inline-flex items-center gap-2"><span class="size-1.5 bg-eccentric-blue" aria-hidden="true"></span>Desktop + mobile</span>
                        <span class="inline-flex items-center gap-2"><span class="size-1.5 bg-eccentric-blue" aria-hidden="true"></span>AI-assisted workflows</span>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="overflow-hidden rounded-sm border border-white/15 bg-[#11131B] shadow-2xl">
                        <div class="flex items-center justify-between border-b border-white/10 bg-[#181B26] px-4 py-2.5">
                            <div class="flex items-center gap-1.5" aria-hidden="true">
                                <span class="size-2.5 rounded-full bg-[#3A3F54]"></span>
                                <span class="size-2.5 rounded-full bg-[#3A3F54]"></span>
                                <span class="size-2.5 rounded-full bg-eccentric-blue"></span>
                            </div>
                            <span class="font-label text-[10px] tracking-[0.14em] text-[#B8BCCB] uppercase">{{ $liveHost ?: $project['slug'].'.com' }}</span>
                        </div>
                        <div class="aspect-[16/10] w-full overflow-hidden bg-black">
                            <img src="{{ $heroImageUrl }}" alt="{{ $project['name'] }} instructor dashboard" class="size-full object-cover object-top">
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
                    <div class="flex flex-col justify-between gap-2 rounded-sm border {{ $loop->first ? 'border-eccentric-blue' : 'border-white/15' }} bg-[#181B26]/95 p-6">
                        <dt class="font-label text-[11px] tracking-[0.15em] {{ $accent ? 'text-[#DDE1FF]' : 'text-[#B8BCCB]' }} uppercase">{{ $label }}</dt>
                        <dd class="font-headline text-2xl tabular-nums {{ $accent ? 'text-[#DDE1FF]' : 'text-white' }}">{{ $value }}</dd>
                        <dd class="font-body text-sm text-[#B8BCCB]">{{ $subtext }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- ============ PRODUCT WALKTHROUGH ============ --}}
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
                        Jump between workflow chapters to inspect scheduling, automated earnings, and studio invoicing inside the shipped product.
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
                                    id="demo-video"
                                    src="{{ $videoUrl }}"
                                    poster="{{ $heroImageUrl }}"
                                    controls
                                    playsinline
                                    preload="metadata"
                                    class="aspect-video w-full bg-black object-contain"
                                ></video>
                            </div>

                            <div class="flex flex-col gap-3 border-t border-[#2B2F40] bg-[#11131B] px-5 py-3.5">
                                <div class="h-1.5 overflow-hidden rounded-sm bg-[#2B2F40]">
                                    <div id="demo-progress" class="h-full bg-eccentric-blue transition-[width] duration-150" style="width: 0%"></div>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <span id="demo-caption" class="font-body text-sm text-white">{{ $chapters[0]['caption'] }}</span>
                                    <span id="demo-timecode" class="font-label text-[11px] tracking-[0.12em] text-[#B8BCCB] uppercase tabular-nums">{{ $project['name'] }} Demo</span>
                                </div>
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
                                data-start="{{ $toSeconds($chapter['timecode']) }}"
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
    @if ($galleryItems !== [])
        <section id="visual-gallery" class="modular-grid-bg scroll-mt-20 border-b border-[#D5D8E4] py-20 lg:py-24">
            <div class="mx-auto flex max-w-7xl flex-col gap-10 px-6">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div class="flex max-w-2xl flex-col gap-3">
                        <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">PRODUCT VISUALS // {{ count($galleryItems) }} {{ count($galleryItems) === 1 ? 'SCREEN' : 'SCREENS' }}</span>
                        <h2 class="font-headline text-[28px] leading-[34px] text-black lg:text-[36px] lg:leading-[43px]">
                            Delivered <span class="text-eccentric-blue">Interfaces &amp; Screens</span>
                        </h2>
                    </div>
                    <p class="max-w-md font-body text-sm leading-[21px] text-[#454651]">
                        Click any screen to inspect it in full resolution. Filter the gallery to compare the desktop and mobile experiences.
                    </p>
                </div>

                @if ($desktopScreens > 0 && $mobileScreens > 0)
                    <div role="group" aria-label="Filter product screens" class="flex flex-wrap items-center gap-2">
                        @foreach ([
                            ['all', 'All screens', count($galleryItems)],
                            ['desktop', 'Desktop app', $desktopScreens],
                            ['mobile', 'Mobile app', $mobileScreens],
                        ] as [$filter, $label, $total])
                            <button
                                type="button"
                                data-gallery-filter="{{ $filter }}"
                                aria-pressed="{{ $filter === 'all' ? 'true' : 'false' }}"
                                class="gallery-filter inline-flex items-center gap-2 rounded-sm border px-4 py-2 font-label text-xs tracking-[0.05em] uppercase transition-colors {{ $filter === 'all' ? 'border-eccentric-blue bg-eccentric-blue text-white' : 'border-[#D5D8E4] bg-white text-black hover:border-eccentric-blue' }}"
                            >
                                {{ $label }}
                                <span class="rounded-sm bg-black/10 px-1.5 py-0.5 text-[10px] tabular-nums {{ $filter === 'all' ? 'bg-white/15' : '' }}">{{ $total }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif

                <div
                    id="gallery-grid"
                    @class([
                        'grid grid-cols-1 items-stretch gap-6',
                        'lg:grid-cols-1 max-w-5xl' => count($galleryItems) === 1,
                        'md:grid-cols-2 lg:grid-cols-3' => count($galleryItems) >= 3,
                        'md:grid-cols-2' => count($galleryItems) === 2,
                    ])
                >
                    @foreach ($galleryItems as $item)
                        @php
                            $isFeaturedFirst = count($galleryItems) >= 4 && $loop->first;
                        @endphp
                        <figure
                            data-gallery-item
                            data-type="{{ $item['type'] }}"
                            @class([
                                'group flex flex-col overflow-hidden rounded-sm border border-[#D5D8E4] bg-white transition-all hover:border-eccentric-blue hover:shadow-lg',
                                'md:col-span-2 lg:col-span-2' => $isFeaturedFirst,
                            ])
                        >
                            <button
                                type="button"
                                data-lightbox-trigger
                                data-lightbox-src="{{ $item['url'] }}"
                                data-lightbox-title="{{ $item['title'] }}"
                                data-lightbox-caption="{{ $item['caption'] }}"
                                data-lightbox-type="{{ $item['type'] }}"
                                class="relative block w-full cursor-zoom-in overflow-hidden bg-[#11131B] text-left"
                            >
                                <div @class([
                                    'w-full overflow-hidden',
                                    'aspect-[16/9]' => $isFeaturedFirst || count($galleryItems) === 1,
                                    'aspect-[16/10]' => ! $isFeaturedFirst && count($galleryItems) > 1,
                                ])>
                                    <img
                                        src="{{ $item['url'] }}"
                                        alt="{{ $project['name'] }} — {{ $item['title'] }}"
                                        loading="lazy"
                                        decoding="async"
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
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="font-label text-[10px] tracking-[0.15em] text-eccentric-blue uppercase">{{ $item['tag'] }}</span>
                                        <span class="rounded-sm border border-[#D5D8E4] bg-[#F8F9FC] px-2 py-0.5 font-label text-[9px] tracking-[0.12em] text-[#454651] uppercase">{{ $item['type'] === 'mobile' ? 'Mobile' : 'Desktop' }}</span>
                                    </div>
                                    <h3 class="font-title text-lg leading-snug text-black">{{ $item['title'] }}</h3>
                                    <p class="font-body text-sm leading-[20px] text-[#454651]">{{ $item['caption'] }}</p>
                                </div>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>

                <p id="gallery-empty" class="hidden rounded-sm border border-[#D5D8E4] bg-white p-6 text-center font-body text-sm text-[#454651]">
                    No screens match this filter.
                </p>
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

                <div class="flex flex-col gap-3 rounded-sm border border-[#D5D8E4] bg-white p-8">
                    <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">PROJECT SNAPSHOT</span>
                    <dl class="flex flex-col gap-3">
                        @foreach ([
                            ['Industry', $project['label']],
                            ['Engagement', $project['role'] ?? 'Product Engineering'],
                            ['Timeline', $project['timeline'] ?? '8 Weeks'],
                            ['Surfaces', 'Desktop web + iOS & Android'],
                        ] as [$term, $value])
                            <div class="flex items-start justify-between gap-4 border-b border-[#E8EAF1] pb-3 last:border-0 last:pb-0">
                                <dt class="font-label text-[10px] tracking-[0.12em] text-[#454651] uppercase">{{ $term }}</dt>
                                <dd class="text-right font-body text-sm text-black">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                @if (! empty($project['url']))
                    <div class="flex flex-col gap-4 rounded-sm border border-[#D5D8E4] bg-white p-8">
                        <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">PRODUCTION DEPLOYMENT</span>
                        <p class="font-body text-sm text-[#454651]">Inspect the live production environment built and shipped for {{ $project['name'] }}.</p>
                        <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-sm border border-black bg-black px-5 py-3 font-label text-xs tracking-[0.06em] text-white uppercase transition-colors hover:border-eccentric-blue hover:bg-eccentric-blue">
                            Visit {{ $liveHost }}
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
                        Deterministic data flow engineered for speed, reliability, and zero-friction handoffs between instructors and studios.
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
        <div class="flex items-center justify-between gap-4 border-b border-[#2B2F40] bg-[#181B26] px-5 py-3">
            <div class="min-w-0 pr-4">
                <h3 id="lightbox-title" class="truncate font-title text-base text-white"></h3>
                <p id="lightbox-caption" class="truncate font-body text-xs text-[#B8BCCB]"></p>
            </div>
            <div class="flex items-center gap-2">
                <button id="lightbox-prev" type="button" class="inline-flex cursor-pointer items-center justify-center rounded-sm border border-[#2B2F40] p-1.5 text-white transition-colors hover:border-eccentric-blue hover:bg-eccentric-blue" aria-label="Previous screen">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                </button>
                <button id="lightbox-next" type="button" class="inline-flex cursor-pointer items-center justify-center rounded-sm border border-[#2B2F40] p-1.5 text-white transition-colors hover:border-eccentric-blue hover:bg-eccentric-blue" aria-label="Next screen">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                </button>
                <button id="lightbox-close" type="button" class="inline-flex cursor-pointer items-center justify-center rounded-sm border border-[#2B2F40] p-1.5 text-white transition-colors hover:border-eccentric-blue hover:bg-eccentric-blue" aria-label="Close screen preview">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                </button>
            </div>
        </div>
        <div class="flex flex-1 items-center justify-center overflow-auto bg-black p-3 sm:p-5">
            <img id="lightbox-img" src="" alt="" class="max-h-[76vh] w-auto rounded-sm object-contain">
        </div>
        <div class="flex items-center justify-between gap-3 border-t border-[#2B2F40] bg-[#181B26] px-5 py-2.5">
            <span id="lightbox-counter" class="font-label text-[10px] tracking-[0.14em] text-[#B8BCCB] uppercase tabular-nums"></span>
            <span class="font-label text-[10px] tracking-[0.14em] text-[#DDE1FF] uppercase">Use ← → to browse</span>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chapters = @json($chaptersPayload);
        const buttons = [...document.querySelectorAll('[data-chapter]')];
        const previewImg = document.getElementById('demo-preview-img');
        const video = document.getElementById('demo-video');
        const badgeEl = document.getElementById('demo-chapter-badge');
        const timecodeEl = document.getElementById('demo-timecode');
        const progressEl = document.getElementById('demo-progress');
        const captionEl = document.getElementById('demo-caption');
        const playBtn = document.getElementById('demo-play-btn');
        const playIcon = document.getElementById('demo-play-icon');
        const playLabel = document.getElementById('demo-play-label');

        let activeIndex = 0;
        let cycleTimer = null;

        function formatTime(seconds) {
            if (!Number.isFinite(seconds) || seconds < 0) seconds = 0;
            const minutes = Math.floor(seconds / 60);
            const remaining = Math.floor(seconds % 60);

            return String(minutes).padStart(2, '0') + ':' + String(remaining).padStart(2, '0');
        }

        function setActiveChapter(index) {
            if (!chapters[index]) return;
            activeIndex = index;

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

            if (badgeEl) badgeEl.textContent = chapters[index].badge;
            if (captionEl) captionEl.textContent = chapters[index].caption;
            if (timecodeEl && !video) timecodeEl.textContent = chapters[index].timecode;
            if (progressEl && !video) progressEl.style.width = chapters[index].progress;
            if (previewImg && chapters[index].image && previewImg.src !== chapters[index].image) {
                previewImg.src = chapters[index].image;
            }
        }

        function stopAutoCycle() {
            if (!cycleTimer) return;
            clearInterval(cycleTimer);
            cycleTimer = null;
            if (playIcon) playIcon.textContent = 'play_arrow';
            if (playLabel) playLabel.textContent = 'Auto-Cycle Screens';
        }

        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                stopAutoCycle();
                const index = Number(button.dataset.chapter);
                setActiveChapter(index);

                if (video && video.readyState >= 1) {
                    video.currentTime = Number(button.dataset.start) || 0;
                    video.play().catch(function () {});
                }
            });
        });

        if (video) {
            const syncVideoUI = function () {
                if (!video.duration) return;
                if (progressEl) progressEl.style.width = ((video.currentTime / video.duration) * 100).toFixed(2) + '%';
                if (timecodeEl) timecodeEl.textContent = formatTime(video.currentTime) + ' / ' + formatTime(video.duration);

                let currentChapter = 0;
                chapters.forEach(function (chapter, index) {
                    if (video.currentTime >= chapter.start) currentChapter = index;
                });
                if (currentChapter !== activeIndex) setActiveChapter(currentChapter);
            };

            video.addEventListener('loadedmetadata', syncVideoUI);
            video.addEventListener('timeupdate', syncVideoUI);
        } else if (playBtn) {
            playBtn.addEventListener('click', function () {
                if (cycleTimer) {
                    stopAutoCycle();
                    return;
                }

                if (playIcon) playIcon.textContent = 'pause';
                if (playLabel) playLabel.textContent = 'Pause Walkthrough';

                cycleTimer = setInterval(function () {
                    setActiveChapter((activeIndex + 1) % chapters.length);
                }, 3500);
            });
        }

        // ===== Gallery filters =====
        const galleryItems = [...document.querySelectorAll('[data-gallery-item]')];
        const filterButtons = [...document.querySelectorAll('[data-gallery-filter]')];
        const galleryEmpty = document.getElementById('gallery-empty');

        filterButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                const filter = button.dataset.galleryFilter;
                let visible = 0;

                filterButtons.forEach(function (item) {
                    const isActive = item === button;
                    item.setAttribute('aria-pressed', String(isActive));
                    item.classList.toggle('border-eccentric-blue', isActive);
                    item.classList.toggle('bg-eccentric-blue', isActive);
                    item.classList.toggle('text-white', isActive);
                    item.classList.toggle('border-[#D5D8E4]', !isActive);
                    item.classList.toggle('bg-white', !isActive);
                    item.classList.toggle('text-black', !isActive);
                });

                galleryItems.forEach(function (item) {
                    const isVisible = filter === 'all' || item.dataset.type === filter;
                    item.classList.toggle('hidden', !isVisible);
                    if (isVisible) visible += 1;
                });

                if (galleryEmpty) galleryEmpty.classList.toggle('hidden', visible !== 0);
            });
        });

        // ===== Lightbox =====
        const lightbox = document.getElementById('screen-lightbox');
        const lightboxImg = document.getElementById('lightbox-img');
        const lightboxTitle = document.getElementById('lightbox-title');
        const lightboxCaption = document.getElementById('lightbox-caption');
        const lightboxCounter = document.getElementById('lightbox-counter');
        const lightboxClose = document.getElementById('lightbox-close');
        const lightboxPrev = document.getElementById('lightbox-prev');
        const lightboxNext = document.getElementById('lightbox-next');
        const triggers = [...document.querySelectorAll('[data-lightbox-trigger]')];
        let lightboxIndex = 0;

        function visibleTriggers() {
            return triggers.filter(function (trigger) {
                const item = trigger.closest('[data-gallery-item]');

                return item && !item.classList.contains('hidden');
            });
        }

        function showLightbox(index) {
            const items = visibleTriggers();
            if (!items.length) return;

            lightboxIndex = (index + items.length) % items.length;
            const trigger = items[lightboxIndex];

            if (lightboxImg) {
                lightboxImg.src = trigger.dataset.lightboxSrc || '';
                lightboxImg.alt = trigger.dataset.lightboxTitle || '';
            }
            if (lightboxTitle) lightboxTitle.textContent = trigger.dataset.lightboxTitle || '';
            if (lightboxCaption) lightboxCaption.textContent = trigger.dataset.lightboxCaption || '';
            if (lightboxCounter) lightboxCounter.textContent = String(lightboxIndex + 1).padStart(2, '0') + ' / ' + String(items.length).padStart(2, '0');
        }

        function openLightbox(trigger) {
            if (!lightbox || !lightboxImg) return;
            const index = visibleTriggers().indexOf(trigger);
            showLightbox(index < 0 ? 0 : index);
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeLightbox() {
            lightbox?.classList.add('hidden');
            lightbox?.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        triggers.forEach(function (trigger) {
            trigger.addEventListener('click', function () {
                openLightbox(trigger);
            });
        });

        lightboxClose?.addEventListener('click', closeLightbox);
        lightboxPrev?.addEventListener('click', function () { showLightbox(lightboxIndex - 1); });
        lightboxNext?.addEventListener('click', function () { showLightbox(lightboxIndex + 1); });
        lightbox?.addEventListener('click', function (event) {
            if (event.target === lightbox) closeLightbox();
        });
        document.addEventListener('keydown', function (event) {
            if (lightbox?.classList.contains('hidden')) return;

            if (event.key === 'Escape') closeLightbox();
            if (event.key === 'ArrowLeft') showLightbox(lightboxIndex - 1);
            if (event.key === 'ArrowRight') showLightbox(lightboxIndex + 1);
        });
    });
</script>
@endsection

