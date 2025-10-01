import { useNavigate } from "react-router-dom";

export default function Login() {
  const navigate = useNavigate();

  const handleLogin = (e) => {
    e.preventDefault();
    // setelah login sukses → redirect ke dashboard
    navigate("/");
  };

  return (
    <div className="login-gradient min-h-screen flex items-center justify-center p-4">
      <div className="w-full max-w-sm mx-auto">
        {/* Logo */}
        <div className="text-center mb-12 floating-animation">
          <div className="w-20 h-20 mx-auto mb-4 glass-effect rounded-2xl flex items-center justify-center">
            <svg className="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
            </svg>
          </div>
        </div>

        {/* Login Card */}
        <div className="glass-effect rounded-3xl p-8 shadow-2xl">
          <div className="text-center mb-8">
            <h1 className="text-3xl font-bold text-white mb-2">Welcome back!</h1>
            <p className="text-white/70 text-sm">Sign in to continue</p>
          </div>

          <form onSubmit={handleLogin} className="space-y-6">
            <input
              type="text"
              placeholder="Username"
              className="input-field w-full px-4 py-4 rounded-2xl border-0 focus:outline-none focus:ring-2 focus:ring-white/30"
              required
            />
            <input
              type="password"
              placeholder="Password"
              className="input-field w-full px-4 py-4 rounded-2xl border-0 focus:outline-none focus:ring-2 focus:ring-white/30"
              required
            />
            <button
              type="submit"
              className="login-btn gradient-button w-full py-4 rounded-2xl text-white font-semibold text-lg shadow-lg"
            >
              Login
            </button>
          </form>
        </div>
      </div>
    </div>
  );
}
