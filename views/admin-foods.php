<?php require __DIR__ . "/adminHeader.php"; ?>
        <h1>Foods</h1>
        <a class="button" href="admin-food-form.php">+ Add Food</a>
        <div class="table-wrap">
            <table>
                <tr><th>Food</th><th>Restaurant</th><th>Price (Tk)</th><th>Protein (g)</th><th>Available</th><th>Actions</th></tr>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["restaurant_name"]); ?></td>
                    <td><?php echo $row["price"] + 0; ?></td>
                    <td><?php echo $row["protein"] + 0; ?></td>
                    <td><?php echo $row["available"] == 1 ? "Yes" : "No"; ?></td>
                    <td>
                        <a class="button" href="admin-food-form.php?id=<?php echo (int)$row["id"]; ?>">Edit</a>
                        <?php require __DIR__ . "/adminDelete.php"; ?>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
<?php require __DIR__ . "/adminFooter.php"; ?>
