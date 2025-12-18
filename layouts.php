<?php
include("path.php");
?>

<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CreateSite</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles/normalize.css">
    <link rel="stylesheet" href="styles/style.css">
</head>

<body>
    <div class="dark _lines">
        <header>
            <div class="container">
                <div class="header">
                    <a href="<?php echo BASE_URL ?>" class="header__logo">
                        <img src="images/logo.svg" alt="Логотип" width="180" height="51">
                    </a>
                    <div class="header__nav">
                        <nav class="nav">
                            <a href="<?php echo BASE_URL . 'user-manual.php'?>" class="nav__link">Инструкция пользователя</a>
                            <a href="<?php echo BASE_URL . 'layouts.php'?>" class="nav__link">Макеты</a>
                            <a href="<?php echo BASE_URL . 'templates.php'?>" class="nav__link">Шаблоны</a>
                            <a href="<?php echo BASE_URL . 'about.php'?>" class="nav__link">О сайте</a>
                            <a href="<?php echo BASE_URL . 'sign-in.php'?>" class="btn btn-white _ml">Вход</a>
                            <a href="<?php echo BASE_URL . 'sign-up.php'?>" class="btn btn-blow _icon">Зарегистрироваться</a>
                        </nav>
                    </div>
                </div>
            </div>
        </header>
    </div>

    <?php
    include "app/controllers/categories.php";
    $layouts = selectAllFromWorkpiecesWithUsersOnIndex('layouts', 'users');
    ?>

    <div class="container layouts">

        <h2>Макеты</h2>

        <div class="layoutss">

            <?php foreach($layouts as $post): ?>
            <div class="layout">
                <div class="image">
                <img src="<?=BASE_URL . 'images/layouts/' . $post['img'] ?>" alt="<?=$post['title'];?>" class="lol">
                </div>
                <h3><?=$post['title']?></h3>
                <a href="#" class="btn btn-blow _icon lol">Открыть</a>    
            </div>
            <?php endforeach; ?>

        </div>
    </div>
    

    <!-- <div class="layout">
                <div class="image">
                    <img class="lol" src="images/layouts/1766040259_layouts1.png">
                </div>
                <h3>Business</h3>
                <a href="#" class="btn btn-blow _icon lol">Открыть</a>
            </div> -->          

    <footer class="created">
        <div class="container">
            <div class="footer iii">
                <a  href="call.html" class="btn btn-blow _icon">Обратная связь</a>
            </div>
        </div>
    </footer>
    <footer class="created">
        <div class="container">
            <div class="footer">
                <p>Open Source  ||  Created by <a class="footer-last" href="">VladimirMuhin</a></p>
            </div>
        </div>
    </footer>
</body>
</html>