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
            $stmt = $pdo->prepare("UPDATE sabores SET nome = ? WHERE id = ?");
            $stmt->execute([$nome, $_POST['id']]);
            header("Location: sabores.php?msg=Sabor atualizado com sucesso!&type=success");
            exit;
        } else {
            $stmt = $pdo->prepare("INSERT INTO sabores (nome) VALUES (?)");
            $stmt->execute([$nome]);
            header("Location: sabores.php?msg=Sabor adicionado com sucesso!&type=success");
            exit;
        }
    } catch (Exception $e) {
        $msg = " Erro: " . $e->getMessage();
        $type = "error";
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM sabores WHERE id = ?")->execute([$id]);
    header("Location: sabores.php?msg=Sabor excluído com sucesso!&type=success");
    exit;
}

if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $sabor = $pdo->prepare("SELECT * FROM sabores WHERE id = ?");
    $sabor->execute([$edit_id]);
    $sabor = $sabor->fetch();
}

$sabores = $pdo->query("SELECT * FROM sabores ORDER BY id ASC")->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head><meta charset="utf-8"><link rel="stylesheet" href="style.css"><title>Sabores</title></head>
<body>
<div class="container">
<h2>Sabores de Sorvete</h2>

<form method="post">
  <input type="hidden" name="id" value="<?= $sabor['id'] ?? '' ?>">
  <label>Nome do Sabor</label>
  <input type="text" name="nome" value="<?= htmlspecialchars($sabor['nome'] ?? '') ?>" required>
  <button type="submit"><?= isset($sabor) ? 'Salvar Alterações' : 'Adicionar Sabor' ?></button>
</form>

<table class="table">
<tr><th>ID</th><th>Nome</th><th>Ações</th></tr>
<?php foreach($sabores as $s): ?>
<tr>
  <td><?= $s['id'] ?></td>
  <td><?= htmlspecialchars($s['nome']) ?></td>
  <td>
    <a href="?edit=<?= $s['id'] ?>" class="btn"> Editar</a>
    <a href="?delete=<?= $s['id'] ?>" class="btn" onclick="return confirm('Excluir este sabor?')"> Excluir</a>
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
