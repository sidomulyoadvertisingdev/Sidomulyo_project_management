import { useState } from "react";
import { useNavigate } from "react-router-dom";

export default function Dompet() {
  const [activeNav, setActiveNav] = useState("wallet");
  const navigate = useNavigate();

  const navItems = [
    { key: "home", label: "Home", path: "/" },
    { key: "history", label: "Histori", path: "/histori" },
    { key: "wallet", label: "Dompet", path: "/dompet" },
    { key: "create-project", label: "Create Project", path: "/create-project" },
  ];

  const transaksi = [
    { id: 1, deskripsi: "Top Up Saldo", tanggal: "10 Des 2024", nominal: "+ Rp 1.000.000", status: "Sukses" },
    { id: 2, deskripsi: "Tarik Dana", tanggal: "12 Des 2024", nominal: "- Rp 500.000", status: "Sukses" },
    { id: 3, deskripsi: "Pembayaran Project", tanggal: "14 Des 2024", nominal: "- Rp 750.000", status: "Pending" },
  ];

  return (
    <div className="max-w-sm mx-auto bg-white min-h-screen relative">
      {/* Header */}
      <div className="dashboard-gradient p-6 rounded-b-3xl">
        <h1 className="text-xl font-bold text-white text-center">Dompet</h1>
      </div>

      {/* Content */}
      <div className="p-6">
        <table className="w-full text-sm text-left border-collapse">
          <thead>
            <tr className="bg-gray-100 text-gray-700">
              <th className="px-3 py-2">No</th>
              <th className="px-3 py-2">Deskripsi</th>
              <th className="px-3 py-2">Tanggal</th>
              <th className="px-3 py-2">Nominal</th>
              <th className="px-3 py-2">Status</th>
            </tr>
          </thead>
          <tbody>
            {transaksi.map((item, index) => (
              <tr key={item.id} className="border-b">
                <td className="px-3 py-2">{index + 1}</td>
                <td className="px-3 py-2">{item.deskripsi}</td>
                <td className="px-3 py-2">{item.tanggal}</td>
                <td className={`px-3 py-2 font-semibold ${item.nominal.startsWith("+") ? "text-green-600" : "text-red-600"}`}>
                  {item.nominal}
                </td>
                <td className={`px-3 py-2 font-semibold ${item.status === "Sukses" ? "text-green-600" : "text-yellow-600"}`}>
                  {item.status}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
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
