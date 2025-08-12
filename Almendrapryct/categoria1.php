<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuadernos - Papelería Almendra</title>
    <link rel="icon" href="logoeditado.png" sizes="55x55">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --color-primario: #7a5c8e;
            --color-secundario: #f3e9ff;
            --color-fondo: #faf6f9;
            --color-borde: #e0d6eb;
            --color-texto: #4A4453;
            --color-texto-claro: #8a7a9b;
            --color-boton: #a38bbf;
            --color-boton-hover: #8e76aa;
            --color-destacado: #ff85a2;
            --sombra: 0 4px 15px rgba(146, 124, 166, 0.1);
            --transicion: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--color-fondo);
            color: var(--color-texto);
            line-height: 1.6;
            background-image: linear-gradient(to bottom right, #f8f4ff, #fff4f8);
        }

        header {
            background-color: white;
            box-shadow: var(--sombra);
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 15px 0;
        }

        .main-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .logo img {
            height: 60px;
            transition: var(--transicion);
        }

        .logo img:hover {
            transform: rotate(-5deg);
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 25px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--color-primario);
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 20px;
            transition: var(--transicion);
        }

        .nav-links a:hover {
            background-color: var(--color-secundario);
            color: var(--color-boton-hover);
        }

        .nav-icons {
            display: flex;
            gap: 20px;
        }

        .nav-icons a {
            color: var(--color-primario);
            font-size: 1.2rem;
            transition: var(--transicion);
        }

        .nav-icons a:hover {
            color: var(--color-boton-hover);
            transform: translateY(-3px);
        }

        main {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .stitch-products-overview {
            margin-bottom: 40px;
        }

        .stitch-product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .product-card-stitch {
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--sombra);
            transition: var(--transicion);
            position: relative;
            border: 1px solid var(--color-borde);
        }

        .product-card-stitch:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(146, 124, 166, 0.2);
        }

        .new-ribbon {
            position: absolute;
            top: 10px;
            right: -25px;
            background-color: var(--color-destacado);
            color: white;
            padding: 5px 30px;
            transform: rotate(45deg);
            font-size: 0.8rem;
            font-weight: bold;
            z-index: 1;
        }

        .product-image-stitch {
            width: 100%;
            height: 200px;
            object-fit: contain;
            padding: 20px;
            background-color: var(--color-secundario);
        }

        .product-title-stitch {
            padding: 15px 15px 5px;
            color: var(--color-primario);
            font-size: 1.1rem;
        }

        .product-price-stitch {
            padding: 0 15px;
            font-weight: bold;
            font-size: 1.2rem;
            color: var(--color-texto);
        }

        .quantity-control-stitch {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px;
        }

        .quantity-btn-stitch {
            background-color: var(--color-secundario);
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            font-size: 1rem;
            cursor: pointer;
            color: var(--color-primario);
            transition: var(--transicion);
        }

        .quantity-btn-stitch:hover {
            background-color: var(--color-boton);
            color: white;
        }

        .buy-button-stitch {
            display: block;
            width: calc(100% - 30px);
            margin: 0 auto 15px;
            padding: 10px;
            background-color: var(--color-boton);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transicion);
        }

        .buy-button-stitch:hover {
            background-color: var(--color-boton-hover);
            transform: translateY(-2px);
        }

        footer {
            background-color: var(--color-primario);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        footer p {
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .main-nav {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }

            .stitch-product-grid {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            }

            .product-image-stitch {
                height: 180px;
            }
        }

        @media (max-width: 480px) {
            .nav-links {
                gap: 10px;
            }

            .nav-links a {
                padding: 5px 8px;
                font-size: 0.9rem;
            }

            .stitch-product-grid {
                grid-template-columns: 1fr;
            }

            .product-title-stitch {
                font-size: 1rem;
            }

            .product-price-stitch {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav class="main-nav">
            <div class="logo">
                <a href="./PRINCIPAL.html">
                    <img src="./img/logoeditado.png" alt="Logo Papelería Almendra">
                </a>
            </div>
            <ul class="nav-links">
                <li><a href="#stitch-products-overview">Cuadernos 7 materias</a></li>
                <li><a href="categoria-cuadernos.html">Cuadernos Alta Gama</a></li>
                <li><a href="categoria-lapiceros.html">Cuadernos Sencillos</a></li>
                <li><a href="ofertas.html">Agendas</a></li>
            </ul>
            <div class="nav-icons">
                <a href="carrito.html"><i class="fas fa-shopping-cart"></i></a>
                <a href="perfil.html"><i class="fas fa-user"></i></a>
            </div>
        </nav>
    </header>
    
    <main>
        <section class="stitch-products-overview" id="stitch-products-overview">
            <div class="stitch-product-grid">
                <div class="product-card-stitch">
                    <div class="new-ribbon">¡NUEVO!</div>
                    <img src="./img/cuaderno1.png" alt="Agenda 7 materias para mujer" class="product-image-stitch">
                    <h3 class="product-title-stitch">Agenda 7 materias para mujer</h3>
                    <p class="product-price-stitch">$64.900</p>
                    <div class="quantity-control-stitch">
                        <button class="quantity-btn-stitch minus">-</button>
                        <span class="quantity-value-stitch">1</span>
                        <button class="quantity-btn-stitch plus">+</button>
                    </div>
                    <button class="buy-button-stitch">COMPRAR</button>
                </div>

                <div class="product-card-stitch">
                    <div class="new-ribbon">¡NUEVO!</div>
                    <img src="./img/cuaderno2.png" alt="Agenda 7 materias para hombre" class="product-image-stitch">
                    <h3 class="product-title-stitch">Agenda 7 materias para hombre</h3>
                    <p class="product-price-stitch">$64.900</p>
                    <div class="quantity-control-stitch">
                        <button class="quantity-btn-stitch minus">-</button>
                        <span class="quantity-value-stitch">1</span>
                        <button class="quantity-btn-stitch plus">+</button>
                    </div>
                    <button class="buy-button-stitch">COMPRAR</button>
                </div>

                <div class="product-card-stitch">
                    <div class="new-ribbon">¡NUEVO!</div>
                    <img src="./img/cuaderno3.png" alt="Planeador Stitch" class="product-image-stitch">
                    <h3 class="product-title-stitch">Planeador Stitch</h3>
                    <p class="product-price-stitch">$64.900</p>
                    <div class="quantity-control-stitch">
                        <button class="quantity-btn-stitch minus">-</button>
                        <span class="quantity-value-stitch">1</span>
                        <button class="quantity-btn-stitch plus">+</button>
                    </div>
                    <button class="buy-button-stitch">COMPRAR</button>
                </div>

                <div class="product-card-stitch">
                    <div class="new-ribbon">¡NUEVO!</div>
                    <img src="./img/cuader25.webp" alt="Agenda 7 materias para niña" class="product-image-stitch">
                    <h3 class="product-title-stitch">Agenda 7 materias para niña</h3>
                    <p class="product-price-stitch">$64.900</p>
                    <div class="quantity-control-stitch">
                        <button class="quantity-btn-stitch minus">-</button>
                        <span class="quantity-value-stitch">1</span>
                        <button class="quantity-btn-stitch plus">+</button>
                    </div>
                    <button class="buy-button-stitch">COMPRAR</button>
                </div>

                <div class="product-card-stitch">
                    <div class="new-ribbon">¡NUEVO!</div>
                    <img src="./img/cuader26.jpg" alt="Agenda 7 materias para niño" class="product-image-stitch">
                    <h3 class="product-title-stitch">Agenda 7 materias para niño</h3>
                    <p class="product-price-stitch">$64.900</p>
                    <div class="quantity-control-stitch">
                        <button class="quantity-btn-stitch minus">-</button>
                        <span class="quantity-value-stitch">1</span>
                        <button class="quantity-btn-stitch plus">+</button>
                    </div>
                    <button class="buy-button-stitch">COMPRAR</button>
                </div>

                <div class="product-card-stitch">
                    <div class="new-ribbon">¡NUEVO!</div>
                    <img src="./img/cuaderno4.png" alt="Agenda 7 materias universitario" class="product-image-stitch">
                    <h3 class="product-title-stitch">Agenda 7 materias universitario</h3>
                    <p class="product-price-stitch">$64.900</p>
                    <div class="quantity-control-stitch">
                        <button class="quantity-btn-stitch minus">-</button>
                        <span class="quantity-value-stitch">1</span>
                        <button class="quantity-btn-stitch plus">+</button>
                    </div>
                    <button class="buy-button-stitch">COMPRAR</button>
                </div>
            </div>
        </section>
    </main>
    
    <footer>
        <p>© 2025 Papelería Almendra - Todos los derechos reservados</p>
    </footer>

    <script>
        document.querySelectorAll('.quantity-btn-stitch').forEach(button => {
            button.addEventListener('click', function() {
                const isPlus = this.classList.contains('plus');
                const quantityElement = this.parentElement.querySelector('.quantity-value-stitch');
                let quantity = parseInt(quantityElement.textContent);
                
                if (isPlus) {
                    quantity++;
                } else if (quantity > 1) {
                    quantity--;
                }
                
                quantityElement.textContent = quantity;
            });
        });

        document.querySelectorAll('.buy-button-stitch').forEach(button => {
            button.addEventListener('click', function() {
                const productCard = this.closest('.product-card-stitch');
                const productName = productCard.querySelector('.product-title-stitch').textContent;
                const productPrice = productCard.querySelector('.product-price-stitch').textContent;
                const quantity = productCard.querySelector('.quantity-value-stitch').textContent;
                
                alert(`Añadido al carrito: ${quantity} x ${productName} (${productPrice})`);
            });
        });
    </script>
</body>
</html>