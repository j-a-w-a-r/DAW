# TecnoAsistencia — Presupuesto de servicios informáticos

Aplicación web desarrollada como parte de una práctica de la asignatura **Desarrollo Web en Entorno Servidor (DWES)**, del ciclo formativo de Desarrollo de Aplicaciones Web (DAW).

El proyecto consiste en una página web para una empresa ficticia de soporte técnico informático, **TecnoAsistencia**, que permite consultar su catálogo de servicios y solicitar un presupuesto orientativo a partir de las necesidades del cliente.

## Funcionalidades

- Consulta de un catálogo de cinco servicios informáticos.
- Formulario para solicitar un presupuesto.
- Recogida de los datos del cliente.
- Selección del servicio y número de equipos.
- Elección entre prioridad normal y urgente.
- Campo opcional para observaciones.
- Validación de los datos enviados al servidor.
- Cálculo automático del presupuesto según los servicios seleccionados.

## Criterios de cálculo

El presupuesto se calcula aplicando las siguientes condiciones:

- El importe inicial depende del precio unitario del servicio y del número de equipos.
- Se aplica un descuento del 10 % cuando se solicitan servicios para cinco o más equipos.
- La prioridad urgente supone un suplemento de 20 €.
- Se aplica un IVA del 21 % sobre la base imponible.

## Tecnologías

- **HTML5:** estructura y contenido de la página.
- **CSS3:** diseño visual y adaptación a diferentes dispositivos.
- **PHP:** procesamiento del formulario, validación de datos y cálculo del presupuesto.

## Objetivo académico

Aplicar los conocimientos adquiridos en la asignatura de Desarrollo Web en Entorno Servidor, trabajando especialmente con:

- Arrays asociativos.
- Funciones propias.
- Estructuras de control.
- Procesamiento de formularios mediante el método POST.
- Validación de datos en el servidor.
- Generación dinámica de contenido HTML mediante PHP.

## Estado del proyecto

🚧 En desarrollo.

Proyecto académico sin conexión a bases de datos ni almacenamiento persistente de solicitudes.