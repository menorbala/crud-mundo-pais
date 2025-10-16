<?php
include 'db_config.php';

$message = '';

// Lógica para adicionar país
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_pais'])) {
    $nome = $_POST['nome'];
    $continente = $_POST['continente'];
    $populacao = $_POST['populacao'];
    $idioma = $_POST['idioma'];

    $sql = "INSERT INTO paises (nome, continente, populacao, idioma) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssis", $nome, $continente, $populacao, $idioma);

    if ($stmt->execute()) {
        $message = "País adicionado com sucesso!";
    } else {
        $message = "Erro ao adicionar país: " . $conn->error;
    }
    $stmt->close();
}

// Lógica para excluir país
if (isset($_GET['delete_id'])) {
    $id_pais = $_GET['delete_id'];

    // Verificar se existem cidades associadas a este país
    $check_sql = "SELECT COUNT(*) FROM cidades WHERE id_pais = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $id_pais);
    $check_stmt->execute();
    $check_stmt->bind_result($count);
    $check_stmt->fetch();
    $check_stmt->close();

    if ($count > 0) {
        $message = "Não é possível excluir o país, pois existem cidades associadas a ele. Exclua as cidades primeiro.";
    } else {
        $sql = "DELETE FROM paises WHERE id_pais = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_pais);

        if ($stmt->execute()) {
            $message = "País excluído com sucesso!";
        } else {
            $message = "Erro ao excluir país: " . $conn->error;
        }
        $stmt->close();
    }
}

// Lógica para buscar países
$sql = "SELECT * FROM paises";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Países</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Gerenciar Países</h1>
        <p><a href="index.php">Voltar para o Início</a></p>

        <?php if ($message): ?>
            <p style="color: green;"><?php echo $message; ?></p>
        <?php endif; ?>

        <h2>Adicionar Novo País</h2>
        <form action="paises.php" method="POST">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            <div class="form-group">
                <label for="continente">Continente:</label>
                <input type="text" id="continente" name="continente" required>
            </div>
            <div class="form-group">
                <label for="populacao">População:</label>
                <input type="number" id="populacao" name="populacao">
            </div>
            <div class="form-group">
                <label for="idioma">Idioma:</label>
                <input type="text" id="idioma" name="idioma">
            </div>
            <div class="form-group">
                <button type="submit" name="add_pais">Adicionar País</button>
            </div>
        </form>

        <h2>Lista de Países</h2>
        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Continente</th>
                        <th>População</th>
                        <th>Idioma</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id_pais']; ?></td>
                            <td><?php echo $row['nome']; ?></td>
                            <td><?php echo $row['continente']; ?></td>
                            <td><?php echo $row['populacao']; ?></td>
                            <td><?php echo $row['idioma']; ?></td>
                            <td>
                                <a href="edit_pais.php?id=<?php echo $row['id_pais']; ?>" class="btn btn-edit">Editar</a>
                                <a href="paises.php?delete_id=<?php echo $row['id_pais']; ?>" class="btn btn-delete" onclick="return confirm('Tem certeza que deseja excluir este país?');">Excluir</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Nenhum país cadastrado.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php $conn->close(); ?>
