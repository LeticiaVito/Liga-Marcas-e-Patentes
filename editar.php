<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = $_GET['id'];

    $conn = new mysqli("localhost", "root", "", "liga_mp");
    if ($conn->connect_error) {
        die("Erro: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT * FROM registros_marca WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $registro = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    ?>

    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Editar Registro</title>
        <style>
            body { font-family: Arial; background: #f8f8f8; padding: 20px; }
            form { background: white; padding: 20px; max-width: 500px; margin: auto; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
            label { display: block; margin-top: 15px; }
            input, select { width: 100%; padding: 10px; margin-top: 5px; }
            button { margin-top: 20px; padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; }
        </style>
    </head>
    <body>
        <h2>Editar Registro de Marca</h2>
        <form action="editar.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $registro['id']; ?>">
            <label>Nome:</label>
            <input type="text" name="nome" value="<?php echo $registro['nome']; ?>" required>

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo $registro['email']; ?>" required>

            <label>Telefone:</label>
            <input type="text" name="telefone" value="<?php echo $registro['telefone']; ?>" required>

            <label>Segmento:</label>
            <select name="segmento" required>
                <?php
                $segmentos = ["Tecnologia", "Saúde", "Alimentação", "Moda", "Serviços", "Educação", "Outros"];
                foreach ($segmentos as $s) {
                    $sel = $registro['segmento'] === $s ? 'selected' : '';
                    echo "<option value='$s' $sel>$s</option>";
                }
                ?>
            </select>

            <label>Marca:</label>
            <input type="text" name="marca" value="<?php echo $registro['marca']; ?>" required>

            <button type="submit">Salvar Alterações</button>
        </form>
    </body>
    </html>

    <?php
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli("localhost", "root", "", "liga_mp");
    if ($conn->connect_error) {
        die("Erro: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("UPDATE registros_marca SET nome=?, email=?, telefone=?, segmento=?, marca=? WHERE id=?");
    $stmt->bind_param("sssssi", $_POST['nome'], $_POST['email'], $_POST['telefone'], $_POST['segmento'], $_POST['marca'], $_POST['id']);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: painelAdmin.php");
    exit();
}
?>