<?php
$prodid = $_POST['id'];
$prodname = $_POST['name'];
$proddesc = $_POST['desc'];
$prodprice = $_POST['price'];

include 'connect.php';

$sql = "UPDATE products 
        SET name = '$prodname', 
            description = '$proddesc', 
            price = $prodprice 
        WHERE id = $prodid";

if ($conn->query($sql) === TRUE) {
    echo "Record updated successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
