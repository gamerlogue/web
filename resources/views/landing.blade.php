@php
    $github = 'https://github.com/gamerlogue/app';
    $issues = $github.'/issues';
    $webApp = (string) config('app.web_app_url');
    $logo = Vite::asset('resources/images/gamerlogue.webp');
    $locale = str_replace('_', '-', app()->getLocale());
    $screens = ['library', 'game', 'calendar', 'profile'];
    $themes = ['system', 'light', 'dark'];
    $locales = ['it', 'en'];
    $navItems = ['discover', 'library', 'calendar', 'profile'];
    $shapes = ['sunny', 'flower', 'cookie'];
    $featureRadii = ['40px', '40px 40px 16px 40px', '40px', '16px 40px 40px 40px'];
    /** Material Symbols for the values the page loops over. */
    $icons = [
        'system' => 'computer', 'light' => 'light_mode', 'dark' => 'dark_mode',
        'phone' => 'mobile', 'tablet' => 'tablet', 'desktop' => 'desktop_windows',
        'discover' => 'explore', 'library' => 'newsstand', 'calendar' => 'calendar_month', 'profile' => 'person',
        'playing' => 'play_circle', 'backlog' => 'bookmark', 'completed' => 'check_circle',
    ];

    /** Mockup data: titles, studios and platforms are proper nouns, so they stay out of the translations. */
    $games = [
        ['title' => 'Hollow Knight: Silksong', 'developer' => 'Team Cherry', 'year' => 2025, 'platforms' => 'Switch 2 · PC', 'rating' => '9', 'hours' => 18, 'scores' => [91, 87, 94], 'cover' => '#386664', 'status' => 'playing'],
        ['title' => 'Clair Obscur: Expedition 33', 'developer' => 'Sandfall Interactive', 'year' => 2025, 'platforms' => 'PS5 · Xbox · PC', 'rating' => '10', 'hours' => 41, 'scores' => [93, 92, 96], 'cover' => '#3F6900', 'status' => 'playing'],
        ['title' => 'Hades II', 'developer' => 'Supergiant Games', 'year' => 2025, 'platforms' => 'PC · Switch', 'rating' => '9', 'hours' => 12, 'scores' => [95, 94, 92], 'cover' => '#8A5A2B', 'status' => 'playing'],
        ['title' => 'Death Stranding 2', 'developer' => 'Kojima Productions', 'year' => 2025, 'platforms' => 'PS5', 'rating' => null, 'hours' => null, 'scores' => [90, 89, 88], 'cover' => '#5A4F8A', 'status' => 'backlog'],
        ['title' => 'Balatro', 'developer' => 'LocalThunk', 'year' => 2024, 'platforms' => 'Android · PC', 'rating' => '10', 'hours' => 64, 'scores' => [90, 91, 95], 'cover' => '#44483D', 'status' => 'completed'],
    ];
    $selectedGame = 1;
    $selected = $games[$selectedGame];
    $gameMeta = static fn (array $game): string => $game['year'].' · '.$game['developer'];
    $calendarCovers = ['#6B5B95', '#2E6E6A', '#8C4A3C', '#476810'];
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('landing.title') }}</title>
    <meta name="description" content="{{ __('landing.description') }}">
    <meta name="color-scheme" content="light dark">
    <link rel="icon" type="image/webp" href="{{ $logo }}">
    {{-- Runs before the first paint, so a saved theme never flashes the system one. --}}
    <script>
        document.documentElement.classList.add('js');
        try {
            const theme = localStorage.getItem('theme');
            if (theme === 'light' || theme === 'dark') document.documentElement.dataset.theme = theme;
        } catch {}
    </script>
    {{ Vite::fonts('google-sans-flex') }}
    @vite(['resources/scss/landing.scss', 'resources/ts/landing.ts'])
</head>
<body data-locale-url="{{ route('set-locale') }}">
<a class="skip-link" href="#main">{{ __('landing.skip') }}</a>

