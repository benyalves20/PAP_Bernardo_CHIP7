<?php
// ligação à BD
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "teste";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Falha na ligação: " . $conn->connect_error);

// Apagar cliente (via POST)
$delete_email = filter_input(INPUT_POST, 'delete_email', FILTER_VALIDATE_EMAIL);
if ($delete_email) {
    $stmt_del = $conn->prepare("DELETE FROM ficha_cliente WHERE email = ?");
    $stmt_del->bind_param("s", $delete_email);
    $stmt_del->execute();
    $stmt_del->close();
    // redireciona para a própria página para evitar re-submits
    header("Location: tabela_clientes.php");
    exit();
}

// Query: clientes + contagem de artigos
$sql = "SELECT c.nome, c.email, c.n_telemovel, c.nif, 
               COUNT(a.nome_artigo) AS num_artigos
        FROM ficha_cliente c
        LEFT JOIN ficha_artigo a ON c.email = a.email_cliente
        GROUP BY c.email";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Clientes e Artigos</title>
    <style>
        .header .logo {
            position: absolute;
            top: 0;
            right: 0;
            width: 180px;
            height: auto;
        }
        table { border-collapse: collapse; width: 90%; margin: 50px auto; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background: #4169E1; color: white; }
        tr:hover { background: #f2f2f2; }
        a { text-decoration: none; color: #007bff; }
        a:hover { text-decoration: underline; }
        button {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 2px;
            background: #4169E1;
            color: white;
        }
        button:hover { background: #ADD8E6; color: black; }
        .edit { background: #ffc107; color: white; }
        .delete { background: #dc3545; color: white; }
        form.inline { display:inline; margin:0; padding:0; }
    </style>
</head>
<body>
    <div class="header">
        <img src="logo.jpg" alt="Logo" class="logo">
    </div>
    <h2 style="text-align:center;">Clientes e nº de Artigos</h2>
    <table>
        <tr>
            <th>Nome</th>
            <th>Email</th>
            <th>Telemóvel</th>
            <th>NIF</th>
            <th>Nº de Artigos</th>
            <th>Ações</th>
        </tr>
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $nome = htmlspecialchars($row['nome']);
                $email = htmlspecialchars($row['email']);
                $telemovel = htmlspecialchars($row['n_telemovel']);
                $nif = htmlspecialchars($row['nif']);
                $num_artigos = (int)$row['num_artigos'];
                $email_url = urlencode($row['email']);
                echo "<tr>
                        <td><a href='artigos_cliente.php?email={$email_url}'>{$nome}</a></td>
                        <td>{$email}</td>
                        <td>{$telemovel}</td>
                        <td>{$nif}</td>
                        <td>{$num_artigos}</td>
                        <td>
                            <a href='editar_cliente.php?email={$email_url}'><button class='edit'>Editar</button></a>
                            <!-- Apagar via POST para maior segurança -->
							<a href='tabela_clientes.php?delete_id=".$row['email']."'>
							

                            <form class='inline' method='post' action='tabela_clientes.php' onsubmit=\"return confirm('Tem a certeza que quer apagar este cliente?');\">
                                <input type='hidden' name='delete_email' value='".htmlspecialchars($row['email'])."'>
                                <button type='submit' class='delete'>Apagar</button>
                            </form>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>Nenhum cliente encontrado</td></tr>";
        }
        $conn->close();
        ?>
    </table>

    <center>
        <button onclick="window.location='inserir_artigo.php'">Inserir Novo Artigo</button>
        <button onclick="window.location='tabela_artigos.php'">Tabela dos Artigos</button>
        <button onclick="window.location='inserir_cliente.php'">Inserir Novo Cliente</button>
    </center>
</body>
</html>
