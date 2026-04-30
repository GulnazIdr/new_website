<?php
if (!isset($_POST["email"]) || !isset($_POST["name"])) {
    echo "Ошибка: форма отправлена не корректно";
    exit;
}

$email = $_POST["email"];
$name = $_POST["name"];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Результат</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="form-box">
    <h2>Результат регистрации</h2>

    <?php
        echo "<p class='success'>Регистрация успешна!</p>";
        echo "<p>Name: $name Email: $email</p>";
    
    ?>

</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>
