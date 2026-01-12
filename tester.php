<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "teste";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Falha na ligação: " . $conn->connect_error);
} else {
    echo "Ligação bem-sucedida!";
}
?>
