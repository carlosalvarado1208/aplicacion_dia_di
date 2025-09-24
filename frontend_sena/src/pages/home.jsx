import React from "react";
import { Link } from "react-router-dom";

function Home() {
  const fecha = new Date().toLocaleDateString("es-ES", {
    weekday: "long",
    day: "numeric",
    month: "long",
    year: "numeric",
  });

  return (
    <div className="container">
      <h1>Bienvenido</h1>
      <img src="/logodiadia.png" alt="Logo Dia Dia" />

      <p>{fecha}</p>

      <div className="button-container">
        <Link to="/administrador"><button>ADMINISTRADOR</button></Link>
        <Link to="/operador"><button>OPERADOR</button></Link>
        <Link to="/mantenimiento"><button>MANTENIMIENTO</button></Link>
        <Link to="/seguridad"><button>SEGURIDAD</button></Link>
      </div>
    </div>
  );
}

export default Home;
