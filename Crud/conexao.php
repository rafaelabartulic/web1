
<?php
/**
 * Arquivo de conexão com o banco de dados
 * Projeto CRUD - Academia
 */

try {

    // Dados do banco de dados
    $servidor = "localhost";
    $banco = "crud";
    $usuario = "root";
    $senha = "";

    // Criando a conexão PDO
    $conexao = new PDO(
        "mysql:host=$servidor;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    // Configurando para exibir erros do PDO
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Configurando o modo de busca dos dados
    $conexao->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $erro) {

    die("Erro na conexão com o banco de dados: " . $erro->getMessage());

}
?>
