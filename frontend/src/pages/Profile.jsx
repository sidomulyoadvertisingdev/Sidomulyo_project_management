import VerificationIcon from "../assets/verification/verification.svg";

export default function Profile() {
  const user = {
    nama: "Marketing",
    email: "marketing@email.com",
    bergabung: "01 Jan 2024",
    role: "Marketing Specialist",
    foto: "https://i.pravatar.cc/150",
    verified: true,
  };

  return (
    <div className="min-h-screen bg-blue-500 pb-24">
      {/* Header */}
      <div className="bg-blue-600 p-6 rounded-b-3xl shadow-md text-center text-white">
        <h1 className="text-xl font-bold">Profil</h1>
      </div>

      {/* Info User */}
      <div className="mx-4 -mt-10 bg-white rounded-2xl shadow-lg p-6 text-center relative z-10">
        <img
          src={user.foto}
          alt="User"
          className="w-24 h-24 rounded-full mx-auto border-4 border-blue-500 shadow-md"
        />
        <div className="flex justify-center items-center mt-3 space-x-2">
          <h2 className="text-lg font-bold text-gray-800">{user.nama}</h2>
          {user.verified && (
            <img src={VerificationIcon} alt="Verified" className="w-5 h-5" />
          )}
        </div>
        <p className="text-sm text-gray-500">{user.email}</p>
      </div>

      {/* Detail Info */}
      <div className="mx-4 mt-6 bg-blue-400 rounded-2xl shadow-lg p-6 text-white">
        <h3 className="font-semibold mb-4">Informasi Akun</h3>
        <div className="space-y-3 text-sm">
          <div className="flex justify-between">
            <span className="font-medium">Role</span>
            <span>{user.role}</span>
          </div>
          <div className="flex justify-between">
            <span className="font-medium">Bergabung</span>
            <span>{user.bergabung}</span>
          </div>
        </div>
      </div>

      {/* Tombol Aksi */}
      <div className="mx-4 mt-6 flex flex-col space-y-3">
        <button className="w-full bg-yellow-400 text-blue-900 font-semibold py-3 rounded-xl shadow hover:bg-yellow-500 transition">
          Edit Profil
        </button>
        <button className="w-full bg-red-500 text-white font-semibold py-3 rounded-xl shadow hover:bg-red-600 transition">
          Logout
        </button>
      </div>
    </div>
  );
}
