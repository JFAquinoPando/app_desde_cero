<section data-screen="map" class="absolute inset-0 hidden bg-[#E8EEF2] overflow-hidden">
    <div class="absolute inset-0">
        @include('app.partials.map-background')
    </div>

    <div class="relative z-10 px-4 mt-2">
        <div class="bg-white rounded-2xl shadow-md flex items-center px-4 py-3 gap-3">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-slate-400"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8"/><path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            <input data-search-input value="" placeholder="Search by address..." class="flex-1 outline-none bg-transparent text-[14px]" />
            <button data-search-clear class="hidden"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-slate-400"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button>
            <div class="w-7 h-7 rounded-lg bg-slate-100 flex items-center justify-center"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="text-slate-600"><path d="M3 12h18M12 3v18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></div>
        </div>
    </div>

    <button data-pin data-pin-title="Basura acumulada" data-pin-address="Av. España" data-pin-category="Garbage" data-pin-color="#E63946" class="absolute z-10 -translate-x-1/2 -translate-y-full active:scale-90 transition" style="left:90px; top:250px;">
        <div class="relative"><div class="w-9 h-9 rounded-full flex items-center justify-center shadow-lg border-2 border-white bg-[#E63946]"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-white"><path d="M7 7h10l-1 12H8L7 7z" stroke="currentColor" stroke-width="1.8"/><path d="M9 7V5a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.8"/></svg></div><div class="w-0 h-0 mx-auto -mt-0.5" style="border-left:5px solid transparent;border-right:5px solid transparent;border-top:8px solid #E63946"></div></div>
    </button>
    <button data-pin data-pin-title="Bache profundo" data-pin-address="Calle Palma 567" data-pin-category="Pothole" data-pin-color="#F4B400" class="absolute z-10 -translate-x-1/2 -translate-y-full active:scale-90 transition" style="left:210px; top:300px;">
        <div class="relative"><div class="w-9 h-9 rounded-full flex items-center justify-center shadow-lg border-2 border-white bg-[#F4B400]"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-white"><path d="M12 4l8 16H4L12 4z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 9v4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="17" r="1" fill="currentColor"/></svg></div><div class="w-0 h-0 mx-auto -mt-0.5" style="border-left:5px solid transparent;border-right:5px solid transparent;border-top:8px solid #F4B400"></div></div>
    </button>
    <button data-pin data-pin-title="Vertedero ilegal" data-pin-address="Mcal. López 234" data-pin-category="Garbage" data-pin-color="#E63946" class="absolute z-10 -translate-x-1/2 -translate-y-full active:scale-90 transition" style="left:140px; top:380px;">
        <div class="relative"><div class="w-9 h-9 rounded-full flex items-center justify-center shadow-lg border-2 border-white bg-[#E63946]"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-white"><path d="M7 7h10l-1 12H8L7 7z" stroke="currentColor" stroke-width="1.8"/><path d="M9 7V5a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.8"/></svg></div><div class="w-0 h-0 mx-auto -mt-0.5" style="border-left:5px solid transparent;border-right:5px solid transparent;border-top:8px solid #E63946"></div></div>
    </button>
    <button data-pin data-pin-title="Hueco peligroso" data-pin-address="Brasilia 890" data-pin-category="Pothole" data-pin-color="#F4B400" class="absolute z-10 -translate-x-1/2 -translate-y-full active:scale-90 transition" style="left:250px; top:430px;">
        <div class="relative"><div class="w-9 h-9 rounded-full flex items-center justify-center shadow-lg border-2 border-white bg-[#F4B400]"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-white"><path d="M12 4l8 16H4L12 4z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 9v4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="17" r="1" fill="currentColor"/></svg></div><div class="w-0 h-0 mx-auto -mt-0.5" style="border-left:5px solid transparent;border-right:5px solid transparent;border-top:8px solid #F4B400"></div></div>
    </button>
    <button data-pin data-pin-title="Basura en esquina" data-pin-address="Artigas 45" data-pin-category="Garbage" data-pin-color="#E63946" class="absolute z-10 -translate-x-1/2 -translate-y-full active:scale-90 transition" style="left:60px; top:460px;">
        <div class="relative"><div class="w-9 h-9 rounded-full flex items-center justify-center shadow-lg border-2 border-white bg-[#E63946]"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-white"><path d="M7 7h10l-1 12H8L7 7z" stroke="currentColor" stroke-width="1.8"/><path d="M9 7V5a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.8"/></svg></div><div class="w-0 h-0 mx-auto -mt-0.5" style="border-left:5px solid transparent;border-right:5px solid transparent;border-top:8px solid #E63946"></div></div>
    </button>

    <div class="absolute z-10" style="left:160px; top:360px;">
        <div class="absolute w-12 h-12 rounded-full bg-[#2D7EF7]/20 -translate-x-1/2 -translate-y-1/2 animate-pulse"></div>
        <div class="absolute w-5 h-5 rounded-full bg-[#2D7EF7] border-[3px] border-white shadow-lg -translate-x-1/2 -translate-y-1/2"></div>
    </div>

    <div class="absolute right-4 z-10" style="top:380px;">
        <button class="w-11 h-11 rounded-full bg-white shadow-lg flex items-center justify-center active:scale-95 transition"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" class="text-slate-700"><path d="M12 2l3 7 7 3-7 3-3 7-3-7-7-3 7-3 3-7z"/></svg></button>
    </div>

    <div class="absolute left-4 z-10" style="top:70px;">
        <div class="bg-white/95 backdrop-blur rounded-full px-3 py-1.5 shadow-sm flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-[#34C759]"></span>
            <span class="text-slate-700 text-[11px] font-semibold"><span data-nearby-count>8</span> nearby</span>
        </div>
    </div>

    <div class="absolute left-4 right-4 z-10" style="bottom:110px;">
        <div data-active-report class="bg-white rounded-2xl shadow-xl p-3 flex items-center gap-3">
            <div data-active-report-icon class="w-12 h-12 rounded-xl flex items-center justify-center bg-[#E6394610]">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="text-[#E63946]"><path d="M7 7h10l-1 12H8L7 7z" stroke="currentColor" stroke-width="1.8"/><path d="M9 7V5a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.8"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div data-active-report-title class="text-slate-900 truncate text-[13px] font-semibold">Basura acumulada</div>
                <div data-active-report-address class="text-slate-500 truncate text-[11px]">Av. España · 120m</div>
            </div>
            <span data-active-report-status class="px-2 py-1 rounded-full bg-orange-100 text-orange-700 text-[10px] font-semibold">Pending</span>
            <button data-clear-active-report class="text-slate-400"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button>
        </div>
    </div>

    <div class="absolute left-1/2 -translate-x-1/2 z-20" style="bottom:78px;">
        <button data-go-screen="new" class="w-16 h-16 rounded-full bg-gradient-to-br from-[#FF6B3D] to-[#E63946] shadow-2xl flex items-center justify-center border-4 border-white active:scale-95 transition"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" class="text-white"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/></svg></button>
    </div>

    <div class="absolute left-0 right-0 bottom-0 z-30">@include('app.partials.bottom-nav', ['active' => 'map'])</div>
</section>
