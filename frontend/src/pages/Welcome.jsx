import { useNavigate } from "react-router-dom";
import illustration from "../assets/illustrations/welcome.png"; // ✅ path sudah benar

export default function Welcome() {
  const navigate = useNavigate();

  return (
    <div
      className="min-h-screen flex flex-col items-center justify-center px-6 py-8 text-center
      bg-gradient-to-b from-blue-400 via-blue-100 to-white"
    >
      {/* Ilustrasi dengan animasi naik turun */}
      <img
        src={illustration}
        alt="Welcome Illustration"
        className="max-w-[220px] w-full drop-shadow-lg mb-6 animate-float"
      />

      {/* Teks */}
      <div className="mb-8">
        <h1 className="text-xl font-bold text-gray-800 mb-2">
          Welcome To Pemburucuan
        </h1>
        <p className="text-gray-600 text-sm leading-relaxed max-w-xs mx-auto">
          Rebahan bukan lagi alasan! Kini kamu bisa tetap jadi pemburu cuan sejati, 
          dapat pekerjaan, penghasilan, dan peluang besar langsung dari rumah.
        </p>
      </div>

      {/* Tombol interaktif */}
      <button
        onClick={() => navigate("/login")}
        className="w-full max-w-xs bg-blue-500 text-white text-lg font-semibold py-3 rounded-xl shadow-lg 
                   transform transition-all duration-300 hover:scale-105 hover:shadow-2xl active:scale-95 
                   animate-pulse-scale"
      >
        Let’s Start 🚀
      </button>
    </div>
  );
}
