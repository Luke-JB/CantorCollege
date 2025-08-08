<?php
require_once("includes/config.php");
$getcourseID = $_GET["courseID"];
$stmt = $mysqli->prepare( "SELECT * FROM courses WHERE courseID = ?" );
$stmt->bind_param( 'i', $getcourseID );
$stmt->execute();
$result = $stmt->get_result();
$obj = $result->fetch_object();  
$getFilmID = $_GET[ 'filmID' ] ?? null;
if($result->num_rows <= 0){
    header("Location: courses.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses | Cantor College</title>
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
    <div class="info">
        <?php
            echo "<h2>{$obj->Title}</h2>";
            echo "<p>{$obj->Summary}</p>";
            ?>
            <h4>Course Details</h4>
            <?php
            echo "<div class=\"detailsTable\">";
            echo "<h3 class=\"factTitle\">Type";
            echo "<p class=\"courseFacts\">{$obj->Type}</p>";
            echo "</div>";
            echo "<div class=\"detailsTable\">";
            echo "<h3 class=\"factTitle\">Award";
            echo "<p class=\"courseFacts\">{$obj->Award}</p>";
            echo "</div>";
            echo "<div class=\"detailsTable\">";
            echo "<h3 class=\"factTitle\">Entry Year";
            echo "<p class=\"courseFacts\">{$obj->yearOfEntry}</p>";
            echo "</div>";
            echo "<div class=\"detailsTable\">";
            echo "<h3 class=\"factTitle\">Entry Year";
            echo "<p class=\"courseFacts\">{$obj->Attendance}</p>";
            echo "</div>";
            echo "<div class=\"detailsTable\">";
            echo "<h3 class=\"factTitle\">Length";
            echo "<p class=\"courseFacts\">{$obj->Length}</p>";
            echo "</div>";
            ?>
            <h4>Entry Requirements</h4>
            <?php
            echo "<div class=\"detailsTable\">";
            echo "<h3 class=\"factTitle\">ucas points";
            echo "<p class=\"courseFacts\">{$obj->ucasPoints}</p>";
            echo "</div>";
            echo "<div class=\"detailsTable\">";
            echo "<h3 class=\"factTitle\">ucas code";
            echo "<p class=\"courseFacts\">{$obj->ucasCode}</p>";
            echo "</div>";
            ?>
            <p><a href="courses.php">Back to Courses</a></p>
        </div>
    </div>
</main>
<?php
include("includes/footer.php");
?>
<script>
  document.getElementById("headerTitle").innerHTML = "Courses";
</script>
</body>
</html>