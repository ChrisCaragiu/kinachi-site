<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require "conexao.php";

// Processamento do Formulário (Back-end)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = $_SESSION["usuario_id"];
    $nome = $_POST["nome"];
    $categoria = $_POST["categoria"];
    $regiao = $_POST["regiao"];
    $tempo = $_POST["tempo_preparo"];
    $rendimento = $_POST["rendimento"];
    $ingredientes = $_POST["ingredientes"];
    $modo = $_POST["modo_preparo"];
    
    // Upload da Imagem
    $imagem = null;
    if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] == 0) {
        $nomeImg = uniqid() . "_" . $_FILES["imagem"]["name"];
        $pasta = "uploads/";
        
        if (!is_dir($pasta)) {
            mkdir($pasta, 0777, true);
        }
        
        if (move_uploaded_file($_FILES["imagem"]["tmp_name"], $pasta . $nomeImg)) {
            $imagem = $nomeImg;
        }
    }

    // Inserção no Banco de Dados
    $sql = "INSERT INTO receitas (usuario_id, nome, categoria, regiao, tempo_preparo, rendimento, ingredientes, modo_preparo, imagem) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssissss", $usuario_id, $nome, $categoria, $regiao, $tempo, $rendimento, $ingredientes, $modo, $imagem);
    
    if ($stmt->execute()) {
        header("Location: mostrar_receitas.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Receita - Kinachi</title>
    <!-- Reaproveitando a folha de estilo geral -->
    <link rel="stylesheet" href="stylehomegeral.css">
    <style>
        /* Ajustes específicos e elegantes apenas para os campos do formulário */
        .form-container {
            max-width: 700px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .form-card {
            background: white;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .form-card h2 {
            color: #463b7e;
            margin-bottom: 25px;
            font-size: 26px;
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
            transition: border-color 0.3s;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #0d8a8a;
            outline: none;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .btn-submit {
            background: linear-gradient(135deg, #463b7e, #0d8a8a);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
            transition: opacity 0.3s;
        }
        .btn-submit:hover {
            opacity: 0.9;
        }
        .btn-back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-back-link:hover {
            color: #463b7e;
        }
    </style>
</head>
<body>

    <!-- Cabeçalho Padrão do Sistema -->
    <header class="main-header">
        <div class="logo">Kinachi</div>
        <nav class="navbar">
            <a href="homegeral.php">Home</a>
            <a href="favoritos.php">Favoritos</a>
            <a href="receitas.php" class="active">Receitas</a>
            <a href="usuarios.php">Usuários</a>
        </nav>
        <div class="user-actions">
            <a href="logout.php" class="btn-logout">Sair</a>
        </div>
    </header>

    <!-- Área do Formulário -->
    <div class="form-container">
        <div class="form-card">
            <h2>Cadastrar Nova Receita</h2>
            
            <form action="cadastrar_receita.php" method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label for="nome">Nome da Receita</label>
                    <input type="text" id="nome" name="nome" required placeholder="Ex: Bolo de Cenoura Fudge">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="categoria">Categoria</label>
                        <select id="categoria" name="categoria" required>
                            <option value="">Selecione uma categoria</option>
                            <option value="Café da Manhã">Café da Manhã</option>
                            <option value="Almoço">Almoço</option>
                            <option value="Jantar">Jantar</option>
                            <option value="Lanche">Lanche</option>
                            <option value="Sobremesa">Sobremesa</option>
                            <option value="Massas">Massas</option>
                            <option value="Carnes">Carnes</option>
                            <option value="Saladas">Saladas</option>
                            <option value="Bebidas">Bebidas</option>
                            <option value="Vegetariana">Vegetariana</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="regiao">Região</label>
                        <select id="regiao" name="regiao" required>
                            <option value="">Selecione uma região</option>
                            <option value="Norte">Norte</option>
                            <option value="Nordeste">Nordeste</option>
                            <option value="Centro-Oeste">Centro-Oeste</option>
                            <option value="Sudeste">Sudeste</option>
                            <option value="Sul">Sul</option>
                            <option value="Internacional">Internacional</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tempo_preparo">Tempo de preparo (minutos)</label>
                        <input type="number" id="tempo_preparo" name="tempo_preparo" required placeholder="Ex: 45">
                    </div>

                    <div class="form-group">
                        <label for="rendimento">Rendimento</label>
                        <input type="text" id="rendimento" name="rendimento" required placeholder="Ex: 8 porções">
                    </div>
                </div>

                <div class="form-group">
                    <label for="ingredientes">Ingredientes</label>
                    <textarea id="ingredientes" name="ingredientes" required placeholder="Insira um ingrediente por linha..."></textarea>
                </div>

                <div class="form-group">
                    <label for="modo_preparo">Modo de preparo</label>
                    <textarea id="modo_preparo" name="modo_preparo" required placeholder="Descreva as etapas do preparo aqui..."></textarea>
                </div>

                <div class="form-group">
                    <label for="imagem">Imagem da Receita</label>
                    <input type="file" id="imagem" name="imagem" accept="image/*">
                </div>

                <button type="submit" class="btn-submit">Salvar Receita</button>
                
                <a href="receitas.php" class="btn-back-link">← Cancelar e Voltar</a>
            </form>
        </div>
    </div>

</body>
</html>