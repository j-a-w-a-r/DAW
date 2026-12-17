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

// Permite que el navegador renderice la ventana emergente antes de mostrar los prompts.
setTimeout(() => {

    // Escribe el encabezado en la ventana principal.
    document.body.innerHTML = "<h1>Ventana Principal</h1><hr />";

    // Solicita los datos personales.
    let nombre = prompt("Introduzca su nombre (sin apellidos):");
    let dia = parseInt(prompt("Introduzca el día de nacimiento:"));
    let mes = parseInt(prompt("Introduzca el mes de nacimiento:"));
    let anio = parseInt(prompt("Introduzca el año de nacimiento:"));

    // Guarda y recupera el número de visitas mediante una cookie.
    let visitas = 1;

    let cookieVisitas = document.cookie
        .split("; ")
        .find(cookie => cookie.startsWith("visitas="));

    if (cookieVisitas) {
        visitas = parseInt(cookieVisitas.split("=")[1]) + 1;
    }

    // Guarda el número de visitas durante 7 días.
    document.cookie = "visitas=" + visitas + "; max-age=" + (7 * 24 * 60 * 60) + "; path=/; SameSite=Lax";

    // Recupera el valor guardado en la cookie.
    let visitasGuardadas = document.cookie
        .split("; ")
        .find(cookie => cookie.startsWith("visitas="));

    let numeroVisitas = visitasGuardadas ? visitasGuardadas.split("=")[1] : "No disponible";

    // Calcula la longitud y las posiciones de la letra A.
    let longitudNombre = nombre.length;
    let primeraA = nombre.toUpperCase().indexOf("A") + 1;
    let ultimaA = nombre.toUpperCase().lastIndexOf("A") + 1;

    // Obtiene el nombre sin sus tres primeras letras y en mayúsculas.
    let nombreSinTres = nombre.substring(3);
    let nombreMayusculas = nombre.toUpperCase();

    // Calcula la edad.
    let fechaActual = new Date();
    let fechaNacimiento = new Date(anio, mes - 1, dia);
    let edad = fechaActual.getFullYear() - anio;

    if (
        fechaActual.getMonth() < fechaNacimiento.getMonth() ||
        (fechaActual.getMonth() === fechaNacimiento.getMonth() &&
            fechaActual.getDate() < fechaNacimiento.getDate())
    ) {
        edad--;
    }

    // Obtiene el día de la semana en que nació.
    let diasSemana = [
        "domingo", "lunes", "martes", "miércoles",
        "jueves", "viernes", "sábado"
    ];

    let diaSemana = diasSemana[fechaNacimiento.getDay()];

    // Realiza los cálculos matemáticos.
    let seno45 = Math.sin(45 * Math.PI / 180);
    let numeroMayor = Math.max(34, 67, 23, 75, 35, 99);
    let numeroAleatorio = Math.floor(Math.random() * 100) + 1;

    // Muestra los resultados en la ventana principal.
    document.body.insertAdjacentHTML("beforeend", "<p>Buenos días " + nombre + "</p>");

    document.body.insertAdjacentHTML("beforeend", "<p>Esta es tu visita número: " + numeroVisitas + "</p>");

    document.body.insertAdjacentHTML("beforeend", "<p>Tu nombre tiene " + longitudNombre + " caracteres, incluidos espacios.</p>");

    document.body.insertAdjacentHTML("beforeend", "<p>La primera letra A de tu nombre está en la posición: " + (primeraA === 0 ? "No existe" : primeraA) + "</p>");

    document.body.insertAdjacentHTML("beforeend", "<p>La última letra A de tu nombre está en la posición: " + (ultimaA === 0 ? "No existe" : ultimaA) + "</p>");

    document.body.insertAdjacentHTML("beforeend", "<p>Tu nombre menos las 3 primeras letras es: " + nombreSinTres + "</p>");

    document.body.insertAdjacentHTML("beforeend", "<p>Tu nombre todo en mayúsculas es: " + nombreMayusculas + "</p>");

    document.body.insertAdjacentHTML("beforeend", "<p>Tu edad es: " + edad + " años.</p>");

    document.body.insertAdjacentHTML("beforeend", "<p>Naciste un feliz " + diaSemana + " " + dia + " del año " + anio + ".</p>");

    document.body.insertAdjacentHTML("beforeend", "<p>El seno de 45 grados es: " + seno45 + "</p>");

    document.body.insertAdjacentHTML("beforeend", "<p>El número mayor de (34,67,23,75,35,99) es: " + numeroMayor + "</p>");

    document.body.insertAdjacentHTML("beforeend", "<p>Ejemplo de número del 1 al 100 sin decimales al azar: " + numeroAleatorio + "</p>");

}, 0);