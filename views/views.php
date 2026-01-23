<script>
function cambiarInput() {
    let tipo = document.getElementById("tipo").value;
    let label = document.getElementById("labelExtra");
    if(tipo == "Voladora") label.innerText = "Envergadura (metros):";
    else if(tipo == "Marina") label.innerText = "Profundidad (metros):";
    else label.innerText = "Tipo de terreno:";
}
</script>

<form method="POST" action="index.php?action=crear">
    <select name="tipo" id="tipo" onchange="cambiarInput()">
        <option value="Voladora">Voladora</option>
        <option value="Marina">Marina</option>
        <option value="Terrestre">Terrestre</option>
    </select>
    <input type="text" name="n" placeholder="Nombre">
    <label id="labelExtra">Envergadura (metros):</label>
    <input type="text" name="extra">
    <button type="submit">Registrar Avistamiento</button>
</form>