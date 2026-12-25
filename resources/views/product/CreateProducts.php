<?php
$controller = new $controllerName();
?>

<div style="text-align:center; color:white; margin:auto;">
    <form action="http://localhost/mvc2/Product/List/getCreate" method="POST">
        <input type="text" name="name" placeholder="name" style="width:20%; height:50px; margin:5px;text-align:center; font-size:large;">
        <input type="text" name="price" placeholder="price" style="width:20%; height:50px; margin:5px;text-align:center; font-size:large;">
        <input type="text" name="description" placeholder="description" style="width:40%; height:50px;text-align:center; margin:5px; font-size:large;">
        <input type="number" name="stock" placeholder="stock" style="width:10%; height:50px; margin:5px;text-align:center; font-size:large;"><br>
        <button style="width:8%; height:35px; margin:5px; background-color:#FFB162; color:#2C3B4D;text-align:center;  font-size:large; font-weight:Bold; border-radius: 5px;">Insert</button>
    </form>
</div>