<?php
require_once 'conexao.php';

$erro = '';

// Buscar dados do cliente para edição
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM clientes WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $cliente = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nome = trim($_POST['nome']);
    $cpf = trim($_POST['cpf']);

    if (empty($nome) || empty($cpf)) {
        $erro = 'Nome e CPF são obrigatórios!';
    } else {
        // Validação do nome: apenas texto 
        if (!preg_match('/^[A-Za-zÀ-ÿ\s]+$/', $nome)) {
            $erro = 'O campo Nome deve conter apenas letras e espaços.';
        }
        // Validação do CPF
        else {
            $cpf_numeros = preg_replace('/\D/', '', $cpf);
            
            if (!preg_match('/^\d{11}$/', $cpf_numeros)) {
                $erro = 'O campo CPF deve conter exatamente 11 dígitos numéricos sem letras.';
            }
            // Verificar CPF duplicado 
            else {
                $sql_verifica = "SELECT id FROM clientes WHERE cpf = ? AND id != ?";
                $stmt = mysqli_prepare($conn, $sql_verifica);
                mysqli_stmt_bind_param($stmt, "si", $cpf_numeros, $id);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                
                if (mysqli_num_rows($result) > 0) {
                    $erro = 'Este CPF já está cadastrado para outro cliente!';
                }
                
                else {
                    $sql = "UPDATE clientes SET nome = ?, cpf = ? WHERE id = ?";
                    $stmt = mysqli_prepare($conn, $sql);
                    mysqli_stmt_bind_param($stmt, "ssi", $nome, $cpf_numeros, $id);
                    
                    if (mysqli_stmt_execute($stmt)) {
                        header('Location: index.php');
                        exit;
                    } else {
                        // Se for erro de duplicação 
                        if (mysqli_errno($conn) == 1062) {
                            $erro = 'Este CPF já está cadastrado para outro cliente!';
                        } else {
                            $erro = 'Erro ao atualizar cliente.';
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
  <title>Editar Cliente</title>
</head>
<body>
  <h1>Editar Cliente</h1>
  
  <?php if (!empty($erro)): ?>
    <div style="color: red; margin-bottom: 15px;">
      <?php echo $erro; ?>
    </div>
  <?php endif; ?>
  
  <form method="post">
    <input type="hidden" name="id" value="<?php echo $cliente['id']; ?>">
    
    <label>Nome:<br>
      <input type="text" name="nome" required 
             value="<?php echo isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : htmlspecialchars($cliente['nome']); ?>">
    </label><br><br>
    
    <label>CPF:<br>
      <input type="text" name="cpf" required 
             value="<?php echo isset($_POST['cpf']) ? htmlspecialchars($_POST['cpf']) : htmlspecialchars($cliente['cpf']); ?>">
    </label><br><br>
    
    <button type="submit">Atualizar</button>
  </form>

  <p><a href="index.php">Voltar</a></p>
</body>
</html>