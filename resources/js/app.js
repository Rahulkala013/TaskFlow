import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// ── Toggle buttons (non-Alpine) ──────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  // Toggle switch interactions
  document.querySelectorAll('.toggle').forEach(btn => {
    btn.addEventListener('click', () => btn.classList.toggle('on'));
  });

  // Animate progress bars on load
  document.querySelectorAll('[data-progress]').forEach(el => {
    const target = el.dataset.progress;
    setTimeout(() => { el.style.width = target + '%'; }, 200);
  });

  // Sidebar active glow pulse
  const activeItem = document.querySelector('.sidebar-item.active');
  if (activeItem) {
    activeItem.style.boxShadow = '0 0 12px rgba(124,157,255,0.15)';
  }

  // Toast demo removed from generic JS; moved to inline dashboard script


  // Search keyboard shortcut
  document.addEventListener('keydown', e => {
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
      e.preventDefault();
      document.getElementById('global-search')?.focus();
    }
  });

  // Card hover glow effect
  document.querySelectorAll('.card').forEach(card => {
    card.addEventListener('mousemove', e => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      card.style.background = `radial-gradient(300px circle at ${x}px ${y}px, rgba(124,157,255,0.04), transparent 60%), linear-gradient(135deg, #121826 0%, #182235 100%)`;
    });
    card.addEventListener('mouseleave', () => {
      card.style.background = '';
    });
  });
});

// ── Toast notification system ──────────────────────────────
function showToast(message, type = 'success') {
  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;

  const icons = {
    success: '<svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>',
    info: '<svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0"/></svg>',
    warning: '<svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>',
  };

  toast.innerHTML = `${icons[type] || icons.info}<span>${message}</span>
    <button onclick="this.parentElement.remove()" style="margin-left:auto;opacity:0.6;background:none;border:none;cursor:pointer;color:inherit;">
      <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>`;

  document.body.appendChild(toast);
  setTimeout(() => {
    toast.style.animation = 'slideInRight 0.4s ease-out reverse';
    setTimeout(() => toast.remove(), 400);
  }, 4000);
}

window.showToast = showToast;


  // Search keyboard shortcut (already above)
  // Global dummy-click interceptor removed — all buttons are now properly wired.

