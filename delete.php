<?php

include 'connect.php';

$sql = "DELETE from products where id = $_GET[id]";

if ($conn->query($sql) === TRUE) {
    echo "Record updated successfully";
    header('Location: read_all.php');
    
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>