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
    echo "<br/>";

    $list = [11, 6, 2, 0, 22, 56];
    print_r($list);
    echo "<br/>";
    var_dump($list);
    echo "<br/>";

    unset($list[1]);
    print_r($list);
    echo "<br/>";
    $list = array_values($list);
    print_r($list);
    echo "<br/>";

    sort($list);
    print_r($list);
    echo "<br/>";

    rsort($list);
    print_r($list);
    echo "<br/>";

    shuffle($list);
    print_r($list);
    echo "<br/>";



    if (in_array(13, $list)) {
        echo "22 is in the list<br/>";
    } else {
        echo "22 is not in the list<br/>";
    }

    $new_list = array_slice($list, 0, count($list) -1);
    print_r($new_list);
    echo "<br/>";

    $arr1 = [1, 2, 4];
    $arr2 = [3, 5, 0];
    $arr3 = array_merge($arr1, $arr2);
    print_r($arr3);
    echo "<br/>";

    $name = "Rostik";
    echo gettype($name)."<br/>";
    echo gettype($arr3)."<br/>";
    echo is_numeric("12")."<br/>";
    echo is_int(12)."<br/>";

    echo strpos($name, "t")."<br/>";

    $names_string = "Rostik,Nazar,Artem";
    $names = explode(',', $names_string);
    print_r($names_string);
    echo "<br/>";
    print_r($names);
    echo "<br/>";
    echo implode(' | ', $names)."<br/>";
?>
