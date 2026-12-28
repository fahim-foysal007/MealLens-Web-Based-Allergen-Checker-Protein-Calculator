<?php require __DIR__ . "/adminHeader.php"; ?>
        <h1><?php echo $id == 0 ? "Add" : "Edit"; ?> Restaurant</h1>
        <form method="post">
            <input type="hidden" name="token" value="<?php echo $_SESSION["token"]; ?>">

            <?php foreach (array("name" => "Name", "location" => "Location", "contact" => "Contact Number") as $field => $label) { ?>
            <label for="<?php echo $field; ?>"><?php echo $label; ?>:</label>
            <input type="text" id="<?php echo $field; ?>" name="<?php echo $field; ?>" value="<?php echo htmlspecialchars($data[$field] ?? ""); ?>">
            <?php } ?>

            <label for="status">Status:</label>
            <select id="status" name="status">
                <option value="active">Active (visible on the site)</option>
                <option value="inactive" <?php if ($data["status"] == "inactive") { echo "selected"; } ?>>Inactive (hidden)</option>
            </select>

            <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <button type="submit">Save</button>
            <a class="button secondary" href="admin-restaurants.php">Cancel</a>
        </form>
<?php require __DIR__ . "/adminFooter.php"; ?>
