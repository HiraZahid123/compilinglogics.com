@extends('layouts.site')

@section('title', 'Forcoach — Detailed Case Study — Compiling Logics')
@section('description', 'A Next.js operating system built for independent Pilates, Lagree, and yoga instructors teaching across multiple studios — unifying schedules, mixed-rate earnings analytics, and branded invoicing.')
@section('robots', 'noindex, nofollow')
@section('landing-chrome', 'true')

@php
    $projectUrl = $project['url'] ?? 'https://forcoach.io';
    $liveHost = parse_url($projectUrl, PHP_URL_HOST) ?: 'forcoach.io';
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
                    CASE STUDY // COACHING &amp; VERTICAL SAAS
                </span>
            </div>

            <div class="flex max-w-3xl flex-col gap-gutter-md">
                <h1 class="font-display lp-display text-balance text-pure-white">
                    Forcoach — <span class="text-dark-on-primary-container">Multi-Studio SaaS OS</span>
                </h1>
                <p class="max-w-prose font-body lp-body-lg text-pretty text-pure-white">
                    A Next.js operating system built for independent Pilates, Lagree, and yoga instructors teaching across multiple studios—replacing scattered apps and spreadsheets with unified schedules, mixed-rate earnings analytics, and one-click branded invoicing.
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
                    <span class="font-headline lp-headline-md tabular-nums text-pure-white">3+ Studios</span>
                    <span class="font-body lp-body text-dark-on-surface-variant">Pilates, Lagree &amp; yoga coaches</span>
                </div>

                <div class="flex flex-col justify-between gap-gutter-sm rounded-sm border border-dark-outline-variant bg-dark-surface-container p-gutter-lg">
                    <span class="font-label lp-label-sm uppercase text-dark-on-surface-variant">MONETIZATION</span>
                    <span class="font-headline lp-headline-md tabular-nums text-dark-on-primary-container">15-Day Trial</span>
                    <span class="font-body lp-body text-dark-on-surface-variant">Single all-inclusive Stripe plan</span>
                </div>

                <div class="flex flex-col justify-between gap-gutter-sm rounded-sm border border-dark-outline-variant bg-dark-surface-container p-gutter-lg">
                    <span class="font-label lp-label-sm uppercase text-dark-on-surface-variant">ARCHITECTURE</span>
                    <span class="font-headline lp-headline-md text-pure-white">Next.js SaaS</span>
                    <span class="font-body lp-body text-dark-on-surface-variant">Google Calendar + Stripe</span>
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
                    <span class="font-body lp-body text-light-on-surface">Coaching &amp; Personal Development — Practice Management</span>
                </div>
                <div class="flex flex-col gap-gutter-xs rounded-sm border border-light-outline-variant bg-light-surface p-gutter-md">
                    <span class="font-label lp-label-sm uppercase text-eccentric-blue">PRODUCT TYPE</span>
                    <span class="font-body lp-body text-light-on-surface">Multi-studio scheduling, earnings tracking &amp; invoicing SaaS</span>
                </div>
                <div class="flex flex-col gap-gutter-xs rounded-sm border border-light-outline-variant bg-light-surface p-gutter-md">
                    <span class="font-label lp-label-sm uppercase text-eccentric-blue">USER ROLES</span>
                    <span class="font-body lp-body text-light-on-surface">Instructor / Coach subscriber; studio invoice recipient</span>
                </div>
                <div class="flex flex-col gap-gutter-xs rounded-sm border border-light-outline-variant bg-light-surface p-gutter-md">
                    <span class="font-label lp-label-sm uppercase text-eccentric-blue">ENGAGEMENT &amp; ROLE</span>
                    <span class="font-body lp-body text-light-on-surface-variant">Engagement, direct role &amp; team split: to confirm from records</span>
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
                    Replacing Spreadsheets With <span class="text-eccentric-blue">One Operating System</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-gutter-lg lg:grid-cols-2">
                <article class="flex flex-col gap-gutter-md rounded-sm border border-light-outline-variant bg-light-surface p-gutter-xl">
                    <div class="flex items-center justify-between">
                        <span class="font-label lp-label-sm uppercase text-light-on-surface-variant">BUSINESS PROBLEM &amp; REQUIREMENT</span>
                        <span class="material-symbols-outlined text-[24px] text-light-on-surface-variant" aria-hidden="true">error_outline</span>
                    </div>
                    <h3 class="font-headline lp-headline-md text-light-on-surface">
                        Scattered Apps, Manual Tallying &amp; Mixed-Rate Invoicing Errors
                    </h3>
                    <ul class="flex flex-col gap-gutter-md border-t border-light-outline-variant pt-gutter-xs">
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-light-on-surface-variant" aria-hidden="true">close</span>
                            <p class="font-body lp-body text-light-on-surface-variant">
                                Independent instructors teaching across 3+ studios had to juggle separate studio apps, manually tally hours from scattered calendars, and guess monthly income.
                            </p>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-light-on-surface-variant" aria-hidden="true">close</span>
                            <p class="font-body lp-body text-light-on-surface-variant">
                                Building separate invoices from scratch for each studio—especially when some pay hourly and others pay per class—was tedious and error-prone.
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
                        Unified Schedule, Automatic Earnings Rollup &amp; One-Click Invoicing
                    </h3>
                    <ul class="flex flex-col gap-gutter-md border-t border-light-outline-variant pt-gutter-xs">
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-eccentric-blue" aria-hidden="true">check_circle</span>
                            <p class="font-body lp-body text-light-on-surface">
                                Built a Next.js SaaS dashboard unifying multi-studio calendars via Google Calendar integration or CSV import with automatic class timing.
                            </p>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-eccentric-blue" aria-hidden="true">check_circle</span>
                            <p class="font-body lp-body text-light-on-surface">
                                Implemented per-studio compensation rules (hourly and per-class), inactive studio archiving without history loss, and one-click branded PDF invoicing.
                            </p>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-eccentric-blue" aria-hidden="true">check_circle</span>
                            <p class="font-body lp-body text-light-on-surface">
                                Added Stripe-backed 15-day free trial and single all-inclusive subscription billing.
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
                        Three Core Instructor <span class="text-eccentric-blue">Workflows</span>
                    </h2>
                </div>
                <p class="max-w-md font-body lp-body text-light-on-surface-variant">
                    Select a workflow below to inspect how Forcoach consolidates schedules, models mixed compensation, and generates studio invoices.
                </p>
            </div>

            {{-- Interactive workflow switcher + product preview --}}
            <div class="grid grid-cols-1 items-stretch gap-gutter-lg lg:grid-cols-12">
                <div class="flex flex-col justify-between gap-gutter-md lg:col-span-5">
                    <button type="button" data-workflow="0" aria-pressed="true" class="workflow-btn flex flex-col gap-gutter-xs rounded-sm border border-eccentric-blue bg-light-primary-container p-gutter-lg text-left transition-colors duration-150">
                        <span class="flex w-full items-center justify-between">
                            <span data-wf-label class="font-label lp-label-sm uppercase text-eccentric-blue">WORKFLOW 01 // UNIFIED CALENDAR</span>
                            <span data-wf-icon class="material-symbols-outlined text-[20px] text-eccentric-blue" aria-hidden="true">calendar_month</span>
                        </span>
                        <span class="font-title lp-title text-light-on-surface">Google Calendar Sync &amp; CSV Import</span>
                        <span class="font-body lp-body text-light-on-surface-variant">
                            Coaches connect Google Calendar or upload a CSV of classes to consolidate sessions from every studio into one unified schedule with daily, weekly, monthly, and per-studio rollups.
                        </span>
                    </button>

                    <button type="button" data-workflow="1" aria-pressed="false" class="workflow-btn flex flex-col gap-gutter-xs rounded-sm border border-light-outline-variant bg-light-surface p-gutter-lg text-left transition-colors duration-150 hover:border-eccentric-blue">
                        <span class="flex w-full items-center justify-between">
                            <span data-wf-label class="font-label lp-label-sm uppercase text-light-on-surface-variant">WORKFLOW 02 // EARNINGS ANALYTICS</span>
                            <span data-wf-icon class="material-symbols-outlined text-[20px] text-light-on-surface-variant" aria-hidden="true">payments</span>
                        </span>
                        <span class="font-title lp-title text-light-on-surface">Mixed Compensation &amp; Real-Time Analytics</span>
                        <span class="font-body lp-body text-light-on-surface-variant">
                            Add studios with contact details, reference IDs, and hourly (e.g., €45/hr) or per-class (e.g., €38/class) rates. Inactive studios preserve historical classes and earnings.
                        </span>
                    </button>

                    <button type="button" data-workflow="2" aria-pressed="false" class="workflow-btn flex flex-col gap-gutter-xs rounded-sm border border-light-outline-variant bg-light-surface p-gutter-lg text-left transition-colors duration-150 hover:border-eccentric-blue">
                        <span class="flex w-full items-center justify-between">
                            <span data-wf-label class="font-label lp-label-sm uppercase text-light-on-surface-variant">WORKFLOW 03 // INVOICING &amp; BILLING</span>
                            <span data-wf-icon class="material-symbols-outlined text-[20px] text-light-on-surface-variant" aria-hidden="true">receipt_long</span>
                        </span>
                        <span class="font-title lp-title text-light-on-surface">One-Click Branded Invoicing &amp; Stripe Trial</span>
                        <span class="font-body lp-body text-light-on-surface-variant">
                            Pick a studio and billing date range to generate a branded PDF invoice in one click. Single-tier all-inclusive SaaS access via a 15-day Stripe free trial.
                        </span>
                    </button>
                </div>

                <div class="flex flex-col gap-gutter-md lg:col-span-7">
                    <div class="flex h-full flex-col justify-between overflow-hidden rounded-sm border border-light-outline-variant bg-light-surface">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-light-outline-variant bg-light-surface-container-low p-gutter-md">
                            <span id="wf-badge" class="font-label lp-label-sm uppercase text-eccentric-blue">WORKFLOW 01 // UNIFIED SCHEDULE &amp; ROLLUPS</span>
                            <span id="wf-role" class="font-label lp-label-md text-light-on-surface-variant">Role: Instructor / Coach</span>
                        </div>

                        {{-- Product walkthrough video --}}
                        <div class="relative overflow-hidden bg-deep-black">
                            <video
                                id="wf-video"
                                class="h-80 w-full bg-deep-black object-contain"
                                preload="metadata"
                                playsinline
                            >
                                <source src="{{ asset('videos/case-studies/forcoach/forcoach.mp4') }}" type="video/mp4">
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
                                    aria-label="Play Forcoach walkthrough video"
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
                                Consolidate Every Studio Calendar Into One Automatic Timeline
                            </h3>
                            <p id="wf-desc" class="font-body lp-body text-light-on-surface-variant">
                                Coaches connect Google Calendar or upload a CSV of classes to pull sessions from 3+ studios into one schedule. Class durations are timed automatically with daily, weekly, monthly, and per-studio rollups.
                            </p>
                            <div class="flex items-center gap-gutter-sm border-t border-light-outline-variant pt-gutter-xs">
                                <span class="material-symbols-outlined text-[18px] text-eccentric-blue" aria-hidden="true">rule</span>
                                <span id="wf-rule" class="font-label lp-label-md text-light-on-surface">
                                    Rule: Supports daily, weekly, monthly, and per-studio rollups without duplicate manual entry.
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Product visuals pair (placeholders until imagery is supplied) --}}
            <div class="grid grid-cols-1 items-stretch gap-gutter-lg lg:grid-cols-2">
                <figure class="flex flex-col overflow-hidden rounded-sm border border-light-outline-variant bg-light-surface">
                    <div class="relative h-64 overflow-hidden bg-light-surface-container">
                        <img src="{{ asset('images/case-studies/forcoach/app-calendar-month-desktop.png') }}" alt="Forcoach multi-studio calendar month view" class="h-full w-full object-cover object-top" loading="lazy">
                    </div>
                    <figcaption class="flex flex-col gap-gutter-xs border-t border-light-outline-variant p-gutter-lg">
                        <span class="font-label lp-label-sm uppercase text-eccentric-blue">SCREEN 01 // SCHEDULE &amp; EARNINGS</span>
                        <span class="font-title lp-title text-light-on-surface">Unified Multi-Studio Calendar &amp; Income Rollups</span>
                    </figcaption>
                </figure>

                <figure class="flex flex-col overflow-hidden rounded-sm border border-light-outline-variant bg-light-surface">
                    <div class="relative h-64 overflow-hidden bg-light-surface-container">
                        <img src="{{ asset('images/case-studies/forcoach/app-studios-desktop.png') }}" alt="Forcoach studios management view" class="h-full w-full object-cover object-top" loading="lazy">
                    </div>
                    <figcaption class="flex flex-col gap-gutter-xs border-t border-light-outline-variant p-gutter-lg">
                        <span class="font-label lp-label-sm uppercase text-eccentric-blue">SCREEN 02 // ONE-CLICK INVOICING</span>
                        <span class="font-title lp-title text-light-on-surface">Mixed Hourly &amp; Per-Class Studio Rate Billing</span>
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
                    <h3 class="font-title lp-title text-light-on-surface">Verified Architecture &amp; APIs</h3>
                    <dl class="flex flex-col gap-gutter-sm border-t border-light-outline-variant pt-gutter-sm">
                        <div>
                            <dt class="font-label lp-label-md text-light-on-surface">Frontend</dt>
                            <dd class="font-body lp-body text-light-on-surface-variant">Next.js (verified via X-Powered-By on forcoach.io)</dd>
                        </div>
                        <div>
                            <dt class="font-label lp-label-md text-light-on-surface">APIs &amp; Integrations</dt>
                            <dd class="font-body lp-body text-light-on-surface-variant">Google Calendar API, CSV parser, Stripe subscriptions, PDF invoice generator</dd>
                        </div>
                        <div>
                            <dt class="font-label lp-label-md text-light-on-surface">Auth &amp; Security</dt>
                            <dd class="font-body lp-body text-light-on-surface-variant">HTTPS active, OAuth calendar scopes, Stripe-handled billing &amp; trial gating</dd>
                        </div>
                        <div>
                            <dt class="font-label lp-label-md text-light-on-surface">Backend / DB / Hosting</dt>
                            <dd class="font-body lp-body text-light-on-surface-variant">To confirm from project records (AI: N/A)</dd>
                        </div>
                    </dl>
                </article>

                <article class="flex flex-col gap-gutter-md rounded-sm border border-eccentric-blue bg-light-surface-container-lowest p-gutter-xl">
                    <span class="font-label lp-label-sm uppercase text-eccentric-blue">KEY TECHNICAL CHALLENGE</span>
                    <h3 class="font-title lp-title text-light-on-surface">Accurate Rate Matching &amp; Historical Preservation</h3>
                    <p class="font-body lp-body text-light-on-surface-variant">
                        Matching synced Google Calendar events and CSV imports accurately to studio compensation rules (hourly vs. per-class) while preserving historical rates whenever studios go inactive or rates change over time.
                    </p>
                    <div class="mt-auto rounded-sm border border-blue-border bg-light-primary-container p-gutter-md">
                        <span class="font-label lp-label-md text-light-on-primary-container">
                            Implementation decision &amp; DB schema: to confirm from project records.
                        </span>
                    </div>
                </article>

                <article class="flex flex-col gap-gutter-md rounded-sm border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
                    <span class="font-label lp-label-sm uppercase text-eccentric-blue">CONTRIBUTION &amp; GOVERNANCE</span>
                    <h3 class="font-title lp-title text-light-on-surface">Scope &amp; Confidentiality Limits</h3>
                    <div class="flex flex-col gap-gutter-sm border-t border-light-outline-variant pt-gutter-sm">
                        <div>
                            <span class="block font-label lp-label-md text-light-on-surface">Direct vs. Team Contribution</span>
                            <span class="font-body lp-body text-light-on-surface-variant">To confirm from project records.</span>
                        </div>
                        <div>
                            <span class="block font-label lp-label-md text-light-on-surface">Confidentiality Limits</span>
                            <span class="font-body lp-body text-light-on-surface-variant">Public SaaS features and pricing are shareable; instructor earnings data and private source code remain confidential.</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- ============ 9, 10, 11 & 12. RESULTS, TESTIMONIALS, SUMMARY & KEYWORDS ============ --}}
    <section id="evidence" class="bg-deep-black py-section-lg text-pure-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-page-margin">
            <div class="flex flex-wrap items-end justify-between gap-gutter-lg">
                <div class="flex max-w-2xl flex-col gap-gutter-sm">
                    <span class="font-label lp-label-sm uppercase text-dark-on-primary-container">04 // RESULTS, EVIDENCE &amp; PROOF POINTS</span>
                    <h2 class="font-headline lp-headline-lg text-pure-white">
                        Live SaaS Feedback &amp; <span class="text-dark-on-primary-container">Project Summary</span>
                    </h2>
                </div>
                <a href="{{ $projectUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-gutter-xs font-label lp-label-lg text-dark-on-primary-container hover:underline underline-offset-4">
                    <span>{{ $projectUrl }}</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                </a>
            </div>

            {{-- Instructor testimonials displayed on the live site --}}
            <div class="grid grid-cols-1 items-stretch gap-gutter-md sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex flex-col justify-between gap-gutter-md rounded-sm border border-dark-outline-variant bg-dark-surface-container-low p-gutter-lg">
                    <p class="font-body lp-body text-dark-on-surface-variant">
                        "Unified Google Calendar sync and automatic hours tracking eliminated Sunday spreadsheet tallying across studios."
                    </p>
                    <div class="border-t border-dark-outline-variant pt-gutter-sm">
                        <span class="block font-title lp-title text-pure-white">Sofia M.</span>
                        <span class="font-label lp-label-md text-dark-on-primary-container">Pilates Instructor</span>
                    </div>
                </div>

                <div class="flex flex-col justify-between gap-gutter-md rounded-sm border border-dark-outline-variant bg-dark-surface-container-low p-gutter-lg">
                    <p class="font-body lp-body text-dark-on-surface-variant">
                        "Handling both hourly and per-class studio rates in one dashboard makes monthly income crystal clear."
                    </p>
                    <div class="border-t border-dark-outline-variant pt-gutter-sm">
                        <span class="block font-title lp-title text-pure-white">Chloe R.</span>
                        <span class="font-label lp-label-md text-dark-on-primary-container">Lagree Coach</span>
                    </div>
                </div>

                <div class="flex flex-col justify-between gap-gutter-md rounded-sm border border-dark-outline-variant bg-dark-surface-container-low p-gutter-lg">
                    <p class="font-body lp-body text-dark-on-surface-variant">
                        "Generating a branded PDF invoice per studio in one click saves hours at every month-end billing cycle."
                    </p>
                    <div class="border-t border-dark-outline-variant pt-gutter-sm">
                        <span class="block font-title lp-title text-pure-white">James T.</span>
                        <span class="font-label lp-label-md text-dark-on-primary-container">Yoga &amp; Mobility Coach</span>
                    </div>
                </div>

                <div class="flex flex-col justify-between gap-gutter-md rounded-sm border border-dark-outline-variant bg-dark-surface-container-low p-gutter-lg">
                    <p class="font-body lp-body text-dark-on-surface-variant">
                        "Archiving past studios without losing historical earnings keeps my yearly tax and revenue records intact."
                    </p>
                    <div class="border-t border-dark-outline-variant pt-gutter-sm">
                        <span class="block font-title lp-title text-pure-white">Maya L.</span>
                        <span class="font-label lp-label-md text-dark-on-primary-container">Multi-Studio Instructor</span>
                    </div>
                </div>
            </div>

            {{-- Short case study summary & keywords --}}
            <div class="grid grid-cols-1 items-stretch gap-gutter-lg lg:grid-cols-12">
                <div class="flex flex-col gap-gutter-sm rounded-sm border border-dark-outline-variant bg-dark-surface-container p-gutter-xl lg:col-span-7">
                    <span class="font-label lp-label-sm uppercase text-dark-on-primary-container">EXECUTIVE CASE STUDY SUMMARY</span>
                    <p class="font-body lp-body text-pure-white">
                        Forcoach (forcoach.io) is a vertical SaaS operating system built for Pilates, Lagree, and yoga instructors teaching across multiple studios. Verified on the live Next.js platform, it consolidates schedules via Google Calendar sync or CSV import, tracks class hours automatically, calculates earnings across mixed hourly and per-class rates, preserves history for inactive studios, visualizes monthly and yearly income, and generates branded invoices in one click via a 15-day Stripe free trial.
                    </p>
                    <span class="pt-gutter-xs font-label lp-label-md text-dark-on-surface-variant">
                        Note: Paying subscriber count, MRR, DB stack, and hosting provider remain to confirm from project records.
                    </span>
                </div>

                <div class="flex flex-col gap-gutter-md rounded-sm border border-eccentric-blue bg-dark-surface-container p-gutter-xl lg:col-span-5">
                    <span class="font-label lp-label-sm uppercase text-dark-on-primary-container">MATCHING EXPERIENCE &amp; KEYWORDS</span>
                    <div class="flex flex-wrap gap-gutter-sm">
                        @foreach (['Vertical SaaS', 'Next.js', 'Google Calendar API', 'CSV Import', 'Stripe 15-Day Trial', 'One-Click Invoicing', 'Earnings Tracker'] as $keyword)
                            <span class="rounded-xs border border-dark-outline-variant bg-dark-surface-container-high px-2.5 py-1 font-label lp-label-md text-pure-white">{{ $keyword }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ BOTTOM CTA ============ --}}
    <section class="border-b border-blue-border bg-light-primary-container py-section-lg">
        <div class="mx-auto flex max-w-4xl flex-col items-center gap-gutter-md px-page-margin text-center">
            <h2 class="font-headline lp-headline-lg text-light-on-surface">
                Building a Vertical SaaS Platform?
            </h2>
            <p class="max-w-xl font-body lp-body-lg text-light-on-surface-variant">
                From multi-calendar synchronization to mixed-rate billing and Stripe subscriptions, our architects ship production SaaS fast.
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
                badge: 'WORKFLOW 01 // UNIFIED SCHEDULE & ROLLUPS',
                role: 'Role: Instructor / Coach',
                title: 'Consolidate Every Studio Calendar Into One Automatic Timeline',
                desc: 'Coaches connect Google Calendar or upload a CSV of classes to pull sessions from 3+ studios into one schedule. Class durations are timed automatically with daily, weekly, monthly, and per-studio rollups.',
                rule: 'Rule: Supports daily, weekly, monthly, and per-studio rollups without duplicate manual entry.'
            },
            {
                badge: 'WORKFLOW 02 // MIXED COMPENSATION & ANALYTICS',
                role: 'Role: Instructor / Coach',
                title: 'Hourly & Per-Class Studio Rules With Real-Time Income Analytics',
                desc: 'Instructors add studios with contact details, reference IDs, and either hourly (e.g., €45/hr) or per-class (e.g., €38/class) rates; earnings update automatically across monthly, yearly, and per-studio breakdowns.',
                rule: 'Rule: Studios can be marked inactive while preserving all historical classes and earnings.'
            },
            {
                badge: 'WORKFLOW 03 // ONE-CLICK INVOICING & STRIPE BILLING',
                role: 'Role: Instructor Subscriber & Studio Recipient',
                title: 'Generate Branded Studio Invoices in One Click',
                desc: 'Coaches pick a studio and billing date range and generate a branded PDF invoice ready to send in one click. Single-tier SaaS access runs on a 15-day free trial billed securely via Stripe.',
                rule: 'Rule: Single all-inclusive tier includes all features; exact PDF library & DB stack to confirm.'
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

