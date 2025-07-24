<?php
$protocol = $_SERVER["SERVER_PROTOCOL"];
if ( 'HTTP/1.1' != $protocol && 'HTTP/1.0' != $protocol )
    $protocol = 'HTTP/1.0';
header( "$protocol 503 Service Unavailable", true, 503 );
header( 'Content-Type: text/html; charset=utf-8' );
?>
<html xmlns="http://www.w3.org/1999/xhtml" lang="fa-IR">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<head>
  <meta charset="UTF-8">
  <title>Maintenance Page</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css">
<link rel="stylesheet" href="../errors/style.css">

</head>
<body>
<!-- partial:index.partial.html -->
<div class="Holder">
  <div class="Loader">
    {{Karjuya}} Server 000
    <div class="Loader__light"></div>
    <div class="Loader__drives">
      <div class="Loader__drive"></div>
      <div class="Loader__drive"></div>
      <div class="Loader__drive"></div>
      <div class="Loader__drive"></div>
      <div class="Loader__drive"></div>
      <div class="Loader__drive"></div>
    </div>
  </div>
  <h1 class="Title">
    We're currently installing some updates.<br>
    Please check back later...
  </h1>
</div>
<!-- partial -->
  
</body>
</html>
<?php die(); ?>