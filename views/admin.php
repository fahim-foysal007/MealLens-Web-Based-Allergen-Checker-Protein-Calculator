<?php require __DIR__ . "/adminHeader.php"; ?>
        <h1>Dashboard</h1>
        <p>Signed in as <b><?php echo htmlspecialchars($_SESSION["fullName"]); ?></b>.</p>
        <div class="grid">
            <?php foreach ($counts as $label => $item) { ?>
            <div class="card">
                <h3><?php echo $label; ?></h3>
                <p style="font-size:30px;"><?php echo $item[0]; ?></p>
                <a class="button" href="<?php echo $item[1]; ?>">Manage</a>
            </div>
            <?php } ?>
        </div>
<?php require __DIR__ . "/adminFooter.php"; ?>
