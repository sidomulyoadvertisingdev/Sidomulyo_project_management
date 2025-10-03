import { useNavigate } from "react-router-dom";

// Header Icons
import BellIcon from "../assets/icons/bell.svg";
import SettingsIcon from "../assets/icons/settings.svg";
import LogoutIcon from "../assets/icons/logout.svg";

export default function HeaderLayout({ children }) {
  const navigate = useNavigate();

  return (
    <div className="min-h-screen flex flex-col bg-blue-500">
      {/* Header tetap di atas */}
      <header className="fixed top-0 left-0 right-0 z-50 bg-blue-600 shadow-md px-4 py-3 flex justify-between items-center">
        {/* User Info */}
        <div className="flex items-center space-x-3">
          <img
            src="https://i.pravatar.cc/100"
            alt="user"
            className="w-10 h-10 rounded-full border-2 border-white"
          />
          <h2 className="font-semibold text-white text-sm">Marketing ✅</h2>
        </div>

        {/* Action Icons */}
        <div className="flex space-x-5">
          <img
            src={BellIcon}
            alt="Notif"
            className="w-6 h-6 cursor-pointer filter brightness-0 invert hover:opacity-80 transition"
          />
          <img
            src={SettingsIcon}
            alt="Settings"
            className="w-6 h-6 cursor-pointer filter brightness-0 invert hover:opacity-80 transition"
          />
          <img
            src={LogoutIcon}
            alt="Logout"
            className="w-6 h-6 cursor-pointer filter brightness-0 invert hover:opacity-80 transition"
            onClick={() => navigate("/login")}
          />
        </div>
      </header>

      {/* Konten Halaman */}
      <main className="flex-1 overflow-y-auto pt-[90px] px-4 pb-20">
        {children}
      </main>
    </div>
  );
}
