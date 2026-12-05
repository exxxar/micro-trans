(() => {
  const themeButton = document.querySelector('.theme-toggle');
  const menuButton = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.desktop-nav');
  const savedTheme = localStorage.getItem('microtrans-theme');
  if (savedTheme === 'dark') document.body.classList.add('dark-mode');
  themeButton?.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('microtrans-theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
  });
  menuButton?.addEventListener('click', () => nav?.classList.toggle('open'));
  nav?.querySelectorAll('a').forEach(a => a.addEventListener('click', () => nav.classList.remove('open')));
  const date = document.querySelector('input[name="trip_date"]');
  if (date) date.min = new Date().toISOString().slice(0, 10);
  if ('serviceWorker' in navigator && location.protocol.startsWith('http')) {
    window.addEventListener('load', () => navigator.serviceWorker.register('./sw.js').catch(() => {}));
  }
})();
