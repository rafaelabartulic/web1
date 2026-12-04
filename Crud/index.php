
<?php
/**
 * Projeto de aplicação CRUD utilizando PDO - Agenda de Academia
 *
 * Alexandre Bezerra Barbosa
 */

// Verificar se foi enviado dados via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (isset($_POST["id"]) && $_POST["id"] != null) ? $_POST["id"] : "";
    $nome = (isset($_POST["nome"]) && $_POST["nome"] != null) ? $_POST["nome"] : "";
    $idade = (isset($_POST["idade"]) && $_POST["idade"] != null) ? $_POST["idade"] : "";
    $altura = (isset($_POST["altura"]) && $_POST["altura"] != null) ? $_POST["altura"] : "";
    $objetivo = (isset($_POST["objetivo"]) && $_POST["objetivo"] != null) ? $_POST["objetivo"] : "";
    $peso = (isset($_POST["peso"]) && $_POST["peso"] != null) ? $_POST["peso"] : NULL;

} else {
    $id = (isset($_GET["id"]) && $_GET["id"] != null) ? $_GET["id"] : "";
    $nome = NULL;
    $idade = NULL;
    $altura = NULL;
    $objetivo = NULL;
    $peso = NULL;
}

// Cria a conexão com o banco de dados
try {
    $conexao = new PDO("mysql:host=localhost;dbname=crud", "root", "");
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexao->exec("set names utf8");
   
} catch (PDOException $erro) {
    echo "Erro na conexão: " . $erro->getMessage();
}

// Bloco If que Salva os dados no Banco - atua como Create e Update
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "save" && $nome != "") {
    try {
        if ($id != "") {
            $stmt = $conexao->prepare("UPDATE Academia SET nome=?, idade=?, peso=?, altura=?, objetivo=? WHERE id = ?");

            $stmt->bindParam(1, $nome);
            $stmt->bindParam(2, $idade);
            $stmt->bindParam(3, $peso);
            $stmt->bindParam(4, $altura);
            $stmt->bindParam(5, $objetivo);
            $stmt->bindParam(6, $id);

        } else {
            $stmt = $conexao->prepare("INSERT INTO Academia (nome, idade, peso, altura, objetivo) VALUES (?, ?, ?, ?, ?)");

            $stmt->bindParam(1, $nome);
            $stmt->bindParam(2, $idade);
            $stmt->bindParam(3, $peso);
            $stmt->bindParam(4, $altura);
            $stmt->bindParam(5, $objetivo);
        }

        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                echo "Dados cadastrados com sucesso!";

                $id = null;
                $nome = null;
                $idade = null;
                $altura = null;
                $objetivo = null;
                $peso = null;

            } else {
                echo "Erro ao tentar efetivar cadastro";
            }

        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql");
        }

    } catch (PDOException $erro) {
        echo "Erro: " . $erro->getMessage();
    }
}

// Bloco if que recupera as informações no formulário, etapa utilizada pelo Update
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "upd" && $id != "") {
    try {
        $stmt = $conexao->prepare("SELECT * FROM Academia WHERE id = ?");
        $stmt->bindParam(1, $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $rs = $stmt->fetch(PDO::FETCH_OBJ);

            if ($rs) {
                $id = $rs->id;
                $nome = $rs->Nome;
                $idade = $rs->idade;
                $altura = $rs->altura;
                $objetivo = $rs->Objetivo;
                $peso = $rs->peso;
            }

        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql");
        }

    } catch (PDOException $erro) {
        echo "Erro: " . $erro->getMessage();
    }
}

// Bloco if utilizado pela etapa Delete
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "del" && $id != "") {
    try {
        $stmt = $conexao->prepare("DELETE FROM Academia WHERE id = ?");
        $stmt->bindParam(1, $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo "Registo foi excluído com êxito";
            $id = null;

        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql");
        }

    } catch (PDOException $erro) {
        echo "Erro: " . $erro->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Agenda da Academia</title>
</head>

<body>
<link rel="stylesheet" href="style.css">
<center>
  
    <h1>Agenda de Contatos da Academia</h1>
    <br><hr>
    <p>Inserir informações pessoais aqui:</p>
    <br>
    
    <form action="?act=save" method="POST" name="form1">

        <input type="hidden" name="id"
        value="<?php echo isset($id) ? htmlspecialchars($id) : ''; ?>" />

        nome:
        <input type="text" name="nome"
        value="<?php echo isset($nome) ? htmlspecialchars($nome) : ''; ?>" />

        idade:
        <input type="text" name="idade"
        value="<?php echo isset($idade) ? htmlspecialchars($idade) : ''; ?>" />

        altura:
        <input type="text" name="altura"
        value="<?php echo isset($altura) ? htmlspecialchars($altura) : ''; ?>" />

        objetivo:
        <input type="text" name="objetivo"
        value="<?php echo isset($objetivo) ? htmlspecialchars($objetivo) : ''; ?>" />

        peso:
        <input type="text" name="peso"
        value="<?php echo isset($peso) ? htmlspecialchars($peso) : ''; ?>" />

        <input type="submit" value="salvar" />
        <button type="button" onclick="novoContato()">novo</button>


        <hr>

    </form>

    <table border="1" width="100%">

        <tr>
            <th>Nome</th>
            <th>Idade</th>
            <th>Altura</th>
            <th>Objetivo</th>
            <th>Peso</th>
            <th>Ações</th>
        </tr>

        <?php

        // Bloco que realiza o papel do Read - recupera os dados e apresenta na tela
        try {
            $stmt = $conexao->prepare("SELECT * FROM Academia");


            if ($stmt->execute()) {

                while ($rs = $stmt->fetch(PDO::FETCH_OBJ)) {

                    echo "<tr>";
                
                    echo "<td>" . htmlspecialchars($rs->Nome) . "</td>";
                    echo "<td>" . htmlspecialchars($rs->idade) . "</td>";
                    echo "<td>" . htmlspecialchars($rs->altura) . "</td>";                 
                    echo "<td>" . htmlspecialchars($rs->Objetivo) . "</td>";
                    echo "<td>" . htmlspecialchars($rs->peso) . "</td>";

                    echo "<td>
                        <center>
                            <a class=\"btn-alterar\" href=\"?act=upd&id=" . $rs->id . "\">[Alterar]</a>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <a class=\"btn-alterar\" href=\"?act=del&id=" . $rs->id . "\">[Excluir]</a>
                        </center>
                    </td>";

                    echo "</tr>";
                }

            } else {
                echo "Erro: Não foi possível recuperar os dados do banco de dados";
            }

        } catch (PDOException $erro) {
            echo "Erro: " . $erro->getMessage();
        }

        ?>

    </table>

</center>
<script>
function novoContato() {
    document.form1.reset();

    document.querySelector('input[name="id"]').value = '';
}
</script>
</body>
</html>
