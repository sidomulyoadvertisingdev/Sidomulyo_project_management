import { useState } from "react";
import { useNavigate } from "react-router-dom";

// Menu Grid Icons
import ProjectIcon from "../assets/icons/project.svg";
import InvoiceIcon from "../assets/icons/invoice.svg";
import ProductionIcon from "../assets/icons/production.svg";
import ProductIcon from "../assets/icons/product.svg";

// Top Rank Icon
import TopRankIcon from "../assets/ranktopmarketing/top1.svg";
// ✅ Withdraw Icon khusus untuk reward komisi
import WithdrawIcon from "../assets/icons/withdraw.svg";

export default function Dashboard() {
  const navigate = useNavigate();
  const [activeMenu, setActiveMenu] = useState(null);
  const balance = 5000000;

  const menuItems = [
    { key: "project", icon: ProjectIcon, label: "Project", path: "/create-project" },
    { key: "invoice", icon: InvoiceIcon, label: "Invoice", path: "/invoice" },
    { key: "production", icon: ProductionIcon, label: "Production", path: "/production" },
    { key: "product", icon: ProductIcon, label: "Product", path: "/product" },
  ];

  const handleMenuClick = (item) => {
    setActiveMenu(item.key);
    navigate(item.path);
  };

  return (
    <div className="min-h-screen bg-blue-500 pb-24 px-4 space-y-6">
      {/* Reward Komisi */}
      <div
        className="relative bg-gradient-to-br from-blue-500 via-white to-blue-400 
                   rounded-2xl shadow-lg p-6 text-center mt-20 
                   transform transition-all duration-500 hover:scale-105 hover:shadow-2xl 
                   overflow-hidden"
      >
        {/* shimmer effect */}
        <div className="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-100%] animate-shimmer"></div>

        {/* 🔥 Top Rank Logo di pojok kanan atas */}
        <img
          src={TopRankIcon}
          alt="Top Rank"
          className="absolute top-3 right-3 w-10 h-10"
        />

        <h3 className="text-gray-700 font-medium text-sm">Reward Komisi</h3>
        <p className="text-3xl font-bold text-gray-900 drop-shadow-sm">
          Rp {balance.toLocaleString("id-ID")}
        </p>
        <div className="mt-3 flex flex-col items-center">
          <span className="text-xs text-gray-600">withdrawal</span>
          {/* ✅ pakai icon withdraw.svg ganti emoji */}
          <img src={WithdrawIcon} alt="Withdraw" className="w-8 h-8 mt-1" />
        </div>
      </div>

      {/* Ringkasan Project */}
      <div className="bg-blue-400 rounded-2xl shadow-lg p-6 text-white">
        <h3 className="text-center font-semibold mb-6">Ringkasan Project</h3>
        <div className="flex justify-around">
          <div className="flex flex-col items-center">
            <div className="w-16 h-16 rounded-full bg-green-500 flex items-center justify-center text-xl font-bold">
              5
            </div>
            <p className="mt-2 text-sm">Diselesaikan</p>
          </div>
          <div className="flex flex-col items-center">
            <div className="w-16 h-16 rounded-full bg-yellow-400 flex items-center justify-center text-xl font-bold">
              10
            </div>
            <p className="mt-2 text-sm">Pending</p>
          </div>
          <div className="flex flex-col items-center">
            <div className="w-16 h-16 rounded-full bg-red-500 flex items-center justify-center text-xl font-bold">
              11
            </div>
            <p className="mt-2 text-sm">Cancel</p>
          </div>
        </div>
      </div>

      {/* Menu Grid */}
      <div className="bg-blue-400 rounded-2xl shadow-lg p-6">
        <div className="flex justify-between">
          {menuItems.map((item) => (
            <button
              key={item.key}
              onClick={() => handleMenuClick(item)}
              className="flex flex-col items-center space-y-2 flex-1 group transition transform hover:scale-105"
            >
              <img
                src={item.icon}
                alt={item.label}
                className={`w-10 h-10 transition ${
                  activeMenu === item.key
                    ? "opacity-100"
                    : "opacity-70 group-hover:opacity-100"
                }`}
              />
              <span
                className={`text-xs font-medium transition ${
                  activeMenu === item.key
                    ? "text-white"
                    : "text-white/70 group-hover:text-white"
                }`}
              >
                {item.label}
              </span>
            </button>
          ))}
        </div>
      </div>

      {/* Project Berlangsung */}
      <div className="bg-blue-400 rounded-2xl shadow-lg p-6">
        <h3 className="font-semibold text-white mb-4">Project Berlangsung</h3>
        <div className="space-y-4">
          <div className="bg-blue-200 p-3 rounded-xl flex justify-between items-center border-l-4 border-blue-600">
            <div>
              <p className="font-semibold text-sm text-gray-800">Website E-commerce</p>
              <p className="text-xs text-gray-600">Deadline: 15 Des 2024</p>
            </div>
            <span className="text-xs bg-blue-300 text-blue-800 px-3 py-1 rounded-full font-semibold">
              75%
            </span>
          </div>
          <div className="bg-yellow-200 p-3 rounded-xl flex justify-between items-center border-l-4 border-yellow-600">
            <div>
              <p className="font-semibold text-sm text-gray-800">Mobile App Design</p>
              <p className="text-xs text-gray-600">Deadline: 20 Des 2024</p>
            </div>
            <span className="text-xs bg-yellow-300 text-yellow-800 px-3 py-1 rounded-full font-semibold">
              45%
            </span>
          </div>
          <div className="bg-green-200 p-3 rounded-xl flex justify-between items-center border-l-4 border-green-600">
            <div>
              <p className="font-semibold text-sm text-gray-800">Brand Identity</p>
              <p className="text-xs text-gray-600">Deadline: 25 Des 2024</p>
            </div>
            <span className="text-xs bg-green-300 text-green-800 px-3 py-1 rounded-full font-semibold">
              90%
            </span>
          </div>
        </div>
      </div>
    </div>
  );
}
