import React from "react";
import { Routes, Route } from "react-router-dom";
import Home from "./pages/home.jsx";
import Administrador from "./pages/Administrador.jsx";
import Operador from "./pages/Operador.jsx";
import Mantenimiento from "./pages/Mantenimiento.jsx";
import Seguridad from "./pages/Seguridad.jsx";

function App() {
  return (
    <Routes>
      <Route path="/" element={<Home />} />
      <Route path="/administrador" element={<Administrador />} />
      <Route path="/operador" element={<Operador />} />
      <Route path="/mantenimiento" element={<Mantenimiento />} />
      <Route path="/seguridad" element={<Seguridad />} />
    </Routes>
  );
}

export default App;
