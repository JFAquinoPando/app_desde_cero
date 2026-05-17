import { ReactNode } from "react";

export function PhoneFrame({ label, children }: { label: string; children: ReactNode }) {
  return (
    <div className="flex flex-col items-center gap-3">
      <div className="relative w-[320px] h-[680px] bg-black rounded-[44px] p-[10px] shadow-2xl">
        <div className="absolute top-[18px] left-1/2 -translate-x-1/2 w-[110px] h-[26px] bg-black rounded-full z-30" />
        <div className="relative w-full h-full bg-white rounded-[36px] overflow-hidden">
          {children}
        </div>
      </div>
      <span className="text-slate-600 tracking-wide">{label}</span>
    </div>
  );
}

export function StatusBar({ dark = false }: { dark?: boolean }) {
  const color = dark ? "text-white" : "text-slate-900";
  return (
    <div className={`flex justify-between items-center px-6 pt-3 pb-1 ${color}`}>
      <span style={{ fontSize: 13, fontWeight: 600 }}>9:41</span>
      <div className="w-[100px] h-5" />
      <div className="flex items-center gap-1">
        <svg width="16" height="10" viewBox="0 0 16 10" fill="currentColor"><path d="M1 6h2v3H1zM5 4h2v5H5zM9 2h2v7H9zM13 0h2v9h-2z"/></svg>
        <svg width="14" height="10" viewBox="0 0 14 10" fill="currentColor"><path d="M7 2C4.5 2 2.3 2.9 .7 4.4l1 1C3.1 4.2 5 3.5 7 3.5s3.9.7 5.3 1.9l1-1C11.7 2.9 9.5 2 7 2zm0 3c-1.5 0-2.9.5-4 1.4l1 1c.8-.6 1.9-1 3-1s2.2.4 3 1l1-1c-1.1-.9-2.5-1.4-4-1.4zm0 3c-.6 0-1.1.2-1.6.5L7 10l1.6-1.5C8.1 8.2 7.6 8 7 8z"/></svg>
        <div className="w-6 h-3 border border-current rounded-sm relative">
          <div className="absolute inset-0.5 bg-current rounded-[1px]" />
        </div>
      </div>
    </div>
  );
}
