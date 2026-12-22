<?php
    $title = "Home";
    include_once "components/header.php";
?>

<h1>Welcome to the Home Page</h1>

<?php
    date_default_timezone_set('Europe/Kyiv');

    echo date('t F')."<br/>";
    echo date('m-l Час: H:i:s')."<br/>";
    echo time()."<br/>";
    echo date('m-l Час: H:i:s', time() + 1000)."<br/>";
    echo date('m-l Час: H:i:s', strtotime('now'))."<br/>";
    echo date('m-l Час: H:i:s', strtotime('+1 hour'))."<br/>";
    echo date('m-l Час: H:i:s', strtotime('+10 hours'))."<br/>";
    echo date('m-l Час: H:i:s', strtotime('+14 minutes'))."<br/>";
    echo date('m-l Час: H:i:s', strtotime('+22 seconds'))."<br/>";
    echo date('m-l Час: H:i:s', strtotime('+4 days'))."<br/>";
    echo date('m-l Час: H:i:s', strtotime('-10 weeks'))."<br/>";
    echo date('m-l Час: H:i:s', strtotime('-1 months +2 hours'))."<br/>";
    echo date('m-l Час: H:i:s', strtotime('next day'))."<br/>";
?>

<?php
    require_once "components/footer.php";
?>
