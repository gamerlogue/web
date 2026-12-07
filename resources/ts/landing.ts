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
      const value = option.getAttribute(attribute)!;
      select(value);
      onPick(value);
    });
  }
  return select;
}

/* Header menus: popovers anchored to the button that opens them. */
for (const trigger of document.querySelectorAll<HTMLElement>('[data-menu-trigger]')) {
  const popup = document.querySelector<HTMLElement>(`#${trigger.dataset.menuTrigger}`)!;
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
    location.assign(item.dataset.href!);
  });
}

/* Theme: "system" removes the attribute, so the prefers-color-scheme media query decides. */
const themeTrigger = document.querySelector<HTMLElement>('[data-theme-trigger]')!;
const selectTheme = singleChoice('data-theme-option', (theme) => {
  themeTrigger.dataset.current = theme;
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
themeTrigger.dataset.current = document.documentElement.dataset.theme ?? 'system';
selectTheme(themeTrigger.dataset.current);

/* Language: stored in the session by the existing endpoint, then the page renders again. */
async function changeLocale(locale: string): Promise<void> {
  const response = await fetch(document.body.dataset.localeUrl!, {
    method: 'PATCH',
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')!.content
    },
    body: JSON.stringify({locale})
  });
  if (!response.ok) {
    throw new Error(`Locale update failed with status ${response.status}`);
  }
  location.reload();
}

singleChoice('data-locale-option', (locale) => {
  void changeLocale(locale);
});

/* Mobile menu: a modal <dialog> gives focus trapping and Escape for free. */
const menu = document.querySelector<HTMLDialogElement>('#menu')!;
document.querySelector('[data-menu-open]')!.addEventListener('click', () => {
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
const device = document.querySelector<HTMLElement>('.device')!;
const autoplay = document.querySelector<HTMLElement>('[data-autoplay]')!;
const gameCards = [...device.querySelectorAll<HTMLElement>('[data-game]')];
const gameScreen = device.querySelector<HTMLElement>('[data-for="game"]')!;
let timer: number | undefined;

const selectScreenChip = singleChoice('data-screen-option', (screen) => {
  showScreen(screen as Screen);
  setAutoplay(false);
});

function showScreen(screen: Screen): void {
  device.dataset.screen = screen;
  selectScreenChip(screen);
  const navTarget = screen === 'game' ? 'library' : screen;
  for (const button of device.querySelectorAll<HTMLElement>('.app-nav [data-go]')) {
    button.setAttribute('aria-current', String(button.dataset.go === navTarget));
  }
}

function setAutoplay(playing: boolean): void {
  autoplay.dataset.playing = String(playing);
  autoplay.ariaLabel = playing ? autoplay.dataset.labelPause! : autoplay.dataset.labelPlay!;
  clearInterval(timer);
  if (playing) {
    timer = window.setInterval(() => {
      const current = SCREENS.indexOf(device.dataset.screen as Screen);
      showScreen(SCREENS[(current + 1) % SCREENS.length]);
    }, ROTATION_MS);
  }
}

singleChoice('data-device-option', (value) => {
  device.dataset.device = value;
});

autoplay.addEventListener('click', () => {
  setAutoplay(autoplay.dataset.playing !== 'true');
});

for (const button of device.querySelectorAll<HTMLElement>('[data-go]')) {
  button.addEventListener('click', () => {
    showScreen(button.dataset.go as Screen);
    setAutoplay(false);
  });
}

for (const card of gameCards) {
  card.addEventListener('click', () => {
    for (const other of gameCards) {
      other.setAttribute('aria-pressed', String(other === card));
    }
    gameScreen.style.setProperty('--cover', card.style.getPropertyValue('--cover'));
    for (const field of ['title', 'meta', 'platforms'] as const) {
      gameScreen.querySelector(`[data-field="${field}"]`)!.textContent = card.dataset[field] ?? '';
    }
    const scores = card.dataset.scores!.split(',');
    for (const [index, gauge] of gameScreen.querySelectorAll<HTMLElement>('.app-gauge').entries()) {
      gauge.style.setProperty('--to', `${Number(scores[index]) * 3.6}deg`);
      gauge.querySelector('[data-score]')!.textContent = scores[index];
    }
    showScreen('game');
    setAutoplay(false);
  });
}

showScreen('library');
setAutoplay(!reducedMotion);
