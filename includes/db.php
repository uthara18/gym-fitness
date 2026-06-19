<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "gymfitness"
);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

?>