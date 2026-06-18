<?php
include "db.php";

$result = mysqli_query($conn,"SELECT * FROM users");
?>

<a href="add.php">Pievienot lietotāju</a>

<br><br>

<table border="1">

<tr>
<th>ID</th>
<th>Vārds</th>
<th>Uzvārds</th>
<th>E-pasts</th>
<th>Parole</th>
<th>Telefons</th>
<th>Adrese</th>
<th>Pilsēta</th>
<th>Valsts</th>
<th>Vecums</th>
<th>Dzimums</th>
<th>Darbības</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row["id"]; ?></td>

<td><?php echo $row["vards"]; ?></td>

<td><?php echo $row["uzvards"]; ?></td>

<td><?php echo $row["epasts"]; ?></td>

<td><?php echo $row["parole"]; ?></td>

<td><?php echo $row["telefons"]; ?></td>

<td><?php echo $row["adrese"]; ?></td>

<td><?php echo $row["pilseta"]; ?></td>

<td><?php echo $row["valsts"]; ?></td>

<td><?php echo $row["vecums"]; ?></td>

<td><?php echo $row["dzimums"]; ?></td>

<td>

<a href="edit.php?id=<?php echo $row["id"]; ?>">
Rediģēt
</a>

|

<a href="delete.php?id=<?php echo $row["id"]; ?>">
Dzēst
</a>

</td>

</tr>

<?php } ?>

</table>