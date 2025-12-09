<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];

    $conn = new mysqli("localhost", "root", "", "liga_mp");
    if ($conn->connect_error) {
        die("Erro: " . $conn->connect_error);
    }

    // Buscar caminho da imagem para deletar o arquivo
    $queryImg = $conn->prepare("SELECT foto_marca FROM registros_marca WHERE id = ?");
    $queryImg->bind_param("i", $id);
    $queryImg->execute();
    $result = $queryImg->get_result();
    $imgRow = $result->fetch_assoc();
    if ($imgRow && file_exists($imgRow['foto_marca'])) {
        unlink($imgRow['foto_marca']);
    }
    $queryImg->close();

    // Deletar do banco
    $stmt = $conn->prepare("DELETE FROM registros_marca WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $conn->close();
    header("Location: painelAdmin.php");
    exit();
}
?>