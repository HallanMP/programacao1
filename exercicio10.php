<?php
require_once 'includes/auth.php';

// Coalesce para 0 se 'mes' não estiver definido, garantindo que seja um número para a checagem
$m = (int)($_POST['mes'] ?? 0);

// Se o mês for 0 (não enviado ou inválido) e não estiver entre 1 e 12, redireciona.
// Nota: O HTML já usa 'required', mas é bom checar no backend.
if ($m < 1 || $m > 12) { 
    // Redireciona para o formulário se o mês não for um valor válido no intervalo [1, 12]
    header('Location: exercicio10.html'); 
    die; 
}

$meses = [
    1 => 'Janeiro',
    2 => 'Fevereiro',
    3 => 'Março',
    4 => 'Abril',
    5 => 'Maio',
    6 => 'Junho',
    7 => 'Julho',
    8 => 'Agosto',
    9 => 'Setembro',
    10 => 'Outubro',
    11 => 'Novembro',
    12 => 'Dezembro'
];

if (!array_key_exists($m, $meses)) { 
    // Esta checagem é redundante após a checagem inicial, mas mantém a lógica de erro.
    $msg = 'Não existe mês com esse número.'; 
    $classe = 'error'; 
} else { 
    $msg = $meses[$m]; 
    $classe = 'success'; 
}

// O cookie armazena o número do mês (como string) por 60 segundos
setcookie('ex10_data', (string)$m, time() + 60);
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Mês</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <h1>Mês</h1>
        <div class="<?= $classe; ?>"><?= $msg; ?></div>
        
        <p class="small">Último: <?= $_COOKIE['ex10_data'] ?? 'nenhum'; ?></p>
        
        <p><a href="exercicio10.html">Voltar</a></p>
    </div>
</body>
</html>