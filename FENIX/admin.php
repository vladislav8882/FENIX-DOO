<?php
    include "components/core.php";
    
    if (isset($_POST['+']) && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $link->query("UPDATE `applications`
          SET `status_id`='2'
          WHERE `app_id` = {$id}");
    }
    if (isset($_POST['-']) && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $link->query("UPDATE `applications`
          SET `status_id`='3'
          WHERE `app_id` = {$id}");
    }

if (isset($_GET['id'])) {
    $states = $link->query("SELECT `statuses`.*, `applications`.*
      FROM `applications`
          LEFT JOIN `statuses` ON `applications`.`status_id` = `statuses`.`id`
          WHERE `applications`.`status_id` = '{$_GET['id']}'");
} else {
    $states = $link->query("SELECT `statuses`.*, `applications`.*
      FROM `applications`
          LEFT JOIN `statuses` ON `applications`.`status_id` = `statuses`.`id`
          ORDER BY `applications`.`app_id` DESC");
}

$applications = [];
while ($row = $states->fetch_assoc()) {
    $applications[] = $row;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="CSS/admin.css">
</head>
<body>
    <header>
        <img src="image/FENNIXX.png" alt="FENNIXX">
        <nav>
            <a href="index.php">Главная</a>
            <a href="about.php">О нас</a>
            <a href="news.php">Новости</a>
            <a href="programma.php">Программа</a>
            <a href="contacts.php">Контакты</a>
            <a href="rukovodstvo.php">Руководители</a>
        </nav>
        <button>
            <a href="logout.php">Выход</a>
        </button>
    </header>

    <h1>Заявки на вступление</h1>
<div class="filter">
    <a href="admin.php?id=1">Новые</a>
    <a href="admin.php?id=2">Принятые</a>
    <a href="admin.php?id=3">Отклоненные</a>
</div>
    <div class="apps">
        <section>
            <?php if (count($applications) > 0) { ?>
                <?php foreach ($applications as $key => $value) { ?>
                    <div>
                        <p class="h">ФИО родителя: </p>
                        <p><?= htmlspecialchars($value['name_parent']) ?></p>
                        <p class="h">Телефон: </p>
                        <p><?= htmlspecialchars($value['phone_parent']) ?></p>
                        <p class="h">Имя ребенка: </p>
                        <p><?= htmlspecialchars($value['name_kid']) ?></p>
                        <p class="h">Возраст ребенка: </p>
                        <p><?= $value['age_kid'] ?></p>
                        <p class="h">Класс: </p>
                        <p><?= $value['class'] ?></p>
                        <p class="h">Состоял(-ит) в общественном объединении: </p>
                        <p><?= ($value['about_kid'] == 1) ? 'Состою в данный момент' : (($value['about_kid'] == 2) ? 'Раньше состоял' : 'Нет') ?></p>
                        <p class="h">Статус: </p>
                        <p><?= htmlspecialchars($value['status']) ?></p>
                        <form action="" method="post">
                            <input type="hidden" name="id" value="<?= $value['app_id'] ?>">
                            <button type="submit" name="+" value="+">Принять</button>
                            <button type="submit" name="-" value="-">Отклонить</button>
                        </form>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p>Заявки не найдены</p>
            <?php } ?>
        </section>
    </div>    
    </main>