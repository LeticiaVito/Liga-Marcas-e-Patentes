<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Registros de Marca</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #222;
            color: white;
            padding: 20px;
            text-align: center;
        }
        main {
            padding: 30px;
        }
        h1 {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #555;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .actions button {
            padding: 6px 12px;
            margin-right: 5px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }
        .edit {
            background-color: #28a745;
            color: white;
        }
        .delete {
            background-color: #dc3545;
            color: white;
        }
        img.thumbnail {
            max-width: 60px;
            height: auto;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Dashboard - Registros de Marca</h1>
    </header>
    <main>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Segmento</th>
                    <th>Marca</th>
                    <th>Imagem</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Conexão com o banco
                $conn = new mysqli("localhost", "root", "Comvc@255", "liga_mp");
                if ($conn->connect_error) {
                    die("Erro: " . $conn->connect_error);
                }

                // Começo da busca de dados
                $sql = "SELECT * FROM registros_marca ORDER BY data_envio DESC";
                $result = $conn->query($sql);

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['telefone']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['segmento']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['marca']) . "</td>";
                    echo "<td><img src='" . $row['foto_marca'] . "' class='thumbnail'></td>";
                    echo "<td>" . $row['data_envio'] . "</td>";
                    
                    echo "<td class='actions'>
                            <form action='editar.php' method='GET' style='display:inline;'>
                                <input type='hidden' name='id' value='" . $row['id'] . "'>
                                <button class='edit'>Editar</button>
                            </form>
                            <form action='excluir.php' method='POST' style='display:inline;' onsubmit='return confirm(`Tem certeza que deseja excluir?`);'>
                                <input type='hidden' name='id' value='" . $row['id'] . "'>
                                <button class='delete'>Excluir</button>
                            </form>
                          </td>";
                    echo "</tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </main>
</body>
</html>