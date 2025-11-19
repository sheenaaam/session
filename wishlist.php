<?php
session_start();

if (!isset($_SESSION["wishlist"]) || !is_array($_SESSION["wishlist"])) {
    $_SESSION["wishlist"] = [];
}


if (isset($_POST["item"]) && $_POST["item"] !== "") {
    $item = ($_POST["item"]);

    if (!in_array($item, $_SESSION["wishlist"])) {
        $_SESSION["wishlist"][] = $item;
    }
}

if (isset($_GET["clear"])) {
    unset($_SESSION["wishlist"]);
    header("Location: wishlist.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
    <head> 

<style> 

body {
    margin: 150px 300px;
    padding: 50px 30px;
    align-items: center;
    justify-items: center;
    border: 1px solid;

}

a{
    display:flex;
    justify-content: center;
    align-items: center;
}

input {
    height: 30px;
    border-radius: 10px;
    border: 1px solid gray;
}

button {
    height: 35px;
    width: 55px;
    border-color: green;
    border: 1px solid gray;
    color: black;
    border-radius:10px;
}




</style>


    </head>
<body>

<h2>Wishlist</h2>

<form method="POST">
    <input type="text" name="item" placeholder="Add item" required>
    <button type="submit">Add</button>
</form>

<h3>Items:</h3>

<?php
if (empty($_SESSION["wishlist"])) {
    echo "<p>No items yet.</p>";
} else {
    foreach ($_SESSION["wishlist"] as $w) {
        echo "<li>$w</li>";
    }
}
?>


<br><a href="?clear">Clear Wishlist</a>

</body>
</html>
