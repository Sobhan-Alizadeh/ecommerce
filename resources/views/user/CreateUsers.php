<?php
$controller = new $controllerName();
?>

<div style="text-align:center; color:white; margin:auto;">
    <form action="http://localhost/mvc2/User/List/getCreate" method="post">
        <input type="text" name="username" placeholder="username" style="width:15%; height:50px; margin:5px;text-align:center; font-size:large;">
        <input type="text" name="password" placeholder="password" style="width:15%; height:50px; margin:5px;text-align:center; font-size:large;">
        <input type="text" name="name" placeholder="name" style="width:15%; height:50px; margin:5px;text-align:center; font-size:large;">
        <input type="text" name="last-name" placeholder="last name" style="width:15%; height:50px; margin:5px;text-align:center; font-size:large;">
        <input type="number" name="age" placeholder="age" style="width:6%; height:50px; margin:5px;text-align:center; font-size:large;">
        <input type="text" name="phone-number" placeholder="phone number" style="width:20%; height:50px; margin:5px;text-align:center; font-size:large;"><br>
        <button style="width:8%; height:35px; margin:5px; background-color:#FFB162; color:#2C3B4D;text-align:center;  font-size:large; font-weight:Bold; border-radius: 5px;">Insert</button>
    </form>
</div>