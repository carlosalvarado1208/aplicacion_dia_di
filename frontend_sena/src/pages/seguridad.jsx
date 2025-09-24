import { Link } from "react-router-dom";

function seguridad() {
  return (
    <div style={{ textAlign: "center", marginTop: "50px" }}>
      <h2>Página de Seguridad</h2>
      <p>Aquí se controlará el acceso y las normas de seguridad.</p>

      <Link to="/"><button>Volver al inicio</button></Link>
    </div>
  );
}

export default seguridad;
