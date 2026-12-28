<?php

$a = "2012-09-12";

echo date("d-m-Y", strtotime($a));

?>

<?php

$a = date_create("2012-09-12");

echo date_format($a, "d-m-Y");

?>