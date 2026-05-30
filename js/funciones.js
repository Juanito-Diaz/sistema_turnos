function generarFolio() {
    const nombreInput = document.getElementById('nombre_cliente');
    const moduloSelect = document.getElementById('modulo');
    const folioText = document.getElementById('folio');
    const btn = document.getElementById('btnGenerar');

    if (nombreInput.value.trim() === "") {
        alert("Por favor, ingrese su nombre.");
        nombreInput.focus();
        return;
    }

    btn.disabled = true;
    btn.innerHTML = "PROCESANDO...";

    // Preparamos los datos correctamente para POST
    const datos = new URLSearchParams();
    datos.append('id_tipo', moduloSelect.value);
    datos.append('nombre', nombreInput.value);

    fetch('generar.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: datos
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            folioText.innerText = data.folio;
            nombreInput.value = ""; // Limpiar nombre
            btn.innerHTML = "¡TURNO CREADO!";
            
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = "GENERAR TURNO";
                folioText.innerText = "---";
            }, 3000);
        } else {
            alert("Error: " + data.error);
            btn.disabled = false;
            btn.innerHTML = "GENERAR TURNO";
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("Error de conexión con el servidor.");
        btn.disabled = false;
        btn.innerHTML = "GENERAR TURNO";
    });
}