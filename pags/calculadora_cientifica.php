<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>2. Calculadora Científica</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-dark">
    <nav class="navbar navbar-expand-lg bg-black border-bottom border-secondary mb-4">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="../index.html">BIENVENIDO</a>

            <div class="navbar-nav me-auto">
                <a class="nav-link text-light" href="calculadora_basica.php">1. Calculadora</a>
                <a class="nav-link text-light" href="calculadora_cientifica.php">2. Científica</a>
                <a class="nav-link text-light" href="mayoria_edad.php">3. Edad</a>
                <a class="nav-link text-light" href="numeros.php">4. Números</a>
                <a class="nav-link text-info fw-bold" href="cambio_password.php">5. Contraseña</a>
            </div>

            <!-- perfil -->
            <div class="d-flex align-items-center">
                <?php if (isset($_SESSION['usuario'])): ?>
                    <span class="text-white me-3 d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-person-circle me-2" viewBox="0 0 16 16">
                            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                            <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                        </svg>
                        <?php echo $_SESSION['usuario']; ?>
                    </span>
                    
                    <?php if ($_SESSION['usuario'] === 'Admin'): ?>
                        <a class="nav-link text-warning fw-bold me-3" href="ver_log.php">Logs</a>
                    <?php endif; ?>

                    <a class="nav-link text-danger fw-bold" href="../PHP/cerrar_sesion.php">Salir</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>2. Calculadora Científica</h1>
        <div id="resultado" class="alert alert-info mt-3" style="display: none;"></div>

        <form id="formulario">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Número 1, base:</label>
                    <input type="number" step="any" id="num1" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Número 2, exponente:</label>
                    <input type="number" step="any" id="num2" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Calcular</button>
        </form>
    </div>

    <script>
        document.getElementById("formulario").onsubmit = function(evento) 
            {
            evento.preventDefault();
            var n1 = document.getElementById("num1").value;
            var n2 = document.getElementById("num2").value;

            var peticion = new XMLHttpRequest();
            peticion.open("POST", "../PHP/ej2_cientifica.php", true);
            peticion.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            
            peticion.onload = function() 
                {
                var caja = document.getElementById("resultado");
                caja.style.display = "block";
                caja.innerHTML = peticion.responseText;
                
                if(peticion.responseText.indexOf("Error") !== -1) 
                    {
                    caja.className = "alert alert-danger mt-3";
                    } 
                    else 
                        {
                        caja.className = "alert alert-info mt-3";
                        }
                };
            peticion.send("num1=" + n1 + "&num2=" + n2);
            };
    </script>
</body>
</html>