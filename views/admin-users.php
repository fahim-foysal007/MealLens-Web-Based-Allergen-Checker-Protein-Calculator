<?php require __DIR__ . "/adminHeader.php"; ?>
        <h1>Users</h1>
        <p class="sample-note">Health and allergy profiles are private and are not shown here.</p>
        <div class="table-wrap">
            <table>
                <tr><th>Name</th><th>Email / Phone</th><th>Role</th><th>Actions</th></tr>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["contact"]); ?></td>
                    <td><?php echo htmlspecialchars($row["role"]); ?></td>
                    <td><?php if ($row["role"] != "admin") { require __DIR__ . "/adminDelete.php"; } ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
<?php require __DIR__ . "/adminFooter.php"; ?>
