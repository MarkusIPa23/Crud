<?php

include "db.php";

$id = $_GET["id"];

$data = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT * FROM users WHERE id=$id")
);

if(isset($_POST["update"]))
{
    $vards = $_POST["vards"];
    $uzvards = $_POST["uzvards"];

    mysqli_query($conn,"
    UPDATE users SET

    vards='$vards',
    uzvards='$uzvards',
    epasts='{$_POST['epasts']}',
    telefons='{$_POST['telefons']}'

    WHERE id=$id
    ");

    header("Location:index.php");
}
?>

<form method="POST">

<input
type="text"
name="vards"
value="<?php echo $data["vards"]; ?>"
>

<br><br>

<input
type="text"
name="uzvards"
value="<?php echo $data["uzvards"]; ?>"
>

<br><br>

<input
type="email"
name="epasts"
value="<?php echo $data["epasts"]; ?>"
>

<br><br>

<input
type="text"
name="telefons"
value="<?php echo $data["telefons"]; ?>"
>

<br><br>

<button name="update">
Atjaunināt
</button>

</form>