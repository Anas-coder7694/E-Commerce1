<?php
$conn =new mysqli('localhost','root','','onlineshopping');
if(!$conn){
    echo "Error!: {$conn->connect_error}";
}

 ?>