@php($active = $active ?? 'map')
<div class="bg-white border-t border-slate-100 pt-3 pb-6 px-4">
    <div class="flex items-center justify-between px-2">
        <button data-nav-screen="map" class="flex flex-col items-center gap-1 py-1 active:scale-95 transition">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="{{ $active === 'map' ? 'text-[#E63946]' : 'text-slate-400' }}"><path d="M3 7l6-3 6 3 6-3v13l-6 3-6-3-6 3V7z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 4v13M15 7v13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            <span class="text-[10px] {{ $active === 'map' ? 'font-semibold text-[#E63946]' : 'font-normal text-slate-400' }}">Map</span>
        </button>
        <button data-nav-screen="reports" class="flex flex-col items-center gap-1 py-1 active:scale-95 transition">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="{{ $active === 'reports' ? 'text-[#E63946]' : 'text-slate-400' }}"><path d="M7 4h10l3 3v13H4V4h3z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M8 11h8M8 15h8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            <span class="text-[10px] {{ $active === 'reports' ? 'font-semibold text-[#E63946]' : 'font-normal text-slate-400' }}">My Reports</span>
        </button>
        <button data-nav-screen="settings" class="flex flex-col items-center gap-1 py-1 active:scale-95 transition">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="{{ $active === 'settings' ? 'text-[#E63946]' : 'text-slate-400' }}"><path d="M12 8.5A3.5 3.5 0 1 0 12 15.5A3.5 3.5 0 1 0 12 8.5Z" stroke="currentColor" stroke-width="1.8"/><path d="M19 12l2 1-1 3-2-.3c-.4.4-.9.8-1.4 1l-.3 2h-3l-.3-2a6 6 0 0 1-1.4-1l-2 .3-1-3 2-1a6 6 0 0 1 0-2l-2-1 1-3 2 .3c.4-.4.9-.8 1.4-1l.3-2h3l.3 2c.5.2 1 .6 1.4 1l2-.3 1 3-2 1a6 6 0 0 1 0 2z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>
            <span class="text-[10px] {{ $active === 'settings' ? 'font-semibold text-[#E63946]' : 'font-normal text-slate-400' }}">Settings</span>
        </button>
    </div>
</div>
