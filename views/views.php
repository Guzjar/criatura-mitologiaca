<form method="POST">
    <input name="nombre" placeholder="Nombre" required>
    <input name="especie" placeholder="Especie" required>
    <input type="number" name="peligro" max="10" required>
    <input name="salud" placeholder="Salud" required>

    <select name="tipo" id="tipo" onchange="cambiarCampo()">
        <option value="voladora">Voladora</option>
        <option value="marina">Marina</option>
        <option value="terrestre">Terrestre</option>
    </select>

    <input name="extra" id="extra" placeholder="Dato especial">

    <button>Registrar</button>
</form>

<script>
function cambiarCampo(){
    const tipo = document.getElementById("tipo").value;
    const extra = document.getElementById("extra");
    extra.placeholder =
        tipo === "voladora" ? "Envergadura" :
        tipo === "marina" ? "Profundidad" : "Terreno";
}
</script>
