<?php
header('Content-Type: application/json'); // Define que a resposta é JSON

// Configuração do banco de dados
include('config.php');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        $nome = htmlspecialchars($_POST['nome'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $telefone = htmlspecialchars($_POST['telefone'] ?? '');
        $mensagem = htmlspecialchars($_POST['mensagem'] ?? '');

        if ($nome && $email && $mensagem) {
            $sql = "INSERT INTO contatos (nome, email, telefone, mensagem) VALUES (:nome, :email, :telefone, :mensagem)";
            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute([
                ':nome' => $nome,
                ':email' => $email,
                ':telefone' => $telefone,
                ':mensagem' => $mensagem
            ])) {
                echo json_encode(['status' => 'success', 'message' => 'Mensagem lançada ao espaço!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Falha no motor de envio.']);
            }
        } else {
            echo json_encode(['status' => 'invalid', 'message' => 'Coordenadas inválidas. Preencha os campos.']);
        }
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Erro de conexão: ' . $e->getMessage()]);
}
exit;