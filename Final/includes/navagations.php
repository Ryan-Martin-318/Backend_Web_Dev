<html>
    <?php function getNavbar(string $heading) { ?>
        <nav>
            <h1><?php printSafe($heading) ?></h1>
            <a href="index.php">Home</a>
            <?php if(checkLogin()) { ?>
                <a href="administration.php">Admin</a>
                <a href="logout.php">Logout</a>
            <?php } else { ?>
                <a href="login.php">Login</a>
            <?php } ?>
        </nav>
    <?php } ?>
</html>