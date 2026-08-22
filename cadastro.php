<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro de Produtos - Passo 2</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h2,
        h3 {
            color: #1e40af;
        }

        p {
            margin: 6px 0;
        }

        input {
            padding: 8px;
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            background: #1e40af;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 15px;
        }

        hr {
            border: none;
            border-top: 1px solid #ddd;
            margin: 20px 0;
        }
    </style>
</head>

<body>

    <h2>Cadastro de Produtos</h2>

    <form method="post" action="impressao.php">

        <?php
        $nro = isset($_POST['nro']) ? (int) $_POST['nro'] : 0;

        for ($i = 0; $i < $nro; $i++) {

            echo "
            <h3>Produto " . ($i + 1) . "</h3>

            <p>
                Código:
                <input type='text' name='codigo[]' required>
            </p>

            <p>
                Nome do produto:
                <input type='text' name='nome[]' required>
            </p>

            <p>
                Preço:
                <input type='number' step='0.01' name='preco[]' required>
            </p>

            <p>
                Fabricante:
                <input type='text' name='fabricante[]' required>
            </p>

            <p>
                Data de validade:
                <input type='date' name='validade[]' required>
            </p>

            <hr>
            ";
        }
        ?>

        <button type="submit">Enviar</button>

    </form>

</body>

</html>
