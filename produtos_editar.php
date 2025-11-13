<?php
require_once __DIR__ . '/auth.php';
requireLogin();

$pdo = Database::getInstance()->getConnection();
$msg = "";
$type = "success";

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch();

if (!$produto) {
    die("Produto não encontrado.");
}

$tipos = $pdo->query("SELECT * FROM tipos ORDER BY nome ASC")->fetchAll();
$sabores = $pdo->query("SELECT * FROM sabores ORDER BY nome ASC")->fetchAll();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nome = trim($_POST['nome']);
        $preco = (float)$_POST['preco'];
        $estoque = (int)$_POST['estoque'];
        $tipo_id = (int)$_POST['tipo_id'];
        $sabor_id = (int)$_POST['sabor_id'];

        $stmt = $pdo->prepare("
            UPDATE produtos 
            SET nome = ?, preco = ?, estoque = ?, tipo_id = ?, sabor_id = ? 
            WHERE id = ?
        ");
        $stmt->execute([$nome, $preco, $estoque, $tipo_id, $sabor_id, $id]);
        header("Location: dashboard.php?msg=Produto atualizado com sucesso!&type=success");
        exit;
    } catch (Exception $e) {
        $msg = " Erro ao atualizar produto: " . $e->getMessage();
        $type = "error";
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
<title>Editar Produto</title>
</head>
<body>
<div class="container">
<h2>Editar Produto</h2>

<form method="post">
  <label>Nome</label>
  <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>


  <label>Tipo</label>
  <select name="tipo_id" required>
    <?php foreach ($tipos as $t): ?>
      <option value="<?= $t['id'] ?>" <?= $produto['tipo_id'] == $t['id'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($t['nome']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Sabor</label>
  <select name="sabor_id" required>
    <?php foreach ($sabores as $s): ?>
      <option value="<?= $s['id'] ?>" <?= $produto['sabor_id'] == $s['id'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($s['nome']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Preço (R$)</label>
  <input type="number" step="0.01" name="preco" value="<?= $produto['preco'] ?>" required>

  <label>Estoque</label>
  <input type="number" name="estoque" value="<?= $produto['estoque'] ?>" required>

  <button type="submit">Salvar Alterações</button>
</form>

<p><a href="dashboard.php" class="btn">Voltar</a></p>
</div>

<?php if (!empty($msg)): ?>
<div class="toast <?= htmlspecialchars($type) ?>" id="toast"><?= htmlspecialchars($msg) ?></div>
<script>
const toast=document.getElementById('toast');
setTimeout(()=>toast.classList.add('show'),100);
setTimeout(()=>toast.classList.remove('show'),4000);
</script>
<?php endif; ?>
</body>
</html>
