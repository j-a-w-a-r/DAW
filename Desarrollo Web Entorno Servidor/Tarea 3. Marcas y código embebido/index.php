<?php

// Declaración del array multidimensional con los datos de cada servicio.

$servicios = [

    [
        "codigo" => "S01",
        "servicio" => "Diagnóstico y revisión.",
        "precioPorEquipo" => 25
    ],

    [
        "codigo" => "S02",
        "servicio" => "Instalación y configuración de software.",
        "precioPorEquipo" => 35
    ],

    [
        "codigo" => "S03",
        "servicio" => "Limpieza y optimización del equipo.",
        "precioPorEquipo" => 40
    ],

    [
        "codigo" => "S04",
        "servicio" => "Eliminación de malware.",
        "precioPorEquipo" => 50
    ],

    [
        "codigo" => "S05",
        "servicio" => "Copia de seguridad de datos.",
        "precioPorEquipo" => 45
    ]

];

// Definición de las funciones de cálculo para el presupuesto.

function calcularImporteInicial($precio, $equipos)
{

    return $precio * $equipos;
}

function calcularDescuento($importeInicial, $equipos)
{

    return ($equipos >= 5) ? $importeInicial * 0.10 : 0;
}

function calcularBaseImponible($importeInicial, $descuento, $suplemento)
{

    return $importeInicial - $descuento + $suplemento;
}

function calcularSuplemento($prioridad)
{

    return ($prioridad === "urgente") ? 20 : 0;
}

function calcularIVA($baseImponible)
{

    return $baseImponible * 0.21;
}

function calcularTotal($baseImponible, $iva)
{

    return $baseImponible + $iva;
}

