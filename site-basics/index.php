<?php
session_start();

$result = null;
$resultOk = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = trim($_POST['captcha'] ?? '');
    $code = $_SESSION['captcha_code'] ?? '';

    if ($code !== '' && $input !== '' && strtoupper($input) === strtoupper($code)) {
        $result = 'Корректно';
        $resultOk = true;
    } else {
        $result = 'Не корректно';
        $resultOk = false;
    }

    unset($_SESSION['captcha_code']);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>CAPTCHA</title>
</head>
<body>
<h1>Регистрация</h1>

<?php if ($result !== null): ?>
    <p><strong><?= $resultOk ? 'Корректно' : 'Не корректно' ?></strong></p>
<?php endif; ?>

<form method="post" action="index.php">
    <p>
        <img src="captcha.php?t=<?= time() ?>" alt="CAPTCHA" width="340" height="100">
    </p>
    <p>
        <label for="captcha">Введите строку</label>
        <input type="text" id="captcha" name="captcha" autocomplete="off">
    </p>
    <p>
        <button type="submit">OK</button>
    </p>
</form>

<p><a href="index.php">Обновить картинку</a></p>
</body>
</html>
