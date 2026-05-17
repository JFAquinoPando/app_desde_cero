import { useState } from "react";
import { StatusBar } from "../PhoneFrame";
import { BottomNav } from "../BottomNav";
import { Bell, Globe, Shield, HelpCircle, LogOut, ChevronRight, User, Moon } from "lucide-react";
import type { Screen } from "../../App";

export function SettingsScreen({ onTab, onSignOut }: { onTab: (s: Screen) => void; onSignOut: () => void }) {
  const [notifications, setNotifications] = useState(true);
  const [dark, setDark] = useState(false);

  return (
    <div className="h-full flex flex-col bg-slate-50">
      <StatusBar />
      <div className="px-4 py-3 bg-white border-b border-slate-100">
        <h1 className="text-slate-900" style={{ fontSize: 20, fontWeight: 700 }}>Settings</h1>
      </div>

      <div className="flex-1 overflow-y-auto px-4 py-3 space-y-3">
        {/* Profile */}
        <div className="bg-white rounded-2xl border border-slate-100 p-4 flex items-center gap-3">
          <div className="w-12 h-12 rounded-full bg-gradient-to-br from-[#FF6B3D] to-[#E63946] flex items-center justify-center text-white" style={{ fontWeight: 700 }}>
            MA
          </div>
          <div className="flex-1">
            <div className="text-slate-900" style={{ fontSize: 14, fontWeight: 600 }}>María Aguirre</div>
            <div className="text-slate-500" style={{ fontSize: 11 }}>maria@example.com</div>
          </div>
          <ChevronRight size={18} className="text-slate-400" />
        </div>

        {/* Preferences */}
        <Section title="PREFERENCES">
          <ToggleRow icon={Bell} label="Notifications" value={notifications} onChange={setNotifications} />
          <ToggleRow icon={Moon} label="Dark Mode" value={dark} onChange={setDark} />
          <LinkRow icon={Globe} label="Language" value="English" />
        </Section>

        <Section title="ACCOUNT">
          <LinkRow icon={User} label="Edit Profile" />
          <LinkRow icon={Shield} label="Privacy & Security" />
        </Section>

        <Section title="SUPPORT">
          <LinkRow icon={HelpCircle} label="Help Center" />
        </Section>

        <button onClick={onSignOut} className="w-full bg-white border border-red-100 rounded-2xl p-3.5 flex items-center justify-center gap-2 text-[#E63946] active:scale-[0.99] transition" style={{ fontSize: 13, fontWeight: 600 }}>
          <LogOut size={16} />
          Sign Out
        </button>

        <div className="text-center text-slate-400 pt-2" style={{ fontSize: 10 }}>ReportaTuBarrio · v1.0.0</div>
      </div>

      <BottomNav active="settings" onTab={onTab} />
    </div>
  );
}

function Section({ title, children }: { title: string; children: React.ReactNode }) {
  return (
    <div>
      <div className="text-slate-500 px-2 mb-1.5" style={{ fontSize: 10, fontWeight: 600, letterSpacing: 0.5 }}>{title}</div>
      <div className="bg-white rounded-2xl border border-slate-100 overflow-hidden">{children}</div>
    </div>
  );
}

function ToggleRow({ icon: Icon, label, value, onChange }: any) {
  return (
    <div className="flex items-center gap-3 px-3 py-3 border-b border-slate-50 last:border-0">
      <Icon size={18} className="text-slate-500" />
      <span className="flex-1 text-slate-900" style={{ fontSize: 13 }}>{label}</span>
      <button
        onClick={() => onChange(!value)}
        className="w-10 h-6 rounded-full relative transition"
        style={{ backgroundColor: value ? "#34C759" : "#cbd5e1" }}
      >
        <div className="absolute top-0.5 w-5 h-5 rounded-full bg-white shadow transition" style={{ left: value ? 18 : 2 }} />
      </button>
    </div>
  );
}

function LinkRow({ icon: Icon, label, value }: any) {
  return (
    <button className="w-full flex items-center gap-3 px-3 py-3 border-b border-slate-50 last:border-0 active:bg-slate-50 transition">
      <Icon size={18} className="text-slate-500" />
      <span className="flex-1 text-left text-slate-900" style={{ fontSize: 13 }}>{label}</span>
      {value && <span className="text-slate-400" style={{ fontSize: 12 }}>{value}</span>}
      <ChevronRight size={16} className="text-slate-400" />
    </button>
  );
}
