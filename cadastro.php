<?php
require_once 'conexao.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = trim($_POST['nome']);
  $cpf = trim($_POST['cpf']);

  if (empty($nome) || empty($cpf)) {
    $erro = 'Nome e CPF são obrigatórios!';
  } else {
    // Validação do nome
    if (!preg_match('/^[A-Za-zÀ-ÿ\s]+$/', $nome)) {
      $erro = 'O campo Nome deve conter apenas letras e espaços.';
    }
    // Validação do CPF
    else {
      $cpf_numeros = preg_replace('/\D/', '', $cpf);

      if (!preg_match('/^\d{11}$/', $cpf_numeros)) {
        $erro = 'O campo CPF deve conter exatamente 11 dígitos numéricos.';
      }
      // Verificar CPF duplicado
      else {
        $sql_verifica = "SELECT id FROM clientes WHERE cpf = ?";
        $stmt = mysqli_prepare($conn, $sql_verifica);
        mysqli_stmt_bind_param($stmt, "s", $cpf_numeros);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
          $erro = 'Este CPF já está cadastrado!';
        } else {
          $sql = "INSERT INTO clientes (nome, cpf) VALUES (?, ?)";
          $stmt = mysqli_prepare($conn, $sql);
          mysqli_stmt_bind_param($stmt, "ss", $nome, $cpf_numeros);

          if (mysqli_stmt_execute($stmt)) {
            header('Location: index.php');
            exit;
          } else {
            // Se for erro de duplicação 
            if (mysqli_errno($conn) == 1062) {
              $erro = 'Este CPF já está cadastrado!';
            } else {
              $erro = 'Erro ao cadastrar cliente.';
            }
          }
        }
      }
    }
  }
}
?>
<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Cadastro</title>
</head>

<body>
  <h1>Cadastrar Cliente</h1>

  <?php if (!empty($erro)): ?>
    <div style="color: red; margin-bottom: 15px;">
      <?php echo $erro; ?>
    </div>
  <?php endif; ?>

  <form method="post">
    <label>Nome:<br><input type="text" name="nome" required value="<?php echo isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : ''; ?>"></label><br><br>
    <label>CPF:<br><input type="text" name="cpf" required value="<?php echo isset($_POST['cpf']) ? htmlspecialchars($_POST['cpf']) : ''; ?>"></label><br><br>
    <button type="submit">Salvar</button>
  </form>

  <p><a href="index.php">Voltar</a></p>
</body>

</html>