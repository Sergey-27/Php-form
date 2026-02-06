<?php
require_once 'config.php'; 

// Настройки reCAPTCHA
/*
вводим здесь секретный ключ, который мы берем 
с сайта reCAPTCHA, функция define объявляет  константу SERVER_SECRET_KEY, 
чтобы наш сервер общался с Google reCAPTCHA
*/
define('SERVER_SECRET_KEY', '6Lf7BF0sAAAAAP9s6tnSWlvpk2erJLWqDlvurrXk');  

$error_message = null;

 //Проверяет токен reCAPTCHA на стороне сервера.
 
function verifyRecaptcha($token) {
    $secret_key = SERVER_SECRET_KEY;
    $url = 'https://www.google.com/recaptcha/api/siteverify';
    
    $data = [
        'secret' => $secret_key,
        'response' => $token
    ];
  
  //Эта конструкция cURL нужна чтобы мой скрипт смог  запрос на сервер Google reCAPTCHA и получить от него ответ.
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true); 
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    //  СТРОКИ НУЖНЫ ДЛЯ ТЕСТИРОВАНИЯ НА ЛОКАЛЬНОЙ СИСТЕМЕ 
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
   
    
    $response = curl_exec($ch);
    curl_close($ch);

    if ($response === FALSE) {
        // Если cURL не смог отправить запрос (например, таймаут)
        error_log("cURL Error: Could not connect to Google.");
        return false;
    }
    
    $decoded_response = json_decode($response, true);
    
    // Проверяем коды ошибок, чтобы понять, что вернул Google
    if (isset($decoded_response['error-codes'])) {
        error_log("Recaptcha Server Error Codes: " . implode(', ', $decoded_response['error-codes']));
    }

    return isset($decoded_response['success']) && $decoded_response['success'] === true;
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST['login']); 
    $password = trim($_POST['password']);
    
    //Получаем токен из поля g-recaptcha-response
    $token = trim($_POST['g-recaptcha-response']); 
	
error_log("Received Captcha Token: " . $token); 

    // 1. Проверка токена 
    if (empty($token)) {
        $error_message = "Давай проверим, вдруг ты робот.";
    } 
    
    // 3. Верификация на сервере Google
    elseif (!verifyRecaptcha($token)) {
        $error_message = "Капча не пройдена. Попробуйте снова.";
    } 
    // 4. Аутентификация
    elseif (authenticateUser($login, $password)) {
        session_start(); // Начинаем сессию
        $_SESSION['user_id'] = authenticateUser($login, $password); // Сохраняем идентификатор пользователя в сессии
        header('Location: protected_page.php'); 
        exit;
    } else {
        $error_message = "Логин или пароль указаны неверно.";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Авторизация</title>
    <!-- Скрипт для виджета reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 50px;
            background-color: violet;
            color: white;
        }
        input[type="text"], input[type="password"] {
            width: 200px;
            padding: 10px;
            border-radius: 5px;
            border: none;
            box-shadow: inset 0 0 5px rgba(0,0,0,.2);
            margin-bottom: 15px;
        }
        button {
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            background-color: #ffccff;
            border: none;
            transition: all 0.3s ease-in-out;
        }
        button:hover {
            background-color: #ff99ff;
        }
        p.error-message {
            color: red;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<h2>Форма авторизации</h2>

<?php 
//это условный блок вывода сообщений об шибках, тут же добавим стили для выделения ошибок
if ($error_message) {
    echo '<p class="error-message">' . htmlspecialchars($error_message) . '</p>';
}
?>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <label for="login">Email или Телефон:</label><br>
    <input type="text" name="login" placeholder="Ваш Email или номер телефона"><br>
    <label for="password">Пароль:</label><br>
    <!-- сделаем определенную длину пароля не слишком много не слишком мало  -->
	<input type="password" name="password" placeholder="Ваш пароль" minlength="3" maxlength="10"><br><br>
    
    <!-- Виджет reCAPTCHA. Он  добавит скрытое поле g-recaptcha-response, вводим публичный ключ с сайта reCAPTCHA -->
    <center><div class="g-recaptcha" data-sitekey="6Lf7BF0sAAAAAFTvSmcLZEuL6WTaQGm5okYA9lQc"></div></center><br><br>
    
    <button type="submit">Войти</button><br>
    <p><a href="index.php">Вернуться на главную страницу</a></p>
</form>
</body>
</html>