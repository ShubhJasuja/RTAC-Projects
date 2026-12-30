<?php

$a = '{"Peter":65,"Harry":80,"John":78,"Clark":90}';

$result = json_decode($a, true);

echo "<pre>";
print_r($result);
echo "</pre>";

?>