<section data-screen="reports" class="absolute inset-0 hidden flex flex-col bg-slate-50">
    @include('app.partials.status-bar')
    <div class="px-4 py-3 bg-white border-b border-slate-100 flex items-center justify-between">
        <div><h1 class="text-slate-900 text-[20px] font-bold">My Reports</h1><p class="text-slate-500 text-[12px]"><span data-report-total>3</span> reports submitted</p></div>
        <button class="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center active:scale-95 transition"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-slate-700"><path d="M4 5h16l-6 8v5l-4 2v-7L4 5z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></button>
    </div>

    <div class="px-4 py-3 grid grid-cols-3 gap-2">
        <div class="bg-white rounded-xl p-2.5 border border-slate-100"><div class="text-[20px] font-bold" style="color:#FF8A3D">1</div><div class="text-slate-500 text-[10px]">Pending</div></div>
        <div class="bg-white rounded-xl p-2.5 border border-slate-100"><div class="text-[20px] font-bold" style="color:#2D7EF7">1</div><div class="text-slate-500 text-[10px]">In Progress</div></div>
        <div class="bg-white rounded-xl p-2.5 border border-slate-100"><div class="text-[20px] font-bold" style="color:#34C759">1</div><div class="text-slate-500 text-[10px]">Resolved</div></div>
    </div>

    <div class="px-4 pb-2 flex gap-1.5 overflow-x-auto">
        <button data-filter="All" class="px-3 py-1 rounded-full whitespace-nowrap border transition" style="font-size:11px;font-weight:600;background-color:#0f172a;color:white;border-color:#0f172a;">All</button>
        <button data-filter="Pending" class="px-3 py-1 rounded-full whitespace-nowrap border transition" style="font-size:11px;font-weight:600;background-color:white;color:#475569;border-color:#e2e8f0;">Pending</button>
        <button data-filter="Sent to Municipality" class="px-3 py-1 rounded-full whitespace-nowrap border transition" style="font-size:11px;font-weight:600;background-color:white;color:#475569;border-color:#e2e8f0;">Sent to Municipality</button>
        <button data-filter="Resolved" class="px-3 py-1 rounded-full whitespace-nowrap border transition" style="font-size:11px;font-weight:600;background-color:white;color:#475569;border-color:#e2e8f0;">Resolved</button>
    </div>

    <div class="flex-1 overflow-y-auto px-4 space-y-2 pb-2">
        <div class="text-center text-slate-400 py-10 text-[12px] hidden" data-empty-filter>No reports in this filter</div>
        <article data-report-card data-status="Sent to Municipality" class="bg-white rounded-xl border border-slate-100 p-2.5 flex gap-3 shadow-sm active:scale-[0.99] transition">
            <div class="relative w-14 h-14 rounded-lg overflow-hidden flex-shrink-0"><img src="https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?w=200" alt="Garbage" class="w-full h-full object-cover"></div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-1.5 mb-1"><span class="px-1.5 py-0.5 rounded text-white flex items-center gap-1 text-[9px] font-semibold bg-[#E63946]"><svg width="9" height="9" viewBox="0 0 24 24" fill="none"><path d="M7 7h10l-1 12H8L7 7z" stroke="currentColor" stroke-width="2"/></svg> Garbage</span><span class="text-slate-400 text-[10px]">May 12, 2026</span></div>
                <div class="text-slate-900 truncate text-[12px] font-semibold">Calle Palma 567</div>
                <div class="flex items-center justify-between mt-1"><span class="inline-block px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 text-[9px] font-semibold">Sent to Municipality</span><span class="text-slate-400 text-[9px]">#RTB-2026-0152</span></div>
            </div>
        </article>
        <article data-report-card data-status="Resolved" class="bg-white rounded-xl border border-slate-100 p-2.5 flex gap-3 shadow-sm active:scale-[0.99] transition">
            <div class="relative w-14 h-14 rounded-lg overflow-hidden flex-shrink-0"><img src="https://images.unsplash.com/photo-1605600659908-0ef719419d41?w=200" alt="Pothole" class="w-full h-full object-cover"></div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-1.5 mb-1"><span class="px-1.5 py-0.5 rounded text-white flex items-center gap-1 text-[9px] font-semibold bg-[#F4B400]"><svg width="9" height="9" viewBox="0 0 24 24" fill="none"><path d="M12 4l8 16H4L12 4z" stroke="currentColor" stroke-width="2"/></svg> Pothole</span><span class="text-slate-400 text-[10px]">May 04, 2026</span></div>
                <div class="text-slate-900 truncate text-[12px] font-semibold">Av. España 890</div>
                <div class="flex items-center justify-between mt-1"><span class="inline-block px-2 py-0.5 rounded-full bg-green-100 text-green-700 text-[9px] font-semibold">Resolved</span><span class="text-slate-400 text-[9px]">#RTB-2026-0118</span></div>
            </div>
        </article>
        <article data-report-card data-status="Resolved" class="bg-white rounded-xl border border-slate-100 p-2.5 flex gap-3 shadow-sm active:scale-[0.99] transition">
            <div class="relative w-14 h-14 rounded-lg overflow-hidden flex-shrink-0"><img src="https://images.unsplash.com/photo-1604187351574-c75ca79f5807?w=200" alt="Garbage" class="w-full h-full object-cover"></div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-1.5 mb-1"><span class="px-1.5 py-0.5 rounded text-white flex items-center gap-1 text-[9px] font-semibold bg-[#E63946]"><svg width="9" height="9" viewBox="0 0 24 24" fill="none"><path d="M7 7h10l-1 12H8L7 7z" stroke="currentColor" stroke-width="2"/></svg> Garbage</span><span class="text-slate-400 text-[10px]">Apr 28, 2026</span></div>
                <div class="text-slate-900 truncate text-[12px] font-semibold">Brasilia y Artigas</div>
                <div class="flex items-center justify-between mt-1"><span class="inline-block px-2 py-0.5 rounded-full bg-green-100 text-green-700 text-[9px] font-semibold">Resolved</span><span class="text-slate-400 text-[9px]">#RTB-2026-0091</span></div>
            </div>
        </article>
    </div>

    @include('app.partials.bottom-nav', ['active' => 'reports'])
</section>
