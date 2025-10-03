// src/pages/Histori.jsx
import { useState } from "react";
import { useNavigate } from "react-router-dom";

// jika kamu tidak menginstall jspdf, dynamic import akan men-generate runtime error
// tapi tidak akan memecah compile step. Jika ingin unduh beneran, install jspdf.

export default function Histori() {
  const navigate = useNavigate();
  const [filter, setFilter] = useState("all");

  const transaksi = [
    { id: 1, tanggal: "20 Sep 2025", deskripsi: "Pembayaran Project", jumlah: "+Rp 2.000.000", type: "income" },
    { id: 2, tanggal: "18 Sep 2025", deskripsi: "Pembelian Produk", jumlah: "-Rp 500.000", type: "expense" },
    { id: 3, tanggal: "15 Sep 2025", deskripsi: "Withdraw", jumlah: "-Rp 1.000.000", type: "expense" },
    { id: 4, tanggal: "10 Sep 2025", deskripsi: "Bonus Komisi", jumlah: "+Rp 3.000.000", type: "income" },
  ];

  const filteredData = filter === "all" ? transaksi : transaksi.filter((t) => t.type === filter);

  const handleDownloadPDF = async () => {
    try {
      // dynamic import → bikin compile aman (tidak memaksa bundler resolve saat build)
      const { jsPDF } = await import("jspdf");
      const doc = new jsPDF();
      doc.setFontSize(14);
      doc.text("Laporan Aktivitas Transaksi", 10, 10);

      let y = 20;
      filteredData.forEach((item, index) => {
        doc.text(`${index + 1}. ${item.tanggal} - ${item.deskripsi} - ${item.jumlah}`, 10, y);
        y += 8;
        // jika y terlalu penuh, tambahkan page baru (opsional)
        if (y > 270) {
          doc.addPage();
          y = 20;
        }
      });

      doc.save("aktivitas-transaksi.pdf");
    } catch (err) {
      console.error("Gagal generate PDF — pastikan package 'jspdf' sudah diinstall.", err);
      alert("Gagal membuat PDF. Pastikan paket 'jspdf' sudah terinstall di project (npm install jspdf).");
    }
  };

  return (
    <div className="min-h-screen bg-blue-500 pb-24">
      {/* Header khusus Aktivitas */}
      <div className="fixed top-0 left-0 right-0 z-50 bg-blue-600 shadow-md p-4 flex justify-between items-center">
        <button
          onClick={() => navigate(-1)}
          className="bg-white text-blue-600 font-medium px-3 py-1 rounded-md shadow hover:bg-gray-100 text-sm"
        >
          ← Kembali
        </button>
        <h1 className="text-base font-bold text-white">Aktivitas</h1>
        <button
          onClick={handleDownloadPDF}
          className="flex items-center gap-1 bg-yellow-400 text-blue-900 font-medium px-3 py-1 rounded-md shadow hover:bg-yellow-300 text-sm"
        >
          {/* pakai public path untuk svg: /icons/pdf.svg */}
          <img src="/icons/pdf.svg" alt="PDF" className="w-4 h-4" />
          PDF
        </button>
      </div>

      {/* Filter tetap di bawah header */}
      <div className="sticky top-[64px] z-40 bg-blue-500 px-4 py-3 flex justify-center space-x-3">
        <button
          onClick={() => setFilter("all")}
          className={`px-3 py-1 rounded-md text-sm ${filter === "all" ? "bg-white text-blue-600 shadow" : "bg-blue-600 text-white"}`}
        >
          Semua
        </button>
        <button
          onClick={() => setFilter("income")}
          className={`px-3 py-1 rounded-md text-sm ${filter === "income" ? "bg-white text-green-600 shadow" : "bg-blue-600 text-white"}`}
        >
          Pemasukan
        </button>
        <button
          onClick={() => setFilter("expense")}
          className={`px-3 py-1 rounded-md text-sm ${filter === "expense" ? "bg-white text-red-600 shadow" : "bg-blue-600 text-white"}`}
        >
          Pengeluaran
        </button>
      </div>

      {/* List transaksi */}
      <div className="px-4 mt-[120px] space-y-4">
        {filteredData.map((item) => (
          <div
            key={item.id}
            className="bg-white rounded-xl shadow-md p-4 flex justify-between items-center hover:shadow-lg hover:scale-[1.01] transition"
          >
            <div>
              <p className="text-sm font-semibold text-gray-800">{item.deskripsi}</p>
              <p className="text-xs text-gray-500">{item.tanggal}</p>
            </div>
            <div className={`text-sm font-bold ${item.type === "income" ? "text-green-600" : "text-red-600"}`}>
              {item.jumlah}
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}
