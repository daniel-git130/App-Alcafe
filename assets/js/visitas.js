// ── Calcula la fecha sumando X semanas a la última visita de la máquina ───────
// Si la máquina no tiene visitas (sin data-base), se suma a la fecha de hoy
function calcularFecha() {
    let semanas  = parseInt(document.getElementById("cadaXsemanas").value);
    let input    = document.getElementById("fechaCalculada");
    let selector = document.getElementById("idMaquinaProgramar");

    if (!semanas || semanas < 1) {
        input.value = "--/--/----";
        return;
    }

    let base  = selector.options[selector.selectedIndex].getAttribute("data-base");
    let fecha = base ? new Date(base + "T00:00:00") : new Date();

    fecha.setDate(fecha.getDate() + semanas * 7);

    let dia = String(fecha.getDate()).padStart(2, "0");
    let mes = String(fecha.getMonth() + 1).padStart(2, "0");
    let año = fecha.getFullYear();
    input.value = dia + "/" + mes + "/" + año;
}

// ── Al cambiar la máquina seleccionada, carga sus semanas y recalcula ─────────
function cambiarMaquina() {
    let selector = document.getElementById("idMaquinaProgramar");
    let opcionSeleccionada = selector.options[selector.selectedIndex];
    let semanas = opcionSeleccionada.getAttribute("data-semanas");

    if (semanas) {
        document.getElementById("cadaXsemanas").value = semanas;
    } else {
        // Sin máquina seleccionada: vaciamos el campo
        document.getElementById("cadaXsemanas").value = "";
    }
    calcularFecha();
}

function asignarEventos() {
    document.getElementById("idMaquinaProgramar").addEventListener("change", cambiarMaquina);
    document.getElementById("cadaXsemanas").addEventListener("input", calcularFecha);
}

window.onload = function() {
    asignarEventos();

    // Si viene una máquina preseleccionada (tras registrar una visita), autocompletamos
    if (document.getElementById("idMaquinaProgramar").value !== "") {
        cambiarMaquina();
    }
};