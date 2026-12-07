@extends('layouts.site')

@section('title', 'Compiling Logics — Where Logic & AI Power Modern Business')
{{-- Use the landing page design's footer on this page (the header stays the site-wide one). --}}
@section('landing-chrome', 'true')
@section('description', 'Where logic and AI power modern business: end-to-end AI automation, web and mobile systems for healthcare, real estate and hospitality.')

@php
    $versionedAsset = fn (string $path): string => asset($path).'?v='.(is_file(public_path($path)) ? filemtime(public_path($path)) : 0);

    $heroBento = [
        ['label' => 'AI Mesh', 'value' => 'AI-First', 'text' => 'Autonomous RAG & triage', 'icon' => 'account_tree', 'blueIcon' => true, 'blueValue' => false],
        ['label' => 'Deployed', 'value' => '14+', 'text' => 'Production platforms', 'icon' => 'deployed_code', 'blueIcon' => false, 'blueValue' => false],
        ['label' => 'Clients', 'value' => '6+', 'text' => 'Countries served', 'icon' => 'verified_user', 'blueIcon' => true, 'blueValue' => true],
        ['label' => 'Coverage', 'value' => '24/7', 'text' => 'Global engineering desk', 'icon' => 'public', 'blueIcon' => false, 'blueValue' => false],
    ];

    $trustedBy = [
        ['name' => 'Best Local Law', 'icon' => 'gavel'],
        ['name' => 'JollyWitMe', 'icon' => 'event'],
        ['name' => 'DropPR.ai', 'icon' => 'campaign'],
        ['name' => 'ForCoach', 'icon' => 'fitness'],
        ['name' => 'PDF Tools', 'icon' => 'picture_as_pdf'],
        ['name' => 'Kids Health Club', 'icon' => 'child_care'],
    ];

    $services = [
        ['tag' => '01 // AI & Automation', 'title' => 'AI Development & Agent Automation', 'text' => 'Autonomous AI agents, RAG knowledge pipelines, and 24/7 workflow automation engineered to eliminate repetitive intake, scheduling, and support bottlenecks.', 'stack' => ['OpenAI', 'LangChain', 'Python', 'n8n'], 'icon' => 'smart_toy', 'url' => route('services').'#ai-automation'],
        ['tag' => '02 // Web Platforms', 'title' => 'Web Application Development', 'text' => 'Scalable SaaS platforms, operations dashboards, and custom enterprise portals built with clean architecture and high-availability APIs.', 'stack' => ['Next.js', 'Laravel', 'Node.js', 'PostgreSQL'], 'icon' => 'terminal', 'url' => route('services').'#web-platforms'],
        ['tag' => '03 // Mobile Apps', 'title' => 'Mobile App Development', 'text' => 'Cross-platform iOS and Android applications engineered from a unified codebase for fast offline-ready performance and real-time sync.', 'stack' => ['Flutter', 'React Native', 'Firebase'], 'icon' => 'smartphone', 'url' => route('services').'#mobile-apps'],
        ['tag' => '04 // Cloud & DevOps', 'title' => 'DevOps & Cloud Infrastructure', 'text' => 'AWS cloud architecture, containerized deployments, CI/CD pipelines, infrastructure monitoring, and secure high-availability operations.', 'stack' => ['AWS', 'Docker', 'Kubernetes', 'CI/CD'], 'icon' => 'cloud', 'url' => route('services').'#devops-cloud'],
        ['tag' => '05 // Product Design', 'title' => 'UI/UX Design Systems', 'text' => 'International-standard interfaces, WCAG-compliant design systems, interactive prototypes, and conversion-focused user journeys.', 'stack' => ['Figma', 'Design Tokens', 'WCAG AA/AAA'], 'icon' => 'architecture', 'url' => route('services').'#ui-ux'],
    ];

    $capabilities = [
        ['label' => 'AI Agents & RAG', 'icon' => 'smart_toy'],
        ['label' => 'Workflow Automation', 'icon' => 'account_tree'],
        ['label' => 'Next.js · Laravel · Python', 'icon' => 'code'],
        ['label' => 'Flutter & React Native', 'icon' => 'devices'],
        ['label' => '24/7 Support', 'icon' => 'verified_user'],
    ];

    $trackRecord = [
        ['value' => '14+', 'label' => 'Live Builds', 'icon' => 'deployed_code', 'blue' => false],
        ['value' => '5', 'label' => 'Service Pillars', 'icon' => 'layers', 'blue' => false],
        ['value' => '6+', 'label' => 'Countries Served', 'icon' => 'public', 'blue' => false],
        ['value' => '24/7', 'label' => 'Reachable Support', 'icon' => 'support_agent', 'blue' => true],
    ];

    $steps = [
        ['step' => 'Step 01', 'title' => 'Discovery', 'text' => 'Map bottlenecks, KPIs, and technical scope.', 'icon' => 'search_insights', 'style' => 'plain'],
        ['step' => 'Step 02', 'title' => 'System UX', 'text' => 'System schema, wireframes, and interactive UI.', 'icon' => 'design_services', 'style' => 'plain'],
        ['step' => 'Step 03', 'title' => 'Build & AI Mesh', 'text' => 'Full-stack sprints, APIs, and agent orchestration.', 'icon' => 'code_blocks', 'style' => 'blue'],
        ['step' => 'Step 04', 'title' => '24/7 Launch', 'text' => 'Zero-downtime deploy, telemetry, and support.', 'icon' => 'rocket_launch', 'style' => 'dark'],
    ];

    $portfolio = [
        ['category' => 'Healthcare', 'name' => 'Kids Health Club', 'text' => 'An Australian paediatric healthcare directory with live Google Maps integration, helping parents find and book specialists, GPs and telehealth providers.', 'stack' => 'Healthcare · Paediatrics · Directory', 'pdf' => 'kids-health-club.pdf', 'url' => 'https://kidshealthhub.com.au'],
        ['category' => 'Hospitality', 'name' => 'Otelogia', 'text' => 'A hospitality and short-term rental discovery platform blending hotel listings with curated real-estate investment opportunities in one searchable portal.', 'stack' => 'Hospitality · Real Estate · Booking', 'pdf' => 'otelogia.pdf', 'url' => 'https://ottelogia.com'],
        ['category' => 'AI Automation', 'name' => 'DropPR.ai', 'text' => 'An AI-powered PR automation platform that turns a video, voice note or photo into a publication-ready press release, then distributes it to 1,500+ sites.', 'stack' => 'AI · PR Automation · Media', 'pdf' => 'droppr-ai.pdf', 'url' => 'https://droppr.ai'],
        ['category' => 'SaaS', 'name' => 'ForCoach', 'text' => 'An operating system for instructors teaching across multiple studios: it tracks classes, calculates earnings automatically and generates professional invoices.', 'stack' => 'SaaS · Scheduling · Invoicing', 'pdf' => 'forcoach.pdf', 'url' => 'https://forcoach.io'],
    ];

    $portfolio = array_map(fn (array $project): array => [
        ...$project,
        'pdf_url' => is_file(public_path('case-studies/'.$project['pdf'])) ? $versionedAsset('case-studies/'.$project['pdf']) : null,
    ], $portfolio);

    $technologies = [
        ['name' => 'Next.js', 'icon' => 'code'], ['name' => 'Python', 'icon' => 'terminal'], ['name' => 'Laravel', 'icon' => 'layers'],
        ['name' => 'Flutter', 'icon' => 'smartphone'], ['name' => 'PostgreSQL', 'icon' => 'database'], ['name' => 'OpenAI / RAG', 'icon' => 'smart_toy', 'blue' => true],
        ['name' => 'AWS', 'icon' => 'cloud'], ['name' => 'Docker', 'icon' => 'deployed_code'], ['name' => 'React Native', 'icon' => 'devices'],
        ['name' => 'Node.js', 'icon' => 'dns'], ['name' => 'Firebase', 'icon' => 'bolt'], ['name' => 'Figma', 'icon' => 'design_services'],
    ];

    $featuredReview = ['name' => 'Lou', 'country' => 'USA', 'quote' => 'Hira is one of the strongest freelancers I’ve worked with. She moves quickly, understands the objective without over-explanation, and consistently delivers high-quality work. Communication is clear, timelines are met, and she steps up when things get complex. She also improves what you ask for, not just executes it. Most importantly, she’s reliable. When she commits to something, it gets done.'];

    $allReviews = [
        $featuredReview,
        ['name' => 'Amanda', 'country' => 'Australia', 'quote' => 'Hira and her team were wonderful to work with and the project was completed to my (fairly exacting!) standards on time with no issues whatsoever. I recommend Hira without reservation.'],
        ['name' => 'Eduardo', 'country' => 'USA', 'quote' => 'Hira is a top performer. Exceptional programmer with sharp problem-solving skills and clean, efficient code. A true asset to any dev team, highly recommended! She has great communication skills and solves issues promptly. Would definitely hire her again!'],
    ];

    $faqs = [
        ['question' => 'What technologies do you specialize in?', 'answer' => 'We build with Next.js, Laravel, Python, Node.js, Flutter, and React Native. For AI automation, we deploy production OpenAI, Anthropic, and LangChain RAG pipelines.'],
        ['question' => 'How long does a typical project take?', 'answer' => 'Focused AI agent workflows ship in 3–4 weeks. Full-scale web or mobile platforms launch in 6–12 weeks with weekly milestone demos.'],
        ['question' => 'Do you provide 24/7 post-launch support?', 'answer' => 'Yes. 24/7 reliability is a core promise — we monitor uptime, automated alerts, and security patches across every client timezone.'],
        ['question' => 'Do you sign NDAs and ensure data security?', 'answer' => 'Always. Mutual NDAs are executed prior to discovery, and all healthcare or financial data pipelines follow strict encryption and access-control standards.'],
    ];

    $contactPoints = [
        ['label' => 'Global Operations', 'value' => '24/7 Coverage Across US, EU & APAC', 'icon' => 'public'],
        ['label' => 'Email Us', 'value' => 'info@compilinglogics.com', 'icon' => 'mail', 'url' => 'mailto:info@compilinglogics.com'],
        ['label' => 'Response Time', 'value' => 'Within One Business Day', 'icon' => 'schedule'],
    ];

    $serviceOptions = ['AI Agents & Automation', 'Web Application', 'Mobile App', 'DevOps & Cloud', 'UI/UX Design System'];

    $primaryButton = 'inline-flex items-center justify-center gap-2 rounded bg-eccentric-blue px-6 py-3 text-white transition-colors duration-[120ms] ease-out hover:bg-[#002388] focus-visible:ring-2 focus-visible:ring-eccentric-blue focus-visible:ring-offset-2 focus-visible:outline-none';
    $field = 'w-full rounded border border-[#D5D8E4] bg-white px-4 py-2.5 text-[14px] leading-[21px] text-black placeholder:text-[#747688] focus:border-eccentric-blue focus:ring-1 focus:ring-eccentric-blue focus:outline-none';
@endphp

@section('content')
    <div class="font-electrolize text-black">
        {{-- ============ HERO (video background + logic strip + bento) ============ --}}
        <section id="home" class="relative overflow-hidden border-b border-[#2B2F40] bg-black text-white" aria-labelledby="home-heading">
            {{-- site.js starts the clip after page load (smaller file on phones) so the poster paints first. --}}
            <video class="absolute inset-0 size-full object-cover object-center" poster="{{ asset('images/home/hero-poster.webp') }}" data-src="{{ asset('videos/home/hero.mp4') }}" data-src-mobile="{{ asset('videos/home/hero-mobile.mp4') }}" muted loop playsinline preload="none" aria-hidden="true" data-hero-video></video>
            <audio src="{{ asset('audio/home.mp3') }}" autoplay loop preload="auto" data-home-audio></audio>
            <div @class([
                'pointer-events-none absolute inset-0',
                'bg-linear-to-b from-black/75 via-[#001A52]/75 to-black/85' => request()->routeIs('home') || request()->routeIs('home3'),
                'bg-linear-to-b from-black/70 via-black/55 to-black/70' => request()->routeIs('home2'),
                'bg-linear-to-b from-black/45 via-black/25 to-black/45' => ! request()->routeIs('home') && ! request()->routeIs('home2') && ! request()->routeIs('home3'),
            ]) aria-hidden="true"></div>
            @if (request()->routeIs('home') || request()->routeIs('home3'))
                <div class="pointer-events-none absolute inset-0 bg-eccentric-blue/12 mix-blend-multiply" aria-hidden="true"></div>
            @endif

            <div class="relative z-10 mx-auto flex max-w-7xl flex-col gap-8 px-6 pt-16 pb-8">
                <div class="mx-auto flex max-w-3xl flex-col items-center gap-4 text-center">
                    <div class="inline-flex items-center gap-2 rounded-[2px] border border-eccentric-blue bg-black/60 px-3 py-1.5">
                        <span class="inline-block size-2 bg-eccentric-blue" aria-hidden="true"></span>
                        <span class="lp-label-sm text-[#DDE1FF]">AI Agents · Logic Systems · 24/7 Ops</span>
                    </div>

                    <h1 id="home-heading" class="lp-display text-balance">Where <span class="text-[#DDE1FF]">Logic &amp; AI</span> Power Modern Business</h1>

                    <p class="lp-body-lg max-w-prose text-pretty">End-to-end digital transformation — from intelligent automation to enterprise web and mobile systems — built with zero friction across healthcare, real estate, and hospitality.</p>

                    <div class="flex flex-wrap items-center justify-center gap-4 pt-1">
                        <a href="#contact" class="{{ $primaryButton }} lp-label-lg focus-visible:ring-white focus-visible:ring-offset-black">Start a Project</a>
                        <a href="#process" class="lp-label-lg inline-flex items-center justify-center gap-2 rounded border border-white bg-black/55 px-6 py-3 transition-colors duration-[120ms] hover:bg-[#181B26]/75">See Delivery Flowchart</a>
                        <button type="button" class="inline-flex size-12 items-center justify-center rounded border border-white bg-black/55 text-white transition-colors duration-[120ms] hover:bg-[#181B26]/75 focus-visible:ring-2 focus-visible:ring-white" aria-label="Play background music" aria-pressed="false" title="Play background music" data-home-audio-toggle>
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true" data-home-audio-icon>volume_off</span>
                        </button>
                    </div>
                </div>

                {{-- Open band so the video's lab scene stays visible behind the copy. --}}
                <div class="hidden min-h-[160px] lg:block" aria-hidden="true"></div>

                <div class="mx-auto flex w-full max-w-4xl flex-wrap items-center justify-between gap-4 rounded border border-eccentric-blue bg-black/45 px-6 py-4">
                    @foreach ([['If', 'Manual Ops Bottleneck', 'solid'], ['Compile', 'AI Agent + API Mesh', 'outline'], ['Output', '24/7 Autonomous Scale', 'solid']] as [$gate, $label, $style])
                        <div class="flex items-center gap-2">
                            <span @class(['lp-label-sm rounded-[2px] px-2 py-0.5', 'bg-eccentric-blue' => $style === 'solid', 'border border-eccentric-blue bg-black/70 text-[#DDE1FF]' => $style === 'outline'])>{{ $gate }}</span>
                            <span class="lp-label-md">{{ $label }}</span>
                        </div>
                        @unless ($loop->last)
                            <svg class="hidden h-4 w-8 sm:block" viewBox="0 0 36 16" fill="none" aria-hidden="true"><line x1="0" y1="8" x2="28" y2="8" stroke="#0049FD" stroke-width="2"/><polygon points="28,4 35,8 28,12" fill="#0049FD"/></svg>
                        @endunless
                    @endforeach
                </div>

                <dl class="grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($heroBento as $tile)
                        <div @class(['flex flex-col justify-between gap-2 rounded bg-black/45 p-6', 'border border-eccentric-blue' => $loop->first, 'border border-[#2B2F40]' => ! $loop->first])>
                            <div class="flex items-center justify-between">
                                <dt @class(['lp-label-sm', 'text-[#DDE1FF]' => $loop->first])>{{ $tile['label'] }}</dt>
                                <x-landing-icon :name="$tile['icon']" :class="Arr::toCssClasses(['size-5 shrink-0', 'text-[#DDE1FF]' => $tile['blueIcon']])" />
                            </div>
                            <dd @class(['lp-headline-md tabular-nums', 'text-[#DDE1FF]' => $tile['blueValue']])>{{ $tile['value'] }}</dd>
                            <dd class="lp-body">{{ $tile['text'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>

        {{-- ============ TRUSTED BY ============ --}}
        <section class="border-b border-[#D5D8E4] bg-[#F8F9FC] py-8" aria-label="Projects we have delivered">
            <div class="mx-auto flex max-w-7xl flex-col gap-6 px-6">
                <p class="lp-label-sm text-center text-[#454651]">Trusted by teams worldwide</p>
                <ul class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-6">
                    @foreach ($trustedBy as $client)
                        <li class="flex items-center justify-center gap-2 rounded border border-[#D5D8E4] bg-white p-4">
                            <x-landing-icon :name="$client['icon']" class="size-[18px] shrink-0" />
                            <span class="lp-label-md">{{ $client['name'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ============ SERVICES ============ --}}
        <section id="services" class="scroll-mt-6 border-b border-[#D5D8E4] py-20" aria-labelledby="home-services-heading">
            <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6">
                <div class="grid grid-cols-1 items-end gap-6 lg:grid-cols-12">
                    <div class="flex flex-col gap-2 lg:col-span-7">
                        <span class="lp-label-sm text-eccentric-blue">Our Services</span>
                        <h2 id="home-services-heading" class="lp-headline-lg text-balance">Services Built to <span class="text-eccentric-blue">Scale</span> Your Business</h2>
                    </div>
                    <p class="lp-body text-[#454651] lg:col-span-5 lg:text-right">AI agents to full-stack platforms — one engineering team, end-to-end delivery.</p>
                </div>

                <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2">
                    @foreach ($services as $service)
                        <a href="{{ $service['url'] }}" class="flex h-full flex-col justify-between gap-6 rounded border border-[#D5D8E4] bg-white p-8 transition-colors duration-[120ms] hover:border-eccentric-blue">
                            <div class="flex flex-col gap-4">
                                <div class="flex items-start justify-between gap-4">
                                    <span class="flex size-12 items-center justify-center rounded-[2px] border border-[#C7D6FF] bg-[#EDF1FF] text-eccentric-blue"><x-landing-icon :name="$service['icon']" class="size-6 shrink-0" /></span>
                                    <span class="lp-label-sm text-[#454651]">{{ $service['tag'] }}</span>
                                </div>
                                <h3 class="lp-headline-md">{{ $service['title'] }}</h3>
                                <p class="lp-body text-[#454651]">{{ $service['text'] }}</p>
                            </div>
                            <ul class="flex flex-wrap gap-2 border-t border-[#D5D8E4] pt-4">
                                @foreach ($service['stack'] as $technology)
                                    <li class="lp-label-md inline-flex items-center rounded-[2px] border border-[#D5D8E4] bg-[#F1F3F9] px-2.5 py-1 text-[#454651]">{{ $technology }}</li>
                                @endforeach
                            </ul>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ CAPABILITY STRIP ============ --}}
        <section class="border-b border-[#2B2F40] bg-black py-6 text-white" aria-label="Capabilities">
            <ul class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-6 px-6">
                @foreach ($capabilities as $capability)
                    <li class="flex items-center gap-2"><span class="text-[#DDE1FF]"><x-landing-icon :name="$capability['icon']" class="size-[18px] shrink-0" /></span><span class="lp-label-md">{{ $capability['label'] }}</span></li>
                @endforeach
            </ul>
        </section>

        {{-- ============ WHY COMPILING LOGICS ============ --}}
        <section id="about" class="scroll-mt-6 border-b border-[#D5D8E4] py-20" aria-labelledby="home-about-heading">
            <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-8 px-6 lg:grid-cols-12">
                <div class="flex flex-col gap-6 lg:col-span-6">
                    <span class="lp-label-sm text-eccentric-blue">Why Compiling Logics</span>
                    <h2 id="home-about-heading" class="lp-headline-lg text-balance">We Build Products That <span class="text-eccentric-blue">Automate &amp; Grow</span> Your Business</h2>
                    <p class="lp-body-lg text-pretty text-[#454651]">We free business owners from outdated systems and manual processes by delivering 24/7 accessible digital solutions — giving growing organizations the automation usually reserved for industry giants.</p>

                    <dl class="grid grid-cols-3 gap-4 border-y border-[#D5D8E4] py-4">
                        @foreach ([['14+', 'Projects', false], ['6+', 'Countries', true], ['24/7', 'Global Desk', false]] as [$value, $label, $isBlue])
                            <div class="flex flex-col-reverse gap-1">
                                <dt class="lp-label-md text-[#454651]">{{ $label }}</dt>
                                <dd @class(['lp-headline-md', 'tabular-nums', 'text-eccentric-blue' => $isBlue])>{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>

                    <ul class="flex flex-col gap-4">
                        @foreach ([['Engineered Precision, Not Guessed', 'Every deliverable is architected with clean schemas, automated tests, and documented APIs.'], ['End-to-End Lifecycle Ownership', 'From discovery wireframes to production deployment and 24/7 post-launch monitoring.']] as [$title, $text])
                            <li class="flex items-start gap-4">
                                <span class="mt-0.5 text-eccentric-blue"><x-landing-icon name="check_box" class="size-5 shrink-0" /></span>
                                <div class="flex flex-col gap-1">
                                    <h3 class="lp-title">{{ $title }}</h3>
                                    <p class="lp-body text-pretty text-[#454651]">{{ $text }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('about') }}" class="{{ $primaryButton }} lp-label-lg">About Compiling Logics</a>
                        <a href="{{ route('contact') }}" class="lp-label-lg inline-flex items-center justify-center gap-2 rounded border border-black bg-white px-6 py-3 transition-colors duration-[120ms] hover:bg-[#F1F3F9]">Book a Call</a>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative rounded border border-[#D5D8E4] bg-[#F8F9FC] p-2">
                        <div class="relative overflow-hidden rounded-[2px]">
                            <img src="{{ asset('images/home/why-compiling-logics.jpg') }}" alt="Compiling Logics mobile and desktop analytics build" width="1200" height="675" loading="lazy" class="h-96 w-full object-cover">
                            <div class="pointer-events-none absolute inset-0 bg-linear-to-b from-black/55 via-[#001A52]/55 to-black/70" aria-hidden="true"></div>
                        </div>
                        <div class="mt-2 flex items-center justify-between rounded-[2px] border border-[#D5D8E4] bg-white p-4">
                            <div class="flex items-center gap-2"><span class="inline-block size-2 bg-eccentric-blue"></span><span class="lp-label-md">Continuous Delivery Pipeline</span></div>
                            <span class="lp-label-md text-eccentric-blue tabular-nums">100% Transparent</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ============ TRACK RECORD ============ --}}
        <section class="border-b border-[#D5D8E4] bg-[#F8F9FC] py-12" aria-labelledby="home-track-heading">
            <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6">
                <div class="flex flex-col gap-1 text-center">
                    <span class="lp-label-sm text-eccentric-blue">Track Record</span>
                    <h2 id="home-track-heading" class="lp-headline-lg">Delivering Measurable <span class="text-eccentric-blue">Excellence</span></h2>
                </div>
                <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($trackRecord as $record)
                        <div class="flex flex-col items-center gap-2 rounded border border-[#D5D8E4] bg-white p-6 text-center">
                            <span class="text-eccentric-blue"><x-landing-icon :name="$record['icon']" class="size-6 shrink-0" /></span>
                            <dd @class(['lp-headline-lg-fixed', 'tabular-nums', 'text-eccentric-blue' => $record['blue']])>{{ $record['value'] }}</dd>
                            <dt class="lp-body text-[#454651]">{{ $record['label'] }}</dt>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>

        {{-- ============ PROCESS ============ --}}
        <section id="process" class="modular-grid-bg scroll-mt-6 border-b border-[#D5D8E4] py-20" aria-labelledby="home-process-heading">
            <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6">
                <div class="grid grid-cols-1 items-end gap-6 lg:grid-cols-12">
                    <div class="flex flex-col gap-2 lg:col-span-7">
                        <span class="lp-label-sm text-eccentric-blue">Delivery Flowchart</span>
                        <h2 id="home-process-heading" class="lp-headline-lg text-balance">How We Build From <span class="text-eccentric-blue">Idea to Launch</span></h2>
                    </div>
                    <p class="lp-body text-[#454651] lg:col-span-5">A 4-stage engineering flowchart with QA gates and continuous client sign-off.</p>
                </div>

                <div class="flex flex-col gap-6 rounded border border-[#D5D8E4] bg-white p-6 sm:p-8">
                    <ol class="grid grid-cols-1 items-stretch gap-4 lg:grid-cols-[1fr_auto_1fr_auto_1fr_auto_1fr]">
                        @foreach ($steps as $step)
                            <li @class([
                                'flex flex-col justify-between gap-2 rounded p-4',
                                'border border-black bg-[#F8F9FC]' => $step['style'] === 'plain',
                                'border-2 border-eccentric-blue bg-[#EDF1FF]' => $step['style'] === 'blue',
                                'border border-black bg-black text-white' => $step['style'] === 'dark',
                            ])>
                                <div class="flex items-center justify-between">
                                    <span @class(['lp-label-sm', 'tabular-nums', 'text-eccentric-blue' => $step['style'] !== 'dark', 'text-[#DDE1FF]' => $step['style'] === 'dark'])>{{ $step['step'] }}</span>
                                    <span @class(['text-eccentric-blue' => $step['style'] === 'blue'])><x-landing-icon :name="$step['icon']" class="size-5 shrink-0" /></span>
                                </div>
                                <h3 class="lp-title">{{ $step['title'] }}</h3>
                                <p @class(['lp-body', 'text-[#454651]' => $step['style'] !== 'dark', 'text-[#B8BCCB]' => $step['style'] === 'dark'])>{{ $step['text'] }}</p>
                            </li>
                            @unless ($loop->last)
                                <li class="hidden items-center justify-center lg:flex" aria-hidden="true">
                                    <svg class="h-6 w-14" viewBox="0 0 60 24" fill="none"><line x1="0" y1="12" x2="48" y2="12" stroke="#0049FD" stroke-width="2"/><polygon points="48,7 58,12 48,17" fill="#0049FD"/></svg>
                                </li>
                            @endunless
                        @endforeach
                    </ol>

                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-[2px] border border-[#D5D8E4] bg-[#F1F3F9] p-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-eccentric-blue"><x-landing-icon name="sync" class="size-[18px] shrink-0" /></span>
                            <span class="lp-label-md">Continuous QA Gate:</span>
                            <span class="lp-body text-[#454651]">Regression tests &amp; regular stakeholder demos before every production release.</span>
                        </div>
                        <a href="#contact" class="lp-label-md inline-flex items-center gap-1 text-eccentric-blue hover:underline">Request Roadmap <x-landing-icon name="arrow_forward" class="size-4 shrink-0" /></a>
                    </div>
                </div>
            </div>
        </section>

        {{-- ============ PORTFOLIO ============ --}}
        <section id="portfolio" class="scroll-mt-6 border-b border-[#D5D8E4] py-20" aria-labelledby="home-portfolio-heading">
            <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6">
                <div class="flex flex-col gap-1 text-center">
                    <span class="lp-label-sm text-eccentric-blue">Our Portfolio</span>
                    <h2 id="home-portfolio-heading" class="lp-headline-lg">Projects We've <span class="text-eccentric-blue">Successfully Delivered</span></h2>
                </div>

                <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-4">
                    @foreach ($portfolio as $project)
                        <article class="flex h-full flex-col justify-between gap-4 rounded border border-[#D5D8E4] bg-white p-6 transition-colors duration-[120ms] hover:border-eccentric-blue">
                            <div class="flex flex-col gap-2">
                                <span class="lp-label-sm text-eccentric-blue">{{ $project['category'] }}</span>
                                <h3 class="lp-title">{{ $project['name'] }}</h3>
                                <p class="lp-body text-[#454651]">{{ $project['text'] }}</p>
                            </div>
                            <footer class="flex flex-col gap-2 border-t border-[#D5D8E4] pt-4">
                                <span class="lp-label-md text-[#454651]">{{ $project['stack'] }}</span>
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                                    @if ($project['pdf_url'])
                                        <button type="button" class="lp-label-md inline-flex cursor-pointer items-center gap-1 text-eccentric-blue hover:underline" data-case-study-trigger data-project-name="{{ $project['name'] }}" data-pdf-url="{{ $project['pdf_url'] }}">View Case Study <x-landing-icon name="arrow_forward" class="size-4 shrink-0" /></button>
                                    @endif
                                    <a href="{{ $project['url'] }}" target="_blank" rel="noopener" class="lp-label-md inline-flex items-center gap-1 text-black hover:text-eccentric-blue">Visit Web <x-landing-icon name="arrow_outward" class="size-4 shrink-0" /></a>
                                </div>
                            </footer>
                        </article>
                    @endforeach
                </div>

                <div class="text-center">
                    <a href="{{ route('work') }}" class="lp-label-lg inline-flex items-center justify-center gap-2 rounded border border-black bg-white px-6 py-3 transition-colors duration-[120ms] hover:bg-[#F1F3F9]">See All Projects <x-landing-icon name="arrow_forward" class="size-[18px] shrink-0" /></a>
                </div>
            </div>
        </section>

        <x-case-study-modal />

        {{-- ============ TECH STACK ============ --}}
        <section class="border-b border-[#D5D8E4] bg-[#F8F9FC] py-12" aria-labelledby="home-stack-heading">
            <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6">
                <div class="flex flex-col gap-1 text-center">
                    <span class="lp-label-sm text-eccentric-blue">Tech Stack</span>
                    <h2 id="home-stack-heading" class="lp-headline-lg">Technologies We <span class="text-eccentric-blue">Work With</span></h2>
                </div>
                <ul class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                    @foreach ($technologies as $technology)
                        <li class="flex flex-col items-center gap-1 rounded border border-[#D5D8E4] bg-white p-4">
                            <span @class(['text-eccentric-blue' => $technology['blue'] ?? false])><x-landing-icon :name="$technology['icon']" class="size-6 shrink-0" /></span>
                            <span class="lp-label-lg">{{ $technology['name'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ============ TESTIMONIALS ============ --}}
        <section class="border-b border-[#D5D8E4] py-20" aria-labelledby="home-testimonials-heading">
            <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <span class="lp-label-sm text-eccentric-blue">Client Testimonials</span>
                        <h2 id="home-testimonials-heading" class="lp-headline-lg">What Our <span class="text-eccentric-blue">Clients Say</span></h2>
                    </div>
                    <div class="flex items-center gap-3">
                        <button type="button" class="inline-flex size-11 cursor-pointer items-center justify-center rounded border border-[#D5D8E4] bg-white transition-colors duration-[120ms] hover:border-eccentric-blue hover:text-eccentric-blue" data-review-prev aria-label="Previous review"><x-landing-icon name="arrow_forward" class="size-[18px] shrink-0 rotate-180" /></button>
                        <button type="button" class="inline-flex size-11 cursor-pointer items-center justify-center rounded border border-[#D5D8E4] bg-white transition-colors duration-[120ms] hover:border-eccentric-blue hover:text-eccentric-blue" data-review-next aria-label="Next review"><x-landing-icon name="arrow_forward" class="size-[18px] shrink-0" /></button>
                        <a href="{{ route('work') }}#testimonials" class="lp-label-lg inline-flex items-center gap-2 rounded border border-[#D5D8E4] bg-white px-4 py-2.5 transition-colors duration-[120ms] hover:border-eccentric-blue hover:text-eccentric-blue">All Reviews <x-landing-icon name="arrow_forward" class="size-[18px] shrink-0" /></a>
                    </div>
                </div>

                {{-- Review slider: every review uses the featured dark card style. site.js drives it. --}}
                <div class="relative overflow-hidden rounded border border-[#D5D8E4] bg-black text-white" data-review-slider aria-roledescription="carousel" aria-label="Client reviews">
                    <img src="{{ asset('images/about/team.webp') }}" alt="" aria-hidden="true" width="1200" height="443" loading="lazy" class="absolute inset-0 size-full object-cover object-center opacity-40">
                    <div class="absolute inset-0 bg-linear-to-t from-black/95 via-black/70 to-black/60" aria-hidden="true"></div>

                    <div class="relative z-10 flex transition-transform duration-500 ease-out motion-reduce:transition-none" data-review-track>
                        @foreach ($allReviews as $review)
                            <figure class="m-0 flex min-h-[360px] w-full shrink-0 flex-col justify-between" role="group" aria-roledescription="slide" aria-label="Review {{ $loop->iteration }} of {{ $loop->count }}" @unless ($loop->first) aria-hidden="true" @endunless data-review-slide>
                                <div class="flex items-center justify-between p-6">
                                    <span class="lp-label-sm rounded-[2px] bg-eccentric-blue px-2.5 py-1">Client Story // {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="lp-label-md rounded-[2px] border border-[#2B2F40] bg-black/80 px-2.5 py-1">{{ $review['country'] }}</span>
                                </div>

                                <blockquote class="lp-title m-0 max-w-4xl px-6 py-4 text-pretty">“{{ $review['quote'] }}”</blockquote>

                                <figcaption class="flex flex-wrap items-end justify-between gap-4 border-t border-[#2B2F40] p-6">
                                    <span class="lp-title">{{ $review['name'] }} <span class="lp-label-md text-[#B8BCCB]">— {{ $review['country'] }}</span></span>
                                    <span class="lp-label-sm text-[#DDE1FF]">Verified client review</span>
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-center gap-2" data-review-dots>
                    @foreach ($allReviews as $review)
                        <button type="button" @class(['h-2 cursor-pointer rounded-full transition-all duration-300', 'w-8 bg-eccentric-blue' => $loop->first, 'w-2 bg-[#D5D8E4]' => ! $loop->first]) aria-label="Show review {{ $loop->iteration }}" @if ($loop->first) aria-current="true" @endif data-review-dot></button>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ FAQ ============ --}}
        <section id="faq" class="scroll-mt-6 border-b border-[#D5D8E4] bg-[#F8F9FC] py-20" aria-labelledby="home-faq-heading">
            <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-6 lg:grid-cols-12">
                <div class="flex flex-col gap-4 lg:col-span-5">
                    <span class="lp-label-sm text-eccentric-blue">FAQ</span>
                    <h2 id="home-faq-heading" class="lp-headline-lg">Common <span class="text-eccentric-blue">Questions</span></h2>
                    <p class="lp-body text-[#454651]">Clear answers on our engineering stack, delivery timelines, security, and 24/7 support model.</p>
                </div>

                <div class="flex flex-col gap-2 lg:col-span-7">
                    @foreach ($faqs as $faq)
                        <details name="home-faq" @if ($loop->first) open @endif class="group rounded border border-[#D5D8E4] bg-white transition-colors duration-[120ms] open:border-eccentric-blue">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-6 focus-visible:ring-2 focus-visible:ring-eccentric-blue focus-visible:outline-none [&::-webkit-details-marker]:hidden">
                                <span class="lp-title">{{ $faq['question'] }}</span>
                                <svg class="size-5 shrink-0 text-eccentric-blue transition-transform duration-[120ms] group-open:rotate-45" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            </summary>
                            <p class="lp-body border-t border-[#D5D8E4] px-6 pt-1 pb-6 text-[#454651]">{{ $faq['answer'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ CONTACT ============ --}}
        <section id="contact" class="scroll-mt-6 border-b border-[#D5D8E4] py-20" aria-labelledby="home-contact-heading">
            <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-8 px-6 lg:grid-cols-12">
                <div class="flex flex-col gap-6 rounded border border-[#D5D8E4] bg-[#F8F9FC] p-6 sm:p-8 lg:col-span-7">
                    <div class="flex flex-col gap-1">
                        <h2 class="lp-headline-md">How Can We Help You?</h2>
                        <p class="lp-body text-[#454651]">Share your goals and our engineering lead will respond within one business day.</p>
                    </div>

                    <form method="POST" action="{{ route('contact.store') }}" class="flex flex-col gap-4">
                        @csrf
                        <input type="hidden" name="return_to" value="home">

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <label class="flex flex-col gap-1">
                                <span class="lp-label-md">Full name</span>
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Your Full Name" required maxlength="255" autocomplete="name" class="{{ $field }}">
                            </label>
                            <label class="flex flex-col gap-1">
                                <span class="lp-label-md">Work email</span>
                                <span class="relative flex items-center">
                                    <span class="pointer-events-none absolute left-3 text-[#747688]"><x-landing-icon name="mail" class="size-[18px] shrink-0" /></span>
                                    <input type="email" name="email" value="{{ old('email') }}" placeholder="you@company.com" required maxlength="255" autocomplete="email" class="{{ $field }} pl-10">
                                </span>
                            </label>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <label class="flex flex-col gap-1">
                                <span class="lp-label-md">Industry</span>
                                <select name="industry" class="{{ $field }}">
                                    @foreach (\App\Http\Requests\StoreContactMessageRequest::INDUSTRIES as $value => $industryLabel)
                                        <option value="{{ $value }}" @selected(old('industry', 'healthcare') === $value)>{{ $industryLabel }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="flex flex-col gap-1">
                                <span class="lp-label-md">Service needed</span>
                                <select name="pillars[]" class="{{ $field }}">
                                    @foreach ($serviceOptions as $option)
                                        <option value="{{ $option }}" @selected(in_array($option, old('pillars', []), true))>{{ $option }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>

                        <label class="flex flex-col gap-1">
                            <span class="lp-label-md">Project brief</span>
                            <textarea name="message" rows="4" placeholder="Tell us about your current workflow or product goals..." required maxlength="5000" class="{{ $field }}">{{ old('message') }}</textarea>
                        </label>

                        <x-recaptcha />

                        <div>
                            <button type="submit" class="{{ $primaryButton }} lp-label-lg cursor-pointer">Send Inquiry <x-landing-icon name="arrow_forward" class="size-[18px] shrink-0" /></button>
                        </div>

                        <div role="status">
                            @if (session('status') === 'contact-message-sent')
                                <p class="lp-body rounded border border-eccentric-blue bg-[#EDF1FF] p-4">Thank you. Your inquiry is in. We'll be in touch shortly.</p>
                            @elseif ($errors->any())
                                <ul class="lp-body rounded border border-[#BA1A1A] bg-[#fdf2f2] p-4 text-[#BA1A1A]">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="flex flex-col gap-6 lg:col-span-5">
                    <div class="flex flex-col gap-1">
                        <span class="lp-label-sm text-eccentric-blue">Get in Touch</span>
                        <h2 id="home-contact-heading" class="lp-headline-lg">Start the Conversation — <span class="text-eccentric-blue">Reach Out Anytime</span></h2>
                        <p class="lp-body text-[#454651]">Whether you need an AI automation audit or a full-stack product team, our team is ready.</p>
                    </div>

                    <ul class="flex flex-col gap-4">
                        @foreach ($contactPoints as $point)
                            <li class="flex items-center gap-4 rounded border border-[#D5D8E4] bg-white p-4">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-[2px] border border-[#C7D6FF] bg-[#EDF1FF] text-eccentric-blue"><x-landing-icon :name="$point['icon']" class="size-5 shrink-0" /></span>
                                <span class="flex flex-col">
                                    <span class="lp-label-md">{{ $point['label'] }}</span>
                                    @isset($point['url'])
                                        <a href="{{ $point['url'] }}" class="lp-body text-eccentric-blue hover:underline">{{ $point['value'] }}</a>
                                    @else
                                        <span class="lp-body text-[#454651]">{{ $point['value'] }}</span>
                                    @endisset
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        {{-- ============ CTA ============ --}}
        <section class="py-12" aria-labelledby="home-cta-heading">
            <div class="mx-auto max-w-7xl px-6">
                <div class="flex flex-col items-center gap-4 rounded bg-eccentric-blue p-8 text-center text-white">
                    <span class="lp-label-sm">Ready to Automate</span>
                    <h2 id="home-cta-heading" class="lp-headline-lg">Have a Project in Mind?</h2>
                    <p class="lp-body-lg max-w-prose">Let's turn manual bottlenecks into precision-engineered digital systems.</p>
                    <a href="{{ route('contact') }}" class="lp-label-lg inline-flex items-center justify-center gap-2 rounded bg-black px-6 py-3 transition-colors duration-[120ms] hover:bg-[#191B25]">Schedule Discovery Call <x-landing-icon name="arrow_outward" class="size-[18px] shrink-0" /></a>
                </div>
            </div>
        </section>
    </div>
@endsection
