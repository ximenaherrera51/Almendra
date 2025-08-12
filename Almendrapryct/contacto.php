<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Contacto - Papelería Almendra</title>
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
            --sombra: 0 4px 15px rgba(146, 124, 166, 0.1);
            --transicion: all 0.3s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--color-fondo);
            color: var(--color-texto);
            line-height: 1.6;
            background-image: linear-gradient(to bottom right, #f8f4ff, #fff4f8);
        }

        .logo-container {
            text-align: center;
            padding: 20px 0;
        }

        .logo-container a {
            display: inline-block;
        }

        .logo-container img {
            height: 80px;
            transition: var(--transicion);
        }

        .logo-container img:hover {
            transform: scale(1.05);
        }

        .form-container {
            display: flex;
            flex-direction: column;
            max-width: 1000px;
            margin: 0 auto 40px;
            background-color: #fffcf9;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--sombra);
            border: 1px solid var(--color-borde);
        }

        .image {
            height: 200px;
            background: url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
        }

        .form-content {
            padding: 30px;
        }

        h1 {
            color: var(--color-primario);
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.8rem;
        }

        form {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            color: var(--color-primario);
            font-weight: 500;
            font-size: 0.95rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="number"],
        textarea,
        select {
            padding: 12px 15px;
            border: 1px solid var(--color-borde);
            border-radius: 8px;
            font-size: 1rem;
            background-color: #fdfaff;
            transition: var(--transicion);
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: var(--color-boton);
            outline: none;
            box-shadow: 0 0 0 3px rgba(163, 139, 191, 0.2);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .radio-group {
            display: flex;
            gap: 15px;
            align-items: center;
            margin-top: 5px;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .radio-option label {
            color: var(--color-texto);
            font-weight: normal;
        }

        .button-container {
            grid-column: 1 / -1;
            text-align: center;
            margin-top: 10px;
        }

        input[type="submit"] {
            background-color: var(--color-boton);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transicion);
            font-weight: 500;
            width: 100%;
            max-width: 200px;
        }

        input[type="submit"]:hover {
            background-color: var(--color-boton-hover);
            transform: translateY(-2px);
        }

        @media (min-width: 768px) {
            .form-container {
                flex-direction: row;
                min-height: 600px;
            }
            
            .image {
                flex: 1;
                height: auto;
            }
            
            .form-content {
                flex: 1;
                padding: 40px;
            }
            
            form {
                grid-template-columns: 1fr 1fr;
            }
            
            .form-group:last-child,
            .radio-container,
            .button-container {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 480px) {
            .logo-container img {
                height: 70px;
            }
            
            .form-content {
                padding: 20px;
            }
            
            h1 {
                font-size: 1.5rem;
                margin-bottom: 20px;
            }
            
            body {
                padding: 10px;
                background-image: none;
            }
        }
    </style>
    <link rel="icon" href="./img/logoeditado.png" sizes="55x55">
</head>
<body>
    <div class="logo-container">
        <a href="./PRINCIPAL.html">
            <img src="./img/logoeditado.png" alt="Logo Papelería Almendra">
        </a>
    </div>

    <div class="form-container">
        <div class="image"></div>

        <div class="form-content">
            <h1>Formulario de Contacto</h1>
            <form action="#" method="POST">
                <div class="form-group">
                    <label for="nombre">Nombres Completos:</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>

                <div class="form-group">
                    <label for="email">Correo electrónico:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="numero">Número de teléfono:</label>
                    <input type="tel" id="numero" name="numero" required>
                </div>

                <div class="form-group">
                    <label for="edad">Edad:</label>
                    <input type="number" id="edad" name="edad" required>
                </div>

                <div class="form-group">
                    <label for="mensaje">Mensaje:</label>
                    <textarea id="mensaje" name="mensaje" required></textarea>
                </div>

                <div class="form-group">
                    <label for="sexo">Sexo:</label>
                    <select id="sexo" name="sexo">
                        <option value="mujer">Mujer</option>
                        <option value="hombre">Hombre</option>
                        <option value="indefinido">Indefinido</option>
                        <option value="prefiero-no-decirlo">Prefiero no decirlo</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>¿Deseas recibir notificaciones?</label>
                    <div class="radio-group">
                        <div class="radio-option">
                            <input type="radio" id="notificaciones_si" name="notificaciones" value="si" required>
                            <label for="notificaciones_si">Sí</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" id="notificaciones_no" name="notificaciones" value="no">
                            <label for="notificaciones_no">No</label>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="pais">País:</label>
                    <select id="pais" name="pais">
                        <option value="co">Colombia</option>
                        <option value="mx">México</option>
                        <option value="ec">Ecuador</option>
                        <option value="ar">Argentina</option>
                    </select>
                </div>

                <div class="button-container">
                    <input type="submit" value="Enviar">
                </div>
            </form>
        </div>
    </div>
</body>
</html>
