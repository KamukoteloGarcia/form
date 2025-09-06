<?php
    include "conexao.php"   ;

        $nome = $_POST['nome'];
        $sobrenome = $_POST['sobrenome'];
        $telefone = $_POST['telefone'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $confsenha = $_POST['confsenha'];

        $inserir = "INSERT INTO formulario (id, nome, sobrenome, telefone, email, senha, confsenha) VALUES ('DEFAULT', '$nome', '$sobrenome', '$telefone', '$email', '$senha', '$confsenha')";

        if(mysqli_query($conn, $inserir)){
            echo "Cadastrado com sucesso!";
        }

        else{
            echo "Erro ao cadastrar: ",mysqli_error($conn);
        }

        mysqli_close($conn);
?>