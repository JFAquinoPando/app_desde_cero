import { useState } from "react";
import { StatusBar } from "../PhoneFrame";
import { BottomNav } from "../BottomNav";
import { Filter, Trash2, AlertTriangle } from "lucide-react";
import { ImageWithFallback } from "../figma/ImageWithFallback";
import type { Report, Screen, Status } from "../../App";

const statusStyle: Record<Status, string> = {
  "Pending": "bg-orange-100 text-orange-700",
  "Sent to Municipality": "bg-blue-100 text-blue-700",
  "Resolved": "bg-green-100 text-green-700",
};

const filters: Array<"All" | Status> = ["All", "Pending", "Sent to Municipality", "Resolved"];

export function MyReportsScreen({ reports, onTab }: { reports: Report[]; onTab: (s: Screen) => void }) {
  const [filter, setFilter] = useState<"All" | Status>("All");
  const filtered = filter === "All" ? reports : reports.filter((r) => r.status === filter);

  const pending = reports.filter((r) => r.status === "Pending").length;
  const sent = reports.filter((r) => r.status === "Sent to Municipality").length;
  const resolved = reports.filter((r) => r.status === "Resolved").length;

  return (
    <div className="h-full flex flex-col bg-slate-50">
      <StatusBar />
      <div className="px-4 py-3 bg-white border-b border-slate-100 flex items-center justify-between">
        <div>
          <h1 className="text-slate-900" style={{ fontSize: 20, fontWeight: 700 }}>My Reports</h1>
          <p className="text-slate-500" style={{ fontSize: 12 }}>{reports.length} reports submitted</p>
        </div>
        <button className="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center active:scale-95 transition">
          <Filter size={16} className="text-slate-700" />
        </button>
      </div>

      <div className="px-4 py-3 grid grid-cols-3 gap-2">
        <StatCard label="Pending" value={pending} color="#FF8A3D" />
        <StatCard label="In Progress" value={sent} color="#2D7EF7" />
        <StatCard label="Resolved" value={resolved} color="#34C759" />
      </div>

      <div className="px-4 pb-2 flex gap-1.5 overflow-x-auto">
        {filters.map((f) => (
          <button
            key={f}
            onClick={() => setFilter(f)}
            className="px-3 py-1 rounded-full whitespace-nowrap border transition"
            style={{
              fontSize: 11,
              fontWeight: 600,
              backgroundColor: filter === f ? "#0f172a" : "white",
              color: filter === f ? "white" : "#475569",
              borderColor: filter === f ? "#0f172a" : "#e2e8f0",
            }}
          >
            {f}
          </button>
        ))}
      </div>

      <div className="flex-1 overflow-y-auto px-4 space-y-2 pb-2">
        {filtered.length === 0 && (
          <div className="text-center text-slate-400 py-10" style={{ fontSize: 12 }}>No reports in this filter</div>
        )}
        {filtered.map((r) => {
          const Icon = r.category === "Garbage" ? Trash2 : AlertTriangle;
          const catColor = r.category === "Garbage" ? "#E63946" : "#F4B400";
          return (
            <div key={r.id} className="bg-white rounded-xl border border-slate-100 p-2.5 flex gap-3 shadow-sm active:scale-[0.99] transition">
              <div className="relative w-14 h-14 rounded-lg overflow-hidden flex-shrink-0">
                <ImageWithFallback src={r.photo} alt={r.category} className="w-full h-full object-cover" />
              </div>
              <div className="flex-1 min-w-0">
                <div className="flex items-center gap-1.5 mb-1">
                  <span className="px-1.5 py-0.5 rounded text-white flex items-center gap-1" style={{ backgroundColor: catColor, fontSize: 9, fontWeight: 600 }}>
                    <Icon size={9} /> {r.category}
                  </span>
                  <span className="text-slate-400" style={{ fontSize: 10 }}>{r.date}</span>
                </div>
                <div className="text-slate-900 truncate" style={{ fontSize: 12, fontWeight: 600 }}>{r.address}</div>
                <div className="flex items-center justify-between mt-1">
                  <span className={`inline-block px-2 py-0.5 rounded-full ${statusStyle[r.status]}`} style={{ fontSize: 9, fontWeight: 600 }}>
                    {r.status}
                  </span>
                  <span className="text-slate-400" style={{ fontSize: 9 }}>#{r.ticket}</span>
                </div>
              </div>
            </div>
          );
        })}
      </div>

      <BottomNav active="reports" onTab={onTab} />
    </div>
  );
}

function StatCard({ label, value, color }: { label: string; value: number; color: string }) {
  return (
    <div className="bg-white rounded-xl p-2.5 border border-slate-100">
      <div style={{ fontSize: 20, fontWeight: 700, color }}>{value}</div>
      <div className="text-slate-500" style={{ fontSize: 10 }}>{label}</div>
    </div>
  );
}
