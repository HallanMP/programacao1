<?php
require_once 'includes/auth.php';

$rec = isset($_POST['rec']) ? (float)$_POST['rec'] : null;
$media = isset($_POST['media_atual']) ? (float)$_POST['media_atual'] : null;

if ($rec === null || $media === null) { 
    header('Location: exercicio8.html'); 
    exit; 
}

// Refatoração: Extrair a lógica de cálculo para uma função
function calcula_nova_media(float $media_atual, float $nota_recuperacao): float 
{
    // A nova média é a média simples da média atual e a nota de recuperação
    return ($media_atual + $nota_recuperacao) / 2;
}

$nova = calcula_nova_media($media, $rec);

setcookie('ex08_media', $nova, time()+60);

// Refatoração: Mover a lógica de classe de CSS para o PHP principal (funcionalidade inalterada)
$class_status = ($nova >= 7) ? 'success' : (($nova >= 5) ? 'warning' : 'error');
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><title>Recuperação</title><link rel="stylesheet" href="css/styles.css"></head><body><div class="container">
<h1>Recuperação</h1>
<div class="<?php echo $class_status; ?>">
  <?php echo "Nova média: " . number_format($nova,2); ?>
</div>
<p><a href="exercicio8.html">Voltar</a></p>
</div></body></html>