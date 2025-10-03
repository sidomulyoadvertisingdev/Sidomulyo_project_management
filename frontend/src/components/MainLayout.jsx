import { Outlet, useNavigate } from "react-router-dom";

// Header Icons
import BellIcon from "../assets/icons/bell.svg";
import SettingsIcon from "../assets/icons/settings.svg";
import LogoutIcon from "../assets/icons/logout.svg";

// Verification Icon
import VerificationIcon from "../assets/verification/verification.svg";

// Bottom Nav Icons
import HomeIcon from "../assets/icons/home.svg";
import HistoryIcon from "../assets/icons/history.svg";
import PlusIcon from "../assets/icons/plus.svg";
import WalletIcon from "../assets/icons/wallet.svg";
import ProfileIcon from "../assets/icons/profile.svg";

export default function MainLayout() {
  const navigate = useNavigate();

  const handleVerifyClick = () => {
    alert("✅ Akun ini sudah terverifikasi!");
  };

  return (
    <div className="min-h-screen bg-blue-500 flex flex-col">
      {/* Header fix di atas */}
      <header className="fixed top-0 left-0 right-0 z-50 bg-blue-600 shadow-md p-4 flex justify-between items-center">
        <div className="flex items-center space-x-3">
          <img
            src="https://i.pravatar.cc/100"
            alt="user"
            className="w-10 h-10 rounded-full border-2 border-white"
          />
          <div className="flex items-center space-x-1">
            <h2 className="font-semibold text-white text-sm">Marketing</h2>
            {/* ✅ Verifikasi dengan klik */}
            <img
              src={VerificationIcon}
              alt="Verified"
              className="w-5 h-5 ml-1 cursor-pointer"
              onClick={handleVerifyClick}
            />
          </div>
        </div>
        <div className="flex space-x-4">
          <img
            src={BellIcon}
            alt="Notif"
            className="w-5 h-5 cursor-pointer filter brightness-0 invert"
          />
          <img
            src={SettingsIcon}
            alt="Settings"
            className="w-5 h-5 cursor-pointer filter brightness-0 invert"
          />
          <img
            src={LogoutIcon}
            alt="Logout"
            className="w-5 h-5 cursor-pointer filter brightness-0 invert"
            onClick={() => navigate("/login")}
          />
        </div>
      </header>

      {/* Konten */}
      <main className="flex-1 overflow-y-auto pt-[80px] pb-24 px-4">
        <Outlet />
      </main>

      {/* Bottom Navigation */}
      <nav className="fixed bottom-0 left-0 right-0 bg-blue-600 border-t shadow-md flex justify-around py-3 z-50">
        <button onClick={() => navigate("/")}>
          <img src={HomeIcon} alt="Home" className="w-6 h-6 opacity-70" />
        </button>
        <button onClick={() => navigate("/histori")}>
          <img src={HistoryIcon} alt="History" className="w-6 h-6 opacity-70" />
        </button>
        <button
          onClick={() => navigate("/create-project")}
          className="w-12 h-12 bg-yellow-400 text-white rounded-full -mt-6 flex items-center justify-center shadow-lg"
        >
          <img src={PlusIcon} alt="Add" className="w-6 h-6" />
        </button>
        <button onClick={() => navigate("/dompet")}>
          <img src={WalletIcon} alt="Wallet" className="w-6 h-6 opacity-70" />
        </button>
        <button onClick={() => navigate("/profile")}>
          <img src={ProfileIcon} alt="Profile" className="w-6 h-6 opacity-70" />
        </button>
      </nav>
    </div>
  );
}
