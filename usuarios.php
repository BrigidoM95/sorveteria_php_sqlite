<?php
require_once __DIR__ . '/auth.php';
requireLogin();

$pdo = Database::getInstance()->getConnection();
$msg = "";
$type = "success";


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nome'])) {
    try {
        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

        // Verifica se já existe e-mail cadastrado
        $check = $pdo->prepare("SELECT id FROM users WHERE LOWER(email) = LOWER(?)");
        $check->execute([$email]);
        if ($check->fetch()) {
            $msg = "⚠️ Já existe um usuário com este e-mail.";
            $type = "error";
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (nome, email, senha) VALUES (?, ?, ?)");
            $stmt->execute([$nome, $email, $senha]);
            header("Location: usuarios.php?msg=Usuário cadastrado com sucesso!&type=success");
            exit;
        }
    } catch (Exception $e) {
        $msg = " Erro ao cadastrar usuário: " . $e->getMessage();
        $type = "error";
    }
}


if (isset($_GET['delete'])) {
    try {
        $id = (int)$_GET['delete'];
        $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
        header("Location: usuarios.php?msg=Usuário excluído com sucesso!&type=success");
        exit;
    } catch (Exception $e) {
        $msg = " Erro ao excluir usuário: " . $e->getMessage();
        $type = "error";
    }
}

$usuarios = $pdo->query("SELECT * FROM users ORDER BY id ASC")->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
<title>Usuários - Sorveteria</title>
</head>

<body>
<div class="container">
<h2> Gerenciar Usuários</h2>

<div class="top-menu">
  <a href="dashboard.php">Início</a>
  <a href="logout.php"> Sair</a>
</div>

<form method="post">
  <h3>Adicionar Novo Usuário</h3>
  <label>Nome</label>
  <input type="text" name="nome" required>

  <label>Email</label>
  <input type="email" name="email" required>

  <label>Senha</label><br>
    <input type="password" id="senha" name="senha" required> <input type="checkbox" id="mostrarSenha" onclick="toggleSenha()"> Mostrar senha <br>
    <script>function toggleSenha() { const campo = document.getElementById("senha"); campo.type = campo.type === "password" ? "text" : "password";}</script>

  <button type="submit">Cadastrar</button>
</form>

<h3>Lista de Usuários</h3>
<table class="table">
<tr><th>ID</th><th>Nome</th><th>Email</th><th>Ações</th></tr>
<?php foreach ($usuarios as $u): ?>
<tr>
  <td><?= $u['id'] ?></td>
  <td><?= htmlspecialchars($u['nome']) ?></td>
  <td><?= htmlspecialchars($u['email']) ?></td>
  <td>
    <a href="usuarios_editar.php?id=<?= $u['id'] ?>" class="btn"> Editar</a>
    <a href="?delete=<?= $u['id'] ?>" class="btn btn-danger"
       onclick="return confirm('Excluir este usuário?')"> Excluir</a>
  </td>
</tr>
<?php endforeach; ?>
</table>

<p><a href="dashboard.php" class="btn secondary">Voltar</a></p>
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
