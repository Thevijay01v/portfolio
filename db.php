<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "portfolio_db";

$conn = mysqli_connect($host, $user, $password, $database);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}


$profile = [
    "name" => "Vijay Yadav",
    "role" => "Full Stack Web Developer",
    "about" => "I build exceptional and dynamic web applications that provide intuitive, pixel-perfect user interfaces with efficient and modern backends.",
    "github" => "#",
    "linkedin" => "#",
    "email" => "vijayyadav@gmail.com"
];

?>