
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/estilo.css">
    <title>Login</title>
</head>
<body>
    <?php include ('componentes/menu.php'); ?>
    <div class="logoPrincipal">
        <img src="./imagens/logo.png" alt="Home" width="100" height="100" > 
</div>
    <div class="menu show position-static" style="--bs-menu-min-width: 500px; max-width: 500px; margin: 20px auto; display: block;"><form class="d-flex flex-column gap-3 p-3">
        <div>
          <label for="exampleMenuFormEmail1" class="form-label">E-mail</label>
          <input type="email" class="form-control" id="exampleMenuFormEmail1" placeholder="Seu Nome">
        </div>
        <div>
          <label for="exampleMenuFormPassword1" class="form-label">Senha</label>
          <input type="password" class="form-control" id="exampleMenuFormPassword1" placeholder="Sua Senha">
          <br>
          <label for="exampleMenuFormPassword1" class="form-label">Confirmar Senha</label>
          <br>
          <input type="password" class="form-control" id="exampleMenuFormPassword1" placeholder="Sua Senha">
        </div>
        <div class="login">  
            <button type="submit" class="btn-solid theme-primary" >Fazer Login</button>
        </div>
        
      </form>
      <br>
      <div class="cadastro" >  
            <button type="cadastrar" class="btn-solid theme-primary" href="telas/cadastro.php">Cadastrar</button>
        </div>
    </div>
</body>
</html>
 