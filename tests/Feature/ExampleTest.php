<?php

it('returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

it('renders the landing page sections with real projects and reviews', function () {
    $this->get('/')
        ->assertSeeInOrder(['Power Modern Business', 'Trusted by teams worldwide', 'Services Built to', 'Why Compiling Logics', 'Delivering Measurable', 'How We Build From', 'Successfully Delivered', 'Technologies We', 'Clients Say', 'Common', 'How Can We Help You?', 'Have a Project in Mind?'], escape: false)
        ->assertSeeInOrder(['Kids Health Club', 'Otelogia', 'DropPR.ai', 'ForCoach'])
        ->assertSeeInOrder(['Lou', 'Amanda', 'Eduardo'])
        ->assertSee('data-case-study-trigger', escape: false)
        ->assertSee('data-case-study-modal', escape: false)
        ->assertSee('href="'.route('services').'#ai-automation"', escape: false)
        ->assertSee('href="'.route('work').'"', escape: false)
        ->assertDontSee('hello@compilinglogics.com');
});

it('posts the landing page inquiry form to the contact handler and returns to it', function () {
    $html = $this->get('/')->getContent();

    expect($html)->toContain('action="'.route('contact.store').'"')
        ->toContain('name="return_to" value="home"')
        ->toContain('name="industry"')
        ->toContain('name="pillars[]"');

    $this->post(route('contact.store'), [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'industry' => 'hospitality',
        'pillars' => ['Web Application'],
        'message' => 'We need a booking portal.',
        'return_to' => 'home',
    ])->assertRedirect(route('home').'#contact')
        ->assertSessionHas('status', 'contact-message-sent');
});

it('marks home as the current page and keeps the mobile menu in the header', function () {
    $html = $this->get('/')->getContent();

    expect($html)->toMatch('/href="'.preg_quote(route('home'), '/').'"\s+aria-current="page"/')
        ->toContain('data-menu-toggle')
        ->toContain('data-menu');
});

it('shows the new footer with company links and contact email', function () {
    $this->get(route('about'))
        ->assertSee('Global 24/7 Operations')
        ->assertSee('href="mailto:info@compilinglogics.com"', escape: false)
        ->assertSee('href="https://www.linkedin.com/company/compiling-logics/"', escape: false);
});

it('keeps the site header on every page and uses the landing footer on home and services only', function (string $routeName, bool $hasLandingFooter) {
    $html = $this->get(route($routeName))->getContent();

    expect($html)->toContain('Systems online · 24/7 accessible')
        ->toContain('images/logo-header.webp')
        ->not->toContain('images/logo-landing.webp');

    $hasLandingFooter
        ? expect($html)->toContain('images/logo-landing-white.webp')
        : expect($html)->not->toContain('images/logo-landing-white.webp');
})->with([
    ['home', true],
    ['services', true],
    ['work', false],
    ['about', false],
    ['contact', false],
]);

it('plays the hero video only after the page loads, with a poster first', function () {
    $html = $this->get('/')->getContent();

    expect($html)->toContain('data-hero-video')
        ->toContain('poster="'.asset('images/home/hero-poster.webp').'"')
        ->toContain('data-src="'.asset('videos/home/hero.mp4').'"')
        ->toContain('data-src-mobile="'.asset('videos/home/hero-mobile.mp4').'"')
        ->toContain('preload="none"')
        ->not->toMatch('/<video[^>]*\ssrc=/')
        ->toContain('Where <span class="text-[#DDE1FF]">Logic &amp; AI</span> Power Modern Business');

    expect(public_path('videos/home/hero.mp4'))->toBeFile()
        ->and(public_path('videos/home/hero-mobile.mp4'))->toBeFile();
});
