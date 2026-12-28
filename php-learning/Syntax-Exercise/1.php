<?php

$cities = array(
    "Mumbai",
    "Pune",
    "New York",
    "London",
    "Tokyo",
    "Delhi",
    "Paris",
    "Dubai",
    "Sydney",
    "Bengaluru"
);
echo "Cities";
echo "<br>";
echo "<br>";

echo $cities[2];
echo "<br>";
echo $cities[4];
echo "<br>";

?>


<?php

$student = array(
    "name" => "Shubh",
    "age" => 21,
    "dob" => "01-01-2005",
    "rollno" => 10,
    "branch" => "CSE",
    "college" => "DYPCET",
    "city" => "Kolhapur",
    "state" => "Maharashtra",
    "country" => "India",
    "cgpa" => 8.66
);
echo "<br>";
echo "<br>";
echo "Student Details";
echo "<br>";
echo "<br>";
echo $student["dob"];
echo "<br>";
echo $student["age"];

?>