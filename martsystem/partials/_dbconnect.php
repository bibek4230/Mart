<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "users";
// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname); 

// Check connection
if (!$conn) {
//      echo "Connected successfully";
// } else {
    die("Error" . mysqli_connect_error());
}
    

?>