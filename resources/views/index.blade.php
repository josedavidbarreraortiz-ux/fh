<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FH - Los Mejores Productos Tecnológicos</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <link rel="stylesheet" href="index-style.css"> 
    <link rel="stylesheet" href="product-style.css"> </head>
<body>
<header>
    <div class="main-nav-container">
        <a href="{{ route('home') }}" class="logo">FH</a>
        
        <ul class="nav-links-main">
            <li><a href="{{ route('home') }}#inicio">Inicio</a></li>
            <li><a href="{{ route('productos.index') }}">Productos</a></li>
            <li><a href="{{ route('home') }}#caracteristicas">Características</a></li>
            <li><a href="{{ route('home') }}#contacto">Contacto</a></li>
        </ul>

        <div class="header-icons">
            @guest
                <!-- Si NO está logueado -->
                <a href="{{ route('auth.form') }}" class="header-icon-item">
                    <i class="fa-solid fa-user"></i>
                    <span>Iniciar sesión</span>
                </a>
            @endguest

            @auth
                <!-- Si está logueado -->
                <a href="{{ route('dashboard.cliente') }}" class="header-icon-item">
                    <i class="fa-solid fa-user"></i>
                    <span>{{ Auth::user()->name }}</span>
                </a>
                <div class="icon-divider"></div>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="header-icon-item" style="background:none; border:none; cursor:pointer;">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Salir</span>
                    </button>
                </form>
            @endauth

            <div class="icon-divider"></div>
            <a href="{{ route('dashboard.cliente') }}" class="header-icon-item">
                <i class="fa-solid fa-shopping-cart"></i>
                <span>Mi carrito</span>
            </a>
        </div>
    </div>

    <!-- 🔽 Categorías -->
    <div class="categories-nav">
        <ul class="categories-list">
            <li><a href="{{ route('productos.categoria', 1) }}">Electrónica</a></li>
            <li><a href="{{ route('productos.categoria', 2) }}">Componentes Electrónicos</a></li>
            <li><a href="{{ route('productos.categoria', 3) }}">Audio y Video</a></li>
            <li><a href="{{ route('productos.categoria', 4) }}">Informática y Accesorios</a></li>
            <li><a href="{{ route('productos.categoria', 5) }}">Cámaras y Drones</a></li>
            <li><a href="{{ route('productos.categoria', 6) }}">Redes y Conectividad</a></li>
        </ul>
    </div>
