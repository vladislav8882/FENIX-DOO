<?php
    include "components/core.php";
    
?>
    
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="CSS/style.css">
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
    <div class="content">
        <h2>Детское общественное объединение</h2>
        <h1>"ФЕНИКС"</h1>
        <a href="reg.html" class="reg-1">Записаться</a>
    </div>
    <div class="body-content">
        <div class="content2">
            <div class="center-me">
            <div class="me">
                <h1>О нас</h1>
                <p class="Onas">
                    Мы — «ФЕНИКС» — детское общественное объединение, где каждый может зажечь свой внутренний свет. 
                    <br>Как птица, возрождающаяся из пепла, мы учимся преодолевать трудности, верить в себя и помогать другим. 
                    Вместе мы создаём добрые дела, яркие события и настоящую дружбу. 
                    Здесь не важно, кем ты был вчера — важно, кем ты готов стать сегодня. 
                    <br>Стань частью крылатой команды!
                </p>
            </div>
            </div>
            <div class="logo">
                <img src="image/логотип.png" alt="">
            </div>
        </div>

        <a href="login.php">
            <img class="icon-admin" src="image/admin-icon.png" alt="*">
        </a>

        <div class="content3">
            <div class="go">
                <h1>СТАНЬ ЧАСТЬЮ ДРУЖНОЙ СЕМЬИ!</h1>
            </div>
            <div class="slaider">
                <input type="radio" name="slide" id="slide1" checked>
                <input type="radio" name="slide" id="slide2">
                <input type="radio" name="slide" id="slide3">
                <input type="radio" name="slide" id="slide4">
                <input type="radio" name="slide" id="slide5">

                <div class="slides-container">
                    <div class="slide">
                        <img src="image2/фото1.jpg" alt="Фото 1">
                    </div>
                    <div class="slide">
                        <img src="image2/фото2.png" alt="Фото 2">
                    </div>
                    <div class="slide">
                        <img src="image2/фото3.jpg" alt="Фото 3">
                    </div>
                    <div class="slide">
                        <img src="image2/фото6.jpg" alt="Фото 6">
                    </div>
                    <div class="slide">
                        <img src="image2/фото7.jpg" alt="Фото 7">
                    </div>
                </div>

                <label for="slide5" class="arrow prev">❮</label>
                <label for="slide2" class="arrow next">❯</label>
                <label for="slide1" class="arrow prev" id="p2">❮</label>
                <label for="slide3" class="arrow next" id="n2">❯</label>
                <label for="slide2" class="arrow prev" id="p3">❮</label>
                <label for="slide4" class="arrow next" id="n3">❯</label>
                <label for="slide3" class="arrow prev" id="p4">❮</label>
                <label for="slide5" class="arrow next" id="n4">❯</label>
                <label for="slide4" class="arrow prev" id="p5">❮</label>
                <label for="slide1" class="arrow next" id="n5">❯</label>
            </div>
                <h1>У нас ты можешь найти:</h1>
            <div class="friend">
                <img src="image/друзей.png" alt="F">
            </div>
            <div class="img-con3">
                <img src="image/моменты.png" alt="F">
                <img src="image/ОПЫТ ДД.png" alt="F">
            </div>
            <div class="vdoh">
                <img src="image/вдохновлние.png" alt="F">
            </div>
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