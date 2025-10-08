<?php
include 'db_config.php';

$message = '';

// Lógica para adicionar cidade
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_cidade'])) {
    $nome = $_POST['nome'];
    $id_pais = $_POST['id_pais'];
    $populacao = $_POST['populacao'];

    $sql = "INSERT INTO cidades (nome, id_pais, populacao) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sis", $nome, $id_pais, $populacao);

    if ($stmt->execute()) {
        $message = "Cidade adicionada com sucesso!";
    } else {
        $message = "Erro ao adicionar cidade: " . $conn->error;
    }
    $stmt->close();
}

// Lógica para excluir cidade
if (isset($_GET['delete_id'])) {
    $id_cidade = $_GET['delete_id'];

    $sql = "DELETE FROM cidades WHERE id_cidade = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_cidade);

    if ($stmt->execute()) {
        $message = "Cidade excluída com sucesso!";
    } else {
        $message = "Erro ao excluir cidade: " . $conn->error;
    }
    $stmt->close();
}

// Lógica para buscar cidades
$sql = "SELECT c.id_cidade, c.nome AS cidade_nome, c.populacao, p.nome AS pais_nome FROM cidades c JOIN paises p ON c.id_pais = p.id_pais";
$result = $conn->query($sql);

// Buscar países para o dropdown
$paises_sql = "SELECT id_pais, nome FROM paises";
$paises_result = $conn->query($paises_sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Cidades</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Gerenciar Cidades</h1>
        <p><a href="index.php">Voltar para o Início</a></p>

        <?php if ($message): ?>
            <p style="color: green;"><?php echo $message; ?></p>
        <?php endif; ?>

        <h2>Adicionar Nova Cidade</h2>
        <form action="cidades.php" method="POST">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            <div class="form-group">
                <label for="id_pais">País:</label>
                <select id="id_pais" name="id_pais" required>
                    <option value="">Selecione um país</option>
                    <?php while($pais_row = $paises_result->fetch_assoc()): ?>
                        <option value="<?php echo $pais_row['id_pais']; ?>"><?php echo $pais_row['nome']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="populacao">População:</label>
                <input type="number" id="populacao" name="populacao">
            </div>
            <div class="form-group">
                <button type="submit" name="add_cidade">Adicionar Cidade</button>
            </div>
        </form>

        <h2>Lista de Cidades</h2>
        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome da Cidade</th>
                        <th>País</th>
                        <th>População</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id_cidade']; ?></td>
                            <td><?php echo $row['cidade_nome']; ?></td>
                            <td><?php echo $row['pais_nome']; ?></td>
                            <td><?php echo $row['populacao']; ?></td>
                            <td>
                                <a href="edit_cidade.php?id=<?php echo $row['id_cidade']; ?>" class="btn btn-edit">Editar</a>
                                <a href="cidades.php?delete_id=<?php echo $row['id_cidade']; ?>" class="btn btn-delete" onclick="return confirm('Tem certeza que deseja excluir esta cidade?');">Excluir</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Nenhuma cidade cadastrada.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php $conn->close(); ?>
