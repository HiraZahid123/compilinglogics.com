@extends('layouts.site')

@section('title', $project['name'].' — Case Study — Compiling Logics')
@section('description', $project['text'])
@section('landing-chrome', 'true')

@section('content')
<section class="relative overflow-hidden border-b border-[#2B2F40] bg-black text-white">
    <img src="{{ asset('images/about/about.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 size-full object-cover object-center opacity-45">
    <div class="absolute inset-0 bg-gradient-to-b from-black/45 via-black/25 to-black/65" aria-hidden="true"></div>

    <div class="relative z-10 mx-auto flex max-w-7xl flex-col gap-8 px-6 py-20 lg:py-28">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('work') }}" class="inline-flex items-center gap-2 font-label text-xs tracking-[0.05em] text-[#DDE1FF] uppercase hover:underline"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>Back to Portfolio</a>
            <span class="rounded-sm border border-eccentric-blue bg-[#181B26] px-3 py-1 font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">CASE STUDY // {{ $project['label'] }}</span>
        </div>

        <div class="flex max-w-3xl flex-col gap-6">
            <h1 class="font-headline text-4xl leading-[53px] tracking-[-0.02em] text-balance text-white md:text-[48px]">{{ $project['name'] }} <span class="text-[#DDE1FF]">Case Study</span></h1>
            <p class="max-w-prose font-body text-base leading-[26px] text-pretty text-white">{{ $project['text'] }}</p>
            <div class="flex flex-wrap items-center gap-4">
                <a href="#video-walkthrough" class="inline-flex items-center justify-center rounded-sm bg-eccentric-blue px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase transition-colors hover:bg-[#002388]">Watch Demo Walkthrough</a>
                <a href="#visual-gallery" class="inline-flex items-center justify-center rounded-sm border border-white bg-[#181B26] px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase transition-colors hover:bg-white hover:text-black">View Product Screens</a>
            </div>
        </div>

        <dl class="grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['OUTCOME', $project['metric'], 'Measured project impact'], ['INDUSTRY', $project['label'], 'Domain specialization'], ['UPTIME SLA', '99.98%', '24/7 platform availability'], ['TIMELINE', '8 Weeks', 'Discovery to rollout']] as [$label, $value, $text])
                <div class="flex flex-col justify-between gap-3 rounded-sm border {{ $loop->first ? 'border-eccentric-blue' : 'border-[#2B2F40]' }} bg-[#181B26] p-6">
                    <dt class="font-label text-[11px] tracking-[0.15em] {{ $loop->iteration === 3 ? 'text-[#DDE1FF]' : 'text-[#B8BCCB]' }} uppercase">{{ $label }}</dt>
                    <dd class="font-headline text-2xl tabular-nums {{ $loop->iteration === 1 || $loop->iteration === 3 ? 'text-[#DDE1FF]' : 'text-white' }}">{{ $value }}</dd>
                    <dd class="font-body text-sm text-[#B8BCCB]">{{ $text }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>

{{-- Legacy implementation intentionally replaced below. --}}

<section id="video-walkthrough" class="border-b border-[#D5D8E4] bg-white py-20 lg:py-28">
    <div class="mx-auto flex max-w-7xl flex-col gap-12 px-6">
        <div class="flex flex-wrap items-end justify-between gap-8">
            <div class="flex max-w-2xl flex-col gap-3"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">INTERACTIVE DEMO // VIDEO WALKTHROUGH</span><h2 class="font-headline text-[28px] leading-[34px] text-black lg:text-[36px] lg:leading-[43px]">See {{ $project['name'] }} in <span class="text-eccentric-blue">Live Operation</span></h2></div>
            <p class="max-w-md font-body text-sm text-[#454651]">Switch between engineering chapters to inspect the product workflow, system integrations, and operational impact.</p>
        </div>

        <div class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-12">
            <div class="relative flex min-h-[400px] flex-col justify-between overflow-hidden rounded-sm border border-[#D5D8E4] bg-black text-white lg:col-span-8">
                <img src="{{ asset('images/work/'.$project['image']) }}" alt="{{ $project['name'] }} live product walkthrough" class="absolute inset-0 size-full object-cover object-center opacity-80">
                <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/30 to-black/45"></div>
                <div class="relative z-10 flex items-center justify-between p-6">
                    <span id="demo-chapter-badge" class="rounded-sm bg-eccentric-blue px-2.5 py-1 font-label text-[11px] tracking-[0.15em] text-white uppercase">CHAPTER 01 // PRODUCT WALKTHROUGH</span>
                    <span id="demo-timecode" class="rounded-sm border border-[#2B2F40] bg-black/80 px-2.5 py-1 font-label text-xs text-white tabular-nums">00:14 / 02:15</span>
                </div>
                <div class="relative z-10 flex justify-center py-6"><button id="demo-play-btn" type="button" class="inline-flex items-center gap-2 rounded-sm bg-eccentric-blue px-6 py-3 font-label text-xs text-white uppercase"><span id="demo-play-icon" class="material-symbols-outlined text-[24px]">play_arrow</span><span id="demo-play-label">Play Walkthrough</span></button></div>
                <div class="relative z-10 flex flex-col gap-3 border-t border-[#2B2F40] p-6"><div class="h-1.5 overflow-hidden rounded-sm bg-[#2B2F40]"><div id="demo-progress" class="h-full bg-eccentric-blue" style="width:12%"></div></div><div class="flex flex-wrap items-center justify-between gap-3"><span id="demo-caption" class="font-body text-sm text-white">A guided walkthrough of the delivered product experience and core workflows.</span><span class="font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">HD WALKTHROUGH</span></div></div>
            </div>

            <div class="flex flex-col justify-between gap-4 lg:col-span-4">
                @foreach ([['01 // 00:00', 'Omnichannel Intake', 'Web, mobile, and operational data capture.'], ['02 // 00:48', 'Core Workflow', 'Validated system logic and integrations.'], ['03 // 01:32', 'Live Operations', 'Monitoring, reporting, and practical delivery.']] as [$time, $title, $text])
                    <button type="button" data-chapter="{{ $loop->index }}" class="chapter-btn flex flex-col gap-1 rounded-sm border {{ $loop->first ? 'border-eccentric-blue bg-[#EDF1FF]' : 'border-[#D5D8E4] bg-[#F8F9FC] hover:border-eccentric-blue' }} p-6 text-left"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">{{ $time }}</span><span class="font-title text-lg {{ $loop->first ? 'text-[#002388]' : 'text-black' }}">{{ $title }}</span><span class="font-body text-sm {{ $loop->first ? 'text-[#002388]' : 'text-[#454651]' }}">{{ $text }}</span></button>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section id="visual-gallery" class="modular-grid-bg border-b border-[#D5D8E4] py-20 lg:py-28">
    <div class="mx-auto flex max-w-7xl flex-col gap-12 px-6">
        <div class="flex max-w-2xl flex-col gap-3"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">PRODUCT VISUALS</span><h2 class="font-headline text-[28px] leading-[34px] text-black lg:text-[36px] lg:leading-[43px]">Delivered <span class="text-eccentric-blue">Interfaces &amp; Screens</span></h2></div>
        <div class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-2">
            <figure class="flex flex-col overflow-hidden rounded-sm border border-[#D5D8E4] bg-white"><img src="{{ asset('images/work/'.$project['image']) }}" alt="{{ $project['name'] }} desktop platform" class="h-[320px] w-full object-cover object-top"><figcaption class="flex flex-col gap-1 border-t border-[#D5D8E4] p-6"><span class="font-title text-lg text-black">{{ $project['name'] }} Command Desk</span><span class="font-body text-sm text-[#454651]">Real-time operations, clear reporting, and practical workflow control.</span></figcaption></figure>
            <figure class="flex flex-col overflow-hidden rounded-sm border border-[#D5D8E4] bg-white"><img src="{{ asset('images/work/'.$project['image']) }}" alt="{{ $project['name'] }} mobile and desktop screens" class="h-[320px] w-full object-cover object-top"><figcaption class="flex flex-col gap-1 border-t border-[#D5D8E4] p-6"><span class="font-title text-lg text-black">{{ $project['name'] }} Mobile &amp; Web</span><span class="font-body text-sm text-[#454651]">Guided workflows, responsive screens, and live operational updates.</span></figcaption></figure>
        </div>
    </div>
</section>

<section class="border-b border-[#D5D8E4] bg-white py-20 lg:py-28">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-6 lg:grid-cols-12">
        <div class="flex flex-col gap-6 lg:col-span-8">
            <div class="flex flex-col gap-3 rounded-sm border border-[#D5D8E4] bg-[#F8F9FC] p-8"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">01 // THE CHALLENGE</span><h3 class="font-headline text-2xl text-black">Manual Workflows Created Operational Friction</h3><p class="font-body text-sm leading-[21px] text-[#454651]">The project began with disconnected tools, repetitive manual handoffs, and limited operational visibility across the customer's daily workflow.</p></div>
            <div class="flex flex-col gap-3 rounded-sm border border-eccentric-blue bg-white p-8"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">02 // ENGINEERED SOLUTION</span><h3 class="font-headline text-2xl text-black">A Production Platform Built for Scale</h3><p class="font-body text-sm leading-[21px] text-[#454651]">Compiling Logics delivered an integrated experience, robust backend workflows, practical automation, and clear operational ownership.</p></div>
        </div>
        <aside class="flex flex-col gap-6 lg:col-span-4">
            <div class="flex flex-col gap-4 rounded-sm bg-black p-8 text-white"><span class="font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">CLIENT VERDICT</span><p class="font-title text-xl">“{{ $project['metric'] }} measured impact delivered through a focused operational platform.”</p><span class="font-body text-sm text-[#B8BCCB]">Compiling Logics Engineering Team</span></div>
            <div class="flex flex-col gap-4 rounded-sm border border-[#D5D8E4] bg-[#F8F9FC] p-8"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">STACK &amp; DELIVERABLES</span><div class="flex flex-wrap gap-2">@foreach ($project['stack'] as $technology)<span class="rounded-sm border border-[#D5D8E4] bg-white px-2.5 py-1 font-label text-xs text-black">{{ $technology }}</span>@endforeach</div></div>
        </aside>
    </div>
</section>

<section class="py-12"><div class="mx-auto max-w-7xl px-6"><div class="flex flex-col items-center gap-5 rounded-sm bg-eccentric-blue p-10 text-center text-white lg:p-14"><span class="font-label text-[11px] tracking-[0.15em] uppercase">BUILD YOUR CASE STUDY</span><h2 class="font-headline text-[28px] leading-[34px] lg:text-[36px] lg:leading-[43px]">Want Results Like {{ $project['name'] }}?</h2><p class="max-w-prose font-body text-base leading-[26px]">Book a discovery call with our engineering leads to scope your AI automation or platform build.</p><a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 rounded-sm bg-black px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase">Schedule Discovery Call <span class="material-symbols-outlined text-[18px]">arrow_outward</span></a></div></div></section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chapters = [
            { badge: 'CHAPTER 01 // PRODUCT WALKTHROUGH', timecode: '00:14 / 02:15', progress: '12%', caption: 'A guided walkthrough of the delivered product experience and core workflows.' },
            { badge: 'CHAPTER 02 // CORE WORKFLOW', timecode: '00:48 / 02:15', progress: '36%', caption: 'The core workflow validates data, executes integrations, and records operational outcomes.' },
            { badge: 'CHAPTER 03 // LIVE OPERATIONS', timecode: '01:32 / 02:15', progress: '68%', caption: 'Live operations show reporting, monitoring, handoffs, and practical delivery.' }
        ];
        const badge = document.getElementById('demo-chapter-badge');
        const timecode = document.getElementById('demo-timecode');
        const progress = document.getElementById('demo-progress');
        const caption = document.getElementById('demo-caption');
        document.querySelectorAll('[data-chapter]').forEach(function (button) {
            button.addEventListener('click', function () {
                const chapter = chapters[Number(button.dataset.chapter)];
                document.querySelectorAll('[data-chapter]').forEach(function (item) { item.classList.remove('border-eccentric-blue', 'bg-[#EDF1FF]'); item.classList.add('border-[#D5D8E4]', 'bg-[#F8F9FC]'); });
                button.classList.remove('border-[#D5D8E4]', 'bg-[#F8F9FC]'); button.classList.add('border-eccentric-blue', 'bg-[#EDF1FF]');
                if (badge) badge.textContent = chapter.badge;
                if (timecode) timecode.textContent = chapter.timecode;
                if (progress) progress.style.width = chapter.progress;
                if (caption) caption.textContent = chapter.caption;
            });
        });
        const playButton = document.getElementById('demo-play-btn');
        if (playButton) playButton.addEventListener('click', function () { const icon = document.getElementById('demo-play-icon'); const label = document.getElementById('demo-play-label'); if (icon && label) { const playing = icon.textContent.trim() === 'pause'; icon.textContent = playing ? 'play_arrow' : 'pause'; label.textContent = playing ? 'Play Walkthrough' : 'Pause Walkthrough'; } });
    });
</script>

<section id="video-walkthrough" class="border-b border-[#D5D8E4] bg-white py-20 lg:py-28">
    <div class="mx-auto flex max-w-7xl flex-col gap-12 px-6">
        <div class="flex flex-wrap items-end justify-between gap-8"><div class="flex max-w-2xl flex-col gap-3"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">PROJECT WALKTHROUGH</span><h2 class="font-headline text-[28px] leading-[34px] text-black lg:text-[36px] lg:leading-[43px]">See {{ $project['name'] }} in <span class="text-eccentric-blue">Live Operation</span></h2></div><p class="max-w-md font-body text-sm text-[#454651]">A focused review of the product experience, delivery architecture, and operational impact.</p></div>
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="relative flex min-h-[400px] flex-col justify-end overflow-hidden rounded-sm border border-[#D5D8E4] bg-black lg:col-span-8"><img src="{{ asset('images/work/'.$project['image']) }}" alt="{{ $project['name'] }} platform preview" class="absolute inset-0 size-full object-cover object-center opacity-75"><div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/30 to-transparent"></div><div class="relative z-10 p-8"><span class="mb-3 inline-flex rounded-sm bg-eccentric-blue px-2.5 py-1 font-label text-[11px] tracking-[0.15em] text-white uppercase">PRODUCT DEMO</span><p class="max-w-xl font-headline text-xl text-white">{{ $project['text'] }}</p></div></div>
            <div class="flex flex-col gap-4 lg:col-span-4">
                @foreach ([['01', 'Discovery & Scope', 'Mapped operational friction and success metrics.'], ['02', 'Build & Integrate', 'Delivered the platform and connected critical systems.'], ['03', 'Validate & Launch', 'Tested workflows, deployed, and monitored production.']] as [$number, $title, $text])
                    <div class="flex flex-col gap-2 rounded-sm border border-[#D5D8E4] {{ $loop->first ? 'bg-[#EDF1FF]' : 'bg-[#F8F9FC]' }} p-6"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">{{ $number }}</span><h3 class="font-title text-lg text-black">{{ $title }}</h3><p class="font-body text-sm text-[#454651]">{{ $text }}</p></div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section id="visual-gallery" class="modular-grid-bg border-b border-[#D5D8E4] py-20 lg:py-28">
    <div class="mx-auto flex max-w-7xl flex-col gap-12 px-6">
        <div class="flex max-w-2xl flex-col gap-3"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">PROJECT VISUALS</span><h2 class="font-headline text-[28px] leading-[34px] text-black lg:text-[36px] lg:leading-[43px]">Delivered <span class="text-eccentric-blue">Interface &amp; Systems</span></h2></div>
        <figure class="overflow-hidden rounded-sm border border-[#D5D8E4] bg-white"><img src="{{ asset('images/work/'.$project['image']) }}" alt="{{ $project['name'] }} delivered platform" class="h-[420px] w-full object-cover object-top"><figcaption class="flex flex-col gap-1 border-t border-[#D5D8E4] p-6"><span class="font-title text-lg text-black">{{ $project['name'] }} Platform</span><span class="font-body text-sm text-[#454651]">Production interface designed for clear workflows and measurable operational efficiency.</span></figcaption></figure>
    </div>
</section>

<section class="border-b border-[#D5D8E4] bg-white py-20 lg:py-28">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 lg:grid-cols-12">
        <div class="flex flex-col gap-6 lg:col-span-8"><div class="flex flex-col gap-3 rounded-sm border border-[#D5D8E4] bg-[#F8F9FC] p-8"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">01 // THE CHALLENGE</span><h3 class="font-headline text-2xl text-black">Operations Needed a More Reliable Digital System</h3><p class="font-body text-sm leading-[21px] text-[#454651]">The project replaced fragmented workflows and manual handoffs with a focused, measurable platform designed around real operational needs.</p></div><div class="flex flex-col gap-3 rounded-sm border border-eccentric-blue bg-white p-8"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">02 // ENGINEERED SOLUTION</span><h3 class="font-headline text-2xl text-black">A Production Platform Built for Scale</h3><p class="font-body text-sm leading-[21px] text-[#454651]">Compiling Logics delivered an integrated experience, robust backend workflows, and practical automation with transparent ownership and ongoing reliability.</p></div></div>
        <aside class="flex flex-col gap-6 lg:col-span-4"><div class="rounded-sm bg-black p-8 text-white"><span class="font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">PROJECT OUTCOME</span><p class="mt-4 font-title text-xl">{{ $project['metric'] }}</p></div><div class="flex flex-col gap-4 rounded-sm border border-[#D5D8E4] bg-[#F8F9FC] p-8"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">STACK &amp; DELIVERABLES</span><div class="flex flex-wrap gap-2">@foreach ($project['stack'] as $technology)<span class="rounded-sm border border-[#D5D8E4] bg-white px-2.5 py-1 font-label text-xs text-black">{{ $technology }}</span>@endforeach</div></div></aside>
    </div>
</section>

<section class="py-12"><div class="mx-auto max-w-7xl px-6"><div class="flex flex-col items-center gap-5 rounded-sm bg-eccentric-blue p-10 text-center text-white lg:p-14"><span class="font-label text-[11px] tracking-[0.15em] uppercase">BUILD YOUR CASE STUDY</span><h2 class="font-headline text-[28px] leading-[34px] lg:text-[36px] lg:leading-[43px]">Want Results Like {{ $project['name'] }}?</h2><p class="max-w-prose font-body text-base leading-[26px]">Book a discovery call with our engineering leads to scope your automation or platform build.</p><a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 rounded-sm bg-black px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase">Schedule Discovery Call <span class="material-symbols-outlined text-[18px]">arrow_outward</span></a></div></div></section>

@endsection
