import './aqar-ui.js';
(() => {
  'use strict';

  const root = document.documentElement;
  const storage = {
    get(key) {
      try { return window.localStorage.getItem(key); } catch (_) { return null; }
    },
    set(key, value) {
      try { window.localStorage.setItem(key, value); } catch (_) { /* Storage may be disabled. */ }
    }
  };

  // Theme preference
  const savedTheme = storage.get('aqar-theme');
  if (savedTheme === 'dark' || savedTheme === 'light') root.dataset.theme = savedTheme;

  document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.setAttribute('aria-pressed', String(root.dataset.theme === 'dark'));
    button.addEventListener('click', () => {
      const nextTheme = root.dataset.theme === 'dark' ? 'light' : 'dark';
      root.dataset.theme = nextTheme;
      storage.set('aqar-theme', nextTheme);
      document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
        toggle.setAttribute('aria-pressed', String(nextTheme === 'dark'));
      });
    });
  });

  // Public mobile navigation
  const menu = document.querySelector('[data-menu]');
  document.querySelectorAll('[data-menu-toggle]').forEach((button) => {
    button.setAttribute('aria-expanded', 'false');
    button.addEventListener('click', () => {
      if (!menu) return;
      const isOpen = menu.classList.toggle('open');
      button.setAttribute('aria-expanded', String(isOpen));
      button.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
    });
  });

  // Dashboard sidebar
  const sidebar = document.querySelector('[data-sidebar]');
  document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
    button.setAttribute('aria-expanded', 'false');
    button.addEventListener('click', () => {
      if (!sidebar) return;
      const isOpen = sidebar.classList.toggle('open');
      button.setAttribute('aria-expanded', String(isOpen));
    });
  });

  const closeNavigation = () => {
    menu?.classList.remove('open');
    sidebar?.classList.remove('open');
    document.querySelectorAll('[data-menu-toggle],[data-sidebar-toggle]').forEach((button) => {
      button.setAttribute('aria-expanded', 'false');
    });
  };

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeNavigation();
  });

  document.addEventListener('click', (event) => {
    const target = event.target;
    if (!(target instanceof Element)) return;
    if (menu?.classList.contains('open') &&
        !target.closest('[data-menu]') && !target.closest('[data-menu-toggle]')) {
      menu.classList.remove('open');
      document.querySelectorAll('[data-menu-toggle]').forEach((button) => button.setAttribute('aria-expanded', 'false'));
    }
  });

  // Visual favorite state (backend persistence can be connected separately)
  document.querySelectorAll('[data-favorite]').forEach((button) => {
    button.addEventListener('click', () => {
      const active = button.classList.toggle('is-active');
      button.textContent = active ? '♥' : '♡';
      button.setAttribute('aria-pressed', String(active));
      button.setAttribute('aria-label', active ? 'Remove from saved properties' : 'Save property');
    });
  });

  // Assistant preview interaction
  const chatForm = document.querySelector('[data-chat-form]');
  chatForm?.addEventListener('submit', (event) => {
    event.preventDefault();
    const input = document.querySelector('[data-chat-input]');
    const messages = document.querySelector('[data-chat-messages]');
    const value = input?.value.trim();
    if (!value || !messages) return;

    const userMessage = document.createElement('div');
    userMessage.className = 'chat-bubble';
    userMessage.textContent = value;

    const demoReply = document.createElement('div');
    demoReply.className = 'chat-reply';
    demoReply.textContent = 'Thanks! This is a preview. Connect the assistant to its service to receive live property suggestions.';

    messages.append(userMessage, demoReply);
    input.value = '';
    messages.scrollTop = messages.scrollHeight;
    input.focus();
  });
})();

// Scroll reveal with staggered delay
if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const io = new IntersectionObserver((entries) => {
    entries.filter((e) => e.isIntersecting).forEach((e, i) => {
      const el = e.target;
      el.style.transitionDelay = `${i * 180}ms`;
      el.classList.add('in');
      io.unobserve(el);
      // Drop the reveal classes so hover effects are not delayed
      setTimeout(() => { el.classList.remove('reveal', 'in'); el.style.transitionDelay = ''; }, 1200 + i * 180);
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.block-head, .tile, .property-card, .feature > *, .filters').forEach((el) => {
    el.classList.add('reveal');
    io.observe(el);
  });
}
