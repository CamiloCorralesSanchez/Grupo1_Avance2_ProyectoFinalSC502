function exportarCSV() {
    const tabla = document.getElementById('tablaReporte');

    if (!tabla) {
        alert('No hay registros para exportar.');
        return;
    }

    const filas = tabla.querySelectorAll('tr');
    const contenido = [];

    filas.forEach(fila => {
        const columnas = fila.querySelectorAll('th, td');

        const datos = Array.from(columnas).map(columna => {
            let texto = columna.textContent.trim();

            if (/^[=+\-@\t\r]/.test(texto)) {
                texto = "'" + texto;
            }

            return '"' + texto.replace(/"/g, '""') + '"';
        });

        contenido.push(datos.join(';'));
    });

    const archivo = new Blob(
        ['\uFEFF' + contenido.join('\r\n')],
        { type: 'text/csv;charset=utf-8;' }
    );

    const enlace = document.createElement('a');
    const url = URL.createObjectURL(archivo);

    const tipo = new URLSearchParams(
        window.location.search
    ).get('tipo') || 'notas';

    enlace.href = url;
    enlace.download = 'reporte_' + tipo + '.csv';

    document.body.appendChild(enlace);
    enlace.click();
    enlace.remove();

    URL.revokeObjectURL(url);
}