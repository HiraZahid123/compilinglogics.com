@extends('layouts.site')

@section('title', 'Services — Compiling Logics')
@section('description', 'AI agents and automation, web apps, mobile apps and UI/UX design systems, engineered for 24/7 reliability across healthcare, real estate and hospitality.')

@section('landing-chrome', 'true')

@php
    $quickJump = [
        ['tag' => '01 // AI', 'title' => 'AI Agent Development', 'text' => 'Custom autonomous agents & RAG', 'icon' => 'smart_toy', 'anchor' => 'ai-agent-development'],
        ['tag' => '02 // Web', 'title' => 'Web Applications', 'text' => 'SaaS, portals & enterprise APIs', 'icon' => 'terminal', 'anchor' => 'web-platforms'],
        ['tag' => '03 // Mobile', 'title' => 'Mobile Apps', 'text' => 'iOS & Android unified builds', 'icon' => 'smartphone', 'anchor' => 'mobile-apps'],
        ['tag' => '04 // Cloud', 'title' => 'DevOps & Cloud', 'text' => 'AWS, Docker & deployment pipelines', 'icon' => 'cloud', 'anchor' => 'devops-cloud'],
        ['tag' => '05 // Automation', 'title' => 'AI Workflow Automation', 'text' => '24/7 workflow orchestration', 'icon' => 'account_tree', 'anchor' => 'ai-automation'],
        ['tag' => '06 // Design', 'title' => 'UI/UX Systems', 'text' => 'Design tokens & prototypes', 'icon' => 'architecture', 'anchor' => 'ui-ux'],
    ];

    $aiFlow = [
        ['stage' => '01 // Data Ingestion', 'title' => 'Webhooks, Email, EHR & CRM', 'icon' => 'input', 'core' => false],
        ['stage' => '02 // Reasoning & Guardrails', 'title' => 'Vector Retrieval + Policy Validation', 'icon' => 'smart_toy', 'core' => true],
        ['stage' => '03 // Execution & Audit Log', 'title' => 'Booked Slots, Synced Tickets & Alerts', 'icon' => 'verified', 'core' => false],
    ];

    $serviceCards = [
        ['id' => 'ai-agent-development', 'tag' => '01 // AI Agent Development', 'title' => 'Custom AI Agent Development', 'text' => 'Purpose-built AI agents with RAG knowledge access, tool calling, secure guardrails, CRM/EHR integrations, and measurable human-handoff workflows.', 'stack' => ['OpenAI', 'LangChain', 'Python', 'RAG'], 'tiles' => [['24/7', 'Agent Availability', true], ['Custom', 'Secure RAG', false]]],
        ['id' => 'web-platforms', 'tag' => '02 // Web Platforms', 'title' => 'Web Application Development', 'text' => 'High-throughput SaaS platforms, multi-tenant operations portals, and secure REST/GraphQL backends engineered with automated CI/CD and strict role-based access control.', 'stack' => ['Next.js', 'Laravel', 'Node.js', 'PostgreSQL'], 'tiles' => [['99.9%', 'Uptime Target', true], ['6–12w', 'Launch Window', false]]],
        ['id' => 'mobile-apps', 'tag' => '03 // Mobile Apps', 'title' => 'Mobile App Development', 'text' => 'Unified iOS and Android applications built for field technicians, hospitality guests, and clinical staff—featuring offline caching, biometric auth, and real-time push alerts.', 'stack' => ['Flutter', 'React Native', 'Firebase'], 'tiles' => [['iOS + Android', 'Single Codebase', true], ['60fps', 'Native Feel', false]]],
        ['id' => 'devops-cloud', 'tag' => '04 // DevOps & Cloud', 'title' => 'DevOps & Cloud Infrastructure', 'text' => 'AWS cloud architecture, Dockerized deployments, CI/CD pipelines, infrastructure monitoring, and high-availability release workflows built for reliable 24/7 operations.', 'stack' => ['AWS', 'Docker', 'Kubernetes', 'CI/CD'], 'tiles' => [['99.9%', 'Availability', true], ['24/7', 'Monitoring', false]]],
        ['id' => 'ui-ux', 'tag' => '06 // Product Design', 'title' => 'UI/UX Design Systems', 'text' => 'International-standard product interfaces, tokenized component libraries in Figma, and WCAG AA/AAA accessibility audits that shorten engineering handoff by half.', 'stack' => ['Figma', 'Design Tokens', 'WCAG AA/AAA'], 'tiles' => [['WCAG AA', 'Verified Contrast', true], ['2x', 'Faster Handoff', false]]],
    ];

    $industries = [
        ['title' => 'Healthcare', 'text' => '24/7 patient intake agents, automated EHR appointment triage, and encrypted clinical portals.', 'result' => '-64% Wait Time', 'icon' => 'local_hospital'],
        ['title' => 'Real Estate', 'text' => 'Automated lead qualification, lease document RAG search, and portfolio valuation dashboards.', 'result' => '3.2x Lead Conversion', 'icon' => 'apartment'],
        ['title' => 'Hospitality', 'text' => 'Multilingual 24/7 guest concierge apps, contactless check-in, and housekeeping dispatch.', 'result' => '24/7 Guest Desk', 'icon' => 'hotel'],
    ];

    $engagements = [
        ['tag' => '3–4 Weeks', 'title' => 'AI Automation Sprint', 'text' => 'Rapidly deploy a production AI agent or workflow automation integrated with your existing stack.', 'button' => 'Scope AI Sprint', 'featured' => false],
        ['tag' => '6–12 Weeks // Popular', 'title' => 'Full-Stack Product Build', 'text' => 'End-to-end UI/UX, web/mobile engineering, QA, and 24/7 launch SLA with weekly milestone demos.', 'button' => 'Start Product Build', 'featured' => true],
        ['tag' => 'Ongoing // 24/7', 'title' => 'Dedicated Engineering Pod', 'text' => 'Embedded senior engineers, AI specialists, and UI/UX leads operating as your 24/7 product unit.', 'button' => 'Request Team', 'featured' => false],
    ];

    /* The design's buttons lead to the working inquiry form on the home page. */
    $inquiryUrl = route('home').'#contact';

    $badge = 'lp-label-md inline-flex items-center rounded-[2px] border border-[#D5D8E4] bg-[#F1F3F9] px-2.5 py-1 text-[#454651]';
    $primaryButton = 'lp-label-lg inline-flex items-center justify-center gap-2 rounded bg-eccentric-blue px-6 py-3 text-white transition-colors duration-[120ms] hover:bg-[#002388]';
    $secondaryButton = 'lp-label-lg inline-flex items-center justify-center gap-2 rounded border border-black bg-white px-6 py-3 text-black transition-colors duration-[120ms] hover:bg-[#F1F3F9]';
