<?php

$conn = mysqli_connect('localhost', 'root', '', 'win');

if(!$conn){
    echo 'fail' . mysqli_connect_error();;
}
