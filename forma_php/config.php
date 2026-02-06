<?php
// Подключаемся к SQLite базе данных, __DIR__ -это абсолютный путь к базе
$db_file = __DIR__ . '/sqlite.db';
//Используем блок try catch для обработки тсключений
try {
    $pdo = new PDO("sqlite:$db_file");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
} catch(PDOException $e) {
    die('Ошибка подключения к базе данных: ' . $e->getMessage());
}

// Создаём таблицу users, если её нет
$sql_create_table =" 
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT UNIQUE NOT NULL,
    email TEXT UNIQUE NOT NULL,
    phone TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL
)";

//это делается для понимания какая у нас ошибка
try {
    $pdo->exec($sql_create_table);
} catch (PDOException $e) {
    die('Ошибка создания таблицы: ' . $e->getMessage());
}

// Функция хеширования пароля
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Проверка уникальности email и телефона
function checkUniqueData($email, $phone, $name ) {
    global $pdo;
    try {
        // Проверяем email
        $stmt_email = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
        $stmt_email->execute([':email' => $email]);
        $email_count = (int)$stmt_email->fetchColumn();
		// Проверяем имя
        $stmt_name = $pdo->prepare("SELECT COUNT(*) FROM users WHERE name = :name");
        $stmt_name->execute([':name' => $name]);
        $name_count = (int)$stmt_name->fetchColumn();
        // Проверяем телефон
        $stmt_phone = $pdo->prepare("SELECT COUNT(*) FROM users WHERE phone = :phone");
        $stmt_phone->execute([':phone' => $phone]);
        $phone_count = (int)$stmt_phone->fetchColumn();

        // Все элементы должны быть уникальны
        return ($email_count === 0) && ($phone_count === 0) && ($name_count === 0);
    } catch(PDOException $e) {
        echo 'Ошибка при проверке данных: ' . $e->getMessage();
        exit;
    }
}

// Добавляет нового пользователя
function addUser($name, $email, $phone, $password) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO users(name, email, phone, password) VALUES (:name, :email, :phone, :password)");//используем подготовленные запросы (плейсхолдеры)
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':password' => hashPassword($password)
        ]);
        return true;
    } catch(PDOException $e) {
        echo 'Ошибка добавления пользователя: ' . $e->getMessage();
        exit;
    }
}

// Получает данные пользователя по ID
function getUserByID($userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        echo 'Ошибка при получении данных пользователя: ' . $e->getMessage();
        exit;
    }
}

// Обновляет данные пользователя
function updateUserProfile($userId, $fields) {
    global $pdo;
    try {
        $updates = []; // Массив для хранения обновляемых полей
        foreach ($fields as $field => $value) {
            $updates[] = "$field = :$field";
        }
        $updateStatement = implode(", ", $updates); // Объединяем поля для SQL-запроса
        $stmt = $pdo->prepare("UPDATE users SET $updateStatement WHERE id = :id");
        $fields['id'] = $userId; // Добавляем id пользователя
        $stmt->execute($fields); // Выполняем запрос с привязанными параметрами
        return true;
    } catch(PDOException $e) {
        echo 'Ошибка обновления профиля: ' . $e->getMessage();
        exit;
    }
}
function authenticateUser($login, $password) {
    global $pdo;
    
    //Ищем пользователя, где логин совпадает либо с email, либо с phone
   
    $sql = "SELECT id, password FROM users WHERE email = :login OR phone = :login";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':login' => $login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
          // Проверяем пароль с помощью password_verify (это безопасно)
            if (password_verify($password, $user['password'])) {
          // Пароль совпал, возвращаем ID пользователя
                return $user['id']; 
            }
        }
        
     // Если пользователь не найден или пароль не совпал
        return false;

    } catch(PDOException $e) {
     // В случае ошибки БД (например, таблица не найдена)
        error_log('Ошибка входа ' . $e->getMessage());
        return false;
    }
}