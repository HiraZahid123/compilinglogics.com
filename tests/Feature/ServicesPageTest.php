<?php

it('renders the services design sections in order', function () {
    $this->get(route('services'))
        ->assertOk()
        ->assertSeeInOrder([
            'Engineering Services Built for',
            'Autonomous', 'RAG Pipelines',
            'Web Application Development',
            'Mobile App Development',
            'UI/UX Design Systems',
            'Vertical Solutions',
            'Partner With You',
            'Have a Project in Mind?',
        ], escape: false);
});

it('gives every service section an anchor that the quick-jump tiles and site links use', function () {
    $html = $this->get(route('services'))->getContent();

    foreach (['ai-automation', 'web-platforms', 'mobile-apps', 'ui-ux'] as $anchor) {
        expect($html)->toContain('id="'.$anchor.'"')
            ->toContain('href="#'.$anchor.'"');
    }

    expect($this->get(route('about'))->getContent())
        ->toContain('href="'.route('services').'#ai-automation"')
        ->toContain('href="'.route('services').'#web-platforms"');
});

it('marks services as the current page in the navigation', function () {
    $currentServicesLink = '/href="'.preg_quote(route('services'), '/').'"\s+aria-current="page"/';

    expect($this->get(route('services'))->getContent())->toMatch($currentServicesLink)
        ->and($this->get(route('home'))->getContent())->not->toMatch($currentServicesLink);
});

it('sends every call to action to the working inquiry form on the home page', function () {
    $html = $this->get(route('services'))->getContent();

    expect(substr_count($html, 'href="'.route('home').'#contact"'))->toBe(4);
});
