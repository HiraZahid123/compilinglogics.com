@extends('layouts.site')

@section('title', 'Work — Compiling Logics')
@section('description', 'Live builds by Compiling Logics, from legal directories to SaaS platforms. Browse 14 projects, open each case study or visit the live website.')
@section('robots', 'noindex, nofollow')
@section('landing-chrome', 'true')

@php
    $deliverableTypes = [
        'ai-agents' => 'AI AGENTS',
        'web-app' => 'WEB APP',
        'mobile-app' => 'MOBILE APP',
        'cloud-devops' => 'CLOUD / DEVOPS',
        'qa' => 'QA',
        'design' => 'DESIGN',
    ];

    $industries = [
        'healthcare' => 'HEALTHCARE',
        'real-estate' => 'REAL ESTATE',
        'hospitality' => 'HOSPITALITY',
        'education' => 'EDUCATION',
        'fintech-banking' => 'FINTECH & BANKING',
        'retail-ecommerce' => 'RETAIL & ECOMMERCE',
    ];

    $projects = [
        [
            'name' => 'Best Local Law',
            'category' => 'Legal',
            'index' => '01',
            'image' => 'best-local-law.webp',
            'pdf' => 'best-local-law.pdf',
            'url' => 'https://bestlocallaw.com',
            'tags' => ['Directory', 'Legal', 'Search'],
            'types' => ['web-app', 'ai-agents'],
            'industries' => ['real-estate'],
            'description' => [
                'text' => 'A nationwide legal directory that matches clients with top-rated local attorneys through an intelligent search and attorney-client portal.',
                'highlight' => 'intelligent search',
            ],
        ],
        [
            'name' => 'JollyWitMe',
            'category' => 'SaaS',
            'index' => '02',
            'image' => 'jollywitme.webp',
            'pdf' => 'jollywitme.pdf',
            'url' => 'https://jollywitme.com',
            'tags' => ['SaaS', 'Events', 'Ticketing'],
            'types' => ['web-app', 'cloud-devops'],
            'industries' => ['fintech-banking', 'retail-ecommerce'],
            'description' => [
                'text' => 'A cloud-based event ticketing and registration SaaS platform built for organisers who need fast setup and real-time attendee management.',
                'highlight' => 'real-time attendee management',
            ],
        ],
        [
            'name' => 'Expat Car Buyers',
            'category' => 'Marketplace',
            'index' => '03',
            'image' => 'expat-car-buyers.webp',
            'pdf' => 'expat-car-buyers.pdf',
            'url' => 'https://expatcarbuyers.com',
            'tags' => ['Marketplace', 'Automotive', 'UAE'],
            'types' => ['web-app', 'mobile-app'],
            'industries' => ['retail-ecommerce'],
            'description' => [
                'text' => 'A high-speed UAE car valuation and buying platform purpose-built for expats, delivering step-by-step offers with sub-50ms page transitions.',
                'highlight' => 'sub-50ms page transitions',
            ],
        ],
        [
            'name' => 'Certus 3D',
            'category' => 'Industrial',
            'index' => '04',
            'image' => 'certus-3d.webp',
            'pdf' => 'certus-3d.pdf',
            'url' => 'https://certus3d.com',
            'tags' => ['Industrial', '3D Printing', 'Catalogue'],
            'types' => ['web-app', 'design'],
            'industries' => ['retail-ecommerce'],
            'description' => [
                'text' => 'An industrial additive manufacturing showcase and equipment catalogue platform for a leading 3D printing solutions provider.',
                'highlight' => 'additive manufacturing',
            ],
        ],
        [
            'name' => 'PDF Tools',
            'category' => 'SaaS',
            'index' => '05',
            'image' => 'pdf-tools.webp',
            'pdf' => 'pdf-tools.pdf',
            'url' => 'https://www.pdftools.net',
            'tags' => ['Browser Tools', 'PDF', 'WASM'],
            'types' => ['web-app', 'qa'],
            'industries' => ['education', 'fintech-banking'],
            'description' => [
                'text' => 'A suite of browser-based PDF conversion, compression and editing tools that handle thousands of daily document operations without a backend upload.',
                'highlight' => 'browser-based PDF',
            ],
        ],
        [
            'name' => 'Fluencyi',
            'category' => 'Education',
            'index' => '06',
            'image' => 'fluencyi.webp',
            'pdf' => 'fluencyi.pdf',
            'url' => 'https://fluencyi.com',
            'tags' => ['Education', 'EdTech', 'Tutoring'],
            'types' => ['web-app', 'mobile-app'],
            'industries' => ['education'],
            'description' => [
                'text' => 'A language-learning marketplace connecting students with verified native-speaker tutors, featuring live session scheduling and progress tracking.',
                'highlight' => 'live session scheduling',
            ],
        ],
        [
            'name' => 'Otelogia',
            'category' => 'Hospitality',
            'index' => '07',
            'image' => 'otelogia.webp',
            'pdf' => 'otelogia.pdf',
            'url' => 'https://ottelogia.com',
            'tags' => ['Hospitality', 'Real Estate', 'Booking'],
            'types' => ['web-app'],
            'industries' => ['hospitality', 'real-estate'],
            'description' => [
                'text' => 'A hospitality and short-term rental discovery platform blending hotel listings with curated real-estate investment opportunities in one searchable portal.',
                'highlight' => 'curated real-estate',
            ],
        ],
        [
            'name' => 'Busy SPR',
            'category' => 'Education',
            'index' => '08',
            'image' => 'busy-spr.webp',
            'pdf' => 'busy-spr.pdf',
            'url' => 'https://busyspr.com',
            'tags' => ['EdTech', 'Productivity', 'SaaS'],
            'types' => ['web-app'],
            'industries' => ['education'],
            'description' => [
                'text' => 'A student productivity and scheduling platform that automates revision timetables and tracks academic milestones across multiple subjects.',
                'highlight' => 'automates revision timetables',
            ],
        ],
        [
            'name' => 'Go Get Notary',
            'category' => 'Legal',
            'index' => '09',
            'image' => 'go-get-notary.webp',
            'pdf' => 'go-get-notary.pdf',
            'url' => 'https://gogetnotary.com',
            'tags' => ['Legal', 'On-Demand', 'Booking'],
            'types' => ['web-app'],
            'industries' => ['real-estate'],
            'description' => [
                'text' => 'An on-demand notary booking platform that connects clients with certified notaries for in-person or remote document verification within minutes.',
                'highlight' => 'remote document verification',
            ],
        ],
        [
            'name' => 'Kids Health Club',
            'category' => 'Healthcare',
            'index' => '10',
            'image' => 'kids-health-club.webp',
            'pdf' => 'kids-health-club.pdf',
            'url' => 'https://kidshealthhub.com.au',
            'tags' => ['Healthcare', 'Paediatrics', 'Directory'],
            'types' => ['web-app'],
            'industries' => ['healthcare'],
            'description' => [
                'text' => 'An Australian paediatric healthcare directory with live Google Maps integration, helping parents find and book specialists, GPs and telehealth providers.',
                'highlight' => 'live Google Maps integration',
            ],
        ],
        [
            'name' => 'Tutor Hub',
            'category' => 'Education',
            'index' => '11',
            'image' => 'tutor-hub.webp',
            'pdf' => 'tutor-hub.pdf',
            'url' => 'https://tutorhub.pk',
            'tags' => ['Marketplace', 'Tutoring', 'Reviews'],
            'types' => ['web-app', 'qa'],
            'industries' => ['education'],
            'description' => [
                'text' => 'A tutor marketplace where students find, vet and book subject-specific tutors, with built-in session management and transparent review scores.',
                'highlight' => 'transparent review scores',
            ],
        ],
        [
            'name' => 'DropPR.ai',
            'category' => 'SaaS',
            'index' => '12',
            'image' => 'droppr-ai.webp',
            'pdf' => 'droppr-ai.pdf',
            'url' => 'https://droppr.ai',
            'tags' => ['AI', 'PR Automation', 'Media'],
            'types' => ['ai-agents', 'web-app'],
            'industries' => [],
            'description' => [
                'text' => 'An AI-powered PR automation platform that turns a video, voice note or photo into a publication-ready, SEO-optimized press release, then distributes it to 1,500+ sites.',
                'highlight' => 'AI-powered PR automation',
            ],
        ],
        [
            'name' => 'ForCoach',
            'category' => 'SaaS',
            'index' => '13',
            'image' => 'forcoach.webp',
            'pdf' => 'forcoach.pdf',
            'url' => 'https://forcoach.io',
            'tags' => ['SaaS', 'Scheduling', 'Invoicing'],
            'types' => ['web-app', 'mobile-app'],
            'industries' => [],
            'description' => [
                'text' => 'An operating system for instructors teaching across multiple studios: it tracks classes at every studio, calculates earnings automatically and generates professional invoices.',
                'highlight' => 'calculates earnings automatically',
            ],
        ],
        [
            'name' => 'Novartis Tech Café',
            'category' => 'Event SaaS',
            'index' => '14',
            'image' => 'novartis-tech-cafe.webp',
            'pdf' => 'novartis-tech-cafe.pdf',
            'tags' => ['Events', 'QR Check-in', 'Laravel'],
            'types' => ['web-app', 'design'],
            'industries' => ['healthcare'],
            'description' => [
                'text' => 'A real-time event management platform for high-traffic live events, with QR check-ins, role-based dashboards for admins and moderators, and instant activity tracking.',
                'highlight' => 'QR check-ins',
            ],
        ],
    ];

    $versionedAsset = fn (string $path): string => asset($path).'?v='.(is_file(public_path($path)) ? filemtime(public_path($path)) : 0);

    $projects = array_map(
        fn (array $project): array => [
            ...$project,
            'has_case_study' => is_file(public_path('case-studies/'.$project['pdf'])),
            'image_url' => $versionedAsset('images/work/'.$project['image']),
            'pdf_url' => $versionedAsset('case-studies/'.$project['pdf']),
        ],
        $projects,
    );

    $highlight = fn (array $description): string => str_replace(
        e($description['highlight']),
        '<span class="text-eccentric-blue">'.e($description['highlight']).'</span>',
        e($description['text']),
    );
