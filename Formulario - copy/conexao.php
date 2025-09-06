<?php
    $servidor = "localhost";
    $usuario = "root";
    $dbname = "hospital";
    $senha = "";

    $conn = mysqli_connect($servidor, $usuario, $senha, $dbname);

    // if(!$conn){
    //     echo "Erro de conexão:".mysqli_connect_error();
    // }
    // else{
    //     echo "Sucesso";
    // }
?>