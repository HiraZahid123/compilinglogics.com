@php
    $navigationLinks = [
        ['label' => 'Home', 'url' => route('home'), 'route' => 'home'],
        ['label' => 'Services', 'url' => route('services'), 'route' => 'services'],
        ['label' => 'Work', 'url' => route('work'), 'route' => 'work'],
        ['label' => 'About', 'url' => route('about'), 'route' => 'about'],
        ['label' => 'Contact', 'url' => route('contact'), 'route' => 'contact'],
    ];

    $isCurrent = fn (array $link): bool => request()->routeIs($link['route']);
@endphp

<header class="sticky top-0 z-50 border-b border-[#D5D8E4] bg-white">
    <div class="relative mx-auto grid h-16 max-w-7xl grid-cols-3 items-center px-4 lg:h-auto lg:grid-cols-12 lg:gap-4 lg:px-6 lg:py-3">
        <button type="button" class="group flex size-10 items-center justify-center justify-self-start lg:hidden" aria-label="Toggle menu" aria-controls="mobile-menu" aria-expanded="false" data-menu-toggle>
            <svg class="size-6 group-aria-expanded:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" /></svg>
            <svg class="hidden size-6 group-aria-expanded:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
        </button>

        <nav aria-label="Primary Left" class="col-span-4 hidden items-center gap-6 lg:flex">
            <a href="{{ route('home') }}" @if ($isCurrent($navigationLinks[0])) aria-current="page" @endif class="font-label text-[13px] tracking-[0.05em] uppercase transition-colors hover:text-eccentric-blue aria-[current=page]:font-medium aria-[current=page]:text-eccentric-blue aria-[current=page]:underline aria-[current=page]:underline-offset-4">Home</a>
            <a href="{{ route('services') }}" @if ($isCurrent($navigationLinks[1])) aria-current="page" @endif class="font-label text-[13px] tracking-[0.05em] uppercase transition-colors hover:text-eccentric-blue aria-[current=page]:font-medium aria-[current=page]:text-eccentric-blue aria-[current=page]:underline aria-[current=page]:underline-offset-4">Services</a>
        </nav>

        <div class="flex items-center justify-center justify-self-center lg:col-span-4 lg:justify-self-auto">
            <a href="{{ route('home') }}" class="inline-flex items-center rounded-sm py-1 focus-visible:ring-2 focus-visible:ring-eccentric-blue focus-visible:outline-none" aria-label="Compiling Logics home">
                <img src="{{ asset('images/logo-header.webp') }}" alt="Compiling Logics" class="block h-9 w-auto sm:h-10 lg:h-12" width="196" height="48" fetchpriority="high">
            </a>
        </div>

        <a href="{{ route('contact') }}" class="flex size-10 items-center justify-center justify-self-end rounded-sm bg-eccentric-blue text-white transition-colors hover:bg-[#002388] lg:hidden" aria-label="Contact Compiling Logics">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">mail</span>
        </a>

        <div class="hidden items-center justify-end gap-6 lg:col-span-4 lg:flex">
            <nav aria-label="Primary Right" class="hidden items-center gap-6 lg:flex">
                <a href="{{ route('work') }}" @if ($isCurrent($navigationLinks[2])) aria-current="page" @endif class="font-label text-[13px] tracking-[0.05em] uppercase transition-colors hover:text-eccentric-blue aria-[current=page]:font-medium aria-[current=page]:text-eccentric-blue aria-[current=page]:underline aria-[current=page]:underline-offset-4">Portfolio</a>
                <a href="{{ route('about') }}" @if ($isCurrent($navigationLinks[3])) aria-current="page" @endif class="font-label text-[13px] tracking-[0.05em] uppercase transition-colors hover:text-eccentric-blue aria-[current=page]:font-medium aria-[current=page]:text-eccentric-blue aria-[current=page]:underline aria-[current=page]:underline-offset-4">About</a>
            </nav>

            <a href="{{ route('contact') }}" class="hidden items-center justify-center gap-2 rounded-sm bg-eccentric-blue px-5 py-3 text-xs tracking-[0.05em] text-white uppercase transition-colors hover:bg-[#002388] sm:inline-flex">
                Get in Touch
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_outward</span>
            </a>

        </div>
    </div>

    <div id="mobile-menu" class="absolute inset-x-0 top-full hidden border-b border-black bg-white px-6 pb-6 lg:hidden" data-menu>
        <nav class="flex flex-col" aria-label="Mobile">
            @foreach ($navigationLinks as $link)
                <a href="{{ $link['url'] }}" @if ($isCurrent($link)) aria-current="page" @endif class="border-b border-black/10 py-3 text-sm tracking-[0.08em] uppercase aria-[current=page]:text-eccentric-blue">{{ $link['label'] }}</a>
            @endforeach
        </nav>
        <a href="{{ route('contact') }}" class="mt-5 inline-flex items-center justify-center gap-2 bg-eccentric-blue px-5 py-3 text-xs tracking-[0.05em] text-white uppercase">Get in Touch <span class="material-symbols-outlined text-[18px]">arrow_outward</span></a>
    </div>
</header>
