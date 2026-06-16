<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "crudsystem"
);

if(!$conn)
{
    die("Database error");
}