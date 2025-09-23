import { useState } from "react";
import { useNavigate } from "react-router-dom";

export default function Dashboard() {
  const [activeNav, setActiveNav] = useState("home");
  const [showBalance, setShowBalance] = useState(true);
  const navigate = useNavigate();

  const navItems = [
    {
      key: "home",
      label: "Home",
      path: "/",
      icon: (
        <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
          <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
        </svg>
      ),
    },
    {
      key: "istori",
      label: "Histori",
      path: "/histori",
      icon: (
        <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
      ),
    },
    {
      key: "wallet",
      label: "Dompet",
      path: "/dompet",
      icon: (
        <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
        </svg>
      ),
    },
    {
      key: "create-project",
      label: "Create Project",
      path: "/create-project",
      icon: (
        <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 4v16m8-8H4"/>
        </svg>
      ),
    },
  ];

  return (
    <div className="max-w-sm mx-auto bg-white min-h-screen relative">
      {/* Header → fixed */}
      <div className="fixed top-0 left-1/2 transform -translate-x-1/2 w-full max-w-sm z-50">
        <div className="dashboard-gradient p-6 rounded-b-3xl">
          <div className="flex justify-between items-center mb-6">
            {/* Profile */}
            <div className="flex items-center space-x-3">
              <div className="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-lg">
                <svg className="w-6 h-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                  <path fillRule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clipRule="evenodd"/>
                </svg>
              </div>
              <div>
                <h3 className="text-white font-semibold text-sm">John Doe</h3>
                <p className="text-blue-100 text-xs">2,450 Poin</p>
              </div>
            </div>

            {/* Right buttons */}
            <div className="flex space-x-2">
              <button onClick={() => alert("Chat dibuka")} className="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                💬
              </button>
              <button onClick={() => alert("Pengaturan dibuka")} className="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                ⚙️
              </button>
              <button onClick={() => navigate("/login")} className="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                ⏻
              </button>
            </div>
          </div>

          {/* Balance + Eye Toggle */}
          <div className="text-center flex items-center justify-center space-x-2">
            <h1 className="text-3xl font-bold text-white mb-2">
              {showBalance ? "Rp 5.000.000" : "••••••••"}
            </h1>
            <button
              onClick={() => setShowBalance(!showBalance)}
              className="text-white"
            >
              {showBalance ? (
                <svg xmlns="http://www.w3.org/2000/svg" className="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
              ) : (
                <svg xmlns="http://www.w3.org/2000/svg" className="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.973 9.973 0 012.294-4.162M6.343 6.343A9.969 9.969 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.973 9.973 0 01-4.132 5.411M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 3l18 18"/>
                </svg>
              )}
            </button>
          </div>
          <p className="text-blue-100 text-sm text-center">Reward hasil komisi</p>
        </div>
      </div>

      {/* Content → kasih padding-top supaya ga ketiban header */}
      <div className="p-6 space-y-6 pt-52">
        {/* Ringkasan Project */}
        <div className="gradient-card rounded-2xl p-6 shadow-lg">
          <h2 className="text-lg font-bold text-gray-800 mb-6 text-center">Ringkasan Project</h2>
          <div className="flex justify-around items-center">
            <div className="text-center">
              <div className="circle-chart circle-complete mx-auto mb-3">
                <div className="circle-inner">70</div>
              </div>
              <p className="text-sm font-semibold text-gray-700">Diselesaikan</p>
            </div>
            <div className="text-center">
              <div className="circle-chart circle-pending mx-auto mb-3">
                <div className="circle-inner">30</div>
              </div>
              <p className="text-sm font-semibold text-gray-700">Pending</p>
            </div>
            <div className="text-center">
              <div className="circle-chart circle-cancel mx-auto mb-3">
                <div className="circle-inner">10</div>
              </div>
              <p className="text-sm font-semibold text-gray-700">Cancel</p>
            </div>
          </div>
        </div>

        {/* Menu Grid */}
        <div className="grid grid-cols-2 gap-4">
          <button onClick={() => navigate("/create-project")} className="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
            <div className="w-14 h-14 dashboard-gradient rounded-2xl flex items-center justify-center mx-auto mb-4">📁</div>
            <p className="text-gray-800 font-semibold">Project</p>
          </button>
          <button onClick={() => alert("Invoice dibuka")} className="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
            <div className="w-14 h-14 dashboard-gradient rounded-2xl flex items-center justify-center mx-auto mb-4">🧾</div>
            <p className="text-gray-800 font-semibold">Invoice</p>
          </button>
          <button onClick={() => alert("Produksi dibuka")} className="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
            <div className="w-14 h-14 dashboard-gradient rounded-2xl flex items-center justify-center mx-auto mb-4">🏭</div>
            <p className="text-gray-800 font-semibold">Produksi</p>
          </button>
          <button onClick={() => alert("Produk dibuka")} className="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
            <div className="w-14 h-14 dashboard-gradient rounded-2xl flex items-center justify-center mx-auto mb-4">📦</div>
            <p className="text-gray-800 font-semibold">Produk</p>
          </button>
        </div>

        {/* Project Berlangsung */}
        <div className="bg-white rounded-2xl p-5 shadow-lg">
          <h3 className="text-lg font-bold text-gray-800 mb-4">Project Berlangsung</h3>
          <div className="space-y-4">
            <div className="flex items-center p-4 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl border-l-4 border-blue-500">
              <div className="w-4 h-4 bg-blue-500 rounded-full mr-4 animate-pulse"></div>
              <div className="flex-1">
                <p className="text-sm font-semibold text-gray-800">Website E-commerce</p>
                <p className="text-xs text-gray-500 mt-1">Deadline: 15 Des 2024</p>
              </div>
              <span className="text-xs bg-blue-100 text-blue-600 px-3 py-1 rounded-full font-semibold">75%</span>
            </div>
            <div className="flex items-center p-4 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl border-l-4 border-purple-500">
              <div className="w-4 h-4 bg-purple-500 rounded-full mr-4 animate-pulse"></div>
              <div className="flex-1">
                <p className="text-sm font-semibold text-gray-800">Mobile App Design</p>
                <p className="text-xs text-gray-500 mt-1">Deadline: 20 Des 2024</p>
              </div>
              <span className="text-xs bg-purple-100 text-purple-600 px-3 py-1 rounded-full font-semibold">45%</span>
            </div>
            <div className="flex items-center p-4 bg-gradient-to-r from-green-50 to-teal-50 rounded-xl border-l-4 border-green-500">
              <div className="w-4 h-4 bg-green-500 rounded-full mr-4 animate-pulse"></div>
              <div className="flex-1">
                <p className="text-sm font-semibold text-gray-800">Brand Identity</p>
                <p className="text-xs text-gray-500 mt-1">Deadline: 25 Des 2024</p>
              </div>
              <span className="text-xs bg-green-100 text-green-600 px-3 py-1 rounded-full font-semibold">90%</span>
            </div>
          </div>
        </div>
      </div>

      {/* Bottom Nav */}
      <div className="fixed bottom-0 left-1/2 transform -translate-x-1/2 w-full max-w-sm bg-white border-t border-gray-100 shadow-lg">
        <div className="flex justify-around py-4">
          {navItems.map((item) => (
            <button
              key={item.key}
              onClick={() => {
                setActiveNav(item.key);
                navigate(item.path);
              }}
              className="flex flex-col items-center space-y-1 p-2"
            >
              <div
                className={`w-10 h-10 rounded-xl flex items-center justify-center ${
                  activeNav === item.key ? "dashboard-gradient shadow-lg" : "bg-gray-100"
                }`}
              >
                <div className={activeNav === item.key ? "text-white" : "text-gray-400"}>
                  {item.icon}
                </div>
              </div>
              <span
                className={`text-xs ${
                  activeNav === item.key ? "text-blue-600 font-semibold" : "text-gray-400"
                }`}
              >
                {item.label}
              </span>
            </button>
          ))}
        </div>
      </div>

      <div className="h-24"></div>
    </div>
  );
}
