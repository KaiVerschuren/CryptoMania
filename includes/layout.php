<?php

function top($pageTitle)
{
    session_start();
?>
    <!DOCTYPE html>
    <html lang="en" data-theme="emerald">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <style type="text/tailwindcss"></style>

        <link rel="stylesheet" href="../assets/css/style.css">

        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet">
        
        <!-- <link href="../assets/css/daisyui.css" rel="stylesheet" type="text/css" /> -->
        <!-- <link href="../assets/css/daisythemes.css" rel="stylesheet" type="text/css" /> -->
        <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
        <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

        <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
        <script src="https://unpkg.com/mustache@latest/mustache.min.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>


        <title><?= $pageTitle ?></title>
    </head>

    <body>
        <div class="navbar bg-base-100 shadow-sm">
            <div class="navbar-start">
                <div class="dropdown">
                    <div tabindex="0" role="button" class="btn btn-ghost">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h8m-8 6h16" />
                        </svg>
                    </div>
                    <ul tabindex="0" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 mt-3 w-52 p-2 shadow">
                        <li><a href="coins.php">Coins</a></li>
                        <li>
                            <a href="wallet.php">Wallet</a>
                        </li>
                        <li><a>Item 3</a></li>
                        <li>
                            <label class="flex cursor-pointer gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="5" />
                                    <path
                                        d="M12 1v2M12 21v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M1 12h2M21 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4" />
                                </svg>
                                <input type="checkbox" value="night" class="toggle theme-controller" />
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                                </svg>
                            </label>
                        </li>
                    </ul>
                </div>
                <a href="index.php" class="btn btn-ghost text-xl">CryptoMania</a>
            </div>
            <div class="navbar-end">
                <?php
                if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
                ?>
                    <a href="logout.php" class="btn btn-primary btn-outline">Logout</a>
                <?php
                } else {
                ?>
                    <a href="login.php" class="btn btn-secondary">Login</a>
                <?php
                }
                ?>
            </div>
        </div>
    <?php
    notification();
}


function bottom()
{
    ?>
        <footer class="footer sm:footer-horizontal footer-center text-base-content p-4">
            <aside>
                <p>Copyright © 2025 - All right reserved by Crypto Mania</p>
            </aside>
        </footer>
    </body>

    <script defer src="../ajax/ajax.js"></script>
    <script defer src="../assets/js/main.js"></script>
    <script defer src="../assets/js/theme.js"></script>
    <script defer src="../assets/js/layout.js"></script>
    <script src="../assets/js/chart.js"></script>

    </html>
    <?php
}

function notification()
{
    if (isset($_SESSION['error'])) {
    ?>
        <!-- toast/noti -->
        <div class="toast toast-top toast-center">
            <div class="alert alert-error">
                <span><?= $_SESSION['error'] ?></span>
            </div>
        </div>
<?php
        unset($_SESSION['error']);
    } else if (isset($_SESSION['success'])) {
        ?>
        <div class="toast toast-top toast-center">
            <div class="alert alert-success">
                <span><?= $_SESSION['success'] ?></span>
            </div>
        </div>
        <?php
        unset($_SESSION['success']);
    } else if (isset($_SESSION['info'])) {
        ?>
        <div class="toast toast-top toast-center">
            <div class="alert alert-info">
                <span><?= $_SESSION['info'] ?></span>
            </div>
        </div>
        <?php
        unset($_SESSION['info']);
    }
}
