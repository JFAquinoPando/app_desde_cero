import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const app = document.querySelector('[data-report-app]');
    if (!app) return;

    const screens = Array.from(app.querySelectorAll('[data-screen]'));
    const showScreen = (screen) => {
        screens.forEach((node) => {
            node.classList.toggle('hidden', node.dataset.screen !== screen);
        });
        app.dataset.screen = screen;
    };

    app.querySelectorAll('[data-go-screen]').forEach((button) => {
        button.addEventListener('click', () => showScreen(button.dataset.goScreen));
    });

    app.querySelectorAll('[data-nav-screen]').forEach((button) => {
        button.addEventListener('click', () => showScreen(button.dataset.navScreen));
    });

    const searchInput = app.querySelector('[data-search-input]');
    const searchClear = app.querySelector('[data-search-clear]');
    if (searchInput && searchClear) {
        searchInput.addEventListener('input', () => {
            searchClear.classList.toggle('hidden', !searchInput.value);
        });
        searchClear.addEventListener('click', () => {
            searchInput.value = '';
            searchClear.classList.add('hidden');
        });
    }

    const activeTitle = app.querySelector('[data-active-report-title]');
    const activeAddress = app.querySelector('[data-active-report-address]');
    const activeIcon = app.querySelector('[data-active-report-icon]');
    const activeStatus = app.querySelector('[data-active-report-status]');
    app.querySelectorAll('[data-pin]').forEach((pin) => {
        pin.addEventListener('click', () => {
            if (activeTitle) activeTitle.textContent = pin.dataset.pinTitle || '';
            if (activeAddress) activeAddress.textContent = `${pin.dataset.pinAddress || ''} · 120m`;
            if (activeStatus) activeStatus.textContent = 'Pending';
            if (activeIcon) {
                const color = pin.dataset.pinColor || '#E63946';
                activeIcon.style.backgroundColor = `${color}10`;
                activeIcon.innerHTML = pin.dataset.pinCategory === 'Pothole'
                    ? '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="text-[#F4B400]"><path d="M12 4l8 16H4L12 4z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 9v4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="17" r="1" fill="currentColor"/></svg>'
                    : '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="text-[#E63946]"><path d="M7 7h10l-1 12H8L7 7z" stroke="currentColor" stroke-width="1.8"/><path d="M9 7V5a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.8"/></svg>';
            }
        });
    });

    const categoryButtons = Array.from(app.querySelectorAll('[data-category-btn]'));
    const photoPreview = app.querySelector('[data-photo-preview]');
    const photoUpload = app.querySelector('[data-photo-upload]');
    const photoRemove = app.querySelector('[data-photo-remove]');
    const categoryImages = {
        Pothole: 'https://images.unsplash.com/photo-1597171642837-3eb6c4c08fd0?w=400',
        Garbage: 'https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?w=400',
    };

    const activateCategory = (category) => {
        categoryButtons.forEach((button) => {
            const active = button.dataset.categoryBtn === category;
            const color = button.dataset.activeColor || '#E63946';
            button.style.backgroundColor = active ? `${color}15` : 'white';
            button.style.borderColor = active ? color : '#e2e8f0';
            button.style.color = active ? color : '#475569';
            button.style.fontWeight = active ? '600' : '400';
        });
        if (photoPreview) photoPreview.src = categoryImages[category] || photoPreview.src;
    };

    categoryButtons.forEach((button) => {
        button.addEventListener('click', () => activateCategory(button.dataset.categoryBtn));
    });
    if (photoUpload) photoUpload.addEventListener('click', () => activateCategory(categoryButtons.find((button) => button.style.fontWeight === '600')?.dataset.categoryBtn || 'Pothole'));
    if (photoRemove && photoPreview) {
        photoRemove.addEventListener('click', () => {
            photoPreview.classList.add('opacity-40');
            setTimeout(() => photoPreview.classList.remove('opacity-40'), 140);
        });
    }

    const submitReport = app.querySelector('[data-submit-report]');
    const ticketChip = app.querySelector('[data-ticket-chip]');
    if (submitReport && ticketChip) {
        submitReport.addEventListener('click', () => {
            const nextTicket = `RTB-2026-${String(184).padStart(4, '0')}`;
            ticketChip.textContent = `Ticket #${nextTicket}`;
            showScreen('success');
        });
    }

    const filters = Array.from(app.querySelectorAll('[data-filter]'));
    const cards = Array.from(app.querySelectorAll('[data-report-card]'));
    const emptyFilter = app.querySelector('[data-empty-filter]');
    const setFilter = (filter) => {
        filters.forEach((button) => {
            const active = button.dataset.filter === filter;
            button.style.backgroundColor = active ? '#0f172a' : 'white';
            button.style.color = active ? 'white' : '#475569';
            button.style.borderColor = active ? '#0f172a' : '#e2e8f0';
        });
        let visible = 0;
        cards.forEach((card) => {
            const match = filter === 'All' || card.dataset.status === filter;
            card.classList.toggle('hidden', !match);
            if (match) visible += 1;
        });
        if (emptyFilter) emptyFilter.classList.toggle('hidden', visible > 0);
    };
    filters.forEach((button) => button.addEventListener('click', () => setFilter(button.dataset.filter)));
    setFilter('All');

    app.querySelectorAll('[data-toggle-switch]').forEach((button) => {
        button.addEventListener('click', () => {
            const on = button.dataset.on === 'true';
            button.dataset.on = String(!on);
            button.style.backgroundColor = on ? '#cbd5e1' : '#34C759';
            const knob = button.querySelector('div');
            if (knob) knob.style.left = on ? '2px' : '18px';
        });
    });

    showScreen('onboarding');
});
