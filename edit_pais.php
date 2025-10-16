<?php
include 'db_config.php';

$message = '';
$pais = null;

if (isset($_GET['id'])) {
    $id_pais = $_GET['id'];
    $sql = "SELECT * FROM paises WHERE id_pais = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_pais);
    $stmt->execute();
    $result = $stmt->get_result();
    $pais = $result->fetch_assoc();
    $stmt->close();

    if (!$pais) {
        $message = "País não encontrado.";
    }
} else if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_pais'])) {
    $id_pais = $_POST['id_pais'];
    $nome = $_POST['nome'];
    $continente = $_POST['continente'];
    $populacao = $_POST['populacao'];
    $idioma = $_POST['idioma'];

    $sql = "UPDATE paises SET nome = ?, continente = ?, populacao = ?, idioma = ? WHERE id_pais = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisi", $nome, $continente, $populacao, $idioma, $id_pais);

    if ($stmt->execute()) {
        $message = "País atualizado com sucesso!";
        // Recarregar dados do país após a atualização
        $sql = "SELECT * FROM paises WHERE id_pais = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_pais);
        $stmt->execute();
        $result = $stmt->get_result();
        $pais = $result->fetch_assoc();
        $stmt->close();
    } else {
        $message = "Erro ao atualizar país: " . $conn->error;
    }
} else {
    header("Location: paises.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar País</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Editar País</h1>
        <p><a href="paises.php">Voltar para a Lista de Países</a></p>

        <?php if ($message): ?>
            <p style="color: green;"><?php echo $message; ?></p>
        <?php endif; ?>

        <?php if ($pais): ?>
            <form action="edit_pais.php" method="POST">
                <input type="hidden" name="id_pais" value="<?php echo $pais['id_pais']; ?>">
                <div class="form-group">
                    <label for="nome">Nome:</label>
                    <input type="text" id="nome" name="nome" value="<?php echo $pais['nome']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="continente">Continente:</label>
                    <input type="text" id="continente" name="continente" value="<?php echo $pais['continente']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="populacao">População:</label>
                    <input type="number" id="populacao" name="populacao" value="<?php echo $pais['populacao']; ?>">
                </div>
                <div class="form-group">
                    <label for="idioma">Idioma:</label>
                    <input type="text" id="idioma" name="idioma" value="<?php echo $pais['idioma']; ?>">
                </div>
                <div class="form-group">
                    <button type="submit" name="update_pais">Atualizar País</button>
                </div>
            </form>
        <?php else: ?>
            <p>País não encontrado para edição.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php $conn->close(); ?>
