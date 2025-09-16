<?php

include '../includes/layout.php';
top('Homepage');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include '../includes/handling.php';
    handleLogin();
}
?>

<main>
    <div class="hero bg-base-200 min-h-screen">
        <div class="hero-content flex-col lg:flex-row-reverse">
            <div class="text-center lg:text-left">
                <h1 class="text-5xl font-bold">
                    <?php
                    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
                        ?>
                        Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!
                        <?php
                    } else {
                        ?>
                        Login now!
                        <?php
                    }
                    ?>

                </h1>
                <p class="py-6">
                    Nowadays there are a lot digital coins on the market, approximately 23000 digital coins. CryptoMania
                    is a web based application that provides various data about these coins, such as their price, market
                    cap, trade volume over last 24 hours, chart with history information.
                </p>
            </div>
            <div class="card bg-base-100 w-full max-w-sm shrink-0 shadow-2xl">
                <div class="card-body">
                    <form class="fieldset" action="" method="POST">
                        <label class="label">Email</label>
                        <input type="email" class="input" placeholder="Email" name="email" />
                        <label class="label">Password</label>
                        <input type="password" class="input" placeholder="Password" name="password" />
                        <input type="submit" class="btn btn-secondary btn-outline mt-4  <?php echo isset($_SESSION['logged_in']) && $_SESSION['logged_in'] ? "btn-disabled" : ''; ?>" value="Login"/>
                    </form>

                    <div class="mt-[-0.5rem]">
                        <a href="signup.php" class="link link-hover text-xs">
                            Or create an account
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
bottom();
