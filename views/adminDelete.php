<form method="post" style="display:inline; padding:0; border:0; box-shadow:none; background:none;"
      onsubmit="return confirm('Delete this permanently?');">
    <input type="hidden" name="token" value="<?php echo $_SESSION["token"]; ?>">
    <button type="submit" name="delete" value="<?php echo (int)$row["id"]; ?>" style="background-color:#b00020;">Delete</button>
</form>
