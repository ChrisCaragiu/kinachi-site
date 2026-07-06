<?php
session_start();
require "conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION["usuario_id"];

// Verifica se recebeu o ID da receita
if (!isset($_GET["id"])) {
    die("Receita não encontrada.");
}

$idReceita = intval($_GET["id"]);

// Busca a receita do usuário
$sql = "SELECT * FROM receitas WHERE id = ? AND usuario_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $idReceita, $usuario_id);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    die("Você não pode editar esta receita.");
}

$receita = $resultado->fetch_assoc();


// ==========================
// SALVAR ALTERAÇÕES
// ==========================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"]);
    $categoria = trim($_POST["categoria"]);
    $regiao = trim($_POST["regiao"]);
    $tempo = $_POST["tempo_preparo"];
    $rendimento = trim($_POST["rendimento"]);
    $ingredientes = trim($_POST["ingredientes"]);
    $modo = trim($_POST["modo_preparo"]);

    // mantém a imagem atual
    $imagem = $receita["imagem"];

    // usuário enviou uma nova imagem?
    if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] == 0) {

        // limite de 2MB
        if ($_FILES["imagem"]["size"] > 2 * 1024 * 1024) {
            die("Imagem muito grande. Máximo permitido: 2 MB.");
        }

        $novoNome = uniqid() . "_" . basename($_FILES["imagem"]["name"]);
        $pasta = "uploads/";

        if (!is_dir($pasta)) {
            mkdir($pasta, 0777, true);
        }

        move_uploaded_file($_FILES["imagem"]["tmp_name"], $pasta . $novoNome);

        // apaga a imagem antiga
        if (!empty($imagem) && file_exists($pasta . $imagem)) {
            unlink($pasta . $imagem);
        }

        $imagem = $novoNome;
    }

    // UPDATE
    $sql = "UPDATE receitas SET
        nome=?,
        categoria=?,
        regiao=?,
        tempo_preparo=?,
        rendimento=?,
        ingredientes=?,
        modo_preparo=?,
        imagem=?
        WHERE id=? AND usuario_id=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssissssii", $nome, $categoria, $regiao, $tempo, $rendimento, $ingredientes, $modo, $imagem, $idReceita, $usuario_id);
    $stmt->execute();

    header("Location: receita_usuario.php?id=" . $idReceita);
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Receita - Kinachi</title>
    <!-- Reaproveitando o CSS unificado -->
    <link rel="stylesheet" href="stylehomegeral.css">
    <style>
        .form-container {
            max-width: 750px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .form-card {
            background: white;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        }
        .form-card h2 {
            color: #463b7e;
            margin-bottom: 5px;
            font-size: 26px;
        }
        .form-card .subtitle {
            color: #888;
            font-size: 15px;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
        }
        .form-group label {
            font-weight: bold;
            color: #463b7e;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            font-size: 15px;
            background-color: #fcfcfc;
            box-sizing: border-box;
            transition: border-color 0.3s, background-color 0.3s;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #0d8a8a;
            background-color: #fff;
            outline: none;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .imagem-atual-container {
            background: #fdfcff;
            border: 1px dashed #ced4da;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 20px;
        }
        .imagem-atual-container h3 {
            font-size: 14px;
            color: #463b7e;
            margin-bottom: 12px;
        }
        .imagem-atual-container img {
            max-width: 220px;
            height: 150px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(70, 59, 126, 0.1);
        }
        .botoes-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        .btn-action {
            padding: 14px 20px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            flex: 1;
            transition: transform 0.2s, opacity 0.2s;
        }
        .btn-action:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }
        .btn-save {
            background: linear-gradient(135deg, #463b7e, #0d8a8a);
            color: white;
        }
        .btn-cancel {
            background: #f5f0f0;
            color: #e04f3c;
            border: 1px solid #fadbd8;
        }
    </style>
</head>
<body>

    <!-- Cabeçalho Oficial Kinachi -->
    <header class="main-header">
        <div class="logo">Kinachi</div>
        <nav class="navbar">
            <a href="homegeral.php">Home</a>
            <a href="favoritos.php">Favoritos</a>
            <a href="mostrar_receitas.php">Receitas</a>
            <a href="perfil.php" class="active">Usuário</a>
        </nav>
        <div class="user-actions">
            <a href="logout.php" class="btn-logout">Sair</a>
        </div>
    </header>

    <!-- Estrutura do Formulário -->
    <div class="form-container">
        <div class="form-card">
            <h2>Editar Receita</h2>
            <div class="subtitle"><?= htmlspecialchars($receita["nome"]) ?></div>
            
            <form method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label>Nome da Receita</label>
                    <input type="text" name="nome" value="<?= htmlspecialchars($receita["nome"]) ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Categoria</label>
                        <select name="categoria" required>
                            <option value="Café da Manhã" <?= $receita["categoria"] == "Café da Manhã" ? "selected" : "" ?>>Café da Manhã</option>
                            <option value="Almoço" <?= $receita["categoria"] == "Almoço" ? "selected" : "" ?>>Almoço</option>
                            <option value="Jantar" <?= $receita["categoria"] == "Jantar" ? "selected" : "" ?>>Jantar</option>
                            <option value="Lanche" <?= $receita["categoria"] == "Lanche" ? "selected" : "" ?>>Lanche</option>
                            <option value="Sobremesa" <?= $receita["categoria"] == "Sobremesa" ? "selected" : "" ?>>Sobremesa</option>
                            <option value="Massas" <?= $receita["categoria"] == "Massas" ? "selected" : "" ?>>Massas</option>
                            <option value="Carnes" <?= $receita["categoria"] == "Carnes" ? "selected" : "" ?>>Carnes</option>
                            <option value="Saladas" <?= $receita["categoria"] == "Saladas" ? "selected" : "" ?>>Saladas</option>
                            <option value="Bebidas" <?= $receita["categoria"] == "Bebidas" ? "selected" : "" ?>>Bebidas</option>
                            <option value="Vegetariana" <?= $receita["categoria"] == "Vegetariana" ? "selected" : "" ?>>Vegetariana</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Região</label>
                        <select name="regiao" required>
                            <option value="Norte" <?= $receita["regiao"] == "Norte" ? "selected" : "" ?>>Norte</option>
                            <option value="Nordeste" <?= $receita["regiao"] == "Nordeste" ? "selected" : "" ?>>Nordeste</option>
                            <option value="Centro-Oeste" <?= $receita["regiao"] == "Centro-Oeste" ? "selected" : "" ?>>Centro-Oeste</option>
                            <option value="Sudeste" <?= $receita["regiao"] == "Sudeste" ? "selected" : "" ?>>Sudeste</option>
                            <option value="Sul" <?= $receita["regiao"] == "Sul" ? "selected" : "" ?>>Sul</option>
                            <option value="Internacional" <?= $receita["regiao"] == "Internacional" ? "selected" : "" ?>>Internacional</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Tempo de preparo (minutos)</label>
                        <input type="number" name="tempo_preparo" value="<?= htmlspecialchars($receita["tempo_preparo"]) ?>">
                    </div>

                    <div class="form-group">
                        <label>Rendimento</label>
                        <input type="text" name="rendimento" value="<?= htmlspecialchars($receita["rendimento"]) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Ingredientes</label>
                    <textarea name="ingredientes" required><?= htmlspecialchars($receita["ingredientes"]) ?></textarea>
                </div>

                <div class="form-group">
                    <label>Modo de preparo</label>
                    <textarea name="modo_preparo" required><?= htmlspecialchars($receita["modo_preparo"]) ?></textarea>
                </div>

                <div class="imagem-atual-container">
                    <h3>Imagem Atual</h3>
                    <?php if(!empty($receita["imagem"])) { ?>
                        <img src="uploads/<?= htmlspecialchars($receita["imagem"]) ?>" alt="Capa atual">
                    <?php } else { ?>
                        <p style="color: #888; font-size: 14px;">Esta receita ainda não possui uma imagem definida.</p>
                    <?php } ?>
                </div>

                <div class="form-group">
                    <label>Escolher nova imagem (opcional)</label>
                    <input type="file" name="imagem" accept="image/*">
                </div>

                <div class="botoes-group">
                    <button type="submit" class="btn-action btn-save">Salvar Alterações</button>
                    <a href="receita_usuario.php?id=<?= $receita["id"] ?>" class="btn-action btn-cancel">Cancelar</a>
                </div>

            </form>
        </div>
    </div>

</body>
</html>