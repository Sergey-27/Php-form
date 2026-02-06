<?php
session_start(); // Запускаем сессию
require_once 'config.php';

// Если пользователь авторизован, извлекаем его данные
if (isset($_SESSION['user_id'])) {
    $user = getUserByID($_SESSION['user_id']);
}

// Обрабатываем запросы изменения профиля
if (isset($_SESSION['user_id']) && $_SERVER["REQUEST_METHOD"] == "POST") {
    $newName = trim($_POST['name']);
    $newEmail = trim($_POST['email']);
    $newPhone = trim($_POST['phone']);
    $currentPassword = trim($_POST['current_password']);
    $newPassword = trim($_POST['new_password']);
    $confirmNewPassword = trim($_POST['confirm_new_password']);

   // Проверка текущего пароля
    if (password_verify($currentPassword, $user['password'])) {
        $fieldsToUpdate = [];

        if (!empty($newName)) {
            $fieldsToUpdate['name'] = $newName;
        }
        if  (!empty($newEmail)) {
            $fieldsToUpdate['email'] = $newEmail;
        }
        if (!empty($newPhone)) {
            $fieldsToUpdate['phone'] = $newPhone;
        }
        if (!empty($newPassword) && !empty($confirmNewPassword)) {
            if ($newPassword === $confirmNewPassword) {
                $fieldsToUpdate['password'] = hashPassword($newPassword);
            } else {
                echo '<p style="color: red;">Новые пароли не совпадают.</p>';
            }
        }

        if (!empty($fieldsToUpdate)) {
            updateUserProfile($user['id'], $fieldsToUpdate);
            echo '<p style="color: green;">Данные профиля успешно обновлены.</p>';
        }
    } else {
        echo '<p style="color: red;">Текущий пароль указан неверно.</p>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Главная страница</title>
	<style>
        body {
            background-color: lightblue; /* Светло-синий фон */
            font-size: 1.3em; /* Увеличенный шрифт в полтора раза */
			margin-left:50px;
        }
        form {
            margin-left: 100px; /* Смещение формы на 100 пикселей вправо */
        }
		label{
			font-family:cursive;
			color:purple;
			font-weight:bold;
		}
		button{
			background-color:pink;
			weight:170px;
			height:50px;
			font-weight:bold;
		
		}
		h1{
			color:green;
		}
    </style>
</head>
<body>
<div>

    <?php if(isset($_SESSION['user_id'])): ?> <!--Проверяем авторизацию пользователя и меняем при желании его данные-->
		<h1>Обновление данных</h1>
        <h2>Привет,&nbsp  <?= htmlspecialchars($user['name']); ?>&nbsp!</h2>
        <p>Вы можете обновить свои персональные данные ниже:</p>
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label for="name">Имя:</label><br>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']); ?>"><br>
            <label for="email">Email:</label><br>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']); ?>"><br>
            <label for="phone">Телефон:</label><br>
            <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone']); ?>"><br>
            <label for="current_password">Текущий пароль:</label><br>
            <input type="password" name="current_password"><br>
            <label for="new_password">Новый пароль:</label><br>
            <input type="password" name="new_password"><br>
            <label for="confirm_new_password">Подтверждение нового пароля:</label><br>
            <input type="password" name="confirm_new_password"><br><br><br>
            <button type="submit">Обновить профиль</button>
        </form><br><br>
		<a href="logout.php">Выйти</a><p><a href="protected_page.php">Перейти на свою защищенную страницу</a>
    <?php else: ?>
        <h2>Добро пожаловать на сайт!</h2>
        <p>Для продолжения работы вам необходимо зарегистрироваться или войти в аккаунт.</p>
        <a href="register.php">Регистрация</a><br> 
		<a href="login.php">Войти</a>
    <?php endif; ?>
</div>
</body>
</html>