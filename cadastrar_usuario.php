<?php



session_start();

require "conexao.php";

// Recebe os dados

$nome = trim($_POST["nome"]);
$email = trim($_POST["email"]);
$senha = $_POST["senha"];
$confirmar = $_POST["confirmarSenha"];

// Validação

if(empty($nome) || empty($email) || empty($senha) || empty($confirmar)){

    die("Preencha todos os campos.");

}

if($senha != $confirmar){

    die("As senhas não coincidem.");

}

// Verifica email

$sql = "SELECT id FROM usuarios WHERE email = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s",$email);

$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows > 0){

    die("Este e-mail já está cadastrado.");

}

// Criptografa a senha

$senhaHash = password_hash($senha,PASSWORD_DEFAULT);

// Salva

$sql = "INSERT INTO usuarios(nome,email,senha)
VALUES(?,?,?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param("sss",$nome,$email,$senhaHash);

if ($stmt->execute()) {

    header("Location: lindex_login.html");
    exit;

} else {

    echo "Erro: " . $stmt->error;
}

?>