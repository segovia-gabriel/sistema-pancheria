<?php
include("bd/conexion.php");

// Consultamos las tablas para armar los select
$provincias = $conn->query("SELECT * FROM provincia ORDER BY nombre_provincia");
$localidades = $conn->query("SELECT * FROM localidad ORDER BY nombre_localidad");
$generos = $conn->query("SELECT * FROM genero ORDER BY descripcion");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Cliente</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Logo centrado -->
    <div class="logo-container">
        <img src="img/logo.png" alt="Los Panchos de la Esquina" class="logo">
    </div>

    <!-- Botón cambio de tema -->
    <button class="theme-toggle" onclick="toggleTheme()">🌓</button>

    <div class="container">
        <h1>Nuevo Cliente</h1>
        <form action="guardar_cliente.php" method="POST">

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="apellido">Apellido:</label>
            <input type="text" id="apellido" name="apellido" required>

            <label for="dni">DNI:</label>
            <input type="number" id="dni" name="dni" required>

            <label for="telefono">Teléfono:</label>
            <input type="tel" id="telefono" name="telefono" pattern="[0-9]{7,15}" placeholder="Ej: 1122334455" required>

            <label for="direccion">Dirección:</label>
            <input type="text" id="direccion" name="direccion" required>

            <label for="id_provincia">Provincia:</label>
            <select id="id_provincia" name="id_provincia" required>
                <option value="">Seleccione...</option>
                <?php while($row = $provincias->fetch_assoc()) { ?>
                    <option value="<?= $row['id_provincia'] ?>"><?= $row['nombre_provincia'] ?></option>
                <?php } ?>
            </select>

            <label for="id_localidad">Localidad:</label>
            <select id="id_localidad" name="id_localidad" required>
                <option value="">Seleccione...</option>
                <?php while($row = $localidades->fetch_assoc()) { ?>
                    <option value="<?= $row['id_localidad'] ?>"><?= $row['nombre_localidad'] ?></option>
                <?php } ?>
            </select>

            <label for="codigo_postal">Código Postal:</label>
            <input type="text" id="codigo_postal" name="codigo_postal" pattern="[0-9]{4,6}" required>

            <label for="id_genero">Género:</label>
            <select id="id_genero" name="id_genero" required>
                <option value="">Seleccione...</option>
                <?php while($row = $generos->fetch_assoc()) { ?>
                    <option value="<?= $row['id_genero'] ?>"><?= $row['descripcion'] ?></option>
                <?php } ?>
            </select>

            <button type="submit">Guardar Cliente</button>
            <a href="index.html"><button type="button">Volver al menú</button></a>
        </form>

        <div id="successModal" class="modal">
            <div class="modal-content">
                <span class="close-btn" onclick="closeModal()">&times;</span>
                <h2>✅ Cliente agregado</h2>
                <p>El cliente fue registrado exitosamente.</p>
                <button onclick="closeModal()">Aceptar</button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        © 2025 - Proyecto realizado por Segovia Gabriel
    </footer>

    <script>
        // Aplica el tema guardado al cargar la página
        window.onload = function() {
            if (localStorage.getItem("theme") === "dark") {
                document.body.classList.add("dark-mode");
            }
        };

        // Cambia el tema y lo guarda
        function toggleTheme() {
            document.body.classList.toggle("dark-mode");
            if (document.body.classList.contains("dark-mode")) {
                localStorage.setItem("theme", "dark");
            } else {
                localStorage.setItem("theme", "light");
            }
        }
        
        function openModal() {
            document.getElementById("successModal").style.display = "flex";
        }

        function closeModal() {
            document.getElementById("successModal").style.display = "none";
        }

        // Si hay parámetro success en la URL, mostrar modal
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('success') === '1') {
                openModal();
                // limpia el parámetro para que no vuelva a abrir al recargar
                window.history.replaceState({}, document.title, "alta.php");
            }

            // 🔑 Mantener dark-mode entre páginas
            if (localStorage.getItem("theme") === "dark") {
                document.body.classList.add("dark-mode");
            }
        }
    </script>
</body>
</html>