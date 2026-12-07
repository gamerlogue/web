import '@material/web/labs/gb/styles/m3.css';
import '@material/web/labs/gb/components/button/md-gb-button.js';
import '@material/web/labs/gb/components/card/md-gb-card.js';
import '@material/web/labs/gb/components/chip/md-gb-chip.js';
import '@material/web/labs/gb/components/iconbutton/md-gb-icon-button.js';
import '@material/web/labs/gb/components/menu/md-gb-menu.js';
import '@material/web/labs/gb/components/menu/md-gb-menu-group.js';
import '@material/web/labs/gb/components/menu/md-gb-menu-item.js';
// The gb list item has no link variant, so the menu keeps the stable list.
import '@material/web/list/list.js';
import '@material/web/list/list-item.js';

/** Chips and toggle buttons expose `selected`, menu items `checked`. */
type Selectable = HTMLElement & {selected?: boolean; checked?: boolean};

const SCREENS = ['library', 'game', 'calendar', 'profile'] as const;
type Screen = typeof SCREENS[number];
const ROTATION_MS = 3800;
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

/**
 * Wires a group of toggle components as a single-choice control. The click is cancelled, so the
 * component skips its own toggle: `select` is the only writer of `selected`.
 */
function singleChoice(attribute: string, onPick: (value: string) => void): (value: string) => void {
  const options = [...document.querySelectorAll<Selectable>(`[${attribute}]`)];
  const select = (value: string): void => {
    for (const option of options) {
      const isPicked = option.getAttribute(attribute) === value;
      if (option.localName === 'md-gb-menu-item') {
        option.checked = isPicked;
      } else {
        option.selected = isPicked;
      }
    }
  };
  for (const option of options) {
    option.addEventListener('click', (event) => {
      // Also skips the menu item's own close, so it is done here.
      event.preventDefault();
      option.closest('md-gb-menu')?.hidePopover();
      const value = option.getAttribute(attribute);
      if (value === null) {
        return;
      }
      select(value);
      onPick(value);
    });
  }
  return select;
}

/* Header menus: popovers anchored to the button that opens them. */
for (const trigger of document.querySelectorAll<HTMLElement>('[data-menu-trigger]')) {
  const menuId = trigger.dataset.menuTrigger;
  const popup = menuId !== undefined && menuId !== '' ? document.getElementById(menuId) : null;
  if (!popup) {
    continue;
  }
  /*
   * Light dismiss closes the menu on pointerdown, before the click: without remembering it, a
   * click on the button meant to close the menu would open it again.
   */
  let wasOpen = false;
  trigger.addEventListener('pointerdown', () => {
    wasOpen = popup.matches(':popover-open');
  });
  trigger.addEventListener('click', () => {
    if (wasOpen) {
      popup.hidePopover();
    } else {
      popup.showPopover({source: trigger});
    }
    wasOpen = false;
  });
  popup.addEventListener('toggle', (event) => {
    trigger.ariaExpanded = String(event.newState === 'open');
  });
}

/* Desktop downloads: menu items are not links, so they navigate on their own. */
for (const item of document.querySelectorAll<HTMLElement>('[data-href]')) {
  item.addEventListener('click', () => {
    const href = item.dataset.href;
    if (href !== undefined && href !== '') {
      location.assign(href);
    }
  });
}

/* Theme: "system" removes the attribute, so the prefers-color-scheme media query decides. */
const themeTrigger = document.querySelector<HTMLElement>('[data-theme-trigger]');
const selectTheme = singleChoice('data-theme-option', (theme) => {
  if (themeTrigger) {
    themeTrigger.dataset.current = theme;
  }
  if (theme === 'system') {
    delete document.documentElement.dataset.theme;
  } else {
    document.documentElement.dataset.theme = theme;
  }
  try {
    localStorage.setItem('theme', theme);
  } catch {
    // Storage blocked (private mode): the choice lasts for this page only.
  }
});
const initialTheme = document.documentElement.dataset.theme ?? 'system';
if (themeTrigger) {
  themeTrigger.dataset.current = initialTheme;
}
selectTheme(initialTheme);

/* Language: stored in the session by the existing endpoint, then the page renders again. */
const currentLocale = document.documentElement.lang.split('-')[0] || 'en';
let localeInFlight = false;

const selectLocale = singleChoice('data-locale-option', (locale) => {
  if (localeInFlight || locale === currentLocale) {
    selectLocale(currentLocale);
    return;
  }
  void changeLocale(locale);
});

async function changeLocale(locale: string): Promise<void> {
  const url = document.body.dataset.localeUrl;
  const csrfToken = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content;
  if (url === undefined || url === '' || csrfToken === undefined || csrfToken === '') {
    selectLocale(currentLocale);
    return;
  }
  localeInFlight = true;
  try {
    const response = await fetch(url, {
      method: 'PATCH',
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken
      },
      body: JSON.stringify({locale})
    });
    if (!response.ok) {
      throw new Error(`Locale update failed with status ${response.status}`);
    }
    location.reload();
  } catch {
    localeInFlight = false;
    selectLocale(currentLocale);
  }
}

/* Mobile menu: a modal <dialog> gives focus trapping and Escape for free. */
const menu = document.querySelector<HTMLDialogElement>('#menu');
const menuOpen = document.querySelector<HTMLElement>('[data-menu-open]');
if (menu && menuOpen) {
  menuOpen.addEventListener('click', () => {
    menu.showModal();
  });
  for (const closer of menu.querySelectorAll('[data-menu-close]')) {
    closer.addEventListener('click', () => {
      menu.close();
    });
  }
  menu.addEventListener('click', (event) => {
    // A click on the dialog element itself lands on its ::backdrop.
    if (event.target === menu) {
      menu.close();
    }
  });
}

