<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "proyecto";

$conn = new mysqli($host, $user, $password, $database);
if($conn->connect_error){
    die("Conexión fallida: " . $conn->connect_error);
}

$sql = "SELECT * FROM viajes ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Consultar Viajes</title>
<style>
body { font-family: Arial, sans-serif; background: #eef2f3; margin:0; padding:0; }
header { background:#0073aa; color:white; padding:20px; text-align:center; }
h1 { margin:0; }
.container { max-width:1000px; margin:30px auto; background:white; padding:20px; border-radius:12px; box-shadow:0 0 15px rgba(0,0,0,0.1); }
table { width:100%; border-collapse: collapse; margin-top:20px; font-size:14px; }
table, th, td { border:1px solid #ccc; }
th, td { padding:10px; text-align:center; }
th { background:#0073aa; color:white; }
.btn-regresar {
    display: inline-block;
    padding: 10px 20px;
    background: #0073aa;
    color: white;
    font-weight: bold;
    text-decoration: none;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
    font-size: 14px;
    margin-bottom: 10px;
}
.btn-regresar:hover { background: #005f8d; transform: scale(1.05); }

.btn-accion {
    padding: 6px 12px;
    border: none;
    border-radius:6px;
    color:white;
    cursor:pointer;
    font-weight:bold;
    font-size:13px;
    margin:2px;
}
.btn-eliminar { background:#e74c3c; }
.btn-eliminar:hover { background:#c0392b; }
.btn-modificar { background:#27ae60; }
.btn-modificar:hover { background:#1e8449; }
</style>
</head>
<body>

<header>
  <h1>Consultar Viajes</h1>
</header>

<div style="text-align:center; margin-top:20px;">
    <a href="index.html" class="btn-regresar">← Regresar al inicio</a>
</div>

<div class="container">
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Lugar</th>
            <th>N° Boletos</th>
            <th>Adultos</th>
            <th>Niños</th>
            <th>Hotel</th>
            <th>Tipo</th>
            <th>Subtotal</th>
            <th>IVA</th>
            <th>Total</th>
            <th>Acciones</th>
        </tr>
        <?php
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['nombre']}</td>
                        <td>{$row['lugar']}</td>
                        <td>{$row['no_bol']}</td>
                        <td>{$row['bola']}</td>
                        <td>{$row['boln']}</td>
                        <td>{$row['hotel']}</td>
                        <td>{$row['tipo']}</td>
                        <td>$".number_format($row['subtotal'],2)."</td>
                        <td>$".number_format($row['iva'],2)."</td>
                        <td>$".number_format($row['total'],2)."</td>
                        <td>
                            <a class='btn-accion btn-modificar' href='modificar.php?id={$row['id']}'>Modificar</a>
                            <a class='btn-accion btn-eliminar' href='eliminar.php?id={$row['id']}' onclick=\"return confirm('¿Seguro que quieres eliminar este registro?');\">Eliminar</a>
                        </td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='12'>No hay registros disponibles</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</div>

</body>
</html>
