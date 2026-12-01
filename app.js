// ---------- Si el navegador restaura la página con "Atrás", recargarla ----------
// Así el servidor vuelve a comprobar la sesión (si ya se cerró, manda al login).
window.addEventListener('pageshow', function (ev) {
    if (ev.persisted) window.location.reload();
});

// =========================================
//  JavaScript general - EduPlus Academia
// =========================================

// ---------- EXAMEN: una pregunta a la vez con barra de progreso ----------
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('formExamen');
    if (!form) return;

    var preguntas   = form.querySelectorAll('.pregunta');
    var total       = preguntas.length;
    var actual      = 0;
    var btnAnterior = document.getElementById('btnAnterior');
    var btnSiguiente = document.getElementById('btnSiguiente');
    var btnFinalizar = document.getElementById('btnFinalizar');
    var botonesNav  = document.querySelectorAll('#navegador button');

    function respondida(i) {
        return preguntas[i].querySelector('input:checked') !== null;
    }

    function contarRespondidas() {
        var n = 0;
        for (var i = 0; i < total; i++) if (respondida(i)) n++;
        return n;
    }

    function mostrar(i) {
        preguntas[actual].classList.remove('visible');
        actual = i;
        preguntas[actual].classList.add('visible');
        actualizar();
    }

    function actualizar() {
        var resp = contarRespondidas();
        document.getElementById('textoPregunta').textContent = 'Pregunta ' + (actual + 1) + ' de ' + total;
        document.getElementById('textoRespondidas').textContent = resp + ' de ' + total + ' respondidas';
        document.getElementById('barraExamen').style.width = Math.round(resp / total * 100) + '%';

        btnAnterior.disabled = actual === 0;
        if (actual === total - 1) {
            btnSiguiente.classList.add('d-none');
            btnFinalizar.classList.remove('d-none');
        } else {
            btnSiguiente.classList.remove('d-none');
            btnFinalizar.classList.add('d-none');
        }

        // Colores del navegador de preguntas
        botonesNav.forEach(function (b, i) {
            b.className = 'btn btn-sm ' + (i === actual ? 'btn-primary' : (respondida(i) ? 'btn-success' : 'btn-outline-secondary'));
        });
    }

    btnAnterior.addEventListener('click', function () { if (actual > 0) mostrar(actual - 1); });
    btnSiguiente.addEventListener('click', function () { if (actual < total - 1) mostrar(actual + 1); });
    botonesNav.forEach(function (b) {
        b.addEventListener('click', function () { mostrar(parseInt(b.dataset.ir)); });
    });

    // Marcar visualmente la opción elegida
    form.querySelectorAll('.opcion input').forEach(function (radio) {
        radio.addEventListener('change', function () {
            var grupo = radio.closest('.pregunta').querySelectorAll('.opcion');
            grupo.forEach(function (o) { o.classList.remove('marcada'); });
            radio.closest('.opcion').classList.add('marcada');
            actualizar();
        });
    });

    form.addEventListener('submit', function (ev) {
        var faltan = total - contarRespondidas();
        var msg = faltan > 0
            ? 'Te faltan ' + faltan + ' pregunta(s) por responder. ¿Deseas finalizar de todos modos?'
            : '¿Seguro que deseas finalizar el examen?';
        if (!confirm(msg)) ev.preventDefault();
    });

    actualizar();
});

// ---------- ADMIN: agregar lecciones y preguntas dinámicamente ----------
function agregarLeccion() {
    var plantilla = document.getElementById('plantillaLeccion');
    document.getElementById('contenedorLecciones').appendChild(plantilla.content.cloneNode(true));
    renumerar();
}

function agregarPregunta() {
    var plantilla = document.getElementById('plantillaPregunta');
    document.getElementById('contenedorPreguntas').appendChild(plantilla.content.cloneNode(true));
    renumerar();
}

function renumerar() {
    document.querySelectorAll('.bloque-leccion .numero-bloque').forEach(function (el, i) {
        el.textContent = 'Lección ' + (i + 1);
    });
    document.querySelectorAll('.bloque-pregunta .numero-bloque').forEach(function (el, i) {
        el.textContent = 'Pregunta ' + (i + 1);
    });
}
