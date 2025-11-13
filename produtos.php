<?php
require_once __DIR__ . '/auth.php';
requireLogin();

$pdo = Database::getInstance()->getConnection();
$msg = "";
$type = "success";


$tipos = $pdo->query("SELECT * FROM tipos ORDER BY nome ASC")->fetchAll();
$sabores = $pdo->query("SELECT * FROM sabores ORDER BY nome ASC")->fetchAll();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['salvar_produto'])) {
    try {
        $nome = trim($_POST['nome']);
        $preco = (float)$_POST['preco'];
        $estoque = (int)$_POST['estoque'];
        $ativo = isset($_POST['ativo']) ? 1 : 0;


        if (!empty($_POST['novo_tipo'])) {
            $novoTipo = trim($_POST['novo_tipo']);
            $check = $pdo->prepare("SELECT id FROM tipos WHERE LOWER(nome) = LOWER(?)");
            $check->execute([$novoTipo]);
            $existingTipo = $check->fetch();

            if ($existingTipo) {
                $tipo_id = $existingTipo['id'];
            } else {
                $stmt = $pdo->prepare("INSERT INTO tipos (nome) VALUES (?)");
                $stmt->execute([$novoTipo]);
                $tipo_id = $pdo->lastInsertId();
            }
        } else {
            $tipo_id = (int)$_POST['tipo_id'];
        }


        if (!empty($_POST['novo_sabor'])) {
            $novoSabor = trim($_POST['novo_sabor']);
            $check = $pdo->prepare("SELECT id FROM sabores WHERE LOWER(nome) = LOWER(?)");
            $check->execute([$novoSabor]);
            $existingSabor = $check->fetch();

            if ($existingSabor) {
                $sabor_id = $existingSabor['id'];
            } else {
                $stmt = $pdo->prepare("INSERT INTO sabores (nome) VALUES (?)");
                $stmt->execute([$novoSabor]);
                $sabor_id = $pdo->lastInsertId();
            }
        } else {
            $sabor_id = (int)$_POST['sabor_id'];
        }

        //  Inserir Produto 
        if ($nome && $preco > 0 && $tipo_id && $sabor_id) {
            $stmt = $pdo->prepare("
                INSERT INTO produtos (nome, tipo_id, sabor_id, preco, estoque, ativo)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$nome, $tipo_id, $sabor_id, $preco, $estoque, $ativo]);
            header("Location: produtos.php?msg=Produto cadastrado com sucesso!&type=success");
            exit;
        } else {
            $msg = "⚠️ Preencha todos os campos obrigatórios corretamente!";
            $type = "error";
        }
    } catch (Exception $e) {
        $msg = " Erro ao cadastrar produto: " . $e->getMessage();
        $type = "error";
    }
}

if (isset($_GET['delete'])) {
    try {
        $id = (int)$_GET['delete'];
        $pdo->prepare("DELETE FROM produtos WHERE id = ?")->execute([$id]);
        header("Location: produtos.php?msg=Produto excluído com sucesso!&type=success");
        exit;
    } catch (Exception $e) {
        $msg = " Erro ao excluir produto: " . $e->getMessage();
        $type = "error";
    }
}

$produtos = $pdo->query("
    SELECT p.*, t.nome AS tipo_nome, s.nome AS sabor_nome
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
<title>Produtos - Sorveteria</title>
</head>
<body>
<div class="container">
<h2> Gerenciar Sorvetes</h2>

<div class="top-menu">
  <a href="dashboard.php"> Início</a>
  <a href="logout.php"> Sair</a>
</div>

<form method="post">
  <h3>Adicionar Novo Sorvete</h3>
  <label>Nome do Produto</label>
  <input type="text" name="nome" required>

  <label>Tipo de Sorvete</label>
  <select name="tipo_id">
    <option value="">Selecione um tipo existente</option>
    <?php foreach ($tipos as $t): ?>
      <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['nome']) ?></option>
    <?php endforeach; ?>
  </select>
  <label>Ou adicione um novo tipo:</label>
  <input type="text" name="novo_tipo" placeholder="Ex: Casquinha, Milkshake...">

  <label>Sabor</label>
  <select name="sabor_id">
    <option value="">Selecione um sabor existente</option>
    <?php foreach ($sabores as $s): ?>
      <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nome']) ?></option>
    <?php endforeach; ?>
  </select>
  <label>Ou adicione um novo sabor:</label>
  <input type="text" name="novo_sabor" placeholder="Ex: Chocolate, Morango...">

  <label>Preço (R$)</label>
  <input type="number" step="0.01" name="preco" required>

  <label>Estoque</label>
  <input type="number" name="estoque" min="0" value="0">

  <label><input type="checkbox" name="ativo" checked> Produto ativo</label>

  <button type="submit" name="salvar_produto">Salvar Produto</button>
</form>

<h3>Lista de Produtos</h3>
<table class="table">
<tr>
  <th>ID</th>
  <th>Nome</th>
  <th>Tipo</th>
  <th>Sabor</th>
  <th>Preço</th>
  <th>Estoque</th>
  <th>Status</th>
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
  <td><?= $p['ativo'] ? 'Ativo' : 'Inativo' ?></td>
  <td>
    <a href="produtos_editar.php?id=<?= $p['id'] ?>" class="btn"> Editar</a>
    <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger" onclick="return confirm('Excluir este produto?')"> Excluir</a>
  </td>
</tr>
<?php endforeach; ?>
</table>

<p><a href="dashboard.php" class="btn secondary">Voltar ao Dashboard</a></p>
</div>

<?php if (!empty($_GET['msg']) || !empty($msg)): ?>
<div class="toast <?= htmlspecialchars($_GET['type'] ?? $type) ?>" id="toast">
  <?= htmlspecialchars($_GET['msg'] ?? $msg) ?>
</div>
<script>
  const toast = document.getElementById('toast');
  setTimeout(() => toast.classList.add('show'), 100);
  setTimeout(() => toast.classList.remove('show'), 4000);
</script>
<?php endif; ?>
</body>
</html>
