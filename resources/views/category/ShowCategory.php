<?php
$controller = new $controllerName();
$id= $_POST['show_id'];
$category_row = $controller->show($id);
$category_arr = $category_row->fetch_assoc();
?>

<table style="margin:auto; margin-top:6px;">
<thead>
    <tr style="text-align:center; font-weight:Bold; color:#2C3B4D;">
        <td style="background-color:#C9C1B1;border:solid 2px #1B2632; border-radius:10px; padding:5px;">id</td>
        <td style="background-color:#C9C1B1;border:solid 2px #1B2632; border-radius:10px; padding:5px;">name</td>
    </tr>
</thead>
<tbody>
    <tr style="color:#FFB162;">
        <td style="text-align:center; border:solid 2px #C9C1B1; border-radius:5px; padding:5px;"><?=$category_arr['id']?></td>
        <td style="border:solid 2px #C9C1B1; border-radius:5px; padding:5px;"><?=$category_arr['name']?></td>
    </tr>
</tbody>