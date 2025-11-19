<?php
session_start();


if (!isset($_SESSION['orders'])) {
    $_SESSION['orders'] = [];
}

if (isset($_POST['submit'])) {
    $_SESSION['orders'] = $_POST['orders'] ?? []; // Store selected orders
}

$orders_html = '';
if (!empty($_SESSION['orders'])) {
    $orders_html = '<ul>';
    foreach ($_SESSION['orders'] as $order) {
        $orders_html .= '<li>' . htmlspecialchars($order) . '</li>';
    }
    $orders_html .= '</ul>';
} else {
    $orders_html = '<p>No orders selected.</p>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Restaurant Orders</title>

<style>
    body{
        align-items: center;
        padding: 30px;
        justify-items: center;
        font-size: 18px;
        color: black;
        
    }

    h1, h2 {
        font-size: 24px;
    }
    table {
    margin: 0 auto;
    font-size: 20px;
    border-collapse: collapse;
    }

    td {
    padding: 10px;
    justify-items: center;
    margin: 0 auto;
    
    }

    td, button {
    padding: 20px;
    justify-items: center;
    margin: 0 auto;
    align-items: center;
    }



    ul {

    font-size: 20px;
    }

    button {
        font-size: 15px;
        align-items: center;

    }

    </style>
</head>
<body>
    <h1>Place Your Order</h1>
    
    <table border="1">
        <tr>
            <td colspan="1">Select your items:</td>
        </tr>
        <form method="post">
            <tr>
                <td><label><input type="checkbox" name="orders[]" value="pizza" <?php echo in_array('pizza', $_SESSION['orders']) ? 'checked' : ''; ?>> Pizza</label></td>
                
            </tr>
            <tr>
                <td><label><input type="checkbox" name="orders[]" value="coffee" <?php echo in_array('coffee', $_SESSION['orders']) ? 'checked' : ''; ?>> Coffee</label></td>
                
            </tr>
            <tr>
                <td><label><input type="checkbox" name="orders[]" value="pasta" <?php echo in_array('pasta', $_SESSION['orders']) ? 'checked' : ''; ?>> Pasta</label></td>
                
            </tr>
            <tr>
                <td><button type="submit" name="submit">Submit Order</button></td>
                
            </tr>
        </form>
    </table>
    
    <h2>Your Orders</h2>
    <?php echo $orders_html; ?>
</body>
</html>
