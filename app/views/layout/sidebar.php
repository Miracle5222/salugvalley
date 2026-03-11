<div class="flex h-screen">
  <aside id="sidebar" class="w-64 bg-white h-full border-r sv-sidebar" style="z-index:50;">
    <div class="sv-sidebar-brand flex items-center justify-center p-2">
      <!-- Sidebar collapse toggle button for desktop -->
      <button id="sv-collapse-toggle" title="Toggle sidebar" class="p-1 rounded sv-btn" style="padding:4px 6px; border-radius:4px; background:transparent; color:var(--sv-primary); border:none; cursor:pointer;">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
    </div>

    <nav class="flex flex-col">
      <a href="index.php?page=dashboard" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-gray-100 text-gray-800 flex-nowrap whitespace-nowrap" style="display: flex; flex-direction: row; align-items: center;">
        <svg class="sv-link-icon flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20" stroke-width="2">
          <rect x="3" y="3" width="7" height="7" rx="1"/>
          <rect x="14" y="3" width="7" height="7" rx="1"/>
          <rect x="14" y="14" width="7" height="7" rx="1"/>
          <rect x="3" y="14" width="7" height="7" rx="1"/>
        </svg>
        <span class="sv-link-text">Dashboard</span>
      </a>

      <a href="index.php?page=reports" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-gray-100 text-gray-800 flex-nowrap whitespace-nowrap" style="display: flex; flex-direction: row; align-items: center;">
        <svg class="sv-link-icon flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20" stroke-width="2">
          <path d="M3 7h18M7 11h10M5 15h14" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M9 3v4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span class="sv-link-text">Reports</span>
      </a>

      <!-- Projects Dropdown Menu -->
      <div class="sv-projects-menu">
        <button id="projects-dropdown-toggle" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-gray-100 text-gray-800 flex-nowrap whitespace-nowrap w-full text-left" style="display: flex; flex-direction: row; align-items: center; background: none; border: none; cursor: pointer;">
          <svg class="sv-link-icon flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20" stroke-width="2">
            <path d="M3 7h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M3 7l9 6 9-6" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="sv-link-text">Projects</span>
          <svg class="sv-dropdown-icon flex-shrink-0 ml-auto" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16" stroke-width="2" style="transition: transform 0.3s ease;">
            <path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>

        <div id="projects-submenu" class="sv-submenu hidden bg-gray-50 border-l-2" style="border-left-color: var(--sv-primary);">
          <a href="index.php?page=projects" class="flex items-center gap-2 py-2 rounded hover:bg-gray-100 text-gray-700 text-sm flex-nowrap whitespace-nowrap" style="display: flex; flex-direction: row; align-items: center; padding-left: 36px; padding-right: 16px;">
            <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14" stroke-width="2">
              <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>View Projects</span>
          </a>

          <?php if (($user['role'] ?? '') !== 'owner'): ?>
          <a href="index.php?page=project_create" class="flex items-center gap-2 py-2 rounded hover:bg-gray-100 text-gray-700 text-sm flex-nowrap whitespace-nowrap" style="display: flex; flex-direction: row; align-items: center; padding-left: 36px; padding-right: 16px;">
            <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14" stroke-width="2">
              <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Create Project Proposal</span>
          </a>
          <?php endif; ?>


          <a href="index.php?page=expenses&id=4" class="flex items-center gap-2 py-2 rounded hover:bg-gray-100 text-gray-700 text-sm flex-nowrap whitespace-nowrap" style="display: flex; flex-direction: row; align-items: center; padding-left: 36px; padding-right: 16px;">
            <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14" stroke-width="2">
              <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Expenses</span>
          </a>

          <a href="index.php?page=progress&id=4" class="flex items-center gap-2 py-2 rounded hover:bg-gray-100 text-gray-700 text-sm flex-nowrap whitespace-nowrap" style="display: flex; flex-direction: row; align-items: center; padding-left: 36px; padding-right: 16px;">
            <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14" stroke-width="2">
              <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Progress Reports</span>
          </a>
            <a href="index.php?page=expenses&id=4" class="flex items-center gap-2 py-2 rounded hover:bg-gray-100 text-gray-700 text-sm flex-nowrap whitespace-nowrap" style="display: flex; flex-direction: row; align-items: center; padding-left: 36px; padding-right: 16px;">
              <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14" stroke-width="2">
                <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <span>Expenses</span>
            </a>
          </a>
        </div>
      </div>

      <!-- Users Dropdown Menu (Hidden for Owners) -->
      <?php if (($user['role'] ?? '') !== 'owner'): ?>
      <div class="sv-users-menu">
        <button id="users-dropdown-toggle" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-gray-100 text-gray-800 flex-nowrap whitespace-nowrap w-full text-left" style="display: flex; flex-direction: row; align-items: center; background: none; border: none; cursor: pointer;">
          <svg class="sv-link-icon flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20" stroke-width="2">
            <circle cx="12" cy="8" r="3" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M6 20c0-3.3 2.7-6 6-6s6 2.7 6 6" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="sv-link-text">Users</span>
          <svg class="sv-dropdown-icon flex-shrink-0 ml-auto" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16" stroke-width="2" style="transition: transform 0.3s ease;">
            <path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>

        <!-- Dropdown submenu -->
        <div id="users-submenu" class="sv-submenu hidden bg-gray-50 border-l-2" style="border-left-color: var(--sv-primary);">
          <a href="index.php?page=users-view" class="flex items-center gap-2 py-2 rounded hover:bg-gray-100 text-gray-700 text-sm flex-nowrap whitespace-nowrap" style="display: flex; flex-direction: row; align-items: center; padding-left: 36px; padding-right: 16px;">
            <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14" stroke-width="2">
              <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Users</span>
          </a>

          <a href="index.php?page=owners-list" class="flex items-center gap-2 py-2 rounded hover:bg-gray-100 text-gray-700 text-sm flex-nowrap whitespace-nowrap" style="display: flex; flex-direction: row; align-items: center; padding-left: 36px; padding-right: 16px;">
            <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14" stroke-width="2">
              <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Owners</span>
          </a>
        </div>
      </div>
      <?php endif; ?>

      <div class="mt-4 border-t pt-4 px-4">
        <a href="index.php?page=logout" class="flex items-center gap-3 py-2 rounded hover:bg-gray-100 text-gray-800 flex-nowrap whitespace-nowrap" style="display: flex; flex-direction: row; align-items: center;">
          <svg class="sv-link-icon flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20" stroke-width="2">
            <path d="M17 16l4-4m0 0l-4-4m4 4H7" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="sv-link-text">Logout</span>
        </a>
      </div>
    </nav>
  </aside>

  <main id="main-content" class="flex-1 p-6 overflow-auto bg-gray-50">
    <!-- Empty content area for now; page-specific views will render here when implemented -->
  </main>
