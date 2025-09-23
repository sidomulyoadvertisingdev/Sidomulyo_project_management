import { useState } from "react";
import { useNavigate } from "react-router-dom";

export default function CreateProject() {
  const [activeNav, setActiveNav] = useState("create-project");
  const navigate = useNavigate();

  const navItems = [
    { key: "home", label: "Home", path: "/" },
    { key: "history", label: "Histori", path: "/histori" },
    { key: "wallet", label: "Dompet", path: "/dompet" },
    { key: "create-project", label: "Create Project", path: "/create-project" },
  ];

  const handleSubmit = (e) => {
    e.preventDefault();
    alert("Project berhasil dibuat!");
    navigate("/"); // redirect ke dashboard
  };

  return (
    <div className="max-w-sm mx-auto bg-white min-h-screen relative">
      {/* Header */}
      <div className="dashboard-gradient p-6 rounded-b-3xl">
        <h1 className="text-xl font-bold text-white text-center">Buat Project</h1>
      </div>

      {/* Content */}
      <div className="p-6">
        <form onSubmit={handleSubmit} className="space-y-4">
          <input
            type="text"
            placeholder="Nama Project"
            className="w-full border rounded-lg px-4 py-2"
            required
          />
          <textarea
            placeholder="Deskripsi Project"
            className="w-full border rounded-lg px-4 py-2"
            rows="4"
            required
          />
          <input
            type="date"
            className="w-full border rounded-lg px-4 py-2"
            required
          />
          <button
            type="submit"
            className="w-full dashboard-gradient text-white py-3 rounded-lg font-semibold shadow-md"
          >
            Simpan
          </button>
        </form>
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
              <div className={`w-10 h-10 rounded-xl flex items-center justify-center ${activeNav === item.key ? "dashboard-gradient shadow-lg" : "bg-gray-100"}`}>
                <span className={activeNav === item.key ? "text-white" : "text-gray-400"}>●</span>
              </div>
              <span className={`text-xs ${activeNav === item.key ? "text-blue-600 font-semibold" : "text-gray-400"}`}>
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
