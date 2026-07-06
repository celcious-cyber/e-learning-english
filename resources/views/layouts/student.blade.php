<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'E-Learning English') - Pondok Modern Al-Hikmah Utan</title>
  <meta name="description" content="An interactive English learning application designed for students of Pondok Modern Al-Hikmah Utan. Cover essential topics, vocabulary lists, contextual examples, and quizzes.">
  <link rel="stylesheet" href="/css/student.css">
  <link rel="icon" type="image/svg+xml" href="/assets/icon.svg">
  @yield('styles')
</head>
<body>

  <!-- Mobile Navigation Overlay -->
  <div id="sidebar-overlay" class="sidebar-overlay"></div>

  <!-- Sidebar Navigation -->
  <aside id="app-sidebar">
    <div class="sidebar-header">
      <img class="sidebar-logo" src="/assets/icon.svg" alt="Al-Hikmah Logo" style="background: none; padding: 4px;">
      <div class="sidebar-title-container">
        <h1>E-LEARNING ENGLISH</h1>
        <p>PM Al-Hikmah Utan</p>
      </div>
    </div>
    
    <nav class="sidebar-nav" id="sidebar-navigation">
      <div class="nav-label">Introduction</div>
      <a href="{{ route('student.how-to-use') }}" class="nav-item {{ Route::currentRouteName() === 'student.how-to-use' ? 'active' : '' }}" id="nav-how-to-use">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        <span>How to Use</span>
      </a>

      <div class="nav-label">Learning Units</div>
      
      @foreach($units as $u)
        <a href="{{ route('student.unit', $u->slug) }}" class="nav-item {{ (isset($unit) && $unit->id === $u->id) ? 'active' : '' }}" data-slug="{{ $u->slug }}" id="nav-{{ $u->slug }}">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
          <span>{{ $u->title }}</span>
          <span class="unit-status" id="status-{{ $u->slug }}">0%</span>
        </a>
      @endforeach
    </nav>
    
    <div class="sidebar-footer">
      <a href="{{ route('admin.login') }}" style="color: var(--sidebar-text-secondary); text-decoration: none; display: block; margin-bottom: 8px; font-weight: 600;">🔑 Admin Portal</a>
      <p>&copy; 2026 Al-Hikmah Utan</p>
    </div>
  </aside>

  <!-- Main View Area -->
  <main>
    <header>
      <div class="header-left">
        <button class="menu-toggle" id="menu-toggle-btn" aria-label="Toggle Navigation Menu">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <div class="progress-widget">
          <div class="progress-info">
            <span>Overall Progress</span>
            <h4 id="overall-progress-text">0% Completed</h4>
          </div>
          <div class="progress-bar-container">
            <div id="overall-progress-bar" class="progress-bar-fill"></div>
          </div>
        </div>
      </div>
      
      <div class="header-right">
        <button class="theme-toggle-btn" id="theme-toggle-button" aria-label="Toggle Light/Dark Theme">
          <!-- Sun Icon -->
          <svg id="theme-sun-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
          <!-- Moon Icon -->
          <svg id="theme-moon-icon" style="display: none;" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
      </div>
    </header>

    <div class="content-container" id="main-content-viewport">
      @yield('content')
    </div>

    <footer>
      <p>Pondok Modern Al-Hikmah Utan &bull; E-Learning English Program</p>
    </footer>
  </main>

  <!-- Base UI JavaScript -->
  <script>
    // Theme & Mobile Drawer Logic
    const sidebar = document.getElementById('app-sidebar');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    const menuToggleBtn = document.getElementById('menu-toggle-btn');
    const themeToggleButton = document.getElementById('theme-toggle-button');
    const themeSunIcon = document.getElementById('theme-sun-icon');
    const themeMoonIcon = document.getElementById('theme-moon-icon');

    // Theme switching
    function setTheme(theme) {
      document.documentElement.setAttribute('data-theme', theme);
      localStorage.setItem('alhikmah_emodule_theme', theme);
      if (theme === 'dark') {
        themeSunIcon.style.display = 'none';
        themeMoonIcon.style.display = 'block';
      } else {
        themeSunIcon.style.display = 'block';
        themeMoonIcon.style.display = 'none';
      }
    }

    themeToggleButton.addEventListener('click', () => {
      const currentTheme = document.documentElement.getAttribute('data-theme');
      setTheme(currentTheme === 'dark' ? 'light' : 'dark');
    });

    // Load initial theme
    setTheme(localStorage.getItem('alhikmah_emodule_theme') || 'light');

    // Mobile menu drawer
    menuToggleBtn.addEventListener('click', () => {
      sidebar.classList.add('open');
      sidebarOverlay.classList.add('active');
    });

    sidebarOverlay.addEventListener('click', () => {
      sidebar.classList.remove('open');
      sidebarOverlay.classList.remove('active');
    });

    // Progress State calculation
    const progressList = {
      @foreach($units as $u)
        '{{ $u->slug }}': 0,
      @endforeach
    };

    function loadAndRenderProgress() {
      const saved = localStorage.getItem('alhikmah_emodule_progress');
      if (saved) {
        try {
          const parsed = JSON.parse(saved);
          Object.keys(progressList).forEach(k => {
            if (parsed[k] !== undefined) progressList[k] = parsed[k];
          });
        } catch(e) {}
      } else {
        localStorage.setItem('alhikmah_emodule_progress', JSON.stringify(progressList));
      }

      let completedCount = 0;
      Object.keys(progressList).forEach(k => {
        const score = progressList[k];
        const badge = document.getElementById(`status-${k}`);
        if (badge) {
          badge.textContent = `${score}%`;
          if (score >= 60) {
            badge.style.backgroundColor = 'var(--success)';
            badge.style.color = '#ffffff';
            completedCount++;
          } else if (score > 0) {
            badge.style.backgroundColor = 'var(--warning)';
            badge.style.color = '#000000';
          } else {
            badge.style.backgroundColor = 'rgba(255, 255, 255, 0.08)';
            badge.style.color = 'var(--sidebar-text-secondary)';
          }
        }
      });

      const total = Object.keys(progressList).length;
      const pct = total > 0 ? Math.round((completedCount / total) * 100) : 0;
      document.getElementById('overall-progress-text').textContent = `${completedCount} of ${total} Units Passed (${pct}%)`;
      document.getElementById('overall-progress-bar').style.width = `${pct}%`;
    }

    document.addEventListener('DOMContentLoaded', loadAndRenderProgress);
  </script>
  @yield('scripts')
</body>
</html>
