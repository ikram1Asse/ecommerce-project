<?php // actionSeConnecter.php (migrated)
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

$login = isset($_POST['login']) ? trim($_POST['login']) : '';
$psw = isset($_POST['psw']) ? $_POST['psw'] : '';

if ($login === '' || $psw === '') {
    header('Location: login.php?err=2');
    exit();
}

try {
    include __DIR__ . '/config/db.php';
    $stmt = $pdo->prepare('SELECT id_vendeur, nom, login, psw FROM vendeurs WHERE login = ? LIMIT 1');
    $stmt->execute([$login]);

    if ($stmt->rowCount() !== 1) {
        header('Location: login.php?err=1');
        exit();
    }

    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    $storedHash = $user['psw'] ?? '';

    if (password_verify($psw, $storedHash)) {
        $_SESSION['id'] = $user['id_vendeur'];
        $_SESSION['nom'] = $user['nom'];
        header('Location: index.php');
        exit();
    } else {
        header('Location: login.php?err=1');
        exit();
    }

} catch (Exception $ex) {
    error_log('Login error: ' . $ex->getMessage());
    header('Location: login.php?err=3');
    exit();
}

?>