</div>

<script>
  // Dropdown toggle functionality for Users and Projects
  document.addEventListener('DOMContentLoaded', function() {
    // Users
    const usersToggle = document.getElementById('users-dropdown-toggle');
    const usersSubmenu = document.getElementById('users-submenu');
    const usersIcon = usersToggle ? usersToggle.querySelector('.sv-dropdown-icon') : null;

    if (usersToggle && usersSubmenu) {
      usersToggle.addEventListener('click', function(e) {
        e.preventDefault();
        usersSubmenu.classList.toggle('hidden');
        if (usersIcon) usersIcon.style.transform = usersSubmenu.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
      });
    }

    // Projects
    const projectsToggle = document.getElementById('projects-dropdown-toggle');
    const projectsSubmenu = document.getElementById('projects-submenu');
    const projectsIcon = projectsToggle ? projectsToggle.querySelector('.sv-dropdown-icon') : null;

    if (projectsToggle && projectsSubmenu) {
      projectsToggle.addEventListener('click', function(e) {
        e.preventDefault();
        projectsSubmenu.classList.toggle('hidden');
        if (projectsIcon) projectsIcon.style.transform = projectsSubmenu.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
      });
    }

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
      if (!e.target.closest('.sv-users-menu')) {
        if (usersSubmenu) usersSubmenu.classList.add('hidden');
        if (usersIcon) usersIcon.style.transform = 'rotate(0deg)';
      }
      if (!e.target.closest('.sv-projects-menu')) {
        if (projectsSubmenu) projectsSubmenu.classList.add('hidden');
        if (projectsIcon) projectsIcon.style.transform = 'rotate(0deg)';
      }
    });
  });
</script>

