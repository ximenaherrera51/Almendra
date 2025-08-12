<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
    <style>
    header {
        background-color: #7A5C8E;
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .logo {
        display: flex;
        align-items: center;
        text-decoration: none;
    }
    
    .logo img {
        height: 50px;
        margin-right: 10px;
    }
    
    .logo h1 {
        color: white;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 1.5rem;
        margin: 0;
    }
    
    #productos {
        padding: 4rem 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        max-width: 1200px;
        margin: 0 auto;
    }
    .titulo-seccion {
        text-align: center;
        margin-bottom: 3rem;
    }
    .titulo-seccion h2 {
        font-size: 2.2rem;
        color: #7A5C8E;
        margin-bottom: 1rem;
        font-weight: 600;
    }
    .titulo-seccion p {
        color: #9B8FB2;
        font-size: 1.1rem;
    }
    .grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        padding: 0 1rem;
    }
    .tarjeta {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(146, 124, 166, 0.1);
        transition: all 0.3s ease;
        border: 1px solid #F0E0FF;
    }
    .tarjeta:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 25px rgba(146, 124, 166, 0.2);
    }
    .tarjeta-img {
        height: 250px;
        overflow: hidden;
        background: #F8E8FF;
    }
    .tarjeta-img img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: all 0.3s ease;
        padding: 20px;
    }
    .tarjeta:hover .tarjeta-img img {
        transform: scale(1.05);
    }
    .tarjeta-cont {
        padding: 1.5rem;
        text-align: center;
    }
    .tarjeta-cont h3 {
        color: #7A5C8E;
        margin-bottom: 1rem;
        font-size: 1.3rem;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .tarjeta-cont p {
        color: #4A4453;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .btn {
        display: inline-block;
        background: #a38bbf;
        color: white;
        padding: 0.7rem 1.5rem;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .btn:hover {
        background: #8e76aa;
        transform: translateY(-3px);
    }
    @media (max-width: 900px) {
        .grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 600px) {
        header {
            padding: 1rem;
        }
        .logo img {
            height: 40px;
        }
        .logo h1 {
            font-size: 1.2rem;
        }
        #productos {
            padding: 2rem 0;
        }
        .titulo-seccion h2 {
            font-size: 1.6rem;
        }
        .grid {
            grid-template-columns: 1fr;
            max-width: 400px;
            margin: 0 auto;
        }
        .tarjeta-img {
            height: 220px;
        }
    }
    </style>
</head>
<body>
    <header>
        <a href="PRINCIPAL.html" class="logo">
            <img src="./img/logoeditado.png" alt="Logo de la empresa">
            <h1>Papelería Creativa</h1>
        </a>
    </header>
    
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
                    <h3>Instrumentos de Escritura y Dibujo</h3>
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
                    <p>Material para Manualidades</p>
                    <a href="#" class="btn">Ver más</a>
                </div>
            </article>

            <article class="tarjeta">
                <div class="tarjeta-img">
                    <img src="./img/ser4.png" alt="Cuadernos">
                </div>
                <div class="tarjeta-cont">
                    <h3>Arte y Accesorios</h3>
                    <p>Variedad de marcas y diseños para todos los gustos.</p>
                    <a href="#" class="btn">Ver más</a>
                </div>
            </article>

            <article class="tarjeta">
                <div class="tarjeta-img">
                    <img src="./img/ser5.png" alt="Colores">
                </div>
                <div class="tarjeta-cont">
                    <h3>Tecnología Básica y Archivadores</h3>
                    <p>Las mejores marcas con variedad de colores.</p>
                    <a href="#" class="btn">Ver más</a>
                </div>
            </article>

            <article class="tarjeta">
                <div class="tarjeta-img">
                    <img src="./img/ser6.jpg" alt="Colores">
                </div>
                <div class="tarjeta-cont">
                    <h3>Servicios de impresión y fotocopias</h3>
                    <p>Las mejores marcas con variedad de colores.</p>
                    <a href="#" class="btn">Ver más</a>
                </div>
            </article>
        </div>
    </section>
</body>
</html>