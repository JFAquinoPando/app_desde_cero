import { StatusBar } from "../PhoneFrame";
import { Check, Mail, Building2, Sparkles } from "lucide-react";
import type { Report } from "../../App";

type Props = {
  report: Report | null;
  onHome: () => void;
  onViewReports: () => void;
};

export function SuccessScreen({ report, onHome, onViewReports }: Props) {
  const ticket = report?.ticket ?? "RTB-2026-0184";
  const emails = report?.category === "Garbage"
    ? ["denuncias@municipio.gov.py", "limpieza@municipio.gov.py"]
    : ["denuncias@municipio.gov.py", "obras@municipio.gov.py"];

  return (
    <div className="h-full flex flex-col bg-gradient-to-b from-[#E8F7EE] to-white">
      <StatusBar />
      <div className="flex-1 flex flex-col items-center px-6 pt-12">
        <div className="relative">
          <div className="absolute inset-0 rounded-full bg-[#34C759]/20 animate-ping" />
          <div className="relative w-24 h-24 rounded-full bg-gradient-to-br from-[#34C759] to-[#2BA84A] flex items-center justify-center shadow-xl">
            <Check size={48} className="text-white" strokeWidth={3} />
          </div>
          <Sparkles size={18} className="absolute -top-1 -right-2 text-[#34C759]" />
          <Sparkles size={12} className="absolute -bottom-1 -left-3 text-[#34C759]" />
        </div>

        <h1 className="mt-6 text-slate-900 text-center" style={{ fontSize: 22, fontWeight: 700 }}>
          Report Submitted<br />Successfully!
        </h1>
        <p className="text-slate-500 text-center mt-2 px-4" style={{ fontSize: 13 }}>
          Your report has been routed to the right department.
        </p>

        <div className="mt-6 w-full bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
          <div className="flex items-center gap-2 mb-3">
            <div className="w-7 h-7 rounded-lg bg-[#34C759]/10 flex items-center justify-center">
              <Sparkles size={14} className="text-[#34C759]" />
            </div>
            <span className="text-slate-900" style={{ fontSize: 12, fontWeight: 600 }}>Automated Routing</span>
          </div>

          <div className="space-y-3">
            <div className="flex items-start gap-3">
              <Building2 size={16} className="text-slate-400 mt-0.5" />
              <div className="flex-1">
                <div className="text-slate-500" style={{ fontSize: 10, letterSpacing: 0.5 }}>DETECTED MUNICIPALITY</div>
                <div className="text-slate-900" style={{ fontSize: 13, fontWeight: 600 }}>Asunción / Central</div>
              </div>
            </div>

            <div className="border-t border-slate-100" />

            <div className="flex items-start gap-3">
              <Mail size={16} className="text-slate-400 mt-0.5" />
              <div className="flex-1">
                <div className="text-slate-500" style={{ fontSize: 10, letterSpacing: 0.5 }}>SENT TO</div>
                <div className="text-slate-900 mt-1 space-y-1">
                  {emails.map((e) => (
                    <div key={e} className="flex items-center gap-1.5">
                      <span className="w-1.5 h-1.5 rounded-full bg-[#34C759]" />
                      <span style={{ fontSize: 12 }}>{e}</span>
                    </div>
                  ))}
                </div>
              </div>
            </div>
          </div>

          <div className="mt-3 px-2 py-1.5 rounded-lg bg-[#E8F7EE] text-[#1F7A3A] text-center" style={{ fontSize: 11 }}>
            Ticket #{ticket}
          </div>
        </div>
      </div>

      <div className="px-6 pb-6 pt-2 space-y-2">
        <button onClick={onHome} className="w-full bg-slate-900 text-white rounded-xl py-3.5 active:scale-[0.98] transition" style={{ fontWeight: 600 }}>
          Back to Home
        </button>
        <button onClick={onViewReports} className="w-full text-slate-600 rounded-xl py-2" style={{ fontSize: 13, fontWeight: 500 }}>
          View My Reports
        </button>
      </div>
    </div>
  );
}
