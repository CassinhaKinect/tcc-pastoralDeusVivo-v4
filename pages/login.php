<?php
  session_start();
  require_once '../config/conexao.php';

  $erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = trim($_POST['codigo']);
    $senha = trim($_POST['senha']);

    if (!empty($codigo) && !empty($senha)) {
        try {
    
            $stmt = $pdo->prepare("SELECT * FROM tblcliente WHERE cliCodigo = :codigo LIMIT 1");
            $stmt->bindParam(':codigo', $codigo);
            $stmt->execute();
            
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && $usuario['cliSenha'] === $senha) {
                $_SESSION['idCliente'] = $usuario['idCliente'];
                $_SESSION['cliNome'] = $usuario['cliNome'];
                $_SESSION['logado'] = true;

                header("Location: ../admin/index.php");
                exit;
            } else {
                $erro = "Código ou senha incorretos!";
            }
        } catch (PDOException $e) {
            $erro = "Erro no sistema: " . $e->getMessage();
        }
    } else {
        $erro = "Preencha todos os campos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área Restrita - Pastoral Deus Vivo</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>

  <div class="card">
    <div class="header">
      <div class="title-group">
        <h1>Área Restrita</h1>
        <p>Acesso interno para voluntários e coordenadores</p>
      </div>
    </div>

    <div class="info-box">
      <p>
        Este acesso é reservado a voluntários e coordenadores da Pastoral Deus Vivo, só quem faz parte da nossa equipe tem permissão para entrar.
      </p>
    </div>

    <?php if (!empty($erro)): ?>
        <div style="background-color: #ffe6e6; color: #d93025; padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center; font-weight: 600; font-size: 14px;">
            <?php echo $erro; ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST" class="login-form">
      <div class="field">
        <label for="codigo">CÓDIGO</label>
        <input type="text" id="codigo" name="codigo" placeholder="Digite seu código" required>
      </div>

      <div class="field">
        <label for="senha">SENHA</label>
        <div class="password-wrapper">
          <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
          <button type="button" class="toggle-password" id="togglePassword" aria-label="Mostrar senha">
            <img src="../img/icon-eye.png" alt="">
          </button>
        </div>
      </div>

      <button type="submit" class="submit-btn">
        Entrar
      </button>
    </form>
  </div>

  <script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('senha');

    if (togglePassword && passwordInput) {
      togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
      });
    }
  </script>

</body>
</html>