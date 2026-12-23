<?php
    $filename = "text.txt";
    
    $file = fopen($filename, 'w');
    fwrite($file,"Rostyslav\nBrahines");
    fclose($file);

    // $file_2 = fopen('text2.txt', 'a');
    // fwrite($file_2, date('m-l Час: H:i:s', strtotime('now'))."\n\n");
    // fclose($file_2);

    $file = fopen($filename, 'r');
    $content = fread($file, filesize($filename));
    fclose($file);

    echo "<pre>$content</pre><br/>";


    file_put_contents('a.txt', date('m-l Час: H:i:s', strtotime('now'))."\n\n" );
    echo file_get_contents('a.txt')."<br/>";
    rename("a.txt", "b.txt");
    echo file_exists("b.txt")."<br/>";
    unlink('b.txt');

    echo __FILE__."<br/>";
    echo fileperms(__FILE__)."<br/>";

    // chmod('text0.txt', 0000);
?>
