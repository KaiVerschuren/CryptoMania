<?php

include '../includes/layout.php';
top('My Page Title');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include '../includes/handling.php';
    handleSignup();
}
?>

<main>
    <div class="flex flex-col gap-4 items-center justify-center mt-12">
        <h1 class="text-5xl font-bold mb-12">Sign up</h1>
        <form class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4" method="post" action="">

            <label class="floating-label mt-4">
                <span>Username</span>
                <input type="text" placeholder="Ben" class="input input-md w-full" name="username" required />
            </label>

            <label class="floating-label mt-2">
                <span>Email</span>
                <input type="email" placeholder="mail@domain.com" class="input input-md w-full" name="email" required />
            </label>

            <label class="floating-label mt-2">
                <span>Password</span>
                <input type="password" placeholder="Your password" class="input input-md w-full" name="password"
                    required />
            </label>

            <input type="submit" class="btn btn-secondary btn-outline  mb-4 mt-2 w-full" value="Sign up" />
        </form>
        <div class="mt-[-0.5rem]"><a href="login.php" class="link link-hover text-xs">Or log in</a></div>
    </div>
</main>

<?php
bottom();