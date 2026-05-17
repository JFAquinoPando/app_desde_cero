<section data-screen="settings" class="absolute inset-0 hidden flex flex-col bg-slate-50">
    @include('app.partials.status-bar')
    <div class="px-4 py-3 bg-white border-b border-slate-100"><h1 class="text-slate-900 text-[20px] font-bold">Settings</h1></div>

    <div class="flex-1 overflow-y-auto px-4 py-3 space-y-3">
        <div class="bg-white rounded-2xl border border-slate-100 p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[#FF6B3D] to-[#E63946] flex items-center justify-center text-white font-bold">MA</div>
            <div class="flex-1"><div class="text-slate-900 text-[14px] font-semibold">María Aguirre</div><div class="text-slate-500 text-[11px]">maria@example.com</div></div>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-slate-400"><path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>

        <div>
            <div class="text-slate-500 px-2 mb-1.5 text-[10px] font-semibold tracking-[0.5px]">PREFERENCES</div>
            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
                <div class="flex items-center gap-3 px-3 py-3 border-b border-slate-50 last:border-0">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-slate-500"><path d="M12 22a2 2 0 0 0 2-2h-4a2 2 0 0 0 2 2zm6-6V11a6 6 0 0 0-12 0v5l-2 2v1h16v-1l-2-2z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                    <span class="flex-1 text-slate-900 text-[13px]">Notifications</span>
                    <button data-toggle-switch data-on="true" class="w-10 h-6 rounded-full relative transition" style="background-color:#34C759"><div class="absolute top-0.5 w-5 h-5 rounded-full bg-white shadow transition" style="left:18px"></div></button>
                </div>
                <div class="flex items-center gap-3 px-3 py-3 border-b border-slate-50 last:border-0">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-slate-500"><path d="M12 3a6 6 0 0 0-6 6v2H4v8h16v-8h-2V9a6 6 0 0 0-6-6z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                    <span class="flex-1 text-slate-900 text-[13px]">Dark Mode</span>
                    <button data-toggle-switch data-on="false" class="w-10 h-6 rounded-full relative transition" style="background-color:#cbd5e1"><div class="absolute top-0.5 w-5 h-5 rounded-full bg-white shadow transition" style="left:2px"></div></button>
                </div>
                <button class="w-full flex items-center gap-3 px-3 py-3 border-b border-slate-50 last:border-0 active:bg-slate-50 transition"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-slate-500"><path d="M4 12h16" stroke="currentColor" stroke-width="1.8"/><path d="M12 4a8 8 0 0 1 0 16" stroke="currentColor" stroke-width="1.8"/></svg><span class="flex-1 text-left text-slate-900 text-[13px]">Language</span><span class="text-slate-400 text-[12px]">English</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-slate-400"><path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="1.8"/></svg></button>
            </div>
        </div>

        <div>
            <div class="text-slate-500 px-2 mb-1.5 text-[10px] font-semibold tracking-[0.5px]">ACCOUNT</div>
            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
                <button class="w-full flex items-center gap-3 px-3 py-3 border-b border-slate-50 last:border-0 active:bg-slate-50 transition"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-slate-500"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm-7 9a7 7 0 0 1 14 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg><span class="flex-1 text-left text-slate-900 text-[13px]">Edit Profile</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-slate-400"><path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="1.8"/></svg></button>
                <button class="w-full flex items-center gap-3 px-3 py-3 border-b border-slate-50 last:border-0 active:bg-slate-50 transition"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-slate-500"><path d="M12 3a7 7 0 0 0-7 7v4a7 7 0 0 0 14 0v-4a7 7 0 0 0-7-7z" stroke="currentColor" stroke-width="1.8"/><path d="M9 11h6" stroke="currentColor" stroke-width="1.8"/></svg><span class="flex-1 text-left text-slate-900 text-[13px]">Privacy &amp; Security</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-slate-400"><path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="1.8"/></svg></button>
            </div>
        </div>

        <div>
            <div class="text-slate-500 px-2 mb-1.5 text-[10px] font-semibold tracking-[0.5px]">SUPPORT</div>
            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
                <button class="w-full flex items-center gap-3 px-3 py-3 border-b border-slate-50 last:border-0 active:bg-slate-50 transition"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-slate-500"><path d="M12 18h.01M9.5 9a2.5 2.5 0 1 1 4.6 1.3c-.5.8-1.6 1.3-1.6 2.7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z" stroke="currentColor" stroke-width="1.8"/></svg><span class="flex-1 text-left text-slate-900 text-[13px]">Help Center</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-slate-400"><path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="1.8"/></svg></button>
            </div>
        </div>

        <button data-go-screen="onboarding" class="w-full bg-white border border-red-100 rounded-2xl p-3.5 flex items-center justify-center gap-2 text-[#E63946] active:scale-[0.99] transition text-[13px] font-semibold"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M10 17l5-5-5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M15 12H3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>Sign Out</button>
        <div class="text-center text-slate-400 pt-2 text-[10px]">ReportaTuBarrio · v1.0.0</div>
    </div>

    @include('app.partials.bottom-nav', ['active' => 'settings'])
</section>
