<?php
include("path.php");
include "app/controllers/users.php";
?>

<html lang="ru">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="styles/style-form.css" />
    <title>Войти</title>
  </head>
  <body>
    <div class="container">
      <section class="form">
        <a href="<?php echo BASE_URL ?>" class="form__logo logo"><img class="logo" src="images/logo.svg" alt="Логотип" width="180" height="51"></a>
        <div class="form__content">
          <h1 class="form__title">Войти</h1>
          <div class="error">
            <p><?=$errMsg?></p>
          </div>
          <p class="form__subtitle">Если у вас нет учетной записи, зарегистрируйтесь.</p>
          <p class="form__subtitle">
            Вы можете
            <a href="<?php echo BASE_URL . 'sign-in.php'?>" class="form__link"> Зарегистрироваться здесь !</a>
          </p>

          <form action="sign-in.php" class="form__form-box form-box" method="post">
            <div class="form-box__input-box input-box">
              <label class="input-box__info" for="email">Email</label>
              <label class="input-box__icon" for="email"
                ><img src="images/svg/email.svg" alt="email"
              /></label>
              <input
                type="email"
                name="mail"
                id="email"
                placeholder="Введите свою почту"
              />
            </div>
            <div class="form-box__input-box input-box">
              <label class="input-box__info" for="password">Password</label>
              <label class="input-box__icon" for="password"
                ><img src="images/svg/password.svg" alt="password"
              /></label>
              <input
                type="password"
                name="password"
                id="password"
                placeholder="Введите свой пароль"
              />
            </div>
            <div class="form-box__btn-box btn-box">
              <button type="submit" name="button-log">Войти</button>
            </div>
            <!-- <div class="form-box__social">
              <span class="form-box__social-info">or continue with</span>
              <div class="form-box__social-items">
                <a href="#"
                  ><img src="images/svg/facebook.svg" alt="facebook"
                /></a>
                <a href="#"
                  ><img src="./image/svg/apple.svg" alt="facebook"
                /></a>
                <a href="#"
                  ><img src="./image/svg/google.svg" alt="facebook"
                /></a>
              </div>
            </div> -->
          </form>
        </div>
      </section>
      <section class="promo">
        <div class="promo__box">
          <div class="promo__content">
            <img src="images/4035427_2147530.svg" alt="Saly" class="promo__image" />
            <h1 class="promo__title">Добро пожаловать!</h1>
          </div>
        </div>
      </section>
    </div>
    <script src="js/app.js"></script>
  </body>
</html>
