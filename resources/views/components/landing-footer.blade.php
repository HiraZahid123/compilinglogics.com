@php
    /*
     * Footer from the landing page design (full white combination mark centred on black),
     * used on the home and services pages.
     */
    $columns = [
        'Pages' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Services', 'url' => route('services')],
            ['label' => 'Portfolio', 'url' => route('work')],
            ['label' => 'Contact', 'url' => route('contact')],
        ],
        'Solutions' => [
            ['label' => 'AI Agents & RAG', 'url' => route('services').'#ai-automation'],
            ['label' => 'Web Platforms', 'url' => route('services').'#web-platforms'],
            ['label' => 'Mobile Apps', 'url' => route('services').'#mobile-apps'],
            ['label' => 'UI/UX Systems', 'url' => route('services').'#ui-ux'],
        ],
    ];

    $heading = 'text-[11px] leading-[14px] tracking-[0.15em] uppercase text-[#DDE1FF]';
    $body = 'text-[14px] leading-[21px]';
@endphp

<footer class="border-t border-[#2B2F40] bg-black py-12 font-electrolize text-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6">
        <div class="flex flex-col items-center gap-4 border-b border-[#2B2F40] pb-8 text-center">
            <a href="{{ route('home') }}" aria-label="Compiling Logics home">
                <img src="{{ asset('images/logo-landing-white.webp') }}" alt="Compiling Logics" width="354" height="245" class="h-24 w-auto max-w-[280px] object-contain sm:h-28 lg:h-32" loading="lazy">
            </a>
            <p class="text-[12px] leading-[17px] tracking-[0.05em] text-[#B8BCCB]">Where The Logics Never Prank</p>
        </div>

        <div class="grid grid-cols-1 gap-8 md:grid-cols-4">
            <div class="flex flex-col gap-2">
                <span class="{{ $heading }}">Mission</span>
                <p class="{{ $body }} text-[#B8BCCB]">24/7 accessible, end-to-end digital solutions across healthcare, real estate, and hospitality.</p>
            </div>

            @foreach ($columns as $title => $links)
                <nav class="flex flex-col gap-2" aria-label="{{ $title }}">
                    <span class="{{ $heading }}">{{ $title }}</span>
                    @foreach ($links as $link)
                        <a href="{{ $link['url'] }}" class="{{ $body }} transition-colors hover:text-[#DDE1FF]">{{ $link['label'] }}</a>
                    @endforeach
                </nav>
            @endforeach

            <div class="flex flex-col gap-2">
                <span class="{{ $heading }}">Contact</span>
                <a href="mailto:info@compilinglogics.com" class="{{ $body }} transition-colors hover:text-[#DDE1FF]">info@compilinglogics.com</a>
                <a href="mailto:compiling.logics@gmail.com" class="{{ $body }} transition-colors hover:text-[#DDE1FF]">compiling.logics@gmail.com</a>
                <span class="{{ $body }} text-[#B8BCCB]">24/7 Global Engineering Desk</span>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#2B2F40] pt-6 text-[12px] leading-[17px] tracking-[0.05em] text-[#B8BCCB]">
            <span>&copy; {{ now()->year }} Compiling Logics. All rights reserved.</span>
            <span>Precision · Reliability · Global · Innovation · Trust</span>
        </div>
    </div>
</footer>
