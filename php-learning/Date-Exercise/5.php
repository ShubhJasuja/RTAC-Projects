<?php

$a = "2012-12-21";

echo date("Y-m-d", strtotime("+1 month", strtotime($a)));

?>


<?php

$a = date_create("2012-12-21");

date_add($a, date_interval_create_from_date_string("1 month"));

echo date_format($a, "Y-m-d");

?>