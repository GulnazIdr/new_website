
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<?php include '../includes/header.php'; ?>
<main>
    <h1>Контакты</h1>
    <form method="post" action="action.php">
        <input type="text" id="name" name="name" placeholder="Имя" required/>
        <input type="email" id="email" name="email" placeholder="Email" required/>
        <textarea name="message"></textarea>
        <button type="submit">Отправить</button>
    </form>
</main>
<?php include '../includes/footer.php'; ?>
</body>
</html>
