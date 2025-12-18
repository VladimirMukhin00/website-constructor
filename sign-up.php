<?php

  include "path.php";
  include "app/controllers/users.php";

?>

<html lang="ru">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="styles/style-form.css" />
    <title>Регистрация</title>
  </head>
  <body>
    <div class="container">
      <section class="form">
        <a href="<?php echo BASE_URL ?>" class="form__logo logo"><img class="logo" src="images/logo.svg" alt="Логотип" width="180" height="51"></a>
        <div class="form__content">
          <h1 class="form__title">Зарегистрироваться</h1>
          <div class="error">
            <p><?=$errMsg?></p>
          </div>
          <p class="form__subtitle">Если вы уже зарегистрированы</p>
          <p class="form__subtitle">
            Вы можете
            <a href="<?php echo BASE_URL . 'sign-in.php'?>" class="form__link"> Войти здесь!</a>
          </p>

          <p><?=$errMsg?></p>
          <form action="sign-up.php" class="form__form-box form-box" method="post">
            <div class="form-box__input-box input-box">
              <label class="input-box__info" for="email">Email</label>
              <label class="input-box__icon" for="email"
                ><img src="images/svg/email.svg" alt="email"
              /></label>
              <input required
                type="email"
                name="mail"
                id="email"
                placeholder="Введите свой email"
              />
            </div>
            <div class="form-box__input-box input-box">
              <label class="input-box__info" for="user">User name</label>
              <label class="input-box__icon" for="user"
                ><img src="images/svg/user.svg" alt="User name"
              /></label>
              <input required
                type="text"
                name="login"
                id="username"
                placeholder="Придумайте имя пользователя"
              />
            </div>
            <div class="form-box__input-box input-box">
              <label class="input-box__info" for="password">Password</label>
              <label class="input-box__icon" for="password"
                ><img src="images/svg/password.svg" alt="password"
              /></label>
              <input required
                type="password"
                name="pass-first"
                id="password"
                placeholder="Введите пароль"
              />
            </div>
            <div class="form-box__input-box input-box">
              <label class="input-box__info" for="confrim-password"
                >Confrim password</label
              >
              <label class="input-box__icon" for="confrim-password"
                ><img src="images/svg/password.svg" alt="confrim password"
              /></label>
              <input required
                type="password"
                name="pass-second"
                id="confrim-password"
                placeholder="Повторите пароль"
              />
            </div>
            <div class="form-box__btn-box btn-box">
              <button type="submit" name="button-reg">Зарегаться</button>
            </div>
          </form>

        </div>
      </section>
      <section class="promo">
        <div class="promo__box">
          <div class="promo__content">
            <img src="images/elegantnaa-cerno-belaa-cvetocnaa-illustracia.jpg" alt="Saly" class="promo__image" />
            <h1 class="promo__title">Привет!</h1>
          </div>
        </div>
      </section>
    </div>
    <script src="js/app.js"></script>
  </body>
</html>
