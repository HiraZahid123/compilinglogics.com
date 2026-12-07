@extends('layouts.site')

@section('title', 'Contact — Compiling Logics')
@section('description', 'Start a conversation with Compiling Logics about AI automation, web applications, mobile apps, and enterprise software.')
@section('landing-chrome', 'true')

@section('content')
<section class="relative overflow-hidden border-b border-[#2B2F40] bg-black text-white lg:min-h-[711px]">
    <img src="{{ asset('images/about/about.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 size-full object-cover object-center opacity-95">
    <div class="absolute inset-0 bg-gradient-to-b from-black/35 via-eccentric-blue/20 to-black/55" aria-hidden="true"></div>

    <div class="relative z-10 mx-auto flex max-w-7xl flex-col justify-center gap-8 px-6 py-20 lg:min-h-[711px] lg:py-28">
        <div class="mx-auto flex max-w-3xl flex-col items-center gap-6 text-center">
            <div class="inline-flex items-center gap-2 rounded-sm border border-eccentric-blue bg-black/60 px-3 py-1.5"><span class="size-2 bg-eccentric-blue"></span><span class="font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">24/7 GLOBAL ENGINEERING DESK</span></div>
            <h1 class="font-headline text-4xl leading-[53px] tracking-[-0.02em] text-white md:text-[48px]">Start a Conversation That <span class="text-[#DDE1FF]">Ships</span></h1>
            <p class="max-w-prose font-body text-base leading-[26px] text-white">Share your workflow bottleneck, product roadmap, or AI automation goal. Our senior engineering leads respond within 2 hours across every timezone.</p>
        </div>

        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['RESPONSE SLA', '< 2 Hours', 'Avg. first engineering reply', 'schedule', false], ['AVAILABILITY', '24/7', 'US, EU & APAC coverage', 'public', false], ['CONFIDENTIALITY', '100%', 'NDA-first project scoping', 'verified_user', true], ['KICKOFF', '48 Hours', 'Discovery to architecture plan', 'rocket_launch', false]] as [$label, $value, $text, $icon, $blue])
                <div class="flex flex-col justify-between gap-3 rounded-sm border {{ $loop->first ? 'border-eccentric-blue' : 'border-[#2B2F40]' }} bg-black/50 p-6">
                    <div class="flex items-center justify-between"><dt class="font-label text-[11px] tracking-[0.15em] {{ $loop->first ? 'text-[#DDE1FF]' : 'text-white' }} uppercase">{{ $label }}</dt><span class="material-symbols-outlined text-[20px] {{ $loop->first || $blue ? 'text-[#DDE1FF]' : 'text-white' }}">{{ $icon }}</span></div>
                    <dd class="font-headline text-2xl tabular-nums {{ $blue ? 'text-[#DDE1FF]' : 'text-white' }}">{{ $value }}</dd>
                    <dd class="font-body text-sm text-white">{{ $text }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>

<section id="project-inquiry" class="modular-grid-bg scroll-mt-24 border-b border-[#D5D8E4] py-20 lg:py-28">
    <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-8 px-6 lg:grid-cols-12">
        <div class="flex flex-col gap-8 rounded-sm border border-[#D5D8E4] bg-white p-6 lg:col-span-7 lg:p-8">
            <div class="flex flex-col gap-2">
                <span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">PROJECT BRIEF</span>
                <h2 class="font-headline text-[28px] leading-[34px] text-black lg:text-[36px] lg:leading-[43px]">Tell Us What You're <span class="text-eccentric-blue">Building</span></h2>
                <p class="font-body text-sm text-[#454651]">Select your solution focus and budget range so the right technical lead reviews your brief.</p>
            </div>

            <form id="contact-form" method="POST" action="{{ route('contact.store') }}" class="flex flex-col gap-6">
                @csrf
                <input type="hidden" name="return_to" value="contact">

                @if (session('status') === 'contact-message-sent')
                    <div class="flex gap-4 border-l-4 border-eccentric-blue bg-[#EDF1FF] p-5 text-[#002388]" role="status" aria-live="polite">
                        <span class="material-symbols-outlined mt-0.5 text-[24px] text-eccentric-blue" aria-hidden="true">check_circle</span>
                        <div><h3 class="font-title text-lg">Project brief received</h3><p class="mt-1 font-body text-sm">Thanks for reaching out. Our team has received your message and will follow up shortly.</p></div>
                    </div>
                @elseif (session('status') === 'contact-message-mail-failed')
                    <div class="flex gap-4 border-l-4 border-[#002388] bg-[#EDF1FF] p-5 text-[#002388]" role="alert" aria-live="assertive">
                        <span class="material-symbols-outlined mt-0.5 text-[24px] text-eccentric-blue" aria-hidden="true">mark_email_unread</span>
                        <div><h3 class="font-title text-lg">Your brief is saved; email is delayed</h3><p class="mt-1 font-body text-sm">Your submission is safely recorded, but our email notification could not be delivered just now. The team can still access your brief.</p></div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="border-l-4 border-eccentric-blue bg-[#F8F9FC] p-5 text-black" role="alert" aria-live="assertive">
                        <h3 class="font-title text-lg text-[#002388]">Please check your project brief</h3>
                        <ul class="mt-2 list-inside list-disc space-y-1 font-body text-sm text-[#454651]">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="flex flex-col gap-3">
                    <span class="font-label text-xs text-black">Solution Focus</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['AI Agents & RAG', 'Web Platform', 'Mobile App', 'UI/UX System'] as $pillar)
                            <label class="cursor-pointer"><input type="radio" name="pillars[]" value="{{ $pillar }}" class="peer sr-only" @checked(old('pillars.0', 'AI Agents & RAG') === $pillar)><span class="inline-flex rounded-sm border border-[#D5D8E4] bg-[#F8F9FC] px-4 py-2 font-label text-xs text-black peer-checked:border-eccentric-blue peer-checked:bg-eccentric-blue peer-checked:text-white">{{ $pillar }}</span></label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <label class="flex flex-col gap-2"><span class="font-label text-xs text-black">Full Name</span><input type="text" name="name" required maxlength="255" value="{{ old('name') }}" placeholder="Dr. Nadia Kareem" autocomplete="name" class="w-full rounded-sm border border-[#D5D8E4] bg-white px-4 py-3 text-sm text-black placeholder:text-[#747688] focus:border-eccentric-blue focus:ring-1 focus:ring-eccentric-blue focus:outline-none"></label>
                    <label class="flex flex-col gap-2"><span class="font-label text-xs text-black">Work Email</span><input type="email" name="email" required maxlength="255" value="{{ old('email') }}" placeholder="nadia@medcore.com" autocomplete="email" class="w-full rounded-sm border border-[#D5D8E4] bg-white px-4 py-3 text-sm text-black placeholder:text-[#747688] focus:border-eccentric-blue focus:ring-1 focus:ring-eccentric-blue focus:outline-none"></label>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <label class="flex flex-col gap-2"><span class="font-label text-xs text-black">Company / Organization</span><input type="text" name="company_domain" maxlength="255" value="{{ old('company_domain') }}" placeholder="MedCore Clinics" class="w-full rounded-sm border border-[#D5D8E4] bg-white px-4 py-3 text-sm text-black placeholder:text-[#747688] focus:border-eccentric-blue focus:ring-1 focus:ring-eccentric-blue focus:outline-none"></label>
                    <label class="flex flex-col gap-2"><span class="font-label text-xs text-black">Industry</span><select name="industry" class="w-full rounded-sm border border-[#D5D8E4] bg-white px-4 py-3 text-sm text-black focus:border-eccentric-blue focus:ring-1 focus:ring-eccentric-blue focus:outline-none"><option value="">Select industry</option>@foreach (\App\Http\Requests\StoreContactMessageRequest::INDUSTRIES as $value => $industry)<option value="{{ $value }}" @selected(old('industry') === $value)>{{ $industry }}</option>@endforeach</select></label>
                </div>

                <label class="flex flex-col gap-2"><span class="font-label text-xs text-black">Project Goals &amp; Timeline</span><textarea name="message" rows="5" required maxlength="5000" placeholder="Describe the workflow you want to automate or the platform you want to launch..." class="w-full resize-y rounded-sm border border-[#D5D8E4] bg-white px-4 py-3 text-sm text-black placeholder:text-[#747688] focus:border-eccentric-blue focus:ring-1 focus:ring-eccentric-blue focus:outline-none">{{ old('message') }}</textarea></label>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <label class="flex flex-col gap-2"><span class="font-label text-xs text-black">Existing Stack</span><input type="text" name="tech_stack" maxlength="500" value="{{ old('tech_stack') }}" placeholder="Laravel, PostgreSQL, AWS" class="w-full rounded-sm border border-[#D5D8E4] bg-white px-4 py-3 text-sm text-black placeholder:text-[#747688] focus:border-eccentric-blue focus:ring-1 focus:ring-eccentric-blue focus:outline-none"></label>
                    <label class="flex flex-col gap-2"><span class="font-label text-xs text-black">Deployment Window</span><select name="timeline" class="w-full rounded-sm border border-[#D5D8E4] bg-white px-4 py-3 text-sm text-black focus:border-eccentric-blue focus:ring-1 focus:ring-eccentric-blue focus:outline-none"><option value="immediate" @selected(old('timeline') === 'immediate')>Under 30 Days</option><option value="quarter" @selected(old('timeline') === 'quarter')>60-90 Days</option><option value="longterm" @selected(old('timeline') === 'longterm')>6+ Months</option><option value="audit" @selected(old('timeline') === 'audit')>Architecture Audit</option></select></label>
                </div>

                <label class="inline-flex items-center gap-3"><input type="checkbox" name="nda" checked class="size-4 rounded-sm border-[#747688] text-eccentric-blue focus:ring-eccentric-blue"><span class="font-body text-sm text-[#454651]">Send mutual NDA before our technical discovery call.</span></label>

                <x-recaptcha />

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-sm bg-eccentric-blue px-6 py-3 font-label text-xs tracking-[0.05em] text-white uppercase transition-colors hover:bg-[#002388]">Send Project Brief <span class="material-symbols-outlined text-[18px]">arrow_outward</span></button>
                    <span class="font-label text-xs text-[#454651]">Protected by 24/7 SLA response</span>
                </div>

            </form>
        </div>

        <div class="flex flex-col gap-6 lg:col-span-5">
            <div class="flex flex-col gap-6 rounded-sm border border-[#D5D8E4] bg-white p-6 lg:p-8">
                <div class="flex flex-col gap-2"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">DIRECT CHANNELS</span><h3 class="font-headline text-2xl text-black">Reach Our Global Desk</h3></div>
                <div class="flex flex-col gap-4">
                    @foreach ([['mail', 'PROJECT INQUIRIES', 'info@compilinglogics.com', 'mailto:info@compilinglogics.com'], ['alternate_email', 'DIRECT EMAIL', 'compiling.logics@gmail.com', 'mailto:compiling.logics@gmail.com'], ['public', 'TIMEZONE COVERAGE', 'US · EU · APAC (24/7 Active)', null]] as [$icon, $label, $value, $url])
                        <div class="flex items-center gap-4 rounded-sm border border-[#D5D8E4] bg-[#F8F9FC] p-4"><span class="material-symbols-outlined text-[22px] text-eccentric-blue">{{ $icon }}</span><div class="flex flex-col"><span class="font-label text-[11px] tracking-[0.15em] text-[#454651] uppercase">{{ $label }}</span>@if ($url)<a href="{{ $url }}" class="font-title text-lg text-black">{{ $value }}</a>@else<span class="font-title text-lg text-black">{{ $value }}</span>@endif</div></div>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-col gap-5 rounded-sm border border-[#2B2F40] bg-black p-6 text-white lg:p-8">
                <div class="flex items-center justify-between"><span class="font-label text-[11px] tracking-[0.15em] text-[#DDE1FF] uppercase">DISCOVERY CALL // 30 MIN</span><span class="material-symbols-outlined text-[20px] text-[#DDE1FF]">calendar_month</span></div>
                <h3 class="font-headline text-2xl">Book a Technical Slot</h3>
                <p class="font-body text-sm text-[#B8BCCB]">Pick a live slot with a solutions architect—no sales pitch, just scope and architecture.</p>
                <div class="flex flex-col gap-2">
                    @foreach ([['Today · 14:00 UTC', true], ['Tomorrow · 10:00 EST', false], ['Thu · 16:00 GST', false]] as [$slot, $selected])
                        <button type="button" class="slot-btn flex items-center justify-between rounded-sm border {{ $selected ? 'border-eccentric-blue' : 'border-[#2B2F40]' }} bg-[#181B26] px-4 py-3 text-left text-white"><span class="font-label text-xs">{{ $slot }}</span><span class="slot-status font-label text-[11px] {{ $selected ? 'text-[#DDE1FF]' : 'text-[#B8BCCB]' }}">{{ $selected ? 'SELECTED' : 'OPEN' }}</span></button>
                    @endforeach
                </div>
                <button id="confirm-slot-btn" type="button" class="inline-flex items-center justify-center gap-2 rounded-sm bg-eccentric-blue px-6 py-3 font-label text-xs text-white uppercase">Reserve Discovery Call <span class="material-symbols-outlined text-[18px]">arrow_outward</span></button>
                <p id="slot-confirmation" class="hidden font-body text-sm text-[#DDE1FF]" role="status">Slot reserved. Check your inbox for the calendar invite and NDA link.</p>
            </div>
        </div>
    </div>
</section>

<section class="border-b border-[#D5D8E4] bg-white py-20 lg:py-28">
    <div class="mx-auto flex max-w-7xl flex-col gap-12 px-6">
        <div class="flex flex-wrap items-end justify-between gap-8"><div class="flex max-w-2xl flex-col gap-3"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">ONBOARDING FLOW</span><h2 class="font-headline text-[28px] leading-[34px] text-black lg:text-[36px] lg:leading-[43px]">What Happens After <span class="text-eccentric-blue">You Reach Out</span></h2></div><p class="max-w-md font-body text-sm text-[#454651]">A clear, deterministic 4-step path from your initial brief to Sprint 1 kickoff.</p></div>
        <div class="grid grid-cols-1 items-center gap-4 lg:grid-cols-11">
            @foreach ([['STEP 01', 'Brief Review', 'Lead architect reviews your scope within 2 hours.', 'bg-[#F8F9FC]', 'border-[#D5D8E4]'], ['STEP 02', 'NDA & Discovery', '30-minute technical alignment on workflows & APIs.', 'bg-[#EDF1FF]', 'border-eccentric-blue'], ['STEP 03', 'Roadmap & Quote', 'Fixed milestones, stack spec, and delivery timeline.', 'bg-[#F8F9FC]', 'border-[#D5D8E4]'], ['STEP 04', 'Sprint 1 Kickoff', 'Dedicated pod starts shipping within 48 hours.', 'bg-black text-white', 'border-black']] as [$step, $title, $text, $bg, $border])
                <div class="lg:col-span-2 flex h-full flex-col gap-3 rounded-sm border {{ $border }} {{ $bg }} p-6"><span class="font-label text-[11px] tracking-[0.15em] {{ str_contains($bg, 'text-white') ? 'text-[#DDE1FF]' : 'text-eccentric-blue' }} uppercase">{{ $step }}</span><h3 class="font-title text-lg {{ str_contains($bg, 'text-white') ? 'text-white' : 'text-black' }}">{{ $title }}</h3><p class="font-body text-sm {{ str_contains($bg, 'text-white') ? 'text-[#B8BCCB]' : 'text-[#454651]' }}">{{ $text }}</p></div>
                @unless ($loop->last)<div class="hidden justify-center lg:flex lg:col-span-1"><span class="text-2xl text-eccentric-blue">→</span></div>@endunless
            @endforeach
        </div>
    </div>
</section>

<section id="contact-faq" class="bg-[#F8F9FC] py-20 lg:py-28">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-6 lg:grid-cols-12">
        <div class="flex flex-col gap-4 lg:col-span-5"><span class="font-label text-[11px] tracking-[0.15em] text-eccentric-blue uppercase">QUICK ANSWERS</span><h2 class="font-headline text-[28px] leading-[34px] text-black lg:text-[36px] lg:leading-[43px]">Before We <span class="text-eccentric-blue">Connect</span></h2><p class="font-body text-sm text-[#454651]">Answers on NDAs, engagement models, and how quickly our pods can start.</p></div>
        <div class="flex flex-col gap-3 lg:col-span-7">
            @foreach ([['Do you sign an NDA before reviewing our idea?', 'Yes. We send a mutual NDA before any architecture review or proprietary workflow walkthrough, and you retain 100% IP and source-code ownership.'], ['What engagement models do you offer?', 'We offer fixed-scope delivery, dedicated engineering pods, and 24/7 SLA retainers for post-launch operations.'], ['How soon can a team start?', 'Discovery begins within 48 hours of sign-off, with weekly milestone demos starting in week one.']] as [$question, $answer])
                <details class="group rounded-sm border border-[#D5D8E4] bg-white open:border-eccentric-blue"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-6"><span class="font-title text-lg text-black">{{ $question }}</span><span class="material-symbols-outlined text-[20px] text-eccentric-blue transition-transform group-open:rotate-45">add</span></summary><div class="border-t border-[#D5D8E4] px-6 pb-6 pt-4"><p class="font-body text-sm text-[#454651]">{{ $answer }}</p></div></details>
            @endforeach
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.slot-btn').forEach(function (button) {
            button.addEventListener('click', function () {
                document.querySelectorAll('.slot-btn').forEach(function (item) {
                    item.classList.remove('border-eccentric-blue'); item.classList.add('border-[#2B2F40]');
                    const status = item.querySelector('.slot-status'); if (status) { status.textContent = 'OPEN'; status.className = 'slot-status font-label text-[11px] text-[#B8BCCB]'; }
                });
                button.classList.remove('border-[#2B2F40]'); button.classList.add('border-eccentric-blue');
                const status = button.querySelector('.slot-status'); if (status) { status.textContent = 'SELECTED'; status.className = 'slot-status font-label text-[11px] text-[#DDE1FF]'; }
            });
        });
        const confirm = document.getElementById('confirm-slot-btn');
        if (confirm) confirm.addEventListener('click', function () { document.getElementById('slot-confirmation')?.classList.remove('hidden'); });
    });
</script>
@endsection
