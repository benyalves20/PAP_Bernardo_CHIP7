<?php
// ligação à BD
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "teste";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Falha na ligação: " . $conn->connect_error);

// Verificar se foi passado um email
if (!isset($_GET['email'])) {
    die("Cliente não encontrado!");
}

$email_cliente = $_GET['email'];

// Se o formulário foi submetido -> atualizar cliente
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telemovel = $_POST['n_telemovel'];
    $nif = $_POST['nif'];

    $stmt = $conn->prepare("UPDATE ficha_cliente SET nome=?, email=?, n_telemovel=?, nif=? WHERE email=?");
    $stmt->bind_param("sssss", $nome, $email, $telemovel, $nif, $email_cliente);

    if ($stmt->execute()) {
        header("Location: tabela_clientes.php");
        exit();
    } else {
        echo "Erro ao atualizar: " . $stmt->error;
    }
    $stmt->close();
}

// Buscar dados do cliente
$stmt = $conn->prepare("SELECT * FROM ficha_cliente WHERE email=?");
$stmt->bind_param("s", $email_cliente);
$stmt->execute();
$result = $stmt->get_result();
$cliente = $result->fetch_assoc();

if (!$cliente) {
    die("Cliente não encontrado!");
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
    <style>
		.header .logo {
            position: absolute;
            top: 0;
            right: 0;
            width: 180px; /* ajusta o tamanho da imagem */
            height: auto;
        }
        body { font-family: bodoni, sans-serif; background: #f9f9f9; }
        .container {
            width: 400px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #ccc;
        }
        h2 { text-align: center; color: #4169E1; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input {
            width: 100%; padding: 8px; margin-top: 5px;
            border: 1px solid #ccc; border-radius: 5px;
        }
        button {
            margin-top: 15px; padding: 10px;
            width: 100%; border: none; border-radius: 5px;
            background: #4169E1; color: white; cursor: pointer;
        }
        button:hover { background: #27408B; }
        .back {
            display: block; margin-top: 10px;
            text-align: center; color: #007bff; text-decoration: none;
        }
        .back:hover { text-decoration: underline; }
    </style>
</head>
<body>
			<div class="header">
        
        <img src="logo.jpg" alt="Logo" class="logo">
    </div>
    <div class="container">
        <h2>Editar Cliente</h2>
        <form method="POST">
            <label>Nome:</label>
            <input type="text" name="nome" value="<?php echo htmlspecialchars($cliente['nome']); ?>" required>

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($cliente['email']); ?>" required>

            <label>Telemóvel:</label>
            <input type="text" name="n_telemovel" value="<?php echo htmlspecialchars($cliente['n_telemovel']); ?>" required>

            <label>NIF:</label>
            <input type="text" name="nif" value="<?php echo htmlspecialchars($cliente['nif']); ?>" required>

            <button type="submit">Guardar Alterações</button>
        </form>
        <a class="back" href="tabela_cliente.php">← Voltar</a>
    </div>
</body>
</html>
