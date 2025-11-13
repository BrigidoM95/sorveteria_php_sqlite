<?php
require_once __DIR__ . '/auth.php';
requireLogin();
$user = getCurrentUser();
$pdo = Database::getInstance()->getConnection();

// Buscar produtos ordenados por ID
$produtos = $pdo->query("
    SELECT p.id, p.nome, p.preco, p.estoque,
           t.nome AS tipo_nome, s.nome AS sabor_nome
    FROM produtos p
    LEFT JOIN tipos t ON p.tipo_id = t.id
    LEFT JOIN sabores s ON p.sabor_id = s.id
    ORDER BY p.id ASC
")->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
<title>Dashboard - Sorveteria</title>
</head>
<body>

<div class="container">

  <h2>Bem-vindo, <?= htmlspecialchars($user['nome']) ?> </h2>

  <div class="top-menu">
  <a href="dashboard.php">Início</a>
  <a href="usuarios.php"> Usuários</a>
  <a href="produtos.php">Novo Produto</a>
  <a href="tipos.php">Tipos</a>
  <a href="sabores.php">Sabores</a>
  <a href="monte.php"> Monte seu Sorvete</a>
  <a href="logout.php"> Sair</a>
</div>


  <h3>Produtos cadastrados</h3>
  <table class="table">
    <tr>
      <th>ID</th>
      <th>Nome</th>
      <th>Tipo</th>
      <th>Sabor</th>
      <th>Preço</th>
      <th>Estoque</th>
      <th>Ações</th>
    </tr>
    <?php foreach ($produtos as $p): ?>
    <tr>
      <td><?= $p['id'] ?></td>
      <td><?= htmlspecialchars($p['nome']) ?></td>
      <td><?= htmlspecialchars($p['tipo_nome'] ?? '-') ?></td>
      <td><?= htmlspecialchars($p['sabor_nome'] ?? '-') ?></td>
      <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
      <td><?= $p['estoque'] ?></td>
      <td>
        <a href="produtos_editar.php?id=<?= $p['id'] ?>" class="btn"> Editar</a>
        <a href="produtos.php?delete=<?= $p['id'] ?>" class="btn btn-danger" onclick="return confirm('Excluir este produto?')"> Excluir</a>

      </td>
    </tr>
    <?php endforeach; ?>
  </table>

</div>

<?php if (!empty($_GET['msg'])): ?>
<div class="toast <?= htmlspecialchars($_GET['type'] ?? 'success') ?>" id="toast">
  <?= htmlspecialchars($_GET['msg']) ?>
</div>
<script>
  const toast=document.getElementById('toast');
  setTimeout(()=>toast.classList.add('show'),100);
  setTimeout(()=>toast.classList.remove('show'),4000);
</script>
<?php endif; ?>

</body>
</html>
