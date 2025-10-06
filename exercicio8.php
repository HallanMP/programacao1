<?php
require_once 'includes/auth.php';

$n1 = isset($_POST['n1']) ? (float)$_POST['n1'] : null;
$n2 = isset($_POST['n2']) ? (float)$_POST['n2'] : null;
$n3 = isset($_POST['n3']) ? (float)$_POST['n3'] : null;

if ($n1 === null || $n2 === null || $n3 === null) { 
    header('Location: exercicio8.html'); 
    exit; 
}

// Refatoração: Extrair a lógica de cálculo e determinação da situação para uma função
function calcula_media_e_situacao(float $n1, float $n2, float $n3): array 
{
    // Cálculo da média ponderada (peso 2, 2, 1) / (soma dos pesos 5)
    $media = (($n1 * 2) + ($n2 * 2) + ($n3 * 1)) / 5;
    $situacao = '';

    // Uso de switch(true) para maior clareza nas condições de faixa (funcionalidade inalterada)
    switch (true) {
        case ($media >= 7):
            $situacao = 'Aprovado';
            break;
        case ($media >= 5):
            $situacao = 'Recuperação';
            break;
        default:
            $situacao = 'Reprovado';
    }

    // Retorna os dados calculados
    return ['media' => $media, 'situacao' => $situacao];
}

$resultados = calcula_media_e_situacao($n1, $n2, $n3);
$media = $resultados['media'];
$situacao = $resultados['situacao'];

setcookie('ex08_media', $media, time()+60);

// Refatoração: Mover a lógica de classe de CSS para o PHP principal (funcionalidade inalterada)
$class_status = ($media >= 7) ? 'success' : (($media >= 5) ? 'warning' : 'error');
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><title>Média</title><link rel="stylesheet" href="css/styles.css"></head><body><div class="container">
<h1>Média SGA</h1>
<div class="<?php echo $class_status; ?>">
  <?php echo "Média: " . number_format($media,2) . " — Situação: {$situacao}"; ?>
</div>
<?php if ($media < 7): ?>
<form method="post" action="exercicio8_rec.php">
  <label>Nota de Recuperação: <input type="number" step="any" min="0" max="10" name="rec" required></label>
  <input type="hidden" name="media_atual" value="<?php echo $media; ?>">
  <button type="submit">Calcular Nova Média</button>
</form>
<?php endif; ?>
<p class="small">Última média salva: <?php echo $_COOKIE['ex08_media'] ?? 'nenhum'; ?></p>
<p><a href="exercicio8.html">Voltar</a></p>
</div></body></html>