<?php

it('renders the contact form with the design fields', function () {
    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('Start a Conversation That')
        ->assertSee('action="'.route('contact.store').'"', escape: false)
        ->assertSeeInOrder(['name="return_to" value="contact"', 'name="pillars[]"', 'name="name"', 'name="email"', 'name="company_domain"', 'name="industry"', 'name="message"', 'name="tech_stack"', 'name="timeline"'], escape: false);
});

it('offers four solution areas and returns Contact submissions to the inquiry form', function () {
    $html = $this->get(route('contact'))->getContent();

    expect(substr_count($html, 'name="pillars[]"'))->toBe(4)
        ->and($html)->toMatch('/value="AI Agents &amp; RAG"[^>]*checked/')
        ->toContain('name="return_to" value="contact"');
});

it('confirms a sent message', function () {
    $this->withSession(['status' => 'contact-message-sent'])
        ->get(route('contact'))
        ->assertSee('Project brief received')
        ->assertSee('role="status"', escape: false)
        ->assertDontSee('data-sent-popup', escape: false);
});

it('shows a branded alert when mail delivery fails after the brief is saved', function () {
    $this->withSession(['status' => 'contact-message-mail-failed'])
        ->get(route('contact'))
        ->assertSee('Your brief is saved; email is delayed')
        ->assertSee('role="alert"', escape: false)
        ->assertDontSee('data-sent-popup', escape: false);
});

it('shows a branded validation alert with retained form input', function () {
    $this->from(route('contact'))
        ->post(route('contact.store'), ['name' => '', 'email' => 'invalid', 'message' => ''])
        ->assertRedirect(route('contact'))
        ->assertSessionHasErrors(['name', 'email', 'message']);

    $this->get(route('contact'))
        ->assertSee('Please check your project brief')
        ->assertSee('role="alert"', escape: false);
});

it('marks contact as the current page in the navigation', function () {
    $currentContactLink = '/href="'.preg_quote(route('contact'), '/').'"\s+aria-current="page"/';

    expect($this->get(route('contact'))->getContent())->toMatch($currentContactLink)
        ->and($this->get(route('about'))->getContent())->not->toMatch($currentContactLink);
});

it('shows the reCAPTCHA checkbox on every contact form only when a site key is set', function (string $routeName) {
    config(['services.recaptcha.site_key' => 'test-site-key']);
    expect($this->get(route($routeName))->getContent())
        ->toMatch('/<div class="g-recaptcha[^"]*"[^>]*data-sitekey="test-site-key"/')
        ->toContain('<script src="https://www.google.com/recaptcha/api.js" async defer></script>');

    config(['services.recaptcha.site_key' => null]);
    $this->get(route($routeName))->assertDontSee('g-recaptcha', escape: false);
})->with(['home', 'contact', 'work']);

it('shows the shared message sent popup on the home and work form pages', function (string $routeName) {
    $this->withSession(['status' => 'contact-message-sent'])
        ->get(route($routeName))
        ->assertSee('data-sent-popup', escape: false)
        ->assertSee('Message sent successfully');
})->with(['home', 'work']);

it('does not show the message sent popup on a normal visit', function (string $routeName) {
    $this->get(route($routeName))->assertDontSee('data-sent-popup', escape: false);
})->with(['home', 'contact', 'work']);
