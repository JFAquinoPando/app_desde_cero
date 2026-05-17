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
    const photoMenu = app.querySelector('[data-photo-menu]');
    const photoMenuOpen = app.querySelector('[data-photo-menu-open]');
    const photoMenuClose = app.querySelector('[data-photo-menu-close]');
    const cameraInput = app.querySelector('[data-photo-camera-input]');
    const galleryInput = app.querySelector('[data-photo-gallery-input]');
    const photoCamera = app.querySelector('[data-photo-camera]');
    const photoGallery = app.querySelector('[data-photo-gallery]');
    const photoRemove = app.querySelector('[data-photo-remove]');
    const photoSource = app.querySelector('[data-photo-source]');
    const addressInput = app.querySelector('[data-address-input]');
    const latInput = app.querySelector('[data-lat-input]');
    const lngInput = app.querySelector('[data-lng-input]');
    const latDisplay = app.querySelector('[data-lat-display]');
    const lngDisplay = app.querySelector('[data-lng-display]');
    const useLocationButton = app.querySelector('[data-use-location]');
    const openMapButton = app.querySelector('[data-open-map]');
    const mapModal = app.querySelector('[data-map-modal]');
    const closeMapButton = app.querySelector('[data-close-map]');
    const saveMapButton = app.querySelector('[data-save-map]');
    const setCurrentOnMapButton = app.querySelector('[data-set-current-on-map]');
    const mapCanvas = app.querySelector('[data-map-canvas]');
    const mapLocationLabel = app.querySelector('[data-map-location-label]');
    const reportList = app.querySelector('[data-report-list]');
    const reportTotal = app.querySelector('[data-report-total]');
    const countPending = app.querySelector('[data-count-pending]');
    const countSent = app.querySelector('[data-count-sent]');
    const countResolved = app.querySelector('[data-count-resolved]');
    const nearbyCount = app.querySelector('[data-nearby-count]');
    const successEmails = app.querySelector('[data-success-emails]');
    const reportTitle = app.querySelector('[data-active-report-title]');
    const reportAddress = app.querySelector('[data-active-report-address]');
    const reportStatus = app.querySelector('[data-active-report-status]');
    const reportIcon = app.querySelector('[data-active-report-icon]');
    const reportPreview = app.querySelector('[data-active-report]');
    const loginForm = app.querySelector('[data-login-form]');
    const loginEmail = app.querySelector('[data-login-email]');
    const loginPassword = app.querySelector('[data-login-password]');
    const loginMessage = app.querySelector('[data-login-message]');
    const logoutButton = app.querySelector('[data-logout-button]');
    const googleMapsKey = app.dataset.googleMapsKey || '';
    const categoriesUrl = '/api/categories';
    const reportsUrl = '/api/reports';
    const authBase = '/api';
    const defaultCenter = { lat: -25.2637, lng: -57.5759, address: 'Asuncion center' };
    const state = {
        categories: [],
        reports: [],
        selectedCategory: 'Garbage',
        selectedPhotoFile: null,
        selectedPhotoUrl: null,
        selectedLat: null,
        selectedLng: null,
        selectedAddress: 'Av. Mcal. López 1234, Asunción',
        mapSelection: defaultCenter,
    };
    const categoryImages = {
        Pothole: 'https://images.unsplash.com/photo-1597171642837-3eb6c4c08fd0?w=400',
        Garbage: 'https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?w=400',
    };
    let cards = [];
    const getToken = () => localStorage.getItem('reportatubarrio_token');
    const setToken = (token) => {
        if (token) localStorage.setItem('reportatubarrio_token', token);
        else localStorage.removeItem('reportatubarrio_token');
    };
    const authHeaders = () => {
        const headers = { Accept: 'application/json' };
        const token = getToken();
        if (token) headers.Authorization = `Bearer ${token}`;
        return headers;
    };
    const apiFetch = (path, options = {}) => fetch(`${authBase}${path}`, {
        ...options,
        headers: {
            ...(options.headers || {}),
            ...authHeaders(),
        },
    });

    const loadImageFile = (file, sourceLabel) => {
        if (!file || !photoPreview) return;
        state.selectedPhotoFile = file;
        const reader = new FileReader();
        reader.onload = () => {
            photoPreview.src = String(reader.result || photoPreview.src);
            state.selectedPhotoUrl = String(reader.result || '');
            if (photoSource) photoSource.textContent = sourceLabel;
        };
        reader.readAsDataURL(file);
    };

    const setLatLng = (lat, lng) => {
        state.selectedLat = lat;
        state.selectedLng = lng;
        if (latInput) latInput.value = String(lat);
        if (lngInput) lngInput.value = String(lng);
        if (latDisplay) latDisplay.textContent = Number(lat).toFixed(6);
        if (lngDisplay) lngDisplay.textContent = Number(lng).toFixed(6);
    };

    const setAddress = (address) => {
        state.selectedAddress = address;
        if (addressInput) addressInput.value = address;
        if (mapLocationLabel) mapLocationLabel.textContent = address;
    };

    let map = null;
    let marker = null;
    let geocoder = null;
    let mapReadyPromise = null;

    const ensureGoogleMaps = () => {
        if (!googleMapsKey) return Promise.resolve(false);
        if (window.google && window.google.maps) return Promise.resolve(true);
        if (mapReadyPromise) return mapReadyPromise;

        mapReadyPromise = new Promise((resolve, reject) => {
            window.__initReportMap = () => resolve(true);
            const script = document.createElement('script');
            script.src = `https://maps.googleapis.com/maps/api/js?key=${encodeURIComponent(googleMapsKey)}&callback=__initReportMap`;
            script.async = true;
            script.defer = true;
            script.onerror = () => reject(new Error('Google Maps failed to load'));
            document.head.appendChild(script);
        });

        return mapReadyPromise;
    };

    const placeMarker = (latLng, fromGeocoder = false) => {
        if (!window.google || !window.google.maps) return;
        const position = latLng instanceof window.google.maps.LatLng ? latLng : new window.google.maps.LatLng(latLng.lat, latLng.lng);
        if (!marker) {
            marker = new window.google.maps.Marker({ position, map, draggable: true });
            marker.addListener('dragend', (event) => {
                const lat = event.latLng.lat();
                const lng = event.latLng.lng();
                setLatLng(lat, lng);
                reverseGeocode(lat, lng);
            });
        } else {
            marker.setPosition(position);
        }
        if (map) map.panTo(position);
        setLatLng(position.lat(), position.lng());
        if (!fromGeocoder) reverseGeocode(position.lat(), position.lng());
    };

    const reverseGeocode = (lat, lng) => {
        if (!geocoder && window.google && window.google.maps) {
            geocoder = new window.google.maps.Geocoder();
        }
        if (!geocoder) {
            setAddress(`Lat ${lat.toFixed(6)}, Lng ${lng.toFixed(6)}`);
            return;
        }
        geocoder.geocode({ location: { lat, lng } }, (results, status) => {
            if (status === 'OK' && results && results[0]) {
                setAddress(results[0].formatted_address || `Lat ${lat.toFixed(6)}, Lng ${lng.toFixed(6)}`);
            } else {
                setAddress(`Lat ${lat.toFixed(6)}, Lng ${lng.toFixed(6)}`);
            }
        });
    };

    const openMapModal = async () => {
        if (!mapModal || !mapCanvas) return;
        mapModal.classList.remove('hidden');

        const ready = await ensureGoogleMaps().catch(() => false);
        if (!ready) {
            mapCanvas.innerHTML = '<div class="h-full flex items-center justify-center p-6 text-center text-slate-500 text-sm">Google Maps API key not configured. Add `GOOGLE_MAPS_API_KEY` to enable map selection.</div>';
            return;
        }

        if (!map) {
            map = new window.google.maps.Map(mapCanvas, {
                center: { lat: defaultCenter.lat, lng: defaultCenter.lng },
                zoom: 15,
                disableDefaultUI: true,
                clickableIcons: false,
                streetViewControl: false,
                mapTypeControl: false,
            });

            geocoder = new window.google.maps.Geocoder();

            map.addListener('click', (event) => {
                if (!event.latLng) return;
                placeMarker(event.latLng);
            });
        }

        if (!marker) {
            placeMarker(defaultCenter, true);
            setAddress(defaultCenter.address);
        }

        window.setTimeout(() => window.google.maps.event.trigger(map, 'resize'), 0);
    };

    const activateCategory = (category) => {
        state.selectedCategory = category;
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

    const formatDate = (value) => {
        if (!value) return '';
        const date = new Date(value);
        return new Intl.DateTimeFormat('en-US', { month: 'short', day: '2-digit', year: 'numeric' }).format(date);
    };

    const getCategoryMeta = (report) => {
        const slug = report.category?.slug || report.category?.name?.toLowerCase() || '';
        if (slug.includes('pothole')) {
            return { label: 'Pothole', color: '#F4B400', icon: 'pothole' };
        }

        return { label: 'Garbage', color: '#E63946', icon: 'garbage' };
    };

    const getStatusMeta = (status) => {
        if (status === 'Resolved') return { label: 'Resolved', classes: 'bg-green-100 text-green-700', color: '#34C759' };
        if (status === 'Sent to Municipality') return { label: 'Sent to Municipality', classes: 'bg-blue-100 text-blue-700', color: '#2D7EF7' };
        return { label: 'Pending', classes: 'bg-orange-100 text-orange-700', color: '#FF8A3D' };
    };

    const renderReportCard = (report) => {
        const category = getCategoryMeta(report);
        const status = getStatusMeta(report.status);
        const photo = report.photo_url || 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=200';

        return `
            <article data-report-card data-status="${status.label}" data-report-id="${report.id}" class="bg-white rounded-xl border border-slate-100 p-2.5 flex gap-3 shadow-sm active:scale-[0.99] transition">
                <div class="relative w-14 h-14 rounded-lg overflow-hidden flex-shrink-0"><img src="${photo}" alt="${category.label}" class="w-full h-full object-cover"></div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-1.5 mb-1"><span class="px-1.5 py-0.5 rounded text-white flex items-center gap-1 text-[9px] font-semibold" style="background-color:${category.color}">${category.icon === 'pothole' ? '<svg width="9" height="9" viewBox="0 0 24 24" fill="none"><path d="M12 4l8 16H4L12 4z" stroke="currentColor" stroke-width="2"/></svg>' : '<svg width="9" height="9" viewBox="0 0 24 24" fill="none"><path d="M7 7h10l-1 12H8L7 7z" stroke="currentColor" stroke-width="2"/></svg>'} ${category.label}</span><span class="text-slate-400 text-[10px]">${formatDate(report.created_at)}</span></div>
                    <div class="text-slate-900 truncate text-[12px] font-semibold">${report.address || ''}</div>
                    <div class="flex items-center justify-between mt-1"><span class="inline-block px-2 py-0.5 rounded-full ${status.classes} text-[9px] font-semibold">${status.label}</span><span class="text-slate-400 text-[9px]">#${report.ticket || ''}</span></div>
                </div>
            </article>
        `;
    };

    const renderReportsPanel = () => {
        if (!reportList) return;
        const reports = state.reports;
        reportList.innerHTML = reports.map(renderReportCard).join('');
        cards = Array.from(reportList.querySelectorAll('[data-report-card]'));

        const counts = reports.reduce((acc, report) => {
            const status = report.status || 'Pending';
            acc.total += 1;
            if (status === 'Resolved') acc.resolved += 1;
            else if (status === 'Sent to Municipality') acc.sent += 1;
            else acc.pending += 1;
            return acc;
        }, { total: 0, pending: 0, sent: 0, resolved: 0 });

        if (reportTotal) reportTotal.textContent = String(counts.total);
        if (countPending) countPending.textContent = String(counts.pending);
        if (countSent) countSent.textContent = String(counts.sent);
        if (countResolved) countResolved.textContent = String(counts.resolved);
        if (nearbyCount) nearbyCount.textContent = String(counts.total + 5);
        if (!reports.length) {
            const emptyFilter = app.querySelector('[data-empty-filter]');
            if (emptyFilter) emptyFilter.classList.remove('hidden');
        }
    };

    const renderSuccessEmails = (report) => {
        if (!successEmails) return;
        const routes = report?.report_routes || report?.reportRoutes || [];
        if (!routes.length) return;

        successEmails.innerHTML = routes.map((route) => `
            <div class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#34C759]"></span><span class="text-[12px]">${route.recipient_email || ''}</span></div>
        `).join('');
    };

    const renderDashboardFocus = (report) => {
        if (!reportTitle || !reportAddress || !reportStatus || !reportIcon || !report) return;
        const category = getCategoryMeta(report);
        const status = getStatusMeta(report.status);
        reportTitle.textContent = report.address || 'Latest report';
        reportAddress.textContent = `${report.address || ''}`;
        reportStatus.textContent = status.label;
        reportStatus.className = `px-2 py-1 rounded-full ${status.classes} text-[10px] font-semibold`;
        reportIcon.style.backgroundColor = `${category.color}10`;
        reportIcon.innerHTML = category.icon === 'pothole'
            ? '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="text-[#F4B400]"><path d="M12 4l8 16H4L12 4z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 9v4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="17" r="1" fill="currentColor"/></svg>'
            : '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="text-[#E63946]"><path d="M7 7h10l-1 12H8L7 7z" stroke="currentColor" stroke-width="1.8"/><path d="M9 7V5a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.8"/></svg>';
    };

    const loadCategories = async () => {
        const response = await apiFetch('/categories');
        const payload = await response.json();
        state.categories = payload;
    };

    const loadReports = async () => {
        const response = await apiFetch('/reports');
        const payload = await response.json();
        state.reports = payload.data || [];
        renderReportsPanel();
        if (state.reports[0]) renderDashboardFocus(state.reports[0]);
        if (state.reports[0]) renderSuccessEmails(state.reports[0]);
    };

    const loadMe = async () => {
        const response = await apiFetch('/me');
        if (!response.ok) return null;
        return response.json();
    };

    const findCategoryId = (name) => {
        const category = state.categories.find((item) => item.name === name || item.slug === name.toLowerCase());
        return category ? category.id : null;
    };

    const refreshAfterCreate = async (report) => {
        state.reports = [report, ...state.reports.filter((item) => item.id !== report.id)];
        renderReportsPanel();
        renderDashboardFocus(report);
        renderSuccessEmails(report);
    };

    if (loginForm && loginEmail && loginPassword) {
        loginForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (loginMessage) loginMessage.textContent = 'Signing in...';

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        email: loginEmail.value,
                        password: loginPassword.value,
                    }),
                });

                const payload = await response.json().catch(() => ({}));
                if (!response.ok) throw new Error(payload.message || 'Login failed');

                setToken(payload.token);
                const me = await loadMe();
                if (loginMessage) loginMessage.textContent = me ? `Welcome, ${me.name}` : 'Signed in';
                await loadReports();
                showScreen('map');
            } catch (error) {
                setToken(null);
                if (loginMessage) loginMessage.textContent = error instanceof Error ? error.message : 'Login failed';
            }
        });
    }

    if (logoutButton) {
        logoutButton.addEventListener('click', async () => {
            await apiFetch('/logout', { method: 'POST' }).catch(() => null);
            setToken(null);
            state.reports = [];
            renderReportsPanel();
            showScreen('onboarding');
        });
    }

    categoryButtons.forEach((button) => {
        button.addEventListener('click', () => activateCategory(button.dataset.categoryBtn));
    });
    if (photoMenuOpen && photoMenu) photoMenuOpen.addEventListener('click', () => photoMenu.classList.remove('hidden'));
    if (photoMenuClose && photoMenu) photoMenuClose.addEventListener('click', () => photoMenu.classList.add('hidden'));
    if (photoMenu) photoMenu.addEventListener('click', (event) => {
        if (event.target === photoMenu) photoMenu.classList.add('hidden');
    });
    if (photoCamera && cameraInput) photoCamera.addEventListener('click', () => cameraInput.click());
    if (photoGallery && galleryInput) photoGallery.addEventListener('click', () => galleryInput.click());
    if (cameraInput) cameraInput.addEventListener('change', () => {
        const file = cameraInput.files && cameraInput.files[0];
        if (file) loadImageFile(file, 'Fuente: camara');
        if (photoMenu) photoMenu.classList.add('hidden');
    });
    if (galleryInput) galleryInput.addEventListener('change', () => {
        const file = galleryInput.files && galleryInput.files[0];
        if (file) loadImageFile(file, 'Fuente: galeria');
        if (photoMenu) photoMenu.classList.add('hidden');
    });
    if (photoRemove && photoPreview) {
        photoRemove.addEventListener('click', () => {
            photoPreview.classList.add('opacity-40');
            setTimeout(() => photoPreview.classList.remove('opacity-40'), 140);
        });
    }

    if (useLocationButton) useLocationButton.addEventListener('click', () => {
        if (!navigator.geolocation) {
            setAddress('Geolocation not supported');
            return;
        }
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                setLatLng(lat, lng);
                reverseGeocode(lat, lng);
            },
            () => {
                setAddress('Unable to retrieve location');
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });

    if (openMapButton) openMapButton.addEventListener('click', openMapModal);
    if (closeMapButton && mapModal) closeMapButton.addEventListener('click', () => mapModal.classList.add('hidden'));
    if (mapModal) mapModal.addEventListener('click', (event) => {
        if (event.target === mapModal) mapModal.classList.add('hidden');
    });
    if (saveMapButton && mapModal) saveMapButton.addEventListener('click', () => mapModal.classList.add('hidden'));
    if (setCurrentOnMapButton) setCurrentOnMapButton.addEventListener('click', () => {
        if (!navigator.geolocation) return;
        navigator.geolocation.getCurrentPosition((position) => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            placeMarker({ lat, lng });
        });
    });

    const submitReport = app.querySelector('[data-submit-report]');
    const ticketChip = app.querySelector('[data-ticket-chip]');
    if (submitReport && ticketChip) {
        submitReport.addEventListener('click', async () => {
            const categoryId = findCategoryId(state.selectedCategory);
            if (!categoryId) {
                ticketChip.textContent = 'Missing category';
                return;
            }

            const formData = new FormData();
            formData.append('category_id', String(categoryId));
            formData.append('address', state.selectedAddress || (addressInput ? addressInput.value : ''));
            formData.append('description', app.querySelector('[data-description-input]')?.value || '');
            formData.append('latitude', String(state.selectedLat ?? ''));
            formData.append('longitude', String(state.selectedLng ?? ''));

            if (state.selectedPhotoFile) {
                formData.append('photo_file', state.selectedPhotoFile);
            } else if (photoPreview?.src) {
                formData.append('photo_path', photoPreview.src);
            }

            submitReport.disabled = true;
            submitReport.textContent = 'Saving...';

            try {
                const response = await apiFetch('/reports', {
                    method: 'POST',
                    body: formData,
                });

                if (!response.ok) {
                    const error = await response.json().catch(() => ({}));
                    throw new Error(error.message || 'Could not save report');
                }

                const report = await response.json();
                ticketChip.textContent = `Ticket #${report.ticket}`;
                await loadReports();
                await refreshAfterCreate(report);
                showScreen('success');
            } catch (error) {
                ticketChip.textContent = error instanceof Error ? error.message : 'Save failed';
            } finally {
                submitReport.disabled = false;
                submitReport.textContent = 'Submit & Send to Municipality';
            }
        });
    }

    const filters = Array.from(app.querySelectorAll('[data-filter]'));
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

    activateCategory('Garbage');
    setAddress(state.selectedAddress);
    setLatLng(defaultCenter.lat, defaultCenter.lng);

    loadCategories()
        .then(loadReports)
        .catch(() => {
            renderReportsPanel();
        });

    if (getToken()) {
        loadMe().then((me) => {
            if (me) {
                showScreen('map');
                return;
            }

            setToken(null);
            showScreen('onboarding');
        });
    } else {
        showScreen('onboarding');
    }
});
