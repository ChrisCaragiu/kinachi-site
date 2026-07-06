<?php
session_start();
require "conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION["usuario_id"];

// Busca apenas as receitas favoritadas por este usuário específico
$sql = "SELECT r.*, u.nome AS autor 
        FROM favoritos f
        INNER JOIN receitas r ON f.receita_id = r.id
        INNER JOIN usuarios u ON r.usuario_id = u.id
        WHERE f.usuario_id = ?
        ORDER BY f.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Favoritos - Kinachi</title>
    <link rel="stylesheet" href="stylehomegeral.css">
    <style>
        main { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        main h2 { color: #463b7e; font-size: 28px; margin-bottom: 30px; }
        .cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; }
        
        .recipe-card { background: white; border-radius: 25px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); transition: 0.3s ease; display: flex; flex-direction: column; }
        .recipe-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(70, 59, 126, 0.1); }
        
        .card-image-wrapper { width: 100%; height: 200px; overflow: hidden; background-color: #f5f5f5; }
        .card-image-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        .card-body { padding: 25px; display: flex; flex-direction: column; flex-grow: 1; }
        .card-body h3 { color: #463b7e; margin: 0 0 12px 0; font-size: 20px; }
        .card-meta { font-size: 14px; color: #666; margin-bottom: 8px; }
        .card-meta strong { color: #463b7e; }
        
        .btn-view-recipe { display: block; text-align: center; background: linear-gradient(135deg, #463b7e, #0d8a8a); color: white; text-decoration: none; padding: 12px; border-radius: 15px; font-weight: bold; margin-top: auto; font-size: 15px; }
    </style>
</head>
<body>

    <header class="main-header">
        <div class="logo">Kinachi</div>
        <nav class="navbar">
            <a href="homegeral.php">Home</a>
            <a href="favoritos.php" class="active">Favoritos</a>
            <a href="mostrar_receitas.php">Receitas</a>
            <a href="perfil.php">Usuário</a>
        </nav>
        <div class="user-actions">
            <a href="logout.php" class="btn-logout">Sair</a>
        </div>
    </header>

    <main>
        <h2>Sua Coleção de Favoritos ❤️</h2>
        
        <div class="cards-grid">
            <?php 
            if ($resultado && $resultado->num_rows > 0) {
                while($receita = $resultado->fetch_assoc()) { 
                    $imagemExibicao = (!empty($receita['imagem'])) ? "uploads/" . $receita['imagem'] : "uploads/sem-imagem.png";
            ?>
                <div class="recipe-card">
                    <div class="card-image-wrapper">
                        <img src="<?php echo $imagemExibicao; ?>" alt="Imagem de <?php echo htmlspecialchars($receita['nome']); ?>">
                    </div>
                    
                    <div class="card-body">
                        <h3><?php echo htmlspecialchars($receita['nome']); ?></h3>
                        <div class="card-meta"><strong>Autor:</strong> <?php echo htmlspecialchars($receita['autor']); ?></div>
                        <div class="card-meta"><strong>Categoria:</strong> <?php echo htmlspecialchars($receita['categoria']); ?></div>
                        <div class="card-meta"><strong>Tempo:</strong> <?php echo $receita['tempo_preparo']; ?> min</div>
                        
                        <a href="receita_unitaria.php?id=<?php echo $receita['id']; ?>" class="btn-view-recipe">Ver Receita Completa</a>
                    </div>
                </div>
            <?php 
                }
            } else {
                echo "<p style='color: #888; grid-column: 1/-1; text-align: center; padding: 40px;'>Você ainda não salvou nenhuma receita como favorita.</p>";
            }
            ?>
        </div>
    </main>

</body>
</html>