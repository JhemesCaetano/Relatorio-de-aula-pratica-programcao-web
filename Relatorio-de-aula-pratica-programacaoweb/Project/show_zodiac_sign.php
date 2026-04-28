<?php include('layouts/header.php'); ?>

<?php
if (!isset($_POST['data_nascimento'])) {
    header("Location: index.php");
    exit();
}

$data_nascimento = $_POST['data_nascimento'];
$signos = simplexml_load_file("signos.xml");

// transforma para dia/mês
$dia_mes = date("d/m", strtotime($data_nascimento));

// converte para número comparável
function converter($data) {
    list($dia, $mes) = explode('/', $data);
    return ($mes * 100) + $dia;
}

// remove acentos
function normalizar($texto) {
    return str_replace(
        ['á','ã','â','é','ê','í','ó','ô','õ','ú','ç'],
        ['a','a','a','e','e','i','o','o','o','u','c'],
        strtolower($texto)
    );
}

$data_usuario = converter($dia_mes);
$signo_encontrado = null;

foreach ($signos->signo as $signo) {

    $inicio = converter((string)$signo->dataInicio);
    $fim = converter((string)$signo->dataFim);

    // trata virada de ano
    if ($inicio > $fim) {
        if ($data_usuario >= $inicio || $data_usuario <= $fim) {
            $signo_encontrado = $signo;
            break;
        }
    } else {
        if ($data_usuario >= $inicio && $data_usuario <= $fim) {
            $signo_encontrado = $signo;
            break;
        }
    }
}

// mapa de imagens
$imagem = null;

if ($signo_encontrado) {
    $nome = normalizar($signo_encontrado->signoNome);

    $mapa = [
        'aries' => 'aries.png',
        'touro' => 'touro.png',
        'gemeos' => 'gemeos.png',
        'cancer' => 'cancer.png',
        'leao' => 'leao.png',
        'virgem' => 'virgem.png',
        'libra' => 'libra.png',
        'escorpiao' => 'escorpiao.png',
        'sagitario' => 'sagitario.png',
        'capricornio' => 'capricornio.png',
        'aquario' => 'aquario.png',
        'peixes' => 'peixes.png'
    ];

    $imagem = $mapa[$nome] ?? null;
}
?>

<div class="container-box">

    <?php if ($signo_encontrado): ?>

        <h2><?= $signo_encontrado->signoNome ?></h2>

        <?php if ($imagem): ?>
            <img src="assets/imgs/<?= $imagem ?>" class="signo-img">
        <?php endif; ?>

        <p><?= $signo_encontrado->descricao ?></p>

    <?php else: ?>
        <p>Não foi possível identificar o signo.</p>
    <?php endif; ?>

    <a href="index.php" class="btn btn-secondary w-100 mt-3">
        Voltar
    </a>

</div>

</body>
</html>