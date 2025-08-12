<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro</title>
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
            --color-error: #ff85a2;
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
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            background-image: linear-gradient(to bottom right, #f8f4ff, #fff4f8);
        }

        .logo-container {
            margin-bottom: 20px;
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

        .container {
            background-color: white;
            border-radius: 12px;
            box-shadow: var(--sombra);
            padding: 30px;
            width: 100%;
            max-width: 500px;
            border: 1px solid var(--color-borde);
            transition: var(--transicion);
        }

        .container:hover {
            box-shadow: 0 6px 20px rgba(146, 124, 166, 0.2);
        }

        h2 {
            color: var(--color-primario);
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.8rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--color-primario);
            font-weight: 500;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="password"],
        input[type="date"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--color-borde);
            border-radius: 8px;
            font-size: 1rem;
            background-color: #fdfaff;
            transition: var(--transicion);
        }

        input:focus {
            border-color: var(--color-primario);
            outline: none;
            box-shadow: 0 0 0 3px rgba(163, 139, 191, 0.2);
        }

        input::placeholder {
            color: var(--color-texto-claro);
            opacity: 0.7;
        }

        .error-message {
            color: var(--color-error);
            font-size: 0.8rem;
            margin-top: 5px;
            display: none;
        }

        button[type="submit"] {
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

        button[type="submit"]:hover {
            background-color: var(--color-boton-hover);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .container {
                padding: 25px;
            }
            
            h2 {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .logo-container img {
                height: 70px;
            }
            
            .container {
                padding: 20px;
            }
            
            input[type="text"],
            input[type="email"],
            input[type="tel"],
            input[type="password"],
            input[type="date"] {
                padding: 10px 12px;
            }
            
            button[type="submit"] {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="logo-container">
        <a href="PRINCIPAL.html">
            <img src="./img/logoeditado.png" alt="Logo Papelería Almendra">
        </a>
    </div>

    <div class="container">
        <h2>Regístrate</h2>
        <form id="registrationForm" action="#" method="post">
            <div class="form-group">
                <label for="nombre">Nombre Completo:</label>
                <input type="text" id="nombre" name="nombre" placeholder="Escribe tu nombre completo" required>
                <div class="error-message" id="nombreError">El nombre es requerido.</div>
            </div>

            <div class="form-group">
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" placeholder="ejemplo@dominio.com" required>
                <div class="error-message" id="emailError">Ingresa un correo electrónico válido.</div>
            </div>

            <div class="form-group">
                <label for="identidad">Número de Identidad:</label>
                <input type="text" id="identidad" name="identidad" placeholder="Ej: 1020304050" required>
                <div class="error-message" id="identidadError">El número de identidad es requerido y debe ser numérico.</div>
            </div>

            <div class="form-group">
                <label for="telefono">Número de Teléfono:</label>
                <input type="tel" id="telefono" name="telefono" placeholder="Ej: 3001234567" required>
                <div class="error-message" id="telefonoError">El número de teléfono es requerido y debe ser válido (7-15 dígitos).</div>
            </div>

            <div class="form-group">
                <label for="fechaNacimiento">Fecha de Nacimiento:</label>
                <input type="date" id="fechaNacimiento" name="fechaNacimiento" required>
                <div class="error-message" id="fechaNacimientoError">La fecha de nacimiento es requerida y debes ser mayor de 18 años.</div>
            </div>

            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres" required>
                <div class="error-message" id="passwordError">La contraseña debe tener al menos 8 caracteres.</div>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirmar Contraseña:</label>
                <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Repite tu contraseña" required>
                <div class="error-message" id="confirmPasswordError">Las contraseñas no coinciden.</div>
            </div>

            <div class="form-group">
                <button type="submit">Crear Cuenta</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('registrationForm').addEventListener('submit', function(event) {
            event.preventDefault(); 

            let isValid = true;
            document.querySelectorAll('.error-message').forEach(function(el) {
                el.style.display = 'none';
            });

            const nombreInput = document.getElementById('nombre');
            if (nombreInput.value.trim() === '') {
                document.getElementById('nombreError').style.display = 'block';
                isValid = false;
            }
            const emailInput = document.getElementById('email');
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailInput.value.trim() === '' || !emailPattern.test(emailInput.value)) {
                document.getElementById('emailError').style.display = 'block';
                isValid = false;
            }

            const identidadInput = document.getElementById('identidad');
            const identidadPattern = /^\d+$/; 
            if (identidadInput.value.trim() === '' || !identidadPattern.test(identidadInput.value)) {
                document.getElementById('identidadError').style.display = 'block';
                isValid = false;
            }

            const telefonoInput = document.getElementById('telefono');
            const telefonoPattern = /^\d{7,15}$/;
            if (telefonoInput.value.trim() === '' || !telefonoPattern.test(telefonoInput.value)) {
                document.getElementById('telefonoError').style.display = 'block';
                isValid = false;
            }

            const fechaNacimientoInput = document.getElementById('fechaNacimiento');
            if (fechaNacimientoInput.value.trim() === '') {
                document.getElementById('fechaNacimientoError').style.display = 'block';
                isValid = false;
            } else {
                const dob = new Date(fechaNacimientoInput.value);
                const today = new Date();
                const age = today.getFullYear() - dob.getFullYear();
                const m = today.getMonth() - dob.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                    age--;
                }
                if (age < 18) { 
                    document.getElementById('fechaNacimientoError').textContent = 'Debes tener al menos 18 años.';
                    document.getElementById('fechaNacimientoError').style.display = 'block';
                    isValid = false;
                }
            }

            const passwordInput = document.getElementById('password');
            if (passwordInput.value.length < 8) {
                document.getElementById('passwordError').style.display = 'block';
                isValid = false;
            }

            const confirmPasswordInput = document.getElementById('confirmPassword');
            if (confirmPasswordInput.value !== passwordInput.value) {
                document.getElementById('confirmPasswordError').style.display = 'block';
                isValid = false;
            }

            if (isValid) {
                alert('¡Registro exitoso! Tus datos están listos para ser procesados.');
            }
        });
    </script>
</body>
</html>