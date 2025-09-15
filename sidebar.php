<?php
if (session_status() === PHP_SESSION_NONE)
  session_start();
$name = htmlspecialchars($_SESSION['name'] ?? 'Admin');
$email = htmlspecialchars($_SESSION['email'] ?? 'admin@example.com');
$profileImg = htmlspecialchars($_SESSION['profile_img'] ?? '../assets/images/default.png');
?>
<!-- sidebar.php (fixed submenu + robust handlers) -->
<style>
  :root {
    --sidebar-w: 270px;
    --accent-1: #0b63ff;
    --accent-2: #06b6d4;
    --muted: #9fb0c8;
    --glass: rgba(255, 255, 255, 0.03);
    --card-shadow: 0 14px 40px rgba(2, 6, 23, 0.45);
  }

  /* Fixed left */
  .sidebar {
    position: fixed;

    width: var(--sidebar-w);
    height: calc(100vh - 0px);
    padding: 16px;

    background: linear-gradient(180deg, rgba(6, 21, 46, 0.97), rgba(12, 25, 44, 0.97));
    color: #eaf5ff;
    box-shadow: var(--card-shadow);
    z-index: 1200;
    display: flex;
    flex-direction: column;
    gap: 12px;
    transition: width .28s ease, transform .18s ease;
    backdrop-filter: blur(6px) saturate(1.05);
    overflow: hidden;
  }

  .sidebar.collapsed {
    width: 86px;
  }

  .sidebar.collapsed .label,
  .sidebar.collapsed .meta {
    display: none;
  }

  .sidebar.collapsed .badge-small {
    display: none;
  }

  .sidebar.collapsed nav .nav-link {
    justify-content: center;
    padding-left: 0;
    padding-right: 0;
  }

  .profile {
    display: flex;
    gap: 12px;
    align-items: center;
    padding: 8px;
    border-radius: 10px;
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.01));
  }

  .profile .avatar {
    width: 64px;
    height: 64px;
    border-radius: 12px;
    overflow: hidden;
    flex: 0 0 64px;
    border: 2px solid rgba(255, 255, 255, 0.05);
  }

  .profile .avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .profile h6 {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: #fff;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .profile p {
    margin: 0;
    font-size: 12px;
    color: var(--muted);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .profile .quick {
    display: flex;
    gap: 6px;
    margin-top: 6px;
  }

  .profile .quick button {
    background: transparent;
    border: 0;
    color: #cfe6ff;
    padding: 6px;
    border-radius: 8px;
    cursor: pointer;
  }

  .profile .quick button:hover {
    background: rgba(255, 255, 255, 0.02);
  }

  .search {
    margin-top: 6px;
    display: flex;
    gap: 8px;
    align-items: center;
    padding: 8px;
    border-radius: 10px;
    background: var(--glass);
    border: 1px solid rgba(255, 255, 255, 0.02);
  }

  .search input {
    flex: 1;
    border: 0;
    outline: none;
    background: transparent;
    color: var(--muted);
    font-size: 13px;
  }

  nav {
    overflow: auto;
    padding-right: 6px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-top: 4px;
  }

  .nav-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    border-radius: 10px;
    color: #d6ecff;
    text-decoration: none;
    cursor: pointer;
    transition: all .16s ease;
    font-weight: 600;
    font-size: 14px;
    position: relative;
  }

  .nav-link i {
    width: 24px;
    text-align: center;
    color: #a8d2ff;
    font-size: 16px;
    flex: 0 0 24px;
  }

  .nav-link .label {
    flex: 1;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .badge-small {
    margin-left: auto;
    background: rgba(255, 255, 255, 0.06);
    color: #fff;
    padding: 4px 8px;
    border-radius: 999px;
    font-size: 12px;
    min-width: 34px;
    text-align: center;
  }

  .nav-link:hover {
    transform: translateX(6px);
    background: linear-gradient(90deg, rgba(11, 99, 255, 0.06), rgba(6, 182, 212, 0.03));
    color: #fff;
  }

  .nav-link.active {
    background: linear-gradient(90deg, var(--accent-1), var(--accent-2));
    box-shadow: 0 12px 30px rgba(11, 99, 255, 0.12);
    color: #fff;
  }

  .nav-link::before {
    content: '';
    position: absolute;
    left: 0;
    top: 6px;
    bottom: 6px;
    width: 4px;
    border-top-right-radius: 6px;
    border-bottom-right-radius: 6px;
    opacity: 0;
    transform: translateX(-6px);
    background: linear-gradient(180deg, var(--accent-1), var(--accent-2));
    transition: all .18s ease;
  }

  .nav-link.active::before {
    opacity: 1;
    transform: none;
  }

  .submenu {
    display: none;
    margin-left: 8px;
    padding-left: 8px;
    border-left: 1px dashed rgba(255, 255, 255, 0.03);
    flex-direction: column;
    gap: 6px;
  }

  .submenu.open {
    display: flex;
  }

  .submenu .nav-link {
    padding: 8px 10px;
    font-size: 13px;
    background: transparent;
    color: #cfe9ff;
  }

  .footer {
    margin-top: auto;
    display: flex;
    gap: 8px;
    align-items: center;
    justify-content: space-between;
  }

  .logout {
    color: #ffdddd;
    background: rgba(255, 255, 255, 0.02);
    padding: 8px 10px;
    border-radius: 10px;
  }

  .collapseBtn {
    background: transparent;
    border: 1px solid rgba(255, 255, 255, 0.03);
    color: var(--muted);
    padding: 8px 10px;
    border-radius: 10px;
    cursor: pointer;
  }

  /* tooltip */
  [data-tooltip]:hover::after {
    content: attr(data-tooltip);
    position: absolute;
    left: 110%;
    top: 50%;
    transform: translateY(-50%);
    background: #061124;
    color: #fff;
    padding: 6px 10px;
    border-radius: 8px;
    font-size: 12px;
    box-shadow: 0 8px 26px rgba(2, 6, 23, 0.6);
    white-space: nowrap;
    z-index: 1300;
  }

  @media (max-width:1100px) {
    .sidebar {
      left: 8px;
      width: 86px;
    }

    .sidebar .label,
    .sidebar .meta,
    .sidebar .badge-small {
      display: none;
    }
  }
</style>

<aside class="sidebar" id="appSidebar" role="complementary" aria-label="Admin sidebar">
  <div class="profile" role="group" aria-label="Profile">
    <div class="avatar" tabindex="0" aria-hidden="false">
      <img src="<?= $profileImg ?>" alt="Profile image">
    </div>
    <div class="meta">
      <h6 id="profileName"><?= $name ?></h6>
      <p id="profileEmail"><?= $email ?></p>
      <div class="quick">
        <button title="Edit profile" onclick="sidebarOpenProfile()" data-tooltip="Edit profile"><i
            class="fas fa-edit"></i></button>
        <button title="View profile" onclick="sidebarOpenProfile(true)" data-tooltip="View profile"><i
            class="fas fa-user"></i></button>
      </div>
    </div>
  </div>

  <div class="search" role="search" aria-label="Search sidebar">
    <i class="fas fa-search"></i>
    <input type="search" id="sidebarSearch" placeholder="Search…" aria-label="Search">
  </div>

  <nav role="navigation" aria-label="Main sidebar navigation">
    <a class="nav-link active" data-target="dashboard" data-action="nav" role="link" tabindex="0"
      data-tooltip="Dashboard">
      <i class="fas fa-chart-line" aria-hidden="true"></i><span class="label">Dashboard</span><span class="badge-small"
        id="badge-dashboard">—</span>
    </a>

    <a class="nav-link" data-target="events" data-action="nav" tabindex="0" data-tooltip="Events & calendar">
      <i class="fas fa-calendar-alt"></i><span class="label">Events</span><span class="badge-small"
        id="badge-events">0</span>
    </a>

    <a class="nav-link" data-target="jobboard" data-action="nav" tabindex="0" data-tooltip="Jobs & postings">
      <i class="fas fa-briefcase"></i><span class="label">Job Board</span><span class="badge-small"
        id="badge-jobs">0</span>
    </a>

    <a class="nav-link" data-target="gallery" data-action="nav" tabindex="0" data-tooltip="Event gallery">
      <i class="fas fa-image"></i><span class="label">Gallery</span><span class="badge-small"
        id="badge-gallery">0</span>
    </a>

    <a class="nav-link" data-target="donations" data-action="nav" tabindex="0" data-tooltip="Donations & donors">
      <i class="fas fa-hand-holding-heart"></i><span class="label">Donations</span><span class="badge-small"
        id="badge-donors">0</span>
    </a>

    <!-- user management toggle (no data-action="nav" so generic nav handler ignores it) -->
    <a class="nav-link" id="umToggle" role="button" aria-expanded="false" tabindex="0" data-tooltip="User management">
      <i class="fas fa-users"></i><span class="label">User Management</span><i class="fas fa-angle-down"
        style="margin-left:auto;color:var(--muted);font-size:12px"></i>
    </a>

    <div class="submenu" id="umSubmenu" role="group" aria-label="User Management Submenu">
      <a class="nav-link" data-target="alumniDir" data-action="nav" tabindex="0"><i
          class="fas fa-address-book"></i><span class="label">Alumni Directory</span><span class="badge-small"
          id="badge-alumni">—</span></a>
      <a class="nav-link" data-target="students" data-action="nav" tabindex="0"><i
          class="fas fa-user-graduate"></i><span class="label">Students</span><span class="badge-small"
          id="badge-students">—</span></a>
    </div>

    <a class="nav-link" data-target="feedback" data-action="nav" tabindex="0"><i class="fas fa-comments"></i><span
        class="label">Feedback</span><span class="badge-small" id="badge-feedback">0</span></a>
    <a class="nav-link" data-target="news" data-action="nav" tabindex="0"><i class="fas fa-newspaper"></i><span
        class="label">News</span></a>
    <a class="nav-link" data-target="friends" data-action="nav" tabindex="0"><i class="fas fa-users-cog"></i><span
        class="label">Friends Circles</span></a>
    <a class="nav-link" data-target="profile" data-action="nav" tabindex="0"><i class="fas fa-user-cog"></i><span
        class="label">Profile Settings</span></a>
  </nav>

  <div class="footer" role="contentinfo">
    <div class="logout"><a href="logout.php" style="color:#ffdddd;text-decoration:none;"><i
          class="fas fa-sign-out-alt"></i> <span class="label">Logout</span></a></div>
    <button class="collapseBtn" id="collapseBtn" aria-label="Toggle sidebar (c)" title="Collapse sidebar (c)">☰</button>
  </div>
</aside>

<script>
  (function () {
    const sidebar = document.getElementById('appSidebar');
    const collapseBtn = document.getElementById('collapseBtn');
    const umToggle = document.getElementById('umToggle');
    const umSub = document.getElementById('umSubmenu');

    // generic nav handler - only for links with data-action="nav"
    function handleNavClick(ev) {
      // find the .nav-link that has data-action="nav"
      const el = ev.currentTarget;
      if (!el || el.getAttribute('data-action') !== 'nav') return;
      // set active
      document.querySelectorAll('.sidebar .nav-link').forEach(n => n.classList.remove('active'));
      el.classList.add('active');
      const target = el.getAttribute('data-target');
      if (target) localStorage.setItem('lastSidebarPage', target);
      if (typeof window.showPage === 'function' && target) {
        try { window.showPage(target, { currentTarget: el }); } catch (e) { console.warn(e); location.hash = '#' + target; }
      } else if (target) {
        document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
        const p = document.getElementById(target);
        if (p) p.classList.add('active');
      }
    }

    // attach to only nav items with data-action="nav"
    document.querySelectorAll('.sidebar .nav-link[data-action="nav"]').forEach(link => {
      link.addEventListener('click', handleNavClick);
      link.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); link.click(); } });
    });

    // submenu toggle (exposed globally for legacy inline onclick support)
    window.toggleSubmenu = function (e) {
      if (e) { e.preventDefault(); e.stopPropagation(); }
      umSub.classList.toggle('open');
      umToggle.setAttribute('aria-expanded', umSub.classList.contains('open') ? 'true' : 'false');
    };

    // ensure clicking the umToggle toggles submenu and doesn't activate nav handler
    umToggle.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      window.toggleSubmenu(e);
    });
    umToggle.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); umToggle.click(); } });

    // collapse toggle
    collapseBtn.addEventListener('click', () => {
      sidebar.classList.toggle('collapsed');
      collapseBtn.innerText = sidebar.classList.contains('collapsed') ? '☰' : '✕';
      localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed') ? '1' : '0');
    });

    // search filter
    const searchInput = document.getElementById('sidebarSearch');
    if (searchInput) {
      searchInput.addEventListener('input', (e) => {
        const q = e.target.value.trim().toLowerCase();
        document.querySelectorAll('.sidebar nav .nav-link').forEach(link => {
          const label = (link.querySelector('.label')?.textContent || '').toLowerCase();
          link.style.display = (!q || label.includes(q)) ? '' : 'none';
        });
      });
    }

    // profile quick open
    window.sidebarOpenProfile = function (viewOnly = false) {
      if (typeof window.showPage === 'function') {
        window.showPage('profile', { currentTarget: document.querySelector('.nav-link[data-target="profile"]') });
        setTimeout(() => { if (!viewOnly) { const f = document.querySelector('#profileForm'); if (f) { const first = f.querySelector('input,textarea,select'); if (first) first.focus(); } } }, 200);
      } else location.hash = '#profile';
    };

    // render server counts
    function renderCounts() {
      const counts = window.SIDEBAR_COUNTS || {};
      const map = { events: 'badge-events', jobs: 'badge-jobs', gallery: 'badge-gallery', donors: 'badge-donors', feedback: 'badge-feedback', alumni: 'badge-alumni', students: 'badge-students', dashboard: 'badge-dashboard' };
      Object.keys(map).forEach(k => {
        const el = document.getElementById(map[k]);
        if (!el) return;
        const v = (typeof counts[k] !== 'undefined') ? counts[k] : (k === 'dashboard' ? (counts.alumni || '—') : '—');
        el.textContent = (v === 0 || v === '0') ? '0' : (v === '—' ? '—' : Number(v).toLocaleString());
        if (v === '—') { el.style.background = 'rgba(255,255,255,0.06)'; el.style.color = '#fff'; return; }
        const n = Number(v);
        if (!isFinite(n)) { el.style.background = 'rgba(255,255,255,0.06)'; return; }
        if (n === 0) { el.style.background = 'rgba(255,255,255,0.04)'; el.style.color = '#fff'; }
        else if (n < 10) { el.style.background = 'linear-gradient(90deg,#10b981,#06b6d4)'; el.style.color = '#fff'; }
        else if (n < 100) { el.style.background = 'linear-gradient(90deg,#f59e0b,#f97316)'; el.style.color = '#fff'; }
        else { el.style.background = 'linear-gradient(90deg,#ef4444,#b91c1c)'; el.style.color = '#fff'; }
      });
    }

    document.addEventListener('DOMContentLoaded', () => {
      if (localStorage.getItem('sidebarCollapsed') === '1') { sidebar.classList.add('collapsed'); collapseBtn.innerText = '☰'; }
      const last = localStorage.getItem('lastSidebarPage');
      if (last) { const link = document.querySelector(`.sidebar .nav-link[data-target="${last}"]`); if (link) { document.querySelectorAll('.sidebar .nav-link').forEach(n => n.classList.remove('active')); link.classList.add('active'); } }
      setTimeout(renderCounts, 40);

      document.addEventListener('keydown', (e) => {
        if (e.key === 's' && document.activeElement.tagName.toLowerCase() !== 'input') { const s = document.getElementById('sidebarSearch'); if (s) { s.focus(); } }
        if (e.key === 'c') { collapseBtn.click(); }
      });
    });

    window.sidebarUpdateCounts = function (newCounts) { window.SIDEBAR_COUNTS = Object.assign({}, window.SIDEBAR_COUNTS || {}, newCounts || {}); renderCounts(); };
  })();
</script>