<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="dash.css">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css  ">
</head>

<body>
    <div class="login-container">

    <div class="login-header">
        <i class="fa-solid fa-newspaper logo-icon"></i>
        <h2>Painel do Blog</h2>
    </div>

    <form action="valida_login.php" metho="POST">
        <div class="form-group">
            <input type="email" name="email" placeholder="E-mail" required>
        </div>
        
        <div class="form-group">
            <input type="password" name="senha" placeholder="Senha" required>
        </div>

        <button type="submit" class="btn-login">Acessar Painel</button>
    </form>
</div>
</div>
</body>
<?php if (isset($_GET['erro'])): ?>
   <p class="error-alert">Usuário ou senha incorretos!</p>
<?php endif; ?>
</html>