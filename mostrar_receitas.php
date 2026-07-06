<?php
session_start();
require "conexao.php";

// Busca TODAS as receitas do banco de dados e traz junto o nome de quem a cadastrou
$sql = "SELECT r.*, u.nome AS autor 
        FROM receitas r 
        INNER JOIN usuarios u 
        ON r.usuario_id = u.id 
        ORDER BY r.id DESC";

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todas as Receitas - Kinachi</title>
    <!-- Vincula o estilo geral do sistema -->
    <link rel="stylesheet" href="stylehomegeral.css">
    <style>
        .panel-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .panel-header h2 {
            color: #463b7e;
            margin: 0;
            font-size: 28px;
        }
        .btn-add-recipe {
            background: linear-gradient(135deg, #463b7e, #0d8a8a);
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 15px;
            font-weight: bold;
            font-size: 15px;
            box-shadow: 0 4px 15px rgba(13, 138, 138, 0.2);
            transition: transform 0.2s, opacity 0.2s;
        }
        .btn-add-recipe:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }
        .table-card {
            background: white;
            padding: 30px;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            overflow-x: auto;
        }
        .custom-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .custom-table th {
            color: #0d8a8a;
            padding: 15px;
            font-size: 16px;
            border-bottom: 2px solid #f2f2f2;
        }
        .custom-table td {
            padding: 18px 15px;
            color: #555;
            font-size: 15px;
            border-bottom: 1px solid #f9f9f9;
        }
        .recipe-title {
            font-weight: bold;
            color: #463b7e;
            text-decoration: none;
        }
        .recipe-title:hover {
            text-decoration: underline;
        }
        .badge-category {
            background: #f0edf9;
            color: #463b7e;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <!-- Menu Superior Padrão -->
    <header class="main-header">
        <div class="logo">Kinachi</div>
        <nav class="navbar">
            <a href="homegeral.php">Home</a>
            <a href="favoritos.php">Favoritos</a>
            <a href="mostrar_receitas.php" class="active">Receitas</a>
            <a href="perfil.php">Perfil</a>
        </nav>
        <div class="user-actions">
            <a href="logout.php" class="btn-logout">Sair</a>
        </div>
    </header>

    <!-- Conteúdo Principal -->
    <main class="panel-container">
        
        <div class="panel-header">
            <h2>Todas as Receitas Cadastradas</h2>
            <a href="cadastrar_receita.php" class="btn-add-recipe">+ Nova Receita</a>
        </div>

        <div class="table-card">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Nome da Receita</th>
                        <th>Categoria</th>
                        <th>Região</th>
                        <th>Tempo</th>
                        <th>Criado por</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($resultado && $resultado->num_rows > 0) {
                        while($linha = $resultado->fetch_assoc()) { 
                    ?>
                        <tr>
                            <td>
                                <!-- O clique no título cumpre o papel de visualizar a receita -->
                                <a href="receita_unitaria.php?id=<?php echo $linha['id']; ?>" class="recipe-title">
                                    <?php echo htmlspecialchars($linha['nome']); ?>
                                </a>
                            </td>
                            <td>
                                <span class="badge-category"><?php echo htmlspecialchars($linha['categoria']); ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($linha['regiao']); ?></td>
                            <td><?php echo $linha['tempo_preparo']; ?> min</td>
                            <td><em style="color: #888;"><?php echo htmlspecialchars($linha['autor']); ?></em></td>
                        </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='5' style='text-align: center; color: #999; padding: 40px;'>Nenhuma receita cadastrada no sistema até o momento.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>