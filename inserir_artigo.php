<?php
// ligação à BD
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "teste";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Falha na ligação: " . $conn->connect_error);

// Se o form for submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome_artigo   = trim($_POST['nome_do_artigo']);
    $n_serie       = trim($_POST['n_serie']);
    $estado        = trim($_POST['estado_do_artigo']);
    $data          = trim($_POST['data']);
    $email_cliente = trim($_POST['email_cliente']);
    $notas         = trim($_POST['notas']);
    $avarias       = trim($_POST['avarias']);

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

        // Inserir artigo
        $stmt_insert = $conn->prepare("
            INSERT INTO ficha_artigo 
            (nome_artigo, n_serie, estado_do_artigo, data, email_cliente, notas, avarias)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt_insert->bind_param("sssssss", 
            $nome_artigo, 
            $n_serie, 
            $estado, 
            $data, 
            $email_cliente, 
            $notas, 
            $avarias
        );

        if ($stmt_insert->execute()) {

            // obter ID
            $novo_id = $stmt_insert->insert_id;

            echo "<script>
                    alert('Artigo inserido com sucesso!');
                    window.location='recibo.php?id=$novo_id';
                  </script>";

        } else {
            echo 'Erro: ' . $stmt_insert->error;
        }

        $stmt_insert->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Inserir Artigo</title>
<style>
.header .logo {
    position: absolute;
    top: 0;
    right: 0;
    width: 180px;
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
    border-radius: 15px;
    cursor: pointer;
}
button:hover {
    background: #ADD8E6;
}
</style>

<script>
function validarFormulario() {
    let email = document.forms["artigoForm"]["email_cliente"].value;
    let nome  = document.forms["artigoForm"]["nome_do_artigo"].value;
    let data  = document.forms["artigoForm"]["data"].value;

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

<center>
<form name="artigoForm" method="POST" onsubmit="return validarFormulario();">
    <h2>Inserir Artigo</h2>

    <input type="text" name="nome_do_artigo" placeholder="Nome do Artigo" required>
    <input type="text" name="n_serie" placeholder="Número de Série do Artigo" required>

    <select name="estado_do_artigo">
        <option value="entregue na loja" selected>Entregue na loja</option>
        <option value="a arranjar...">A arranjar...</option>
        <option value="pronto">Pronto</option>
        <option value="entregue ao cliente">Entregue ao cliente</option>
    </select>

    <textarea name="notas" placeholder="Notas sobre o artigo" required></textarea>
    <textarea name="avarias" placeholder="Algum defeito?" required></textarea>

    <input type="date" name="data" required>
    <input type="email" name="email_cliente" placeholder="Email do Cliente" required>

    <button type="submit">Inserir Artigo</button>
</form>

<br>
<button onclick="window.location='ficha_cliente.php'">Criar Ficha Cliente</button>

</center>

</body>
</html>