@endphp

@section('content')
    @php
        $portfolioProjects = [
            ['slug' => 'kids-health-club', 'name' => 'Kids Health Club', 'industry' => 'healthcare', 'label' => 'HEALTHCARE', 'metric' => '-64% Wait Time', 'text' => 'An Australian paediatric healthcare directory with live Google Maps integration, helping parents find and book specialists, GPs and telehealth providers.', 'stack' => ['Laravel', 'Maps', 'Healthcare'], 'image' => 'kids-health-club.webp', 'url' => 'https://kidshealthhub.com.au'],
            ['slug' => 'otelogia', 'name' => 'Otelogia', 'industry' => 'real-estate', 'label' => 'REAL ESTATE', 'metric' => '3.2x Lead Conversion', 'text' => 'A hospitality and property discovery platform blending hotel listings with curated real-estate investment opportunities.', 'stack' => ['Laravel', 'React', 'PostgreSQL'], 'image' => 'otelogia.webp', 'url' => 'https://ottelogia.com'],
            ['slug' => 'forcoach', 'name' => 'ForCoach', 'industry' => 'hospitality', 'label' => 'HOSPITALITY', 'metric' => '24/7 Operations', 'text' => 'A multi-studio operating system for instructors, with class scheduling, automated earnings and professional invoicing.', 'stack' => ['Flutter', 'Node.js', 'OpenAI'], 'image' => 'forcoach.webp', 'url' => 'https://forcoach.io'],
            ['slug' => 'droppr-ai', 'name' => 'DropPR.ai', 'industry' => 'fintech', 'label' => 'FINTECH', 'metric' => '-74% Manual Work', 'text' => 'An AI-powered PR platform that turns media inputs into publication-ready releases and distributes them across 1,500+ sites.', 'stack' => ['Python', 'AWS', 'Docker'], 'image' => 'droppr-ai.webp', 'url' => 'https://droppr.ai'],
            ['slug' => 'pdf-tools', 'name' => 'PDF Tools', 'industry' => 'healthcare', 'label' => 'HEALTHCARE', 'metric' => '99.98% Uptime', 'text' => 'A browser-based PDF suite handling document conversion, compression and editing without backend uploads.', 'stack' => ['React Native', 'Node.js', 'Firebase'], 'image' => 'pdf-tools.webp', 'url' => 'https://www.pdftools.net'],
            ['slug' => 'jollywitme', 'name' => 'JollyWitMe', 'industry' => 'real-estate', 'label' => 'REAL ESTATE', 'metric' => '24/7 Leasing', 'text' => 'A cloud event ticketing and registration platform built for rapid setup and real-time attendee management.', 'stack' => ['Next.js', 'PostgreSQL', 'OpenAI'], 'image' => 'jollywitme.webp', 'url' => 'https://jollywitme.com'],
        ];
    @endphp

    <section id="work-overview" class="relative overflow-hidden border-b border-[#2B2F40] bg-black text-white lg:min-h-[711px]">
        <img src="{{ asset('images/about/about.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 size-full object-cover object-center opacity-95">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-black/35 via-eccentric-blue/20 to-black/55" aria-hidden="true"></div>

        <div class="relative z-10 mx-auto flex max-w-7xl flex-col justify-center gap-8 px-6 py-20 lg:min-h-[711px] lg:py-28">
            <div class="mx-auto flex max-w-3xl flex-col items-center gap-6 text-center">
                <div class="inline-flex items-center gap-2 rounded-sm border border-eccentric-blue bg-[#181B26] px-3 py-1.5"><span class="size-2 bg-eccentric-blue"></span><span class="font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">SELECTED CASE STUDIES</span></div>
                <h1 class="font-headline text-4xl leading-[53px] tracking-[-0.02em] text-white md:text-[48px]">Systems Built to <span class="text-[#DDE1FF]">Scale Operations</span></h1>
                <p class="max-w-prose font-body text-base leading-[26px] text-white">Production AI agents, custom CRMs, and mobile platforms engineered for measurable ROI across healthcare, real estate, hospitality, and fintech.</p>
                <div class="flex flex-wrap items-center justify-center gap-4 pt-1"><a href="#case-studies" class="inline-flex items-center justify-center rounded-sm bg-eccentric-blue px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase hover:bg-[#002388]">Explore Case Studies</a><a href="#architecture-flow" class="inline-flex items-center justify-center rounded-sm border border-white bg-[#181B26] px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase hover:bg-white hover:text-black">Inspect Architecture</a></div>
            </div>

            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([['DELIVERED', '120+', 'Production systems live', 'deployed_code', false], ['EFFICIENCY', '64%', 'Avg. manual ops reduction', 'speed', false], ['UPTIME', '99.9%', 'Verified across client SLAs', 'verified_user', true], ['RETENTION', '99.2%', 'Multi-year partner retention', 'handshake', false]] as [$label, $value, $text, $icon, $blue])
                    <div class="flex flex-col justify-between gap-3 rounded-sm border {{ $loop->first ? 'border-eccentric-blue' : 'border-[#2B2F40]' }} bg-[#181B26] p-6"><div class="flex items-center justify-between"><dt class="font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">{{ $label }}</dt><span class="material-symbols-outlined text-[20px] text-[#DDE1FF]">{{ $icon }}</span></div><dd class="font-headline text-2xl tabular-nums {{ $blue ? 'text-[#DDE1FF]' : 'text-white' }}">{{ $value }}</dd><dd class="font-body text-sm text-[#B8BCCB]">{{ $text }}</dd></div>
                @endforeach
            </dl>
        </div>
    </section>

    <section id="case-studies" class="modular-grid-bg border-b border-[#D5D8E4] py-20 lg:py-28">
        <div class="mx-auto flex max-w-7xl flex-col gap-12 px-6">
            <div class="flex flex-wrap items-end justify-between gap-8">
                <div class="flex max-w-2xl flex-col gap-3"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">PORTFOLIO ARCHIVE</span><h2 class="font-headline text-[28px] leading-[34px] text-black lg:text-[36px] lg:leading-[43px]">Work Engineered for <span class="text-eccentric-blue">Measurable Impact</span></h2></div>
                <div role="group" aria-label="Filter case studies by industry" class="flex flex-wrap items-center gap-2">
                    @foreach ([['all', 'All'], ['healthcare', 'Healthcare'], ['real-estate', 'Real Estate'], ['hospitality', 'Hospitality'], ['fintech', 'FinTech']] as [$filter, $label])
                        <button type="button" data-filter="{{ $filter }}" class="filter-btn rounded-sm border border-[#D5D8E4] bg-white px-4 py-2 font-label text-xs tracking-[0.05em] uppercase transition-colors hover:border-eccentric-blue {{ $filter === 'all' ? 'border-eccentric-blue bg-eccentric-blue text-white' : 'text-black' }}">{{ $label }}</button>
                    @endforeach
                </div>
            </div>

            <div id="portfolio-grid" class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($portfolioProjects as $project)
                    {{-- TEMP: hide every case study except Kids Health Club & ForCoach. Remove style tomorrow. --}}
                    <article data-industry="{{ $project['industry'] }}" @if (! in_array($project['slug'], ['kids-health-club', 'forcoach'], true)) style="display: none;" @endif class="portfolio-card flex flex-col justify-between gap-6 rounded-sm border border-[#D5D8E4] bg-white p-6 transition-colors hover:border-eccentric-blue">
                        <div class="flex flex-col gap-4">
                            <div class="flex items-center justify-between"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">{{ $project['label'] }}</span><span class="rounded-sm bg-[#EDF1FF] px-2 py-1 font-label text-xs text-[#002388]">{{ $project['metric'] }}</span></div>
                            <h3 class="font-headline text-2xl text-black"><a href="{{ route('case-study', $project['slug']) }}" class="transition-colors hover:text-eccentric-blue">{{ $project['name'] }}</a></h3>
                            <p class="font-body text-sm leading-[21px] text-[#454651]">{{ $project['text'] }}</p>
                        </div>
                        <div class="flex flex-col gap-4 border-t border-[#D5D8E4] pt-4"><div class="flex flex-wrap gap-2">@foreach ($project['stack'] as $technology)<span class="rounded-sm border border-[#D5D8E4] bg-[#F8F9FC] px-2 py-1 font-label text-xs text-black">{{ $technology }}</span>@endforeach</div><a href="{{ route('case-study', $project['slug']) }}" class="inline-flex items-center gap-2 font-label text-xs text-eccentric-blue hover:underline">View Case Study <span class="material-symbols-outlined text-[16px]">arrow_forward</span></a></div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="architecture-flow" class="scroll-mt-24 border-b border-[#D5D8E4] bg-white py-20 lg:py-28">
        <div class="mx-auto flex max-w-7xl flex-col gap-12 px-6">
            <div class="flex flex-wrap items-end justify-between gap-8"><div class="flex max-w-2xl flex-col gap-3"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">CASE STUDY SPOTLIGHT // MEDFLOW TRIAGE AI</span><h2 class="font-headline text-[28px] leading-[34px] text-black lg:text-[36px] lg:leading-[43px]">How We Cut Clinic Wait Times by <span class="text-eccentric-blue">64%</span></h2></div><p class="max-w-md font-body text-sm text-[#454651]">End-to-end deterministic logic pipeline connecting patient intake, RAG triage, and live EHR scheduling.</p></div>
            <div class="grid grid-cols-1 items-center gap-4 lg:grid-cols-11">
                @foreach ([['NODE 01', 'Patient Intake', 'Web, SMS & QR check-in forms.', 'bg-[#F8F9FC]', 'border-[#D5D8E4]'], ['NODE 02', 'AI Triage Agent', 'RAG symptom routing & urgency scoring.', 'bg-[#EDF1FF]', 'border-eccentric-blue'], ['NODE 03', 'EHR Sync', 'HL7/FHIR slot booking & chart prep.', 'bg-[#F8F9FC]', 'border-[#D5D8E4]'], ['NODE 04', '24/7 Queue', 'Zero-drop handoff across 42 clinics.', 'bg-black text-white', 'border-black']] as [$node, $title, $text, $bg, $border])
                    <div class="lg:col-span-2 flex h-full flex-col gap-3 rounded-sm border {{ $border }} {{ $bg }} p-6"><span class="font-label text-[11px] tracking-[0.15em] {{ str_contains($bg, 'text-white') ? 'text-[#DDE1FF]' : 'text-eccentric-blue' }} uppercase">{{ $node }}</span><h3 class="font-title text-lg {{ str_contains($bg, 'text-white') ? 'text-white' : 'text-black' }}">{{ $title }}</h3><p class="font-body text-sm {{ str_contains($bg, 'text-white') ? 'text-[#B8BCCB]' : 'text-[#454651]' }}">{{ $text }}</p></div>
                    @unless ($loop->last)<div class="hidden justify-center lg:flex lg:col-span-1"><span class="text-2xl text-eccentric-blue" aria-hidden="true">→</span></div>@endunless
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-12"><div class="mx-auto max-w-7xl px-6"><div class="flex flex-col items-center gap-5 rounded-sm bg-eccentric-blue p-10 text-center text-white lg:p-14"><span class="font-label text-[11px] tracking-[0.15em] uppercase">READY TO AUTOMATE</span><h2 class="font-headline text-[28px] leading-[34px] lg:text-[36px] lg:leading-[43px]">Have a Project in Mind?</h2><p class="max-w-prose font-body text-base leading-[26px]">Let&#39;s turn manual bottlenecks into precision-engineered digital systems.</p><a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 rounded-sm bg-black px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase">Schedule Discovery Call <span class="material-symbols-outlined text-[18px]">arrow_outward</span></a></div></div></section>

    {{-- <footer class="border-t border-[#2B2F40] bg-black py-12 text-white"><div class="mx-auto flex max-w-7xl flex-col gap-8 px-6"><div class="flex flex-col items-center gap-4 border-b border-[#2B2F40] pb-8 text-center"><img src="{{ asset('images/logo-stacked.webp') }}" alt="Compiling Logics" class="h-auto w-[240px]"><p class="font-label text-xs text-[#B8BCCB]">Where The Logics Never Prank</p></div><div class="grid grid-cols-1 gap-8 md:grid-cols-4"><div class="flex flex-col gap-3"><span class="font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">MISSION</span><p class="font-body text-sm text-[#B8BCCB]">24/7 accessible, end-to-end digital solutions across healthcare, real estate, and hospitality.</p></div><div class="flex flex-col gap-3"><span class="font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">PAGES</span><a href="{{ route('home') }}" class="font-body text-sm text-white">Home</a><a href="{{ route('services') }}" class="font-body text-sm text-white">Services</a><a href="{{ route('work') }}" class="font-body text-sm text-white">Portfolio</a><a href="{{ route('about') }}" class="font-body text-sm text-white">About</a></div><div class="flex flex-col gap-3"><span class="font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">SOLUTIONS</span><a href="{{ route('services') }}#ai-automation" class="font-body text-sm text-white">AI Agents &amp; RAG</a><a href="{{ route('services') }}#web-platforms" class="font-body text-sm text-white">Web Platforms</a><a href="{{ route('services') }}#mobile-apps" class="font-body text-sm text-white">Mobile Apps</a><a href="{{ route('services') }}#ui-ux" class="font-body text-sm text-white">UI/UX Systems</a></div><div class="flex flex-col gap-3"><span class="font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">CONTACT</span><a href="mailto:info@compilinglogics.com" class="font-body text-sm text-white">info@compilinglogics.com</a><span class="font-body text-sm text-[#B8BCCB]">24/7 Global Engineering Desk</span></div></div><div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#2B2F40] pt-6"><span class="font-label text-xs text-[#B8BCCB]">© 2026 Compiling Logics. All rights reserved.</span><span class="font-label text-xs text-[#B8BCCB]">Precision · Reliability · Global · Innovation · Trust</span></div></div></footer> --}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const buttons = document.querySelectorAll('[data-filter]');
            const cards = document.querySelectorAll('[data-industry]');
            buttons.forEach(function (button) {
                button.addEventListener('click', function () {
                    const filter = button.dataset.filter;
                    buttons.forEach(function (item) { item.classList.remove('border-eccentric-blue', 'bg-eccentric-blue', 'text-white'); item.classList.add('border-[#D5D8E4]', 'bg-white', 'text-black'); });
                    button.classList.remove('border-[#D5D8E4]', 'bg-white', 'text-black'); button.classList.add('border-eccentric-blue', 'bg-eccentric-blue', 'text-white');
                    cards.forEach(function (card) { card.classList.toggle('hidden', filter !== 'all' && card.dataset.industry !== filter); });
                });
            });
        });
    </script>
{{--
        $categories = collect($projects)->countBy('category')->all();
        $caseStudyCount = count(array_filter($projects, fn (array $project): bool => $project['has_case_study']));
        $domain = fn (array $project): string => isset($project['url']) ? preg_replace('/^www\./', '', parse_url($project['url'], PHP_URL_HOST)) : \Illuminate\Support\Str::slug($project['name']).'.com';

        $label = 'text-[11px] leading-4 tracking-[0.12em] uppercase';
        $muted = 'text-[#808080]';
        $chip = 'border border-black/10 bg-[#f5f5f7] px-2 py-1 text-[11px] tracking-[0.12em] uppercase';
        $filterButton = 'cursor-pointer border-2 border-black/20 bg-white px-4 py-2 text-xs tracking-[0.08em] uppercase transition-colors hover:border-black aria-pressed:border-eccentric-blue aria-pressed:bg-eccentric-blue aria-pressed:text-white';
        $field = 'mt-1.5 block w-full border border-black/20 bg-[#f5f5f7] px-4 py-3 text-sm normal-case tracking-normal text-black transition-colors placeholder:text-[#9a9aa0] focus:border-eccentric-blue focus:bg-white focus:outline-none';
        $svg = fn (string $path, string $classes = 'size-[18px]'): string => '<svg class="'.$classes.' shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="'.$path.'"/></svg>';
        $arrowPath = 'M4 12h16M14 6l6 6-6 6';
        $externalPath = 'M6 18 18 6M8 6h10v10';
    @endphp

    <div class="font-space text-black">
        <!-- Legacy: META STRIP -->
        <div class="border-b border-black/10 bg-[#f5f5f7]">
            <div class="{{ $label }} {{ $muted }} mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-12">
                <div class="flex items-center gap-3">
                    <span class="inline-block size-2 bg-eccentric-blue"></span>
                    <span class="font-semibold text-black">Work // Production records</span>
                    <span class="hidden text-black/20 sm:inline">|</span>
                    <span class="hidden sm:inline">Live builds only</span>
                </div>
                <span class="text-black">{{ count($projects) }} projects // {{ $caseStudyCount }} case studies</span>
            </div>
        </div>

        <!-- Legacy: HERO AND FILTERS -->
        <section class="border-b border-black/10 bg-white" aria-labelledby="work-heading">
            <div class="mx-auto max-w-7xl px-4 pt-16 pb-14 sm:px-6 lg:px-12">
                <div class="grid grid-cols-1 items-end gap-8 lg:grid-cols-12">
                    <div class="flex flex-col gap-4 lg:col-span-8">
                        <span class="{{ $label }} inline-flex items-center gap-2 self-start border border-black/10 bg-[#f5f5f7] px-2.5 py-1 text-eccentric-blue">
                            {!! $svg('M3 5h18v14H3zM7 10l2.5 2L7 14M12 14h5', 'size-3.5') !!} Work // Case studies
                        </span>
                        <h1 id="work-heading" class="text-4xl leading-tight font-bold tracking-tight uppercase sm:text-5xl lg:text-[64px]">
                            Pick a project.<br>
                            <span class="text-eccentric-blue">See how it was built.</span>
                        </h1>
                        <p class="max-w-2xl text-lg leading-relaxed {{ $muted }}">{{ count($projects) }} live builds in one place. Filter by category, open the case study, or visit the live website.</p>
                    </div>

                    <div class="flex flex-col gap-3 lg:col-span-4 lg:items-end">
                        <div class="w-full border border-black/10 bg-[#f5f5f7] p-4 lg:max-w-xs">
                            <div class="{{ $label }} {{ $muted }} mb-2 flex items-center justify-between">
                                <span>Portfolio stats</span>
                                <span class="text-eccentric-blue">Live</span>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-3xl font-bold">{{ count($projects) }}</p>
                                    <p class="{{ $label }} {{ $muted }}">Live builds</p>
                                </div>
                                <div>
                                    <p class="text-3xl font-bold text-eccentric-blue">{{ $caseStudyCount }}</p>
                                    <p class="{{ $label }} {{ $muted }}">Case studies</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-black/10 pt-6">
                    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter projects by category">
                        <button type="button" class="{{ $filterButton }}" aria-pressed="true" data-work-filter="all">All work [{{ sprintf('%02d', count($projects)) }}]</button>
                        @foreach ($categories as $category => $total)
                            <button type="button" class="{{ $filterButton }}" aria-pressed="false" data-work-filter="{{ $category }}">{{ $category }} [{{ sprintf('%02d', $total) }}]</button>
                        @endforeach
                    </div>
                    <span class="{{ $label }} {{ $muted }} hidden items-center gap-2 md:flex">
                        {!! $svg('M3 5h18l-7 8v6l-4 2v-8z', 'size-3.5') !!} Filter by category
                    </span>
                </div>
            </div>
        </section>

        <!-- Legacy: CASE STUDIES -->
        <section id="showroom" class="scroll-mt-6 bg-white py-14" aria-label="Projects">
            <div class="mx-auto flex max-w-7xl flex-col gap-16 px-4 sm:px-6 lg:px-12">
                @foreach ($projects as $project)
                    @php $isBlue = $loop->odd; @endphp
                    <article class="border-2 border-black bg-white" aria-labelledby="project-{{ $project['index'] }}-title" data-work-category="{{ $project['category'] }}">
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b-2 border-black bg-[#f5f5f7] px-4 py-4 sm:px-6">
                            <div class="flex flex-wrap items-center gap-3">
                                <span @class([$label, 'px-2 py-0.5 font-semibold text-white', 'bg-eccentric-blue' => $isBlue, 'bg-black' => ! $isBlue])>Project {{ $project['index'] }}</span>
                                <h2 id="project-{{ $project['index'] }}-title" class="text-sm font-semibold tracking-[0.06em] uppercase">{{ $project['name'] }}: {{ $project['category'] }}</h2>
                            </div>
                            <div class="{{ $label }} {{ $muted }} flex items-center gap-4">
                                <span>{{ $domain($project) }}</span>
                                <span class="size-1.5 bg-black"></span>
                                <span class="text-eccentric-blue">{{ $project['has_case_study'] ? 'Case study available' : 'Case study coming soon' }}</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-10 p-5 sm:p-6 lg:grid-cols-12 lg:p-10">
                            <!-- Legacy: Details -->
                            <div @class(['flex flex-col justify-between gap-8 lg:col-span-7', 'lg:order-1' => $loop->odd, 'lg:order-2' => $loop->even])>
                                <div class="flex flex-col gap-6">
                                    <div class="border-l-2 border-black pl-4">
                                        <span class="{{ $label }} {{ $muted }} mb-1 block">Project overview</span>
                                        <p class="leading-relaxed">{!! $highlight($project['description']) !!}</p>
                                    </div>

                                    <div class="border-l-2 border-eccentric-blue pl-4">
                                        <span class="{{ $label }} mb-1 block text-eccentric-blue">What we delivered</span>
                                        <p class="text-sm leading-relaxed tracking-[0.08em] uppercase">{{ implode(' · ', array_map(fn (string $type): string => $deliverableTypes[$type], $project['types'])) }}@if ($project['industries'] !== []) <span class="{{ $muted }}">// {{ implode(', ', array_map(fn (string $industry): string => $industries[$industry], $project['industries'])) }}</span>@endif</p>
                                    </div>

                                    <div class="border border-black/20 bg-[#f5f5f7] p-5">
                                        <div class="{{ $label }} mb-4 flex items-center justify-between gap-3 border-b border-black/10 pb-2">
                                            <span class="{{ $muted }}">Build specification // {{ $project['name'] }}</span>
                                            <span class="text-eccentric-blue">{{ $project['category'] }}</span>
                                        </div>
                                        <div class="{{ $label }} grid grid-cols-1 items-center gap-2 text-center sm:grid-cols-[1fr_auto_1fr_auto_1fr]">
                                            @foreach ($project['tags'] as $tag)
                                                @php $isCore = $loop->iteration === 2; @endphp
                                                <div @class(['bg-white p-2', 'border-2 border-eccentric-blue' => $isCore, 'border border-black/30' => ! $isCore])>
                                                    <span @class(['block text-[10px]', 'text-eccentric-blue' => $isCore, $muted => ! $isCore])>Layer {{ sprintf('%02d', $loop->iteration) }}</span>
                                                    <span class="font-semibold">{{ $tag }}</span>
                                                </div>
                                                @unless ($loop->last)
                                                    <span class="hidden font-bold text-eccentric-blue sm:inline" aria-hidden="true">---&gt;</span>
                                                @endunless
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <ul class="flex flex-wrap items-center gap-3 border-t border-black/10 pt-4">
                                    @foreach ($project['types'] as $type)
                                        <li class="{{ $chip }}">{{ $deliverableTypes[$type] }}</li>
                                    @endforeach
                                    @foreach ($project['tags'] as $tag)
                                        <li class="{{ $chip }}">{{ $tag }}</li>
                                    @endforeach
                                </ul>
                            </div>

                            <!-- Legacy: Preview and actions -->
                            <div @class(['order-first flex flex-col gap-6 lg:col-span-5', 'lg:order-2' => $loop->odd, 'lg:order-1' => $loop->even])>
                                <div class="image-hover image-hover-subtle relative overflow-hidden border border-black/20 bg-black">
                                    <img src="{{ $project['image_url'] }}" alt="{{ $project['name'] }} website preview" width="1200" height="571" @unless ($loop->first) loading="lazy" @endunless decoding="async" class="block aspect-[2.1/1] w-full object-cover object-top">
                                    <span class="{{ $label }} absolute bottom-3 left-3 border border-black bg-white/95 px-3 py-1">{{ $domain($project) }}</span>
                                </div>

                                <dl class="grid grid-cols-[1.7fr_1fr_1fr] gap-2 sm:gap-3">
                                    @foreach ([
                                        ['Category', $project['category'], true],
                                        ['Case study', $project['has_case_study'] ? 'PDF' : 'Soon', false],
                                        ['Website', isset($project['url']) ? 'Live' : 'Private', false],
                                    ] as [$term, $value, $isBlueValue])
                                        <div class="flex min-w-0 flex-col-reverse border border-black bg-white p-3 sm:p-4">
                                            <dt class="{{ $label }} {{ $muted }} mt-1">{{ $term }}</dt>
                                            <dd @class(['text-sm font-bold uppercase [overflow-wrap:anywhere] sm:text-lg lg:text-base xl:text-lg', 'text-eccentric-blue' => $isBlueValue])>{{ $value }}</dd>
                                        </div>
                                    @endforeach
                                </dl>

                                <div class="flex flex-col gap-3 sm:flex-row lg:flex-col xl:flex-row">
                                    <button type="button" class="flex flex-1 cursor-pointer items-center justify-center gap-2 bg-black py-3 text-xs tracking-[0.08em] text-white uppercase transition-colors hover:bg-eccentric-blue disabled:cursor-default disabled:bg-black/20" data-case-study-trigger data-project-name="{{ $project['name'] }}" data-pdf-url="{{ $project['has_case_study'] ? $project['pdf_url'] : '' }}" @disabled(! $project['has_case_study'])>
                                        <span>{{ $project['has_case_study'] ? 'View Case Study' : 'Case study coming soon' }}</span>{!! $svg($arrowPath) !!}
                                    </button>
                                    @isset($project['url'])
                                        <a href="{{ $project['url'] }}" target="_blank" rel="noopener" class="flex flex-1 items-center justify-center gap-2 border-2 border-black bg-white py-2.5 text-xs tracking-[0.08em] uppercase transition-colors hover:bg-black hover:text-white">
                                            Visit Web {!! $svg($externalPath) !!}
                                        </a>
                                    @endisset
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <x-case-study-modal />

        <x-work-testimonials />

        <!-- Legacy: INDUSTRY CTA -->
        <section class="border-b border-black/10 bg-white py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-12">
                <div class="flex flex-col items-center justify-between gap-8 border-2 border-black bg-white p-6 sm:p-8 lg:flex-row lg:p-12" data-reveal>
                    <div class="flex max-w-2xl flex-col gap-3">
                        <span class="{{ $label }} inline-flex items-center gap-2 text-eccentric-blue"><span class="size-2 bg-eccentric-blue"></span>Industry-matched work</span>
                        <h2 class="text-3xl leading-tight font-bold uppercase sm:text-4xl">Want to see work in your industry?</h2>
                        <p class="{{ $muted }}">Ask on the call. We’ll pull the closest match and walk you through how it was built.</p>
                    </div>
                    <div class="flex w-full shrink-0 flex-col items-stretch gap-4 sm:flex-row sm:items-center lg:w-auto">
                        <a href="#contact" class="border-2 border-eccentric-blue bg-eccentric-blue px-6 py-4 text-center text-xs tracking-[0.08em] text-white uppercase transition-colors hover:bg-white hover:text-eccentric-blue">Book a Call</a>
                        <a href="{{ route('services') }}" class="border-2 border-black bg-white px-6 py-4 text-center text-xs tracking-[0.08em] uppercase transition-colors hover:bg-black hover:text-white">Explore Services</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Legacy: CONTACT -->
        <section id="contact" class="scroll-mt-6 bg-[#f5f5f7] py-20" aria-labelledby="work-contact-heading">
            <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:gap-16 lg:px-12">
                <div class="lg:col-span-5" data-reveal>
                    <span class="{{ $label }} mb-3 block text-eccentric-blue">Project intake // Contact</span>
                    <h2 id="work-contact-heading" class="mb-5 text-3xl leading-tight font-bold uppercase sm:text-4xl">Let’s discuss your needs.</h2>
                    <p class="mb-8 max-w-md leading-relaxed {{ $muted }}">Want to see work in your industry specifically? Ask on the call. We’ll pull the closest match.</p>

                    <ul class="space-y-3">
                        @foreach (['Reply within one business day, in any timezone', 'Industry-matched case studies shared on the call', 'Clear scope and timeline before any commitment'] as $promise)
                            <li class="flex items-center gap-3 border border-black/10 bg-white p-4 text-sm">
                                <span class="text-eccentric-blue">{!! $svg('M4 12l6 6L20 6') !!}</span>{{ $promise }}
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-8">
                        <x-book-call-button size="large" href="/contact" />
                    </div>
                </div>

                <div class="border-2 border-black bg-white p-6 sm:p-10 lg:col-span-7" data-reveal>
                    <h3 class="mb-1 text-2xl uppercase">Tell us about your project</h3>
                    <p class="mb-6 text-sm {{ $muted }}">We’ll take it from there.</p>

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="return_to" value="work">

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <label class="{{ $label }} {{ $muted }} block">Full name *
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Your name" required maxlength="255" autocomplete="name" class="{{ $field }}">
                            </label>
                            <label class="{{ $label }} {{ $muted }} block">Email address *
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="you@company.com" required maxlength="255" autocomplete="email" class="{{ $field }}">
                            </label>
                        </div>

                        <label class="{{ $label }} {{ $muted }} block">Industry
                            <select name="industry" class="{{ $field }}">
                                <option value="">Choose your industry</option>
                                @foreach (\App\Http\Requests\StoreContactMessageRequest::INDUSTRIES as $value => $industryLabel)
                                    <option value="{{ $value }}" @selected(old('industry') === $value)>{{ $industryLabel }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label class="{{ $label }} {{ $muted }} block">Project brief *
                            <textarea name="message" rows="4" placeholder="What friction do you want gone? Share the goal and the problem you’re solving." required maxlength="5000" class="{{ $field }} resize-y">{{ old('message') }}</textarea>
                        </label>

                        <div class="flex items-center gap-2 pt-1">
                            <input type="checkbox" id="work-terms" required class="size-4 shrink-0 accent-eccentric-blue">
                            <label for="work-terms" class="text-xs text-black/80">I understand and agree to the terms &amp; conditions.</label>
                        </div>

                        <x-recaptcha />

                        <button type="submit" class="flex w-full cursor-pointer items-center justify-center gap-2 bg-eccentric-blue py-4 text-xs tracking-[0.08em] text-white uppercase transition-colors hover:bg-black">
                            <span>Submit Now</span>{!! $svg($externalPath) !!}
                        </button>

                        @if (session('status') === 'contact-message-sent')
                            <p class="border-l-4 border-black bg-eccentric-blue px-3.5 py-3 text-sm text-white" role="status">Thank you. Your project details are in. We'll be in touch shortly.</p>
                        @elseif ($errors->any())
                            <ul class="border-l-4 border-[#d33] bg-[#fdf2f2] px-3.5 py-3 text-sm text-[#a11]" role="alert">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </form>
                </div>
            </div>
        </section>
    </div>
--}}
@endsection

