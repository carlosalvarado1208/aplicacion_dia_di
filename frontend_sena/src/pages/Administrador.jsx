import { Link } from "react-router-dom";

function Administrador() {
  return (
    <div style={{ textAlign: "center", marginTop: "50px" }}>
      <h2>Página del Administrador</h2>
      <p>Aquí podrás gestionar operadores y máquinas.</p>

      {/* Botón para regresar al inicio */}
      <Link to="/"><button>Volver al inicio</button></Link>
    </div>
  );
}

export default Administrador;