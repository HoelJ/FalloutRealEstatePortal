<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "real_estate_portal_db"; 
try{
$conn = mysqli_connect($servername, $username, $password, $dbname); //establish connection
}
catch(mysqli_sql_exception){
    echo"Could not connect...";
}

if($conn){
    echo"Connected.";
    echo "<br>";
}

?>