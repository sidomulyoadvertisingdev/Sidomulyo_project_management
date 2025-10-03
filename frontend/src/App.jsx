import { BrowserRouter as Router, Routes, Route, Navigate } from "react-router-dom";
import Dashboard from "./pages/Dashboard";
import Histori from "./pages/Histori";
import Dompet from "./pages/Dompet";
import CreateProject from "./pages/CreateProject";
import Profile from "./pages/Profile";
import Login from "./pages/Login";
import Register from "./pages/Register";
import Welcome from "./pages/Welcome"; 
import PrivateRoute from "./components/PrivateRoute";
import MainLayout from "./components/MainLayout";

export default function App() {
  return (
    <Router>
      <Routes>
        {/* Public */}
        <Route path="/welcome" element={<Welcome />} />
        <Route path="/login" element={<Login />} />
        <Route path="/register" element={<Register />} />

        {/* Protected dengan MainLayout */}
        <Route
          path="/"
          element={
            <PrivateRoute>
              <MainLayout />
            </PrivateRoute>
          }
        >
          <Route index element={<Dashboard />} />
          <Route path="dompet" element={<Dompet />} />
          <Route path="create-project" element={<CreateProject />} />
          <Route path="profile" element={<Profile />} />
        </Route>

        {/* Histori tanpa header */}
        <Route
          path="/histori"
          element={
            <PrivateRoute>
              <Histori />
            </PrivateRoute>
          }
        />

        {/* Fallback: kalau route tidak ditemukan */}
        <Route path="*" element={<Navigate to="/" replace />} />
      </Routes>
    </Router>
  );
}
