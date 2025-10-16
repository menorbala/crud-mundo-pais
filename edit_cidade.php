<?php
include 'db_config.php';

$message = '';
$cidade = null;

// Buscar países para o dropdown
$paises_sql = "SELECT id_pais, nome FROM paises";
$paises_result = $conn->query($paises_sql);

if (isset($_GET['id'])) {
    $id_cidade = $_GET['id'];
    $sql = "SELECT * FROM cidades WHERE id_cidade = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_cidade);
    $stmt->execute();
    $result = $stmt->get_result();
    $cidade = $result->fetch_assoc();
    $stmt->close();

    if (!$cidade) {
        $message = "Cidade não encontrada.";
    }
} else if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cidade'])) {
    $id_cidade = $_POST['id_cidade'];
    $nome = $_POST['nome'];
    $id_pais = $_POST['id_pais'];
    $populacao = $_POST['populacao'];

    $sql = "UPDATE cidades SET nome = ?, id_pais = ?, populacao = ? WHERE id_cidade = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siii", $nome, $id_pais, $populacao, $id_cidade);

    if ($stmt->execute()) {
        $message = "Cidade atualizada com sucesso!";
        // Recarregar dados da cidade após a atualização
        $sql = "SELECT * FROM cidades WHERE id_cidade = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_cidade);
        $stmt->execute();
        $result = $stmt->get_result();
        $cidade = $result->fetch_assoc();
        $stmt->close();
    } else {
        $message = "Erro ao atualizar cidade: " . $conn->error;
    }
} else {
    header("Location: cidades.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cidade</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Editar Cidade</h1>
        <p><a href="cidades.php">Voltar para a Lista de Cidades</a></p>

        <?php if ($message): ?>
            <p style="color: green;"><?php echo $message; ?></p>
        <?php endif; ?>

        <?php if ($cidade): ?>
            <form action="edit_cidade.php" method="POST">
                <input type="hidden" name="id_cidade" value="<?php echo $cidade['id_cidade']; ?>">
                <div class="form-group">
                    <label for="nome">Nome:</label>
                    <input type="text" id="nome" name="nome" value="<?php echo $cidade['nome']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="id_pais">País:</label>
                    <select id="id_pais" name="id_pais" required>
                        <?php
                        // Resetar o ponteiro do resultado para reutilizar
                        $paises_result->data_seek(0);
                        while($pais_row = $paises_result->fetch_assoc()):
                        ?>
                            <option value="<?php echo $pais_row['id_pais']; ?>" <?php echo ($pais_row['id_pais'] == $cidade['id_pais']) ? 'selected' : ''; ?>><?php echo $pais_row['nome']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="populacao">População:</label>
                    <input type="number" id="populacao" name="populacao" value="<?php echo $cidade['populacao']; ?>">
                </div>
                <div class="form-group">
                    <button type="submit" name="update_cidade">Atualizar Cidade</button>
                </div>
            </form>
        <?php else: ?>
            <p>Cidade não encontrada para edição.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php $conn->close(); ?>
