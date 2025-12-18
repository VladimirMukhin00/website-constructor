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
    // $posts = selectAll('posts', ['status' => 1]);  // берем статьи с БД со статусом 1 - опубликованы
    $posts = selectAllFromWorkpiecesWithUsersOnIndex('templates', 'users');
    ?>

    <div class="container layouts">

        <h2>Многофункциональные сайты</h2>

        <div class="layoutss">

            <div class="layout">
                <div class="image temp">
                    <img class="lol" src="images/templates/template1.png">
                </div>
                <h3>Ynex (CRM)</h3>
                <a href="#" class="btn btn-blow _icon lol">Открыть</a>
            </div>

            <div class="layout">
                <div class="image temp">
                    <img class="lol" src="images/templates/template2.png">
                </div>
                <h3>Gameforest</h3>
                <a href="#" class="btn btn-blow _icon lol">Открыть</a>
            </div>

        </div>

        <h2>Новостные / блоги</h2>
        <h2>Интернет-магазины</h2>
    </div>
    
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