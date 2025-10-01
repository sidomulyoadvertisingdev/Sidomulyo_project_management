import { BrowserRouter as Router, Routes, Route } from "react-router-dom";
import Dashboard from "./pages/Dashboard";
import Histori from "./pages/Histori";
import Dompet from "./pages/Dompet";
import CreateProject from "./pages/CreateProject";
import Login from "./pages/Login"; // ✅ tambahkan

export default function App() {
  return (
    <Router>
      <Routes>
        <Route path="/login" element={<Login />} />
        <Route path="/" element={<Dashboard />} />
        <Route path="/histori" element={<Histori />} />
        <Route path="/dompet" element={<Dompet />} />
        <Route path="/create-project" element={<CreateProject />} />
      </Routes>
    </Router>
  );
}
