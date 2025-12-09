<?php
    // Configurações do banco de dados
    $servername = "localhost";
    $username = "root";
    $password = "Comvc@255";
    $dbname = "liga_mp";

    // Conexão com o banco de dados
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Verifica a conexão
    if ($conn->connect_error) {
        die("<p style='color: red;'>Falha na conexão: " . $conn->connect_error . "</p>");
    }

    // Processamento do formulário quando enviado
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nome = $_POST['nome'] ?? '';
        $email = $_POST['email'] ?? '';
        $telefone = $_POST['telefone'] ?? '';
        $segmento = $_POST['segmento'] ?? '';
        $nome_marca = $_POST['nome_marca'] ?? '';

        // Upload da logo e armazenamento do caminho
        $logo = null;
        if (!empty($_FILES["logo"]["name"])) {
            $diretorio = "uploads/";
            $nome_arquivo = basename($_FILES["logo"]["name"]);
            $caminho = $diretorio . $nome_arquivo;
            
            if (move_uploaded_file($_FILES["logo"]["tmp_name"], $caminho)) {
                $logo = $caminho; // Salva apenas o caminho no banco
            }
        }

        // Insere os dados no banco
        $sql = "INSERT INTO clientes (nome, email, telefone, logo, segmento, nome_marca) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $nome, $email, $telefone, $logo, $segmento, $nome_marca);

        if ($stmt->execute()) {
            $mensagem = "<p style='color: green;'>Dados inseridos com sucesso!</p>";
        } else {
            $mensagem = "<p style='color: red;'>Erro ao inserir dados: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }

    // Recupera os dados dos clientes cadastrados
    $sql = "SELECT nome, email, telefone, logo, segmento, nome_marca FROM clientes";
    $result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Cliente</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 900px;
            margin-bottom: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-top: 10px;
            font-weight: bold;
        }
        input {
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            margin-top: 15px;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 8px;
            border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        img {
            max-width: 50px;
            height: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Cadastro de Cliente</h2>
        <?php echo isset($mensagem) ? $mensagem : ''; ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required>

            <label for="telefone">Telefone:</label>
            <input type="tel" id="telefone" name="telefone" required>

            <label for="segmento">Segmento:</label>
            <input type="text" id="segmento" name="segmento" required>

            <label for="nome_marca">Nome da Marca:</label>
            <input type="text" id="nome_marca" name="nome_marca" required>

            <label for="logo">Logo da Marca:</label>
            <input type="file" id="logo" name="logo">

            <button type="submit">Cadastrar</button>
        </form>
    </div>

    <div class="container">
        <h2>Clientes Cadastrados</h2>
        <table>
            <tr>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Logo</th>
                <th>Segmento</th>
                <th>Nome da Marca</th>
            </tr>
            <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>{$row['nome']}</td>";
                        echo "<td>{$row['email']}</td>";
                        echo "<td>{$row['telefone']}</td>";
                        echo "<td>";
                        if (!empty($row['logo'])) {
                            echo "<img src='{$row['logo']}' alt='Logo'>";
                        } else {
                            echo "Sem imagem";
                        }
                        echo "</td>";
                        echo "<td>{$row['segmento']}</td>";
                        echo "<td>{$row['nome_marca']}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>Nenhum cliente cadastrado ainda.</td></tr>";
                }
                $conn->close();
            ?>
        </table>
    </div>
</body>
</html>
