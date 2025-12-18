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

    <div class="container about">
        <h1 class="ornament-title">О сайте</h1>
        <p class="about-text">
        Этот сайт создан в рамках проекта по разработке интернет-ресурса для демонстрации возможностей конструктора сайтов. Его основная цель — помочь пользователям легко и быстро создавать собственные веб-страницы без необходимости владения глубокими знаниями в области программирования.
        </p>

        <p class="about-text">
            Автор этого проекта — Владимир Мухин, студент 4-го курса колледжа "КГА ПОУ ВСК" по специальности "Информационные технологии". В процессе работы над сайтом использовал свой опыт и навыки, приобретённые за годы обучения, чтобы сделать инструмент максимально удобным и интуитивно понятным.
        </p>

        <p class="about-text">
            Благодаря этому проекту вы можете ознакомиться с возможностями конструктора, попробовать свои силы в создании собственного сайта и получить представление о том, как работают современные веб-технологии. Надеюсь, что это ресурс будет полезным и станет хорошей отправной точкой для тех, кто хочет реализовать свои идеи в интернете.
        </p>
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