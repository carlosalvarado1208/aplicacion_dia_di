import { Link } from "react-router-dom";

function Operador() {
  return (
    <div style={{ textAlign: "center", marginTop: "50px" }}>
      <h2>Página del Operador</h2>
      <p>Bienvenido operador. Aquí podrás ver tus tareas.</p>

      <Link to="/"><button>Volver al inicio</button></Link>
    </div>
  );
}

export default Operador;
