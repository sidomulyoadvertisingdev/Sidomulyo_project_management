import { useState } from "react";
import { useNavigate } from "react-router-dom";
import axios from "axios";
import illustration from "../assets/illustrations/login1.png";

export default function Login() {
  const navigate = useNavigate();
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState(null);
  const [loading, setLoading] = useState(false);

  const handleLogin = async (e) => {
    e.preventDefault();
    setError(null);
    setLoading(true);

    try {
      const res = await axios.post("http://127.0.0.1:8000/api/login", {
        email,
        password,
      });

      // Simpan token & data user ke localStorage
      localStorage.setItem("token", res.data.token);
      localStorage.setItem("user", JSON.stringify(res.data.user));

      // Redirect ke Dashboard
      navigate("/");
    } catch (err) {
      console.error("Login error:", err);
      setError("Email atau password salah!");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen flex flex-col items-center justify-center px-6 py-8 text-center bg-gradient-to-b from-blue-400 via-blue-300 to-blue-500">
      <img
        src={illustration}
        alt="Login"
        className="max-w-[200px] w-full mb-8 drop-shadow-lg"
      />

      <form onSubmit={handleLogin} className="w-full max-w-xs space-y-4">
        {error && (
          <p className="text-red-500 text-sm font-medium bg-red-100 py-2 px-3 rounded-lg">
            {error}
          </p>
        )}

        <input
          type="email"
          value={email}
          onChange={(e) => setEmail(e.target.value)}
          placeholder="Masukan alamat email anda"
          className="w-full px-4 py-3 rounded-xl border border-blue-400 bg-white text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        />

        <input
          type="password"
          value={password}
          onChange={(e) => setPassword(e.target.value)}
          placeholder="Masukan password anda"
          className="w-full px-4 py-3 rounded-xl border border-blue-400 bg-white text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        />

        <button
          type="submit"
          disabled={loading}
          className="w-full py-3 rounded-xl bg-blue-600 text-white font-semibold shadow-md hover:bg-blue-700 transition disabled:opacity-50"
        >
          {loading ? "Loading..." : "Login"}
        </button>
      </form>
    </div>
  );
}
