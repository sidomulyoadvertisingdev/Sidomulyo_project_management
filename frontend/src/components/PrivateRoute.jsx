import { Navigate } from "react-router-dom";

export default function PrivateRoute({ children }) {
  const token = localStorage.getItem("token");

  if (!token) {
    // ✅ kalau belum login, arahkan ke Welcome
    return <Navigate to="/welcome" replace />;
  }

  return children;
}
