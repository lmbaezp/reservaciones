<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg"
    data-sidebar-image="none">

<head>
    <meta charset="utf-8" />
    <title>AF - Reservas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/logo-AF.png') }}">
    <!--Swiper slider css-->
    <link href="{{ asset('assets/libs/swiper/swiper-bundle.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Layout config Js -->
    <script src="{{ asset('assets/js/layout.js') }}"></script>
    <!-- Bootstrap Css -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{ asset('assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css">
</head>

<body data-bs-spy="scroll" data-bs-target="#navbar-example">

    <!-- Begin page -->
    <div class="layout-wrapper landing">
        <nav class="navbar navbar-expand-lg navbar-landing fixed-top" id="navbar">
            <div class="container">
                <a class="navbar-brand" href="index.html">
                    <img src="{{ asset('assets/images/logo-AF.png') }}" class="card-logo card-logo-dark" alt="logo dark"
                        height="50">
                    <img src="{{ asset('assets/images/logo-AF.png') }}" class="card-logo card-logo-light"
                        alt="logo light" height="50">
                </a>
                <button class="navbar-toggler py-0 fs-20 text-body" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <i class="mdi mdi-menu"></i>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mx-auto mt-2 mt-lg-0" id="navbar-example">
                        <li class="nav-item">
                            <a class="nav-link active" href="#hero">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#about-us">Nosotros</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#products">Espacios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#faq">FAQ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#how-works">¿Cómo funciona?</a>
                        </li>
                    </ul>

                    <div class="">
                        @if (Route::has('login'))
                            @auth
                                @if (Auth::user()->rol_id === 1)
                                    <a href="{{ url('/reservations/dashboard') }}"
                                        class="btn btn-primary">
                                        Dashboard
                                    </a>
                                @elseif (Auth::user()->rol_id === 2)
                                    <a href="{{ url('/consultant/dashboard') }}"
                                        class="btn btn-primary">
                                        Dashboard
                                    </a>
                                @else
                                    <a href="{{ url('/client/dashboard') }}"
                                        class="btn btn-primary">
                                        Dashboard
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                    class="btn btn-link fw-medium text-decoration-none text-dark">Acceder</a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-primary">Registrate</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>

            </div>
        </nav>
        <!-- end navbar -->

        <!-- start hero section -->
        <section class="section pb-0 hero-section" id="hero">
            <div class="bg-overlay bg-overlay-pattern"></div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-sm-10">
                        <div class="text-center mt-lg-5 pt-5">
                            <h1 class="display-6 fw-semibold mb-3 lh-base">BIENVENID@ AL SISTEMA DE RESERVAS DE LA <span
                                    class="text-danger">ALIANZA FRANCESA</span></h1>
                            <p class="lead text-muted lh-base">Por medio de esta plataforma puedes reservar el espacio
                                de <i>Micro-Folie</i> y <i>Consola de DJ</i> a un costo accesible por hora.</p>
                            <p>¡Regístrate y agenda tu espacio!</p>
                        </div>

                        <div class="mt-4 mt-sm-5 pt-sm-5 mb-sm-n5 demo-carousel">
                            <div class="card-body">
                                <div id="calendar"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
            <div class="position-absolute start-0 end-0 bottom-0 hero-shape-svg">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                    viewBox="0 0 1440 120">
                    <g mask="url(&quot;#SvgjsMask1003&quot;)" fill="none">
                        <path d="M 0,118 C 288,98.6 1152,40.4 1440,21L1440 140L0 140z">
                        </path>
                    </g>
                </svg>
            </div>
            <!-- end shape -->
        </section>
        <!-- end hero section -->

        <!-- ACA TERMINA EL CODIGO -->

        <!-- start about us -->
        <section class="section" id="about-us">
            <div class="container">
                <div class="row align-items-center mt-5 pt-lg-5 gy-4">
                    <div class="col-lg-6 col-sm-7 col-10 mx-auto">
                        <div>
                            <div id="carouselBanner" class="carousel slide carousel-dark">
                                <div class="carousel-indicators">
                                    <button type="button" data-bs-target="#carouselBanner" data-bs-slide-to="0"
                                        class="active" aria-current="true" aria-label="Slide 1"></button>
                                    <button type="button" data-bs-target="#carouselBanner" data-bs-slide-to="1"
                                        aria-label="Slide 2"></button>
                                    <button type="button" data-bs-target="#carouselBanner" data-bs-slide-to="2"
                                        aria-label="Slide 3"></button>
                                    <button type="button" data-bs-target="#carouselBanner" data-bs-slide-to="3"
                                        aria-label="Slide 4"></button>
                                </div>
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="{{ asset('assets/images/sede-centro-fachada-1.jpg') }}"
                                            class="d-block w-100 opacity-75" alt="Sede centro">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h3 class="text-dark fw-bold">¡Y mucho más!</h3>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="{{ asset('assets/images/banner_cultura_francesa.jpg') }}"
                                            class="d-block w-100 opacity-75" alt="Actividad teatral">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h3 class="text-white fw-bold">Actividades culturales</h3>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="{{ asset('assets/images/icon-aados-01.jpg') }}"
                                            class="d-block w-100 opacity-75" alt="Jovenes estudiando">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h3 class="text-dark fw-bold">Cursos y certificaciones de la lengua
                                                francesa</h3>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="{{ asset('assets/images/talleres-home.jpg') }}"
                                            class="d-block w-100 opacity-75" alt="Jovenes estudiando">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h3 class="text-dark fw-bold">Talleres</h3>
                                        </div>
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselBanner"
                                    data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselBanner"
                                    data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="text-muted ps-lg-5">
                            <h5 class="fs-12 text-uppercase text-danger">¿Quiénes somos?</h5>
                            <h4 class="mb-3">La Alianza Francesa de Bogotá es una entidad sin ánimo de lucro</h4>
                            <p class="">Fundada en 1944 forma parte de las Alianzas más activas de la red
                                mundial.
                            <p>
                            <p class="">La Alianza Francesa de Bogotá cuenta con 3 sedes dentro de la ciudad, con
                                el fin de brindar mayor bienestar tanto a nuestros estudiantes como al público en
                                general que desee iniciar a aprender francés y a conocer la cultura Francófona.</p>

                            <a href="https://bogota.alianzafrancesa.edu.co/" target="_blank"
                                class="btn btn-danger">Saber más</a>

                        </div>
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </section>
        <!-- end about us -->

        <!-- start cta -->
        <section class="py-5 bg-primary position-relative">
            <div class="bg-overlay bg-overlay-pattern opacity-50"></div>
            <div class="container">
                <div class="row align-items-center gy-4">
                    <div class="col-sm">
                        <div>
                            <h4 class="text-white mb-0 fw-semibold">Estoy interesad@ en agendar mi espacio</h4>
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-sm-auto">
                        <div>
                            <a href="{{ route('login') }}" class="btn bg-gradient btn-danger"><i
                                    class="ri-calendar-check-fill align-middle me-1"></i>Reservar</a>
                        </div>
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </section>
        <!-- end cta -->

        <!-- start products -->
        <section class="section bg-light" id="products">
            <div class="bg-overlay bg-overlay-pattern"></div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="text-center mb-5">
                            <h3 class="mb-3 fw-semibold">Conoce sobre nuestros espacios</h3>
                        </div>
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->

                <div class="row gy-4">
                    <div class="col-lg-6">
                        <div class="card plan-box mb-0">
                            <div class="card-body p-4 m-2">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fw-semibold text-danger">Micro-Folie</h5>
                                        <p class="text-muted mb-0 fst-italic">Experiencias a otro nivel</p>
                                        <div class="container mt-4">
                                            <img src="assets/images/img-micro-folie-02-2.png" class="img-thumbnail"
                                                alt="Espacio de consola de DJ">
                                        </div>
                                    </div>
                                </div>
                                <div class="py-4 text-center">
                                    <h1 class="month"><sup><small>USD$</small></sup><span
                                            class="ff-secondary fw-bold">10</span> <span
                                            class="fs-13 text-muted">/Hora</span></h1>
                                </div>

                                <div>
                                    <p>MicroFolie es un museo digital que te permite descubrir, a través de la gran
                                        pantalla y las tablets que le acompañan, más de 1.000 obras y contenidos
                                        audiovisuales como: pinturas, esculturas, conciertos, óperas, muestras de danza,
                                        piezas de arte moderno y mucho más</p>
                                    <div class="mt-4">
                                        <a href="https://bogota.alianzafrancesa.edu.co/micro-folie/#/" target="_blank"
                                            class="btn btn-soft-success w-100">Saber más</a>
                                    </div>
                                    <div class="mt-4">
                                        <a href="{{ route('login') }}" class="btn btn-soft-danger w-100">Reservar</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end col-->
                    <div class="col-lg-6">
                        <div class="card plan-box mb-0">
                            <div class="card-body p-4 m-2">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fw-semibold text-danger">Consola DJ</h5>
                                        <p class="text-muted mb-0 fst-italic">Un espacio para desarrollar el talento
                                        </p>
                                        <div class="container mt-4">
                                            <img src="assets/images/consola-dj.png" class="img-thumbnail"
                                                alt="Espacio de consola de DJ">
                                        </div>
                                    </div>
                                </div>
                                <div class="py-4 text-center">
                                    <h1 class="month"><sup><small>USD$</small></sup><span
                                            class="ff-secondary fw-bold">10</span> <span
                                            class="fs-13 text-muted">/Hora</span></h1>
                                </div>

                                <div>
                                    <p>Un espacio moderno y creativo equipado con tecnología profesional, ideal para que
                                        explores el mundo del DJ. Aquí puedes aprender, practicar y crear mezclas,
                                        ritmos y sonidos, dando vida a tu estilo y descubriendo nuevas formas de
                                        expresión musical. Todo al alcance de tus manos</p>
                                    <div class="mt-4">
                                        <a href="https://www.instagram.com/sonicas_dj/" target="_blank"
                                            class="btn btn-soft-success w-100">Saber más</a>
                                    </div>
                                    <div class="mt-4">
                                        <a href="{{ route('login') }}" class="btn btn-soft-danger w-100">Reservar</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->
            </div>
            <!-- end container -->
        </section>
        <!-- end products -->

        <!-- start faqs -->
        <section class="section" id="faq">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="d-flex-column align-items-center mb-2">
                            <div class="d-flex justify-content-center align-content-center">
                                <i class="ri-question-line fs-24 align-middle text-success me-1"></i>
                                <h3 class="my-auto fw-semibold">Preguntas frecuentes</h3>
                            </div>
                            <p class="text-muted text-center mb-0 ff-secondary">Si no encuentras la respuesta a tu
                                pregunta aquí no dudes en contactarnos</p>
                            <p class="text-muted text-center mb-5 ff-secondary">¡Te contestaremos lo más pronto
                                posible!</p>
                        </div>
                    </div>
                </div>
                <!-- end row -->

                <div class="row g-lg-5 g-4">
                    <div class="accordion custom-accordionwithicon custom-accordion-border accordion-border-box"
                        id="genques-accordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="genques-headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#genques-collapseOne" aria-expanded="true"
                                    aria-controls="genques-collapseOne">
                                    ¿Cuánto cuesta el servicio?
                                </button>
                            </h2>
                            <div id="genques-collapseOne" class="accordion-collapse collapse show"
                                aria-labelledby="genques-headingOne" data-bs-parent="#genques-accordion">
                                <div class="accordion-body ff-secondary">
                                    El valor es de 10 USD por hora, tanto para el Micro-Folie como para la consola de
                                    DJ.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="genques-headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#genques-collapseTwo" aria-expanded="false"
                                    aria-controls="genques-collapseTwo">
                                    ¿En qué horarios puedo reservar?
                                </button>
                            </h2>
                            <div id="genques-collapseTwo" class="accordion-collapse collapse"
                                aria-labelledby="genques-headingTwo" data-bs-parent="#genques-accordion">
                                <div class="accordion-body ff-secondary">
                                    Atendemos de 8:00 a.m. a 6:00 p.m., de lunes a sábado.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="genques-headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#genques-collapseThree" aria-expanded="false"
                                    aria-controls="genques-collapseThree">
                                    ¿Cómo puedo hacer una reserva?
                                </button>
                            </h2>
                            <div id="genques-collapseThree" class="accordion-collapse collapse"
                                aria-labelledby="genques-headingThree" data-bs-parent="#genques-accordion">
                                <div class="accordion-body ff-secondary">
                                    Puedes hacer tu reserva fácilmente a través de nuestra plataforma, o puedes
                                    contactarnos vía WhatsApp.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="genques-headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#genques-collapseFour" aria-expanded="false"
                                    aria-controls="genques-collapseFour">
                                    ¿Cuáles son los medios de pago disponibles?
                                </button>
                            </h2>
                            <div id="genques-collapseFour" class="accordion-collapse collapse"
                                aria-labelledby="genques-headingFour" data-bs-parent="#genques-accordion">
                                <div class="accordion-body ff-secondary">
                                    Actualmente solo contamos con Paypal como medio de pago. Esperamos prontamente
                                    ampliar las opciones.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="genques-headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#genques-collapseFive" aria-expanded="false"
                                    aria-controls="genques-collapseFive">
                                    ¿Qué es el Micro-Folie?
                                </button>
                            </h2>
                            <div id="genques-collapseFive" class="accordion-collapse collapse"
                                aria-labelledby="genques-headingFive" data-bs-parent="#genques-accordion">
                                <div class="accordion-body ff-secondary">
                                    Es un espacio cultural con un museo digital donde puedes descubrir obras de arte,
                                    música, danza y mucho más, a través de pantallas interactivas.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="genques-headingSix">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#genques-collapseSix" aria-expanded="false"
                                    aria-controls="genques-collapseSix">
                                    ¿Qué incluye el espacio de consola de DJ?
                                </button>
                            </h2>
                            <div id="genques-collapseSix" class="accordion-collapse collapse"
                                aria-labelledby="genques-headingSix" data-bs-parent="#genques-accordion">
                                <div class="accordion-body ff-secondary">
                                    Un área equipada con tecnología profesional para que practiques, crees y explores el
                                    mundo de la música como DJ.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="genques-headingSeven">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#genques-collapseSeven" aria-expanded="false"
                                    aria-controls="genques-collapseSeven">
                                    ¿Puedo reservar más de una hora?
                                </button>
                            </h2>
                            <div id="genques-collapseSeven" class="accordion-collapse collapse"
                                aria-labelledby="genques-headingSeven" data-bs-parent="#genques-accordion">
                                <div class="accordion-body ff-secondary">
                                    Sí, puedes reservar varias horas seguidas, según la disponibilidad del espacio.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="genques-headingEight">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#genques-collapseEight" aria-expanded="false"
                                    aria-controls="genques-collapseEight">
                                    ¿Puedo cancelar o modificar mi reserva?
                                </button>
                            </h2>
                            <div id="genques-collapseEight" class="accordion-collapse collapse"
                                aria-labelledby="genques-headingEight" data-bs-parent="#genques-accordion">
                                <div class="accordion-body ff-secondary">
                                    Sí, puedes hacerlo con al menos 24 horas de anticipación, a través de nuestra
                                    plataforma de reservas o comunicándote por WhatsApp.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="genques-headingNine">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#genques-collapseNine" aria-expanded="false"
                                    aria-controls="genques-collapseNine">
                                    ¿Debo tener experiencia previa para usar la consola de DJ?
                                </button>
                            </h2>
                            <div id="genques-collapseNine" class="accordion-collapse collapse"
                                aria-labelledby="genques-headingNine" data-bs-parent="#genques-accordion">
                                <div class="accordion-body ff-secondary">
                                    No es obligatorio, el espacio está abierto tanto para principiantes como para
                                    personas con experiencia.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="genques-headingTen">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#genques-collapseTen" aria-expanded="false"
                                    aria-controls="genques-collapseTen">
                                    ¿El espacio es para uso individual o grupal?
                                </button>
                            </h2>
                            <div id="genques-collapseTen" class="accordion-collapse collapse"
                                aria-labelledby="genques-headingTen" data-bs-parent="#genques-accordion">
                                <div class="accordion-body ff-secondary">
                                    No es obligatorio, el espacio está abierto tanto para principiantes como para
                                    personas con experiencia.
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end accordion-->
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </section>
        <!-- end faqs -->

        <!-- start work process -->
        <section class="section bg-primary" id="how-works">
            <div class="bg-overlay bg-overlay-pattern opacity-25 "></div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="text-center mb-5">
                            <h3 class="mb-3 fw-bold text-white">¿List@ para reservar? Así funciona</h3>
                            <p class="text-dark mb-4 ff-secondary fw-bold fs-4">Solicitar una reserva en nuestra plataforma es fácil, rápido y seguro.</p>
                        </div>
                    </div>
                </div>
                <!-- end row -->

                <div class="row text-center mb-5">
                    <div class="col-lg-4">
                        <div class="process-card mt-4">
                            <div class="process-arrow-img d-none d-lg-block">
                                <img src="assets/images/landing/process-arrow-img.png" alt="" class="img-fluid">
                            </div>
                            <div class="avatar-sm icon-effect mx-auto mb-4">
                                <div class="avatar-title bg-transparent text-success rounded-circle h1">
                                    <i class="ri-user-add-fill fs-1"></i>
                                </div>
                            </div>

                            <h4 class="text-white">Regístrate</h4>
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-lg-4">
                        <div class="process-card mt-4">
                            <div class="process-arrow-img d-none d-lg-block">
                                <img src="assets/images/landing/process-arrow-img.png" alt="" class="img-fluid">
                            </div>
                            <div class="avatar-sm icon-effect mx-auto mb-4">
                                <div class="avatar-title bg-transparent text-success rounded-circle h1">
                                    <i class="ri-login-box-fill fs-1"></i>
                                </div>
                            </div>

                            <h4 class="text-white">Accede a la plataforma</h4>
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-lg-4">
                        <div class="process-card mt-4">
                            <div class="avatar-sm icon-effect mx-auto mb-4">
                                <div class="avatar-title bg-transparent text-success rounded-circle h1">
                                    <i class=" ri-file-add-fill"></i>
                                </div>
                            </div>

                            <h4 class="text-white">Haz click en nueva reserva</h4>
                        </div>
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->
                <div class="row text-center">
                    <div class="col-lg-4">
                        <div class="process-card mt-4">
                            <div class="process-arrow-img d-none d-lg-block">
                                <img src="assets/images/landing/process-arrow-img.png" alt="" class="img-fluid">
                            </div>
                             <div class="avatar-sm icon-effect mx-auto mb-4">
                                <div class="avatar-title bg-transparent text-success rounded-circle h1">
                                    <i class="ri-survey-fill"></i>
                                </div>
                            </div>

                            <h4 class="text-white">Llena todos los datos</h4>
                            <p class="text-dark">¡Recuerda! Todos los datos son obligatorios</p>
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-lg-4">
                        <div class="process-card mt-4">
                            <div class="process-arrow-img d-none d-lg-block">
                                <img src="assets/images/landing/process-arrow-img.png" alt="" class="img-fluid">
                            </div>
                            <div class="avatar-sm icon-effect mx-auto mb-4">
                                <div class="avatar-title bg-transparent text-success rounded-circle h1">
                                    <i class="ri-paypal-fill fs-1"></i>
                                </div>
                            </div>

                            <h4 class="text-white">Realiza el pago</h4>
                            <p class="text-dark ">Actualmente solo tenemos pago con PayPal</p>
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-lg-4">
                        <div class="process-card mt-4">
                            <div class="avatar-sm icon-effect mx-auto mb-4">
                                <div class="avatar-title bg-transparent text-success rounded-circle h1">
                                    <i class="ri-checkbox-fill"></i>
                                </div>
                            </div>

                            <h4 class="text-white">¡Listo! Has generado tu reserva</h4>
                        </div>
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </section>
        <!-- end work process -->

        <!-- WhatsAppp Button -->
        <a href="https://wa.me/573187759520?text=Quiero%20saber%20sobre%20las%20reservas" class="text-success"
            target="_blank">
            <i class=" ri-whatsapp-fill" style="font-size: 50px; position: fixed; bottom: 0px; right: 20px;"></i>
        </a>

        <!-- Start footer -->
        <footer class="custom-footer">
            <div class="container-fluid"
                style="background-color: #EBEBEB;
                background-image: url(assets/images/silueta-footer-Francia.png);
                background-position: bottom center;
                background-repeat: no-repeat;
                background-size: cover;">
                <div class="row">
                    <div class="col-lg-12 mt-4 mb-3 text-center">
                        <a href="https://bogota.alianzafrancesa.edu.co/#/" target="_blank">
                            <img src="{{ asset('assets/images/logo-AF.png') }}" alt="logo light" height="50">
                        </a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6 mt-4 mb-5 text-center">
                        <h3>De <span class="text-danger">interes</span></h3>
                        <div class=" mt-2">
                            <ul class="list-unstyled ff-primary text-dark footer-list">
                                <li><a href="https://bogota.alianzafrancesa.edu.co/af-de-bogota/#/"
                                        target="_blank">¿Quiénes somos?</a></li>
                                <li><a href="https://bogota.alianzafrancesa.edu.co/reglamentos/"
                                        target="_blanl">Reglamentos</a></li>
                                <li><a href="https://bogota.alianzafrancesa.edu.co/entidad-sin-animo-de-lucro/#/"
                                        target="_blank">Entidad sin ánimo de lucro</a></li>
                                <li><a href="https://bogota.alianzafrancesa.edu.co/trabaja-con-nosotros/#/"
                                        target="_blank">Trabaja con nosotros</a></li>
                                <li><a href="https://docs.google.com/forms/d/e/1FAIpQLSeF5ineBssFEBEEsyaHiQ56rnE3-X7x--NOP45iwuaLiqWaLg/viewform"
                                        target="_blank">PQRS</a></li>
                                <li><a href="#faq">Preguntas Frecuentes</a></li>
                                <li><a href="https://docs.google.com/forms/d/e/1FAIpQLSfaM3EAgl2aOjZZhN7y7cO5kcAmEZtGVx-ujdy_hLxPoOjgTA/viewform"
                                        target="_blank">Buzón de transparencia y ética</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6 mt-4 mb-5 text-center">
                        <h3><span class="text-danger">Síguenos</span> en nuestras redes sociales</h3>
                        <div class="col-sm-12">
                            <div class="text-sm-center mt-3 mt-sm-0">
                                <ul class="list-inline mb-0 footer-social-link">
                                    <li class="list-inline-item">
                                        <a href="https://www.instagram.com/afbogota/" class="avatar-xs d-block"
                                            target="_blank">
                                            <div class="avatar-title rounded-1 container py-4 px-0">
                                                <i class="ri-instagram-fill fs-1"></i>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="list-inline-item">
                                        <a href="https://www.linkedin.com/company/alianza-francesa-bogota/?originalSubdomain=co"
                                            class="avatar-xs d-block" target="_blank">
                                            <div class="avatar-title rounded-1 container py-4 px-0">
                                                <i class="ri-linkedin-fill fs-1"></i>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="list-inline-item">
                                        <a href="https://www.tiktok.com/@afbogota" class="avatar-xs d-block"
                                            target="_blank">
                                            <div class="avatar-title rounded-1 container py-4 px-0">
                                                <i class="bx bxl-tiktok fs-1"></i>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="list-inline-item">
                                        <a href="https://www.facebook.com/AlianzaFrancesaBogota/"
                                            class="avatar-xs d-block" target="_blank">
                                            <div class="avatar-title rounded-1 container py-4 px-0">
                                                <i class="ri-facebook-fill fs-1"></i>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="list-inline-item">
                                        <a href="https://www.youtube.com/c/AlianzaFrancesadeBogot%C3%A1"
                                            class="avatar-xs d-block" target="_blank">
                                            <div class="avatar-title rounded-1 container py-4 px-0">
                                                <i class="bx bxl-youtube fs-1"></i>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="list-inline-item">
                                        <a href="https://open.spotify.com/show/0JgY09nl8oIF87FeGuTr5v?si=_jr1CkmATuGjiwjX73ENAw+&nd=1&dlsi=6de4228d358e4038"
                                            class="avatar-xs d-block" target="_blank">
                                            <div class="avatar-title rounded-1 container py-4 px-0">
                                                <i class="ri-spotify-fill fs-1"></i>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="container-fluid border-top border-dark border-2">
                <div class="row text-center text-sm-start align-items-center mt-3">
                    <div class="d-flex justify-content-evenly">

                        <div>
                            <p class="copy-rights mb-0 fw-bold">
                                <script>
                                    document.write(new Date().getFullYear())
                                </script> © Alianza Francesa - Sistema de Reservas
                            </p>
                            <p class="text-center">Todos los derechos reservados</p>
                        </div>
                        <div>
                            <a class="link-dark" href="https://bogota.alianzafrancesa.edu.co/reglamentos/#/"
                                target="_blank">Políticas y procedimientos Habeas Data</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- end footer -->
    </div>
    <!-- end layout wrapper -->

    <!-- JAVASCRIPT -->
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
    <script src="{{ asset('assets/js/plugins.js') }}"></script>
    <!--Swiper slider js-->
    <script src="{{ asset('assets/libs/swiper/swiper-bundle.min.js') }}"></script>
    <!-- landing init -->
    <script src="{{ asset('assets/js/pages/landing.init.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarE1 = document.getElementById('calendar');

            var calendar = new FullCalendar.Calendar(calendarE1, {
                initialView: 'dayGridMonth',
                locale: 'es',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay',
                },
                buttonText: {
                    today: 'Hoy',
                    month: 'Mes',
                    week: 'Semana',
                    day: 'Día',
                },
                events: '{{ route('welcome.fullcalendar') }}',
                eventDidMount: function(info) {
                // Cambia el color de fondo si el evento tiene un color definido
                if (info.event.backgroundColor) {
                    info.el.style.backgroundColor = info.event.backgroundColor;
                }

                // Cambia el color del borde si el evento tiene un color de borde definido
                if (info.event.borderColor) {
                    info.el.style.borderColor = info.event.borderColor;
                }

                // Tooltip para el texto largo
                info.el.setAttribute("title", info.event.title);
                }
            });

            calendar.render();
        });
    </script>
</body>

</html>
