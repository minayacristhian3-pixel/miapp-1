<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAGINA MAESTRA - Portal Institucional</title>
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Google Fonts: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        /* Slider Styling */
        .carousel-container {
            max-width: 800px;
            margin: 0 auto;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .carousel-item img {
            height: 350px;
            object-fit: cover;
            width: 100%;
        }
        .carousel-caption {
            background: rgba(0, 0, 0, 0.65);
            border-radius: 8px;
            padding: 10px 15px;
        }

        /* Layout Styling */
        aside {
            transition: all 0.3s ease;
        }
        
        /* Custom Header & Navbar styles */
        .navbar {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%) !important;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .nav-link {
            font-weight: 500;
            transition: color 0.2s ease;
        }
        .nav-link:hover {
            color: #ffc107 !important;
        }
        
        /* Footer Styling */
        footer {
            background-color: #1a1e21;
            color: #adb5bd;
            font-size: 0.9rem;
            margin-top: auto;
            border-top: 4px solid #ffc107;
        }
        footer a {
            color: #adb5bd;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        footer a:hover {
            color: #ffffff;
        }
        footer .footer-title {
            color: #ffffff;
            font-weight: 600;
            margin-bottom: 1.2rem;
            position: relative;
        }
        footer .footer-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 40px;
            height: 2px;
            background-color: #ffc107;
        }
        
        /* Gallery Thumbnail Styling */
        .gallery-item {
            position: relative;
            cursor: pointer;
            aspect-ratio: 1 / 1;
            overflow: hidden;
        }
        .gallery-thumb {
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .gallery-item:hover .gallery-thumb {
            transform: scale(1.15);
        }
    </style>
</head>
<body>
    <!-- HEADER / SECCIÓN SLIDER (4 imágenes responsivas no tan grandes) -->
    <header class="py-4 bg-white border-bottom">
        <div class="container text-center mb-3">
            <h1 class="h3 fw-bold text-dark mb-1">Portal Educativo Institucional</h1>
            <p class="text-muted small">Compromiso con la excelencia y la innovación académica</p>
        </div>
        <div class="container">
            <div class="carousel-container">
                <div id="instCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">
                    <!-- Indicators -->
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#instCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#instCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#instCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        <button type="button" data-bs-target="#instCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    </div>
                    <!-- Slides -->
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="{{ asset('images/campus_facade.png') }}" class="d-block w-100" alt="Fachada del Campus">
                            <div class="carousel-caption d-none d-md-block text-start">
                                <h5 class="fw-bold text-warning">Infraestructura Moderna</h5>
                                <p class="small">Espacios diseñados para potenciar el aprendizaje e investigación de nuestros estudiantes.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/library_study.png') }}" class="d-block w-100" alt="Biblioteca Central">
                            <div class="carousel-caption d-none d-md-block text-start">
                                <h5 class="fw-bold text-warning">Biblioteca de Primer Nivel</h5>
                                <p class="small">Acceso a miles de recursos bibliográficos físicos y digitales en todo momento.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/modern_classroom.png') }}" class="d-block w-100" alt="Aulas Tecnológicas">
                            <div class="carousel-caption d-none d-md-block text-start">
                                <h5 class="fw-bold text-warning">Tecnología de Vanguardia</h5>
                                <p class="small">Aulas implementadas con tecnología interactiva y laboratorios especializados.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/student_life.png') }}" class="d-block w-100" alt="Vida Universitaria">
                            <div class="carousel-caption d-none d-md-block text-start">
                                <h5 class="fw-bold text-warning">Comunidad y Desarrollo</h5>
                                <p class="small">Fomentamos la integración, la cultura, el deporte y el liderazgo estudiantil.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Controls -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#instCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#instCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Siguiente</span>
                    </button>
                </div>
            </div>
        </div>
    </header>
    
    <!-- MENÚ DE NAVEGACIÓN (8 páginas responsivo) -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <i class="fa-solid fa-graduation-cap me-2 text-warning fs-3"></i>
                <span>INSTITUTO NACIONAL</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="#"><i class="fa-solid fa-house me-1"></i> Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('nosotrosinterno') }}"><i class="fa-solid fa-circle-info me-1"></i> Nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('carrerasinterno') }}"><i class="fa-solid fa-book-open me-1"></i> Carreras</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fa-solid fa-calendar-check me-1"></i> Admisión</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fa-solid fa-images me-1"></i> Galería</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fa-solid fa-newspaper me-1"></i> Noticias</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboardinterno') }}"><i class="fa-solid fa-envelope me-1"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('nombreinternodelaruta') }}"><i class="fa-solid fa-envelope-open-text me-1"></i> Contacto 2</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>



    <!-- CUERPO DIVIDIDO EN 3 SECCIONES DE 2, 8, 2 -->
    <div class="container-fluid my-4 flex-grow-1">
        <div class="row g-1">
            <!-- Sección Izquierda (Ancho 3) -->
            <aside class="col-12 col-md-3">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-3">
                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">
                            <i class="fa-solid fa-list me-1"></i> Opciones
                        </h6>
                        @yield('caja1')
                    </div>
                </div>
            </aside>

            <!-- Sección Central (Ancho 6) -->
            <main class="col-12 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        @yield('caja2')
                    </div>
                </div>
            </main>

            <!-- Sección Derecha (Ancho 3) -->
            <aside class="col-12 col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-3">
                        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">
                            <i class="fa-solid fa-circle-nodes me-1"></i> Enlaces
                        </h6>
                        @yield('caja3')
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <!-- PIE DE PAGINA (Anclado al final, datos de la institución con ejemplos) -->
    <footer class="py-5">
        <div class="container">
            <div class="row g-4">
                <!-- Columna 1: Información General -->
                <div class="col-12 col-md-4">
                    <h5 class="footer-title">Instituto Nacional</h5>
                    <p class="text-secondary small">
                        Líderes en formación técnica y profesional con más de 25 años de trayectoria académica transformando vidas y forjando el futuro del país.
                    </p>
                    <div class="mt-3">
                        <a href="#" class="me-3 fs-5"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#" class="me-3 fs-5"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="#" class="me-3 fs-5"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="me-3 fs-5"><i class="fa-brands fa-linkedin"></i></a>
                        <a href="#" class="fs-5"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
                
                <!-- Columna 2: Contacto e Institucional -->
                <div class="col-12 col-md-4">
                    <h5 class="footer-title">Contacto General</h5>
                    <ul class="list-unstyled text-secondary small lh-lg">
                        <li><i class="fa-solid fa-location-dot me-2 text-warning"></i> Av. de la Innovación 1024, Urb. Tecnológica, Lima, Perú</li>
                        <li><i class="fa-solid fa-phone me-2 text-warning"></i> +51 (1) 612-4300</li>
                        <li><i class="fa-solid fa-envelope me-2 text-warning"></i> informes@instituto.edu.pe</li>
                        <li><i class="fa-solid fa-clock me-2 text-warning"></i> Lun - Vie: 8:00 AM - 9:00 PM | Sáb: 9:00 AM - 1:00 PM</li>
                    </ul>
                </div>
                
                <!-- Columna 3: Enlaces Rápidos -->
                <div class="col-12 col-md-4">
                    <h5 class="footer-title">Enlaces Útiles</h5>
                    <div class="row g-2">
                        <div class="col-6">
                            <ul class="list-unstyled small">
                                <li class="mb-2"><a href="#"><i class="fa-solid fa-chevron-right me-1 text-warning" style="font-size:0.7rem;"></i> Intranet</a></li>
                                <li class="mb-2"><a href="#"><i class="fa-solid fa-chevron-right me-1 text-warning" style="font-size:0.7rem;"></i> Aula Virtual</a></li>
                                <li class="mb-2"><a href="#"><i class="fa-solid fa-chevron-right me-1 text-warning" style="font-size:0.7rem;"></i> Biblioteca</a></li>
                            </ul>
                        </div>
                        <div class="col-6">
                            <ul class="list-unstyled small">
                                <li class="mb-2"><a href="#"><i class="fa-solid fa-chevron-right me-1 text-warning" style="font-size:0.7rem;"></i> Bolsa Trabajo</a></li>
                                <li class="mb-2"><a href="#"><i class="fa-solid fa-chevron-right me-1 text-warning" style="font-size:0.7rem;"></i> Transparencia</a></li>
                                <li class="mb-2"><a href="#"><i class="fa-solid fa-chevron-right me-1 text-warning" style="font-size:0.7rem;"></i> Ayuda</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr class="border-secondary my-4">
            
            <div class="row align-items-center">
                <div class="col-12 col-md-6 text-center text-md-start mb-2 mb-md-0">
                    <span class="text-secondary small">&copy; 2026 Instituto Nacional. Todos los derechos reservados.</span>
                </div>
                <div class="col-12 col-md-6 text-center text-md-end">
                    <a href="#" class="text-secondary small me-3">Políticas de Privacidad</a>
                    <a href="#" class="text-secondary small">Términos y Condiciones</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>