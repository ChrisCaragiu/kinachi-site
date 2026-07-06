<?php

session_start();

require "conexao.php";

if (!isset($_SESSION["usuario_id"])) {

    header("Location: login.php");
    exit;

}

$usuario_id = $_SESSION["usuario_id"];

// verifica se recebeu o id

if (!isset($_GET["id"])) {

    die("Receita não encontrada.");

}

$idReceita = intval($_GET["id"]);

// procura a receita

$sql = "SELECT imagem
        FROM receitas
        WHERE id = ?
        AND usuario_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ii", $idReceita, $usuario_id);

$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {

    die("Receita não encontrada.");

}

$receita = $resultado->fetch_assoc();

// apaga imagem

if (!empty($receita["imagem"])) {

    $arquivo = "uploads/" . $receita["imagem"];

    if (file_exists($arquivo)) {

        unlink($arquivo);

    }

}

// apaga receita

$sql = "DELETE FROM receitas
        WHERE id = ?
        AND usuario_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ii", $idReceita, $usuario_id);

$stmt->execute();

// volta ao perfil

header("Location: mostrar_receitas.php");

exit;

?>