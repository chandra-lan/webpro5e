<?php
include 'connect.php';

$id = $_GET['id'];
$sql = "SELECT * FROM products WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<h2>Update Product</h2>
<form action="update.php" method="post">
    <br> <input type="hidden" name="id" value="<?= $row['id']?>" readonly>
    Name: <br><input type="text" name="name" value="<?= $row['name']?>" > <br>
    Desciption: <br><textarea name="desc"><?= $row['description']?></textarea> <br>
    price: <br><input type="text" name="price" value="<?= $row['price']?>"> <br> <br>
    <input type="submit" value="Update product">
</form>

<?php
$conn->close();
?>