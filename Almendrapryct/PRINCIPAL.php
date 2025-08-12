<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Papelería Almendra - Materiales escolares y de oficina</title>
    <meta name="description" content="Tienda de papelería con los mejores productos escolares y de oficina">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="./img/logoeditado.png" type="image/png">
    <style>
        :root {
            --color-prim: #FFF0F5; 
            --color-sec: #F8E8FF; 
            --color-acento: #E6C6FF; 
            --color-texto: #4A4453; 
            --color-texto-claro: #9B8FB2; 
            --sombra: 0 4px 6px rgba(0, 0, 0, 0.05);
            --transicion: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            line-height: 1.6;
            background: #FFF9FB;
            color: var(--color-texto);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .encabezado {
            background: var(--color-prim);
            box-shadow: var(--sombra);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .contenedor {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-img {
            width: 70px;
            height: auto;
            border-radius: 50%;
            transition: var(--transicion);
        }

        .logo-img:hover {
            transform: rotate(10deg);
        }

        .nav ul {
            display: flex;
            list-style: none;
            gap: 1.5rem;
        }

        .menu a {
            text-decoration: none;
            color: var(--color-texto-claro);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transicion);
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }

        .menu a:hover {
            color: var(--color-texto);
            background: var(--color-sec);
        }

        .carrito {
            position: relative;
        }

        .contador {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--color-acento);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 0.7rem;
        }

        .principal {
            flex: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            width: 100%;
        }

        .hero {
            margin-bottom: 3rem;
        }

        .hero-cont {
            background: var(--color-sec);
            border-radius: 15px;
            padding: 3rem;
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
        }

        .hero-texto h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #7A5C8E; 
        }

        .hero-texto p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: var(--color-texto-claro);
        }

        .btn {
            display: inline-block;
            background: var(--color-acento);
            color: var(--color-texto);
            padding: 0.8rem 2rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transicion);
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #D4A5FF; 
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }

        .banners {
            display: flex;
            gap: 2rem;
            margin-top: 2rem;
        }

        .banner {
            flex: 1;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--sombra);
            transition: var(--transicion);
            background: var(--color-prim);
            border: 1px solid #F0E0FF;
        }

        .banner:hover {
            transform: translateY(-5px);
        }

        .banner img {
            width: 100%;
            height: auto;
            display: block;
        }

        .titulo-seccion {
            text-align: center;
            margin-bottom: 3rem;
        }

        .titulo-seccion h2 {
            font-size: 2rem;
            color: #7A5C8E;
            margin-bottom: 1rem;
        }

        .titulo-seccion p {
            color: var(--color-texto-claro);
            font-size: 1.1rem;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .tarjeta {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--sombra);
            transition: var(--transicion);
            border: 1px solid #F5E9FF;
        }

        .tarjeta:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .tarjeta-img {
            width: 290px;
            height: 280px;
            overflow: hidden;
            background: var(--color-prim);
        }

        .tarjeta-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transicion);
        }

        .tarjeta:hover .tarjeta-img img {
            transform: scale(1.05);
        }

        .tarjeta-cont {
            padding: 1.5rem;
        }

        .tarjeta-cont h3 {
            margin-bottom: 1rem;
            color: #7A5C8E;
        }

        .pie {
            background: var(--color-prim);
            color: var(--color-texto-claro);
            padding: 3rem 0 0;
            margin-top: 3rem;
            border-top: 1px solid #F0E0FF;
        }

        .pie-cont {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }

        .pie-logo img {
            width: 100px;
            height: auto;
            margin-bottom: 1rem;
        }

        .pie-links h3,
        .pie-contacto h3,
        .pie-redes h3 {
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
            color: #7A5C8E; 
        }

        .pie-links ul {
            list-style: none;
        }

        .pie-links li {
            margin-bottom: 0.8rem;
        }

        .pie-links a {
            color: var(--color-texto-claro);
            text-decoration: none;
            transition: var(--transicion);
        }

        .pie-links a:hover {
            color: var(--color-texto);
        }

        .pie-contacto p {
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .redes {
            display: flex;
            gap: 1rem;
        }

        .redes a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: var(--color-sec);
            border-radius: 50%;
            color: var(--color-texto-claro);
            transition: var(--transicion);
        }

        .redes a:hover {
            background: var(--color-acento);
            color: white;
        }

        .pie-copy {
            text-align: center;
            padding: 1.5rem 0;
            margin-top: 2rem;
            border-top: 1px solid #F0E0FF;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
        }

        .modal-cont {
            background: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 10px;
            max-width: 600px;
            width: 90%;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            border: 1px solid #F0E0FF;
        }

        .cerrar {
            position: absolute;
            top: 1rem;
            right: 1.5rem;
            font-size: 1.5rem;
            color: var(--color-texto-claro);
            cursor: pointer;
        }

        .items {
            margin: 1.5rem 0;
            max-height: 400px;
            overflow-y: auto;
        }

        .total {
            text-align: right;
            font-size: 1.2rem;
            font-weight: 600;
            margin: 1.5rem 0;
            padding-top: 1rem;
            border-top: 1px solid #F0E0FF;
            color: #7A5C8E;
        }

        .acciones {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
        }

        .btn-prim {
            background: var(--color-acento);
            color: var(--color-texto);
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 20px;
            font-weight: 500;
            cursor: pointer;
            flex: 1;
        }

        .btn-sec {
            background: var(--color-sec);
            color: var(--color-texto-claro);
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 20px;
            font-weight: 500;
            cursor: pointer;
            flex: 1;
        }

        @media (max-width: 768px) {
            .contenedor {
                flex-direction: column;
                padding: 1rem;
            }
            
            .nav {
                margin-top: 1rem;
                width: 100%;
            }
            
            .menu {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .hero-cont {
                padding: 2rem 1rem;
            }
            
            .banners {
                flex-direction: column;
            }
            
            .pie-cont {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .menu a {
                font-size: 0.9rem;
                padding: 0.5rem;
            }
            
            .grid {
                grid-template-columns: 1fr;
            }
            
            .acciones {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <header class="encabezado">
        <div class="contenedor">
            <div class="logo">
                <img src="./img/logoeditado.png" alt="Logo Papelería Almendra" class="logo-img">
                <h1>PAPELERÍA ALMENDRA</h1>
            </div>
            <nav class="nav">
                <ul class="menu">
                    <li><a href="contacto.php"><i class="fas fa-store-alt"></i> Nosotros</a></li>
                    <li><a href="productos.php"><i class="fas fa-tags"></i> Productos</a></li>
                    <li><a href="registro.php"><i class="fas fa-user"></i> Ingresar</a></li>
                    <li><a href="loguin.php"><i class="fas fa-user"></i> Inicio sesion</a></li>
                    <li class="carrito"><a href="#"><i class="fas fa-shopping-cart"></i> <span class="contador">0</span></a></li>
                </ul>
            </nav>  
        </div>
    </header>

    <main class="principal">
        <section id="nosotros" class="hero">
            <div class="hero-cont">
                <div class="hero-texto">
                    <h2>Todo en material escolar y de oficina</h2>
                    <p>Desde 2010 brindando calidad y variedad</p>
                    <a href="#productos" class="btn">Ver productos</a>
                </div>
            </div>
            
            <div class="banners">
                <div class="banner">
                    <img src="./img/promocion.png" alt="Oferta especial">
                </div>
                <div class="banner">
                    <img src="./img/promo22.png" alt="Descuentos">
                </div>
            </div>
        </section>

        <section id="productos" class="productos">
            <div class="titulo-seccion">
                <h2>Nuestros Productos</h2>
                <p>Descubre nuestra variedad</p>
            </div>
            
            <div class="grid">
                <article class="tarjeta">
                    <div class="tarjeta-img">
                        <img src="./img/ser1.jpg" alt="Cuadernos">
                    </div>
                    <div class="tarjeta-cont">
                        <h3>Cuadernos</h3>
                        <p>Variedad de marcas y diseños para todos los gustos.</p>
                        <a href="#" class="btn">Ver más</a>
                    </div>
                </article>
                
                <article class="tarjeta">
                    <div class="tarjeta-img">
                        <img src="./img/ser2.jpg" alt="Colores">
                    </div>
                    <div class="tarjeta-cont">
                        <h3>Colores</h3>
                        <p>Las mejores marcas con variedad de colores.</p>
                        <a href="#" class="btn">Ver más</a>
                    </div>
                </article>
                
                <article class="tarjeta">
                    <div class="tarjeta-img">
                        <img src="./img/ser3.jpg" alt="Papelería">
                    </div>
                    <div class="tarjeta-cont">
                        <h3>Papelería</h3>
                        <p>Todos los elementos esenciales.</p>
                        <a href="#" class="btn">Ver más</a>
                    </div>
                </article>
            </div>
        </section>

        <section class="ubicacion">
            <div class="titulo-seccion">
                <h2>Visítanos</h2>
                <p>Estamos en .......</p>
            </div>
            <div class="mapa">
            </div>
        </section>
    </main>

    <footer class="pie">
        <div class="pie-cont">
            <div class="pie-logo">
                <img src="./img/logoeditado.png" alt="Logo">
                <p>Tu papelería de confianza</p>
            </div>
            
            <div class="pie-links">
                <h3>Enlaces</h3>
                <ul>
                    <li><a href="#nosotros">Nosotros</a></li>
                    <li><a href="#productos">Productos</a></li>
                    <li><a href="#contacto">Contacto</a></li>
                </ul>
            </div>
            
            <div class="pie-contacto">
                <h3>Contacto</h3>
                <p><i class="fas fa-map-marker-alt"></i> Centro Mayor, Bogotá</p>
                <p><i class="fas fa-phone"></i> +57 123 456 7890</p>
            </div>
            
            <div class="pie-redes">
                <h3>Redes</h3>
                <div class="redes">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        
        <div class="pie-copy">
            <p>&copy; 2025 Papelería Almendra</p>
        </div>
    </footer>

    <div id="modal-carrito" class="modal">
        <div class="modal-cont">
            <span class="cerrar">&times;</span>
            <h2>Tu Carrito</h2>
            <div id="items-carrito" class="items"></div>
            <div class="total">
                <p>Total: <span id="total">$0</span></p>
            </div>
            <div class="acciones">
                <button id="vaciar" class="btn-sec">Vaciar</button>
                <button id="pagar" class="btn-prim">Pagar</button>
            </div>
        </div>
    </div>
</body>
</html>