<?php
//using Associative array for products

$products = array(

    "Apple" => ["price" => 300, "quantity" => 10],
    "Orange" => ["price" => 200, "quantity" => 5],
    "Grapes" => ["price" => 900, "quantity" => 5],
    "Mango" => ["price" => 100, "quantity" => 8],
    "kwek-kwek" => ["price" => 100, "quantity" => 0]
);



//==============================///
$cart = [];


$item = "Mango";
$item2 = "Apple";

$cart[$item] = $products[$item];
$cart[$item2] = $products[$item2];

$mark = $cart[$item]['quantity'];
echo "<br>";
print_r($cart);
echo "<br>";
foreach ($cart as $item => $details) {
    $mark = $details['quantity'];
    if ($mark > 0) {
        echo "Available pa ito $mark";
        echo "<br>";
    } else {
        echo "Hindi na ito Available";
    }
}

$currentvalue = 0;

foreach ($cart as $item => $details) {
    $mark = $details['price'];
    $currentvalue = $currentvalue + $mark;
}

echo $currentvalue;

// array_push($cart, $products["Apple"]['price']);
// array_push($cart, $products["Mango"]['price']);


// $order1 =$cart["Mango"]["price"];
// echo $order1;
// $order2 =$cart["Apple"]["price"];
// echo $order2;

// $item1 = $cart[0];
// $item2 = $cart[1];

// $calcSum = $order1 + $order2;
// echo $calcSum;
// echo "<br>";




// for($i = 0; $i < count($cart); $i++){
//     $currentvalue = $currentvalue + $cart[$i];

// }
// echo $currentvalue;


?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <nav class="navbar bg-warning">
            <div class="container-fluid">
                <a class="navbar-brand color-">Shopee</a>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-outline-dark" type="submit">Search</button>
                </form>
            </div>
        </nav>
    </header>
    <main>
        <div class="table-conatiner p-5">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Product</th>
                        <th scope="col">Price</th>
                        <th scope="col">Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($products as $fruitname => $details) {
                        echo "<tr>";
                        echo "<td>$fruitname</td>";
                        foreach ($details as $detailkey => $values) {

                            echo "<td>$values</td>";
                        }
                        echo "<tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div>Carts


        </div>
    </main>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
</script>

</html>