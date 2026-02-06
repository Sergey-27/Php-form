<?php
//включаем содержимое config
require_once 'config.php';

//isset проверяет установку переменной
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $confirm_password = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';

    // Проверка заполненности обязательных полей
    
	if (empty($name)) {
    echo '<center><p style="color: red;">Нужно заполнить поле "Имя"</p></center>';
} elseif (empty($email)) {
    echo '<center><p style="color: red;">Необходимо заполнить поле "Email"</p></center>';
} elseif (empty($phone)) {
    echo '<center><p style="color: red;">Необходимо заполнить поле "Телефон"</p></center>';
} elseif (empty($password)) {
    echo '<center><p style="color: red;">Необходимо заполнить поле "Пароль"</p></center>';
} elseif  (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo '<center><p style="color: red;">Некорректный формат Email</p></center>';
} elseif (!checkUniqueData($email, $phone, $name)) { // Проверка уникальности трех полей
    echo '<center><p style="color: red; font-size:20px;">Указанное имя, email или телефон уже используются</p></center>';
} elseif ($password != $confirm_password) {
    echo '<center><p style="color: red;">Ваши Пароли не совпадают</p></center>';
} else {
    if (addUser($name, $email, $phone, $password)) {
        header('Location: login.php'); // Успех регистрации → авторизация
        exit;
    }
}
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
	<style>body {
            background-color: #7FFFD4;
		input{
			padding:5px;
			border-radius:8px;
			}
           
        }
		form{
			text-align: center;
			}
	</style>
</head>
<body>
<h2 style='text-align:center'>Форма регистрации</h2>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">  <!--форма будет отправлять свои данные на эту же страницу-->
    <label for="name">Ваше имя:</label><br>
    <input type="text" id="name" name="name" value=""><br><br>

    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" value=""><br><br>

    <label for="phone">Телефон:</label><br>
    <input type="tel" id="phone" name="phone" value=""><br><br>

    <label for="password">Пароль:</label><br>
    <input type="password" id="password" name="password" value="" minlength="3" maxlength="10"><br><br>

    <label for="confirm_password">Подтверждение пароля:</label><br>
    <input type="password" id="confirm_password" name="confirm_password" value=""><br><br>

    <button type="submit">Зарегистрироваться</button><br><br>
	<p><a href="index.php">Вернуться на главную страницу</a>
</form>
</body>
</html>