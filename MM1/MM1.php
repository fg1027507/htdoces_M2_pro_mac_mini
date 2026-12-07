<?php
    $numberofCables = 0;
    $priceperCable = 4.17;
    $order = 0;
    $shipping = 0;
    
    function shippingPrice ($order, $priceperCable) {
        if ($order <= 75) {
            $shipping = 'free';
        } elseif ($order >= 30 and $order > 75) {
            $shipping = 4.99;
        } else {
            $shipping = 6.99;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Mastery 1</title>
</head>
<body>
    <form action="number" name="cables">How many cables would you like</form>
    <span>Price per cable: $4.17</span>
    <span <?php echo "Total Price: $" . $order; ?>></span>
    <span <?php echo "Price with shipping: $" . $shipping; ?>></span>

</body>
</html>