import { useState } from "react";

export default function CreateProject() {
  const [client, setClient] = useState("");
  const [user, setUser] = useState("");
  const [projectName, setProjectName] = useState("");
  const [description, setDescription] = useState("");
  const [paymentType, setPaymentType] = useState("Lunas");

  // Produk dummy (ambil dari DB lewat API nantinya)
  const products = [
    { id: 1, name: "Banner Flexi", price: 50000 },
    { id: 2, name: "Brosur A4", price: 2000 },
    { id: 3, name: "Spanduk Outdoor", price: 75000 },
  ];

  const [selectedProduct, setSelectedProduct] = useState("");
  const [length, setLength] = useState("");
  const [width, setWidth] = useState("");
  const [pcs, setPcs] = useState("");
  const [orders, setOrders] = useState([]);

  // Tambah item pesanan
  const handleAddOrder = () => {
    if (!selectedProduct || !pcs) return;

    const product = products.find((p) => p.id === parseInt(selectedProduct));
    const subtotal = product.price * pcs;

    const newOrder = {
      id: Date.now(),
      product: product.name,
      pcs,
      price: product.price,
      subtotal,
    };

    setOrders([...orders, newOrder]);
    setSelectedProduct("");
    setLength("");
    setWidth("");
    setPcs("");
  };

  // Hapus item
  const handleRemoveOrder = (id) => {
    setOrders(orders.filter((o) => o.id !== id));
  };

  const total = orders.reduce((sum, o) => sum + o.subtotal, 0);

  const handleSubmit = (e) => {
    e.preventDefault();
    const formData = {
      client,
      user,
      projectName,
      description,
      paymentType,
      orders,
      total,
    };
    console.log("Form Data:", formData);
    alert("Project berhasil ditambahkan!");
  };

  return (
    <div className="max-w-lg mx-auto bg-white rounded-xl shadow-lg p-6 mt-20">
      <h1 className="text-xl font-bold mb-6">Tambah Project</h1>

      <form onSubmit={handleSubmit} className="space-y-4">
        {/* Client */}
        <div>
          <label className="block text-sm font-medium">Client</label>
          <div className="flex space-x-2">
            <select
              value={client}
              onChange={(e) => setClient(e.target.value)}
              className="w-full border rounded-lg p-2"
            >
              <option value="">Pilih Client</option>
              <option value="client1">Client 1</option>
              <option value="client2">Client 2</option>
            </select>
            <button type="button" className="bg-blue-500 text-white px-3 rounded-lg">
              + Client
            </button>
          </div>
        </div>

        {/* Ditujukan untuk user */}
        <div>
          <label className="block text-sm font-medium">Ditujukan Untuk User</label>
          <select
            value={user}
            onChange={(e) => setUser(e.target.value)}
            className="w-full border rounded-lg p-2"
          >
            <option value="">Pilih User</option>
            <option value="user1">User 1</option>
            <option value="user2">User 2</option>
          </select>
        </div>

        {/* Nama Project */}
        <div>
          <label className="block text-sm font-medium">Nama Project</label>
          <input
            type="text"
            value={projectName}
            onChange={(e) => setProjectName(e.target.value)}
            className="w-full border rounded-lg p-2"
            required
          />
        </div>

        {/* Deskripsi */}
        <div>
          <label className="block text-sm font-medium">Deskripsi</label>
          <textarea
            value={description}
            onChange={(e) => setDescription(e.target.value)}
            className="w-full border rounded-lg p-2"
            rows="3"
          />
        </div>

        {/* Jenis Pembayaran */}
        <div>
          <label className="block text-sm font-medium">Jenis Pembayaran</label>
          <select
            value={paymentType}
            onChange={(e) => setPaymentType(e.target.value)}
            className="w-full border rounded-lg p-2"
          >
            <option value="Lunas">Lunas</option>
            <option value="Tempo">Tempo</option>
          </select>
        </div>

        {/* Detail Pesanan */}
        <div className="border rounded-lg p-4">
          <h2 className="font-semibold mb-2">Detail Pesanan</h2>
          <div className="flex space-x-2 mb-3">
            <select
              value={selectedProduct}
              onChange={(e) => setSelectedProduct(e.target.value)}
              className="w-full border rounded-lg p-2"
            >
              <option value="">Pilih Produk</option>
              {products.map((p) => (
                <option key={p.id} value={p.id}>
                  {p.name} - Rp {p.price.toLocaleString()}
                </option>
              ))}
            </select>
            <input
              type="number"
              placeholder="PCS"
              value={pcs}
              onChange={(e) => setPcs(e.target.value)}
              className="w-24 border rounded-lg p-2"
            />
            <button
              type="button"
              onClick={handleAddOrder}
              className="bg-green-500 text-white px-3 rounded-lg"
            >
              +
            </button>
          </div>

          {/* List Pesanan */}
          <table className="w-full text-sm">
            <thead>
              <tr className="bg-gray-100">
                <th className="p-2">Produk</th>
                <th className="p-2">PCS</th>
                <th className="p-2">Harga</th>
                <th className="p-2">Subtotal</th>
                <th className="p-2">Aksi</th>
              </tr>
            </thead>
            <tbody>
              {orders.map((o) => (
                <tr key={o.id} className="border-b">
                  <td className="p-2">{o.product}</td>
                  <td className="p-2">{o.pcs}</td>
                  <td className="p-2">Rp {o.price.toLocaleString()}</td>
                  <td className="p-2">Rp {o.subtotal.toLocaleString()}</td>
                  <td className="p-2">
                    <button
                      type="button"
                      onClick={() => handleRemoveOrder(o.id)}
                      className="text-red-500"
                    >
                      Hapus
                    </button>
                  </td>
                </tr>
              ))}
              {orders.length === 0 && (
                <tr>
                  <td colSpan="5" className="p-2 text-center text-gray-400">
                    Belum ada pesanan
                  </td>
                </tr>
              )}
            </tbody>
          </table>

          {/* Total */}
          <div className="text-right mt-3 font-bold">
            Total: Rp {total.toLocaleString()}
          </div>
        </div>

        {/* Tombol Submit */}
        <button
          type="submit"
          className="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700"
        >
          Kirim
        </button>
      </form>
    </div>
  );
}
