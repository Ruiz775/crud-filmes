<?php
session_start();
session_destroy();

// Inicializa o array de filmes na sessão se ele não existir
if (!isset($_SESSION['filmes'])) {
    $_SESSION['filmes'] = [
        ['id' => 1, 'titulo' => 'O Poderoso Chefão', 'diretor' => 'Francis Ford Coppola'],
        ['id' => 2, 'titulo' => 'James', 'diretor' => 'Francis Ford Coppola'],
        ['id' => 3, 'titulo' => 'Gustavo o Mestre', 'diretor' => 'Ruiz']
    ];
}
//teste157

// CREATE: Adicionar um novo filme
if (isset($_POST['adicionar'])) {
    $novoId = uniqid(); // Gera um ID único simples
    $_SESSION['filmes'][] = [
        'id' => $novoId,
        'titulo' => $_POST['titulo'],
        'diretor' => $_POST['diretor']
    ];
    header("Location: filmes.php");
    exit;
}

// DELETE: Remover um filme
if (isset($_GET['remover'])) {
    $idRemover = $_GET['remover'];
    foreach ($_SESSION['filmes'] as $key => $filme) {
        if ($filme['id'] === $idRemover) {
            unset($_SESSION['filmes'][$key]);
        }
    }
    header("Location: filmes.php");
    exit;
}

// UPDATE (Parte 1): Carregar os dados para o formulário de edição
$filmeEditando = null;
if (isset($_GET['editar'])) {
    $idEditar = $_GET['editar'];
    foreach ($_SESSION['filmes'] as $filme) {
        if ($filme['id'] === $idEditar) {
            $filmeEditando = $filme;
            break;
        }
    }
}

// UPDATE (Parte 2): Salvar a edição
if (isset($_POST['salvar_edicao'])) {
    $idSalvar = $_POST['id'];
    foreach ($_SESSION['filmes'] as $key => $filme) {
        if ($filme['id'] === $idSalvar) {
            $_SESSION['filmes'][$key]['titulo'] = $_POST['titulo'];
            $_SESSION['filmes'][$key]['diretor'] = $_POST['diretor'];
        }
    }
    header("Location: filmes.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD de Filmes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        h1, h2 {
            text-align: center;
            color: #2c3e50;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        form {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 20px;
        }
        input[type="text"] {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 8px 15px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover { background-color: #2980b9; }
        .btn-cancelar { background-color: #e74c3c; text-decoration: none; padding: 8px 15px; color: white; border-radius: 4px; font-size: 14px;}
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th { background-color: #2c3e50; color: white; }
        .btn-acao {
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 4px;
            color: white;
            font-size: 14px;
        }
        .btn-editar { background-color: #f39c12; }
        .btn-remover { background-color: #e74c3c; }
    </style>
</head>
<body>


    <h1>Catálogo de Filmes da Maria</h1>

    <h1>Filmes Favoritos do James</h1>


    <div class="container">
        <h2><?php echo $filmeEditando ? 'Editar Filme' : 'Novo Filme'; ?></h2>
        
        <?php if ($filmeEditando): ?>
            <form method="POST" action="filmes.php">
                <input type="hidden" name="id" value="<?php echo $filmeEditando['id']; ?>">
                <input type="text" name="titulo" value="<?php echo $filmeEditando['titulo']; ?>" required>
                <input type="text" name="diretor" value="<?php echo $filmeEditando['diretor']; ?>" required>
                <button type="submit" name="salvar_edicao">Salvar</button>
                <a href="filmes.php" class="btn-cancelar">Cancelar</a>
            </form>
        <?php else: ?>
            <form method="POST" action="filmes.php">
                <input type="text" name="titulo" placeholder="Título do Filme" required>
                <input type="text" name="diretor" placeholder="Diretor" required>
                <button type="submit" name="adicionar">Adicionar</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="container">
        <table>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Diretor</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['filmes'] as $filme): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($filme['titulo']); ?></td>
                        <td><?php echo htmlspecialchars($filme['diretor']); ?></td>
                        <td>
                            <a href="filmes.php?editar=<?php echo $filme['id']; ?>" class="btn-acao btn-editar">Editar</a>
                            <a href="filmes.php?remover=<?php echo $filme['id']; ?>" class="btn-acao btn-remover">Remover</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($_SESSION['filmes'])): ?>
                    <tr>
                        <td colspan="3" style="text-align: center;">Nenhum filme cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
