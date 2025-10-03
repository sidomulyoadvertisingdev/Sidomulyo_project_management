import axios from "axios";

const api = axios.create({
  baseURL: "http://127.0.0.1:8000/api", // ganti sesuai IP/Domain backend
  headers: {
    "Content-Type": "application/json",
    Accept: "application/json",
  },
});

// ✅ Tambahkan token otomatis di setiap request
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem("token");
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => Promise.reject(error)
);

// ✅ Bisa juga tambahkan interceptor response untuk auto-logout kalau 401
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      // Token invalid → logout otomatis
      localStorage.removeItem("token");
      localStorage.removeItem("user");
      window.location.href = "/login";
    }
    return Promise.reject(error);
  }
);

export default api;
