<?php

$a = array(
    'c1' => 'Red',
    'c2' => 'Green',
    'c3' => 'White',
    'c4' => 'Black'
);

$b = array('c2', 'c4');

$b = array_flip($b);

$result = array_diff_key($a, $b);

print_r($result);

?>