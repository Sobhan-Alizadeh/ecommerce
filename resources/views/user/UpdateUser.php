<?php
$controller = new $controllerName();

if(isset($_POST['update_id'])){
?>
    <table style="margin:auto; margin-top:6px;">
    <thead>
        <tr style="text-align:center; font-weight:Bold; color:#2C3B4D;">
            <td style="background-color:#C9C1B1; border:solid 2px #1B2632; border-radius:10px; padding:5px;">id</td>
            <td style="background-color:#C9C1B1; border:solid 2px #1B2632; border-radius:10px; padding:5px;">username</td>
            <td style="background-color:#C9C1B1; border:solid 2px #1B2632; border-radius:10px; padding:5px;">password</td>
            <td style="background-color:#C9C1B1; border:solid 2px #1B2632; border-radius:10px; padding:5px;">name</td>
            <td style="background-color:#C9C1B1; border:solid 2px #1B2632; border-radius:10px; padding:5px;">last name</td>
            <td style="background-color:#C9C1B1; border:solid 2px #1B2632; border-radius:10px; padding:5px;">age</td>
            <td style="background-color:#C9C1B1; border:solid 2px #1B2632; border-radius:10px; padding:5px;">phone number</td>
        </tr>
    </thead>

<?php
    $table = $controller->list();
    for($i = 0 ;$i < $table->num_rows; $i++){
    $row = $table->fetch_assoc();
?>

    <tbody>
        <tr style="color:#EEE9DF">
            <td style="background-color:#A35139; border:solid 2px #1B2632; border-radius:5px; padding:5px; text-align:center;"><?=$row['id']?></td>
            <td style="background-color:#A35139; border:solid 2px #1B2632; border-radius:5px; padding:5px;"><?=$row['username']?></td>
            <td style="background-color:#A35139; border:solid 2px #1B2632; border-radius:5px; padding:5px;"><?=$row['password']?></td>
            <td style="background-color:#A35139; border:solid 2px #1B2632; border-radius:5px; padding:5px;"><?=$row['name']?></td>
            <td style="background-color:#A35139; border:solid 2px #1B2632; border-radius:5px; padding:5px;"><?=$row['last-name']?></td>
            <td style="background-color:#A35139; border:solid 2px #1B2632; border-radius:5px; padding:5px;"><?=$row['age']?></td>
            <td style="background-color:#A35139; border:solid 2px #1B2632; border-radius:5px; padding:5px;"><?=$row['phone-number']?></td>
            <td style="background-color: #1B2632;">
                <form action="http://localhost/mvc2/User/List/Show" method="post">
                    <input type="hidden" name="show_id" value="<?=$row['id']?>">
                    <button style="width:70px; height:25px; background-color:#FFB162; color:#2C3B4D; font-size:medium; font-weight:Bold; border-radius: 5px;">
                        Show
                    </button>
                </form>
            </td>
            <td style="background-color: #1B2632;">
                <form action="http://localhost/mvc2/User/List/Edit" method="post">
                    <input type="hidden" name="edit_id" value="<?=$row['id']?>">
                    <button style="width:70px; height:25px; background-color:#FFB162; color:#2C3B4D; font-size:medium; font-weight:Bold; border-radius: 5px;">
                        Edit
                    </button>
                </form>
            </td>
            <td style="background-color: #1B2632;">
                <form action="http://localhost/mvc2/User/List/Delete" method="post" >
                    <input type="hidden" name="delete_id" value="<?=$row['id']?>">
                    <button style="width:70px; height:25px; background-color:#FFB162; color:#2C3B4D; font-size:medium; font-weight:Bold; border-radius: 5px;">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    </tbody>

<?php
    }
?>

</table>

<?php
} else {
    $id = $_POST['edit_id'];
    $row = $controller->show($id);
    $arr = $row->fetch_assoc();
?>

    <div style="text-align:center; color:white; margin:auto;">
    <form action="http://localhost/mvc2/User/List/Update" method="post">
        <input type="hidden" name="update_id" placeholder="id" value="<?=$arr['id']?>">
        <input type="text" name="update_username" placeholder="username" value="<?=$arr['username']?>" style="width:15%; height:60px; margin:5px;text-align:center; font-size:large;">
        <input type="text" name="update_password" placeholder="password" value="<?=$arr['password']?>" style="width:15%; height:60px; margin:5px;text-align:center; font-size:large;">
        <input type="text" name="update_name" placeholder="name" value="<?=$arr['name']?>" style="width:15%; height:60px; margin:5px;text-align:center; font-size:large;">
        <input type="text" name="update_last_name" placeholder="last-name" value="<?=$arr['last-name']?>" style="width:15%; height:60px; margin:5px;text-align:center; font-size:large;">
        <input type="number" name="update_age" placeholder="age" value="<?=$arr['age']?>" style="width:6%; height:60px; margin:5px;text-align:center; font-size:large;">
        <input type="text" name="update_phone_number" placeholder="phone-number" value="<?=$arr['phone-number']?>" style="width:20%; height:60px; margin:5px;text-align:center; font-size:large;"><br>
        <button style="width:8%; height:35px; margin:5px; background-color:#FFB162; color:#2C3B4D;text-align:center; font-size:large; font-weight:Bold; border-radius: 5px;">Update</button>
    </form>
</div>

<?php
}
?>