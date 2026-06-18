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
    $epasts = $_POST["epasts"];
    $parole = $_POST["parole"];
    $telefons = $_POST["telefons"];
    $adrese = $_POST["adrese"];
    $pilseta = $_POST["pilseta"];
    $valsts = $_POST["valsts"];
    $vecums = $_POST["vecums"];
    $dzimums = $_POST["dzimums"];

    mysqli_query($conn,"\n    UPDATE users SET\n    vards='$vards',\n    uzvards='$uzvards',\n    epasts='$epasts',\n    parole='$parole',\n    telefons='$telefons',\n    adrese='$adrese',\n    pilseta='$pilseta',\n    valsts='$valsts',\n    vecums='$vecums',\n    dzimums='$dzimums'\n    WHERE id=$id\n    ");

    $saved = true;

    // reload saved data so the form and summary show updated values
    $data = mysqli_fetch_assoc(
        mysqli_query($conn,"SELECT * FROM users WHERE id=$id")
    );
}
?>

<?php if(!empty($saved)): ?>
<h3>Jūsu ievadītie dati (saglabāts)</h3>
<ul>
    <li>Vārds: <?php echo htmlspecialchars($data['vards']); ?></li>
    <li>Uzvārds: <?php echo htmlspecialchars($data['uzvards']); ?></li>
    <li>E-pasts: <?php echo htmlspecialchars($data['epasts']); ?></li>
    <li>Parole: <?php echo htmlspecialchars($data['parole']); ?></li>
    <li>Telefons: <?php echo htmlspecialchars($data['telefons']); ?></li>
    <li>Adrese: <?php echo htmlspecialchars($data['adrese']); ?></li>
    <li>Pilsēta: <?php echo htmlspecialchars($data['pilseta']); ?></li>
    <li>Valsts: <?php echo htmlspecialchars($data['valsts']); ?></li>
    <li>Vecums: <?php echo htmlspecialchars($data['vecums']); ?></li>
    <li>Dzimums: <?php echo htmlspecialchars($data['dzimums']); ?></li>
</ul>
<hr>
<?php endif; ?>

<form method="POST">

<input type="text" name="vards" value="<?php echo $data["vards"]; ?>" placeholder="Vārds" required>
<br><br>

<input type="text" name="uzvards" value="<?php echo $data["uzvards"]; ?>" placeholder="Uzvārds" required>
<br><br>

<input type="email" name="epasts" value="<?php echo $data["epasts"]; ?>" placeholder="E-pasts" required>
<br><br>

<input type="password" name="parole" value="<?php echo $data["parole"]; ?>" placeholder="Parole">
<br><br>

<input type="text" name="telefons" value="<?php echo $data["telefons"]; ?>" placeholder="Telefons">
<br><br>

<input type="text" name="adrese" value="<?php echo $data["adrese"]; ?>" placeholder="Adrese">
<br><br>

<input type="text" name="pilseta" value="<?php echo $data["pilseta"]; ?>" placeholder="Pilsēta">
<br><br>

<input type="text" name="valsts" value="<?php echo $data["valsts"]; ?>" placeholder="Valsts">
<br><br>

<input type="number" name="vecums" value="<?php echo $data["vecums"]; ?>" placeholder="Vecums">
<br><br>

<select name="dzimums">
    <option value="Vīrietis" <?php if($data['dzimums']=="Vīrietis") echo 'selected'; ?>>Vīrietis</option>
    <option value="Sieviete" <?php if($data['dzimums']=="Sieviete") echo 'selected'; ?>>Sieviete</option>
</select>

<br><br>

<button name="update">Atjaunināt</button>

</form>
