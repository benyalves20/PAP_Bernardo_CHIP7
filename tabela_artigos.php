<?php
// ligação à BD
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "teste";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Falha na ligação: " . $conn->connect_error);

// Apagar artigo se foi clicado
if (isset($_GET['delete_id'])) {
    $stmt_del = $conn->prepare("DELETE FROM ficha_artigo WHERE id = ?");
    $stmt_del->bind_param("i", $_GET['delete_id']);
    $stmt_del->execute();
    $stmt_del->close();
    header("Location: tabela_artigos.php");
    exit();
}

// Verifica se foi aplicado filtro
$filtro_estado = isset($_GET['estado']) ? $_GET['estado'] : "";

// Query com ou sem filtro
if ($filtro_estado && $filtro_estado != "todos") {
    $stmt = $conn->prepare("SELECT id, nome_artigo, estado_do_artigo, notas, data, email_cliente, n_serie, avarias FROM ficha_artigo WHERE estado_do_artigo = ?");
    $stmt->bind_param("s", $filtro_estado);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    $sql = "SELECT id, nome_artigo, estado_do_artigo, notas, data, email_cliente, n_serie, avarias FROM ficha_artigo";
    $result = $conn->query($sql);
}
?>

<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Lista de Artigos</title>
    <style>

        body {
            font-family: bodoni, sans-serif;
        }

        
        .header {
            position: relative;
            width: 90%;
            margin: 0 auto 20px auto;
            text-align: center;
        }

        .header .logo {
            position: absolute;
            top: 0;
            right: 0;
            width: 180px; /* ajusta o tamanho da imagem */
            height: auto;
        }

        table { 
            border-collapse: collapse; 
            width: 90%; 
            margin: 20px auto; 
        }
        th, td { 
            border: 1px solid #ccc; 
            padding: 10px; 
            text-align: center; 
        }
        th { 
            background: #4169E1; 
            color: white; 
        }
        tr:hover { 
            background: #f2f2f2; 
        }
        a { 
            text-decoration: none; 
            color: #007bff; 
        }
        a:hover { 
            text-decoration: underline; 
        }
        button {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 2px;
        }
        .edit { 
            background: #FFFFFF; 
            color: white; 
        }
        .delete { 
            background: #FFFFFF; 
            color: white; 
        }
        .filtro-form {
            text-align: center;
            margin: 20px;
        }
        select, .filtro-btn {
            padding: 8px 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
            margin: 0 5px;
        }
        .filtro-btn {
            background: #4169E1;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="header">
        
        <img src="logo.jpg" alt="Logo" class="logo">
    </div><br>

    <!-- Formulário de filtro -->
    <form method="GET" class="filtro-form">
        <label for="estado">Filtrar por estado:</label>
        <select name="estado" id="estado">
            <option value="todos" <?= $filtro_estado=="todos"?"selected":"" ?>>Todos</option>
            <option value="entregue na loja" <?= $filtro_estado=="entregue na loja"?"selected":"" ?>>Entregue na loja</option>
            <option value="a arranjar..." <?= $filtro_estado=="a arranjar..."?"selected":"" ?>>A arranjar...</option>
            <option value="pronto" <?= $filtro_estado=="pronto"?"selected":"" ?>>Pronto</option>
            <option value="entregue ao cliente" <?= $filtro_estado=="entregue ao cliente"?"selected":"" ?>>Entregue ao cliente</option>
        </select>
        <button type="submit" class="filtro-btn">Filtrar</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome do Artigo</th>
            <th>Estado do Artigo</th>
            <th>Notas sobre o Artigo</th>
            <th>Data Entrega</th>
            <th>Email do Cliente</th>
            <th>Número de Série</th>
            <th>Defeitos</th>
            <th>Ações</th>
        </tr>
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".htmlspecialchars($row['nome_artigo'])."</td>
                        <td>".htmlspecialchars($row['estado_do_artigo'])."</td>
                        <td>".htmlspecialchars($row['notas'])."</td>
                        <td>".$row['data']."</td>
                        <td><a href='artigos_cliente.php?email=".$row['email_cliente']."'>".$row['email_cliente']."</a></td>
                        <td>".htmlspecialchars($row['n_serie'])."</td>
                        <td>".htmlspecialchars($row['avarias'])."</td>
                        <td>
                            <a href='editar_artigo.php?id=".$row['id']."'><button class='edit'>✏️</button></a>
                            <a href='tabela_artigos.php?delete_id=".$row['id']."' onclick=\"return confirm('Tem a certeza que quer apagar este artigo?');\">
                                <button class='delete'>❌</button>
                            </a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='9'>Nenhum artigo encontrado</td></tr>";
        }
        $conn->close();
        ?>
    </table>

    <center>
        <button onclick="window.location='tabela_cliente.php'"> Tabela Cliente </button>
        <button onclick="window.location='inserir_cliente.php'"> Inserir Novo Cliente </button>
        <button onclick="window.location='inserir_artigo.php'"> Inserir Novo Artigo </button>
    </center>
</body>
</html>
<div>