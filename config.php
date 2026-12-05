<?php
$host='localhost';
$user='root';
$pass='';
$database='bookshelf';
$conn=mysqli_connect($host, $user, $pass, $database);
if (!$conn) {
    echo "Ошибка" . mysqli_connect_error();
}
?>