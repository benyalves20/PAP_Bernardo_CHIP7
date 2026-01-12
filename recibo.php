<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "teste";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Falha: " . $conn->connect_error);

if (!isset($_GET['id'])) die("ID inválido.");

$id = intval($_GET['id']);

$sql = "
SELECT 
    f.nome AS nome_cliente,
    n_telefone,
    f.email,
    a.nome_artigo,
    a.n_serie,
    a.estado_do_artigo,
    a.data,
    a.notas,
    a.avarias
FROM ficha_artigo a
JOIN ficha_cliente f ON f.email = a.email_cliente
WHERE a.id = $id
";

$res = $conn->query($sql);
if ($res->num_rows == 0) die("Artigo não encontrado.");

$dados = $res->fetch_assoc();
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Recibo</title>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 25px;
}
.recibo {
    border: 2px solid black;
    padding: 20px;
    margin-bottom: 50px;
}
h2 {
    text-align: center;
    margin-bottom: 20px;
}
.linha {
    margin-bottom: 10px;
    font-size: 18px;
}
.titulo {
    font-weight: bold;
}
</style>

</head>
<body>

<?php
// imprimir 2 recibos
for ($i = 1; $i <= 2; $i++):
?>
<div class="recibo">

<h2>RECIBO DE ENTREGA</h2>

<div class="linha"><span class="titulo">Cliente:</span> <?= $dados['nome_cliente'] ?></div>
<div class="linha"><span class="titulo">Email:</span> <?= $dados['email'] ?></div>
<div class="linha"><span class="titulo">Telefone:</span> <?= $dados['telefone'] ?></div>

<hr>

<div class="linha"><span class="titulo">Artigo:</span> <?= $dados['nome_artigo'] ?></div>
<div class="linha"><span class="titulo">Nº Série:</span> <?= $dados['n_serie'] ?></div>
<div class="linha"><span class="titulo">Estado:</span> <?= $dados['estado_do_artigo'] ?></div>
<div class="linha"><span class="titulo">Data:</span> <?= $dados['data'] ?></div>

<hr>

<div class="linha"><span class="titulo">Avarias:</span> <?= $dados['avarias'] ?></div>
<div class="linha"><span class="titulo">Notas:</span> <?= $dados['notas'] ?></div>

</div>
<?php endfor; ?>

<script>
window.print();
</script>

</body>
</html>

