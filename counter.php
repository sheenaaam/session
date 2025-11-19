<?php
session_start();

if (isset($_POST['reset'])) {
    $_SESSION['views'] = 0;
    header("Location: counter.php");
    exit();
}


if (!isset($_SESSION['views'])) {
    $_SESSION['views'] = 0;
}


$_SESSION['views']++;
?>
<!DOCTYPE html>
<html>
    <head> 
        <style>
            body {
                margin: 200px;
                justify-items: center;
                align-items: center;
            }

            button{
                background-color: green;
                color: white;
            }
            </style>
</head>
<body>
<h2>Page Visit Counter</h2>

<p>You have visited this page: <strong><?php echo $_SESSION['views']; ?></strong> times.</p>

<form method="post">
    <button type="submit" name="reset">Reset Counter</button>
</form>
</body>
</html>
