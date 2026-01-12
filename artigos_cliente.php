<?php
if (!isset($_GET['email'])) {
    die("Cliente não especificado!");
}

$email_cliente = $_GET['email'];

// ligação à BD
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "teste";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Falha na ligação: " . $conn->connect_error);

// query artigos do cliente
$stmt = $conn->prepare("SELECT id, nome_artigo, estado_do_artigo FROM ficha_artigo WHERE email_cliente = ?");
$stmt->bind_param("s", $email_cliente);
$stmt->execute();
$result = $stmt->get_result();
?>


<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Artigos do Cliente</title>
    <style>
		.header .logo {
            position: absolute;
            top: 0;
            right: 0;
            width: 180px; /* ajusta o tamanho da imagem */
            height: auto;
        }
        table { border-collapse: collapse; width: 60%; margin: 50px auto; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background: #4169E1; color: white; }
        tr:hover { background: #f2f2f2; }
        a { display: block; text-align: center; margin-top: 20px; color: #007bff; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Artigos do Cliente: <?php echo htmlspecialchars($email_cliente); ?></h2>
    <table>
        <tr>
            <th>ID</th>
			<th>Nome do Artigo</th>
            <th>Estado do Artigo</th>
			
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
						<td>".htmlspecialchars($row['id'])."</td>
                        <td>".htmlspecialchars($row['nome_artigo'])."</td>
                        <td>".htmlspecialchars($row['estado_do_artigo'])."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='2'>Nenhum artigo encontrado para este cliente</td></tr>";
        }
        $stmt->close();
        $conn->close();
        ?>
    </table>
    <a href="tabela_cliente.php">Voltar à lista de clientes</a>
</body>
</html>