/* Scroll reveal: an observer rather than view timelines, which Firefox and Safari lack. */
const revealer = new IntersectionObserver((entries) => {
  for (const entry of entries) {
    if (entry.isIntersecting) {
      entry.target.classList.add('is-visible');
      revealer.unobserve(entry.target);
    }
  }
}, {rootMargin: '0px 0px -10% 0px'});
for (const element of document.querySelectorAll('.reveal')) {
  revealer.observe(element);
}

/*
 * Scroll spy: the nav entry of the section crossing the middle band of the viewport switches to
 * the tonal variant. Sections without an entry (hero, community) clear it.
 */
const navLinks = [...document.querySelectorAll<HTMLElement & {color: string}>('.main-nav [href^="#"]')];
const spy = new IntersectionObserver((entries) => {
  for (const entry of entries) {
    if (!entry.isIntersecting) {
      continue;
    }
    for (const link of navLinks) {
      const isCurrent = link.getAttribute('href') === `#${entry.target.id}`;
      link.color = isCurrent ? 'tonal' : 'text';
      if (isCurrent) {
        link.setAttribute('aria-current', 'location');
      } else {
        link.removeAttribute('aria-current');
      }
    }
  }
}, {rootMargin: '-45% 0px -50% 0px'});
for (const section of document.querySelectorAll('main > section[id]')) {
  spy.observe(section);
}

/* Hero device mockup. */
const device = document.querySelector<HTMLElement>('.device');
const autoplay = document.querySelector<HTMLElement>('[data-autoplay]');
const gameScreen = device?.querySelector<HTMLElement>('[data-for="game"]') ?? null;

if (device && autoplay && gameScreen) {
  const deviceElement = device;
  const autoplayElement = autoplay;
  const gameScreenElement = gameScreen;
  const gameCards = [...deviceElement.querySelectorAll<HTMLElement>('[data-game]')];
  let timer: number | undefined;
  let userPlaying = !reducedMotion;
  let pointerOrFocusInside = false;

  const isScreen = (value: string | undefined): value is Screen =>
    value !== undefined && (SCREENS as readonly string[]).includes(value);

  const selectScreenChip = singleChoice('data-screen-option', (screen) => {
    if (!isScreen(screen)) {
      return;
    }
    showScreen(screen);
    setAutoplay(false);
  });

  function showScreen(screen: Screen): void {
    deviceElement.dataset.screen = screen;
    selectScreenChip(screen);
    const navTarget = screen === 'game' ? 'library' : screen;
    for (const button of deviceElement.querySelectorAll<HTMLElement>('.app-nav [data-go]')) {
      if (button.dataset.go === navTarget) {
        button.setAttribute('aria-current', 'page');
      } else {
        button.removeAttribute('aria-current');
      }
    }
  }

  function syncTimer(): void {
    clearInterval(timer);
    timer = undefined;
    if (userPlaying && !document.hidden && !pointerOrFocusInside) {
      timer = window.setInterval(() => {
        const current = SCREENS.indexOf(deviceElement.dataset.screen as Screen);
        showScreen(SCREENS[(current + 1) % SCREENS.length]);
      }, ROTATION_MS);
    }
  }

  function setAutoplay(playing: boolean): void {
    userPlaying = playing;
    autoplayElement.dataset.playing = String(playing);
    autoplayElement.ariaLabel = (playing ? autoplayElement.dataset.labelPause : autoplayElement.dataset.labelPlay) ?? '';
    syncTimer();
  }

  document.addEventListener('visibilitychange', syncTimer);
  deviceElement.addEventListener('pointerenter', () => {
    pointerOrFocusInside = true;
    syncTimer();
  });
  deviceElement.addEventListener('pointerleave', () => {
    pointerOrFocusInside = false;
    syncTimer();
  });
  deviceElement.addEventListener('focusin', () => {
    pointerOrFocusInside = true;
    syncTimer();
  });
  deviceElement.addEventListener('focusout', (event) => {
    if (!deviceElement.contains(event.relatedTarget as Node | null)) {
      pointerOrFocusInside = false;
      syncTimer();
    }
  });

  singleChoice('data-device-option', (value) => {
    deviceElement.dataset.device = value;
  });

  autoplayElement.addEventListener('click', () => {
    setAutoplay(!userPlaying);
  });

  for (const button of deviceElement.querySelectorAll<HTMLElement>('[data-go]')) {
    button.addEventListener('click', () => {
      if (isScreen(button.dataset.go)) {
        showScreen(button.dataset.go);
        setAutoplay(false);
      }
    });
  }

  for (const card of gameCards) {
    card.addEventListener('click', () => {
      for (const other of gameCards) {
        other.setAttribute('aria-pressed', String(other === card));
      }
      gameScreenElement.style.setProperty('--cover', card.style.getPropertyValue('--cover'));
      for (const field of ['title', 'meta', 'platforms'] as const) {
        const target = gameScreenElement.querySelector(`[data-field="${field}"]`);
        if (target) {
          target.textContent = card.dataset[field] ?? '';
        }
      }
      const scores = (card.dataset.scores ?? '').split(',');
      for (const [index, gauge] of gameScreenElement.querySelectorAll<HTMLElement>('.app-gauge').entries()) {
        const value = scores[index] ?? '0';
        gauge.style.setProperty('--to', `${Number(value) * 3.6}deg`);
        const scoreElement = gauge.querySelector('[data-score]');
        if (scoreElement) {
          scoreElement.textContent = value;
        }
      }
      showScreen('game');
      setAutoplay(false);
    });
  }

  showScreen('library');
  setAutoplay(!reducedMotion);
}
