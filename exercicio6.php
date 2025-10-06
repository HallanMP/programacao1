<?php
require_once 'includes/auth.php';

$vals = [];
$keys = ['a','b','c','d','e'];

// Coleta e tenta converter os valores para float.
// A validação de 'null' é necessária para manter a funcionalidade de redirecionar se faltar algum campo.
foreach ($keys as $k) { 
    $vals[] = isset($_POST[$k]) ? (float)$_POST[$k] : null; 
}

// Checagem de dados obrigatória (funcionalidade inalterada)
if (in_array(null, $vals, true)) { 
    header('Location: exercicio6.html'); 
    exit; 
}

// Lógica principal
sort($vals);

// Variáveis para melhor legibilidade (index 0=menor, 2=medio, 4=maior)
$menor = $vals[0];
$medio = $vals[2];
$maior = $vals[4];

// Salva o resultado no cookie
$resultado_str = "menor:{$menor},medio:{$medio},maior:{$maior}";
setcookie('ex06_resultado', $resultado_str, time()+60);
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><title>Ordenar</title><link rel="stylesheet" href="css/styles.css"></head><body><div class="container">
<h1>Valores em ordem crescente</h1>
<ol>
  <?php 
  // Uso de short array syntax
  foreach ($vals as $v): ?>
  <li><?php echo $v; ?></li>
  <?php endforeach; ?>
</ol>
<p class="small">Resultado salvo: <?php echo $_COOKIE['ex06_resultado'] ?? 'nenhum'; ?></p>
<p><a href="exercicio6.html">Voltar</a></p>
</div></body></html>