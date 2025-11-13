<?php
require_once __DIR__ . '/auth.php';
requireLogin();
$pdo = Database::getInstance()->getConnection();

$msg = "";
$type = "success";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nome = trim($_POST['nome']);
        if (!empty($_POST['id'])) {
            $stmt = $pdo->prepare("UPDATE tipos SET nome = ? WHERE id = ?");
            $stmt->execute([$nome, $_POST['id']]);
            header("Location: tipos.php?msg=Tipo atualizado com sucesso!&type=success");
            exit;
        } else {
            $stmt = $pdo->prepare("INSERT INTO tipos (nome) VALUES (?)");
            $stmt->execute([$nome]);
            header("Location: tipos.php?msg=Tipo adicionado com sucesso!&type=success");
            exit;
        }
    } catch (Exception $e) {
        $msg = " Erro: " . $e->getMessage();
        $type = "error";
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM tipos WHERE id = ?")->execute([$id]);
    header("Location: tipos.php?msg=Tipo excluído com sucesso!&type=success");
    exit;
}

if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $tipo = $pdo->prepare("SELECT * FROM tipos WHERE id = ?");
    $tipo->execute([$edit_id]);
    $tipo = $tipo->fetch();
}

$tipos = $pdo->query("SELECT * FROM tipos ORDER BY id ASC")->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head><meta charset="utf-8"><link rel="stylesheet" href="style.css"><title>Tipos</title></head>
<body>
<div class="container">
<h2>Tipos de Sorvete</h2>

<form method="post">
  <input type="hidden" name="id" value="<?= $tipo['id'] ?? '' ?>">
  <label>Nome do Tipo</label>
  <input type="text" name="nome" value="<?= htmlspecialchars($tipo['nome'] ?? '') ?>" required>
  <button type="submit"><?= isset($tipo) ? 'Salvar Alterações' : 'Adicionar Tipo' ?></button>
</form>

<table class="table">
<tr><th>ID</th><th>Nome</th><th>Ações</th></tr>
<?php foreach($tipos as $t): ?>
<tr>
  <td><?= $t['id'] ?></td>
  <td><?= htmlspecialchars($t['nome']) ?></td>
  <td>
    <a href="?edit=<?= $t['id'] ?>" class="btn"> Editar</a>
    <a href="?delete=<?= $t['id'] ?>" class="btn" onclick="return confirm('Excluir este tipo?')"> Excluir</a>
  </td>
</tr>
<?php endforeach; ?>
</table>

<p><a href="dashboard.php" class="btn">Voltar</a></p>
</div>

<?php if (!empty($_GET['msg']) || !empty($msg)): ?>
<div class="toast <?= htmlspecialchars($_GET['type'] ?? $type) ?>" id="toast"><?= htmlspecialchars($_GET['msg'] ?? $msg) ?></div>
<script>
const toast=document.getElementById('toast');
setTimeout(()=>toast.classList.add('show'),100);
setTimeout(()=>toast.classList.remove('show'),4000);
</script>
<?php endif; ?>
</body>
</html>
