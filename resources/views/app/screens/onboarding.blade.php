<section data-screen="onboarding" class="absolute inset-0 flex flex-col bg-gradient-to-br from-[#FF6B3D] via-[#FF4D2E] to-[#E63946] text-white">
    @include('app.partials.status-bar', ['dark' => true])
    <div class="flex-1 flex flex-col items-center justify-center px-8">
        <div class="w-24 h-24 rounded-3xl bg-white/15 backdrop-blur flex items-center justify-center mb-6 border border-white/20">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="white" fill-opacity="0.2"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7zm0 9.2A2.2 2.2 0 1 1 12 6.8a2.2 2.2 0 0 1 0 4.4z"/></svg>
        </div>
        <h1 class="mb-2 text-[28px] font-bold tracking-[-0.5px]">ReportaTuBarrio</h1>
        <p class="text-center text-white/85 text-[14px] px-2">Tu voz transforma tu barrio. Reporta problemas en segundos.</p>
    </div>
    <div class="px-6 pb-4">
        <form data-login-form class="space-y-2 rounded-3xl bg-white/12 backdrop-blur border border-white/20 p-4">
            <div>
                <label class="block text-[11px] font-semibold tracking-[0.5px] text-white/80 mb-1">EMAIL</label>
                <input data-login-email type="email" value="admin@demo.gov.py" class="w-full rounded-xl bg-white/95 px-3 py-2.5 text-slate-900 outline-none text-[13px]" autocomplete="email">
            </div>
            <div>
                <label class="block text-[11px] font-semibold tracking-[0.5px] text-white/80 mb-1">PASSWORD</label>
                <input data-login-password type="password" value="Password123!" class="w-full rounded-xl bg-white/95 px-3 py-2.5 text-slate-900 outline-none text-[13px]" autocomplete="current-password">
            </div>
            <button type="submit" class="w-full rounded-xl bg-white text-[#E63946] py-3 font-semibold active:scale-[0.98] transition">Sign In</button>
            <div data-login-message class="min-h-4 text-[11px] text-white/90"></div>
        </form>
    </div>
    <div class="px-6 pb-8 space-y-3">
        <button data-go-screen="map" class="w-full bg-white text-[#E63946] rounded-xl py-3.5 shadow-lg active:scale-[0.98] transition font-semibold">Get Started</button>
        <button data-go-screen="map" class="w-full bg-white/10 backdrop-blur border border-white/30 text-white rounded-xl py-3 flex items-center justify-center gap-2 active:scale-[0.98] transition">
            <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#fff" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#fff" opacity=".8" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/></svg>
            Continue with Google
        </button>
        <button data-go-screen="map" class="w-full bg-black/30 border border-white/20 text-white rounded-xl py-3 flex items-center justify-center gap-2 active:scale-[0.98] transition">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M16.365 1.43c0 1.14-.42 2.23-1.18 3.05-.79.84-2.09 1.48-3.25 1.39-.14-1.1.32-2.27 1.04-3.08.77-.88 2.1-1.52 3.39-1.36zM20.5 17.3c-.6 1.4-.9 2.03-1.68 3.23-1.1 1.68-2.65 3.77-4.58 3.79-1.72.02-2.17-1.12-4.51-1.11-2.34.01-2.83 1.13-4.55 1.11-1.93-.02-3.41-1.88-4.51-3.56-3.06-4.67-3.38-10.13-1.47-13.09C2.46 5.76 4.35 4.42 6.13 4.42c1.83 0 2.97 1.13 4.47 1.13 1.45 0 2.34-1.13 4.46-1.13 1.61 0 3.32.89 4.38 2.42-3.68 2.02-3.07 7.25 1.06 10.46z"/></svg>
            Continue with Apple
        </button>
        <button data-go-screen="map" class="w-full py-2 text-white/90 underline underline-offset-2 text-[13px]">Continue as Guest</button>
    </div>
</section>
