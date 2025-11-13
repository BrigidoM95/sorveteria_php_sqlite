<?php
require_once __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $pdo = Database::getInstance()->getConnection();

    try {
        $check = $pdo->prepare("SELECT id FROM users WHERE LOWER(email) = LOWER(?)");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = " Já existe um usuário com este e-mail.";
        } else {

            $stmt = $pdo->prepare("INSERT INTO users (nome, email, senha) VALUES (?, ?, ?)");
            $stmt->execute([$nome, $email, $senha]);
            header('Location: login.php?msg=Usuário cadastrado com sucesso!');
            exit;
        }
    } catch (PDOException $e) {
        $error = "Erro ao registrar usuário: " . $e->getMessage();
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
<title>Registrar</title>
</head>
<body>
<div class="container">
<h2>Registrar</h2>

<?php if (!empty($_GET['msg'])): ?>
  <div class="success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php elseif (!empty($error)): ?>
  <div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post">
  <label>Nome<br><input type="text" name="nome" required></label><br>
  <label>Email<br><input type="email" name="email" required></label><br>
  <label>Senha</label><br>
  <input type="password" id="senha" name="senha" required> <input type="checkbox" id="mostrarSenha" onclick="toggleSenha()"> Mostrar senha <br>

<script>function toggleSenha() { const campo = document.getElementById("senha"); campo.type = campo.type === "password" ? "text" : "password";}</script>
  <button type="submit">Criar conta</button>
</form>

<p>Já tem conta? <a href="login.php">Entrar</a></p>
</div>
</body>
</html>
