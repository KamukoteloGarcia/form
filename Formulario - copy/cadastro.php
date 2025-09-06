<!DOCTYPE html>
<html lang="pt-pt">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="assets/css/form.css">
        <title>Cadastro</title>
    </head>
    <body>
        <img src="assets/img/fundo3.jpg">
        <form action="variaveis.php" method="post">
            <h1>Cadastrar</h1>
            <fieldset>
                <div class="inputBox">
                    <input type="text" name="nome" id="nome" class="inputUser" required>
                    <label for="nome" class="labelInput">Nome</label>
                </div>
                
                <div class="inputBox">
                    <input type="text" name="sobrenome" id="sobrenome" class="inputUser" required>
                    <label for="sobrenome" class="labelInput">Sobrenome</label>
                </div>

                <div class="inputBox">
                    <input type="tel" name="telefone" id="telefone" class="inputUser" required>
                    <label for="telefone" class="labelInput">Telefone</label>
                </div>

                <div class="inputBox">
                    <input type="text" name="email" id="email" class="inputUser" required>
                    <label for="email" class="labelInput">E-mail</label>
                </div>

                <div class="inputBox">
                    <input type="password" name="senha" id="senha" class="inputUser" required>
                    <label for="senha" class="labelInput">Senha</label>
                </div>

                <div class="inputBox">
                    <input type="password" name="confsenha" id="confSenha" class="inputUser" required>
                    <label for="confSenha" class="labelInput">Confirmar Senha</label>
                </div>

                
                <input type="submit" value="Enviar" class="env">
                <a href="login.php">Iniciar Sessão</a>

            </fieldset>
        </form>
        <script src="assets/js/script.js" async defer></script>
    </body>
</html>