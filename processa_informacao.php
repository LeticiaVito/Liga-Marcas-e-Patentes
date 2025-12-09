<?php
// Conexão com o banco
$servername = "localhost";
$username = "root";         // troque se necessário
$password = "Comvc@255";             // troque se necessário
$database = "liga_mp";    // troque para o nome do seu banco

$conn = new mysqli($servername, $username, $password, $database);

// Verifica a conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Coleta os dados do formulário
$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['Telefone'];
$segmento = $_POST['Segmento'];
$marca = $_POST['marca'];

// Upload da imagem
$foto = $_FILES['brand-photo'];
$nome_foto = basename($foto["name"]);
$caminho_destino = "uploads/" . $nome_foto;
move_uploaded_file($foto["tmp_name"], $caminho_destino);

// Insere no banco
$sql = "INSERT INTO registros_marca (nome, email, telefone, segmento, marca, foto_marca)
        VALUES ('$nome', '$email', '$telefone', '$segmento', '$marca', '$caminho_destino')";

if ($conn->query($sql) === TRUE) {
    // Redireciona com mensagem de sucesso
    header("Location: sucesso.html");
    exit();
} else {
    echo "Erro: " . $conn->error;
}

$conn->close();
?>
