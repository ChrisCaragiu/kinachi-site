<?php

// 1. Lógica (PHP) - Mantida idêntica à sua
session_start();
require "conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_SESSION["usuario_id"];

    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {

        if ($_FILES["foto"]["size"] > 2 * 1024 * 1024) {
            die("Arquivo muito grande (máx 2MB)");
        }

        $nomeFoto = uniqid() . "_" . $_FILES["foto"]["name"];
        $pasta = "uploads/";

        if (!is_dir($pasta)) {
            mkdir($pasta, 0777, true);
        }

        move_uploaded_file($_FILES["foto"]["tmp_name"], $pasta . $nomeFoto);

        $sql = "UPDATE usuarios SET foto = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $nomeFoto, $id);
        $stmt->execute();

        header("Location: perfil.php");
        exit;
    }
}

// pegar usuário logado
$id = $_SESSION["usuario_id"];

$sql = "SELECT nome, email, data_cadastro, foto FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$usuario = $stmt->get_result()->fetch_assoc();

// 2. receitas do usuário
$sql = "SELECT * FROM receitas WHERE usuario_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$receitas = $stmt->get_result();

$foto = !empty($usuario["foto"]) ? $usuario["foto"] : "padrao.png";
?>

<!-- 2. Interface (HTML) -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Kinachi</title>
    <!-- Vincula a folha de estilo unificada do sistema -->
    <link rel="stylesheet" href="stylehomegeral.css">
    
    <style>
        /* Ajustes finos adicionais para harmonizar as duas seções no formato do layout Kinachi */
        .profile-wrapper {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
            display: flex;
            flex-direction: column;
            gap: 40px;
            align-items: center;
        }

        .perfil_section {
            background: white;
            width: 100%;
            max-width: 500px;
            padding: 35px;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            text-align: center;
        }

        .receitas_section {
            background: white;
            width: 100%;
            max-width: 1000px;
            padding: 35px;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        }

        .perfil_section h2, .receitas_section h3 {
            color: #463b7e;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .profile-img-container {
            position: relative;
            width: 130px;
            height: 130px;
            margin: 0 auto 20px auto;
        }

        .profile-img-container img {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #f0edf9;
            box-shadow: 0 4px 10px rgba(70, 59, 126, 0.1);
        }

        .upload-box {
            background: #fdfcff;
            padding: 15px;
            border-radius: 15px;
            border: 1px dashed #ced4da;
            margin: 15px 0 25px 0;
        }

        .upload-box h4 {
            color: #463b7e;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .upload-box input[type="file"] {
            width: 100%;
            padding: 8px;
            font-size: 13px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background: white;
            margin-bottom: 10px;
        }

        .upload-box button {
            background: #0d8a8a;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s;
        }

        .upload-box button:hover {
            background: #0a6e6e;
        }

        .info-group {
            text-align: left;
            margin-bottom: 25px;
            background: #fcfcfc;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #f2f2f2;
        }

        .info {
            margin-bottom: 12px;
            font-size: 15px;
            color: #555;
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dashed #f0f0f0;
            padding-bottom: 8px;
        }

        .info:last-child {
            margin-bottom: 0;
            border-bottom: none;
            padding-bottom: 0;
        }

        .label {
            font-weight: bold;
            color: #463b7e;
        }

        .profile-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }

        .btn-kinachi {
            display: inline-block;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: bold;
            font-size: 14px;
            transition: transform 0.2s, opacity 0.2s;
        }

        .btn-kinachi:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .btn-edit-p {
            background: linear-gradient(135deg, #463b7e, #0d8a8a);
            color: white;
            flex: 1;
        }

        .btn-exit-p {
            background: #f5f0f0;
            color: #e04f3c;
            border: 1px solid #fadbd8;
        }

        /* Área de Minhas Receitas */
        .header-receitas {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #f5f5f5;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header-receitas h3 {
            margin: 0;
        }

        .link-add-receita {
            color: #0d8a8a;
            text-decoration: none;
            font-weight: bold;
            font-size: 15px;
        }

        .link-add-receita:hover {
            text-decoration: underline;
        }

        .receitas-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 25px;
        }

        .card-receita {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.04);
            overflow: hidden;
            text-decoration: none;
            color: #333;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #f0f0f0;
            display: flex;
            flex-direction: column;
        }

        .card-receita:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(70, 59, 126, 0.08);
        }

        .card-receita img {
            width: 100%;
            height: 140px;
            object-fit: cover;
        }

        .card-receita h4 {
            text-align: center;
            padding: 15px 10px;
            font-size: 15px;
            color: #463b7e;
            margin: 0;
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>

<body>

    <!-- Cabeçalho unificado do layout Kinachi -->
    <header class="main-header">
        <div class="logo">Kinachi</div>
        <nav class="navbar">
            <a href="homegeral.php">Home</a>
            <a href="favoritos.php">Favoritos</a>
            <a href="mostrar_receitas.php">Receitas</a>
            <a href="perfil.php" class="active">Perfil</a>
        </nav>
        <div class="user-actions">
            <a href="logout.php" class="btn-logout">Sair</a>
        </div>
    </header>

    <main class="profile-wrapper">
        
        <!-- Seção do Perfil -->
        <section class="perfil_section">
            <h2>Informações do Usuário</h2>
            
            <div class="profile-img-container">
                <img src="uploads/<?= $foto ?>" onerror="this.src='uploads/padrao.png'" alt="Foto de perfil">
            </div>

            <div class="upload-box">
                <h4>Atualizar Foto de Perfil</h4>
                <form action="perfil.php" method="POST" enctype="multipart/form-data">
                    <input type="file" name="foto" accept="image/*" required>
                    <button type="submit">Salvar Foto</button>
                </form>
            </div>

            <div class="info-group">
                <div class="info">
                    <span class="label">Nome:</span>
                    <span><?= htmlspecialchars($usuario["nome"]) ?></span>
                </div>

                <div class="info">
                    <span class="label">Email:</span>
                    <span><?= htmlspecialchars($usuario["email"]) ?></span>
                </div>

                <div class="info">
                    <span class="label">Membro desde:</span>
                    <span><?= date('d/m/Y', strtotime($usuario["data_cadastro"])) ?></span>
                </div>
            </div>

            <div class="profile-actions">
                <a href="editar_perfil.php" class="btn-kinachi btn-edit-p">Editar Perfil</a>
                <a href="logout.php" class="btn-kinachi btn-exit-p">Sair</a>
            </div>
        </section>
        
        <!-- Seção das Receitas do Usuário -->
        <section class="receitas_section">
            <div class="header-receitas">
                <h3>Minhas Receitas</h3>
                <a href="cadastrar_receita.php" class="link-add-receita">+ Cadastrar nova receita</a>
            </div>

            <div class="receitas-container">
            <?php if ($receitas->num_rows > 0) { ?>
                <?php while ($r = $receitas->fetch_assoc()) { ?>
                    <a href="receita_usuario.php?id=<?= $r["id"] ?>" class="card-receita">
                        <?php if (!empty($r["imagem"])) { ?>
                            <img src="uploads/<?= $r["imagem"] ?>" alt="<?= htmlspecialchars($r["nome"]) ?>">
                        <?php } else { ?>
                            <img src="uploads/sem-imagem.png" alt="Sem imagem">
                        <?php } ?>
                        <h4><?= htmlspecialchars($r["nome"]) ?></h4>
                    </a>
                <?php } ?>
            <?php } else { ?>
                <p style="color: #888; grid-column: 1/-1; text-align: center; padding: 20px;">Você ainda não cadastrou nenhuma receita.</p>
            <?php } ?>
            </div>
        </section>

    </main>

</body>
</html>