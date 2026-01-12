<?php
// RECEBE OS DADOS DA BASE DE DADOS
$ficha_cliente = getCliente($_POST['id_cliente']);
$ficha_artigo  = getArtigo($_POST['id_artigo']);

// CARREGA O TEMPLATE
$template = file_get_contents("recibo.php");

// SUBSTITUI PLACEHOLDERS
$vars = [
    "%ficha_cliente \$nome"        => $ficha_cliente['nome'],
    "%ficha_cliente \$n_telemovel" => $ficha_cliente['telemovel'],
    "%ficha_cliente \$mail"        => $ficha_cliente['mail'],
    "%ficha_cliente \$nif"         => $ficha_cliente['nif'],

    "%ficha_artigo \$nome_artigo"  => $ficha_artigo['nome'],
    "%ficha_artigo \$id"           => $ficha_artigo['id'],
    "%ficha_artigo \$data"         => $ficha_artigo['data_entrega'],
    "%ficha_artigo \$notas"        => $ficha_artigo['notas'],
    "%ficha_artigo \$avarias"      => $ficha_artigo['problema']
];

// SUBSTITUI TODOS OS CAMPOS
$recibo = strtr($template, $vars);

// DUPLICA O RECIBO (2 vias)
$final = $recibo . "<div style='page-break-after:always;'></div>" . $recibo;

// MOSTRA PARA IMPRIMIR
echo $final;
?>

<script>
    window.onload = function() {
        window.print();
    };
</script>
