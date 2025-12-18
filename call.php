<?php
include("path.php");
?>


<html lang="ru">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="styles/style-form.css" />
    <title>Обратная связь</title>
  </head>
  <body>
    <div class="container">
      <section class="form">
        <a href="<?php echo BASE_URL ?>" class="form__logo logo"><img class="logo" src="images/logo.svg" alt="Логотип" width="180" height="51"></a>
        <div class="form__content">
          <h1 class="form__title">Спросить или предложить</h1>
          <form action="#" class="form__form-box form-box">
            <div class="form-box__input-box input-box">
              <label class="input-box__info" for="email">Email</label>
              <label class="input-box__icon" for="email"
                ><img src="images/svg/email.svg" alt="email"
              /></label>
              <input
                type="email"
                name="email"
                id="email"
                placeholder="Введите свою почту"
              />
            </div>
            <div class="form-box__input-box input-box">
              <label class="input-box__info textarea" for="text">Суть</label>
              <textarea
                name="text" rows="10" cols="50">
              </textarea>
            </div>
            <div class="form-box__btn-box btn-box">
              <button type="submit">Отправить</button>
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
            <img src="images/1068945_OMJFHR0.jpg" alt="Saly" class="promo__image call" />
            <h1 class="promo__title">Предложите идею или задайте вопрос</h1>
          </div>
        </div>
      </section>
    </div>
    <script src="js/app.js"></script>
  </body>
</html>