<header class="site-header">
    <div class="container header-inner">
        <a href="#top" class="brand">
            <img src="{{ $logo }}" alt="" width="44" height="44">
            <span>Gamerlogue</span>
        </a>
        <nav class="main-nav hide-compact" aria-label="{{ __('landing.nav.label') }}">
            <md-gb-button color="text" href="#funzionalita">{{ __('landing.nav.features') }}</md-gb-button>
            <md-gb-button color="text" href="#privacy">{{ __('landing.nav.privacy') }}</md-gb-button>
            <md-gb-button color="text" href="#sync">{{ __('landing.nav.sync') }}</md-gb-button>
            <md-gb-button color="text" href="#piattaforme">{{ __('landing.nav.platforms') }}</md-gb-button>
            <md-gb-button color="text" href="#ios">{{ __('landing.nav.ios') }}</md-gb-button>
        </nav>
        <div class="header-actions">
            <md-gb-button color="tonal" size="sm" class="hide-compact" data-menu-trigger="language-menu" aria-haspopup="menu" aria-controls="language-menu" aria-expanded="false" aria-label="{{ __('landing.language.label') }}: {{ __("landing.language.$locale") }}">
                <x-landing.flag :locale="$locale"/>{{ strtoupper($locale) }}
            </md-gb-button>
            <md-gb-menu id="language-menu" class="popup-menu header-menu">
                <md-gb-menu-group checkable="single">
                    @foreach($locales as $option)
                        <md-gb-menu-item data-locale-option="{{ $option }}" lang="{{ $option }}" @if($option === $locale) checked @endif>
                            <x-landing.flag slot="leading" :locale="$option"/>{{ __("landing.language.$option") }}
                        </md-gb-menu-item>
                    @endforeach
                </md-gb-menu-group>
            </md-gb-menu>
            <md-gb-icon-button color="tonal" size="sm" class="hide-compact" data-menu-trigger="theme-menu" data-theme-trigger aria-haspopup="menu" aria-controls="theme-menu" aria-expanded="false" aria-label="{{ __('landing.theme.label') }}" title="{{ __('landing.theme.label') }}">
                @foreach($themes as $theme)
                    <x-landing.icon :name="$icons[$theme]" :data-shows="$theme"/>
                @endforeach
            </md-gb-icon-button>
            <md-gb-menu id="theme-menu" class="popup-menu header-menu">
                <md-gb-menu-group checkable="single">
                    @foreach($themes as $theme)
                        <md-gb-menu-item data-theme-option="{{ $theme }}">
                            <x-landing.icon slot="leading" :name="$icons[$theme]"/>{{ __("landing.theme.{$theme}_short") }}
                        </md-gb-menu-item>
                    @endforeach
                </md-gb-menu-group>
            </md-gb-menu>
            <md-gb-button color="outlined" size="sm" href="{{ $github }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub">
                <x-landing.icon name="code"/><span class="hide-narrow">GitHub</span>
            </md-gb-button>
            <md-gb-button color="filled" size="sm" class="hide-compact" href="{{ $webApp }}">{{ __('landing.nav.open_web_app') }}</md-gb-button>
            <md-gb-icon-button color="tonal" size="sm" class="show-compact" data-menu-open aria-label="{{ __('landing.nav.open_menu') }}" aria-haspopup="dialog" aria-controls="menu">
                <x-landing.icon name="menu" :size="22"/>
            </md-gb-icon-button>
        </div>
    </div>
</header>