</header>


    <section class="hero" id="inicio">
        <div class="container">
            <div class="hero-content">
                <h1>Tecnología de Vanguardia a tu Alcance</h1>
                <p>Descubre los últimos celulares, computadores, parlantes y accesorios tech al mejor precio</p>
                <a href="{{ route('productos.index') }}" class="cta-button">Explorar Productos</a>
            </div>
        </div>
    </section>

    <section class="products featured-products-section" id="productos">
        <div class="container">
            <h2 class="section-title">Nuestros Productos Estrella</h2>
            <div id="featuredProductsGrid" class="featured-products-grid">
                <!-- Los productos estrella se cargarán aquí con JavaScript -->
            </div>
            <a href="products.html" class="cta-button products-button">Ver todos los productos</a>
        </div>
    </section>
    

    <section class="carousel-section">
        <div class="container">
            <h2 class="section-title" style="color: white; margin-bottom: 3rem;">Nuestras Últimas Novedades</h2>
            <div class="carousel-container">
                <div class="carousel">
                    <div class="carousel-slide active">
                        <img src="imagenes/celulares oferta.webp" alt="Oferta de celular" class="carousel-image">
                    </div>
                    <div class="carousel-slide">
                        <img src="imagenes/pepe.jpg" alt="Nuevos laptops" class="carousel-image">
                    </div>
                    <div class="carousel-slide">
                        <img src="imagenes/Smart-Home.jpg" alt="Accesorios smart home" class="carousel-image">
                    </div>
                    <div class="carousel-slide">
                        <img src="imagenes/consolas.jpeg" alt="Consolas de videojuegos" class="carousel-image">
                    </div>
                    
                    <button class="carousel-nav carousel-prev" onclick="prevSlide()">‹</button>
                    <button class="carousel-nav carousel-next" onclick="nextSlide()">›</button>
                    
                    <div class="carousel-indicators">
                        <span class="carousel-indicator active" onclick="currentSlide(1)"></span>
                        <span class="carousel-indicator" onclick="currentSlide(2)"></span>
                        <span class="carousel-indicator" onclick="currentSlide(3)"></span>
                        <span class="carousel-indicator" onclick="currentSlide(4)"></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="action-buttons">
        <div class="container">
            <h2 class="section-title">¿Listo para mejorar tu experiencia?</h2>
            <div class="button-grid">
                <button class="cta-button secondary-button" onclick="solicítarDemo()">
                    <i class="fas fa-store"></i> Solicitar Demo en Tienda
                </button>
                <button class="cta-button secondary-button" onclick="descargarCatalogo()">
                    <i class="fas fa-download"></i> Descargar Catálogo 2025
                </button>
                <button class="cta-button secondary-button" onclick="hablarConVentas()">
                    <i class="fas fa-headset"></i> Hablar con Ventas
                </button>
                <button class="cta-button secondary-button" onclick="verPrecios()">
                    <i class="fas fa-tags"></i> Ver Precios y Ofertas
                </button>
            </div>
        </div>
    </section>

    <section class="features-section" id="caracteristicas">
        <div class="container">
            <h2 class="section-title">¿Por qué elegir FH?</h2>
            <div class="features-grid">
                <div class="feature-item fade-in">
                    <i class="fas fa-shield-alt icon"></i>
                    <h3>Seguridad Garantizada</h3>
                    <p>Compra con confianza, tus datos y transacciones están protegidos con la más alta encriptación.</p>
                </div>
                <div class="feature-item fade-in">
                    <i class="fas fa-truck icon"></i>
                    <h3>Envío Rápido y Seguro</h3>
                    <p>Recibe tus productos en tiempo récord, directamente en la puerta de tu casa.</p>
                </div>
                <div class="feature-item fade-in">
                    <i class="fas fa-award icon"></i>
                    <h3>Calidad y Garantía</h3>
                    <p>Solo ofrecemos productos de las mejores marcas, con garantía y soporte postventa.</p>
                </div>
                <div class="feature-item fade-in">
                    <i class="fas fa-headset icon"></i>
                    <h3>Soporte 24/7</h3>
                    <p>Nuestro equipo de expertos está siempre disponible para resolver tus dudas y ayudarte.</p>
                </div>
            </div>
        </div>
    </section>

    <footer id="contacto">
        <div class="container footer-content">
            <div class="footer-section">
                <h4>TechStore</h4>
                <p>Tu destino número uno para tecnología de vanguardia.</p>
                <div class="social-links">
                    <a href="error_404.html"><i class="fab fa-facebook-f"></i></a>
                    <a href="error_404.html"><i class="fab fa-twitter"></i></a>
                    <a href="error_404.html"><i class="fab fa-instagram"></i></a>
                    <a href="error_404.html"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h4>Productos</h4>
                <ul>
                <li><a href="{{ route('productos.categoria', 1) }}">Electrónica</a></li>
            <li><a href="{{ route('productos.categoria', 2) }}">Componentes Electrónicos</a></li>
            <li><a href="{{ route('productos.categoria', 3) }}">Audio y Video</a></li>
            <li><a href="{{ route('productos.categoria', 4) }}">Informática y Accesorios</a></li>
            <li><a href="{{ route('productos.categoria', 5) }}">Cámaras y Drones</a></li>
            <li><a href="{{ route('productos.categoria', 6) }}">Redes y Conectividad</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Soporte</h4>
                <ul>
                    <li><a href="error_404.html">Preguntas Frecuentes</a></li>
                    <li><a href="error_404.html">Términos y Condiciones</a></li>
                    <li><a href="error_404.html">Política de Privacidad</a></li>
                    <li><a href="error_404.html">Devoluciones</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contacto</h4>
                <p><i class="fas fa-map-marker-alt"></i> Carrera 15 #93-47, Bogotá</p>
                <p><i class="fas fa-phone"></i> +57 310 123 4567</p>
                <p><i class="fas fa-envelope"></i> info@fh.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 FH. Todos los derechos reservados.</p>
        </div>
    </footer>

    <div class="floating-buttons">
        <button class="chat-button" onclick="iniciarChat()">
            <i class="fas fa-comments"></i>
        </button>
        <button class="help-button" onclick="mostrarAyuda()">
            <i class="fas fa-question-circle"></i>
        </button>
        <button class="scroll-to-top" onclick="smoothScrollToTop()">
            <i class="fas fa-arrow-up"></i>
        </button>
    </div>

    <script>
        // Smooth scrolling para enlaces de ancla
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Fade in animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Datos de productos simulados (los mismos que en products.html y checkout.html)
        const allProducts = [
            {
                id: 'ELC001',
                category_id: 'celulares',
                type: 'Smartphone',
                nombre: 'Smartphone Galaxy S24 Ultra',
                marca: 'Samsung',
                precio: '1299.99',
                precio_anterior: '1500.00',
                descuento: '13',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/F8D800/FFFFFF?text=GalaxyS24Ultra',
                resumen: 'Último smartphone con IA integrada y cámara profesional.',
                especificacion: [
                    'Pantalla Dynamic AMOLED 2X 6.8"',
                    '256GB Almacenamiento',
                    'Cámara 200MP',
                    'S Pen Integrado',
                    'IA integrada'
                ],
                rating: 5.0
            },
            {
                id: 'ELC002',
                category_id: 'computadores',
                type: 'Portátil',
                nombre: 'Portátil MacBook Air M3',
                marca: 'Apple',
                precio: '1499.00',
                precio_anterior: '1600.00',
                descuento: '6',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/007bff/FFFFFF?text=MacBookAirM3',
                resumen: 'Diseño ultra-delgado y rendimiento excepcional.',
                especificacion: [
                    'Chip M3',
                    '8GB RAM',
                    '256GB SSD',
                    'Pantalla Liquid Retina 13.6"'
                ],
                rating: 4.8
            },
            {
                id: 'ELC003',
                category_id: 'audio',
                type: 'Audífonos',
                nombre: 'Auriculares Inalámbricos Sony WH-1000XM5',
                marca: 'Sony',
                precio: '349.99',
                precio_anterior: '400.00',
                descuento: '12',
                garantia_meses: 6,
                foto: 'https://placehold.co/150x150/8a2be2/FFFFFF?text=SonyWH-1000XM5',
                resumen: 'Sonido premium y comodidad para largas horas.',
                especificacion: [
                    'Cancelación de ruido líder en la industria',
                    '30h de batería',
                    'Conexión Bluetooth'
                ],
                rating: 4.7
            },
            {
                id: 'ELC004',
                category_id: 'tv',
                type: 'Smart TV',
                nombre: 'Smart TV LG C3 OLED 65"',
                marca: 'LG',
                precio: '1999.00',
                precio_anterior: '2200.00',
                descuento: '9',
                garantia_meses: 24,
                foto: 'https://placehold.co/150x150/20c997/FFFFFF?text=LGC3OLED',
                resumen: 'Imágenes asombrosas y experiencia de cine en casa.',
                especificacion: [
                    '4K OLED',
                    'webOS 23',
                    'Dolby Vision IQ',
                    'Procesador α9 Gen6 AI'
                ],
                rating: 4.9
            },
            {
                id: 'ELC005',
                category_id: 'accesorios', 
                type: 'Tableta',
                nombre: 'Tableta Samsung Galaxy Tab S9',
                marca: 'Samsung',
                precio: '799.00',
                precio_anterior: '850.00',
                descuento: '6',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/fd7e14/FFFFFF?text=TabS9',
                resumen: 'Potencia y versatilidad para el trabajo y entretenimiento.',
                especificacion: [
                    'Pantalla Dynamic AMOLED 2X',
                    'Snapdragon 8 Gen 2',
                    'S Pen'
                ],
                rating: 4.6
            },
            {
                id: 'ELC006',
                category_id: 'hogar', 
                type: 'Altavoz Inteligente',
                nombre: 'Altavoz Inteligente Amazon Echo Show 8',
                marca: 'Amazon',
                precio: '129.99',
                precio_anterior: '150.00',
                descuento: '13',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/6f42c1/FFFFFF?text=EchoShow8',
                resumen: 'Control de hogar inteligente y entretenimiento visual.',
                especificacion: [
                    'Pantalla HD 8"',
                    'Asistente de voz Alexa',
                    'Videollamadas'
                ],
                rating: 4.5
            },
            {
                id: 'ELC007',
                category_id: 'camaras',
                type: 'Mirrorless',
                nombre: 'Cámara Mirrorless Sony Alpha a7 IV',
                marca: 'Sony',
                precio: '2499.00',
                precio_anterior: '2700.00',
                descuento: '7',
                garantia_meses: 18,
                foto: 'https://placehold.co/150x150/dc3545/FFFFFF?text=SonyA7IV',
                resumen: 'Cámara profesional para fotografía y videografía.',
                especificacion: [
                    'Sensor Full-Frame 33MP',
                    'Video 4K 60p',
                    'Enfoque automático avanzado'
                ],
                rating: 4.9
            },
            {
                id: 'ELC008',
                category_id: 'accesorios', 
                type: 'Impresora Multifuncional',
                nombre: 'Impresora Multifuncional Epson EcoTank ET-4850',
                marca: 'Epson',
                precio: '399.00',
                precio_anterior: '420.00',
                descuento: '5',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/6c757d/FFFFFF?text=EpsonEcoTank',
                resumen: 'Impresión de bajo costo y alta eficiencia.',
                especificacion: [
                    'Tanques de tinta recargables',
                    'Wi-Fi',
                    'Ethernet',
                    'ADF'
                ],
                rating: 4.4
            },
            {
                id: 'ELC009',
                category_id: 'computadores',
                type: 'Monitor',
                nombre: 'Monitor Gaming LG UltraGear 27GN950-B',
                marca: 'LG',
                precio: '799.00',
                precio_anterior: '850.00',
                descuento: '6',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/28a745/FFFFFF?text=LGUltraGear',
                resumen: 'Experiencia de juego fluida y con colores vibrantes.',
                especificacion: [
                    '27" 4K UHD',
                    '144Hz',
                    '1ms',
                    'G-Sync Compatible',
                    'HDR600'
                ],
                rating: 4.7
            },
            {
                id: 'ELC010',
                category_id: 'accesorios', 
                type: 'Drone',
                nombre: 'Drone DJI Mini 4 Pro',
                marca: 'DJI',
                precio: '959.00',
                precio_anterior: '1000.00',
                descuento: '4',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/17a2b8/FFFFFF?text=DJIMini4Pro',
                resumen: 'Drone compacto y potente para creadores de contenido.',
                especificacion: [
                    'Cámara 4K HDR',
                    'Detección de obstáculos omnidireccional',
                    '34 min vuelo'
                ],
                rating: 4.8
            },
            {
                id: 'ELC011',
                category_id: 'hogar', 
                type: 'Router Wi-Fi',
                nombre: 'Router Wi-Fi 6 TP-Link Archer AXE75',
                marca: 'TP-Link',
                precio: '150.00',
                precio_anterior: '170.00',
                descuento: '12',
                garantia_meses: 24,
                foto: 'https://placehold.co/150x150/ffc107/FFFFFF?text=TP-LinkAXE75',
                resumen: 'Conexión a internet ultrarrápida y estable.',
                especificacion: [
                    'Wi-Fi 6E Tri-Band',
                    '5400 Mbps',
                    'Puertos Gigabit'
                ],
                rating: 4.5
            },
            {
                id: 'ELC012',
                category_id: 'accesorios',
                type: 'Teclado',
                nombre: 'Teclado Mecánico HyperX Alloy Origins Core',
                marca: 'HyperX',
                precio: '99.99',
                precio_anterior: '110.00',
                descuento: '9',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/6610f2/FFFFFF?text=HyperXAlloy',
                resumen: 'Durabilidad y respuesta rápida para gamers.',
                especificacion: [
                    'Switches HyperX Red',
                    'RGB personalizable',
                    'Diseño compacto'
                ],
                rating: 4.6
            },
            {
                id: 'ELC013',
                category_id: 'accesorios',
                type: 'Mouse',
                nombre: 'Mouse Gaming Logitech G502 HERO',
                marca: 'Logitech',
                precio: '59.99',
                precio_anterior: '70.00',
                descuento: '14',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/e83e8c/FFFFFF?text=LogitechG502',
                resumen: 'Precisión y personalización para juegos.',
                especificacion: [
                    'Sensor HERO 25K',
                    '11 botones programables',
                    'Pesas ajustables'
                ],
                rating: 4.7
            },
            {
                id: 'ELC014',
                category_id: 'accesorios',
                type: 'Disco Duro Externo',
                nombre: 'Disco Duro Externo Seagate Portable 2TB',
                marca: 'Seagate',
                precio: '79.99',
                precio_anterior: '90.00',
                descuento: '11',
                garantia_meses: 24,
                foto: 'https://placehold.co/150x150/f0ad4e/FFFFFF?text=Seagate2TB',
                resumen: 'Almacenamiento portátil y confiable.',
                especificacion: [
                    'USB 3.0',
                    'Compatibilidad multiplataforma'
                ],
                rating: 4.3
            },
            {
                id: 'ELC015',
                category_id: 'accesorios',
                type: 'Webcam',
                nombre: 'Webcam Logitech C920S HD Pro',
                marca: 'Logitech',
                precio: '69.99',
                precio_anterior: '80.00',
                descuento: '13',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/00bcd4/FFFFFF?text=LogitechC920S',
                resumen: 'Ideal para videollamadas y streaming.',
                especificacion: [
                    'Full HD 1080p',
                    'Micrófonos duales',
                    'Tapa de privacidad'
                ],
                rating: 4.5
            },
            {
                id: 'ELC016',
                category_id: 'audio',
                type: 'Bocina Bluetooth',
                nombre: 'Bocina Bluetooth JBL Flip 6',
                marca: 'JBL',
                precio: '129.00',
                precio_anterior: '140.00',
                descuento: '8',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/9c27b0/FFFFFF?text=JBLFlip6',
                resumen: 'Audio portátil para cualquier aventura.',
                especificacion: [
                    'Sonido potente',
                    'Impermeable IP67',
                    '12h batería'
                ],
                rating: 4.6
            },
            {
                id: 'ELC017',
                category_id: 'audio',
                type: 'Sistema de Sonido',
                nombre: 'Sistema de Sonido Home Theater Sony HT-S400',
                marca: 'Sony',
                precio: '299.00',
                precio_anterior: '320.00',
                descuento: '6',
                garantia_meses: 24,
                foto: 'https://placehold.co/150x150/009688/FFFFFF?text=SonyHT-S400',
                resumen: 'Experiencia de audio inmersiva para tu sala.',
                especificacion: [
                    'Barra de sonido 2.1 canales',
                    'Subwoofer inalámbrico',
                    'S-Force PRO Front Surround'
                ],
                rating: 4.4
            },
            {
                id: 'ELC018',
                category_id: 'tv', 
                type: 'Proyector Portátil',
                nombre: 'Proyector Portátil Anker Nebula Capsule II',
                marca: 'Anker',
                precio: '579.00',
                precio_anterior: '600.00',
                descuento: '3',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/4caf50/FFFFFF?text=NebulaCapsuleII',
                resumen: 'Cine en cualquier lugar, diseño compacto.',
                especificacion: [
                    '720p HD',
                    'Android TV 9.0',
                    '200 lúmenes ANSI',
                    '2.5h batería'
                ],
                rating: 4.2
            },
            {
                id: 'ELC019',
                category_id: 'celulares', 
                type: 'Smartwatch',
                nombre: 'Smartwatch Apple Watch Series 9',
                marca: 'Apple',
                precio: '399.00',
                precio_anterior: '430.00',
                descuento: '7',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/ff9800/FFFFFF?text=AppleWatchS9',
                resumen: 'Salud, fitness y conectividad en tu muñeca.',
                especificacion: [
                    'Chip S9 SiP',
                    'Pantalla Retina siempre activa',
                    'GPS',
                    'Medición de oxígeno en sangre'
                ],
                rating: 4.8
            },
            {
                id: 'ELC020',
                category_id: 'hogar',
                type: 'Robot Aspirador',
                nombre: 'Robot Aspirador Roomba j7+',
                marca: 'iRobot',
                precio: '699.00',
                precio_anterior: '750.00',
                descuento: '7',
                garantia_meses: 24,
                foto: 'https://placehold.co/150x150/795548/FFFFFF?text=RoombaJ7+',
                resumen: 'Limpieza autónoma y sin preocupaciones.',
                especificacion: [
                    'Detección de objetos',
                    'Vacía su propio depósito',
                    'Mapeo inteligente'
                ],
                rating: 4.7
            },
            {
                id: 'ELC021',
                category_id: 'videojuegos',
                type: 'Consola',
                nombre: 'Consola Nintendo Switch OLED',
                marca: 'Nintendo',
                precio: '349.99',
                precio_anterior: '380.00',
                descuento: '8',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/9e9e9e/FFFFFF?text=NintendoSwitchOLED',
                resumen: 'Juega en casa o en cualquier lugar con colores vibrantes.',
                especificacion: [
                    'Pantalla OLED 7"',
                    '64GB almacenamiento',
                    'Soporte ajustable'
                ],
                rating: 4.7
            },
            {
                id: 'ELC022',
                category_id: 'videojuegos',
                type: 'Controlador de Juegos',
                nombre: 'Controlador de Juegos Xbox Elite Series 2',
                marca: 'Microsoft',
                precio: '179.99',
                precio_anterior: '200.00',
                descuento: '10',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/ffeb3b/FFFFFF?text=XboxEliteS2',
                resumen: 'Diseñado para el juego competitivo.',
                especificacion: [
                    'Joysticks de tensión ajustable',
                    'Gatillos de alta sensibilidad',
                    'Batería de 40h'
                ],
                rating: 4.8
            },
            {
                id: 'ELC023',
                category_id: 'audio', 
                type: 'Auriculares Gaming',
                nombre: 'Auriculares Gaming Astro A50 X',
                marca: 'Logitech G',
                precio: '379.99',
                precio_anterior: '400.00',
                descuento: '5',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/ff5722/FFFFFF?text=AstroA50X',
                resumen: 'Audio inmersivo para consolas y PC.',
                especificacion: [
                    'Tecnología LIGHTSPEED inalámbrica',
                    'Conexión multidispositivo',
                    'Dolby Atmos'
                ],
                rating: 4.6
            },
            {
                id: 'ELC024',
                category_id: 'computadores',
                type: 'Tarjeta Gráfica',
                nombre: 'Tarjeta Gráfica NVIDIA GeForce RTX 4070 Ti',
                marca: 'NVIDIA',
                precio: '799.00',
                precio_anterior: '850.00',
                descuento: '6',
                garantia_meses: 24,
                foto: 'https://placehold.co/150x150/e91e63/FFFFFF?text=RTX4070Ti',
                resumen: 'Rendimiento extremo para juegos y creación de contenido.',
                especificacion: [
                    '12GB GDDR6X',
                    'Arquitectura Ada Lovelace',
                    'DLSS 3'
                ],
                rating: 4.9
            },
            {
                id: 'ELC025',
                category_id: 'computadores',
                type: 'Procesador',
                nombre: 'Procesador Intel Core i9-14900K',
                marca: 'Intel',
                precio: '599.00',
                precio_anterior: '650.00',
                descuento: '8',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/607d8b/FFFFFF?text=i9-14900K',
                resumen: 'Máximo rendimiento para tareas exigentes.',
                especificacion: [
                    '24 Cores',
                    '32 Threads',
                    'Frecuencia hasta 6.0 GHz'
                ],
                rating: 4.8
            },
            {
                id: 'ELC026',
                category_id: 'computadores',
                type: 'Memoria RAM',
                nombre: 'Memoria RAM Corsair Vengeance RGB Pro 32GB',
                marca: 'Corsair',
                precio: '129.99',
                precio_anterior: '140.00',
                descuento: '7',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/7cb342/FFFFFF?text=CorsairRAM',
                resumen: 'Mejora el rendimiento y la estética de tu PC.',
                especificacion: [
                    'DDR4 3600MHz',
                    'RGB personalizable',
                    'Optimizado para Intel/AMD'
                ],
                rating: 4.5
            },
            {
                id: 'ELC027',
                category_id: 'computadores',
                type: 'Placa Base',
                nombre: 'Placa Base ASUS ROG Strix Z790-E Gaming WiFi',
                marca: 'ASUS',
                precio: '449.00',
                precio_anterior: '480.00',
                descuento: '6',
                garantia_meses: 24,
                foto: 'https://placehold.co/150x150/b71c1c/FFFFFF?text=ASUSZ790E',
                resumen: 'Base sólida para un sistema de alto rendimiento.',
                especificacion: [
                    'Socket LGA 1700',
                    'PCIe 5.0',
                    'Wi-Fi 6E',
                    'Thunderbolt 4'
                ],
                rating: 4.7
            },
            {
                id: 'ELC028',
                category_id: 'computadores',
                type: 'SSD NVMe',
                nombre: 'SSD NVMe Samsung 990 Pro 1TB',
                marca: 'Samsung',
                precio: '159.00',
                precio_anterior: '170.00',
                descuento: '6',
                garantia_meses: 60, // 5 years warranty
                foto: 'https://placehold.co/150x150/4a148c/FFFFFF?text=Samsung990Pro',
                resumen: 'Almacenamiento ultra-rápido para tu sistema operativo y juegos.',
                especificacion: [
                    'Velocidad de lectura 7450 MB/s',
                    'Interfaz PCIe 4.0'
                ],
                rating: 4.9
            },
            {
                id: 'ELC029',
                category_id: 'computadores',
                type: 'Fuente de Poder',
                nombre: 'Fuente de Poder Corsair RM850x',
                marca: 'Corsair',
                precio: '139.99',
                precio_anterior: '150.00',
                descuento: '7',
                garantia_meses: 120, // 10 years warranty
                foto: 'https://placehold.co/150x150/f57c00/FFFFFF?text=CorsairRM850x',
                resumen: 'Potencia confiable y eficiente para tus componentes.',
                especificacion: [
                    '850W',
                    'Certificación 80 PLUS Gold',
                    'Modular'
                ],
                rating: 4.8
            },
            {
                id: 'ELC030',
                category_id: 'computadores',
                type: 'Gabinete para PC',
                nombre: 'Gabinete para PC NZXT H7 Flow',
                marca: 'NZXT',
                precio: '129.99',
                precio_anterior: '140.00',
                descuento: '7',
                garantia_meses: 24,
                foto: 'https://placehold.co/150x150/0288d1/FFFFFF?text=NZXTH7Flow',
                resumen: 'Diseño elegante y optimizado para la refrigeración.',
                especificacion: [
                    'Excelente flujo de aire',
                    'Cristal templado',
                    'Gestión de cables simplificada'
                ],
                rating: 4.6
            },
            {
                id: 'ELC031',
                category_id: 'deportes', 
                type: 'Smartwatch Deportivo',
                nombre: 'Smartwatch Garmin Fenix 7 Pro',
                marca: 'Garmin',
                precio: '799.00',
                precio_anterior: '850.00',
                descuento: '6',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/5D6D7E/FFFFFF?text=GarminFenix7Pro',
                resumen: 'El reloj inteligente definitivo para aventuras y deportes.',
                especificacion: [
                    'GPS multibanda',
                    'Linterna LED',
                    'Pantalla táctil solar',
                    'Métricas avanzadas'
                ],
                rating: 4.9
            },
            {
                id: 'ELC032',
                category_id: 'accesorios', 
                type: 'E-reader',
                nombre: 'E-reader Kindle Paperwhite',
                marca: 'Amazon',
                precio: '139.99',
                precio_anterior: '150.00',
                descuento: '7',
                garantia_meses: 12,
                foto: 'https://placehold.co/150x150/4C78B7/FFFFFF?text=KindlePaperwhite',
                resumen: 'Disfruta de la lectura sin distracciones.',
                especificacion: [
                    'Pantalla de 6.8"',
                    'Luz cálida ajustable',
                    'Resistente al agua'
                ],
                rating: 4.5
            }
        ];

        document.addEventListener('DOMContentLoaded', () => {
            const featuredProductsGrid = document.getElementById('featuredProductsGrid');
            // Tomar los primeros 6 productos para la sección destacada
            const productsToShow = allProducts.slice(0, 6); 

            productsToShow.forEach(product => {
                const productCard = document.createElement('div');
                productCard.classList.add('featured-product-card');

                productCard.innerHTML = `
                    <img src="${product.foto}" alt="${product.nombre}">
                    <h3>${product.nombre}</h3>
                    <p class="description">${product.resumen}</p>
                    <p class="price">$${parseFloat(product.precio).toLocaleString('es-CO')}</p>
                    <div class="product-actions">
                        <a href="products.html?product_id=${product.id}" class="view-details-link">Ver más detalles</a>
                        <button class="buy-now-btn" onclick="goToCheckout('${product.id}')">
                            <i class="fas fa-shopping-cart"></i> Comprar Ahora
                        </button>
                    </div>
                `;
                featuredProductsGrid.appendChild(productCard);
            });

            // Carousel functionality (moved here to ensure allProducts is defined)
            let currentSlideIndex = 0;
            const slides = document.querySelectorAll('.carousel-slide');
            const indicators = document.querySelectorAll('.carousel-indicator');

            function showSlide(index) {
                slides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === index);
                });
                indicators.forEach((indicator, i) => {
                    indicator.classList.toggle('active', i === index);
                });
            }

            function nextSlide() {
                currentSlideIndex = (currentSlideIndex + 1) % slides.length;
                showSlide(currentSlideIndex);
            }

            function prevSlide() {
                currentSlideIndex = (currentSlideIndex - 1 + slides.length) % slides.length;
                showSlide(currentSlideIndex);
            }

            function currentSlide(index) {
                currentSlideIndex = index - 1;
                showSlide(currentSlideIndex);
            }

            // Auto-advance carousel
            setInterval(nextSlide, 5000);

            // Initial slide display
            showSlide(currentSlideIndex);
        });

        function goToCheckout(productId) {
            window.location.href = `checkout.html?product_id=${productId}&quantity=1`;
        }

        // Funciones de botones flotantes
        function iniciarChat() {
            alert('💬 ¡Chat iniciado!\\n\\nUn agente se conectará contigo en unos segundos.\\n\\n✓ Respuesta inmediata\\n✓ Soporte especializado\\n✓ Disponible 24/7');
        }

        function mostrarAyuda() {
            alert('❓ Centro de Ayuda\\n\\n📚 Documentación completa\\n📹 Videos tutoriales\\n💡 Preguntas frecuentes\\n📧 Soporte técnico\\n\\n¿En qué podemos ayudarte?');
        }

        // Custom smooth scroll to top function
        function smoothScrollToTop() {
            const currentScroll = document.documentElement.scrollTop || document.body.scrollTop;
            if (currentScroll > 0) {
                const startTime = performance.now();
                const duration = 1000; // 1000 milliseconds = 1 second. Adjust for slower/faster scroll.

                function animateScroll(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    const easeInOutQuad = progress < 0.5 ? 2 * progress * progress : 1 - Math.pow(-2 * progress + 2, 2) / 2; // Easing function

                    window.scrollTo(0, currentScroll * (1 - easeInOutQuad));

                    if (elapsed < duration) {
                        requestAnimationFrame(animateScroll);
                    } else {
                        window.scrollTo(0, 0); // Ensure it lands exactly at the top
                    }
                }
                requestAnimationFrame(animateScroll);
            }
        }

        // Cambio de fondo del header al hacer scroll
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 50) { 
                header.style.background = '#0a3d62'; /* Un azul más oscuro al hacer scroll */
            } else {
                header.style.background = '#0d47a1'; /* Color original */
            }
        });

        // Toggle mobile menu
        function toggleMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            mobileMenu.classList.toggle('active');
        }

        // Close mobile menu on click outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobileMenu');
            const hamburgerIcon = document.querySelector('.hamburger-menu');
            const mainNavContainer = document.querySelector('.main-nav-container');

            // Check if the click is outside the mobile menu AND outside the hamburger icon AND outside the main nav container
            if (!mobileMenu.contains(event.target) && !hamburgerIcon.contains(event.target) && !mainNavContainer.contains(event.target) && mobileMenu.classList.contains('active')) {
                mobileMenu.classList.remove('active');
            }
        });

        // Action button functions
        function solicítarDemo() {
            alert('🏪 ¡Visita nuestra tienda!\\n\\n📍 Ubicación: Carrera 15 #93-47, Bogotá\\n🕒 Horario: Lun-Sáb 9:00 AM - 8:00 PM\\n\\n✓ Prueba todos los productos\\n✓ Asesoría especializada\\n✓ Ofertas exclusivas en tienda');
        }

        function descargarCatalogo() {
            alert('� ¡Catálogo 2025 descargado!\\n\\nTu catálogo completo con los últimos productos tech está siendo descargado.\\n\\n✓ Últimos lanzamientos\\n✓ Especificaciones técnicas\\n✓ Precios y ofertas especiales');
        }

        function hablarConVentas() {
            alert('🎧 ¡Asesoría personalizada!\\n\\nUn especialista te contactará en 15 minutos para ayudarte a elegir el producto perfecto.\\n\\n✓ Recomendaciones personalizadas\\n✓ Financiamiento disponible\\n✓ Instalación y configuración');
        }

        function verPrecios() {
            alert('🏷️ Ofertas Especiales TechStore\\n\\n📱 Celulares: Hasta 30% OFF\\n💻 Laptops: Financiamiento 0% interés\\n🎵 Audio: 2x1 en accesorios\\n🖥️ Gaming: Descuentos por combos\\n\\n✓ Envío gratis\\n✓ Garantía extendida\\n✓ Precio más bajo garantizado');
        }

    </script>
</body>
</html>