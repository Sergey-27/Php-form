<?php
session_start(); // Начало сессии
session_unset(); // Удаляем все переменные сессии
session_destroy(); //Завершаем сессию
header('Location: index.php'); // Перенаправляем на страницу авторизации
exit; // Завершаем выполнение скрипта
?>