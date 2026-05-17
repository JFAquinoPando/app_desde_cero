import { useState } from "react";
import { StatusBar } from "../PhoneFrame";
import { ArrowLeft, Camera, MapPin, Trash2, AlertTriangle, Edit3, X } from "lucide-react";
import { ImageWithFallback } from "../figma/ImageWithFallback";
import type { Category } from "../../App";

const samplePhotos = {
  Pothole: "https://images.unsplash.com/photo-1597171642837-3eb6c4c08fd0?w=400",
  Garbage: "https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?w=400",
};

type Props = {
  onBack: () => void;
  onSubmit: (r: { category: Category; address: string; description?: string; photo: string }) => void;
};

export function NewReportScreen({ onBack, onSubmit }: Props) {
  const [category, setCategory] = useState<Category>("Pothole");
  const [address, setAddress] = useState("Av. Mcal. López 1234, Asunción");
  const [description, setDescription] = useState("");
  const [photo, setPhoto] = useState<string | null>(samplePhotos.Pothole);

  const canSubmit = !!photo && address.trim().length > 0;

  return (
    <div className="h-full flex flex-col bg-slate-50">
      <StatusBar />
      <div className="flex items-center justify-between px-4 py-3 bg-white border-b border-slate-100">
        <button onClick={onBack} className="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center active:scale-95 transition">
          <ArrowLeft size={18} className="text-slate-700" />
        </button>
        <span className="text-slate-900" style={{ fontSize: 16, fontWeight: 600 }}>New Report</span>
        <div className="w-9" />
      </div>

      <div className="flex-1 overflow-y-auto px-4 py-3 space-y-3">
        {/* Photo */}
        <div>
          <label className="text-slate-500 mb-1.5 block" style={{ fontSize: 11, fontWeight: 600, letterSpacing: 0.5 }}>PHOTO EVIDENCE</label>
          <div className="flex gap-2">
            <button
              onClick={() => setPhoto(samplePhotos[category])}
              className="flex-1 border-2 border-dashed border-slate-300 rounded-xl py-4 flex flex-col items-center justify-center text-slate-500 bg-white active:scale-[0.98] transition"
            >
              <Camera size={22} />
              <span style={{ fontSize: 11 }} className="mt-1">Take or Upload</span>
            </button>
            {photo && (
              <div className="w-24 h-[88px] rounded-xl overflow-hidden relative border border-slate-200">
                <ImageWithFallback src={photo} alt="preview" className="w-full h-full object-cover" />
                <button onClick={() => setPhoto(null)} className="absolute top-1 right-1 w-5 h-5 rounded-full bg-black/60 flex items-center justify-center">
                  <X size={12} className="text-white" />
                </button>
              </div>
            )}
          </div>
        </div>

        {/* Location */}
        <div>
          <label className="text-slate-500 mb-1.5 block" style={{ fontSize: 11, fontWeight: 600, letterSpacing: 0.5 }}>LOCATION</label>
          <div className="bg-white rounded-xl overflow-hidden border border-slate-200">
            <div className="h-20 bg-[#E8EEF2] relative">
              <svg viewBox="0 0 300 80" className="w-full h-full">
                <rect width="300" height="80" fill="#E8EEF2" />
                <path d="M0 30 L300 40" stroke="#fff" strokeWidth="8" />
                <path d="M150 0 L160 80" stroke="#fff" strokeWidth="6" />
                <rect x="20" y="50" width="30" height="25" fill="#DDE3E8" />
                <rect x="200" y="50" width="40" height="25" fill="#DDE3E8" />
              </svg>
              <div className="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-full">
                <div className="w-7 h-7 rounded-full bg-[#E63946] border-2 border-white flex items-center justify-center shadow-md">
                  <MapPin size={14} className="text-white" fill="white" />
                </div>
              </div>
            </div>
            <div className="px-3 py-2.5 flex items-center gap-2">
              <MapPin size={14} className="text-slate-400" />
              <input
                value={address}
                onChange={(e) => setAddress(e.target.value)}
                className="text-slate-800 flex-1 outline-none bg-transparent"
                style={{ fontSize: 13 }}
              />
              <Edit3 size={14} className="text-slate-400" />
            </div>
          </div>
        </div>

        {/* Category */}
        <div>
          <label className="text-slate-500 mb-1.5 block" style={{ fontSize: 11, fontWeight: 600, letterSpacing: 0.5 }}>CATEGORY</label>
          <div className="grid grid-cols-2 gap-2">
            <CategoryBtn label="Garbage" active={category === "Garbage"} onClick={() => setCategory("Garbage")} icon={Trash2} activeColor="#E63946" />
            <CategoryBtn label="Pothole" active={category === "Pothole"} onClick={() => setCategory("Pothole")} icon={AlertTriangle} activeColor="#FF6B3D" />
          </div>
        </div>

        {/* Description */}
        <div>
          <label className="text-slate-500 mb-1.5 block" style={{ fontSize: 11, fontWeight: 600, letterSpacing: 0.5 }}>DESCRIPTION (OPTIONAL)</label>
          <textarea
            value={description}
            onChange={(e) => setDescription(e.target.value)}
            placeholder="Describe the issue..."
            className="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 h-16 outline-none focus:border-[#FF6B3D] resize-none"
            style={{ fontSize: 12 }}
          />
        </div>
      </div>

      <div className="px-4 pb-6 pt-2 bg-white border-t border-slate-100">
        <button
          disabled={!canSubmit}
          onClick={() => canSubmit && onSubmit({ category, address, description, photo: photo! })}
          className="w-full bg-gradient-to-r from-[#FF6B3D] to-[#E63946] text-white rounded-xl py-3.5 shadow-lg active:scale-[0.98] transition disabled:opacity-50"
          style={{ fontWeight: 600, fontSize: 14 }}
        >
          Submit & Send to Municipality
        </button>
      </div>
    </div>
  );
}

function CategoryBtn({ label, active, onClick, icon: Icon, activeColor }: any) {
  return (
    <button
      onClick={onClick}
      className="rounded-xl py-2.5 flex items-center justify-center gap-1.5 border-2 transition active:scale-[0.98]"
      style={{
        backgroundColor: active ? `${activeColor}15` : "white",
        borderColor: active ? activeColor : "#e2e8f0",
        color: active ? activeColor : "#475569",
        fontWeight: active ? 600 : 400,
        fontSize: 12,
      }}
    >
      <Icon size={14} />
      {label}
    </button>
  );
}
