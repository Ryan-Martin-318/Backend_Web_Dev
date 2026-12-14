<?php function getNavbar(string $heading) { ?>
    <nav class="navbar sticky-top bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php"><?php printSafe($heading) ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Navagations</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">

                        <li>
                            <a style="margin-bottom: 2%;" class="dropdown-item" href="index.php">Home</a>
                        </li>

                        <li>
                            <a style="margin-bottom: 2%;" class="dropdown-item" href="register.php">Registration</a>
                        </li>

                        <?php if(checkLogin()) { ?>

                            <li>
                                <a style="margin-bottom: 2%;" class="dropdown-item" href="admin.php">Administration</a>
                            </li>

                            <li>
                                <a style="margin-bottom: 2%;" class="dropdown-item" href="event.php">Create Event</a>
                            </li>

                            <li>
                                <a style="margin-bottom: 2%;" class="dropdown-item" href="logout.php">Logout</a>
                            </li>
                            
                        <?php } else { ?>

                            <li>
                                <a style="margin-bottom: 2%;" class="dropdown-item" href="login.php">Login</a>
                            </li>

                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
<?php } ?>