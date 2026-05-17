import { useState } from "react";
import { OnboardingScreen } from "./components/screens/OnboardingScreen";
import { DashboardScreen } from "./components/screens/DashboardScreen";
import { NewReportScreen } from "./components/screens/NewReportScreen";
import { SuccessScreen } from "./components/screens/SuccessScreen";
import { MyReportsScreen } from "./components/screens/MyReportsScreen";
import { SettingsScreen } from "./components/screens/SettingsScreen";
import { AnimatePresence, motion } from "motion/react";

export type Screen = "onboarding" | "map" | "new" | "success" | "reports" | "settings";
export type Category = "Garbage" | "Pothole";
export type Status = "Pending" | "Sent to Municipality" | "Resolved";

export type Report = {
  id: string;
  category: Category;
  date: string;
  address: string;
  description?: string;
  photo: string;
  status: Status;
  ticket: string;
};

const seedReports: Report[] = [
  { id: "r1", category: "Garbage", date: "May 12, 2026", address: "Calle Palma 567", photo: "https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?w=200", status: "Sent to Municipality", ticket: "RTB-2026-0152" },
  { id: "r2", category: "Pothole", date: "May 04, 2026", address: "Av. España 890", photo: "https://images.unsplash.com/photo-1605600659908-0ef719419d41?w=200", status: "Resolved", ticket: "RTB-2026-0118" },
  { id: "r3", category: "Garbage", date: "Apr 28, 2026", address: "Brasilia y Artigas", photo: "https://images.unsplash.com/photo-1604187351574-c75ca79f5807?w=200", status: "Resolved", ticket: "RTB-2026-0091" },
];

export default function App() {
  const [screen, setScreen] = useState<Screen>("onboarding");
  const [reports, setReports] = useState<Report[]>(seedReports);
  const [lastReport, setLastReport] = useState<Report | null>(null);

  function submitReport(r: Omit<Report, "id" | "date" | "status" | "ticket">) {
    const newR: Report = {
      ...r,
      id: `r${Date.now()}`,
      date: new Date().toLocaleDateString("en-US", { month: "short", day: "2-digit", year: "numeric" }),
      status: "Pending",
      ticket: `RTB-2026-${String(184 + reports.length).padStart(4, "0")}`,
    };
    setReports([newR, ...reports]);
    setLastReport(newR);
    setScreen("success");
  }

  const navigate = (s: Screen) => setScreen(s);

  const renderScreen = () => {
    switch (screen) {
      case "onboarding":
        return <OnboardingScreen onContinue={() => navigate("map")} />;
      case "map":
        return <DashboardScreen reports={reports} onCreate={() => navigate("new")} onTab={navigate} />;
      case "new":
        return <NewReportScreen onBack={() => navigate("map")} onSubmit={submitReport} />;
      case "success":
        return <SuccessScreen report={lastReport} onHome={() => navigate("map")} onViewReports={() => navigate("reports")} />;
      case "reports":
        return <MyReportsScreen reports={reports} onTab={navigate} />;
      case "settings":
        return <SettingsScreen onTab={navigate} onSignOut={() => navigate("onboarding")} />;
    }
  };

  return (
    <div className="w-full h-screen overflow-hidden bg-slate-900 flex items-center justify-center">
      <div className="relative w-full h-full max-w-[440px] mx-auto bg-white overflow-hidden shadow-2xl">
        <AnimatePresence mode="wait">
          <motion.div
            key={screen}
            initial={{ opacity: 0, x: 20 }}
            animate={{ opacity: 1, x: 0 }}
            exit={{ opacity: 0, x: -20 }}
            transition={{ duration: 0.25 }}
            className="w-full h-full"
          >
            {renderScreen()}
          </motion.div>
        </AnimatePresence>
      </div>
    </div>
  );
}
