// Función que abre una nueva ventana y muestra información del navegador.
function abrirVentana() {

    // Abre una nueva ventana que no se podrá redimensionar.
    let nuevaVentana = window.open("", "", "resizable=no");

    // Comprueba si el navegador ha permitido abrir la ventana.
    if (nuevaVentana === null) {
        alert("No se ha podido abrir la nueva ventana.");
        return;
    }

    // Abre el documento de la nueva ventana para escribir en él.
    nuevaVentana.document.open();

    // Escribe el contenido HTML en la nueva ventana.
    nuevaVentana.document.write(`
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Ventana Nueva</title>
        </head>
        <body>
            <h3>Ésta es una Ventana Nueva</h3>

            <p>URL Completa: ${location.href}</p>

            <p>Protocolo utilizado: ${location.protocol}</p>

            <p>Nombre en código del navegador: ${navigator.appCodeName}</p>

            <!-- Iframe de 800 píxeles de ancho y 600 de alto. -->
            <iframe
                src="https://site.educa.madrid.org/ies.ignacioellacuria.alcorcon/"
                width="800"
                height="600">
            </iframe>
        </body>
        </html>
    `);

    // Cierra el documento para finalizar su escritura.
    nuevaVentana.document.close();
}

// Ejecuta la función para abrir la nueva ventana.
abrirVentana();