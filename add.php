<?php
include "db.php";

if(isset($_POST["save"]))
{
    $vards = $_POST["vards"];
    $uzvards = $_POST["uzvards"];

    if(!preg_match("/^[a-zA-ZĀ-ž]+$/u",$vards))
    {
        die("Vārdā nedrīkst būt cipari vai simboli");
    }

    if(!preg_match("/^[a-zA-ZĀ-ž]+$/u",$uzvards))
    {
        die("Uzvārdā nedrīkst būt cipari vai simboli");
    }

    $epasts = $_POST["epasts"];
    $parole = $_POST["parole"];
    $telefons = $_POST["telefons"];
    $adrese = $_POST["adrese"];
    $pilseta = $_POST["pilseta"];
    $valsts = $_POST["valsts"];
    $vecums = $_POST["vecums"];
    $dzimums = $_POST["dzimums"];

    mysqli_query($conn,"
        INSERT INTO users
        (
        vards,
        uzvards,
        epasts,
        parole,
        telefons,
        adrese,
        pilseta,
        valsts,
        vecums,
        dzimums
        )
        VALUES
        (
        '$vards',
        '$uzvards',
        '$epasts',
        '$parole',
        '$telefons',
        '$adrese',
        '$pilseta',
        '$valsts',
        '$vecums',
        '$dzimums'
        )
    ");

    header("Location:index.php");
}
?>

<form method="POST">

<input type="text" name="vards" placeholder="Vārds" required><br><br>

<input type="text" name="uzvards" placeholder="Uzvārds" required><br><br>

<input type="email" name="epasts" placeholder="E-pasts" required><br><br>

<input type="password" name="parole" placeholder="Parole" required><br><br>

<input type="text" name="telefons" placeholder="Telefons"><br><br>

<input type="text" name="adrese" placeholder="Adrese"><br><br>

<input type="text" name="pilseta" placeholder="Pilsēta"><br><br>

<input type="text" name="valsts" placeholder="Valsts"><br><br>

<input type="number" name="vecums" placeholder="Vecums"><br><br>

<select name="dzimums">
<option>Vīrietis</option>
<option>Sieviete</option>
</select>

<br><br>

<button name="save">Saglabāt</button>

</form>