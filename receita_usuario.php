<?php
session_start();
require "conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET["id"])) {
    die("Receita não encontrada.");
}

$idReceita = intval($_GET["id"]);

$sql = "SELECT * FROM receitas WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $idReceita);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    die("Receita não encontrada.");
}

$receita = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($receita["nome"]) ?> - Kinachi</title>
    <!-- Vincula o CSS global unificado -->
    <link rel="stylesheet" href="stylehomegeral.css">
    
    <style>
        .recipe-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .recipe-card {
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        }

        .recipe-banner {
            width: 100%;
            height: 400px;
            overflow: hidden;
            background-color: #fcfcfc;
        }

        .recipe-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .recipe-body {
            padding: 40px;
        }

        .recipe-body h1 {
            color: #463b7e;
            font-size: 32px;
            margin-bottom: 20px;
        }

        /* Badges de informação alinhados com o design */
        .recipe-meta-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 35px;
        }

        .meta-badge {
            background: #f0edf9;
            color: #463b7e;
            padding: 10px 18px;
            border-radius: 15px;
            font-size: 14px;
            font-weight: 500;
        }

        .meta-badge strong {
            color: #0d8a8a;
        }

        /* Seções de Ingredientes e Preparo */
        .recipe-section {
            margin-top: 35px;
            border-top: 1px solid #f2f2f2;
            padding-top: 25px;
        }

        .recipe-section h2 {
            color: #463b7e;
            font-size: 22px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .recipe-text {
            color: #555;
            line-height: 1.8;
            font-size: 16px;
            white-space: pre-line;
        }

        /* Grupo de botões estilizados */
        .recipe-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 40px;
            padding-top: 25px;
            border-top: 2px solid #f5f5f5;
        }

        .btn-recipe-action {
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: bold;
            font-size: 15px;
            text-align: center;
            transition: transform 0.2s, opacity 0.2s;
        }

        .btn-recipe-action:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .btn-back {
            background: #f5f0f0;
            color: #463b7e;
            border: 1px solid #e3dcfa;
        }

        .btn-edit {
            background: linear-gradient(135deg, #463b7e, #0d8a8a);
            color: white;
            margin-left: auto; /* Empurra os botões de gerenciamento para a direita */
        }

        .btn-delete {
            background: #fdf2f2;
            color: #e04f3c;
            border: 1px solid #fadbd8;
        }

        /* Responsividade para telas menores */
        @media (max-width: 600px) {
            .btn-edit {
                margin-left: 0;
            }
            .btn-recipe-action {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- Menu Superior Padrão Kinachi -->
    <header class="main-header">
        <div class="logo">Kinachi</div>
        <nav class="navbar">
            <a href="homegeral.php">Home</a>
            <a href="favoritos.php">Favoritos</a>
            <a href="mostrar_receitas.php">Receitas</a>
            <a href="perfil.php">Usuário</a>
        </nav>
        <div class="user-actions">
            <a href="logout.php" class="btn-logout">Sair</a>
        </div>
    </header>

    <!-- Container do Conteúdo -->
    <main class="recipe-container">
        <div class="recipe-card">
            
            <!-- Banner da Imagem -->
            <div class="recipe-banner">
                <?php if(!empty($receita["imagem"])) { ?>
                    <img src="uploads/<?= htmlspecialchars($receita["imagem"]) ?>" alt="Foto de <?= htmlspecialchars($receita["nome"]) ?>">
                <?php } else { ?>
                    <img src="uploads/sem-imagem.png" alt="Sem imagem disponível">
                <?php } ?>
            </div>

            <!-- Corpo da Receita -->
            <div class="recipe-body">
                <h1><?= htmlspecialchars($receita["nome"]) ?></h1>

                <!-- Grade de Metadados -->
                <div class="recipe-meta-grid">
                    <div class="meta-badge"><strong>Categoria:</strong> <?= htmlspecialchars($receita["categoria"]) ?></div>
                    <div class="meta-badge"><strong>Região:</strong> <?= htmlspecialchars($receita["regiao"]) ?></div>
                    <div class="meta-badge"><strong>Tempo:</strong> <?= htmlspecialchars($receita["tempo_preparo"]) ?> min</div>
                    <div class="meta-badge"><strong>Rendimento:</strong> <?= htmlspecialchars($receita["rendimento"]) ?></div>
                </div>

                <!-- Seção: Ingredientes -->
                <section class="recipe-section">
                    <h2>Ingredientes</h2>
                    <div class="recipe-text">
                        <?= nl2br(htmlspecialchars($receita["ingredientes"])) ?>
                    </div>
                </section>

                <!-- Seção: Modo de Preparo -->
                <section class="recipe-section">
                    <h2>Modo de Preparo</h2>
                    <div class="recipe-text">
                        <?= nl2br(htmlspecialchars($receita["modo_preparo"])) ?>
                    </div>
                </section>

                <!-- Ações da Receita -->
                <div class="recipe-actions">
                    <a href="perfil.php" class="btn-recipe-action btn-back">← Voltar ao Perfil</a>
                    
                    <a href="editar_receita.php?id=<?= $receita["id"] ?>" class="btn-recipe-action btn-edit">Editar Receita</a>
                    
                    <a href="excluir_receita.php?id=<?= $receita["id"] ?>" 
                       class="btn-recipe-action btn-delete"
                       onclick="return confirm('Tem certeza que deseja excluir esta receita?')">
                       Excluir Receita
                    </a>
                </div>

            </div>
        </div>
    </main>

</body>
</html>