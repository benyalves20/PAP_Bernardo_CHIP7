<?php
// ligação à BD
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "teste";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Falha na ligação: " . $conn->connect_error);

// Verifica se o ID foi passado
if (!isset($_GET['id'])) {
    die("Artigo não especificado!");
}

$id = $_GET['id'];

// Se o form for submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_artigo   = trim($_POST['nome_do_artigo']);
    $n_serie       = trim($_POST['n_serie']);
    $estado        = trim($_POST['estado_do_artigo']);
    $notas         = trim($_POST['notas']);
    $avarias       = trim($_POST['avarias']);
    $data          = trim($_POST['data']);
    $email_cliente = trim($_POST['email_cliente']);

    // Verificar se o email existe na ficha_cliente
    $stmt_check = $conn->prepare("SELECT COUNT(*) FROM ficha_cliente WHERE email = ?");
    $stmt_check->bind_param("s", $email_cliente);
    $stmt_check->execute();
    $stmt_check->bind_result($count);
    $stmt_check->fetch();
    $stmt_check->close();

    if ($count == 0) {
        echo "<script>alert('O email não existe. É obrigatório criar uma ficha de cliente!');</script>";
    } else {
        // Atualizar artigo
        $stmt_update = $conn->prepare(
            "UPDATE ficha_artigo SET nome_artigo=?, n_serie=?, estado_do_artigo=?, notas=?, avarias=?, data=?, email_cliente=? WHERE id=?"
        );
        $stmt_update->bind_param("sssssssi", $nome_artigo, $n_serie, $estado, $notas, $avarias, $data, $email_cliente, $id);
        if ($stmt_update->execute()) {
            echo "<script>alert('Artigo atualizado com sucesso!'); window.location='tabela_artigos.php';</script>";
        } else {
            echo "Erro: " . $stmt_update->error;
        }
        $stmt_update->close();
    }
}

// Buscar dados do artigo
$stmt = $conn->prepare("SELECT nome_artigo, n_serie, estado_do_artigo, notas, avarias, data, email_cliente FROM ficha_artigo WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($nome_artigo, $n_serie, $estado, $notas, $avarias, $data, $email_cliente);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Editar Artigo</title>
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
            width: 400px;
        }
        input, select, textarea {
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
            let email = document.forms["editarForm"]["email_cliente"].value;
            let nome  = document.forms["editarForm"]["nome_do_artigo"].value;
            let data  = document.forms["editarForm"]["data"].value;

            if (nome.trim() === "") { alert("Introduza o nome do artigo!"); return false; }
            if (data === "") { alert("Introduza a data!"); return false; }
            if (email.trim() === "") { alert("Introduza o email do cliente!"); return false; }
            return true;
        }
    </script>
</head>
<body>
	<div class="header">
       
        <img src="logo.jpg" alt="Logo" class="logo">
    </div>
    <form name="editarForm" method="POST" onsubmit="return validarFormulario();">
        <h2>Editar Artigo</h2>
        <input type="text" name="nome_do_artigo" value="<?php echo htmlspecialchars($nome_artigo); ?>" required>
        <input type="text" name="n_serie" value="<?php echo htmlspecialchars($n_serie); ?>" placeholder="Número de Série" required>
        <select name="estado_do_artigo">
            <option value="entregue na loja" <?php if($estado=='entregue na loja') echo 'selected'; ?>>Entregue na loja</option>
            <option value="a arranjar..." <?php if($estado=='a arranjar...') echo 'selected'; ?>>A arranjar...</option>
            <option value="pronto" <?php if($estado=='pronto') echo 'selected'; ?>>Pronto</option>
            <option value="entregue ao cliente" <?php if($estado=='entregue ao cliente') echo 'selected'; ?>>Entregue ao cliente</option>
        </select>
        <textarea name="notas" placeholder="Notas sobre o artigo" required><?php echo htmlspecialchars($notas); ?></textarea>
        <textarea name="avarias" placeholder="Algum defeito?" required><?php echo htmlspecialchars($avarias); ?></textarea>
        <input type="date" name="data" value="<?php echo $data; ?>" required>
        <input type="email" name="email_cliente" value="<?php echo htmlspecialchars($email_cliente); ?>" required>
        <button type="submit">Atualizar Artigo</button>
    </form>
</body>
</html>
