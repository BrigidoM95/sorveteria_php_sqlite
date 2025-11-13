<?php
require_once __DIR__ . '/auth.php';
requireLogin();

$pdo = Database::getInstance()->getConnection();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    die("Usuário não encontrado.");
}

$msg = "";
$type = "success";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $senha = !empty($_POST['senha'])
            ? password_hash($_POST['senha'], PASSWORD_DEFAULT)
            : $usuario['senha'];

        $stmt = $pdo->prepare("UPDATE users SET nome=?, email=?, senha=? WHERE id=?");
        $stmt->execute([$nome, $email, $senha, $id]);
        header("Location: usuarios.php?msg=Usuário atualizado com sucesso!&type=success");
        exit;
    } catch (Exception $e) {
        $msg = " Erro ao atualizar usuário: " . $e->getMessage();
        $type = "error";
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
<title>Editar Usuário</title>

</head>
<body>
<div class="container">
<h2> Editar Usuário</h2>

<form method="post">
  <label>Nome</label>
  <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required>

  <label>Email</label>
  <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>

  <label>Nova Senha</label><br>
    <input type="password" id="senha" name="senha" required> <input type="checkbox" id="mostrarSenha" onclick="toggleSenha()"> Mostrar senha <br>
    <script>function toggleSenha() { const campo = document.getElementById("senha"); campo.type = campo.type === "password" ? "text" : "password";}</script>

  <button type="submit">Salvar Alterações</button>
</form>

<p><a href="usuarios.php" class="btn secondary">Voltar</a></p>
</div>

<?php if (!empty($msg)): ?>
<div class="toast <?= htmlspecialchars($type) ?>" id="toast">
  <?= htmlspecialchars($msg) ?>
</div>
<script>
  const toast = document.getElementById('toast');
  setTimeout(()=>toast.classList.add('show'),100);
  setTimeout(()=>toast.classList.remove('show'),4000);
</script>
<?php endif; ?>
</body>
</html>
