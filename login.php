<?php
require_once __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    $pdo = Database::getInstance()->getConnection();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($senha, $user['senha'])) {
        $_SESSION['user_id'] = $user['id'];
        header('Location: dashboard.php');
        exit;
    } else {
        $erro = "Credenciais inválidas";
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><link rel="stylesheet" href="style.css"><title>Login</title></head>
<body>
<div class="container">
<h2>Login</h2>
<?php if (!empty($erro)): ?><p class="error"><?= $erro ?></p><?php endif; ?>
<form method="post">
  <label>Email<br><input type="email" name="email" required></label><br>
  <label>Senha</label><br>
    <input type="password" id="senha" name="senha" required> <input type="checkbox" id="mostrarSenha" onclick="toggleSenha()"> Mostrar senha <br>
    <script>function toggleSenha() { const campo = document.getElementById("senha"); campo.type = campo.type === "password" ? "text" : "password";}</script>
  <button type="submit">Entrar</button>
</form>
<p><a href="register.php">Criar conta</a></p>
</div>
</body>
</html>
