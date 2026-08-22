<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Produtos Cadastrados</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h2 {
            color: #1e40af;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #dbeafe;
        }
    </style>
</head>

<body>

    <h2>Produtos Cadastrados</h2>

    <?php
    $codigo = $_POST['codigo'] ?? [];
    $nome = $_POST['nome'] ?? [];
    $preco = $_POST['preco'] ?? [];
    $fabricante = $_POST['fabricante'] ?? [];
    $validade = $_POST['validade'] ?? [];

    echo "<table>
    <tr>
        <th>Código</th>
        <th>Nome do produto</th>
        <th>Preço</th>
        <th>Fabricante</th>
        <th>Data de validade</th>
    </tr>";

    foreach ($nome as $i => $item) {

        echo "
        <tr>
            <td>" . htmlspecialchars($codigo[$i]) . "</td>
            <td>" . htmlspecialchars($nome[$i]) . "</td>
            <td>R$ " . htmlspecialchars($preco[$i]) . "</td>
            <td>" . htmlspecialchars($fabricante[$i]) . "</td>
            <td>" . htmlspecialchars($validade[$i]) . "</td>
        </tr>
        ";
    }

    echo "</table>";
    ?>

</body>

</html>
