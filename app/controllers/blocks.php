<?php
include SITE_ROOT . "/app/database/db.php";
// include "C:\Program Files\Ampps\www\dinamic-site\app\database\db.php";

$errMsg = [];

$id = '';
$title = '';
$content = '';
$img = '';
$category = '';

$categories = selectAll('blocks');
$blocks = selectAll('blocks');
$blocksAdm = selectAllFromWorkpiecesWithUsers('blocks', 'users');


// Форма создания блока
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_block'])){
    
    if (!empty($_FILES['img']['name'])){  // подгрузка картинок на сервер при создании блока
        $imgName = time() . "_" . $_FILES['img']['name'];  // time() чтобы название не повторялось
        $fileTmpName = $_FILES['img']['tmp_name'];
        $fileType = $_FILES['img']['type'];
        $destination = ROOT_PATH . "\images\blocks\\" . $imgName;

        if (strpos($fileType, 'image') === false){
            array_push($errMsg, "Можно загружать только изображения...");

        }else{
            $result = move_uploaded_file($fileTmpName, $destination);

            if($result){
                $_POST['img'] = $imgName;
            }else{
                array_push($errMsg, "Не получилось загрузить картинку на сервер");
            }
        }

        

    }else{
        array_push($errMsg, "Не получилось подгрузить картинку");
    }

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category = trim($_POST['category']);
    $id_user = trim($_POST['id_user']);
    $publish = isset($_POST['publish']) ? 1 : 0;

    if($title === '' || $content === '' || $category === ''){
        array_push($errMsg, "Не все поля заполнены!");
    }elseif (mb_strlen($title, 'UTF8') < 5){
        array_push($errMsg, "Заголовок должен быть более 5-ти символов");
    }else{
            $post = [
                'id_user' => 5,         //   $_SESSION['id'],   или   5
                'title' => $title,
                'content' => $content,   // отправка в БД
                'img' => $_POST['img'],
                'status' => $publish,
                'id_category' => $category
            ];
        
            $post = insert('blocks', $post);
            $post = selectOne("blocks", ['id' => $id]);
            echo "Был создан макет <- " . $title . " ->";
            
            header('location: ' . BASE_URL . 'admin/blocks/index.php');
        }

} else{
    // echo 'GET';
    $id = '';
    $title = '';
    $content = '';
    $publish = '';
    $category = '';
}

// Редактирование блока
if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])){

    $post = selectOne('blocks', ['id' => $_GET['id']]);
    $id = $post['id'];
    $title = $post['title'];
    $content = $post['content'];
    $id_category = $post['id_category'];
    $publish = $post['status'];
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_block'])){

    if (!empty($_FILES['img']['name'])){  // подгрузка картинок на сервер при создании
        $imgName = time() . "_" . $_FILES['img']['name'];  // time() чтобы название не повторялось
        $fileTmpName = $_FILES['img']['tmp_name'];
        $fileType = $_FILES['img']['type'];
        $destination = ROOT_PATH . "\images\blocks\\" . $imgName;

        if (strpos($fileType, 'image') === false){
            array_push($errMsg, "Можно загружать только изображения...");

        }else{
            $result = move_uploaded_file($fileTmpName, $destination);

            if($result){
                $_POST['img'] = $imgName;
            }else{
                array_push($errMsg, "Не получилось загрузить картинку на сервер");
            }
        }

    }else{
        array_push($errMsg, "Не получилось подгрузить картинку");
    }

    $id = $_POST['id'];
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category = trim($_POST['category']);
    $id_user = trim($_POST['id_user']);
    $publish = isset($_POST['publish']) ? 1 : 0;


    if($title === '' || $content === '' || $category === ''){
        array_push($errMsg, "Не все поля заполнены!");
    }elseif (mb_strlen($title, 'UTF8') < 5){
        array_push($errMsg, "Заголовок должен быть более 5-ти символов");
    }else{
            $post = [
                'id_user' => 5,         //   $_SESSION['id'],  или      50
                'title' => $title,
                'content' => $content,   // отправка в БД
                'img' => $_POST['img'],
                'status' => $publish,
                'id_category' => $category
            ];
        
            $post = update('blocks', $id,$post);
            echo "Был обновлен блок <- " . $title . " ->";
            
            header('location: ' . BASE_URL . 'admin/blocks/index.php');
        }

} else{
    // echo 'GET';
    // $title = isset($_POST['title']);
    // $content = isset($_POST['content']);
    // $publish = isset($_POST['publish']) ? 1 : 0;
    // $category = isset($_POST['id_category']);
}

// Поместить блок в черновик или опубликовать
if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['pub_id'])){

    $id = $_GET['pub_id'];
    $publish = $_GET['publish'];

    $post = update('blocks', $id, ['status' => $publish]);
    header('location: ' . BASE_URL . 'admin/blocks/index.php');
    exit();
}

// Удаление блока
if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['delete_id'])){

    $id = $_GET['delete_id'];
    delete('blocks',$id);
    header('location: ' . BASE_URL . 'admin/blocks/index.php');
}