<?php

 copy("https://fa.wordpress.org/latest-fa_IR.zip", "latest-fa_IR.zip");
 $ch = curl_init('https://fa.wordpress.org/latest-fa_IR.zip');
 curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
 curl_setopt($ch, CURLOPT_HEADER, TRUE);
 curl_setopt($ch, CURLOPT_NOBODY, TRUE);
 $data = curl_exec($ch);
 $size = curl_getinfo($ch, CURLINFO_CONTENT_LENGTH_DOWNLOAD);
 curl_close($ch);
 $time = round(microtime(true) - $_SERVER["REQUEST_TIME_FLOAT"], 0) ;
 $sizefile = round($size/1024/1024,0)  ;
 echo round($sizefile / $time,0) . "mb/s" ;


?>