<? php
    $cars = array (
    array("marathi",22,50),
    array("english",15,50),
    array("hind",35,50),
    array("computer",47,50)
    );

    for ($i = 0; $i < count($cars); $i++) {

    echo $cars[$i][0] . " has "
        . $cars[$i][1] . " marks out of "
        . $cars[$i][2] . "<br>";

}

?>