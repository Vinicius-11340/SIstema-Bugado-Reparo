<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
  $cpf = $_POST['cpf'];

  // Validação do nome: não pode ser vazio
  if (empty(trim($nome))) {
    echo "<script>alert('O campo Nome não pode estar em branco.'); window.history.back();</script>";
    exit;
  }

  // Validação do CPF: apenas números
    if (!preg_match('/^\d{11}$/', $cpf)) {
      echo "<script>alert('O campo CPF deve conter exatamente 11 dígitos numéricos sem caracteres especiais como ponto, vírgula e traço.'); window.history.back();</script>";
      exit;
    }

    // Formatar CPF para 123.456.789-00
    $cpf = preg_replace("/^(\d{3})(\d{3})(\d{3})(\d{2})$/", "$1.$2.$3-$4", $cpf);

    $sql = "INSERT INTO clientes (nome, cpf) VALUES ('$nome', '$cpf')";
    mysqli_query($conn, $sql);

    header('Location: index.php');
    exit;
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
  <form method="post">
    <label>Nome:<br><input type="text" name="nome"></label><br><br>
    <label>CPF:<br><input type="text" name="cpf"></label><br><br>
    <button type="">Salvar</button>
  </form>

  <p><a href="index">Voltar</a></p>
</body>
</html>
