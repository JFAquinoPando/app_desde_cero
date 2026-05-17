import { StatusBar } from "../PhoneFrame";
import { MapPin, Apple } from "lucide-react";

export function OnboardingScreen({ onContinue }: { onContinue: () => void }) {
  return (
    <div className="h-full flex flex-col bg-gradient-to-br from-[#FF6B3D] via-[#FF4D2E] to-[#E63946] text-white">
      <StatusBar dark />
      <div className="flex-1 flex flex-col items-center justify-center px-8">
        <div className="w-24 h-24 rounded-3xl bg-white/15 backdrop-blur flex items-center justify-center mb-6 border border-white/20">
          <MapPin size={48} strokeWidth={2.2} className="text-white" fill="white" fillOpacity={0.2} />
        </div>
        <h1 className="text-white mb-2" style={{ fontSize: 28, fontWeight: 700, letterSpacing: -0.5 }}>
          ReportaTuBarrio
        </h1>
        <p className="text-white/85 text-center px-2" style={{ fontSize: 14 }}>
          Tu voz transforma tu barrio. Reporta problemas en segundos.
        </p>
      </div>

      <div className="px-6 pb-8 space-y-3">
        <button onClick={onContinue} className="w-full bg-white text-[#E63946] rounded-xl py-3.5 shadow-lg active:scale-[0.98] transition" style={{ fontWeight: 600 }}>
          Get Started
        </button>
        <button onClick={onContinue} className="w-full bg-white/10 backdrop-blur border border-white/30 text-white rounded-xl py-3 flex items-center justify-center gap-2 active:scale-[0.98] transition">
          <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#fff" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#fff" opacity=".8" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/></svg>
          Continue with Google
        </button>
        <button onClick={onContinue} className="w-full bg-black/30 border border-white/20 text-white rounded-xl py-3 flex items-center justify-center gap-2 active:scale-[0.98] transition">
          <Apple size={18} fill="white" />
          Continue with Apple
        </button>
        <button onClick={onContinue} className="w-full text-white/90 py-2 underline-offset-2 underline" style={{ fontSize: 13 }}>
          Continue as Guest
        </button>
      </div>
    </div>
  );
}
