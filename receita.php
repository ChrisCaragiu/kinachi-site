<?php
include("conexao.php"); //

// Verifica se foi enviado o ID
if(!isset($_GET["id"])){
    die("Receita não encontrada."); //
}

$id = $_GET["id"]; //

// Busca a receita
$sql = "SELECT r.*, u.nome AS autor 
        FROM receitas r 
        INNER JOIN usuarios u 
        ON r.usuario_id = u.id 
        WHERE r.id = ?"; //

$stmt = $conn->prepare($sql); //
$stmt->bind_param("i", $id); //
$stmt->execute(); //

$resultado = $stmt->get_result(); //

if($resultado->num_rows == 0){
    die("Receita não encontrada."); //
}

$receita = $resultado->fetch_assoc(); //

// Busca os ingredientes
$sqlIngredientes = "SELECT ingrediente 
                    FROM ingredientes 
                    WHERE receita_id = ?"; //

$stmtIngredientes = $conn->prepare($sqlIngredientes); //
$stmtIngredientes->bind_param("i", $id); //
$stmtIngredientes->execute(); //

$ingredientes = $stmtIngredientes->get_result(); //
?>

<!DOCTYPE html>
<html lang="pt-BR"> //
<head>
    <meta charset="UTF-8"> //
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> //
    <title><?php echo htmlspecialchars($receita["nome"]); ?></title> //
    <!-- Vinculando o mesmo estilo visual da home -->
    <link rel="stylesheet" href="stylehomegeral.css"> //
</head>
<body>

    <!-- Cabeçalho idêntico às outras páginas -->
    <header class="main-header">
        <div class="logo">Kinachi</div>
        <nav class="navbar">
            <a href="homegeral.php">Home</a>
            <a href="favoritos.php">Favoritos</a>
            <a href="receita.php" class="active">Receitas</a>
            <a href="perfil.php">Perfil</a>
        </nav>
        <div class="user-actions">
            <a href="logout.php" class="btn-logout">Sair</a>
        </div>
    </header>

    <!-- Container da Visualização Interna -->
    <main class="recipe-detail-container">
        <a href="homegeral.php" class="btn-back">← Voltar para a Home</a> //

        <div class="recipe-detail-card">
            <?php if($receita["imagem"] != "") { ?> //
                <div class="recipe-large-image">
                    <img src="uploads/<?php echo $receita["imagem"]; ?>" alt="Imagem de <?php echo htmlspecialchars($receita["nome"]); ?>"> //
                </div>
            <?php } ?> //

            <div class="recipe-detail-body">
                <h1><?php echo htmlspecialchars($receita["nome"]); ?></h1> //
                <hr> //

                <div class="recipe-meta-grid">
                    <p><strong>Categoria:</strong> <?php echo htmlspecialchars($receita["categoria"]); ?></p> //
                    <p><strong>Região:</strong> <?php echo htmlspecialchars($receita["regiao"]); ?></p> //
                    <p><strong>Tempo:</strong> <?php echo $receita["tempo_preparo"]; ?> minutos</p> //
                    <p><strong>Rendimento:</strong> <?php echo htmlspecialchars($receita["rendimento"]); ?></p> //
                    <p><strong>Autor:</strong> <?php echo htmlspecialchars($receita["autor"]); ?></p> //
                </div>

                <hr> //

                <h3>Ingredientes</h3> //
                <ul class="ingredients-list"> //
                    <?php while($ingrediente = $ingredientes->fetch_assoc()){ ?> //
                        <li><?php echo htmlspecialchars($ingrediente["ingrediente"]); ?></li> //
                    <?php } ?> //
                </ul> //

                <hr> //

                <h3>Modo de preparo</h3> //
                <div class="recipe-instructions">
                    <p><?php echo nl2br(htmlspecialchars($receita["modo_preparo"])); ?></p/> //
                </div>
            </div>
        </div>
    </main>

</body> //
</html> //