<main id="main">
    <section id="top" class="hero container">
        <div class="hero-copy">
            <span class="badge badge-tertiary pop">{{ __('landing.hero.platforms') }}</span>
            <h1 class="display rise" style="--delay: .1s">
                {{ __('landing.hero.title_before') }}<br>
                <span class="underlined">{{ __('landing.hero.title_highlight') }}<svg viewBox="0 0 300 24" preserveAspectRatio="none" aria-hidden="true"><path class="draw" d="M4 14 Q 40 2 76 12 T 148 12 T 220 12 T 296 10"/></svg></span>
                {{ __('landing.hero.title_after') }}
            </h1>
            <p class="lead rise" style="--delay: .25s">{{ __('landing.hero.lead') }}</p>
            <div class="actions rise" style="--delay: .4s">
                <md-gb-button color="filled" size="md" href="#piattaforme">
                    <x-landing.icon name="download" :size="24"/>{{ __('landing.hero.download') }}
                </md-gb-button>
                <md-gb-button color="outlined" size="md" href="{{ $webApp }}">{{ __('landing.hero.try_browser') }}</md-gb-button>
            </div>
            <div class="chips rise" style="--delay: .55s">
                <md-gb-chip color="tonal" href="{{ $github }}" target="_blank" rel="noopener noreferrer">
                    <x-landing.icon slot="icon" name="code" :size="18"/>{{ __('landing.hero.open_source') }}
                </md-gb-chip>
                <md-gb-chip color="outlined" href="#privacy">
                    <x-landing.icon slot="icon" name="lock" :size="18"/>{{ __('landing.hero.local_sync') }}
                </md-gb-chip>
                <span class="badge">{{ __('landing.hero.igdb') }}</span>
            </div>
        </div>

        <div class="hero-stage">
            <x-landing.shape name="cookie" morph class="stage-blob pop"/>
            <x-landing.shape name="flower" spin="spin-r" class="stage-flower floaty"/>
            <x-landing.shape name="sunny" class="stage-sunny floaty"/>
            <div class="float-card float-release scheme-invert floaty hide-compact" aria-hidden="true">
                <x-landing.icon name="notifications" :size="22"/>
                <span><strong>{{ __('landing.hero.release_title') }}</strong>{{ __('landing.hero.release_text') }}</span>
            </div>
            <div class="float-card float-import floaty hide-compact" aria-hidden="true">
                <x-landing.icon name="sync"/>{{ __('landing.hero.imported') }}
            </div>

            <div class="chip-row" role="group" aria-label="{{ __('landing.device.label') }}">
                @foreach(['phone', 'tablet', 'desktop'] as $device)
                    <md-gb-chip type="filter" color="outlined" data-device-option="{{ $device }}" @selected($loop->first)>
                        <x-landing.icon slot="icon" :name="$icons[$device]" :size="18"/>{{ __("landing.device.$device") }}
                    </md-gb-chip>
                @endforeach
            </div>

            <div class="device pop" data-device="phone" data-screen="library" role="region" aria-label="{{ __('landing.device.preview') }}" style="--delay: .35s">
                <div class="device-browserbar" aria-hidden="true">
                    <i></i><i></i><i></i>
                    <span>{{ parse_url($webApp, PHP_URL_HOST) ?: $webApp }}</span>
                </div>
                <div class="device-body">
                    <nav class="app-nav" aria-label="{{ __('landing.device.app_nav') }}">
                        @foreach($navItems as $item)
                            {{-- The mockup has no Discover screen: its item is drawn, not wired. --}}
                            @if($item === 'discover')
                                <span class="app-nav-item" aria-hidden="true">
                            @else
                                <button type="button" class="app-nav-item" data-go="{{ $item }}">
                            @endif
                                <span class="app-nav-indicator">
                                    <x-landing.icon :name="$icons[$item]" class="when-idle"/>
                                    <x-landing.icon :name="$icons[$item]" fill class="when-current"/>
                                </span>
                                <span class="app-nav-label">{{ __("landing.device.nav.$item") }}</span>
                            @if($item === 'discover')
                                </span>
                            @else
                                </button>
                            @endif
                        @endforeach
                    </nav>

                    <section class="app-screen" data-for="library">
                        <div class="app-topbar">
                            <span>{{ __('landing.device.screen.library') }}</span>
                            <x-landing.icon name="search"/>
                        </div>
                        @foreach(collect($games)->groupBy('status', preserveKeys: true) as $status => $sectionGames)
                            <div class="app-section">
                                <div class="app-section-head">
                                    <span class="section-icon">
                                        <x-landing.shape :name="$shapes[$loop->index % count($shapes)]" :spin="false"/>
                                        <x-landing.icon :name="$icons[$status]" :size="14"/>
                                    </span>
                                    <span class="section-title">{{ __("landing.device.status.$status") }}</span>
                                    <span class="count-pill">{{ $sectionGames->count() }}</span>
                                    <span class="see-all">{{ __('landing.device.see_all') }}</span>
                                </div>
                                <div class="carousel">
                                    @foreach($sectionGames as $index => $game)
                                        <button type="button" class="cover-card" style="--cover: {{ $game['cover'] }}; --i: {{ $loop->index }}"
                                                data-game data-title="{{ $game['title'] }}" data-meta="{{ $gameMeta($game) }}"
                                                data-platforms="{{ $game['platforms'] }}" data-scores="{{ implode(',', $game['scores']) }}"
                                                aria-pressed="{{ $index === $selectedGame ? 'true' : 'false' }}">
                                            <x-landing.shape :name="$shapes[$index % 3]" :spin="false" class="cover-art"/>
                                            <span class="cover-badges">
                                                @if($game['rating'])<span>★ {{ $game['rating'] }}</span>@endif
                                                @if($game['hours'])<span>{{ __('landing.device.hours', ['count' => $game['hours']]) }}</span>@endif
                                            </span>
                                            <span class="cover-title">{{ $game['title'] }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </section>

                    <section class="app-screen screen-game" data-for="game" style="--cover: {{ $selected['cover'] }}">
                        <div class="game-banner">
                            <x-landing.shape name="flower" :spin="false"/>
                            <button type="button" class="banner-back" data-go="library" aria-label="{{ __('landing.device.back') }}">
                                <x-landing.icon name="arrow_back"/>
                            </button>
                        </div>
                        <div class="game-cover"><x-landing.shape name="sunny" :spin="false" class="cover-art"/></div>
                        <strong class="game-title" data-field="title">{{ $selected['title'] }}</strong>
                        <span class="game-meta" data-field="meta">{{ $gameMeta($selected) }}</span>
                        <span class="game-platforms" data-field="platforms">{{ $selected['platforms'] }}</span>
                        <div class="app-section">
                            <div class="app-section-head">
                                <span class="section-icon">
                                    <x-landing.shape name="cookie" :spin="false"/>
                                    <x-landing.icon name="star" :size="14"/>
                                </span>
                                <span class="section-title">{{ __('landing.device.ratings') }}</span>
                            </div>
                            <div class="app-gauges">
                                @foreach(__('landing.device.scores') as $label)
                                    <div class="app-gauge" style="--to: {{ round($selected['scores'][$loop->index] * 3.6) }}deg">
                                        <strong data-score>{{ $selected['scores'][$loop->index] }}</strong>
                                        <span>{{ $label }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="floating-toolbar" aria-hidden="true">
                            <span><x-landing.icon name="bookmark" :size="18"/></span>
                            <span class="is-on"><x-landing.icon name="play_circle" :size="18"/></span>
                            <span><x-landing.icon name="playlist_add" :size="18"/></span>
                            <span class="toolbar-main"><x-landing.icon name="edit" :size="18"/></span>
                        </div>
                    </section>

                    <section class="app-screen" data-for="calendar">
                        <div class="app-topbar">
                            <span>{{ __('landing.device.screen.calendar') }}</span>
                            <x-landing.icon name="calendar_month"/>
                            <x-landing.icon name="filter_list"/>
                        </div>
                        <div class="calendar-month">{{ __('landing.device.calendar_month') }}</div>
                        <div class="timeline">
                            @foreach(__('landing.device.calendar') as $day)
                                <div @class(['timeline-day', 'is-today' => $loop->first])>
                                    <span class="day-badge">
                                        @if($loop->first)<x-landing.shape name="cookie" :spin="false"/>@endif
                                        <small>{{ $day['short'] }}</small><strong>{{ $day['day'] }}</strong>
                                    </span>
                                    <div class="day-body">
                                        <span class="day-label">{{ $day['weekday'] }}</span>
                                        <div class="day-covers">
                                            @foreach($day['games'] as $title)
                                                <span class="cover-card is-small" style="--cover: {{ $calendarCovers[($loop->parent->index + $loop->index) % 4] }}">
                                                    <x-landing.shape :name="$shapes[($loop->parent->index + $loop->index) % 3]" :spin="false" class="cover-art"/>
                                                    <span class="cover-title">{{ $title }}</span>
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="app-screen" data-for="profile">
                        <div class="app-topbar">
                            <span>{{ __('landing.device.screen.profile') }}</span>
                            <x-landing.icon name="settings"/>
                        </div>
                        <div class="profile-banner">
                            <x-landing.shape name="flower" :spin="false"/>
                            <x-landing.shape name="sunny" :spin="false"/>
                            <x-landing.shape name="cookie" :spin="false"/>
                        </div>
                        <span class="profile-avatar">M</span>
                        <strong class="profile-name">{{ __('landing.device.profile_name') }}</strong>
                        <div class="profile-counts">
                            <span><strong>24</strong>{{ __('landing.device.followers') }}</span>
                            <span><strong>31</strong>{{ __('landing.device.following') }}</span>
                        </div>
                        <div class="profile-tabs">
                            @foreach(__('landing.device.tabs') as $tab)
                                <span @class(['is-active' => $loop->last])>{{ $tab }}</span>
                            @endforeach
                        </div>
                        <div class="stat-tiles">
                            @foreach(__('landing.device.stats') as $stat)
                                <div><strong>{{ $stat['value'] }}</strong><span>{{ $stat['label'] }}</span></div>
                            @endforeach
                        </div>
                    </section>
                </div>
            </div>

            <div class="chip-row screen-controls" role="group" aria-label="{{ __('landing.device.screens') }}">
                <md-gb-icon-button color="tonal" size="sm" data-autoplay aria-label="{{ __('landing.device.pause') }}" data-label-play="{{ __('landing.device.play') }}" data-label-pause="{{ __('landing.device.pause') }}">
                    <svg class="when-playing" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg>
                    <svg class="when-paused" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                </md-gb-icon-button>
                @foreach($screens as $screen)
                    <md-gb-chip type="filter" color="outlined" data-screen-option="{{ $screen }}" @selected($loop->first)>{{ __("landing.device.screen.$screen") }}</md-gb-chip>
                @endforeach
            </div>
        </div>
    </section>

    <div class="ticker" aria-hidden="true">
        <div class="marquee">
            {{-- Rendered twice: the loop translates by -50%, so the second copy takes the first one's place. --}}
            @foreach([...__('landing.ticker'), ...__('landing.ticker')] as $item)
                <span>{{ $item }}<x-landing.shape name="sunny"/></span>
            @endforeach
        </div>
    </div>

    <section id="funzionalita" class="section container">
        <div class="section-head reveal">
            <h2 class="headline">{{ __('landing.features.title') }}</h2>
            <p class="lead">{{ __('landing.features.lead') }}</p>
        </div>
        <div class="bento">
            <md-gb-card color="filled" class="card card-wide tone-primary reveal" style="--i: 0">
                <x-landing.icon name="stadia_controller" :size="40"/>
                <h3 class="title-l">{{ __('landing.features.library_title') }}</h3>
                <p>{{ __('landing.features.library_text') }}</p>
                <div class="chips">
                    @foreach(__('landing.features.library_states') as $state)
                        <span @class(['badge', 'badge-primary' => $loop->first, 'badge-surface' => ! $loop->first])>{{ $state }}</span>
                    @endforeach
                </div>
            </md-gb-card>
            <md-gb-card color="filled" class="card tone-surface reveal" style="--i: 1; --radius: 48px 48px 48px 16px">
                <x-landing.icon name="explore" :size="36" class="accent"/>
                <h3 class="title-m">{{ __('landing.features.discover_title') }}</h3>
                <p class="muted">{{ __('landing.features.discover_text') }}</p>
            </md-gb-card>
            <md-gb-card color="filled" class="card tone-tertiary reveal" style="--i: 2">
                <x-landing.icon name="calendar_month" :size="36"/>
                <h3 class="title-m">{{ __('landing.features.calendar_title') }}</h3>
                <p>{{ __('landing.features.calendar_text') }}</p>
            </md-gb-card>
            <md-gb-card color="filled" class="card card-wide card-split scheme-invert reveal" style="--i: 3">
                <div>
                    <x-landing.icon name="star" :size="40" class="accent"/>
                    <h3 class="title-l">{{ __('landing.features.reviews_title') }}</h3>
                    <p class="muted">{{ __('landing.features.reviews_text') }}</p>
                </div>
                <div class="gauges">
                    @foreach(__('landing.features.scores') as $score)
                        <div class="gauge-item">
                            <div class="gauge" style="--to: {{ round($score['value'] * 3.6) }}deg">
                                <span>{{ $score['value'] }}</span>
                            </div>
                            <span class="muted">{{ $score['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </md-gb-card>
            @foreach(__('landing.features.small') as $feature)
                <md-gb-card color="filled" class="card card-small reveal" style="--i: {{ $loop->index }}; --radius: {{ $featureRadii[$loop->index % count($featureRadii)] }}">
                    <span class="kicker">{{ $feature['kicker'] }}</span>
                    <h3 class="title-s">{{ $feature['title'] }}</h3>
                    <p class="muted">{{ $feature['text'] }}</p>
                </md-gb-card>
            @endforeach
        </div>
    </section>

    <section id="privacy" class="section container">
        <div class="section-head centered reveal">
            <span class="badge badge-inverse scheme-invert pop">{{ __('landing.privacy.badge') }}</span>
            <h2 class="display">{{ __('landing.privacy.title') }}<br><span class="accent">{{ __('landing.privacy.title_highlight') }}</span></h2>
            <p class="lead">{{ __('landing.privacy.lead') }}</p>
        </div>
        <div class="pair">
            <md-gb-card color="filled" class="card card-big scheme-invert reveal" style="--radius: 56px 56px 56px 20px">
                <x-landing.shape name="sunny" morph class="card-deco"/>
                <div class="icon-tile"><x-landing.icon name="code" :size="36"/></div>
                <h3 class="title-xl">{{ __('landing.privacy.oss_title') }}</h3>
                <p class="muted">{{ __('landing.privacy.oss_text') }}</p>
                <code class="terminal"><span>$</span> git clone {{ $github }}</code>
                <div class="actions push-end">
                    <md-gb-button color="filled" size="md" href="{{ $github }}" target="_blank" rel="noopener noreferrer">{{ __('landing.privacy.view_code') }}</md-gb-button>
                    <md-gb-button color="outlined" size="md" href="{{ $issues }}" target="_blank" rel="noopener noreferrer">{{ __('landing.privacy.contribute') }}</md-gb-button>
                </div>
            </md-gb-card>
            <md-gb-card color="filled" class="card card-big tone-primary reveal" style="--i: 1; --radius: 20px 56px 56px 56px">
                <div class="icon-tile"><x-landing.icon name="shield" :size="36"/></div>
                <h3 class="title-xl">{{ __('landing.privacy.local_title') }}</h3>
                <p>{{ __('landing.privacy.local_text') }}</p>
                <div class="flow">
                    <div class="flow-node">
                        <span class="flow-icon"><x-landing.icon name="storefront" :size="24"/></span>
                        <strong>{{ __('landing.privacy.flow_store') }}</strong>
                    </div>
                    <svg class="flow-line" width="48" height="12" viewBox="0 0 48 12" aria-hidden="true"><path d="M2 6h44"/></svg>
                    <div class="flow-node">
                        <span class="flow-icon flow-device pulse"><x-landing.icon name="mobile_lock_portrait" :size="28"/></span>
                        <strong>{{ __('landing.privacy.flow_device') }}</strong>
                        <small>{{ __('landing.privacy.flow_device_note') }}</small>
                    </div>
                    <svg class="flow-line" width="48" height="12" viewBox="0 0 48 12" aria-hidden="true"><path d="M2 6h44"/></svg>
                    <div class="flow-node">
                        <img src="{{ $logo }}" alt="" width="52" height="52" loading="lazy" decoding="async">
                        <strong>{{ __('landing.privacy.flow_app') }}</strong>
                        <small>{{ __('landing.privacy.flow_app_note') }}</small>
                    </div>
                </div>
                <p class="small">{{ __('landing.privacy.local_note') }}</p>
            </md-gb-card>
        </div>
    </section>

    <section id="sync" class="section container">
        <div class="brand-panel reveal">
            <x-landing.shape name="flower" morph class="panel-deco"/>
            <div class="panel-copy">
                <h2 class="headline">{{ __('landing.sync.title') }}</h2>
                <p class="lead">{{ __('landing.sync.lead') }}</p>
                <ol class="steps">
                    @foreach(__('landing.sync.points') as $point)
                        <li><span>{{ $loop->iteration }}</span>{{ $point }}</li>
                    @endforeach
                </ol>
                <div class="note">
                    <x-landing.icon name="info" :size="24"/>
                    <p><strong>{{ __('landing.sync.note_strong') }}</strong> {{ __('landing.sync.note') }}</p>
                </div>
            </div>
            <div class="panel-side">
                @foreach(__('landing.sync.services') as $group)
                    <md-gb-card color="filled" class="card service-group reveal" style="--i: {{ $loop->index }}">
                        <span class="kicker">{{ $group['name'] }}</span>
                        <div class="chips">
                            @foreach($group['items'] as $service)
                                <span class="badge badge-pill">{{ $service }}</span>
                            @endforeach
                        </div>
                    </md-gb-card>
                @endforeach
            </div>
        </div>
    </section>

    <section id="piattaforme" class="section container">
        <h2 class="headline centered reveal">{{ __('landing.platforms.title') }}</h2>
        <div class="platforms">
            @foreach([
                ['name' => 'Android', 'icon' => 'mobile', 'shape' => 'cookie', 'tint' => 'primary', 'key' => 'android', 'href' => route('download', 'android')],
                ['name' => 'Desktop', 'icon' => 'desktop_windows', 'shape' => 'flower', 'tint' => 'tertiary', 'key' => 'desktop', 'href' => null],
                ['name' => 'Web', 'icon' => 'language', 'shape' => 'sunny', 'tint' => 'secondary', 'key' => 'web', 'href' => $webApp],
                ['name' => 'iOS', 'icon' => 'person_add', 'shape' => 'flower', 'tint' => 'neutral', 'key' => 'ios', 'href' => '#ios'],
            ] as $platform)
                <md-gb-card color="outlined" class="card platform reveal" style="--i: {{ $loop->index }}">
                    <div class="platform-top">
                        <div class="platform-icon tint-{{ $platform['tint'] }}">
                            <x-landing.shape :name="$platform['shape']"/>
                            <x-landing.icon :name="$platform['icon']" :size="30"/>
                        </div>
                        @if(Lang::has("landing.platforms.{$platform['key']}_badge"))
                            <span class="badge badge-tertiary badge-small">{{ __("landing.platforms.{$platform['key']}_badge") }}</span>
                        @endif
                    </div>
                    <h3 class="title-m">{{ $platform['name'] }}</h3>
                    <p class="muted grow">{{ __("landing.platforms.{$platform['key']}_text") }}</p>
                    @if($platform['href'] === null)
                        {{-- One build per desktop OS: the button opens a menu of direct downloads. --}}
                        <md-gb-button color="filled" size="sm" data-menu-trigger="desktop-downloads" aria-haspopup="menu" aria-controls="desktop-downloads" aria-expanded="false">
                            {{ __('landing.platforms.desktop_cta') }}
                        </md-gb-button>
                        <md-gb-menu id="desktop-downloads" class="popup-menu">
                            @foreach(['windows' => 'Windows', 'macos' => 'macOS', 'linux' => 'Linux (.deb)'] as $os => $label)
                                <md-gb-menu-item data-href="{{ route('download', $os) }}">
                                    <x-landing.icon slot="leading" name="download"/>{{ $label }}
                                </md-gb-menu-item>
                            @endforeach
                        </md-gb-menu>
                    @else
                        <md-gb-button color="{{ $platform['key'] === 'ios' ? 'tonal' : 'filled' }}" size="sm" href="{{ $platform['href'] }}">{{ __("landing.platforms.{$platform['key']}_cta") }}</md-gb-button>
                    @endif
                </md-gb-card>
            @endforeach
        </div>
    </section>

    <section id="ios" class="section container">
        <div class="ios-panel reveal">
            <x-landing.shape name="cookie" spin="spin-r" morph class="panel-deco"/>
            <div class="panel-copy">
                <span class="badge badge-on-tertiary">{{ __('landing.ios.badge') }}</span>
                <h2 class="headline">{{ __('landing.ios.title') }}</h2>
                <p class="lead">{{ __('landing.ios.lead') }}</p>
                <div class="actions">
                    <md-gb-button color="filled" size="md" href="{{ $issues }}" target="_blank" rel="noopener noreferrer">{{ __('landing.ios.apply') }}</md-gb-button>
                    <md-gb-button color="outlined" size="md" href="{{ $webApp }}">{{ __('landing.ios.web_meanwhile') }}</md-gb-button>
                </div>
            </div>
            <div class="panel-side">
                @foreach(__('landing.ios.options') as $option)
                    <md-gb-card color="outlined" class="card option reveal" style="--i: {{ $loop->index }}">
                        <span class="kicker">{{ $option['kicker'] }}</span>
                        <strong class="title-s">{{ $option['title'] }}</strong>
                        <span class="muted">{{ $option['text'] }}</span>
                    </md-gb-card>
                @endforeach
                <p class="small">{{ __('landing.ios.note') }}</p>
            </div>
        </div>
    </section>

    <section id="community" class="section container">
        <div class="community-panel reveal">
            <div class="panel-copy">
                <h2 class="headline">{{ __('landing.community.title') }}</h2>
                <p class="lead">{{ __('landing.community.lead') }}</p>
            </div>
            <div class="actions">
                <md-gb-button color="filled" size="md" href="{{ $webApp }}">{{ __('landing.community.create_profile') }}</md-gb-button>
                <md-gb-button color="elevated" size="md" href="{{ $github }}" target="_blank" rel="noopener noreferrer">{{ __('landing.community.contribute') }}</md-gb-button>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer container">
    <div class="brand brand-small">
        <img src="{{ $logo }}" alt="" width="32" height="32" loading="lazy" decoding="async">
        <span>Gamerlogue</span>
        <span class="muted">{{ __('landing.footer.by') }} <a href="https://maicol07.it">maicol07</a></span>
    </div>
    <nav aria-label="{{ __('landing.footer.label') }}">
        <a href="{{ $github }}" target="_blank" rel="noopener noreferrer">GitHub</a>
    </nav>
    <span>{{ __('landing.footer.credits') }}</span>
</footer>

<dialog id="menu" class="menu-sheet" aria-label="{{ __('landing.nav.menu') }}">
    <div class="menu-head">
        <span class="brand brand-menu"><img src="{{ $logo }}" alt="" width="36" height="36" loading="lazy" decoding="async"><span>Gamerlogue</span></span>
        <md-gb-icon-button color="tonal" data-menu-close aria-label="{{ __('landing.nav.close_menu') }}">
            <x-landing.icon name="close" :size="22"/>
        </md-gb-icon-button>
    </div>
    {{-- md-gb-list-item renders a <button> only: links need the stable md-list. --}}
    <md-list class="menu-list">
        @foreach([
            'features' => ['#funzionalita', 'grid_view'],
            'privacy' => ['#privacy', 'shield'],
            'sync' => ['#sync', 'sync'],
            'platforms' => ['#piattaforme', 'desktop_windows'],
            'ios' => ['#ios', 'person_add'],
            'community' => ['#community', 'group'],
        ] as $key => [$href, $icon])
            <md-list-item type="link" href="{{ $href }}" data-menu-close class="swap" style="--delay: {{ $loop->index * .04 + .1 }}s">
                <x-landing.icon slot="start" :name="$icon" :size="24"/>
                {{ __("landing.menu.$key") }}
            </md-list-item>
        @endforeach
    </md-list>
    <div class="menu-options swap" style="--delay: .35s">
        <span class="kicker">{{ __('landing.theme.label') }}</span>
        <div class="chip-row" role="group" aria-label="{{ __('landing.theme.label') }}">
            @foreach($themes as $theme)
                <md-gb-chip type="filter" color="outlined" data-theme-option="{{ $theme }}" aria-label="{{ __("landing.theme.$theme") }}">
                    <x-landing.icon slot="icon" :name="$icons[$theme]" :size="18"/>{{ __("landing.theme.{$theme}_short") }}
                </md-gb-chip>
            @endforeach
        </div>
        <span class="kicker">{{ __('landing.language.label') }}</span>
        <div class="chip-row" role="group" aria-label="{{ __('landing.language.label') }}">
            @foreach($locales as $option)
                <md-gb-chip type="filter" color="outlined" data-locale-option="{{ $option }}" lang="{{ $option }}" @selected($option === $locale)>
                    <x-landing.flag slot="icon" :locale="$option" :size="18"/>{{ __("landing.language.$option") }}
                </md-gb-chip>
            @endforeach
        </div>
    </div>
    <div class="menu-actions swap" style="--delay: .42s">
        <md-gb-button color="filled" size="md" href="{{ $webApp }}">{{ __('landing.nav.open_web_app') }}</md-gb-button>
        <md-gb-button color="outlined" size="md" href="{{ $github }}" target="_blank" rel="noopener noreferrer">
            <x-landing.icon name="code"/>GitHub
        </md-gb-button>
    </div>
</dialog>
</body>
</html>
