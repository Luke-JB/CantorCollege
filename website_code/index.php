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
    <title>Home | Cantor College</title>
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
    <div class="image">
      <img src="imagesEdited/IMG_1437.jpeg" alt="college building" class="img-re">
    </div>
    <div class="info">
      <h2>Welcome to the Cantor college website.</h2>
        <div class="info-sub">
          <p>
            Cantor College was established in 1989 to specialize in Computing and Design. At Cantor College, we want to give students the education they need to achieve their career aims,
            leaving them equipped with the knowledge, skills and experience to succeed. Cantor College gives you the opportunities that can give you the edge when you enter the world of 
            work, through our teaching and our links to some of the world's leading researchers and employers. Our students have gone on to successful careers in a wide range of 
            industries across the globe.  Whatever your ambitions, our learning and support can help to get the most out of your time with Cantor College, both as a student and in your 
            future career.
          <h2>Search a course:</h2>
          <div class="searchForm">
            <form method="get" action="courseSearch.php">
              <div>
                <label for="courseSeach">Search <img class="searchPic" src="imagesEdited/search3.png" alt="search"></label>
                <input type="text" id="courseSeach" name="courseSeach"/>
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
        </p>
      </div>
    </div>
  </div>
</main>
<?php
include("includes/footer.php");
?>
</body>
<script>
  document.getElementById("headerTitle").innerHTML = "Home";
</script>
</html>