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

                <!-- Servicio S01 -->
                <article class="service-card">
                    <span class="service-code">S01</span>
                    <div class="service-info">
                        <h3>Diagnóstico y revisión</h3>
                        <p>Evaluación del estado del equipo y detección de posibles problemas.</p>
                    </div>
                    <p class="service-price">25,00 <span>€</span></p>
                </article>

                <!-- Servicio S02 -->
                <article class="service-card">
                    <span class="service-code">S02</span>
                    <div class="service-info">
                        <h3>Instalación y configuración de software</h3>
                        <p>Instalación y puesta a punto de programas y aplicaciones.</p>
                    </div>
                    <p class="service-price">35,00 <span>€</span></p>
                </article>

                <!-- Servicio S03 -->
                <article class="service-card">
                    <span class="service-code">S03</span>
                    <div class="service-info">
                        <h3>Limpieza y optimización del equipo</h3>
                        <p>Mejora del rendimiento y mantenimiento del sistema.</p>
                    </div>
                    <p class="service-price">40,00 <span>€</span></p>
                </article>

                <!-- Servicio S04 -->
                <article class="service-card">
                    <span class="service-code">S04</span>
                    <div class="service-info">
                        <h3>Eliminación de malware</h3>
                        <p>Detección y eliminación de software malicioso.</p>
                    </div>
                    <p class="service-price">50,00 <span>€</span></p>
                </article>

                <!-- Servicio S05 -->
                <article class="service-card">
                    <span class="service-code">S05</span>
                    <div class="service-info">
                        <h3>Copia de seguridad de datos</h3>
                        <p>Protección de tus archivos mediante una copia de seguridad.</p>
                    </div>
                    <p class="service-price">45,00 <span>€</span></p>
                </article>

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
                <form action="index.php" method="post">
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
                                <option value="S01">S01 · Diagnóstico y revisión</option>
                                <option value="S02">S02 · Instalación y configuración de software</option>
                                <option value="S03">S03 · Limpieza y optimización del equipo</option>
                                <option value="S04">S04 · Eliminación de malware</option>
                                <option value="S05">S05 · Copia de seguridad de datos</option>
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

                <!-- Contenido provisional que posteriormente sustituirá PHP -->
                <div class="budget-placeholder" aria-live="polite">
                    <span class="budget-icon" aria-hidden="true">€</span>
                    <p>El presupuesto aparecerá aquí.</p>
                    <span>Completa el formulario para calcular el importe de tu servicio.</span>
                </div>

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