@endphp

@section('content')
    <div class="font-electrolize text-black">
        {{-- ============ HERO + QUICK JUMP ============ --}}
        <section id="services-overview" class="relative overflow-hidden border-b border-[#2B2F40] bg-black text-white" aria-labelledby="services-heading">
            <img src="{{ asset('images/about/about.jpg') }}" alt="" aria-hidden="true" width="1200" height="674" fetchpriority="high" class="absolute inset-0 size-full object-cover object-center opacity-95">
            <div class="absolute inset-0 bg-linear-to-b from-black/35 via-eccentric-blue/20 to-black/55" aria-hidden="true"></div>

            <div class="relative z-10 mx-auto flex max-w-7xl flex-col gap-8 px-6 py-20">
                <div class="mx-auto flex max-w-3xl flex-col items-center gap-6 text-center">
                    <div class="inline-flex items-center gap-2 rounded-[2px] border border-eccentric-blue bg-[#181B26] px-3 py-1.5">
                        <span class="inline-block size-2 bg-eccentric-blue" aria-hidden="true"></span>
                        <span class="lp-label-sm text-[#DDE1FF]">End-to-End Capabilities</span>
                    </div>
                    <h1 id="services-heading" class="lp-display text-balance">Engineering Services Built for <span class="text-[#DDE1FF]">24/7 Scale</span></h1>
                    <p class="lp-body-lg max-w-prose text-pretty text-[#B8BCCB]">From autonomous AI agents to full-stack web, mobile, and UI/UX systems, every engagement is engineered for reliability across healthcare, real estate, and hospitality.</p>
                </div>

                <nav class="grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 lg:grid-cols-3" aria-label="Jump to a service">
                    @foreach ($quickJump as $item)
                        <a href="#{{ $item['anchor'] }}" @class([
                            'flex flex-col justify-between gap-2 rounded bg-[#181B26]/95 p-6 transition-colors duration-[120ms]',
                            'border border-eccentric-blue hover:bg-[#222635]' => $loop->first,
                            'border border-[#2B2F40] hover:border-eccentric-blue' => ! $loop->first,
                        ])>
                            <span class="flex items-center justify-between">
                                <span @class(['lp-label-sm tabular-nums', 'text-[#DDE1FF]' => $loop->first, 'text-[#B8BCCB]' => ! $loop->first])>{{ $item['tag'] }}</span>
                                <x-landing-icon :name="$item['icon']" :class="Arr::toCssClasses(['size-5 shrink-0', 'text-[#DDE1FF]' => $loop->first])" />
                            </span>
                            <span class="lp-title">{{ $item['title'] }}</span>
                            <span class="lp-body text-[#B8BCCB]">{{ $item['text'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
        </section>

        {{-- ============ 01 AI & WORKFLOW AUTOMATION ============ --}}
        <section id="ai-automation" class="scroll-mt-24 border-b border-[#D5D8E4] py-20" aria-labelledby="ai-heading">
            <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-8 px-6 lg:grid-cols-12">
                <div class="flex flex-col gap-4 lg:col-span-6">
                    <span class="lp-label-sm text-eccentric-blue">01 // AI &amp; Workflow Automation</span>
                    <h2 id="ai-heading" class="lp-headline-lg text-balance">Autonomous <span class="text-eccentric-blue">AI Agents</span> &amp; RAG Pipelines</h2>
                    <p class="lp-body-lg text-pretty text-[#454651]">We replace manual intake, repetitive triage, and disconnected spreadsheets with deterministic AI agents wired directly into your CRM, EHR, or booking stack.</p>

                    <div class="grid grid-cols-1 gap-4 pt-2 sm:grid-cols-2">
                        @foreach ([['Custom RAG Knowledge', 'Private vector search over SOPs, leases, and clinical guidelines.'], ['24/7 Agent Routing', 'Automated scheduling, lead qualification, and human handoff.']] as [$title, $text])
                            <div class="flex flex-col gap-1 rounded border border-[#D5D8E4] bg-[#F8F9FC] p-4">
                                <span class="lp-title">{{ $title }}</span>
                                <span class="lp-body text-[#454651]">{{ $text }}</span>
                            </div>
                        @endforeach
                    </div>

                    <ul class="flex flex-wrap gap-2 pt-1">
                        @foreach (['OpenAI', 'LangChain', 'Python', 'n8n'] as $technology)
                            <li class="{{ $badge }}">{{ $technology }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex flex-col gap-4 rounded border border-black bg-black p-6 text-white sm:p-8 lg:col-span-6">
                    <div class="flex items-center justify-between border-b border-[#2B2F40] pb-2">
                        <span class="lp-label-sm text-[#DDE1FF]">AI Workflow Architecture</span>
                        <span class="lp-label-sm rounded-[2px] bg-eccentric-blue px-2 py-0.5 tabular-nums">140ms Avg</span>
                    </div>

                    @foreach ($aiFlow as $stage)
                        <div @class(['flex items-center justify-between rounded-[2px] bg-[#181B26] p-4', 'border border-eccentric-blue' => $stage['core'], 'border border-[#2B2F40]' => ! $stage['core']])>
                            <div class="flex flex-col gap-1">
                                <span class="lp-label-sm text-[#DDE1FF]">{{ $stage['stage'] }}</span>
                                <span class="lp-title">{{ $stage['title'] }}</span>
                            </div>
                            <x-landing-icon :name="$stage['icon']" :class="Arr::toCssClasses(['size-[22px] shrink-0', 'text-[#DDE1FF]' => $stage['core']])" />
                        </div>
                        @unless ($loop->last)
                            <div class="flex justify-center" aria-hidden="true">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none"><line x1="12" y1="0" x2="12" y2="16" stroke="#0049FD" stroke-width="2"/><polygon points="7,16 12,23 17,16" fill="#0049FD"/></svg>
                            </div>
                        @endunless
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ 02–04 SERVICE CARDS ============ --}}
        <section class="border-b border-[#D5D8E4] bg-[#F8F9FC] py-20" aria-label="More services">
            <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6">
                @foreach ($serviceCards as $card)
                    <article id="{{ $card['id'] }}" class="grid scroll-mt-24 grid-cols-1 items-center gap-8 rounded border border-[#D5D8E4] bg-white p-6 sm:p-8 lg:grid-cols-12" aria-labelledby="{{ $card['id'] }}-title">
                        <div class="flex flex-col gap-4 lg:col-span-7">
                            <span class="lp-label-sm text-eccentric-blue">{{ $card['tag'] }}</span>
                            <h2 id="{{ $card['id'] }}-title" class="lp-headline-md">{{ $card['title'] }}</h2>
                            <p class="lp-body text-[#454651]">{{ $card['text'] }}</p>
                            <ul class="flex flex-wrap gap-2">
                                @foreach ($card['stack'] as $technology)
                                    <li class="{{ $badge }}">{{ $technology }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <dl class="grid grid-cols-2 gap-4 lg:col-span-5">
                            @foreach ($card['tiles'] as [$value, $label, $isBlue])
                                <div class="flex flex-col-reverse gap-1 rounded border border-[#D5D8E4] bg-[#F8F9FC] p-4">
                                    <dt class="lp-label-md text-[#454651]">{{ $label }}</dt>
                                    <dd @class(['lp-headline-md tabular-nums', 'text-eccentric-blue' => $isBlue])>{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- ============ INDUSTRIES ============ --}}
        <section id="industries" class="modular-grid-bg scroll-mt-24 border-b border-[#D5D8E4] py-20" aria-labelledby="industries-heading">
            <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6">
                <div class="flex flex-col gap-1 text-center">
                    <span class="lp-label-sm text-eccentric-blue">Industry Focus</span>
                    <h2 id="industries-heading" class="lp-headline-lg">Domain-Ready <span class="text-eccentric-blue">Vertical Solutions</span></h2>
                </div>
                <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-3">
                    @foreach ($industries as $industry)
                        <article class="flex h-full flex-col justify-between gap-4 rounded border border-[#D5D8E4] bg-white p-8">
                            <div class="flex flex-col gap-2">
                                <x-landing-icon :name="$industry['icon']" class="size-6 shrink-0 text-eccentric-blue" />
                                <h3 class="lp-headline-md">{{ $industry['title'] }}</h3>
                                <p class="lp-body text-[#454651]">{{ $industry['text'] }}</p>
                            </div>
                            <span class="lp-label-md text-eccentric-blue tabular-nums">{{ $industry['result'] }}</span>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ ENGAGEMENT MODELS ============ --}}
        <section id="engagement" class="scroll-mt-24 border-b border-[#D5D8E4] py-20" aria-labelledby="engagement-heading">
            <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6">
                <div class="flex flex-col gap-1 text-center">
                    <span class="lp-label-sm text-eccentric-blue">Engagement Models</span>
                    <h2 id="engagement-heading" class="lp-headline-lg">How We <span class="text-eccentric-blue">Partner With You</span></h2>
                </div>
                <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-3">
                    @foreach ($engagements as $model)
                        <article @class([
                            'flex h-full flex-col justify-between gap-6 rounded p-8',
                            'border-2 border-eccentric-blue bg-black text-white' => $model['featured'],
                            'border border-[#D5D8E4] bg-[#F8F9FC]' => ! $model['featured'],
                        ])>
                            <div class="flex flex-col gap-2">
                                <span @class(['lp-label-sm', 'text-[#DDE1FF]' => $model['featured'], 'text-eccentric-blue' => ! $model['featured']])>{{ $model['tag'] }}</span>
                                <h3 class="lp-headline-md">{{ $model['title'] }}</h3>
                                <p @class(['lp-body', 'text-[#B8BCCB]' => $model['featured'], 'text-[#454651]' => ! $model['featured']])>{{ $model['text'] }}</p>
                            </div>
                            <a href="{{ $inquiryUrl }}" class="{{ $model['featured'] ? $primaryButton : $secondaryButton }}">{{ $model['button'] }}</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ CTA ============ --}}
        <section class="py-12" aria-labelledby="services-cta-heading">
            <div class="mx-auto max-w-7xl px-6">
                <div class="flex flex-col items-center gap-4 rounded bg-eccentric-blue p-8 text-center text-white">
                    <span class="lp-label-sm">Ready to Automate</span>
                    <h2 id="services-cta-heading" class="lp-headline-lg">Have a Project in Mind?</h2>
                    <p class="lp-body-lg max-w-prose">Let's turn manual bottlenecks into precision-engineered digital systems.</p>
                    <a href="{{ $inquiryUrl }}" class="lp-label-lg inline-flex items-center justify-center gap-2 rounded bg-black px-6 py-3 transition-colors duration-[120ms] hover:bg-[#191B25]">Schedule Discovery Call <x-landing-icon name="arrow_outward" class="size-[18px] shrink-0" /></a>
                </div>
            </div>
        </section>
    </div>

@endsection
