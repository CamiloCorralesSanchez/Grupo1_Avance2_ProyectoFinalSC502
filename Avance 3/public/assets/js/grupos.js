const cotidiano = document.getElementById('cotidiano');
const tareas = document.getElementById('tareas');
const examenes = document.getElementById('examenes');

const totalPesos = document.getElementById('totalPesos');
const btnGuardar = document.getElementById('btnGuardar');
const formGrupo = document.getElementById('formGrupo');

function validarPesos() {

    const valores = [
        Number(cotidiano.value),
        Number(tareas.value),
        Number(examenes.value)
    ];

    const total = valores.reduce((suma, valor) => suma + valor, 0);

    const valido =
        cotidiano.value !== '' &&
        tareas.value !== '' &&
        examenes.value !== '' &&
        valores.every(valor => valor >= 0 && valor <= 100) &&
        Math.abs(total - 100) < 0.00001;

    totalPesos.textContent =
        'Total de porcentajes: ' + Number(total.toFixed(2)) + '%';

    if (valido) {

        totalPesos.style.color = 'green';
        btnGuardar.disabled = false;

    } else {

        totalPesos.style.color = 'red';
        btnGuardar.disabled = true;

    }

    return valido;
}

cotidiano.addEventListener('input', validarPesos);
tareas.addEventListener('input', validarPesos);
examenes.addEventListener('input', validarPesos);

formGrupo.addEventListener('submit', function(evento) {

    if (!validarPesos()) {
        evento.preventDefault();
        alert('Los porcentajes deben sumar 100%.');
    }

});

validarPesos();