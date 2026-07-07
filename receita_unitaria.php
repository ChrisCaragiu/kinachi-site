<?php
session_start();
require "conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION["usuario_id"];

if (!isset($_GET["id"])) {
    die("Receita não encontrada.");
}

$idReceita = intval($_GET["id"]);

// LÓGICA DE FAVORITAR / REMOVER
if (isset($_POST["acao_favorito"])) {
    if ($_POST["acao_favorito"] == "favoritar") {
        $sqlFav = "INSERT IGNORE INTO favoritos (usuario_id, receita_id) VALUES (?, ?)";
    } else {
        $sqlFav = "DELETE FROM favoritos WHERE usuario_id = ? AND receita_id = ?";
    }
    $stmtFav = $conn->prepare($sqlFav);
    $stmtFav->bind_param("ii", $usuario_id, $idReceita);
    $stmtFav->execute();
    
    // Atualiza a página para refletir a mudança
    header("Location: receita_unitaria.php?id=" . $idReceita);
    exit;
}

// Busca os dados da receita
$sql = "SELECT r.*, u.nome AS autor 
        FROM receitas r 
        INNER JOIN usuarios u ON r.usuario_id = u.id 
        WHERE r.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $idReceita);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    die("Receita não encontrada.");
}

$receita = $resultado->fetch_assoc();

// Verifica se ESTA receita já está favoritada por ESTE usuário
$sqlCheck = "SELECT id FROM favoritos WHERE usuario_id = ? AND receita_id = ?";
$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->bind_param("ii", $usuario_id, $idReceita);
$stmtCheck->execute();
$jaFavoritou = $stmtCheck->get_result()->num_rows > 0;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($receita["nome"]) ?> - Kinachi</title>
    <link rel="stylesheet" href="stylehomegeral.css">
    
    <style>
        .recipe-container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .recipe-card { background: white; border-radius: 30px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.04); }
        .recipe-banner { width: 100%; height: 400px; overflow: hidden; background-color: #fcfcfc; position: relative; }
        .recipe-banner img { width: 100%; height: 100%; object-fit: cover; }
        .recipe-body { padding: 40px; }
        
        /* Cabeçalho Interno com Título e Favorito alinhados */
        .recipe-header-title { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 20px; }
        .recipe-body h1 { color: #463b7e; font-size: 32px; margin: 0; }
        
        .btn-fav { border: none; padding: 10px 20px; border-radius: 15px; font-weight: bold; cursor: pointer; transition: 0.3s; font-size: 14px; display: flex; align-items: center; gap: 8px; }
        .btn-fav.nao-favoritado { background: #f0edf9; color: #463b7e; }
        .btn-fav.favoritado { background: #e04f3c; color: white; }
        .btn-fav:hover { transform: scale(1.03); }

        .recipe-meta-grid { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 35px; }
        .meta-badge { background: #f0edf9; color: #463b7e; padding: 10px 18px; border-radius: 15px; font-size: 14px; font-weight: 500; }
        .meta-badge strong { color: #0d8a8a; }
        .recipe-section { margin-top: 35px; border-top: 1px solid #f2f2f2; padding-top: 25px; }
        .recipe-section h2 { color: #463b7e; font-size: 22px; margin-bottom: 15px; }
        .recipe-text { color: #555; line-height: 1.8; font-size: 16px; white-space: pre-line; }
        .recipe-actions { display: flex; margin-top: 40px; padding-top: 25px; border-top: 2px solid #f5f5f5; }
        
        .btn-back { padding: 12px 25px; text-decoration: none; border-radius: 12px; font-weight: bold; font-size: 15px; background: #f5f0f0; color: #463b7e; border: 1px solid #e3dcfa; transition: 0.2s; }
        .btn-back:hover { opacity: 0.9; }
    </style>
</head>
<body>

    <header class="main-header">
        <div class="logo">Kinachi</div>
        <nav class="navbar">
            <a href="homegeral.php">Home</a>
            <a href="favoritos.php">Favoritos</a>
            <a href="mostrar_receitas.php" class="active">Receitas</a>
            <a href="perfil.php">Usuário</a>
        </nav>
        <div class="user-actions">
            <a href="logout.php" class="btn-logout">Sair</a>
        </div>
    </header>

    <main class="recipe-container">
        <div class="recipe-card">
            <div class="recipe-banner">
                <?php if(!empty($receita["imagem"])) { ?>
                    <img src="uploads/<?= htmlspecialchars($receita["imagem"]) ?>" alt="Foto de <?= htmlspecialchars($receita["nome"]) ?>">
                <?php } else { ?>
                    <img src="uploads/sem-imagem.png" alt="Sem imagem disponível">
                <?php } ?>
            </div>

            <div class="recipe-body">
                <div class="recipe-header-title">
                    <h1><?= htmlspecialchars($receita["nome"]) ?></h1>
                    
                    <!-- Formulário do Botão de Favoritos -->
                    <form method="POST">
                        <?php if ($jaFavoritou) { ?>
                            <button type="submit" name="acao_favorito" value="desfavoritar" class="btn-fav favoritado">
                                ❤️ Favoritado
                            </button>
                        <?php } else { ?>
                            <button type="submit" name="acao_favorito" value="favoritar" class="btn-fav nao-favoritado">
                                🤍 Favoritar
                            </button>
                        <?php } ?>
                    </form>
                </div>

                <div class="recipe-meta-grid">
                    <div class="meta-badge"><strong>Categoria:</strong> <?= htmlspecialchars($receita["categoria"]) ?></div>
                    <div class="meta-badge"><strong>Região:</strong> <?= htmlspecialchars($receita["regiao"]) ?></div>
                    <div class="meta-badge"><strong>Tempo:</strong> <?= htmlspecialchars($receita["tempo_preparo"]) ?> min</div>
                    <div class="meta-badge"><strong>Rendimento:</strong> <?= htmlspecialchars($receita["rendimento"]) ?></div>
                    <div class="meta-badge"><strong>Criado por:</strong> <em><?= htmlspecialchars($receita["autor"]) ?></em></div>
                </div>

                <section class="recipe-section">
                    <h2>Ingredientes</h2>
                    <div class="recipe-text">
                        <?= nl2br(htmlspecialchars($receita["ingredientes"])) ?>
                    </div>
                </section>

                <section class="recipe-section">
                    <h2>Modo de Preparo</h2>
                    <div class="recipe-text">
                        <?= nl2br(htmlspecialchars($receita["modo_preparo"])) ?>
                    </div>
                </section>

                <div class="recipe-actions">
                    <a href="homegeral.php" class="btn-back">← Voltar para as Receitas</a>
                </div>
            </div>
        </div>
    </main>

</body>
</html>