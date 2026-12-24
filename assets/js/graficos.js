/* =====================================================================
   Descarga individual de gráficos (PNG)
   Pone un botón de descarga en la esquina de cada tarjeta de gráfico.
   Uso: incluir este archivo después de Chart.js y de crear los gráficos.
   ===================================================================== */

function descargarGrafico(idCanvas, nombreArchivo) {
    const canvas = document.getElementById(idCanvas);
    if (!canvas) return;

    // Fondo blanco (si no, el PNG sale transparente y se ve raro en Word)
    const temp = document.createElement('canvas');
    temp.width  = canvas.width;
    temp.height = canvas.height;
    const ctx = temp.getContext('2d');
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, temp.width, temp.height);
    ctx.drawImage(canvas, 0, 0);

    const a = document.createElement('a');
    a.href = temp.toDataURL('image/png', 1.0);
    a.download = (nombreArchivo || idCanvas) + '.png';
    a.click();
}

/* Agrega automáticamente el botón de descarga a cada tarjeta que
   tenga un <canvas>. El nombre del archivo sale del título de la tarjeta. */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.card').forEach(function (card) {
        const canvas = card.querySelector('canvas');
        if (!canvas) return;

        const titulo = card.querySelector('h2, h3');
        const nombre = titulo
            ? titulo.textContent.trim().toLowerCase()
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, '')
            : canvas.id;

        // El título y el botón van en la misma línea
        if (titulo) {
            const fila = document.createElement('div');
            fila.className = 'd-flex justify-content-between align-items-center mb-3';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-sm btn-light no-print';
            btn.title = 'Descargar este gráfico';
            btn.innerHTML = '<i class="bi bi-download"></i>';
            btn.onclick = function () { descargarGrafico(canvas.id, nombre); };

            titulo.parentNode.insertBefore(fila, titulo);
            titulo.classList.remove('mb-3');
            titulo.classList.add('mb-0');
            fila.appendChild(titulo);
            fila.appendChild(btn);
        }
    });
});
