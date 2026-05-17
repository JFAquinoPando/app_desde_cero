<section data-screen="reports" class="absolute inset-0 hidden flex flex-col bg-slate-50">
    @include('app.partials.status-bar')
    <div class="px-4 py-3 bg-white border-b border-slate-100 flex items-center justify-between">
        <div><h1 class="text-slate-900 text-[20px] font-bold">My Reports</h1><p class="text-slate-500 text-[12px]"><span data-report-total>0</span> reports submitted</p></div>
        <button class="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center active:scale-95 transition"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-slate-700"><path d="M4 5h16l-6 8v5l-4 2v-7L4 5z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></button>
    </div>

    <div class="px-4 py-3 grid grid-cols-3 gap-2">
        <div class="bg-white rounded-xl p-2.5 border border-slate-100"><div data-count-pending class="text-[20px] font-bold" style="color:#FF8A3D">0</div><div class="text-slate-500 text-[10px]">Pending</div></div>
        <div class="bg-white rounded-xl p-2.5 border border-slate-100"><div data-count-sent class="text-[20px] font-bold" style="color:#2D7EF7">0</div><div class="text-slate-500 text-[10px]">In Progress</div></div>
        <div class="bg-white rounded-xl p-2.5 border border-slate-100"><div data-count-resolved class="text-[20px] font-bold" style="color:#34C759">0</div><div class="text-slate-500 text-[10px]">Resolved</div></div>
    </div>

    <div class="px-4 pb-2 flex gap-1.5 overflow-x-auto">
        <button data-filter="All" class="px-3 py-1 rounded-full whitespace-nowrap border transition" style="font-size:11px;font-weight:600;background-color:#0f172a;color:white;border-color:#0f172a;">All</button>
        <button data-filter="Pending" class="px-3 py-1 rounded-full whitespace-nowrap border transition" style="font-size:11px;font-weight:600;background-color:white;color:#475569;border-color:#e2e8f0;">Pending</button>
        <button data-filter="Sent to Municipality" class="px-3 py-1 rounded-full whitespace-nowrap border transition" style="font-size:11px;font-weight:600;background-color:white;color:#475569;border-color:#e2e8f0;">Sent to Municipality</button>
        <button data-filter="Resolved" class="px-3 py-1 rounded-full whitespace-nowrap border transition" style="font-size:11px;font-weight:600;background-color:white;color:#475569;border-color:#e2e8f0;">Resolved</button>
    </div>

    <div class="flex-1 overflow-y-auto px-4 space-y-2 pb-2">
        <div class="text-center text-slate-400 py-10 text-[12px] hidden" data-empty-filter>No reports in this filter</div>
        <div data-report-list class="space-y-2"></div>
    </div>

    @include('app.partials.bottom-nav', ['active' => 'reports'])
</section>
