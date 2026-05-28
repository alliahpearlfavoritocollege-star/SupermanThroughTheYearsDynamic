<?php
$server="localhost"; //server name
$username="root"; //root is the default username
$password=""; //default is blank or empty
$dbname="superman_db"; //database name

// I didn't used the $tablelog as I have multiple tables to work with.
// I just write the table name directly in each query.

//connection string
$conn = mysqli_connect("$server", "$username", "$password", "$dbname") or die("cannot connect to db");

if (mysqli_connect_errno())
    {
        echo "Failed connect to MySQL: " . mysqli_connect_error();
    }
?>