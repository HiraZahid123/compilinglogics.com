@extends('layouts.site')

@section('title', 'Kids Health Hub — Detailed Case Study — Compiling Logics')
@section('description', 'An Australia-wide child healthcare directory connecting families with paediatric allied health and therapy providers, with practical location, telehealth, and availability filters plus tiered annual practice listings.')
@section('robots', 'noindex, nofollow')
@section('landing-chrome', 'true')

@php
    $projectUrl = $project['url'] ?? 'https://kidshealthhub.com.au';
    $liveHost = parse_url($projectUrl, PHP_URL_HOST) ?: 'kidshealthhub.com.au';
    $previewImage = asset('images/work/kids-health-club.webp');
@endphp

@section('content')
<div class="bg-light-surface font-electrolize text-light-on-surface">
    {{-- ============ 1. HERO & PROJECT SNAPSHOT ============ --}}
    <section id="snapshot" class="relative overflow-hidden border-b border-dark-outline-variant bg-deep-black text-pure-white">
        <img src="{{ asset('images/about/about.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 size-full object-cover object-center opacity-95">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-black/35 via-eccentric-blue/20 to-black/55" aria-hidden="true"></div>

        <div class="relative z-10 mx-auto flex max-w-7xl flex-col gap-gutter-xl px-page-margin py-section-lg">
            <div class="flex flex-wrap items-center justify-between gap-gutter-md">
                <a href="{{ route('work') }}" class="inline-flex items-center gap-gutter-xs font-label lp-label-md text-dark-on-primary-container hover:underline underline-offset-4">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Back to Portfolio</span>
                </a>
                <span class="rounded-xs border border-eccentric-blue bg-dark-surface-container px-3 py-1 font-label lp-label-sm uppercase text-dark-on-primary-container">
                    CASE STUDY // HEALTHCARE &amp; DIRECTORY
                </span>
            </div>

            <div class="flex max-w-3xl flex-col gap-gutter-md">
                <h1 class="font-display lp-display text-balance text-pure-white">
                    Kids Health Hub — <span class="text-dark-on-primary-container">Paediatric Provider Directory</span>
                </h1>
                <p class="max-w-prose font-body lp-body-lg text-pretty text-pure-white">
                    An Australia-wide child healthcare directory helping families find trusted paediatric clinicians without calling multiple clinics or navigating fragmented waitlists—with practical location, telehealth, and availability filters, plus tiered annual memberships for practices.
                </p>
                <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
                    <a href="{{ $projectUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-gutter-sm rounded-sm bg-light-primary px-gutter-lg py-3 font-label lp-label-lg text-light-on-primary transition-colors duration-150 hover:bg-light-on-primary-container focus-visible:ring-2 focus-visible:ring-pure-white focus-visible:outline-none">
                        <span>Visit Live Product</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                    </a>

                    <a href="#workflows" class="inline-flex items-center justify-center gap-gutter-sm rounded-sm border border-pure-white bg-dark-surface-container px-gutter-lg py-3 font-label lp-label-lg text-pure-white transition-colors duration-150 hover:bg-dark-surface-container-high focus-visible:ring-2 focus-visible:ring-pure-white focus-visible:outline-none">
                        <span>Explore Core Workflows</span>
                    </a>
                </div>
            </div>

            {{-- 4-column project snapshot bento --}}
            <div class="grid grid-cols-1 items-stretch gap-gutter-md sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex flex-col justify-between gap-gutter-sm rounded-sm border border-eccentric-blue bg-dark-surface-container p-gutter-lg">
                    <span class="font-label lp-label-sm uppercase text-dark-on-primary-container">LIVE STATUS</span>
                    <span class="font-headline lp-headline-md tabular-nums text-pure-white">HTTP 200</span>
                    <span class="font-body lp-body text-dark-on-surface-variant">Verified live at {{ $liveHost }}</span>
                </div>

                <div class="flex flex-col justify-between gap-gutter-sm rounded-sm border border-dark-outline-variant bg-dark-surface-container p-gutter-lg">
                    <span class="font-label lp-label-sm uppercase text-dark-on-surface-variant">TARGET USERS</span>
                    <span class="font-headline lp-headline-md text-pure-white">Families &amp; Practices</span>
                    <span class="font-body lp-body text-dark-on-surface-variant">Australian parents &amp; paediatric clinicians</span>
                </div>

                <div class="flex flex-col justify-between gap-gutter-sm rounded-sm border border-dark-outline-variant bg-dark-surface-container p-gutter-lg">
                    <span class="font-label lp-label-sm uppercase text-dark-on-surface-variant">MEMBERSHIPS</span>
                    <span class="font-headline lp-headline-md tabular-nums text-dark-on-primary-container">$140–$450/yr</span>
                    <span class="font-body lp-body text-dark-on-surface-variant">Tiered annual practice listing plans</span>
                </div>

                <div class="flex flex-col justify-between gap-gutter-sm rounded-sm border border-dark-outline-variant bg-dark-surface-container p-gutter-lg">
                    <span class="font-label lp-label-sm uppercase text-dark-on-surface-variant">ARCHITECTURE</span>
                    <span class="font-headline lp-headline-md text-pure-white">PHP 8.3 + Apache</span>
                    <span class="font-body lp-body text-dark-on-surface-variant">Server-rendered web application</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ STRUCTURED PROJECT SNAPSHOT RECORD BAR ============ --}}
    <section class="border-b border-light-outline-variant bg-light-surface-container-low py-section-sm">
        <div class="mx-auto max-w-7xl px-page-margin">
            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex flex-col gap-gutter-xs rounded-sm border border-light-outline-variant bg-light-surface p-gutter-md">
                    <span class="font-label lp-label-sm uppercase text-eccentric-blue">INDUSTRY &amp; SUBCATEGORY</span>
                    <span class="font-body lp-body text-light-on-surface">Healthcare — Patient Management</span>
                </div>
                <div class="flex flex-col gap-gutter-xs rounded-sm border border-light-outline-variant bg-light-surface p-gutter-md">
                    <span class="font-label lp-label-sm uppercase text-eccentric-blue">PRODUCT TYPE</span>
                    <span class="font-body lp-body text-light-on-surface">Web directory and provider discovery platform</span>
                </div>
                <div class="flex flex-col gap-gutter-xs rounded-sm border border-light-outline-variant bg-light-surface p-gutter-md">
                    <span class="font-label lp-label-sm uppercase text-eccentric-blue">USER ROLES</span>
                    <span class="font-body lp-body text-light-on-surface">Families / parents (browse &amp; enquire); practices (manage listings)</span>
                </div>
                <div class="flex flex-col gap-gutter-xs rounded-sm border border-light-outline-variant bg-light-surface p-gutter-md">
                    <span class="font-label lp-label-sm uppercase text-eccentric-blue">ENGAGEMENT &amp; ROLE</span>
                    <span class="font-body lp-body text-light-on-surface-variant">Engagement, direct role &amp; team split: to confirm from project records</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ 2 & 3. BUSINESS PROBLEM & SOLUTION DELIVERED ============ --}}
    <section id="problem-solution" class="modular-grid-bg border-b border-light-outline-variant bg-light-surface py-section-lg">
        <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-page-margin">
            <div class="flex max-w-4xl flex-col gap-gutter-sm">
                <span class="font-label lp-label-sm uppercase text-eccentric-blue">01 // PROBLEM &amp; SOLUTION</span>
                <h2 class="font-headline lp-headline-lg text-light-on-surface">
                    Ending Fragmented Clinic Search With <span class="text-eccentric-blue">One Trusted Directory</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-gutter-lg lg:grid-cols-2">
                <article class="flex flex-col gap-gutter-md rounded-sm border border-light-outline-variant bg-light-surface p-gutter-xl">
                    <div class="flex items-center justify-between">
                        <span class="font-label lp-label-sm uppercase text-light-on-surface-variant">BUSINESS PROBLEM &amp; REQUIREMENT</span>
                        <span class="material-symbols-outlined text-[24px] text-light-on-surface-variant" aria-hidden="true">error_outline</span>
                    </div>
                    <h3 class="font-headline lp-headline-md text-light-on-surface">
                        Fragmented Directories, Repeated Calls &amp; Unclear Waitlists
                    </h3>
                    <ul class="flex flex-col gap-gutter-md border-t border-light-outline-variant pt-gutter-xs">
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-light-on-surface-variant" aria-hidden="true">close</span>
                            <p class="font-body lp-body text-light-on-surface-variant">
                                Families searching for child healthcare clinicians faced fragmented clinic directories, repeated phone calls, long waitlists, and unclear provider availability.
                            </p>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-light-on-surface-variant" aria-hidden="true">close</span>
                            <p class="font-body lp-body text-light-on-surface-variant">
                                Parents needed practical filtering by location, telehealth availability, immediate availability, and specific areas of paediatric experience.
                            </p>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-light-on-surface-variant" aria-hidden="true">close</span>
                            <p class="font-body lp-body text-light-on-surface-variant">
                                Allied health practices and solo practitioners needed a focused channel to present disciplines, availability, and service descriptions directly to families.
                            </p>
                        </li>
                    </ul>
                </article>

                <article class="flex flex-col gap-gutter-md rounded-sm border border-eccentric-blue bg-light-surface p-gutter-xl">
                    <div class="flex items-center justify-between">
                        <span class="font-label lp-label-sm uppercase text-eccentric-blue">SOLUTION DELIVERED</span>
                        <span class="material-symbols-outlined text-[24px] text-eccentric-blue" aria-hidden="true">verified</span>
                    </div>
                    <h3 class="font-headline lp-headline-md text-light-on-surface">
                        An Australia-Wide Directory With Practical Filters &amp; Tiered Listings
                    </h3>
                    <ul class="flex flex-col gap-gutter-md border-t border-light-outline-variant pt-gutter-xs">
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-eccentric-blue" aria-hidden="true">check_circle</span>
                            <p class="font-body lp-body text-light-on-surface">
                                Built an Australia-wide child healthcare directory organizing providers by speciality, location, telehealth availability, and immediate availability.
                            </p>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-eccentric-blue" aria-hidden="true">check_circle</span>
                            <p class="font-body lp-body text-light-on-surface">
                                Implemented structured provider profile pages and speciality browsing across nine core paediatric categories.
                            </p>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-eccentric-blue" aria-hidden="true">check_circle</span>
                            <p class="font-body lp-body text-light-on-surface">
                                Added tiered annual practice listing packages ($140–$450 AUD/year) with DIY profile update capabilities and enquiry routing.
                            </p>
                        </li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    {{-- ============ 4 & 5. MAIN FEATURES, WORKFLOWS & PRODUCT VISUALS ============ --}}
    <section id="workflows" class="border-b border-light-outline-variant bg-light-surface-container-low py-section-lg">
        <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-page-margin">
            <div class="flex flex-wrap items-end justify-between gap-gutter-lg">
                <div class="flex max-w-2xl flex-col gap-gutter-sm">
                    <span class="font-label lp-label-sm uppercase text-eccentric-blue">02 // MAIN FEATURES &amp; WORKFLOWS</span>
                    <h2 class="font-headline lp-headline-lg text-light-on-surface">
                        Three Core Directory <span class="text-eccentric-blue">Workflows</span>
                    </h2>
                </div>
                <p class="max-w-md font-body lp-body text-light-on-surface-variant">
                    Select a workflow below to inspect how Kids Health Hub helps families discover providers and practices manage their listings.
                </p>
            </div>

            {{-- Interactive workflow switcher + product preview --}}
            <div class="grid grid-cols-1 items-stretch gap-gutter-lg lg:grid-cols-12">
                <div class="flex flex-col justify-between gap-gutter-md lg:col-span-5">
                    <button type="button" data-workflow="0" aria-pressed="true" class="workflow-btn flex flex-col gap-gutter-xs rounded-sm border border-eccentric-blue bg-light-primary-container p-gutter-lg text-left transition-colors duration-150">
                        <span class="flex w-full items-center justify-between">
                            <span data-wf-label class="font-label lp-label-sm uppercase text-eccentric-blue">WORKFLOW 01 // PROVIDER DISCOVERY</span>
                            <span data-wf-icon class="material-symbols-outlined text-[20px] text-eccentric-blue" aria-hidden="true">search</span>
                        </span>
                        <span class="font-title lp-title text-light-on-surface">Speciality &amp; Location Discovery</span>
                        <span class="font-body lp-body text-light-on-surface-variant">
                            Families open the directory, choose a speciality such as Speech Pathology or Occupational Therapy, or filter by Search Near Me, Available Now, and Telehealth to compare provider profiles.
                        </span>
                    </button>

                    <button type="button" data-workflow="1" aria-pressed="false" class="workflow-btn flex flex-col gap-gutter-xs rounded-sm border border-light-outline-variant bg-light-surface p-gutter-lg text-left transition-colors duration-150 hover:border-eccentric-blue">
                        <span class="flex w-full items-center justify-between">
                            <span data-wf-label class="font-label lp-label-sm uppercase text-light-on-surface-variant">WORKFLOW 02 // PRACTICE LISTINGS</span>
                            <span data-wf-icon class="material-symbols-outlined text-[20px] text-light-on-surface-variant" aria-hidden="true">storefront</span>
                        </span>
                        <span class="font-title lp-title text-light-on-surface">Practice Listing &amp; Membership Tiers</span>
                        <span class="font-body lp-body text-light-on-surface-variant">
                            Practices choose a listing package — Solo $140, Standard $250, or Featured $450 AUD/yr — submit business details and disciplines, and manage their profile.
                        </span>
                    </button>

                    <button type="button" data-workflow="2" aria-pressed="false" class="workflow-btn flex flex-col gap-gutter-xs rounded-sm border border-light-outline-variant bg-light-surface p-gutter-lg text-left transition-colors duration-150 hover:border-eccentric-blue">
                        <span class="flex w-full items-center justify-between">
                            <span data-wf-label class="font-label lp-label-sm uppercase text-light-on-surface-variant">WORKFLOW 03 // CONTENT &amp; ENQUIRIES</span>
                            <span data-wf-icon class="material-symbols-outlined text-[20px] text-light-on-surface-variant" aria-hidden="true">forum</span>
                        </span>
                        <span class="font-title lp-title text-light-on-surface">Community Content &amp; Family Enquiries</span>
                        <span class="font-body lp-body text-light-on-surface-variant">
                            Families browse educational blog articles and send enquiries directly to listed practices, while providers respond without middleman friction.
                        </span>
                    </button>
                </div>

                <div class="flex flex-col gap-gutter-md lg:col-span-7">
                    <div class="flex h-full flex-col justify-between overflow-hidden rounded-sm border border-light-outline-variant bg-light-surface">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-light-outline-variant bg-light-surface-container-low p-gutter-md">
                            <span id="wf-badge" class="font-label lp-label-sm uppercase text-eccentric-blue">WORKFLOW 01 // SPECIALITY &amp; LOCATION DISCOVERY</span>
                            <span id="wf-role" class="font-label lp-label-md text-light-on-surface-variant">Role: Families &amp; Parents</span>
                        </div>

                        {{-- Product walkthrough video --}}
                        <div class="relative overflow-hidden bg-deep-black">
                            <video
                                id="wf-video"
                                class="h-80 w-full bg-deep-black object-cover"
                                preload="metadata"
                                poster="{{ asset('images/case-studies/kidshealthclub/admin-dashboard-desktop.png') }}"
                                playsinline
                            >
                                <source src="{{ asset('videos/case-studies/kidshealthclub/kidshealthclub.mp4') }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>

                            <div id="wf-video-overlay" class="absolute inset-0 flex items-center justify-center overflow-hidden">
                                {{-- Subtle darkening so the bright product screen doesn't compete with the control --}}
                                <div class="pointer-events-none absolute inset-0 bg-black/35" aria-hidden="true"></div>
                                {{-- Bottom gradient for caption legibility --}}
                                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent" aria-hidden="true"></div>

                                {{-- Centered circular play button, YouTube/Vimeo-style --}}
                                <button
                                    id="wf-video-play"
                                    type="button"
                                    class="relative flex size-16 items-center justify-center rounded-full bg-white/95 text-eccentric-blue shadow-lg backdrop-blur transition duration-200 hover:scale-105 hover:bg-eccentric-blue hover:text-pure-white focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-black/50 focus-visible:outline-none"
                                    aria-label="Play Kids Health Hub walkthrough video"
                                >
                                    <span class="material-symbols-outlined translate-x-[1px] text-[30px]" aria-hidden="true">play_arrow</span>
                                </button>

                                {{-- Caption --}}
                                <span class="absolute bottom-4 left-4 inline-flex items-center gap-2 font-label lp-label-sm uppercase text-white/90">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">play_circle</span>
                                    Product Walkthrough
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-gutter-sm p-gutter-lg">
                            <h3 id="wf-title" class="font-title lp-title text-light-on-surface">
                                Find the Right Paediatric Provider by Speciality, Location &amp; Availability
                            </h3>
                            <p id="wf-desc" class="font-body lp-body text-light-on-surface-variant">
                                Parents filter providers by speciality, "Search Near Me", "Available Now", and "Telehealth", then compare structured profiles across nine paediatric therapy categories.
                            </p>
                            <div class="flex items-center gap-gutter-sm border-t border-light-outline-variant pt-gutter-xs">
                                <span class="material-symbols-outlined text-[18px] text-eccentric-blue" aria-hidden="true">rule</span>
                                <span id="wf-rule" class="font-label lp-label-md text-light-on-surface">
                                    Rule: Supports both in-person and telehealth service flags; exact matching logic to confirm from the codebase.
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Product visuals pair (placeholder for second until imagery is supplied) --}}
            <div class="grid grid-cols-1 items-stretch gap-gutter-lg lg:grid-cols-2">
                <figure class="flex flex-col overflow-hidden rounded-sm border border-light-outline-variant bg-light-surface">
                    <div class="relative h-64 overflow-hidden bg-light-surface-container">
                        <img src="{{ asset('images/case-studies/kidshealthclub/admin-cover-card-desktop.png') }}" alt="Kids Health Hub provider discovery view" class="h-full w-full object-cover object-top" loading="lazy">
                    </div>
                    <figcaption class="flex flex-col gap-gutter-xs border-t border-light-outline-variant p-gutter-lg">
                        <span class="font-label lp-label-sm uppercase text-eccentric-blue">SCREEN 01 // DISCOVERY &amp; FILTERING</span>
                        <span class="font-title lp-title text-light-on-surface">Australia-Wide Paediatric Provider Directory</span>
                    </figcaption>
                </figure>

                <figure class="flex flex-col overflow-hidden rounded-sm border border-light-outline-variant bg-light-surface">
                    <div class="relative h-64 overflow-hidden bg-light-surface-container">
                        <img src="{{ asset('images/case-studies/kidshealthclub/admin-dashboard-desktop.png') }}" alt="Kids Health Hub practice listing and membership view" class="h-full w-full object-cover object-top" loading="lazy">
                    </div>
                    <figcaption class="flex flex-col gap-gutter-xs border-t border-light-outline-variant p-gutter-lg">
                        <span class="font-label lp-label-sm uppercase text-eccentric-blue">SCREEN 02 // PRACTICE LISTINGS</span>
                        <span class="font-title lp-title text-light-on-surface">Tiered Annual Membership &amp; Self-Service Profiles</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- ============ 6, 7 & 8. TECHNICAL IMPLEMENTATION, CHALLENGES & CONTRIBUTIONS ============ --}}
    <section id="architecture" class="border-b border-light-outline-variant bg-light-surface py-section-lg">
        <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-page-margin">
            <div class="flex max-w-2xl flex-col gap-gutter-sm">
                <span class="font-label lp-label-sm uppercase text-eccentric-blue">03 // TECHNICAL IMPLEMENTATION &amp; DECISIONS</span>
                <h2 class="font-headline lp-headline-lg text-light-on-surface">
                    Stack, Security &amp; <span class="text-eccentric-blue">Engineering Boundaries</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-gutter-lg lg:grid-cols-3">
                <article class="flex flex-col gap-gutter-md rounded-sm border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
                    <span class="font-label lp-label-sm uppercase text-eccentric-blue">TECHNICAL STACK</span>
                    <h3 class="font-title lp-title text-light-on-surface">Verified Architecture &amp; Stack</h3>
                    <dl class="flex flex-col gap-gutter-sm border-t border-light-outline-variant pt-gutter-sm">
                        <div>
                            <dt class="font-label lp-label-md text-light-on-surface">Frontend</dt>
                            <dd class="font-body lp-body text-light-on-surface-variant">HTML/CSS/JS server-rendered web interface (framework to confirm)</dd>
                        </div>
                        <div>
                            <dt class="font-label lp-label-md text-light-on-surface">Backend</dt>
                            <dd class="font-body lp-body text-light-on-surface-variant">PHP 8.3.37 (verified via X-Powered-By header)</dd>
                        </div>
                        <div>
                            <dt class="font-label lp-label-md text-light-on-surface">Hosting &amp; DevOps</dt>
                            <dd class="font-body lp-body text-light-on-surface-variant">Apache web server (verified via Server header)</dd>
                        </div>
                        <div>
                            <dt class="font-label lp-label-md text-light-on-surface">APIs &amp; Integrations</dt>
                            <dd class="font-body lp-body text-light-on-surface-variant">Payment processing and email notifications not publicly exposed — to confirm</dd>
                        </div>
                    </dl>
                </article>

                <article class="flex flex-col gap-gutter-md rounded-sm border border-eccentric-blue bg-light-surface-container-lowest p-gutter-xl">
                    <span class="font-label lp-label-sm uppercase text-eccentric-blue">KEY TECHNICAL CHALLENGE</span>
                    <h3 class="font-title lp-title text-light-on-surface">Multi-Discipline Taxonomy &amp; Tiered Listing Permissions</h3>
                    <p class="font-body lp-body text-light-on-surface-variant">
                        Structuring a multi-discipline provider taxonomy, availability filters, and tiered listing permissions without overwhelming parents — while letting practices self-manage profiles safely.
                    </p>
                    <div class="mt-auto rounded-sm border border-blue-border bg-light-primary-container p-gutter-md">
                        <span class="font-label lp-label-md text-light-on-primary-container">
                            Implementation decisions &amp; database schema: to confirm from project records.
                        </span>
                    </div>
                </article>

                <article class="flex flex-col gap-gutter-md rounded-sm border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
                    <span class="font-label lp-label-sm uppercase text-eccentric-blue">CONTRIBUTION &amp; GOVERNANCE</span>
                    <h3 class="font-title lp-title text-light-on-surface">Scope &amp; Confidentiality Limits</h3>
                    <div class="flex flex-col gap-gutter-sm border-t border-light-outline-variant pt-gutter-sm">
                        <div>
                            <span class="block font-label lp-label-md text-light-on-surface">Direct vs. Team Contribution</span>
                            <span class="font-body lp-body text-light-on-surface-variant">To confirm from project records (founded by Annika, Speech Pathologist, per public About page; engineering team split to confirm).</span>
                        </div>
                        <div>
                            <span class="block font-label lp-label-md text-light-on-surface">Confidentiality Limits</span>
                            <span class="font-body lp-body text-light-on-surface-variant">Public directory content and pricing tiers are shareable; internal metrics and source code remain confidential.</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- ============ 9, 10, 11 & 12. RESULTS, EVIDENCE, SUMMARY & KEYWORDS ============ --}}
    <section id="evidence" class="bg-deep-black py-section-lg text-pure-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-page-margin">
            <div class="flex flex-wrap items-end justify-between gap-gutter-lg">
                <div class="flex max-w-2xl flex-col gap-gutter-sm">
                    <span class="font-label lp-label-sm uppercase text-dark-on-primary-container">04 // RESULTS, EVIDENCE &amp; PROOF POINTS</span>
                    <h2 class="font-headline lp-headline-lg text-pure-white">
                        Verified Evidence &amp; <span class="text-dark-on-primary-container">Project Summary</span>
                    </h2>
                </div>
                <a href="{{ $projectUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-gutter-xs font-label lp-label-lg text-dark-on-primary-container hover:underline underline-offset-4">
                    <span>{{ $projectUrl }}</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                </a>
            </div>

            {{-- Verified proof points --}}
            <div class="grid grid-cols-1 items-stretch gap-gutter-md sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex flex-col justify-between gap-gutter-md rounded-sm border border-dark-outline-variant bg-dark-surface-container-low p-gutter-lg">
                    <p class="font-body lp-body text-dark-on-surface-variant">
                        A live public directory serving Australian families and paediatric practices across nine listed therapy disciplines.
                    </p>
                    <div class="border-t border-dark-outline-variant pt-gutter-sm">
                        <span class="block font-title lp-title text-pure-white">Live Public Directory</span>
                        <span class="font-label lp-label-md text-dark-on-primary-container">Verified Outcome</span>
                    </div>
                </div>

                <div class="flex flex-col justify-between gap-gutter-md rounded-sm border border-dark-outline-variant bg-dark-surface-container-low p-gutter-lg">
                    <p class="font-body lp-body text-dark-on-surface-variant">
                        Annual plans of $140, $250, and $450 AUD/year, with additional profession categories at $50 AUD per category per year.
                    </p>
                    <div class="border-t border-dark-outline-variant pt-gutter-sm">
                        <span class="block font-title lp-title text-pure-white">Tiered Annual Pricing</span>
                        <span class="font-label lp-label-md text-dark-on-primary-container">Verified Pricing</span>
                    </div>
                </div>

                <div class="flex flex-col justify-between gap-gutter-md rounded-sm border border-dark-outline-variant bg-dark-surface-container-low p-gutter-lg">
                    <p class="font-body lp-body text-dark-on-surface-variant">
                        Speech pathology, PBS, occupational therapy, play therapy, psychology, physiotherapy, paediatrics, dietetics and support workers.
                    </p>
                    <div class="border-t border-dark-outline-variant pt-gutter-sm">
                        <span class="block font-title lp-title text-pure-white">Nine+ Specialities</span>
                        <span class="font-label lp-label-md text-dark-on-primary-container">Directory Coverage</span>
                    </div>
                </div>

                <div class="flex flex-col justify-between gap-gutter-md rounded-sm border border-dark-outline-variant bg-dark-surface-container-low p-gutter-lg">
                    <p class="font-body lp-body text-dark-on-surface-variant">
                        A server-rendered web application confirmed via the X-Powered-By and Server response headers.
                    </p>
                    <div class="border-t border-dark-outline-variant pt-gutter-sm">
                        <span class="block font-title lp-title text-pure-white">PHP 8.3 on Apache</span>
                        <span class="font-label lp-label-md text-dark-on-primary-container">Technical Evidence</span>
                    </div>
                </div>
            </div>

            {{-- Short case study summary & keywords --}}
            <div class="grid grid-cols-1 items-stretch gap-gutter-lg lg:grid-cols-12">
                <div class="flex flex-col gap-gutter-sm rounded-sm border border-dark-outline-variant bg-dark-surface-container p-gutter-xl lg:col-span-7">
                    <span class="font-label lp-label-sm uppercase text-dark-on-primary-container">EXECUTIVE CASE STUDY SUMMARY</span>
                    <p class="font-body lp-body text-pure-white">
                        Kids Health Hub (kidshealthhub.com.au) is an Australian child healthcare directory connecting families with paediatric clinicians across speech pathology, occupational therapy, psychology, positive behaviour support, physiotherapy, and related specialties. Built on a PHP backend running on Apache, the platform addresses the difficulty parents face when calling multiple clinics and navigating unclear waitlists by offering practical filters for location, telehealth, and current availability. Practices list under tiered annual memberships ($140–$450 AUD/year) with self-service profile updates and direct family enquiries.
                    </p>
                    <span class="pt-gutter-xs font-label lp-label-md text-dark-on-surface-variant">
                        Note: Internal engineering ownership, database architecture, and traffic metrics remain to confirm from project records. Full EHR/EMR and telehealth video consultation are not evidenced on the public site.
                    </span>
                </div>

                <div class="flex flex-col gap-gutter-md rounded-sm border border-eccentric-blue bg-dark-surface-container p-gutter-xl lg:col-span-5">
                    <span class="font-label lp-label-sm uppercase text-dark-on-primary-container">MATCHING EXPERIENCE &amp; KEYWORDS</span>
                    <div class="flex flex-wrap gap-gutter-sm">
                        @foreach (['Healthcare Directory', 'Paediatric Therapy', 'Allied Health', 'Provider Search', 'Telehealth Filter', 'Practice Listings', 'PHP 8.3', 'Apache'] as $keyword)
                            <span class="rounded-xs border border-dark-outline-variant bg-dark-surface-container-high px-2.5 py-1 font-label lp-label-md text-pure-white">{{ $keyword }}</span>
                        @endforeach
                    </div>
                    <p class="pt-gutter-xs font-label lp-label-md text-dark-on-surface-variant">
                        Best fit: healthcare directories, multi-tier listing platforms, and Australia-focused health tech web applications.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ BOTTOM CTA ============ --}}
    <section class="border-b border-blue-border bg-light-primary-container py-section-lg">
        <div class="mx-auto flex max-w-4xl flex-col items-center gap-gutter-md px-page-margin text-center">
            <h2 class="font-headline lp-headline-lg text-light-on-surface">
                Building a Healthcare Directory or Marketplace?
            </h2>
            <p class="max-w-xl font-body lp-body-lg text-light-on-surface-variant">
                From speciality search and availability filters to tiered memberships and enquiry routing, we ship directory platforms that families and practices trust.
            </p>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-gutter-sm rounded-sm bg-light-primary px-gutter-xl py-3 font-label lp-label-lg text-light-on-primary transition-colors duration-150 hover:bg-light-on-primary-container">
                <span>Start a Project</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_outward</span>
            </a>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const workflows = [
            {
                badge: 'WORKFLOW 01 // SPECIALITY & LOCATION DISCOVERY',
                role: 'Role: Families & Parents',
                title: 'Find the Right Paediatric Provider by Speciality, Location & Availability',
                desc: 'Parents filter providers by speciality, "Search Near Me", "Available Now", and "Telehealth", then compare structured profiles across nine paediatric therapy categories.',
                rule: 'Rule: Supports both in-person and telehealth service flags; exact matching logic to confirm from the codebase.'
            },
            {
                badge: 'WORKFLOW 02 // PRACTICE LISTING & MEMBERSHIP TIERS',
                role: 'Role: Healthcare Providers & Practices',
                title: 'List a Practice Under a Tiered Annual Membership',
                desc: 'Practices select Solo ($140), Standard ($250), or Featured ($450) AUD/year, submit business details and disciplines, and update their own profile. Additional profession categories are $50 AUD each per year.',
                rule: 'Rule: Payment gateway and renewal automation to confirm from project records.'
            },
            {
                badge: 'WORKFLOW 03 // COMMUNITY CONTENT & FAMILY ENQUIRIES',
                role: 'Role: Families & Providers',
                title: 'Educational Content With Direct Family Enquiries',
                desc: 'Families browse educational blog articles and send enquiries directly to listed practices, while providers respond without middleman friction.',
                rule: 'Rule: Enquiry delivery mechanism and spam/rate-limiting rules to confirm.'
            }
        ];

        const buttons = [...document.querySelectorAll('.workflow-btn')];
        const wfBadge = document.getElementById('wf-badge');
        const wfRole = document.getElementById('wf-role');
        const wfTitle = document.getElementById('wf-title');
        const wfDesc = document.getElementById('wf-desc');
        const wfRule = document.getElementById('wf-rule');

        function selectWorkflow(index) {
            const data = workflows[index];
            if (!data) return;

            wfBadge.textContent = data.badge;
            wfRole.textContent = data.role;
            wfTitle.textContent = data.title;
            wfDesc.textContent = data.desc;
            wfRule.textContent = data.rule;

            buttons.forEach(function (button, buttonIndex) {
                const isActive = buttonIndex === index;
                button.setAttribute('aria-pressed', String(isActive));

                button.classList.toggle('bg-light-primary-container', isActive);
                button.classList.toggle('border-eccentric-blue', isActive);
                button.classList.toggle('bg-light-surface', !isActive);
                button.classList.toggle('border-light-outline-variant', !isActive);

                const label = button.querySelector('[data-wf-label]');
                const icon = button.querySelector('[data-wf-icon]');

                if (label) {
                    label.classList.toggle('text-eccentric-blue', isActive);
                    label.classList.toggle('text-light-on-surface-variant', !isActive);
                }

                if (icon) {
                    icon.classList.toggle('text-eccentric-blue', isActive);
                    icon.classList.toggle('text-light-on-surface-variant', !isActive);
                }
            });
        }

        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                selectWorkflow(Number(button.dataset.workflow));
            });
        });

        selectWorkflow(0);

        const video = document.getElementById('wf-video');
        const videoOverlay = document.getElementById('wf-video-overlay');
        const videoPlay = document.getElementById('wf-video-play');

        if (video && videoOverlay && videoPlay) {
            videoPlay.addEventListener('click', function () {
                videoOverlay.classList.add('hidden');
                video.controls = true;
                video.play().catch(function () {});
            });

            video.addEventListener('pause', function () {
                if (video.ended) return;
                // Keep controls visible while paused mid-play.
            });

            video.addEventListener('ended', function () {
                video.pause();
                video.currentTime = 0;
                video.controls = false;
                video.load();
                videoOverlay.classList.remove('hidden');
            });
        }
    });
</script>
@endsection

