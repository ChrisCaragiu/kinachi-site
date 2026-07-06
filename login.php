<?php
session_start();
require "conexao.php";


// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     echo "POST FUNCIONANDO";
//     exit;
// }



if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {

        $usuario = $resultado->fetch_assoc();

        if (password_verify($senha, $usuario["senha"])) {

            $_SESSION["usuario_id"] = $usuario["id"];

            header("Location: homegeral.php");
            exit;

        } else {
            echo "Senha incorreta!";
            exit;
        }

    } else {
        echo "Usuário não encontrado!";
        exit;
    }
}
?>


