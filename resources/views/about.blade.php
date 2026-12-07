@extends('layouts.site')

@section('title', 'About — Compiling Logics')
@section('description', 'We build systems that never prank: 24/7 accessible digital solutions, from AI agents to seamless design, for healthcare, real estate and hospitality.')

@section('landing-chrome', 'true')

@section('content')
<section id="about-overview" class="relative overflow-hidden border-b border-[#2B2F40] bg-black text-white">
    <img src="{{ asset('images/about/about.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 size-full object-cover object-center opacity-95">
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-black/35 via-eccentric-blue/20 to-black/55" aria-hidden="true"></div>

    <div class="relative z-10 mx-auto flex max-w-7xl flex-col gap-8 px-6 py-20 lg:py-28">
        <div class="mx-auto flex max-w-3xl flex-col items-center gap-6 text-center">
            <div class="inline-flex items-center gap-2 rounded-sm border border-eccentric-blue bg-[#181B26] px-3 py-1.5">
                <span class="size-2 bg-eccentric-blue" aria-hidden="true"></span>
                <span class="font-label text-[11px] leading-[14px] uppercase text-[#DDE1FF]">ABOUT COMPILING LOGICS</span>
            </div>
            <h1 class="font-headline text-4xl leading-[53px] tracking-[-0.02em] text-white md:text-[48px] md:leading-[53px]">Where <span class="text-[#DDE1FF]">Logic &amp; Human Trust</span> Converge</h1>
            <p class="max-w-prose font-body text-base leading-[26px] text-white md:text-[16px]">We are an international IT and AI automation engineering partner built around one rule: deliver reliable, 24/7 accessible digital systems where the logics never fail.</p>
            <div class="flex flex-wrap items-center justify-center gap-4 pt-1">
                <a href="#engineering-pods" class="inline-flex items-center justify-center rounded-sm bg-eccentric-blue px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase transition-colors hover:bg-[#002388]">Meet Engineering Pods</a>
                <a href="{{ route('work') }}" class="inline-flex items-center justify-center rounded-sm border border-white bg-[#181B26] px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase transition-colors hover:bg-white hover:text-black">View Our Work</a>
            </div>
        </div>

        <dl class="grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['COVERAGE', '24/7', 'US, EU & APAC timezones', 'public', false], ['SYSTEMS', '120+', 'Enterprise launches', 'deployed_code', false], ['RETENTION', '99.2%', 'Long-term client trust', 'verified_user', true], ['OWNERSHIP', '100%', 'Full IP & source handoff', 'lock', false]] as [$label, $value, $text, $icon, $blue])
                <div class="flex flex-col justify-between gap-3 rounded-sm border {{ $loop->first ? 'border-eccentric-blue' : 'border-[#2B2F40]' }} bg-[#181B26] p-6">
                    <div class="flex items-center justify-between"><dt class="font-label text-[11px] tracking-[0.15em] uppercase text-[#DDE1FF]">{{ $label }}</dt><span class="material-symbols-outlined text-[20px] text-[#DDE1FF]" aria-hidden="true">{{ $icon }}</span></div>
                    <dd class="font-headline text-2xl tabular-nums {{ $blue ? 'text-[#DDE1FF]' : 'text-white' }}">{{ $value }}</dd>
                    <dd class="font-body text-sm text-[#B8BCCB]">{{ $text }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>

<section class="border-b border-[#D5D8E4] bg-white py-20 lg:py-28">
    <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 lg:grid-cols-12">
        <div class="flex flex-col gap-6 lg:col-span-6">
            <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">OUR STORY</span>
            <h2 class="font-headline text-[28px] leading-[34px] lg:text-[36px] lg:leading-[43px] text-black">Built to Remove <span class="text-eccentric-blue">Manual Friction</span></h2>
            <p class="font-body text-base leading-[26px] text-[#454651]">Growing organizations in healthcare, real estate, and hospitality often lose hours every week to disconnected spreadsheets, slow intake queues, and brittle legacy software.</p>
            <p class="font-body text-sm leading-[21px] text-[#454651]">Compiling Logics was founded to bring enterprise-grade AI automation, clean UI/UX architecture, and dependable full-stack engineering to ambitious operators—with transparent milestones, documented APIs, and round-the-clock support.</p>
            <div class="grid grid-cols-2 gap-6 border-t border-[#D5D8E4] pt-6">
                <div class="flex flex-col gap-1"><span class="font-title text-lg text-black">Zero Black Boxes</span><span class="font-body text-sm text-[#454651]">Weekly demos &amp; open repositories from day one.</span></div>
                <div class="flex flex-col gap-1"><span class="font-title text-lg text-black">Deterministic QA</span><span class="font-body text-sm text-[#454651]">Automated regression gates before every release.</span></div>
            </div>
        </div>
        <div class="lg:col-span-6">
            <div class="overflow-hidden rounded-sm border border-[#D5D8E4] bg-[#F8F9FC]">
                <img src="{{ asset('images/about/team.webp') }}" alt="Compiling Logics engineering team collaborating at architectural workstations" class="h-[360px] w-full object-cover object-center" width="1200" height="443">
                <div class="flex items-center justify-between border-t border-[#D5D8E4] bg-white px-6 py-4">
                    <span class="font-label text-xs text-black">24/7 Global Engineering Studio</span>
                    <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">Where The Logics Never Prank</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="modular-grid-bg border-b border-[#D5D8E4] bg-white py-20 lg:py-28">
    <div class="mx-auto flex max-w-7xl flex-col gap-12 px-6">
        <div class="flex max-w-2xl flex-col gap-3">
            <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">CORE VALUES</span>
            <h2 class="font-headline text-[28px] leading-[34px] text-black lg:text-[36px] lg:leading-[43px]">Five Principles Behind Every <span class="text-eccentric-blue">Deployment</span></h2>
        </div>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-5">
            @foreach ([['architecture', 'Precision', 'Clean schemas, strict typing, and zero guesswork in every build.'], ['verified_user', 'Reliability', '99.9% uptime SLAs backed by 24/7 telemetry and alerting.'], ['public', 'Global', 'Follow-the-sun engineering coverage across 15+ countries.'], ['neurology', 'Innovation', 'Practical AI agents and RAG pipelines built for real ROI.'], ['handshake', 'Trust', 'NDA-first security, transparent billing, and full IP ownership.']] as [$icon, $title, $text])
                <article class="flex flex-col gap-4 rounded-sm border border-[#D5D8E4] bg-white p-6">
                    <span class="material-symbols-outlined text-[24px] text-eccentric-blue" aria-hidden="true">{{ $icon }}</span>
                    <h3 class="font-title text-lg text-black">{{ $title }}</h3>
                    <p class="font-body text-sm leading-[21px] text-[#454651]">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section id="engineering-pods" class="scroll-mt-24 border-b border-[#D5D8E4] bg-white py-20 lg:py-28">
    <div class="mx-auto flex max-w-7xl flex-col gap-12 px-6">
        <div class="flex flex-wrap items-end justify-between gap-8">
            <div class="flex max-w-2xl flex-col gap-3"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">DEDICATED PODS</span><h2 class="font-headline text-[28px] leading-[34px] text-black lg:text-[36px] lg:leading-[43px]">Specialized Units, <span class="text-eccentric-blue">One Unified Team</span></h2></div>
            <p class="max-w-md font-body text-sm leading-[21px] text-[#454651]">Every client engagement pairs a dedicated technical lead with cross-functional engineers.</p>
        </div>
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach ([['POD 01', 'AI & RAG Architecture', 'LLM orchestration, vector retrieval, guardrails, and workflow agents.', 'Python · LangChain · OpenAI'], ['POD 02', 'Full-Stack Web Systems', 'Multi-tenant SaaS platforms, CRMs, and high-throughput APIs.', 'Next.js · Laravel · PostgreSQL'], ['POD 03', 'Mobile & UI/UX Design', 'iOS/Android apps and WCAG-compliant design systems built in Figma.', 'Flutter · React Native · Figma']] as [$pod, $title, $text, $stack])
                <article class="flex flex-col justify-between gap-6 rounded-sm border border-[#D5D8E4] bg-[#F8F9FC] p-6">
                    <div class="flex flex-col gap-3"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">{{ $pod }}</span><h3 class="font-title text-lg text-black">{{ $title }}</h3><p class="font-body text-sm leading-[21px] text-[#454651]">{{ $text }}</p></div>
                    <span class="border-t border-[#D5D8E4] pt-4 font-label text-xs text-black">{{ $stack }}</span>
                </article>
            @endforeach
            <article class="flex flex-col justify-between gap-6 rounded-sm border border-black bg-black p-6 text-white">
                <div class="flex flex-col gap-3"><span class="font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">POD 04</span><h3 class="font-title text-lg text-white">24/7 DevOps &amp; SLA</h3><p class="font-body text-sm leading-[21px] text-[#B8BCCB]">Zero-downtime CI/CD, security audits, and continuous uptime monitoring.</p></div>
                <span class="border-t border-[#2B2F40] pt-4 font-label text-xs text-[#DDE1FF]">AWS · Docker · 24/7 Desk</span>
            </article>
        </div>
    </div>
</section>

<section class="py-12">
    <div class="mx-auto max-w-7xl px-6">
        <div class="flex flex-col items-center gap-5 rounded-sm bg-eccentric-blue p-10 text-center text-white lg:p-14">
            <span class="font-label text-[11px] tracking-[0.15em] uppercase">READY TO AUTOMATE</span>
            <h2 class="font-headline text-[28px] leading-[34px] lg:text-[36px] lg:leading-[43px]">Have a Project in Mind?</h2>
            <p class="max-w-prose font-body text-base leading-[26px]">Let&#39;s turn manual bottlenecks into precision-engineered digital systems.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 rounded-sm bg-black px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase transition-colors hover:bg-[#181B26]">Schedule Discovery Call <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_outward</span></a>
        </div>
    </div>
</section>
@endsection

@section('legacy-content')
<div class="font-electrolize">
    <section id="about-overview" class="relative overflow-hidden border-b border-[#2B2F40] bg-black text-white">
        <img src="{{ asset('images/about/about-banner.webp') }}" alt="" aria-hidden="true" class="absolute inset-0 size-full object-cover object-center opacity-55">
        <div class="absolute inset-0 bg-gradient-to-b from-black/55 via-black/35 to-black/80" aria-hidden="true"></div>

        <div class="relative z-10 mx-auto flex max-w-7xl flex-col gap-10 px-6 py-20 lg:py-28">
            <div class="mx-auto flex max-w-3xl flex-col items-center gap-6 text-center">
                <div class="inline-flex items-center gap-2 rounded-sm border border-eccentric-blue bg-black/60 px-3 py-1.5">
                    <span class="size-2 bg-eccentric-blue" aria-hidden="true"></span>
                    <span class="lp-label-sm text-[#DDE1FF]">ABOUT COMPILING LOGICS</span>
                </div>

                <h1 class="lp-display text-balance">Where <span class="text-[#DDE1FF]">Logic &amp; Human Trust</span> Converge</h1>
                <p class="lp-body-lg max-w-prose text-pretty">We are an international IT and AI automation engineering partner built around one rule: deliver reliable, 24/7 accessible digital systems where the logic never fails.</p>

                <div class="flex flex-wrap items-center justify-center gap-4">
                    <a href="#engineering-pods" class="lp-label-lg inline-flex items-center justify-center rounded bg-eccentric-blue px-6 py-3 text-white transition-colors hover:bg-[#002388]">Meet Engineering Pods</a>
                    <a href="{{ route('work') }}" class="lp-label-lg inline-flex items-center justify-center rounded border border-white bg-black/55 px-6 py-3 transition-colors hover:bg-white hover:text-black">View Our Work</a>
                </div>
            </div>

            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([['COVERAGE', '24/7', 'US, EU & APAC timezones', 'public'], ['SYSTEMS', '120+', 'Enterprise launches', 'deployed_code'], ['RETENTION', '99.2%', 'Long-term client trust', 'verified_user'], ['OWNERSHIP', '100%', 'Full IP & source handoff', 'lock']] as [$label, $value, $text, $icon])
                    <div class="flex flex-col justify-between gap-3 rounded border border-[#2B2F40] bg-black/60 p-6">
                        <div class="flex items-center justify-between"><dt class="lp-label-sm text-[#B7BCD4]">{{ $label }}</dt><span class="text-lg text-[#DDE1FF] material-symbols-outlined">{{ $icon }}</span></div>
                        <dd class="lp-headline-md {{ $label === 'RETENTION' ? 'text-[#DDE1FF]' : 'text-white' }} tabular-nums">{{ $value }}</dd>
                        <dd class="lp-body text-[#B7BCD4]">{{ $text }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section class="border-b border-[#D5D8E4] bg-white py-20 lg:py-28">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 lg:grid-cols-12">
            <div class="flex flex-col gap-6 lg:col-span-6">
                <span class="lp-label-sm text-eccentric-blue">OUR STORY</span>
                <h2 class="lp-headline-lg text-balance">Built to Remove <span class="text-eccentric-blue">Manual Friction</span></h2>
                <p class="lp-body-lg text-pretty text-[#454651]">Growing organizations in healthcare, real estate, and hospitality often lose hours every week to disconnected spreadsheets, slow intake queues, and brittle legacy software.</p>
                <p class="lp-body text-pretty text-[#454651]">Compiling Logics was founded to bring enterprise-grade AI automation, clean UI/UX architecture, and dependable full-stack engineering to ambitious operators—with transparent milestones, documented APIs, and round-the-clock support.</p>
                <div class="grid grid-cols-2 gap-6 border-t border-[#D5D8E4] pt-6">
                    <div class="flex flex-col gap-1"><span class="lp-title">Zero Black Boxes</span><span class="lp-body text-[#454651]">Weekly demos and open repositories from day one.</span></div>
                    <div class="flex flex-col gap-1"><span class="lp-title">Deterministic QA</span><span class="lp-body text-[#454651]">Automated regression gates before every release.</span></div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded border border-[#D5D8E4] bg-[#F8F9FC]">
                    <img src="{{ asset('images/about/team.webp') }}" alt="Compiling Logics engineering team collaborating at architectural workstations" class="h-[360px] w-full object-cover object-center" width="1200" height="443">
                    <div class="flex items-center justify-between border-t border-[#D5D8E4] bg-white px-6 py-4">
                        <span class="lp-label-md">24/7 Global Engineering Studio</span>
                        <span class="lp-label-sm text-eccentric-blue">WHERE THE LOGICS NEVER PRANK</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-b border-[#D5D8E4] bg-[#F8F9FC] py-20 lg:py-28 modular-grid-bg">
        <div class="mx-auto flex max-w-7xl flex-col gap-12 px-6">
            <div class="flex max-w-2xl flex-col gap-3">
                <span class="lp-label-sm text-eccentric-blue">CORE VALUES</span>
                <h2 class="lp-headline-lg">Five Principles Behind Every <span class="text-eccentric-blue">Deployment</span></h2>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-5">
                @foreach ([['architecture', 'Precision', 'Clean schemas, strict typing, and zero guesswork in every build.'], ['verified_user', 'Reliability', '99.9% uptime SLAs backed by 24/7 telemetry and alerting.'], ['public', 'Global', 'Follow-the-sun engineering coverage across international teams.'], ['neurology', 'Innovation', 'Practical AI agents and RAG pipelines built for real ROI.'], ['handshake', 'Trust', 'NDA-first security, transparent billing, and full IP ownership.']] as [$icon, $title, $text])
                    <article class="flex flex-col gap-4 rounded border border-[#D5D8E4] bg-white p-6">
                        <span class="material-symbols-outlined text-[24px] text-eccentric-blue">{{ $icon }}</span>
                        <h3 class="lp-title">{{ $title }}</h3>
                        <p class="lp-body text-pretty text-[#454651]">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="engineering-pods" class="scroll-mt-24 border-b border-[#D5D8E4] bg-white py-20 lg:py-28">
        <div class="mx-auto flex max-w-7xl flex-col gap-12 px-6">
            <div class="flex flex-wrap items-end justify-between gap-8">
                <div class="flex max-w-2xl flex-col gap-3"><span class="lp-label-sm text-eccentric-blue">DEDICATED PODS</span><h2 class="lp-headline-lg">Specialized Units, <span class="text-eccentric-blue">One Unified Team</span></h2></div>
                <p class="lp-body text-[#454651] max-w-md">Every client engagement pairs a dedicated technical lead with cross-functional engineers.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ([['POD 01', 'AI & RAG Architecture', 'LLM orchestration, vector retrieval, guardrails, and workflow agents.', 'Python · LangChain · OpenAI'], ['POD 02', 'Full-Stack Web Systems', 'Multi-tenant SaaS platforms, CRMs, and high-throughput APIs.', 'Next.js · Laravel · PostgreSQL'], ['POD 03', 'Mobile & UI/UX Design', 'iOS/Android apps and WCAG-compliant design systems built in Figma.', 'Flutter · React Native · Figma']] as [$pod, $title, $text, $stack])
                    <article class="flex flex-col justify-between gap-6 rounded border border-[#D5D8E4] bg-[#F8F9FC] p-6">
                        <div class="flex flex-col gap-3"><span class="lp-label-sm text-eccentric-blue">{{ $pod }}</span><h3 class="lp-title">{{ $title }}</h3><p class="lp-body text-[#454651]">{{ $text }}</p></div>
                        <span class="lp-label-md border-t border-[#D5D8E4] pt-4">{{ $stack }}</span>
                    </article>
                @endforeach
                <article class="flex flex-col justify-between gap-6 rounded border border-black bg-black p-6 text-white">
                    <div class="flex flex-col gap-3"><span class="lp-label-sm text-[#DDE1FF]">POD 04</span><h3 class="lp-title">24/7 DevOps &amp; SLA</h3><p class="lp-body text-[#B7BCD4]">Zero-downtime CI/CD, security audits, and continuous uptime monitoring.</p></div>
                    <span class="lp-label-md border-t border-[#2B2F40] pt-4 text-[#DDE1FF]">AWS · Docker · 24/7 Desk</span>
                </article>
            </div>
        </div>
    </section>

    <section class="py-12">
        <div class="mx-auto max-w-7xl px-6">
            <div class="flex flex-col items-center gap-5 rounded bg-eccentric-blue p-10 text-center text-white lg:p-14">
                <span class="lp-label-sm">READY TO AUTOMATE</span>
                <h2 class="lp-headline-lg">Have a Project in Mind?</h2>
                <p class="lp-body-lg max-w-prose">Let&#39;s turn manual bottlenecks into precision-engineered digital systems.</p>
                <a href="{{ route('contact') }}" class="lp-label-lg inline-flex items-center justify-center gap-2 rounded bg-black px-6 py-3 text-white transition-colors hover:bg-[#181B26]">Schedule Discovery Call <span class="material-symbols-outlined text-[18px]">arrow_outward</span></a>
            </div>
        </div>
    </section>
</div>
{{-- Legacy about implementation retained below for reference. --}}

<section class="relative w-full bg-pure-white text-deep-black overflow-hidden">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 pt-16 pb-20 lg:pt-24 lg:pb-32">
<!-- Grid Anchor Indices -->
<div class="flex items-center justify-between border-b border-deep-black/10 pb-4 mb-12">
<div class="flex items-center gap-3">
<span class="w-2.5 h-2.5 bg-eccentric-blue"></span>
<span class="font-label-sm text-label-sm uppercase tracking-widest text-deep-black">IDENTITY &amp; PRINCIPLES // SECTION 01</span>
</div>
<div class="font-label-sm text-label-sm uppercase tracking-widest text-technical-gray">
          SYS-SPEC // VER 1.0 // LOC: GLOBAL_NODE
        </div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
<div class="lg:col-span-8 flex flex-col gap-6">
<div class="inline-flex items-center gap-2 self-start bg-gray-subtle px-3 py-1 text-technical-gray font-label-sm text-label-sm uppercase tracking-widest">
<span>CORE ARCHITECTURE</span>
<span class="text-eccentric-blue">■</span>
<span>DETERMINISTIC LOGIC</span>
</div>
<h1 class="font-display-lg text-display-lg-mobile md:text-display-lg uppercase tracking-tight text-deep-black leading-none">
            We Build Systems <br class="hidden sm:inline">
<span class="text-eccentric-blue">That Never Prank.</span>
</h1>
<p class="font-body-lg text-body-lg text-secondary max-w-2xl pt-2">
            Founded on a foundational truth: modern enterprise operations shouldn’t be held hostage by brittle code, vague timelines, or manual friction.
          </p>
<div class="pt-6 flex flex-wrap items-center gap-4">
<a class="inline-flex items-center gap-3 bg-eccentric-blue text-pure-white px-8 py-3.5 font-label-md text-label-md uppercase tracking-wider hover:bg-deep-black transition-colors" href="{{ route('contact') }}">
<span>Inspect Infrastructure</span>
<svg class="size-[16px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg>
</a>
<div class="inline-flex items-center gap-4 px-6 py-3.5 bg-gray-subtle text-deep-black font-label-md text-label-md uppercase tracking-wider">
<span class="w-2 h-2 rounded-full bg-eccentric-blue animate-pulse"></span>
<span>24/7/365 Runtime Continuity</span>
</div>
</div>
</div>
<div class="lg:col-span-4 flex flex-col gap-6">
<div class="bg-surface-container-low p-6 flex flex-col gap-4">
<div class="flex items-center justify-between text-technical-gray font-label-sm text-label-sm uppercase tracking-widest">
<span>SYSTEM LATENCY</span>
<span class="text-eccentric-blue">PASS (0.04MS)</span>
</div>
<div class="h-2 w-full bg-surface-container overflow-hidden">
<div class="h-full bg-eccentric-blue w-11/12"></div>
</div>
<p class="font-body-sm text-body-sm text-technical-gray">
              Engineered environments constructed on zero-drift microservices. Deterministic input-output states across all critical paths.
            </p>
</div>
<!-- Abstract Hardware Visual -->
<div class="relative w-full aspect-video bg-surface-container overflow-hidden">
<img class="w-full h-full object-cover" src="{{ asset('images/about/rack.webp') }}" alt="Futuristic technical server chassis in a minimalist white clinical datacenter with subtle electric blue fiber-optic diagnostic routing lines, architectural precision, cinematic lighting, sharp brutalist edges, hyper-clean aesthetic, high-contrast industrial design." width="512" height="279">
<div class="absolute bottom-3 left-3 bg-deep-black/90 text-pure-white px-2 py-1 font-label-sm text-label-sm uppercase tracking-widest">
              FRAME // RACK-01
            </div>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 02: MISSION & VISION SPEC BLOCKS -->
<section class="w-full bg-gray-subtle py-20 lg:py-28">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 flex flex-col gap-12">
<div class="flex items-center justify-between border-b border-deep-black/10 pb-4">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-technical-gray">OPERATIONAL CHARTER // SECTIONS 01.1 &amp; 01.2</span>
<span class="font-label-sm text-label-sm uppercase tracking-widest text-eccentric-blue">ACTIVE DIRECTIVE</span>
</div>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
<!-- Mission Spec -->
<div class="bg-pure-white p-8 lg:p-12 flex flex-col justify-between shadow-sm relative group hover:shadow-md transition-shadow">
<div class="flex flex-col gap-6">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-technical-gray">01.1 / CORE PURPOSE</span>
<svg class="size-6 shrink-0 text-eccentric-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="M5 5h14v14H5zM9 9h6v6H9zM9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3"/></svg>
</div>
<h2 class="font-headline-lg text-headline-lg uppercase text-deep-black">
              The Mission
            </h2>
<p class="font-body-lg text-body-lg text-on-surface leading-relaxed">
              To free business owners from the friction of outdated systems and manual processes by delivering 24/7 accessible, end-to-end digital solutions — from intelligent AI agents to seamless design — that automate workflows and unlock efficiency across healthcare, real estate, and hospitality.
            </p>
</div>
<div class="pt-8 mt-8 border-t border-gray-border flex items-center justify-between text-technical-gray font-label-sm text-label-sm uppercase">
<span>TARGET SECTORS</span>
<span class="text-deep-black">MEDTECH · PROPTECH · HOSPITALITY</span>
</div>
</div>
<!-- Vision Spec -->
<div class="bg-pure-white p-8 lg:p-12 flex flex-col justify-between shadow-sm relative group hover:shadow-md transition-shadow">
<div class="flex flex-col gap-6">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-technical-gray">01.2 / TRAJECTORY</span>
<svg class="size-6 shrink-0 text-eccentric-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="M12 3a9 9 0 1 0 9 9M12 7a5 5 0 1 0 5 5M12 12l7-7"/></svg>
</div>
<h2 class="font-headline-lg text-headline-lg uppercase text-deep-black">
              The Vision
            </h2>
<p class="font-body-lg text-body-lg text-on-surface leading-relaxed">
              To establish Compiling Logics as a globally recognized beacon of digital transformation, where businesses of all sizes can access the sophisticated automation and creative intelligence usually reserved for industry giants — making modern, efficient operations the standard, not the exception.
            </p>
</div>
<div class="pt-8 mt-8 border-t border-gray-border flex items-center justify-between text-technical-gray font-label-sm text-label-sm uppercase">
<span>PARADIGM</span>
<span class="text-deep-black">ENTERPRISE-GRADE ACCESS</span>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 03: BRAND VALUES IN PRACTICE -->
<section class="w-full bg-pure-white py-20 lg:py-28">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 flex flex-col gap-12">
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-deep-black/10 pb-6">
<div>
<span class="font-label-sm text-label-sm uppercase tracking-widest text-eccentric-blue">SECTION 01.3</span>
<h2 class="font-headline-lg text-headline-lg uppercase text-deep-black mt-2">Brand Values In Practice</h2>
</div>
<p class="font-body-sm text-body-sm text-technical-gray max-w-xs text-left sm:text-right">
          Deterministic guidelines executed across codebases, deployments, and client relationships.
        </p>
</div>
<!-- 5-Column Core Pillars Bento Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Value 1 -->
<div class="bg-gray-subtle p-8 flex flex-col justify-between group hover:bg-deep-black transition-colors">
<div class="flex flex-col gap-4">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-technical-gray group-hover:text-technical-gray">PILLAR // 01</span>
<svg class="size-6 shrink-0 text-eccentric-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="M2 8h20v8H2zM6 8v3M10 8v4M14 8v3M18 8v4"/></svg>
</div>
<h3 class="font-headline-md text-headline-md uppercase text-deep-black group-hover:text-pure-white transition-colors">Precision</h3>
<p class="font-body-md text-body-md text-secondary group-hover:text-gray-subtle transition-colors">
              Every deliverable is engineered, not guessed. Zero tolerance for uncalibrated heuristics or speculative logic.
            </p>
</div>
<div class="pt-6 mt-6 border-t border-deep-black/10 group-hover:border-pure-white/10 font-label-sm text-label-sm uppercase tracking-wider text-technical-gray">
            CODE HARNESS · AUDIT ZERO
          </div>
</div>
<!-- Value 2 -->
<div class="bg-gray-subtle p-8 flex flex-col justify-between group hover:bg-deep-black transition-colors">
<div class="flex flex-col gap-4">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-technical-gray group-hover:text-technical-gray">PILLAR // 02</span>
<svg class="size-6 shrink-0 text-eccentric-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="M13 2 4 14h7l-1 8 9-12h-7z"/></svg>
</div>
<h3 class="font-headline-md text-headline-md uppercase text-deep-black group-hover:text-pure-white transition-colors">Reliability</h3>
<p class="font-body-md text-body-md text-secondary group-hover:text-gray-subtle transition-colors">
              24/7 support is a promise, not a marketing line. Continuous telemetry runs across our distributed clusters.
            </p>
</div>
<div class="pt-6 mt-6 border-t border-deep-black/10 group-hover:border-pure-white/10 font-label-sm text-label-sm uppercase tracking-wider text-technical-gray">
            SLA ASSURANCE · ACTIVE FAILOVER
          </div>
</div>
<!-- Value 3 -->
<div class="bg-gray-subtle p-8 flex flex-col justify-between group hover:bg-deep-black transition-colors">
<div class="flex flex-col gap-4">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-technical-gray group-hover:text-technical-gray">PILLAR // 03</span>
<svg class="size-6 shrink-0 text-eccentric-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM3 12h18M12 3c2.5 2.5 3.5 5.5 3.5 9s-1 6.5-3.5 9M12 3C9.5 5.5 8.5 8.5 8.5 12s1 6.5 3.5 9"/></svg>
</div>
<h3 class="font-headline-md text-headline-md uppercase text-deep-black group-hover:text-pure-white transition-colors">Global</h3>
<p class="font-body-md text-body-md text-secondary group-hover:text-gray-subtle transition-colors">
              We serve clients across every timezone with equal care. Parallel deployment pipelines ensure seamless velocity.
            </p>
</div>
<div class="pt-6 mt-6 border-t border-deep-black/10 group-hover:border-pure-white/10 font-label-sm text-label-sm uppercase tracking-wider text-technical-gray">
            CROSS-MERIDIAN NODES
          </div>
</div>
<!-- Value 4 -->
<div class="bg-gray-subtle p-8 flex flex-col justify-between group hover:bg-deep-black transition-colors">
<div class="flex flex-col gap-4">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-technical-gray group-hover:text-technical-gray">PILLAR // 04</span>
<svg class="size-6 shrink-0 text-eccentric-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="M12 2 21 7v10l-9 5-9-5V7zM12 12l9-5M12 12 3 7M12 12v10"/></svg>
</div>
<h3 class="font-headline-md text-headline-md uppercase text-deep-black group-hover:text-pure-white transition-colors">Innovation</h3>
<p class="font-body-md text-body-md text-secondary group-hover:text-gray-subtle transition-colors">
              We adopt what works and discard what doesn’t. Rigorous elimination of noise in pursuit of computational advantage.
            </p>
</div>
<div class="pt-6 mt-6 border-t border-deep-black/10 group-hover:border-pure-white/10 font-label-sm text-label-sm uppercase tracking-wider text-technical-gray">
            LEAN TELEMETRY · APPLIED AI
          </div>
</div>
<!-- Value 5 -->
<div class="bg-gray-subtle p-8 flex flex-col justify-between group hover:bg-deep-black transition-colors lg:col-span-2">
<div class="flex flex-col gap-4">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-technical-gray group-hover:text-technical-gray">PILLAR // 05</span>
<svg class="size-6 shrink-0 text-eccentric-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6zM8.5 12l2.5 2.5 4.5-5"/></svg>
</div>
<h3 class="font-headline-md text-headline-md uppercase text-deep-black group-hover:text-pure-white transition-colors">Trust</h3>
<p class="font-body-md text-body-md text-secondary group-hover:text-gray-subtle transition-colors">
              Long-term relationships over short-term wins. Transparent SLAs, open governance, and direct architectural accountability.
            </p>
</div>
<div class="pt-6 mt-6 border-t border-deep-black/10 group-hover:border-pure-white/10 font-label-sm text-label-sm uppercase tracking-wider text-technical-gray">
            FIDUCIARY INTEGRITY · LIFETIME STAKEHOLDING
          </div>
</div>
</div>
</div>
</section>
<!-- SECTION 04: PERSONALITY & ENGINEERING CULTURE -->
<section class="w-full bg-deep-black text-pure-white py-20 lg:py-28">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 flex flex-col gap-16">
<div class="flex items-center justify-between border-b border-pure-white/10 pb-4">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-eccentric-blue">CULTURE ATTRIBUTES // SECTION 01.4</span>
<span class="font-label-sm text-label-sm uppercase tracking-widest text-technical-gray">CALIBRATION CONSTANTS</span>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<!-- Culture 1 -->
<div class="bg-inverse-surface p-8 flex flex-col justify-between relative overflow-hidden">
<div class="absolute -right-4 -bottom-4 font-display-lg text-display-lg text-pure-white/5 select-none pointer-events-none">
            01
          </div>
<div class="flex flex-col gap-6 z-10">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-eccentric-blue">TONE DIRECTIVE // A</span>
<h3 class="font-headline-md text-headline-md uppercase text-pure-white leading-snug">
              Confident but not arrogant.
            </h3>
<p class="font-body-md text-body-md text-secondary-fixed-dim">
              We know our craft and we prove it through work, not words. Our metrics are quantifiable operational benchmarks, not hand-waving vanity indicators.
            </p>
</div>
<div class="mt-8 pt-4 border-t border-pure-white/10 flex items-center gap-2 text-technical-gray font-label-sm text-label-sm uppercase">
<span class="text-eccentric-blue">•</span>
<span>Empirical Execution</span>
</div>
</div>
<!-- Culture 2 -->
<div class="bg-inverse-surface p-8 flex flex-col justify-between relative overflow-hidden">
<div class="absolute -right-4 -bottom-4 font-display-lg text-display-lg text-pure-white/5 select-none pointer-events-none">
            02
          </div>
<div class="flex flex-col gap-6 z-10">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-eccentric-blue">TONE DIRECTIVE // B</span>
<h3 class="font-headline-md text-headline-md uppercase text-pure-white leading-snug">
              Technical but human.
            </h3>
<p class="font-body-md text-body-md text-secondary-fixed-dim">
              We speak plainly about complex systems. We decode asynchronous multi-agent coordination into unambiguous business reality.
            </p>
</div>
<div class="mt-8 pt-4 border-t border-pure-white/10 flex items-center gap-2 text-technical-gray font-label-sm text-label-sm uppercase">
<span class="text-eccentric-blue">•</span>
<span>Cognitive Clarity</span>
</div>
</div>
<!-- Culture 3 -->
<div class="bg-inverse-surface p-8 flex flex-col justify-between relative overflow-hidden">
<div class="absolute -right-4 -bottom-4 font-display-lg text-display-lg text-pure-white/5 select-none pointer-events-none">
            03
          </div>
<div class="flex flex-col gap-6 z-10">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-eccentric-blue">TONE DIRECTIVE // C</span>
<h3 class="font-headline-md text-headline-md uppercase text-pure-white leading-snug">
              Premium but approachable.
            </h3>
<p class="font-body-md text-body-md text-secondary-fixed-dim">
              We deliver enterprise quality without enterprise friction. Institutional tier durability delivered with startup velocity and agility.
            </p>
</div>
<div class="mt-8 pt-4 border-t border-pure-white/10 flex items-center gap-2 text-technical-gray font-label-sm text-label-sm uppercase">
<span class="text-eccentric-blue">•</span>
<span>Zero Bureaucracy</span>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 05: GLOBAL INFRASTRUCTURE & 24/7 OPERATIONS MAP -->
<section class="w-full bg-pure-white py-20 lg:py-28">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 flex flex-col gap-12">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-deep-black/10 pb-6">
<div>
<span class="font-label-sm text-label-sm uppercase tracking-widest text-eccentric-blue">ACTIVE OPERATIONS MATRIX</span>
<h2 class="font-headline-lg text-headline-lg uppercase text-deep-black mt-2">Continuous Multi-Zone Coverage</h2>
</div>
<div class="flex items-center gap-4">
<div class="flex items-center gap-2 bg-gray-subtle px-3 py-1.5 font-label-sm text-label-sm uppercase">
<span class="w-2 h-2 rounded-full bg-eccentric-blue"></span>
<span>ALL HUBS OPERATIONAL</span>
</div>
</div>
</div>
<!-- Timezone Status Bento Matrix -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
<!-- Region Americas -->
<div class="bg-gray-subtle p-6 flex flex-col gap-6">
<div class="flex items-center justify-between border-b border-deep-black/10 pb-3">
<span class="font-label-md text-label-md uppercase text-deep-black font-medium">Americas Sector (UTC-5 / UTC-8)</span>
<span class="text-eccentric-blue font-label-sm text-label-sm uppercase">ONLINE</span>
</div>
<div class="flex flex-col gap-2 font-body-sm text-body-sm text-secondary">
<div class="flex justify-between">
<span>Primary Nodes:</span>
<span class="text-deep-black">New York · Austin · Toronto</span>
</div>
<div class="flex justify-between">
<span>Active Shifts:</span>
<span class="text-deep-black">08:00 — 18:00 EST</span>
</div>
<div class="flex justify-between">
<span>Incident Response:</span>
<span class="text-eccentric-blue">&lt; 4 Minutes</span>
</div>
</div>
<div class="h-1 bg-gray-border overflow-hidden">
<div class="h-full bg-eccentric-blue w-full"></div>
</div>
</div>
<!-- Region EMEA -->
<div class="bg-gray-subtle p-6 flex flex-col gap-6">
<div class="flex items-center justify-between border-b border-deep-black/10 pb-3">
<span class="font-label-md text-label-md uppercase text-deep-black font-medium">EMEA Sector (UTC+0 / UTC+2)</span>
<span class="text-eccentric-blue font-label-sm text-label-sm uppercase">ONLINE</span>
</div>
<div class="flex flex-col gap-2 font-body-sm text-body-sm text-secondary">
<div class="flex justify-between">
<span>Primary Nodes:</span>
<span class="text-deep-black">London · Frankfurt · Dubai</span>
</div>
<div class="flex justify-between">
<span>Active Shifts:</span>
<span class="text-deep-black">08:00 — 18:00 GMT</span>
</div>
<div class="flex justify-between">
<span>Incident Response:</span>
<span class="text-eccentric-blue">&lt; 3 Minutes</span>
</div>
</div>
<div class="h-1 bg-gray-border overflow-hidden">
<div class="h-full bg-eccentric-blue w-full"></div>
</div>
</div>
<!-- Region APAC -->
<div class="bg-gray-subtle p-6 flex flex-col gap-6">
<div class="flex items-center justify-between border-b border-deep-black/10 pb-3">
<span class="font-label-md text-label-md uppercase text-deep-black font-medium">APAC Sector (UTC+8 / UTC+10)</span>
<span class="text-eccentric-blue font-label-sm text-label-sm uppercase">ONLINE</span>
</div>
<div class="flex flex-col gap-2 font-body-sm text-body-sm text-secondary">
<div class="flex justify-between">
<span>Primary Nodes:</span>
<span class="text-deep-black">Singapore · Tokyo · Sydney</span>
</div>
<div class="flex justify-between">
<span>Active Shifts:</span>
<span class="text-deep-black">08:00 — 18:00 SGT</span>
</div>
<div class="flex justify-between">
<span>Incident Response:</span>
<span class="text-eccentric-blue">&lt; 5 Minutes</span>
</div>
</div>
<div class="h-1 bg-gray-border overflow-hidden">
<div class="h-full bg-eccentric-blue w-full"></div>
</div>
</div>
</div>
<!-- Compliance & Governance Badges -->
<div class="bg-surface-container-low p-8 flex flex-col lg:flex-row items-center justify-between gap-6">
<div class="flex items-center gap-4">
<svg class="size-[30px] shrink-0 text-eccentric-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="M12 2l2.6 2 3.2-.4.9 3.1 2.9 1.5-1.2 3 1.2 3-2.9 1.5-.9 3.1-3.2-.4L12 22l-2.6-2-3.2.4-.9-3.1-2.9-1.5 1.2-3-1.2-3 2.9-1.5.9-3.1 3.2.4zM8.5 12l2.5 2.5 4.5-5"/></svg>
<div>
<div class="font-headline-sm text-headline-sm uppercase text-deep-black">Security, Code Audit &amp; Governance</div>
<div class="font-body-sm text-body-sm text-technical-gray">Continuous automated pipeline verification and deterministic static code analysis.</div>
</div>
</div>
<div class="flex flex-wrap items-center gap-3">
<div class="bg-pure-white px-4 py-2 font-label-sm text-label-sm uppercase text-deep-black shadow-sm">
            SOC2 TYPE II COMPLIANT
          </div>
<div class="bg-pure-white px-4 py-2 font-label-sm text-label-sm uppercase text-deep-black shadow-sm">
            HIPAA COMPATIBLE
          </div>
<div class="bg-pure-white px-4 py-2 font-label-sm text-label-sm uppercase text-deep-black shadow-sm">
            GDPR ENFORCED
          </div>
<div class="bg-eccentric-blue px-4 py-2 font-label-sm text-label-sm uppercase text-pure-white shadow-sm">
            ISO/IEC 27001
          </div>
</div>
</div>
</div>
</section>
<!-- SECTION 06: ENGINEERING PHILOSOPHY CALLOUT / CTA -->
<section class="w-full bg-gray-subtle py-20 lg:py-28">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
<div class="bg-deep-black text-pure-white p-10 lg:p-16 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-10">
<div class="flex flex-col gap-4 max-w-2xl">
<div class="flex items-center gap-2">
<span class="w-2 h-2 bg-eccentric-blue"></span>
<span class="font-label-sm text-label-sm uppercase tracking-widest text-technical-gray">LEADERSHIP &amp; ENGINEERING CALL</span>
</div>
<h2 class="font-headline-lg text-headline-lg uppercase text-pure-white">
            Engineering Realities, Not Projections.
          </h2>
<p class="font-body-md text-body-md text-secondary-fixed-dim leading-relaxed">
            Whether you are transforming an enterprise healthcare workflow, scaling a property management portal, or deploying autonomous guest agents in hospitality — we construct deterministic systems that simply run.
          </p>
</div>
<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 shrink-0 w-full lg:w-auto">
<a class="inline-flex items-center justify-center bg-eccentric-blue text-pure-white px-8 py-4 font-label-md text-label-md uppercase tracking-wider hover:bg-pure-white hover:text-deep-black transition-colors" href="{{ route('contact') }}">
            Initiate Consultation
          </a>
<a class="inline-flex items-center justify-center bg-transparent border border-pure-white/20 text-pure-white px-8 py-4 font-label-md text-label-md uppercase tracking-wider hover:bg-pure-white/10 transition-colors" href="{{ route('work') }}">
            Inspect Deployments
          </a>
</div>
</div>
</div>
</section>
</div>
--}}
@endsection
