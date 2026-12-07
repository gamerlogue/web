<?php

declare(strict_types=1);

it('renders the landing page in Italian', function (): void {
    $this->get('/', ['Accept-Language' => 'it-IT,it;q=0.9'])
        ->assertOk()
        ->assertSee('<html lang="it">', false)
        ->assertSeeInOrder([
            'Ogni gioco,',
            'Tutto quello che giochi',
            'Codice aperto.',
            'Porta qui la libreria',
            'Dove vuoi, quando vuoi.',
            'Gamerlogue per iOS',
            'Gioca insieme',
        ])
        ->assertDontSee('landing.', false);
});

it('renders the landing page in English', function (): void {
    $this->get('/', ['Accept-Language' => 'en-US,en;q=0.9'])
        ->assertOk()
        ->assertSee('<html lang="en">', false)
        ->assertSeeInOrder([
            'Every game,',
            'Everything you play',
            'Open code.',
            'Bring the library',
            'Wherever, whenever.',
            'Gamerlogue for iOS',
            'Play together',
        ])
        ->assertDontSee('landing.', false);
});

it('has the same translation keys in every language', function (): void {
    $keys = static fn (string $locale): array => array_keys(Arr::dot(require lang_path("$locale/landing.php")));

    expect($keys('en'))->toEqual($keys('it'));
});

it('keeps the language picked in the switcher over the browser one', function (): void {
    $this->patchJson(route('set-locale'), ['locale' => 'en'])->assertOk();

    $this->get('/', ['Accept-Language' => 'it-IT,it;q=0.9'])
        ->assertSee('<html lang="en">', false)
        ->assertSee('aria-label="Language: English"', false);
});

it('lists the header links in the order of the sections', function (): void {
    $this->get('/')->assertSeeInOrder([
        'href="#funzionalita"', 'href="#privacy"', 'href="#sync"', 'href="#piattaforme"', 'href="#ios"',
        'id="funzionalita"', 'id="privacy"', 'id="sync"', 'id="piattaforme"', 'id="ios"',
    ], false);
});

it('opens GitHub in a new tab', function (): void {
    $this->get('/')
        ->assertSee('href="https://github.com/gamerlogue/app" target="_blank"', false)
        ->assertSee('href="https://github.com/gamerlogue/app/issues" target="_blank"', false);
});

it('links to the repository, the downloads and the web app', function (): void {
    $this->get('/')
        ->assertSee('href="https://github.com/gamerlogue/app"', false)
        ->assertSee('href="' . route('download', 'android') . '"', false)
        ->assertSee('data-href="' . route('download', 'linux') . '"', false)
        ->assertSee('href="https://app.gamerlogue.maicol07.it"', false);
});

it('labels every icon-only button', function (): void {
    $html = $this->get('/')->getContent();

    preg_match_all('/<md-[a-z-]*icon-button\b[^>]*>/', $html, $buttons);

    expect($buttons[0])->not->toBeEmpty()
        ->each->toContain('aria-label="');
});
