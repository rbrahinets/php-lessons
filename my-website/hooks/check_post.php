<?php
$name = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$message = $_POST['message'];

if (trim($name) == "") {
    echo "Error: no username";
} else if (trim($name) <= 1) {
    echo "Error: no length for username";
} else if (trim($email) == "" || trim($password) == "" || trim($message) == "") {
    echo "Error: not all data presents";
} else {
    echo "<h1>All data</h1>";

    $_POST['password'] = md5($password);
    foreach ($_POST as $key => $value) {
        echo "<p>Key: $key, Value: $value</p>";
    }

    header("Location: ../pages/about.php");
    exit();
}
