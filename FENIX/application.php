<?php
    include "components/core.php";
    

    if($_POST){
        $link->query("INSERT INTO `applications`( `name_parent`, `name_kid`, `phone_parent`, `age_kid`, `class`, `about_kid`) 
        VALUES (
                '{$_POST['name_parent']}',
                '{$_POST['name_kid']}',
                '{$_POST['phone_parent']}',
                '{$_POST['age_kid']}',
                '{$_POST['class']}',
                '{$_POST['about_kid']}'
        )");
        header("Location: index.php");
    }

    ?>


    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="CSS/app.css">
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
            <a href="application.php">Записаться</a>
        </button>
    </header>



        <h1>Подача заявки</h1>
        <div class="position-form">
            <div class="form-app">
                <form action="" method="post">
                    <div class="field">
                        <label>ФИО родителя (законного представителя) </label>
                        <input type="text" name="name_parent" id="name_parent" placeholder="Иванова Елена Сергеевна" required>
                    </div>
                    <div class="field">
                        <label>Номер телефона родителя </label>
                        <input type="tel" name="phone_parent" id="phone_parent" placeholder="+7 900 123-45-67" required>
                    </div>
                    <div class="field">
                        <label>ФИО ребёнка </label>
                        <input type="text" name="name_kid" id="name_kid" placeholder="Иванов Артём Дмитриевич" required>
                    </div>
                    <div class="field">
                        <label>Возраст ребёнка </label>
                        <input type="number" name="age_kid" id="age_kid" placeholder="11" min="11" max="17" required>
                    </div>
                    <div class="field">
                        <label>Класс </label>
                        <input type="text" name="class" id="class" placeholder="6" required>
                    </div>

                    <div class="field2">
                        <label>Состоял(-ит) в общественном объединении (школьном/волонтёрство)?</label>
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" name="about_kid" value="1" checked> 
                            <span>Состою в данный момент</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="about_kid" value="2" checked> 
                            <span>Раньше состоял</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="about_kid" value="3" checked> 
                            <span>Нет, хочу попробовать впервые</span>
                        </label>
                    </div>
                    </div>
                            
                    <div class="field3">
                        <input type="checkbox" id="perinfo" name="perinfo" required>
                        <label for="perinfo">Согласие на обработку персональных данных (обязательно)</label>
                    </div>

                    <div class="go">
                        <button type="submit">Подать заявку</button>
                    </div>
                    <div class="aftergo">
                        <p>После рассмотрения заявки, с вами свяжутся по указанному номеру телефона.</p>
                    </div>
                </form>
            </div>
        </div>

            <footer>
                <div class="foot">
                <div class="columns">
                    <div class="column1">
                        <a href="">Программа</a>
                        <a href="">О нас</a>
                        <a href="">Новости</a>
                    </div>
                    <div class="column2">
                        <a href="">Контакты</a>
                        <a href="">Руководители</a>
                    </div>
                    <div class="column3">
                        <a href="">Вступить в ДОО</a>
                    </div>
                </div>
                <div class="columns2">
                    <div class="col">
                        <p>8-900-888-44-66</p>
                        <p>8-900-888-44-66</p>
                    </div>
                    <div class="foot-icons">
                        <img src="image/vk.png" alt="VK">
                    </div>
                </div>
            </div>
        </footer>
    </body>
    </html>
    