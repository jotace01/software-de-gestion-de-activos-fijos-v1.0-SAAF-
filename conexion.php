<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "saaf";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Con check después del texto
echo '<div style="color: #28a745; font-size: 18px; font-weight: bold; margin: 10px;">
        <span style="vertical-align: middle;">SAAF</span>
        <span style="font-size: 28px; vertical-align: middle; margin-left: 10px;">✓</span>
      </div>';
