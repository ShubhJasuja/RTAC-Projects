<?php

$a = date_create("2014-04-25");

date_add($a, date_interval_create_from_date_string("35 days"));

echo date_format($a, "d-m-Y");

?>

<?php

$a = "2014-04-25";

echo date("d-m-Y", strtotime("+35 days", strtotime($a)));

?>