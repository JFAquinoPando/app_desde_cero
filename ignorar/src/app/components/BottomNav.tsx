import { Map, FileText, Settings } from "lucide-react";
import type { Screen } from "../App";

export function BottomNav({ active, onTab }: { active: "map" | "reports" | "settings"; onTab: (s: Screen) => void }) {
  const items: { id: "map" | "reports" | "settings"; icon: any; label: string }[] = [
    { id: "map", icon: Map, label: "Map" },
    { id: "reports", icon: FileText, label: "My Reports" },
    { id: "settings", icon: Settings, label: "Settings" },
  ];
  return (
    <div className="bg-white border-t border-slate-100 pt-3 pb-6 px-4">
      <div className="flex items-center justify-between px-2">
        {items.map(({ id, icon: Icon, label }) => {
          const on = active === id;
          return (
            <button key={id} onClick={() => onTab(id)} className="flex flex-col items-center gap-1 py-1 active:scale-95 transition">
              <Icon size={20} className={on ? "text-[#E63946]" : "text-slate-400"} />
              <span style={{ fontSize: 10, fontWeight: on ? 600 : 400 }} className={on ? "text-[#E63946]" : "text-slate-400"}>{label}</span>
            </button>
          );
        })}
      </div>
    </div>
  );
}
