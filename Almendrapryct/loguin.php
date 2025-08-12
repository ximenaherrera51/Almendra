<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Papelería Almendra</title>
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
            --color-enlace: #9b8fb2;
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
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            background-image: linear-gradient(to bottom right, #f8f4ff, #fff4f8);
        }

        .logo-container {
            margin-bottom: 30px;
            text-align: center;
        }

        .logo-container a {
            display: inline-block;
        }

        .logo-container img {
            height: 80px;
            transition: var(--transicion);
        }

        .logo-container img:hover {
            transform: scale(1.05) rotate(-5deg);
        }

        .login-container {
            background-color: white;
            padding: 35px 30px;
            border-radius: 12px;
            box-shadow: var(--sombra);
            width: 100%;
            max-width: 400px;
            border: 1px solid var(--color-borde);
            transition: var(--transicion);
        }

        .login-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(146, 124, 166, 0.15);
        }

        h2 {
            color: var(--color-primario);
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.8rem;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--color-primario);
            font-size: 0.95rem;
            font-weight: 500;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--color-borde);
            border-radius: 8px;
            font-size: 1rem;
            background-color: #fdfaff;
            transition: var(--transicion);
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: var(--color-primario);
            outline: none;
            box-shadow: 0 0 0 3px rgba(163, 139, 191, 0.2);
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: var(--color-boton);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transicion);
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background-color: var(--color-boton-hover);
            transform: translateY(-2px);
        }

        .forgot-password {
            margin-top: 20px;
            text-align: center;
        }

        .forgot-password a {
            color: var(--color-enlace);
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transicion);
        }

        .forgot-password a:hover {
            color: var(--color-primario);
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .login-container {
                padding: 30px 25px;
            }
            
            h2 {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .logo-container img {
                height: 70px;
            }
            
            .login-container {
                padding: 25px 20px;
            }
            
            input[type="text"],
            input[type="password"] {
                padding: 10px 12px;
            }
            
            input[type="submit"] {
                padding: 10px;
            }
            
            body {
                padding: 15px;
                background-image: none;
                background-color: var(--color-fondo);
            }
        }
    </style>
    <link rel="icon" href="./img/logoeditado.png" sizes="55x55">
</head>
<body>
    <div class="logo-container">
        <a href="PRINCIPAL.html">
            <img src="./img/logoeditado.png" alt="Logo Papelería Almendra">
        </a>
    </div>

    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <form action="/login" method="post">
            <div class="form-group">
                <label for="username">Usuario:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <input type="submit" value="Entrar">
            </div>
        </form>
        <div class="forgot-password">
            <a href="#">¿Olvidaste tu contraseña?</a>
        </div>
    </div>
</body>
</html>