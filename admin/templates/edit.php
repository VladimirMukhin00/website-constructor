<?php //session_start(); 
        include "../../path.php";
        include "../../app/controllers/templates.php";
?>

<!doctype html>
<html lang="ru">
  <head>
    <!-- Обязательные метатеги -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">

    <!-- Font Awesome-->
    <script src="https://kit.fontawesome.com/f4f71e6e13.js" crossorigin="anonymous"></script>

    <!-- Custom Styling-->
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400;1,700&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">

    <title>Административная панель</title>
  </head>
  <body>
    <!--Шапка-->
    <header class="container-fluid">
      <div class="container">
        <div class="row">
          <div class="col-4 iii">
            <h1>
              <a href="<?php echo BASE_URL?>" class="header__logo">
                <img src="../../images/logo.svg" alt="Логотип" width="180" height="51">
              </a>
            </h1>
          </div>
          <nav class="col-8">
            <ul>
                <li>
                  <a href="#">
                    <i class="fa fa-user"></i>
                  </a>
                </li>
                <li>
                  <a href="<?php echo BASE_URL . "logout.php"?>" class="jj">Выход</a> 
                </li>
            </ul>
          </nav>
        </div>
      </div>
    </header>
    <!--Шапка (конец)-->
    <!--Основной контент-->
    <div class="container">
        <div class="row">
            <div class="sitebar col-3">
                <ul>
                    <li>
                        <a href="<?php echo BASE_URL . 'admin/layouts/index.php';?>">Макеты</a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL . 'admin/templates/index.php';?>">Шаблоны</a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL . 'admin/blocks/index.php';?>">Блоки</a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL . 'admin/categories/index.php';?>">Категории</a>
                    </li>
                    <li class="ooo">
                        <a href="<?php echo BASE_URL . 'admin/users/index.php';?>">Пользователи</a>
                    </li>
                </ul>
            </div>
            <div class="posts col-9">
                <div class="row tabl">
                    <div class="row title-table">
                    <h2 class="tt">Редактирование шаблона</h2>
                    </div>
                    <div class="row add-post">
                        <div class="mb-12 col-12 col-md-12 err">
                          <?php include '../../app/helps/errorinfo.php'; ?>  <!--массив с ошибками-->
                        </div>
                        <form action="edit.php" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id_user" value="<?=$_SESSION['id'] ;?>">  <!--получение id админа с сессии-->
                            <input type="hidden" name="id" value="<?=$id ;?>">
                            <div class="col mb-4">
                                <input value="<?=$title; ?>" name="title" type="text" class="form-control" placeholder="Заголовок шаблона" aria-label="Заголовок шаблона">
                            </div>
                            <div class="col text-post">
                                <textarea  name="content" class="form-control" id="editor" rows="3" placeholder="Текст статьи"><?=$content; ?></textarea>
                            </div>
                            <div class="col input-group mb-4 mt-4">
                                <input name="img" type="file" class="form-control" id="inputGroupFile02">
                                <button class="input-group-text" for="inputGroupFile02">Загрузить</button>
                            </div>
                            <div class="col">
                                <select name="category" class="form-select" aria-label="Default select example">
                                    <?php foreach($categories as $key => $category): ?>
                                        <?php if ($id_category == $category['id']): ?>
                                            <option value="<?=$category['id']; ?>" selected><?=$category['name']; ?></option>
                                        <?php else: ?>
                                            <option value="<?=$category['id']; ?>"><?=$category['name']; ?></option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-check">
                                <?php if (empty($publish) && $publish == 0): ?>
                                    <input name="publish" class="form-check-input" type="checkbox" id="flexCheckChecked">
                                    <label class="form-check-label" for="flexCheckChecked">
                                        Опубликовать
                                    </label>
                                <?php else: ?>
                                    <input name="publish" class="form-check-input" type="checkbox" id="flexCheckChecked" checked>
                                    <label class="form-check-label" for="flexCheckChecked">
                                        Опубликовать
                                    </label>
                                <?php endif; ?>
                            </div>
                            <div class="col col-6 save">
                                <button name="edit_template" class="btn btn-primary save" type="submit">Сохранить</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--Основной контент(конец)-->
    <!--Фуутер-->
   
    <!--Фуутер (конец)-->

    <!-- Необязательный JavaScript; выберите один из двух! -->

    <!-- Вариант 1: пакет Bootstrap с Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
    <!-- Вариант 2: отдельные JS для Popper и Bootstrap -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js" integrity="sha384-Atwg2Pkwv9vp0ygtn1JAojH0nYbwNJLPhwyoVbhoPwBhjQPR5VtM2+xf0Uwh9KtT" crossorigin="anonymous"></script>
    -->

    <!-- Place the first <script> tag in your HTML's <head> -->
<script src="https://cdn.tiny.cloud/1/l946y8nuthq7ruizvgvkw4vtp7b654zro84w8cpi66vcx152/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

<!-- Place the following <script> and <textarea> tags your HTML's <body> -->
<!-- <script>
  tinymce.init({
    selector: 'textarea',
    plugins: [
      // Core editing features
      'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'image', 'link', 'lists', 'media', 'searchreplace', 'table', 'visualblocks', 'wordcount',
      // Your account includes a free trial of TinyMCE premium features
      // Try the most popular premium features until Dec 29, 2024:
      'checklist', 'mediaembed', 'casechange', 'export', 'formatpainter', 'pageembed', 'a11ychecker', 'tinymcespellchecker', 'permanentpen', 'powerpaste', 'advtable', 'advcode', 'editimage', 'advtemplate', 'ai', 'mentions', 'tinycomments', 'tableofcontents', 'footnotes', 'mergetags', 'autocorrect', 'typography', 'inlinecss', 'markdown','importword', 'exportword', 'exportpdf'
    ],
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
    tinycomments_mode: 'embedded',
    tinycomments_author: 'Author name',
    mergetags_list: [
      { value: 'First.Name', title: 'First Name' },
      { value: 'Email', title: 'Email' },
    ],
    ai_request: (request, respondWith) => respondWith.string(() => Promise.reject('See docs to implement AI Assistant')),
  });
</script> -->

  </body>
</html>