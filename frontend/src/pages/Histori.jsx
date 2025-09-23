export default function Histori() {
  return (
    <div className="max-w-sm mx-auto bg-white min-h-screen p-6">
      <h1 className="text-xl font-bold text-gray-800 mb-4">Histori Transaksi</h1>
      <table className="w-full border-collapse">
        <thead>
          <tr className="bg-gray-100 text-left">
            <th className="p-2 border">Tanggal</th>
            <th className="p-2 border">Deskripsi</th>
            <th className="p-2 border">Jumlah</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td className="p-2 border">20 Sep 2025</td>
            <td className="p-2 border">Pembayaran Project</td>
            <td className="p-2 border text-green-600">+Rp 2.000.000</td>
          </tr>
          <tr>
            <td className="p-2 border">18 Sep 2025</td>
            <td className="p-2 border">Pembelian Produk</td>
            <td className="p-2 border text-red-600">-Rp 500.000</td>
          </tr>
        </tbody>
      </table>
    </div>
  );
}
