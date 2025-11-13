<?php
require_once __DIR__ . '/auth.php';
requireLogin();

$pdo = Database::getInstance()->getConnection();
$tipos = $pdo->query("SELECT * FROM tipos ORDER BY nome ASC")->fetchAll();
$sabores = $pdo->query("SELECT * FROM sabores ORDER BY nome ASC")->fetchAll();

$precoFinal = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo_id'];
    $sabor = $_POST['sabor_id'];
    $peso = (float)$_POST['peso'];

    if ($tipo && $sabor && $peso > 0) {
        $precoFinal = ($peso / 100) * 6;
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
<title>Monte seu Sorvete</title>
</head>
<body>
<div class="container">
<h2>Monte seu Sorvete </h2>

<form method="post">
  <label>Tipo</label>
  <select name="tipo_id" required>
    <option value="">Selecione</option>
    <?php foreach ($tipos as $t): ?>
      <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['nome']) ?></option>
    <?php endforeach; ?>
  </select>

  <label>Sabor</label>
  <select name="sabor_id" required>
    <option value="">Selecione</option>
    <?php foreach ($sabores as $s): ?>
      <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nome']) ?></option>
    <?php endforeach; ?>
  </select>

  <label>Peso (100g R$6)</label>
  <input type="number" name="peso" min="50" required>

  <button type="submit">Calcular Preço</button>
</form>

<?php if ($precoFinal !== null): ?>
  <p class="success">Preço do Sorvete : <strong>R$ <?= number_format($precoFinal, 2, ',', '.') ?></strong></p>
<?php endif; ?>

<p><a href="dashboard.php" class="btn">Voltar</a></p>
</div>
<?php if (!empty($_GET['msg']) || !empty($msg)): ?>
<div class="toast <?= htmlspecialchars($_GET['type'] ?? $type) ?>" id="toast">
  <?= htmlspecialchars($_GET['msg'] ?? $msg) ?>
</div>
<script>
  const toast = document.getElementById('toast');
  setTimeout(()=>toast.classList.add('show'),100);
  setTimeout(()=>toast.classList.remove('show'),4000);
</script>
<?php endif; ?>
</body>
</html>
