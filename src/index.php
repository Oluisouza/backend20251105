<?php

require_once __DIR__ . '/includes/database.php';

$stmt = $pdo->query("SELECT id, name, email FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$message = '';
if (isset($_GET['status'])) {
    switch ($_GET['status']) {
        case 'success':
            $message = "<div class='message success'>Usuário cadastrado com sucesso!</div>";
            break;
        case 'duplicate':
            $message = "<div class='message error'>Erro: Este e-mail já está cadastrado.</div>";
            break;
        case 'error':
            $message = "<div class='message error'>Ocorreu um erro ao cadastrar o usuário.</div>";
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Usuários</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Seção do Formulário -->
        <div class="form-section">
            <h2>Cadastrar Novo Usuário</h2>
            <form method="POST" action="add_user.php">
                <label for="name">Nome:</label>
                <input type="text" id="name" name="name" required>
                
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" required>
                
                <input type="submit" value="Cadastrar">
            </form>
            <!-- Exibe a mensagem de feedback aqui -->
            <?= $message ?>
        </div>

        <!-- Seção da Lista de Usuários -->
        <div class="list-section">
            <h2>Usuários Cadastrados</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['id']) ?></td>
                            <td><?= htmlspecialchars($user['name']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>