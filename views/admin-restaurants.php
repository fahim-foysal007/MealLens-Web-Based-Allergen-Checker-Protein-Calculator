<?php require __DIR__ . "/adminHeader.php"; ?>
        <h1>Restaurants</h1>
        <a class="button" href="admin-restaurant-form.php">+ Add Restaurant</a>
        <div class="table-wrap">
            <table>
                <tr><th>Name</th><th>Location</th><th>Contact</th><th>Status</th><th>Foods</th><th>Actions</th></tr>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["location"]); ?></td>
                    <td><?php echo htmlspecialchars($row["contact"]); ?></td>
                    <td><?php echo htmlspecialchars(ucfirst($row["status"])); ?></td>
                    <td><?php echo (int)$row["food_count"]; ?></td>
                    <td>
                        <a class="button" href="admin-restaurant-form.php?id=<?php echo (int)$row["id"]; ?>">Edit</a>
                        <?php require __DIR__ . "/adminDelete.php"; ?>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
<?php require __DIR__ . "/adminFooter.php"; ?>
