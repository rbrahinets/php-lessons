<?php
$name = $_GET['username'];
$email = $_GET['email'];
$password = $_GET['password'];
$message = $_GET['message'];

if (trim($name) == "") {
    echo "Error: no username";
} else if (trim($name) <= 1) {
    echo "Error: no length for username";
} else if (trim($email) == "" || trim($password) == "" || trim($message) == "") {
    echo "Error: not all data presents";
} else {
    echo "<h1>All data</h1>";

    $_GET['password'] = md5($password);
    foreach ($_GET as $key => $value) {
        echo "<p>Key: $key, Value: $value</p>";
    }
}
