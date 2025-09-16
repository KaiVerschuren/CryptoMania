<?php
include 'db.php';
function handleSignup()
{
    $conn = dbConnect();

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if username or email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE name = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['error'] = "Username or email already exists.";
        header("Location: signup.php");
        exit();
    }

    // Optional: check password length/strength
    if (strlen($password) < 8) {
        $_SESSION['error'] = "Password must be at least 8 characters.";
        header("Location: signup.php");
        exit();
    }

    // Hash password
    $hashedPassword = handleHashing($password);

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashedPassword);
    $stmt->execute();

    $_SESSION['success'] = "Signup successful! You can now log in.";
    header("Location: login.php");
    exit();
}

function handleLogin()
{
    if (handleLoginCheck()) {
        $_SESSION['error'] = "You are already logged in.";
        header("Location: index.php");
        exit();
    }

    $conn = dbConnect();

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Get user by email
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        $_SESSION['error'] = "Email or password is incorrect.";
        header("Location: login.php");
        exit();
    }

    $stmt->bind_result($id, $username, $hashedPassword);
    $stmt->fetch();

    // Check password
    if (password_verify($password, $hashedPassword)) {
        $_SESSION['user_id'] = $id;
        $_SESSION['username'] = $username;
        $_SESSION['logged_in'] = true;
        $_SESSION['success'] = "Logged in successfully!";
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['error'] = "Email or password is incorrect.";
        header("Location: login.php");
        exit();
    }
}


function handleHashing($password)
{
    return password_hash($password, PASSWORD_BCRYPT);
}

function handleLogout()
{
    unset($_SESSION['user_id']);
    unset($_SESSION['username']);
    unset($_SESSION['logged_in']);

    // var_dump($_SESSION);
    header("Location: index.php");
    exit();
}

function handleLoginCheck()
{
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
        return true;
    }
    return false;
}

function handleAddToWallet($coinId, $rank, $coin, $short, $price, $marketCap)
{
    session_start(); // make sure session is started
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['error'] = "You must be logged in to add to wallet.";
        header("Location: wallet.php");
        exit();
    }

    $userId = $_SESSION['user_id'];
    $timeUnix = time();
    $conn = dbConnect();

    $stmt = $conn->prepare("INSERT INTO wallets (userId, coinId, coinRank, coinName, coinShort, coinPrice, coinMarketCap, timeUnix) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "issssssi",
        $userId,   // int
        $coinId,   // string
        $rank,     // string
        $coin,     // string
        $short,    // string
        $price,    // string
        $marketCap, // string
        $timeUnix  // int
    );

    $stmt->execute();
    $stmt->close();
    $conn->close();

    $_SESSION['success'] = "Added to wallet successfully!";
    header("Location: ../pages/wallet.php");
    exit();
}

function handleGetWallet()
{
    session_start();
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['error'] = "You must be logged in to get wallet.";
        header("Location: ../index.php");
        exit();
    }

    $conn = dbConnect();
    $userId = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT * FROM wallets WHERE userId = ? ORDER BY  timeUnix DESC");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    $wallets = $result->fetch_all(MYSQLI_ASSOC); // fetch as array
    return $wallets;
}

function handleGetSingleCoin($coinId)
{
    $conn = dbConnect();

    $stmt = $conn->prepare("SELECT * FROM wallets WHERE id = ?");
    $stmt->bind_param("s", $coinId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        return null;
    }

    $coin = $result->fetch_assoc();
    return $coin;
}
