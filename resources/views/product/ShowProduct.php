<?php
$controller = new $controllerName();
$id = $_POST['show_id'];
$product_row = $controller->show($id);
$product_arr = $product_row->fetch_assoc();
?>

<table style="margin:auto; margin-top:6px;">
<thead>
    <tr style="text-align:center; font-weight:Bold; color:#2C3B4D;">
        <td style="background-color:#C9C1B1;border:solid 2px #1B2632; border-radius:10px; padding:5px;">id</td>
        <td style="background-color:#C9C1B1;border:solid 2px #1B2632; border-radius:10px; padding:5px;">name</td>
        <td style="background-color:#C9C1B1;border:solid 2px #1B2632; border-radius:10px; padding:5px;">price</td>
        <td style="background-color:#C9C1B1;border:solid 2px #1B2632; border-radius:10px; padding:5px;">description</td>
        <td style="background-color:#C9C1B1;border:solid 2px #1B2632; border-radius:10px; padding:5px;">stock</td>
    </tr>
</thead>
<tbody>
    <tr style="color:#FFB162;">
        <td style="text-align:center; border:solid 2px #C9C1B1; border-radius:5px; padding:5px;"><?=$product_arr['id']?></td>
        <td style="border:solid 2px #C9C1B1; border-radius:5px; padding:5px;"><?=$product_arr['name']?></td>
        <td style="border:solid 2px #C9C1B1; border-radius:5px; padding:5px;"><?=$product_arr['price']?></td>
        <td style="border:solid 2px #C9C1B1; border-radius:5px; padding:5px;"><?=$product_arr['description']?></td>
        <td style="border:solid 2px #C9C1B1; border-radius:5px; padding:5px;"><?=$product_arr['stock']?></td>
    </tr>
</tbody>