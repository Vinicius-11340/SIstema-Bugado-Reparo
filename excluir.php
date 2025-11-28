<?php
require_once 'conexao.php';

if (!isset($_GET['id'])) {
    die('ID não informado');
}

$id = $_GET['id'];

$sql = "SELECT * FROM clientes WHERE id = $id";
$result = mysqli_query($conn, $sql);
$cliente = mysqli_fetch_assoc($result);

if (!$cliente) {
    die('Cliente não encontrado');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirmar']) && $_POST['confirmar'] === 'sim') {
        $sql = "DELETE FROM clientes WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            header('Location: index.php');
            exit;
        } else {
            die('Erro ao excluir cliente: ' . mysqli_error($conn));
        }
    } else {
    
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Confirmar Exclusão</title>
  <script>
    function confirmarExclusao() {
        return confirm('Tem certeza que deseja excluir este cliente? Esta ação não pode ser desfeita.');
    }
  </script>
</head>
<body>
  <h1>Confirmar Exclusão</h1>
  
  <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; background-color: #f9f9f9;">
    <h3>Dados do Cliente:</h3>
    <p><strong>ID:</strong> <?php echo $cliente['id']; ?></p>
    <p><strong>Nome:</strong> <?php echo htmlspecialchars($cliente['nome']); ?></p>
    <p><strong>CPF:</strong> 
        <?php 
        $cpf = $cliente['cpf'];
        if (preg_match('/^\d{11}$/', $cpf)) {
            $cpf = preg_replace("/^(\d{3})(\d{3})(\d{3})(\d{2})$/", "$1.$2.$3-$4", $cpf);
        }
        echo $cpf; 
        ?>
    </p>
  </div>

  <div style="color: red; margin-bottom: 15px; font-weight: bold;">
    Atenção: Esta ação não pode ser desfeita!
  </div>

  <form method="post" onsubmit="return confirmarExclusao()">
    <input type="hidden" name="confirmar" value="sim">
    <button type="submit" style="background-color: #ff4444; color: white; padding: 10px 20px; border: none; cursor: pointer;">
      Sim, Excluir Cliente
    </button>
    <a href="index.php" style="margin-left: 10px; padding: 10px 20px; background-color: #ccc; text-decoration: none; color: black;">Cancelar</a>
  </form>

</body>
</html>