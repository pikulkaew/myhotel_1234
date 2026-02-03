<?php
// Connect to server and select database.
define('servername', 'localhost');
define('username', 'root');
define('password', '');
define('dbname', 'myhotel_1234');

$objCon = mysqli_connect(servername, username, password,dbname);

// Check connection
if (!$objCon) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Connected successfully";
}
?>

?>

