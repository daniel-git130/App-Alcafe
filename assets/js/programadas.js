// ── Muestra el panel de la semana pulsada y marca su pestaña como activa ──────
function mostrarSemana(numero) {
    let tabs = document.querySelectorAll(".semana-tab");
    let paneles = document.querySelectorAll(".semana-panel");

    for (let i = 0; i < tabs.length; i++) {
        tabs[i].classList.remove("activa");
    }
    for (let i = 0; i < paneles.length; i++) {
        paneles[i].classList.remove("activa");
    }

    document.querySelector(".semana-tab[data-semana='" + numero + "']").classList.add("activa");
    document.getElementById("semana-" + numero).classList.add("activa");
}

function asignarEventosSemanas() {
    let tabs = document.querySelectorAll(".semana-tab");
    for (let i = 0; i < tabs.length; i++) {
        tabs[i].addEventListener("click", function () {
            mostrarSemana(this.getAttribute("data-semana"));
        });
    }
}

document.addEventListener("DOMContentLoaded", asignarEventosSemanas);