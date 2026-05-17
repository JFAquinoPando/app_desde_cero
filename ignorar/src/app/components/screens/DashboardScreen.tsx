import { useState } from "react";
import { StatusBar } from "../PhoneFrame";
import { MapBackground } from "./MapBackground";
import { BottomNav } from "../BottomNav";
import { Search, Plus, Trash2, AlertTriangle, Layers, Navigation, X } from "lucide-react";
import type { Report, Screen } from "../../App";

function Pin({ x, y, color, icon: Icon, onClick, active }: any) {
  return (
    <button onClick={onClick} className="absolute -translate-x-1/2 -translate-y-full active:scale-90 transition" style={{ left: x, top: y }}>
      <div className="relative">
        <div className={`w-9 h-9 rounded-full flex items-center justify-center shadow-lg border-2 border-white ${active ? "scale-125" : ""} transition`} style={{ backgroundColor: color }}>
          <Icon size={16} className="text-white" />
        </div>
        <div className="w-0 h-0 mx-auto -mt-0.5" style={{ borderLeft: '5px solid transparent', borderRight: '5px solid transparent', borderTop: `8px solid ${color}` }} />
      </div>
    </button>
  );
}

export function DashboardScreen({ reports, onCreate, onTab }: { reports: Report[]; onCreate: () => void; onTab: (s: Screen) => void }) {
  const [search, setSearch] = useState("");
  const [selected, setSelected] = useState<number | null>(0);

  const pins = [
    { x: 90, y: 250, category: "Garbage" as const, title: "Basura acumulada", address: "Av. España" },
    { x: 210, y: 300, category: "Pothole" as const, title: "Bache profundo", address: "Calle Palma 567" },
    { x: 140, y: 380, category: "Garbage" as const, title: "Vertedero ilegal", address: "Mcal. López 234" },
    { x: 250, y: 430, category: "Pothole" as const, title: "Hueco peligroso", address: "Brasilia 890" },
    { x: 60, y: 460, category: "Garbage" as const, title: "Basura en esquina", address: "Artigas 45" },
  ];

  const active = selected !== null ? pins[selected] : null;

  return (
    <div className="h-full flex flex-col bg-[#E8EEF2] relative">
      <div className="absolute inset-0">
        <MapBackground />
      </div>

      <div className="relative z-10">
        <StatusBar />
      </div>

      {/* Search */}
      <div className="relative z-10 px-4 mt-2">
        <div className="bg-white rounded-2xl shadow-md flex items-center px-4 py-3 gap-3">
          <Search size={18} className="text-slate-400" />
          <input
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            placeholder="Search by address..."
            className="flex-1 outline-none bg-transparent"
            style={{ fontSize: 14 }}
          />
          {search && (
            <button onClick={() => setSearch("")}><X size={16} className="text-slate-400" /></button>
          )}
          <div className="w-7 h-7 rounded-lg bg-slate-100 flex items-center justify-center">
            <Layers size={14} className="text-slate-600" />
          </div>
        </div>
      </div>

      {/* Pins */}
      {pins.map((p, i) => (
        <Pin
          key={i}
          x={p.x}
          y={p.y}
          active={selected === i}
          color={p.category === "Garbage" ? "#E63946" : "#F4B400"}
          icon={p.category === "Garbage" ? Trash2 : AlertTriangle}
          onClick={() => setSelected(i)}
        />
      ))}

      {/* User location */}
      <div className="absolute z-10" style={{ left: 160, top: 360 }}>
        <div className="absolute w-12 h-12 rounded-full bg-[#2D7EF7]/20 -translate-x-1/2 -translate-y-1/2 animate-pulse" />
        <div className="absolute w-5 h-5 rounded-full bg-[#2D7EF7] border-[3px] border-white shadow-lg -translate-x-1/2 -translate-y-1/2" />
      </div>

      <div className="absolute right-4 z-10" style={{ top: 380 }}>
        <button className="w-11 h-11 rounded-full bg-white shadow-lg flex items-center justify-center active:scale-95 transition">
          <Navigation size={18} className="text-slate-700" fill="currentColor" />
        </button>
      </div>

      {/* Selected report card */}
      {active && (
        <div className="absolute left-4 right-4 z-10" style={{ bottom: 110 }}>
          <div className="bg-white rounded-2xl shadow-xl p-3 flex items-center gap-3">
            <div className="w-12 h-12 rounded-xl flex items-center justify-center" style={{ backgroundColor: active.category === "Garbage" ? "#E6394610" : "#F4B40015" }}>
              {active.category === "Garbage" ? <Trash2 size={20} className="text-[#E63946]" /> : <AlertTriangle size={20} className="text-[#F4B400]" />}
            </div>
            <div className="flex-1 min-w-0">
              <div className="text-slate-900 truncate" style={{ fontSize: 13, fontWeight: 600 }}>{active.title}</div>
              <div className="text-slate-500 truncate" style={{ fontSize: 11 }}>{active.address} · 120m</div>
            </div>
            <span className="px-2 py-1 rounded-full bg-orange-100 text-orange-700" style={{ fontSize: 10, fontWeight: 600 }}>Pending</span>
            <button onClick={() => setSelected(null)}><X size={16} className="text-slate-400" /></button>
          </div>
        </div>
      )}

      {/* Total badge */}
      <div className="absolute left-4 z-10" style={{ top: 70 }}>
        <div className="bg-white/95 backdrop-blur rounded-full px-3 py-1.5 shadow-sm flex items-center gap-2">
          <span className="w-2 h-2 rounded-full bg-[#34C759]" />
          <span className="text-slate-700" style={{ fontSize: 11, fontWeight: 600 }}>{pins.length + reports.length} nearby</span>
        </div>
      </div>

      {/* FAB */}
      <div className="absolute left-1/2 -translate-x-1/2 z-20" style={{ bottom: 78 }}>
        <button onClick={onCreate} className="w-16 h-16 rounded-full bg-gradient-to-br from-[#FF6B3D] to-[#E63946] shadow-2xl flex items-center justify-center border-4 border-white active:scale-95 transition">
          <Plus size={28} className="text-white" strokeWidth={2.8} />
        </button>
      </div>

      <div className="relative z-10 mt-auto">
        <BottomNav active="map" onTab={onTab} />
      </div>
    </div>
  );
}
