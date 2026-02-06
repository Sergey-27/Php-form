<?php
session_start(); // Начало сессии
require_once 'config.php';

// Перенаправляем незарегистрированного пользователя на главную страницу.
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Иначе выводим защищённое содержание
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Защищённая страница</title>
<style>
body{
background-color: pink;
margin:30px;
}
.slider-container {
position: relative;
overflow: hidden;
justify-content:center;

}
.slideshow-slide{
width:500px;
height:300px;        
margin:90px;
border: 17px double violet;
}
p{
font-size:18px;
color:purple;	
}
h2{
	color:blue;
}
a{
	color:green;
}


</style>
</head>
<body>
<h2 style='text-align:center'>Это защищённая страница</h2>
<p>Только авторизованные пользователи могут увидеть её содержимое.</p>
<p><a href="index.php">Вернуться на главную страницу и изменить профиль</a></p><br>
<p>На этой странице вы можете посмотреть рисунки про диких кошек, они порадуют вас своей красотой и изящностью.</p>
<div class="slider-container">
    <img src="lev.jpg" class="slideshow-slide active">
    <img src="jaguar.jpg" class="slideshow-slide">
    <img src="gepard.jpg" class="slideshow-slide">
	<img src="tiger.jpg" class="slideshow-slide">
	<img src="ris.jpg" class="slideshow-slide">
    
</div>
</body>
</html>