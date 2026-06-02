// ── Calcula la fecha sumando X semanas a la fecha de hoy ──────────────────────
function calcularFecha() {
    let semanas = parseInt(document.getElementById("cadaXsemanas").value);
    let input   = document.getElementById("fechaCalculada");
    if (!semanas || semanas < 1) {
        input.value = "--/--/----";
        return;
    }
    let hoy = new Date();
    hoy.setDate(hoy.getDate() + semanas * 7);
    let dia = String(hoy.getDate()).padStart(2, "0");
    let mes = String(hoy.getMonth() + 1).padStart(2, "0");
    let año = hoy.getFullYear();
    input.value = dia + "/" + mes + "/" + año;
}
// ── Al cambiar la máquina seleccionada, carga sus semanas y recalcula ─────────
function cambiarMaquina() {
    let selector = document.getElementById("idMaquinaProgramar");
    let opcionSeleccionada = selector.options[selector.selectedIndex];
    let semanas = opcionSeleccionada.getAttribute("data-semanas");
    if (semanas) {
        document.getElementById("cadaXsemanas").value = semanas;
        calcularFecha();
    }
}

function asignarEventos() {
    document.getElementById("idMaquinaProgramar").addEventListener("change", cambiarMaquina);
    document.getElementById("cadaXsemanas").addEventListener("input", calcularFecha);
}

window.onload = function() {
    asignarEventos();
};