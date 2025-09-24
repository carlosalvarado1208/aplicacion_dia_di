import { Link } from "react-router-dom";

function Mantenimiento() {
  return (
    <div style={{ textAlign: "center", marginTop: "50px" }}>
      <h2>Página de Mantenimiento</h2>
      <p>Aquí se mostrarán reportes de fallas y reparaciones.</p>

      <Link to="/"><button>Volver al inicio</button></Link>
    </div>
  );
}

export default Mantenimiento;
