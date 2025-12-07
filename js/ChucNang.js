const themeToggle = document.querySelector('.theme-toggle');

if (themeToggle) {
  themeToggle.textContent = '';
  let iconSpan = themeToggle.querySelector('span');
  if (!iconSpan) {
    iconSpan = document.createElement('span');
    themeToggle.appendChild(iconSpan);
  }

  const savedTheme = localStorage.getItem('theme');
  if (savedTheme === 'dark') {
    document.body.classList.add('dark-mode');
    document.documentElement.classList.add('dark-mode');
  } else {
    document.body.classList.remove('dark-mode');
    document.documentElement.classList.remove('dark-mode');
  }

  function updateThemeIcon() {
    const isDark = document.body.classList.contains('dark-mode');
    iconSpan.textContent = isDark ? '🌙' : '🌞';
  }

  updateThemeIcon();

  themeToggle.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    document.documentElement.classList.toggle('dark-mode');
    const isDark = document.body.classList.contains('dark-mode');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
    updateThemeIcon();
  });
}
