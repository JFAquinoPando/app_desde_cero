<section data-screen="success" class="absolute inset-0 hidden flex flex-col bg-gradient-to-b from-[#E8F7EE] to-white">
    @include('app.partials.status-bar')
    <div class="flex-1 flex flex-col items-center px-6 pt-12">
        <div class="relative">
            <div class="absolute inset-0 rounded-full bg-[#34C759]/20 animate-ping"></div>
            <div class="relative w-24 h-24 rounded-full bg-gradient-to-br from-[#34C759] to-[#2BA84A] flex items-center justify-center shadow-xl">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" class="text-white"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" class="absolute -top-1 -right-2 text-[#34C759]"><path d="M12 2l1.4 5.2L19 8.6l-4.2 3.1L16.4 17 12 14.2 7.6 17l1.6-5.3L5 8.6l5.6-1.4L12 2z"/></svg>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" class="absolute -bottom-1 -left-3 text-[#34C759]"><path d="M12 2l1.4 5.2L19 8.6l-4.2 3.1L16.4 17 12 14.2 7.6 17l1.6-5.3L5 8.6l5.6-1.4L12 2z"/></svg>
        </div>

        <h1 class="mt-6 text-center text-slate-900 text-[22px] font-bold">Report Submitted<br>Successfully!</h1>
        <p class="text-center text-slate-500 mt-2 px-4 text-[13px]">Your report has been routed to the right department.</p>

        <div class="mt-6 w-full bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-7 h-7 rounded-lg bg-[#34C759]/10 flex items-center justify-center"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="text-[#34C759]"><path d="M12 2l1.4 5.2L19 8.6l-4.2 3.1L16.4 17 12 14.2 7.6 17l1.6-5.3L5 8.6l5.6-1.4L12 2z" fill="currentColor"/></svg></div>
                <span class="text-slate-900 text-[12px] font-semibold">Automated Routing</span>
            </div>

            <div class="space-y-3">
                <div class="flex items-start gap-3">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-slate-400 mt-0.5"><path d="M4 20h16M12 4a4 4 0 0 1 4 4c0 3-4 8-4 8s-4-5-4-8a4 4 0 0 1 4-4z" stroke="currentColor" stroke-width="1.8"/></svg>
                    <div class="flex-1"><div class="text-slate-500 text-[10px] tracking-[0.5px]">DETECTED MUNICIPALITY</div><div class="text-slate-900 text-[13px] font-semibold">Asunción / Central</div></div>
                </div>
                <div class="border-t border-slate-100"></div>
                <div class="flex items-start gap-3">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-slate-400 mt-0.5"><path d="M4 6h16v12H4z" stroke="currentColor" stroke-width="1.8"/><path d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                    <div class="flex-1">
                        <div class="text-slate-500 text-[10px] tracking-[0.5px]">SENT TO</div>
                        <div class="text-slate-900 mt-1 space-y-1">
                            <div class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#34C759]"></span><span class="text-[12px]">denuncias@municipio.gov.py</span></div>
                            <div class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#34C759]"></span><span class="text-[12px]">limpieza@municipio.gov.py</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <div data-ticket-chip class="mt-3 px-2 py-1.5 rounded-lg bg-[#E8F7EE] text-[#1F7A3A] text-center text-[11px]">Ticket #RTB-2026-0184</div>
        </div>
    </div>

    <div class="px-6 pb-6 pt-2 space-y-2">
        <button data-go-screen="map" class="w-full bg-slate-900 text-white rounded-xl py-3.5 active:scale-[0.98] transition font-semibold">Back to Home</button>
        <button data-go-screen="reports" class="w-full text-slate-600 rounded-xl py-2 text-[13px] font-medium">View My Reports</button>
    </div>
</section>
