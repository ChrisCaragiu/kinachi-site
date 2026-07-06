<?php
session_start();
require "conexao.php";

$sql = "SELECT r.*, u.nome AS autor 
        FROM receitas r 
        INNER JOIN usuarios u 
        ON r.usuario_id = u.id 
        ORDER BY data_cadastro DESC";

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kinachi - Home</title>
    <link rel="stylesheet" href="stylehomegeral.css">
</head>
<body>

    <header class="main-header">
        <div class="logo">Kinachi</div>
        <nav class="navbar">
            <a href="homegeral.php" class="active">Home</a>
            <a href="favoritos.php">Favoritos</a>
            <a href="mostrar_receitas.php">Receitas</a>
            <a href="perfil.php">Perfil</a>
        </nav>
        <div class="user-actions">
            <a href="logout.php" class="btn-logout">Sair</a>
        </div>
    </header>

    <main>
        <h2>Receitas Recentes</h2>
        
        <div class="cards">
            
            <?php 
            if ($resultado && $resultado->num_rows > 0) {
                while($receita = $resultado->fetch_assoc()) { 
            ?>
                <div class="card">
                    <div class="card-image-wrapper">
                        <img src="uploads/<?php echo $receita['imagem']; ?>" alt="Imagem da receita">
                    </div>
                    
                    <div class="card-content">
                        <h3><?php echo htmlspecialchars($receita['nome']); ?></h3>
                        <p><strong>Autor:</strong> <?php echo htmlspecialchars($receita['autor']); ?></p>
                        <p><strong>Categoria:</strong> <?php echo htmlspecialchars($receita['categoria']); ?></p>
                        <p><strong>Tempo:</strong> <?php echo $receita['tempo_preparo']; ?> min</p>
                        
                        <a href="receita_unitaria.php?id=<?php echo $receita['id']; ?>" class="btn-recipe">Ver Receita</a>
                    </div>
                </div>
            <?php 
                }
            } else {
                echo "<p style='color: #666; grid-column: 1/-1;'>Nenhuma receita cadastrada ainda.</p>";
            }
            ?>

        </div>
    </main>

</body>
</html>