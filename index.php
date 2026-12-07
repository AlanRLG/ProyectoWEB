<?php
    require("inc/sesion.php");
    $titulo = "Inicio";
    $pagina = "inicio";
    $sin_encabezado = true;
    require("inc/encabezado.php");
?>

    <main class="container my-5">

        <section class="seccion-institucional text-center" aria-labelledby="titulo-bienvenida">
            <h2 id="titulo-bienvenida" class="mb-3">Bienvenidos a la tienda oficial del IPN</h2>
            <p class="lead mb-3">
                En esta tienda podrás comprar productos del Instituto Politécnico Nacional y de la
                Escuela Superior de Cómputo, como ropa, accesorios, papelería y coleccionables para
                presumir tu orgullo politécnico.
            </p>
            <p class="fst-italic fs-5 mb-4">“La Técnica al Servicio de la Patria”</p>
            <a href="catalogo.php" class="btn btn-guinda px-4">Explorar el catálogo</a>
        </section>


        <div id="carruselOfertas" class="carousel slide shadow rounded overflow-hidden" data-bs-ride="carousel">

            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carruselOfertas" data-bs-slide-to="0" class="active"
                    aria-current="true" aria-label="Oferta 1: Chamarra ESCOM"></button>
                <button type="button" data-bs-target="#carruselOfertas" data-bs-slide-to="1"
                    aria-label="Oferta 2: Sudadera ESCOM"></button>
                <button type="button" data-bs-target="#carruselOfertas" data-bs-slide-to="2"
                    aria-label="Oferta 3: Termo ESCOM"></button>
                <button type="button" data-bs-target="#carruselOfertas" data-bs-slide-to="3"
                    aria-label="Oferta 4: Peluche Burrita Blanca"></button>
            </div>

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="img/productos/oferta-1.jpg" class="d-block w-100" alt="Chamarra ESCOM">
                    <div class="carousel-caption">
                        <p class="etiqueta-oferta mb-2">Oferta de la semana</p>
                        <h3>Chamarra ESCOM</h3>
                        <p class="d-none d-sm-block mb-1">Chamarra institucional con logotipo bordado, tallas CH a XG.</p>
                        <p class="mb-0">
                            <span class="precio-anterior">$599.00</span>
                            <span class="precio-oferta">$499.00</span>
                        </p>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="img/productos/oferta-2.WEBP" class="d-block w-100" alt="Sudadera con Gorro ESCOM">
                    <div class="carousel-caption">
                        <p class="etiqueta-oferta mb-2">Oferta de la semana</p>
                        <h3>Sudadera con Gorro ESCOM</h3>
                        <p class="d-none d-sm-block mb-1">Tela afelpada con logotipo bordado al frente.</p>
                        <p class="mb-0">
                            <span class="precio-anterior">$399.00</span>
                            <span class="precio-oferta">$329.00</span>
                        </p>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="img/productos/oferta-3.WEBP" class="d-block w-100" alt="Termo ESCOM 600 ml">
                    <div class="carousel-caption">
                        <p class="etiqueta-oferta mb-2">Oferta de la semana</p>
                        <h3>Termo ESCOM 600 ml</h3>
                        <p class="d-none d-sm-block mb-1">Acero inoxidable de doble pared, 12 horas de temperatura.</p>
                        <p class="mb-0">
                            <span class="precio-anterior">$179.00</span>
                            <span class="precio-oferta">$149.00</span>
                        </p>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="img/productos/oferta-4.jpg" class="d-block w-100" alt="Peluche Burrita Blanca">
                    <div class="carousel-caption">
                        <p class="etiqueta-oferta mb-2">Oferta de la semana</p>
                        <h3>Peluche Burrita Blanca</h3>
                        <p class="d-none d-sm-block mb-1">La mascota del Politécnico en peluche de 30 cm.</p>
                        <p class="mb-0">
                            <span class="precio-anterior">$169.00</span>
                            <span class="precio-oferta">$139.00</span>
                        </p>
                    </div>
                </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carruselOfertas" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carruselOfertas" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>



        <section class="mt-5" aria-labelledby="titulo-institucional">
            <h2 id="titulo-institucional" class="mb-4">Conoce al Politécnico y a ESCOM</h2>

            <div class="row g-4">
                <div class="col-12 col-lg-6">
                    <article class="card tarjeta-informativa h-100">
                        <div class="card-body">
                            <img src="img/logos/logo_ipn.png" alt="Logo del Instituto Politécnico Nacional"
                                class="logo-institucional logo-sobre-guinda mb-3">
                            <h3 class="card-title">Instituto Politécnico Nacional</h3>
                            <p class="card-text">
                            Institución educativa del Estado creada para consolidar, a través de la educación, la Independencia Económica, Científica, Tecnológica, Cultural y Política para alcanzar el progreso social de la Nación, de acuerdo con los objetivos Históricos de la Revolución Mexicana, contenidos en la Constitución Política de los Estados Unidos Mexicanos.
                            </p><br>
                            <p class="card-text mb-0">
                                <strong>Misión</strong> Somos la institución de educación tecnológica de México, que genera talento profesional, de investigación e innovación para el desarrollo social, humanístico, sustentable, económico y tecnológico del país, con reconocimiento internacional, con base en el fomento de la cultura, la creatividad y emprendeduría en nuestros estudiantes, a través de la vinculación con los sectores productivo y social, con valores y principios institucionales.<br><br>
                                <strong>Visión</strong> En el 2036 seremos la institución de educación tecnológica de calidad, con enfoque de sustentabilidad, sentido de identidad y reconocimiento Internacional, posicionándonos entre las mejores universidades del mundo, a través de la colaboración internacional con las mejores escuelas y centros de investigación, convirtiéndonos en líder por las contribuciones a la ciencia y tecnología, con impacto y sentido de responsabilidad social, respetando la diversidad y equidad de género.
                            </p>
                        </div>
                    </article>
                </div>

                <div class="col-12 col-lg-6">
                    <article class="card tarjeta-informativa h-100">
                        <div class="card-body">
                            <img src="img/logos/logo_escom.png" alt="Logo de la Escuela Superior de Cómputo"
                                class="logo-institucional mb-3">
                            <h3 class="card-title">Escuela Superior de Cómputo (ESCOM)</h3>
                            <p class="card-text">
                                Escuela del IPN dedicada a formar profesionales en cómputo e inteligencia artificial.
                            </p>
                            <ul class="mb-2">
                                <li>Ingeniería en Sistemas Computacionales</li>
                                <li>Ingeniería en Inteligencia Artificial</li>
                                <li>Licenciatura en Ciencia de Datos</li>
                            </ul>
                            <p class="card-text mb-0">
                                También ofrece posgrados en sistemas computacionales móviles e inteligencia artificial y
                                ciencia de datos.<br><br>
                            <strong>Misión</strong> La Escuela Superior de Cómputo es una Unidad Académica líder en la formación de profesionales integrales en las áreas de Sistemas Computacionales, Inteligencia Artificial y Ciencia de Datos, con amplio sentido social, contribuyendo al desarrollo tecnológico, científico y económico del país, coadyuvando a la sustentabilidad y observando estándares internacionales de calidad educativa.<br><br>
                            <strong>Visión</strong> La Escuela Superior de Cómputo será líder en Latinoamérica en la formación integral de profesionales en el área de la computación, con estándares internacionales de calidad educativa, promoviendo la responsabilidad en sus alumnos para con su entorno, el sentido social y el respeto a la pluralidad. Propiciando la innovación    y el emprendimiento para contribuir al desarrollo económico y tecnológico del país.
                            </p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

    </main>

<?php require("inc/pie.php"); ?>
