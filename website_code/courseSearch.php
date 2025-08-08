<?php
require_once( "includes/config.php" );
$searchQuery = $_GET[ 'courseSeach' ] ?? null;
if ( is_null( $searchQuery ) || empty( $searchQuery ) ) {
$validSearch = false;
} else {
$validSearch = true;
$searchQuery = "%" . $searchQuery . "%";
$stmt = $mysqli->prepare( "SELECT * FROM courses WHERE Title
LIKE ?" );
$stmt->bind_param( 's', $searchQuery );
$stmt->execute();
$result = $stmt->get_result();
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
    <div>
    <h2>Search Courses</h2>
        <div class="searchForm">
        <form method="get" action="courseSearch.php">
            <div>
              <label for="courseSeach">Search <img class="searchPic" src="imagesEdited/search3.png" alt="search"></label>
              <input type="text" id="courseSeach" name="courseSeach" />
            </div>
            <div>
              <input type="submit" value="Search for a course" />
            </div>
          </form>
        </div>
        <?php
        if ( $validSearch ) {
            echo "<p>Your search found {$result->num_rows} result(s)";
            while ( $obj = $result->fetch_object() ) {
            echo "<h3>{$obj->Title}</h3>";
            echo "<p><a href=\"courseDetails.php?courseID={$obj->courseID}\">More Details</a></p>";
            }
            } else {
            echo "<p></p>";
            }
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