<?php 
// Ligação à base de dados
$servername = "localhost";
$username = "root";     // username MySQL
$password = "";         // password MySQL
$dbname = "teste";      // a tua base de dados

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar ligação
if ($conn->connect_error) {
    die("Falha na ligação: " . $conn->connect_error);
}

// Se o form for submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $n_telemovel = trim($_POST['n_telemovel']);
    $nif = trim($_POST['nif']);

    // Preparar statement (para evitar SQL Injection)
    $stmt = $conn->prepare("INSERT INTO ficha_cliente (nome, email, n_telemovel, nif) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nome, $email, $n_telemovel, $nif);

    if ($stmt->execute()) {
        echo "<script>alert('Cliente inserido com sucesso!');</script>";
    } else {
        echo "Erro: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Inserção Ficha Cliente</title>
    <style>
	 .header .logo {
            position: absolute;
            top: 0;
            right: 0;
            width: 180px; /* ajusta o tamanho da imagem */
            height: auto;
        }
        body {
            font-family: bodoni, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        form {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
            width: 350px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #aaa;
            border-radius: 5px;
        }
        button {
            background: #4169E1;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #ADD8E6;
        }
    </style>
    <script>

        function validarFormulario() {
            let email = document.forms["clienteForm"]["email"].value;
            let telemovel = document.forms["clienteForm"]["n_telemovel"].value;
            let nif = document.forms["clienteForm"]["nif"].value;

            // Valida email
            let regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!regexEmail.test(email)) {
                alert("Introduza um email válido!");
                return false;
            }

            // Valida nº telemóvel (9 dígitos)
            if (!/^\d{9}$/.test(telemovel)) {
                alert("O número de telemóvel deve ter 9 dígitos!");
                return false;
            }

            // Valida NIF (9 dígitos)
            if (!/^\d{9}$/.test(nif)) {
                alert("O NIF deve ter 9 dígitos!");
                return false;
            }

            return true;
        }
    </script>
</head>
<body>
	<div class="header">
        
        <img src="logo.jpg" alt="Logo" class="logo">
    </div>
    <form name="clienteForm" method="POST" onsubmit="return validarFormulario();">
        <h2>Inserir Cliente</h2>
        <input type="text" name="nome" placeholder="Nome" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="n_telemovel" placeholder="Nº Telemóvel (9 dígitos)" required>
        <input type="text" name="nif" placeholder="NIF (9 dígitos)" required>
        <button type="submit">Inserir</button>
    </form>
</body>
</html>
