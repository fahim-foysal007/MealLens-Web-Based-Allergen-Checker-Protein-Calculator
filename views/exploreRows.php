<?php
if (($searchError ?? "") != "")
{
?>
<tr>
<td colspan="6" class="error"><?php echo htmlspecialchars($searchError); ?></td>
</tr>
<?php
}
else if (count($rows) > 0)
{
    foreach ($rows as $row)
    {
?>
<tr>
<td><img class="thumb" src="<?php echo Options::image("foods", $row["name"]); ?>" alt="" loading="lazy"><?php echo htmlspecialchars($row["name"]); ?></td>
<td><?php echo htmlspecialchars($row["restaurant_name"]); ?></td>
<td><?php echo htmlspecialchars(Options::$categories[$row["category"]] ?? $row["category"]); ?></td>
<td>
<?php foreach (Options::toList($row["tags"]) as $t) { ?>
<span class="tag"><?php echo htmlspecialchars(ucfirst($t)); ?></span>
<?php } ?>
</td>
<td>
<?php
if (!$loggedIn)
{
?>
<span class="badge unknown">Sign in to check</span>
<?php
}
else
{
    $check = $row["check"];
    require __DIR__ . "/verdict.php";

    if ($check["verdict"] != "safe")
    {
?>
<br><small><?php echo htmlspecialchars(implode("; ", $check["reasons"])); ?></small>
<?php
    }
}
?>
</td>
<td><a href="food-details.php?id=<?php echo (int)$row["id"]; ?>">View</a></td>
</tr>
<?php
    }
}
else
{
?>
<tr>
<td colspan="6">
No food found.
</td>
</tr>
<?php
}
?>
