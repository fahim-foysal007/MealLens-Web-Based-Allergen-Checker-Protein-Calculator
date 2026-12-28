<?php require __DIR__ . "/adminHeader.php"; ?>
        <h1><?php echo $id == 0 ? "Add" : "Edit"; ?> Food</h1>
        <form method="post">
            <input type="hidden" name="token" value="<?php echo $_SESSION["token"]; ?>">

            <label for="restaurant_id">Restaurant:</label>
            <select id="restaurant_id" name="restaurant_id">
                <option value="">Choose one</option>
                <?php foreach ($restaurants as $key => $label) { ?>
                <option value="<?php echo (int)$key; ?>" <?php if ($data["restaurant_id"] == $key) { echo "selected"; } ?>><?php echo htmlspecialchars($label); ?></option>
                <?php } ?>
            </select>

            <label for="name">Food Name:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($data["name"] ?? ""); ?>">

            <label for="category">Category:</label>
            <select id="category" name="category">
                <option value="">Choose one</option>
                <?php foreach (Options::$categories as $key => $label) { ?>
                <option value="<?php echo $key; ?>" <?php if ($data["category"] == $key) { echo "selected"; } ?>><?php echo $label; ?></option>
                <?php } ?>
            </select>

            <div class="two-col">
                <div>
                    <label for="price">Price (Tk):</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($data["price"] ?? ""); ?>">
                </div>
                <div>
                    <label for="protein">Protein per serving (g):</label>
                    <input type="number" id="protein" name="protein" step="0.1" min="0" value="<?php echo htmlspecialchars($data["protein"] ?? ""); ?>">
                </div>
            </div>

            <label for="description">Description:</label>
            <input type="text" id="description" name="description" value="<?php echo htmlspecialchars($data["description"] ?? ""); ?>">

            <label for="ingredients">Ingredients (separate with commas):</label>
            <input type="text" id="ingredients" name="ingredients" value="<?php echo htmlspecialchars($data["ingredients"] ?? ""); ?>">
            <p class="help">Leave empty if unknown. The site will show "Unknown", never "Safe".</p>

            <?php
            $groups = array(
                "allergens"   => array("Contains allergens", Options::$allergies),
                "may_contain" => array("May contain (cross-contact)", Options::$allergies),
                "tags"        => array("Dietary tags", array_combine(Options::$dietTags, array_map("ucfirst", Options::$dietTags)))
            );

            foreach ($groups as $field => $group) {
                $selected = Options::toList($data[$field] ?? "");
            ?>
            <fieldset>
                <legend><?php echo $group[0]; ?></legend>
                <?php foreach ($group[1] as $key => $label) { ?>
                <label class="inline"><input type="checkbox" name="<?php echo $field; ?>[]" value="<?php echo $key; ?>" <?php if (in_array($key, $selected)) { echo "checked"; } ?>><?php echo $label; ?></label>
                <?php } ?>
            </fieldset>
            <?php } ?>

            <label for="source">Data Source:</label>
            <input type="text" id="source" name="source" value="<?php echo htmlspecialchars($data["source"] ?? ""); ?>">

            <label class="inline"><input type="checkbox" name="available" <?php if ($data["available"] == 1) { echo "checked"; } ?>>Available</label>

            <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <button type="submit">Save</button>
            <a class="button secondary" href="admin-foods.php">Cancel</a>
        </form>
<?php require __DIR__ . "/adminFooter.php"; ?>
