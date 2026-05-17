<section data-screen="new" class="absolute inset-0 hidden flex flex-col bg-slate-50">
    @include('app.partials.status-bar')
    <div class="flex items-center justify-between px-4 py-3 bg-white border-b border-slate-100">
        <button data-go-screen="map" class="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center active:scale-95 transition">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-slate-700"><path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <span class="text-slate-900 text-[16px] font-semibold">New Report</span>
        <div class="w-9"></div>
    </div>

    <div class="flex-1 overflow-y-auto px-4 py-3 space-y-3">
        <div>
            <label class="text-slate-500 mb-1.5 block text-[11px] font-semibold tracking-[0.5px]">PHOTO EVIDENCE</label>
            <div class="flex gap-2">
                <button data-photo-menu-open class="flex-1 border-2 border-dashed border-slate-300 rounded-xl py-4 flex flex-col items-center justify-center text-slate-500 bg-white active:scale-[0.98] transition">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M4 7h4l2-2h4l2 2h4v12H4V7z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="12" cy="13" r="3.5" stroke="currentColor" stroke-width="1.8"/></svg>
                    <span class="mt-1 text-[11px]">Take or Upload</span>
                </button>
                <div data-photo-preview-box class="w-24 h-[88px] rounded-xl overflow-hidden relative border border-slate-200">
                    <img data-photo-preview src="https://images.unsplash.com/photo-1597171642837-3eb6c4c08fd0?w=400" alt="preview" class="w-full h-full object-cover">
                    <button data-photo-remove class="absolute top-1 right-1 w-5 h-5 rounded-full bg-black/60 flex items-center justify-center"><svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M18 6L6 18M6 6l12 12" stroke="white" stroke-width="1.8" stroke-linecap="round"/></svg></button>
                </div>
            </div>
            <div class="mt-2 text-[11px] text-slate-400" data-photo-source>Fuente: galeria/camara</div>
            <input data-photo-camera-input type="file" accept="image/*" capture="environment" class="hidden">
            <input data-photo-gallery-input type="file" accept="image/*" class="hidden">
        </div>

        <div>
            <label class="text-slate-500 mb-1.5 block text-[11px] font-semibold tracking-[0.5px]">LOCATION</label>
            <div class="bg-white rounded-xl overflow-hidden border border-slate-200">
                <div class="h-20 bg-[#E8EEF2] relative">
                    <svg viewBox="0 0 300 80" class="w-full h-full"><rect width="300" height="80" fill="#E8EEF2"/><path d="M0 30 L300 40" stroke="#fff" stroke-width="8"/><path d="M150 0 L160 80" stroke="#fff" stroke-width="6"/><rect x="20" y="50" width="30" height="25" fill="#DDE3E8"/><rect x="200" y="50" width="40" height="25" fill="#DDE3E8"/></svg>
                    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-full"><div class="w-7 h-7 rounded-full bg-[#E63946] border-2 border-white flex items-center justify-center shadow-md"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="text-white"><path d="M12 21s6-7.1 6-12a6 6 0 1 0-12 0c0 4.9 6 12 6 12z" fill="currentColor"/></svg></div></div>
                </div>
                <div class="px-3 py-2.5 flex items-center gap-2">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="text-slate-400"><path d="M12 21s6-7.1 6-12a6 6 0 1 0-12 0c0 4.9 6 12 6 12z" stroke="currentColor" stroke-width="1.8"/></svg>
                    <input data-address-input value="Av. Mcal. López 1234, Asunción" class="text-slate-800 flex-1 outline-none bg-transparent text-[13px]" />
                    <button data-use-location class="text-slate-400 active:scale-95 transition" title="Usar mi ubicacion"><svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 21s6-7.1 6-12a6 6 0 1 0-12 0c0 4.9 6 12 6 12z" stroke="currentColor" stroke-width="1.8"/></svg></button>
                    <button data-open-map class="text-slate-400 active:scale-95 transition" title="Seleccionar en mapa"><svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 20h9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L8 18l-4 1 1-4 11.5-11.5z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></button>
                </div>
            </div>
            <div class="mt-2 grid grid-cols-2 gap-2 text-[11px]">
                <div class="rounded-lg bg-slate-100 px-3 py-2 text-slate-600">Lat: <span data-lat-display>--</span></div>
                <div class="rounded-lg bg-slate-100 px-3 py-2 text-slate-600">Lng: <span data-lng-display>--</span></div>
            </div>
            <input type="hidden" data-lat-input>
            <input type="hidden" data-lng-input>
        </div>

        <div>
            <label class="text-slate-500 mb-1.5 block text-[11px] font-semibold tracking-[0.5px]">CATEGORY</label>
            <div class="grid grid-cols-2 gap-2">
                <button data-category-btn="Garbage" class="rounded-xl py-2.5 flex items-center justify-center gap-1.5 border-2 transition active:scale-[0.98]" data-active-color="#E63946" style="background-color:#E6394615;border-color:#E63946;color:#E63946;font-weight:600;font-size:12px;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M7 7h10l-1 12H8L7 7z" stroke="currentColor" stroke-width="1.8"/><path d="M9 7V5a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.8"/></svg>Garbage</button>
                <button data-category-btn="Pothole" class="rounded-xl py-2.5 flex items-center justify-center gap-1.5 border-2 transition active:scale-[0.98]" data-active-color="#FF6B3D" style="background-color:white;border-color:#e2e8f0;color:#475569;font-weight:400;font-size:12px;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 4l8 16H4L12 4z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 9v4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="17" r="1" fill="currentColor"/></svg>Pothole</button>
            </div>
        </div>

        <div>
            <label class="text-slate-500 mb-1.5 block text-[11px] font-semibold tracking-[0.5px]">DESCRIPTION (OPTIONAL)</label>
            <textarea data-description-input placeholder="Describe the issue..." class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 h-16 outline-none focus:border-[#FF6B3D] resize-none text-[12px]"></textarea>
        </div>
    </div>

    <div class="px-4 pb-6 pt-2 bg-white border-t border-slate-100">
        <button data-submit-report class="w-full bg-gradient-to-r from-[#FF6B3D] to-[#E63946] text-white rounded-xl py-3.5 shadow-lg active:scale-[0.98] transition disabled:opacity-50 font-semibold text-[14px]">
            Submit &amp; Send to Municipality
        </button>
    </div>

    <div data-photo-menu class="hidden absolute inset-0 z-40 bg-black/40">
        <div class="absolute inset-x-0 bottom-0 bg-white rounded-t-3xl shadow-2xl p-4 space-y-2">
            <div class="mx-auto w-12 h-1.5 rounded-full bg-slate-200"></div>
            <button data-photo-camera class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl bg-slate-50 active:bg-slate-100 transition">
                <span class="w-10 h-10 rounded-full bg-[#E63946]/10 text-[#E63946] flex items-center justify-center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 7h4l2-2h4l2 2h4v12H4V7z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="12" cy="13" r="3.5" stroke="currentColor" stroke-width="1.8"/></svg></span>
                <span class="text-left">
                    <span class="block text-slate-900 font-semibold text-[13px]">Use Camera</span>
                    <span class="block text-slate-500 text-[11px]">Take a new photo</span>
                </span>
            </button>
            <button data-photo-gallery class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl bg-slate-50 active:bg-slate-100 transition">
                <span class="w-10 h-10 rounded-full bg-slate-900/10 text-slate-700 flex items-center justify-center"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 5h16v14H4z" stroke="currentColor" stroke-width="1.8"/><path d="M8 11l2 2 3-3 5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <span class="text-left">
                    <span class="block text-slate-900 font-semibold text-[13px]">Choose from Gallery</span>
                    <span class="block text-slate-500 text-[11px]">Pick an existing photo</span>
                </span>
            </button>
            <button data-photo-menu-close class="w-full py-3 text-slate-500 text-[13px] font-semibold">Cancel</button>
        </div>
    </div>

    <div data-map-modal class="hidden absolute inset-0 z-50 bg-black/50 p-3">
        <div class="h-full bg-white rounded-3xl overflow-hidden shadow-2xl flex flex-col">
            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <div class="text-slate-900 font-semibold text-[15px]">Select Location on Map</div>
                    <div class="text-slate-500 text-[11px]">Tap on the map to move the pin</div>
                </div>
                <button data-close-map class="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button>
            </div>
            <div class="flex-1 relative">
                <div data-map-canvas class="absolute inset-0 bg-slate-100"></div>
                <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-full pointer-events-none">
                    <div class="w-8 h-8 rounded-full bg-[#E63946] border-2 border-white flex items-center justify-center shadow-lg"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-white"><path d="M12 21s6-7.1 6-12a6 6 0 1 0-12 0c0 4.9 6 12 6 12z" fill="currentColor"/></svg></div>
                </div>
            </div>
            <div class="p-4 border-t border-slate-100 space-y-2">
                <div class="text-[11px] text-slate-500">Current selection: <span data-map-location-label>Asuncion center</span></div>
                <div class="grid grid-cols-2 gap-2">
                    <button data-set-current-on-map class="rounded-xl bg-slate-100 py-3 text-[13px] font-semibold text-slate-700">Use My Location</button>
                    <button data-save-map class="rounded-xl bg-[#E63946] py-3 text-[13px] font-semibold text-white">Use This Point</button>
                </div>
            </div>
        </div>
    </div>
</section>
