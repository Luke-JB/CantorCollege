<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facilities | Cantor College</title>
    <link rel="icon" type="image/x-icon" href="imagesEdited/logo.png">
    <link rel="stylesheet" href="styles/mobile.css">
    <link rel="stylesheet" href="styles/desktop.css" media="only screen and (min-width:600px)">
    <script src="js/jquery-3.6.3.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/menu.js"></script>
    <link rel="stylesheet" type="text/css" href="styles/lightslider.css" />
    <script src="js/lightslider.min.js"></script>
</head>
<body>
<?php
include("includes/header.php");
?>
<main>
  <div class="info">
    <h2>Facilities</h2>
    <p>The College is located in the attractive and pleasantly refurbished Building. The building houses computing laboratories, and lecture/tutorial rooms. It has its own catering facilities and student work areas. There is also a car park to the back of the building.</p>
    <p>Our building has space of 9500m², houses over 240 staff and provides teaching space for more than 1600 students.</p>
    <div class="sliderContainer">
      <div id="lightSlider">
        <div class="sliderPic"><img src="imagesEdited/ACES-036-Computing-Playstation-Lab-2.jpg" alt="PlayStation Lab"></div>
        <div class="sliderPic"><img src="imagesEdited/CantorLectureTheatre3.jpg" alt="Lecture Theatre"></div>
        <div class="sliderPic"><img src="imagesEdited/IMG_0170.jpeg" alt="Gallery"></div>
      </div>
    </div>
    <h3>Facilities include:</h3>
      <P>
        •	wi-fi technology<br>
        •	pool teaching rooms, including classrooms to teach from 25 - 80 students<br>
        •	specialist faculty facilities<br>
        •	a double height lecture theatre at first and second floor level<br>
        •	dramatic three-storey glass open atrium<br>
        •	meeting rooms<br>
        •	office accommodation<br>
        •	specialist IT facilities<br>
        •	reception desk area<br>
        •	catering outlet<br>
        •	parking for disabled badge holders<br>
        •	cycle racks<br>
        •	gallery<br>
      </P>
  </div>
</main>
<?php
include("includes/footer.php");
?>
<script>
  document.getElementById("headerTitle").innerHTML = "Facilities";
</script>
</body>
</html>