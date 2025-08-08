<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Cantor College</title>
    <link rel="icon" type="image/x-icon" href="imagesEdited/logo.png">
    <link rel="stylesheet" href="styles/mobile.css">
    <link rel="stylesheet" href="styles/desktop.css" media="only screen and (min-width:600px)">
    <script src="js/jquery-3.6.3.min.js"></script>
    <script src="js/menu.js"></script>
</head>
<body>
<?php
include("includes/header.php");
?>
<main>
    <div class="container">
        <div class="info">
            <h2>About Us</h2>
            <p>Cantor College was established in 1989 to specialize in Computing and Design.   At Cantor College, we want to give students the education they need to achieve their career aims, leaving them equipped with the knowledge, skills and experience to succeed. Cantor College gives you the opportunities that can give you the edge when you enter the world of work, through our teaching and our links to some of the world's leading researchers and employers. Our students have gone on to successful careers in a wide range of industries across the globe.  Whatever your ambitions, our learning and support can help to get the most out of your time with Cantor College, both as a student and in your future career.</p>
            <h2>How to find us</h2>
            <div class="address"><p>
                How to find us:<br>
                Cantor College<br>
                Main Street<br>
                Sheffield<br>
                SC4 2BB<br></p>
                <div class="image">
                    <img src="imagesEdited/872SHUSpaceCitymap.jpg" alt="college building" class="img-map">
                </div>
            </div>
            <h2>Contact us</h2>
            <P>
            Tel:(01321) 2340 235<br>
            Fax: (01321) 2340 236<br>
            Email: info@cantorcollege.ac.uk<br>
            </P>
        </div>
    </div>
</main>
<?php
include("includes/footer.php");
?>
<script>
    document.getElementById("headerTitle").innerHTML = "About";
</script>
</body>
</html>