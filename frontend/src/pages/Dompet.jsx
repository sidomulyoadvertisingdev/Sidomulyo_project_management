export default function Dompet() {
  const saldo = 3500000;
  const transaksi = [
    { id: 1, deskripsi: "Top Up Saldo", tanggal: "10 Des 2024", nominal: "+ Rp 1.000.000", status: "Sukses" },
    { id: 2, deskripsi: "Tarik Dana", tanggal: "12 Des 2024", nominal: "- Rp 500.000", status: "Sukses" },
    { id: 3, deskripsi: "Pembayaran Project", tanggal: "14 Des 2024", nominal: "- Rp 750.000", status: "Pending" },
  ];

  return (
    <div className="min-h-screen bg-blue-500 pb-24">
      {/* Header */}
      <div className="bg-blue-600 p-6 rounded-b-3xl shadow-md text-center text-white">
        <h1 className="text-xl font-bold">Dompet</h1>
      </div>

      {/* Saldo Section */}
      <div
        className="mx-4 -mt-6 bg-gradient-to-br from-blue-500 via-white to-blue-400 
                   rounded-2xl shadow-lg p-6 text-center relative z-10"
      >
        <h3 className="text-gray-700 font-medium text-sm">Saldo Saat Ini</h3>
        <p className="text-3xl font-bold text-gray-900 drop-shadow-sm">
          Rp {saldo.toLocaleString("id-ID")}
        </p>
      </div>

      {/* Riwayat Transaksi */}
      <div className="mx-4 mt-6 bg-blue-400 rounded-2xl shadow-lg p-6">
        <h2 className="text-white font-semibold text-lg mb-4">Riwayat Transaksi</h2>
        <div className="space-y-3">
          {transaksi.map((item) => (
            <div
              key={item.id}
              className="bg-white rounded-xl shadow-md p-4 flex justify-between items-center hover:scale-[1.01] transition"
            >
              <div>
                <p className="text-sm font-semibold text-gray-800">{item.deskripsi}</p>
                <p className="text-xs text-gray-500">{item.tanggal}</p>
              </div>
              <div className="text-right">
                <p
                  className={`font-bold ${
                    item.nominal.startsWith("+") ? "text-green-600" : "text-red-600"
                  }`}
                >
                  {item.nominal}
                </p>
                <span
                  className={`text-xs px-2 py-1 rounded-full font-medium ${
                    item.status === "Sukses"
                      ? "bg-green-100 text-green-600"
                      : "bg-yellow-100 text-yellow-600"
                  }`}
                >
                  {item.status}
                </span>
              </div>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}