// Comprobamos si el formulario se ha enviado.

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Declaración de variables de campos del formulario.

    $nombre = trim($_POST["nombre"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $codigoServicio = $_POST["servicio"] ?? "";
    $equipos = $_POST["equipos"] ?? "";
    $prioridad = $_POST["prioridad"] ?? "";
    $observaciones = trim($_POST["observaciones"] ?? "");

    // Array para almacenar los errores de validación.

    $errores = [];

    // Validaciones de nombre y email.

    if ($nombre === "") $errores[] = "El nombre del cliente es obligatorio.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "Introduce un correo electrónico válido.";

    // Validamos el servicio y recuperamos sus datos del catálogo.

    $servicioSeleccionado = null;

    foreach ($servicios as $servicio) {

        if ($servicio["codigo"] === $codigoServicio) {

            $servicioSeleccionado = $servicio;
            break;
        }
    }

    if ($servicioSeleccionado === null) {

        $errores[] = "Selecciona un servicio válido.";
    }

    // Validamos que el número de equipos sea un entero entre 1 y 10.

    if (filter_var($equipos, FILTER_VALIDATE_INT) === false || $equipos < 1 || $equipos > 10) {

        $errores[] = "El número de equipos debe ser entre 1 y 10.";
    }

    // Validamos que la prioridad sea normal o urgente.

    if ($prioridad !== "normal" && $prioridad !== "urgente") {

        $errores[] = "Selecciona una prioridad válida.";
    }

    // Comprobamos si no hay errores de validación.

    if (empty($errores)) {

        /* Llamada a las funciones para calcular:
         * importe, descuento, suplemento, base imponible, IVA y total.
         */

        $importeInicial = calcularImporteInicial($servicioSeleccionado["precioPorEquipo"], $equipos);
        $descuento = calcularDescuento($importeInicial, $equipos);
        $suplemento = calcularSuplemento($prioridad);
        $baseImponible = calcularBaseImponible($importeInicial, $descuento, $suplemento);
        $iva = calcularIVA($baseImponible);

        $total = calcularTotal($baseImponible, $iva);
    }
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Consulta los servicios informáticos de TecnoAsistencia y solicita un presupuesto orientativo.">
    <title>TecnoAsistencia | Servicios informáticos</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- CABECERA: identidad y eslogan de la empresa -->
    <header class="site-header">
        <div class="container header-content">
            <a class="brand" href="#inicio" aria-label="TecnoAsistencia, inicio">
                <span class="brand-mark" aria-hidden="true">TA</span>
                <span class="brand-name">Tecno<span>Asistencia</span></span>
            </a>
            <p class="header-tagline">Soluciones informáticas para tu tranquilidad</p>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main id="inicio" class="container main-content">

        <!-- PRESENTACIÓN -->
        <section class="intro" aria-labelledby="page-title">
            <p class="eyebrow">Soporte técnico profesional</p>
            <h1 id="page-title">Estamos aquí para ayudarte</h1>
            <p>Consulta nuestros servicios informáticos y solicita tu presupuesto de forma rápida y sencilla.</p>
        </section>

        <!-- CATÁLOGO DE SERVICIOS -->
        <section class="catalog-section panel" aria-labelledby="catalog-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Qué necesitas</p>
                    <h2 id="catalog-title">Nuestros servicios</h2>
                </div>
                <span class="section-note">Precios por equipo</span>
            </div>

            <div class="service-list">

                <!-- Servicios, generados dinámicamente en PHP-->

                <?php foreach ($servicios as $servicio): ?>

                    <article class="service-card">
                        <span class="service-code"><?= $servicio["codigo"] ?></span>
                        <div class="service-info">
                            <h3><?= $servicio["servicio"] ?></h3>
                            <p>Consulta las características de este servicio informático.</p>
                        </div>
                        <p class="service-price"><?= number_format($servicio["precioPorEquipo"], 2, ",", ".") ?> <span>€</span></p>
                    </article>

                <?php endforeach; ?>

            </div>
        </section>

        <!-- SOLICITUD Y RESULTADO DEL PRESUPUESTO -->
        <div class="request-layout">

            <!-- FORMULARIO DE SOLICITUD -->
            <section class="form-section panel" aria-labelledby="form-title">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">Cuéntanos qué necesitas</p>
                        <h2 id="form-title">Solicitar presupuesto</h2>
                    </div>
                </div>

                <!-- Los datos se enviarán mediante POST a este mismo archivo -->
                <!-- Forzamos que no se valide por html -->
                <form action="index.php" method="post" novalidate>
                    <div class="form-grid">

                        <!-- Datos del cliente -->
                        <div class="form-field">
                            <label for="nombre">Nombre del cliente <span class="required">*</span></label>
                            <input type="text" id="nombre" name="nombre" placeholder="Tu nombre y apellidos" required>
                        </div>

                        <div class="form-field">
                            <label for="email">Correo electrónico <span class="required">*</span></label>
                            <input type="email" id="email" name="email" placeholder="nombre@ejemplo.com" required>
                        </div>

                        <!-- Selección del servicio -->
                        <div class="form-field">
                            <label for="servicio">Servicio solicitado <span class="required">*</span></label>
                            <select id="servicio" name="servicio" required>
                                <option value="" selected disabled>Selecciona un servicio</option>

                                <?php foreach ($servicios as $servicio): ?>

                                    <option value="<?= $servicio["codigo"] ?>">
                                        <?= $servicio["codigo"] ?> - <?= $servicio["servicio"] ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </div>

                        <!-- Número de equipos -->
                        <div class="form-field">
                            <label for="equipos">Número de equipos <span class="required">*</span></label>
                            <input type="number" id="equipos" name="equipos" min="1" max="10" value="1" required>
                        </div>

                        <!-- Prioridad del servicio -->
                        <fieldset class="form-field priority-field">
                            <legend>Prioridad <span class="required">*</span></legend>
                            <div class="radio-options">
                                <label class="radio-option">
                                    <input type="radio" name="prioridad" value="normal" checked>
                                    <span>Normal</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="prioridad" value="urgente">
                                    <span>Urgente <small>+20,00 €</small></span>
                                </label>
                            </div>
                        </fieldset>

                        <!-- Observaciones opcionales -->
                        <div class="form-field full-width">
                            <label for="observaciones">Observaciones <span class="optional">(opcional)</span></label>
                            <textarea id="observaciones" name="observaciones" rows="4" placeholder="Cuéntanos cualquier detalle que debamos conocer..."></textarea>
                        </div>
                    </div>

                    <p class="form-help"><span class="required">*</span> Campos obligatorios.</p>
                    <button class="submit-button" type="submit">Solicitar presupuesto <span aria-hidden="true">→</span></button>
                </form>
            </section>

            <!-- ZONA DONDE SE MOSTRARÁ EL PRESUPUESTO GENERADO -->
            <aside class="budget-section panel" aria-labelledby="budget-title">
                <p class="eyebrow">Tu solicitud</p>
                <h2 id="budget-title">Presupuesto orientativo</h2>

                <!-- Mostramos el contenido correspondiente al estado del formulario. -->
                <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($errores)): ?>

                    <!-- Mostramos los errores de validación. -->
                    <div class="budget-placeholder" aria-live="polite">
                        <h3>No se ha podido generar el presupuesto</h3>

                        <?php foreach ($errores as $error): ?>
                            <p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
                        <?php endforeach; ?>
                    </div>

                <?php elseif ($_SERVER["REQUEST_METHOD"] === "POST" && empty($errores)): ?>

                    <!-- Mostramos el presupuesto cuando todos los datos son válidos. -->

                    <div class="budget-placeholder" aria-live="polite">

                        <h3>Presupuesto generado correctamente</h3>

                        <p>Cliente: <?= htmlspecialchars($nombre, ENT_QUOTES, "UTF-8") ?></p>
                        <p>Correo electrónico: <?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?></p>
                        <p>Servicio: <?= htmlspecialchars($servicioSeleccionado["servicio"], ENT_QUOTES, "UTF-8") ?></p>
                        <p>Precio por equipo: <?= number_format($servicioSeleccionado["precioPorEquipo"], 2, ",", ".") ?> €</p>
                        <p>Número de equipos: <?= $equipos ?></p>
                        <p>Prioridad: <?= htmlspecialchars($prioridad, ENT_QUOTES, "UTF-8") ?></p>

                        <hr>

                        <p>Importe inicial: <?= number_format($importeInicial, 2, ",", ".") ?> €</p>

                        <?php if ($descuento > 0): ?>
                            <p>Descuento (10 %): -<?= number_format($descuento, 2, ",", ".") ?> €</p>
                        <?php endif; ?>

                        <?php if ($suplemento > 0): ?>
                            <p>Suplemento por urgencia: +<?= number_format($suplemento, 2, ",", ".") ?> €</p>
                        <?php endif; ?>

                        <p>Base imponible: <?= number_format($baseImponible, 2, ",", ".") ?> €</p>
                        <p>IVA (21 %): <?= number_format($iva, 2, ",", ".") ?> €</p>

                        <h3>Total: <?= number_format($total, 2, ",", ".") ?> €</h3>

                    </div>

                <?php else: ?>

                    <!-- Contenido inicial antes de enviar el formulario. -->
                    <div class="budget-placeholder" aria-live="polite">
                        <span class="budget-icon" aria-hidden="true">€</span>
                        <p>El presupuesto aparecerá aquí.</p>
                        <span>Completa el formulario para calcular el importe de tu servicio.</span>
                    </div>

                <?php endif; ?>

                <!-- Aviso sobre el carácter orientativo del presupuesto -->
                <div class="budget-notice">
                    <span aria-hidden="true">ⓘ</span>
                    <p>El importe mostrado será orientativo y no vinculante. El presupuesto definitivo estará sujeto a la revisión del equipo.</p>
                </div>
            </aside>

        </div>
    </main>

    <!-- PIE DE PÁGINA -->
    <footer class="site-footer">
        <div class="container footer-content">
            <p><strong>TecnoAsistencia</strong> · Mantenimiento y soporte informático</p>
            <p>Desarrollado por <strong>BK Programación</strong></p>
        </div>
    </footer>

</body>

</html>