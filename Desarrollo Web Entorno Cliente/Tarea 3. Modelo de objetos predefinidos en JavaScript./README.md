# Modelo de objetos predefinidos en JavaScript — Información del navegador y datos personales

Aplicación web desarrollada como parte de una práctica de la asignatura **Desarrollo Web en Entorno Cliente (DWEC)**, del ciclo formativo de Desarrollo de Aplicaciones Web (DAW).

El proyecto consiste en una página web que utiliza los objetos predefinidos de JavaScript para trabajar con información del navegador, abrir una nueva ventana y realizar diferentes operaciones con los datos introducidos por el usuario.

## Funcionalidades

- Apertura de una ventana emergente no redimensionable.
- Visualización de información del navegador:
  - URL completa.
  - Protocolo utilizado.
  - Nombre en código del navegador.
- Incorporación de un iframe de 800 × 600 píxeles con contenido del centro educativo.
- Solicitud de datos personales mediante cuadros de diálogo `prompt()`.
- Presentación de un saludo personalizado.
- Cálculo de la longitud del nombre y localización de la primera y última letra A.
- Obtención del nombre sin sus tres primeras letras y conversión a mayúsculas.
- Cálculo de la edad y del día de la semana de nacimiento.
- Realización de operaciones matemáticas mediante el objeto `Math`.
- Generación de un número aleatorio entre 1 y 100, sin decimales.
- Almacenamiento y recuperación del número de visitas mediante cookies.

## Funcionamiento

La aplicación se organiza en dos partes:

- **Ventana emergente:** se abre mediante `window.open()` y muestra información del navegador junto con el iframe solicitado.
- **Ventana principal:** solicita los datos al usuario, realiza los cálculos correspondientes y presenta los resultados en el documento HTML.

Para facilitar la visualización de la ventana emergente en Safari, se utiliza `setTimeout()` con un retardo antes de comenzar a mostrar los cuadros de diálogo.

## Tecnologías

- **HTML5:** estructura y contenido de la página.
- **CSS3:** presentación visual de la página.
- **JavaScript:** interacción con el usuario, manipulación del documento y operaciones con objetos predefinidos.

## Objetivo académico

Aplicar los conocimientos adquiridos sobre los objetos predefinidos de JavaScript y la interacción con el navegador, trabajando especialmente con:

- Objeto `window` y apertura de ventanas mediante `window.open()`.
- Objeto `document` y manipulación del contenido HTML.
- Objeto `navigator` para obtener información del navegador.
- Objeto `location` para consultar la dirección y el protocolo.
- Objeto `Date` para trabajar con fechas y calcular edades.
- Objeto `Math` para realizar operaciones matemáticas.
- Cuadros de diálogo `prompt()` y `alert()`.
- Cookies mediante `document.cookie` para almacenar y recuperar información.
- Temporizadores mediante `setTimeout()`.
- Integración de contenido externo mediante `iframe`.

## Estado del proyecto

✅ Finalizado.

Proyecto académico desarrollado con fines didácticos y sin conexión a bases de datos.