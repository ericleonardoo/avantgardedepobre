Senha do InfinityFree: TWSE3bpigb



sql100.infinityfree.com
if0_40230953
TWSE3bpigb
if0_40230953_tomazinhodophp





<?php
    include "config.php";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = htmlspecialchars($_POST['nome']);
        $sobrenome = htmlspecialchars($_POST['sobrenome']);
        $telefone = htmlspecialchars($_POST['telefone']);
        $data_nascimento = $_POST['data_nascimento'];
        $email = htmlspecialchars($_POST['email']);
        $senha = htmlspecialchars($_POST['senha']);
        try {
            $valida = "SELECT 1 FROM cadastro WHERE email = '$email'";
            $result = mysqli_query($conn, $valida);
            if (mysqli_num_rows($result) == 1) {
                echo "E-mail já cadastrado.";
            } else {
                $hash_senha = password_hash($senha, PASSWORD_DEFAULT);
                $sql = "INSERT INTO cadastro (nome, sobrenome, telefone, data_nascimento, email, senha)
                        VALUES ('$nome', '$sobrenome', '$telefone', '$data_nascimento', '$email', '$hash_senha')";
                        mysqli_query($conn, $sql);
                        echo "Cadastro realizado com sucesso! <a href='login.html'>Login</a>";
            }
        } catch (mysqli_sql_exception $e) {
            die('Erro ao processar o cadastro.' . $e->getMessage());
        } finally {
            mysqli_close($conn);
        }
    }
?>







<div class="container">
        <h2 class="titulo">Bem-vindo,
            <?php
            session_start();
            if(!isset($_SESSION['usuario'])){
                header("Location: login.html");
                exit;
            } else {
                echo htmlspecialchars($_SESSION['usuario_nome']);
            }
            ?>
        </h2>
        <p><a href="logout.php" class="logout">Sair</a></p><br>
        <p><a href="alterarsenha.html">Alterar Senha</a></p>
    </div>


    <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel</title>
</head>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    .container {
        max-width: 600px;
        margin: 50px auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .titulo {
        text-align: center;
        color: #333;
    }

    .logout {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background-color: #ff4d4d;
        color: white;
        text-decoration: none;
        border-radius: 5px;
    }

    .logout:hover {
        background-color: #e60000;
    }
</style>

<body>
    <h2>
        Olá
        <?php 
            session_start();
            if(!isset($_SESSION['usuario'])) {
                header("Location: login.html");
                exit();
            }else {
                echo htmlspecialchars($_SESSION['usuario']);
            }
        ?>
    </h2>
    <p><a href="logout.php">Sair</a></p>
    <br>
    <p><a href="alterarsenha.html">Alterar Senha</a></p>
    <br>
    <p><a href="cadastraproduto.php">Cadastrar Produto</a></p>
    <br>
    <p><a href="atualizaproduto.php">Atualizar Produtos</a></p>
    <br>
    <p><a href="cadastraimagem.php">Cadastra Imagens</a></p>
    <br>
    <p><a href="venda.php">Loja de Produtos</a></p>
</body>
</html>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Vendas</title>
</head>
<body>
    <h2>Loja de Produtos</h2>
    <a href="carrinho.php">Ver Carrinho</a><br><br>
    <?php
        session_start();
        include "classes.php";
        $vendeProduto = new Produto("","","","");
        $produtos = $vendeProduto->consultaProduto();
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $quantidade = $_POST['quantidade'];
            if(!isset($_SESSION['carrinho'])) {
                $_SESSION['carrinho'] = [];
            }
            if (isset($_SESSION['carrinho'][$id])) {
                $_SESSION['carrinho'][$id] += $quantidade;
            } else {
                $_SESSION['carrinho'][$id] = $quantidade;
            }
            echo "<script>alert('Produto adicionado ao carrinho!');</script>";
        }
        if ($produtos && count($produtos) > 0) {
            foreach ($produtos as $prod) {
                echo "<img src='{$prod['caminhoImagem']}' alt='{$prod['produto']}''>
                <h3>{$prod['produto']}</h3>
                <p>R$ {$prod['preco']}</p>
                <form method='post'>
                <input type='hidden' name='id' value='{$prod['id']}'>
                <input type='number' name='quantidade' value='1' min='1'>
                <button type='submit'>Comprar</button>
                </form>";
            }
        } else {
            echo "<p>Nenhum produto disponível.</p>";
        }
    ?>
</body>
</html>