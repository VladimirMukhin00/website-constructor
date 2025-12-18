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
        <main>
            <div class="container">
                <div class="main">
                    <div class="main_text">
                        <h1 class="title-h1 main__title">CreateSite: конструктор сайтов</h1>
                        <p class="text main__desc">Создай сайт в конструкторе с нуля или выбери готовый шаблон из списка</p>
                        <div class="battons">
                            <a href="#" class="btn btn-blow _icon main__btn">В конструктор</a>
                            <a href="<?php echo BASE_URL . 'templates.php'?>" class="btn btn-blow _icon main__btn btn2">Выбрать шаблон</a>
                        </div>
                    </div>
                    <div class="main_cover">
                        <img class="design" src="images/24750030_6942029.png" width="525px" height="475px">
                    </div>
                </div>
            </div>
        </main>
    </div>
    <section class="page one">
        <div class="container _line">
            <div class="info">
                <div class="info__text">
                    <h2 class="title-h2 info__title">Простота использования</h2>
                    <p class="text info-text">Создавайте сайты без специальных навыков программирования. Конструктор интуитивно понятен для новичков и опытных пользователей</p>
                </div>
                <div class="info__cover">
                    <img src="images/design2.png" width="500px" height="500px">
                </div>
            </div>
        </div>
    </section>
    <section class="page">
        <div class="container _line">
            <div class="info">
                <div class="info__text">
                    <h2 class="title-h2 info__title">Полностью бесплатно</h2>
                    <p class="text info-text">Создавайте сайты без вложений — конструктор предоставляет все функции абсолютно бесплатно.</p>
                </div>
                <div class="info__cover">
                    <img src="images/design3.png" width="500px" height="500px">
                </div>
            </div>
        </div>
    </section>
    <section class="page">
        <div class="container _line">
            <div class="info">
                <div class="info__text">
                    <h2 class="title-h2 info__title">Разные готовые шаблоны</h2>
                    <p class="text info-text">Выбирайте из десятков современных и адаптивных шаблонов, чтобы ваш сайт выглядел отлично на любых устройствах.</p>
                </div>
                <div class="info__cover">
                    <img src="images/design4.png" width="500px" height="500px">
                </div>
            </div>
        </div>
    </section>
    <section class="page">
        <div class="container _line">
            <div class="info">
                <div class="info__text">
                    <h2 class="title-h2 info__title">Настраиваемый дизайн</h2>
                    <p class="text info-text">Легко изменяйте внешний вид сайта — цвета, шрифты, макеты — под любой стиль и бренд.</p>
                </div>
                <div class="info__cover">
                    <img src="images/design5.png" width="500px" height="500px">
                </div>
            </div>
        </div>
    </section>
    <section class="page">
        <div class="container _line">
            <div class="info">
                <div class="info__text">
                    <h2 class="title-h2 info__title">Творите!</h2>
                    <p class="text info-text">Создайте создайте сайт и используйте его как шаблон для других своих проектов.</p>
                </div>
                <div class="info__cover">
                    <img src="images/design6.png" width="500px" height="500px">
                </div>
            </div>
        </div>
    </section>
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