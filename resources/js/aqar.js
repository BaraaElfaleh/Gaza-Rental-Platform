(() => {
  const root = document.documentElement;
  const savedTheme = localStorage.getItem('aqar-theme');
  if (savedTheme) root.dataset.theme = savedTheme;
  document.querySelectorAll('[data-theme-toggle]').forEach(btn => {
    btn.addEventListener('click', () => {
      const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
      root.dataset.theme = next;
      localStorage.setItem('aqar-theme', next);
    });
  });
  document.querySelectorAll('[data-menu-toggle]').forEach(btn => btn.addEventListener('click', () => {
    document.querySelector('[data-menu]')?.classList.toggle('open');
  }));
  document.querySelectorAll('[data-sidebar-toggle]').forEach(btn => btn.addEventListener('click', () => {
    document.querySelector('[data-sidebar]')?.classList.toggle('open');
  }));
  document.querySelectorAll('[data-favorite]').forEach(btn => btn.addEventListener('click', () => {
    btn.classList.toggle('is-active');
    btn.textContent = btn.classList.contains('is-active') ? '♥' : '♡';
  }));
  const chatForm = document.querySelector('[data-chat-form]');
  chatForm?.addEventListener('submit', (event) => {
    event.preventDefault();
    const input = document.querySelector('[data-chat-input]');
    const messages = document.querySelector('[data-chat-messages]');
    const value = input?.value.trim();
    if (!value || !messages) return;
    const user = document.createElement('div');
    user.className = 'chat-bubble';
    user.textContent = value;
    messages.appendChild(user);
    const reply = document.createElement('div');
    reply.className = 'chat-reply';
    reply.textContent = 'Thanks! This is a UI demo. Connect this chat to your AI endpoint to return real property matches.';
    messages.appendChild(reply);
    input.value = '';
    messages.scrollTop = messages.scrollHeight;
  });
})();
