<?php
require_once("includes/config.php");
$queryCourses = "SELECT * FROM courses WHERE SUBJECT = 'Art and design'";
$resultCourses = $mysqli->query($queryCourses);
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
        <h2>Art and Design Courses</h2>
        <table>
            <tr>     
            <th>Title</th>     
            <th>Award</th>
            <th>Entry Year</th>
            <th>Attendance</th>   
            </tr>
            <?php
            while($obj = $resultCourses->fetch_object()){
            echo "<div>";
            echo "<tr>";
            //echo "<td>{$obj->courseID}</td>";
            echo "<td><a href=\"courseDetails.php?courseID={$obj->courseID}\">{$obj->Title}</a></td>";
            echo "<td>{$obj->Award}</td>";
            echo "<td>{$obj->yearOfEntry}</td>";
            echo "<td>{$obj->Attendance}</td>";
            echo "</tr>";
            echo "</div>";
            }
            ?>
        </table>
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