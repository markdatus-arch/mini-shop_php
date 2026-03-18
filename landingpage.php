<?php
//using Associative array for products

$products = array(

    ["id" => 01, "productName" => "T-Shirt", "price" => 200, "stock" => 10],
    ["id" => 02, "productName" => "Polo", "price" => 300, "stock" => 10],
    ["id" => 03, "productName" => "Longsleeve", "price" => 600, "stock" => 10],
    ["id" => 04, "productName" => "Pants", "price" => 900, "stock" => 10],
    ["id" => 05, "productName" => "Cap", "price" => 200, "stock" => 10],
    ["id" => 06, "productName" => "Slippers", "price" => 90, "stock" => 10],

);



//==============================///

$cart = [];


$cart[] = $products[0]; // sa sa unahang part ang mag dedecide kung anong keysiya kung wala automatic 1-pataas 
$cart[] = $products[0];
$cart[] = $products[1];
$cart[] = $products[3];


$currentvalue = 0;
// // $count = count($cart);
// echo "<br>";
// // var_dump($cart);
// echo "<br>";
// echo "<br>";
$quantity = array_column($cart, 'id');

$quantityarray = [];

foreach ($quantity as $id) {
    if (isset($quantityarray[$id])) { // ← dito na dapat
        $quantityarray[$id]++;
    } else {
        $quantityarray[$id] = 1;
    }
}

// print_r($quantityarray);  ///quantity
// echo "<br>";


$price = array_column($cart, 'price');

$price_count = array_count_values($price);

// echo "<br>";

//sum ng dobleng values
$pricearray = [];
foreach ($price_count as $value => $count) {
    for ($i = 0; $i < $count; $i++) {
        $pricearray[] = $value * $count;
    }
}


$orig_price = array_unique($pricearray);
// var_dump($orig_price);   //prices
// echo "<br>";
// echo "<br>";




////getting the product name
$orig_orders = [];
$orig_price = [];

foreach ($cart as $item) {
    $id = $item['id'];
    if (!isset($orig_orders[$id])) {
        $orig_orders[$id] = $item['productName'];
        $orig_price[$id] = $item['price'];
    }
}


//===========================================

$orderSummary = [$orig_orders, $orig_price, $quantityarray];
$orders = array_values($orderSummary);
// print_r($orderSummary);


$orderSummary = [];
foreach ($quantityarray as $id => $qty) {
    $orderSummary[] = [
        'id' => $id,
        'productName' => $orig_orders[$id],
        'quantity' => $qty,
        'totalPrice' => $orig_price[$id],
    ];
}


// foreach ($cart as $items => $details) {
//     $productname = $details['productName'];
//     $price = $details['price'];

//     $currentvalue = $currentvalue + $price;


//     echo $productname;
//     echo "<br>";

//     echo $price;
//     echo "<br>";
// }


// echo '<td>' . "<b>$currentvalue</b>" . '</td>';
// echo "<br>";
// echo $currentvalue;


// foreach ($cart as $orders => $id) {
//     foreach ($id as $details => $values) {
//         echo $values;
//         echo "<br>";
//     }
// }





// $item = "Orange";
// $item2 = "Mango";
// $item3 = "Orange";

// $cart[$item] = $products[$item];
// $cart[$item2] = $products[$item2];
// $cart[$item3] = $products[$item3];

// $mark = $cart[$item]['quantity'];
// print_r($cart);


// $quantity = array_column($cart, "quantity");
// echo "<br>";
// print_r($cart);



// foreach ($cart as $item => $details) {
//     $product_total = $details['quantity'];
//     echo $product_total;
//     echo "<br>";
// }
// foreach ($cart as $item => $details) {
//     $mark = $details['quantity'];
//     echo $mark;
//     if ($mark > 0) {
//         echo "Available pa ito $mark";
//         echo "<br>";
//     } else {
//         echo "Hindi na ito Available";
//         echo "<br>";
//     }
// }


//finding or searching for specific values


// function CreateReceipt(){

// }



// array_push($cart, $products["Apple"]['price']);
// array_push($cart, $products["Mango"]['price']);

// print_r($cart);
// $order1 = $cart["Mango"]["price"];
// echo $order1;
// $order2 = $cart["Apple"]["price"];
// echo $order2;

// $item1 = $cart[0];
// $item2 = $cart[1];

// $calcSum = $order1 + $order2;
// echo $calcSum;
// echo "<br>";




// for ($i = 0; $i < count($cart); $i++) {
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
        <nav class="navbar" style="background-color:#EE4D2D;">
            <div class="container-fluid">
                <a class="navbar-brand text-white">Shopee</a>
                <div class="d-flex align-items-center gap-2 p-2">
                    <button class="btn" data-bs-toggle="modal" data-bs-target="#testModal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart-icon lucide-shopping-cart">
                            <circle cx="8" cy="21" r="1" />
                            <circle cx="19" cy="21" r="1" />
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                        </svg>
                    </button>
                    <form class="d-flex align-items-center gap-1 m-0" role="search">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                        <button class="btn btn-outline-light" type="submit">Search</button>
                    </form>
                </div>
            </div>
        </nav>
    </header>
    <main>
        <div class="cards_container col p-5">
            <div class="row row-cols-1 row-cols-md-2 g-4">
                <?php

                foreach ($products as $items => $id) {
                    $productname  = $id['productName'];
                    $productprice = $id['price'];
                    $productstock = $id['stock'];
                    echo '<div class="col">';
                    echo '<div class="card">';
                    // echo '<img src="' . $details["image"] . '" class="card-img-top" alt="' . $items . '">';
                    echo '<div class="card-body">';
                    echo '<h5 class="card-title">' . $productname . '</h5>';
                    echo '<p class="card-text">Price: $' . $productprice . '</p>';
                    echo '<p class="card-text">Stock: ' .  $productstock . '</p>';
                    echo '</div>'; // card-body
                    echo '</div>'; // card
                    echo '</div>'; // col
                }
                ?>
            </div>
        </div>


        <?php

        echo '<div class="modal fade" id="testModal">';
        echo '<div class="modal-dialog modal-lg modal-dialog-centered">';
        echo '<div class="modal-content p-4">';

        echo '<h2 class="text-center">Welcome to your Cart</h2>';

        echo '<table class="table border border=1">
        <thead>
            <tr>
                <th scope="col"></th>
                <th scope="col">Product</th>
                
                <th scope="col">Quantity</th>
                <th scope="col">Price</th>
                

            </tr>
        </thead>
        <tbody>';



        $currentvalue = 0;






        foreach ($orderSummary as $details) {
            echo '<tr>';
            foreach ($details as $values) {
                echo "<td>$values</td>";
            }
            echo '</tr>';
        }
        // echo '<td>' . "<b>Total</b>" . '</td>';

        // echo '<td>' . "<b>$currentvalue</b>" . '</td>';
        // echo $currentvalue;

        // echo '<table class="table">
        // <thead>
        //     <tr>
        //         <th scope="col">Product</th>
        //         <th scope="col">Price</th>
        //         <th scope="col">Quantity</th>
        //     </tr>
        // </thead>
        // <tbody>';

        // $countoforders = count($cart);
        // foreach ($cart as $fruitname => $details) {
        //     echo '<tr>';
        //     echo '<td>' . $fruitname . '</td>';
        //     foreach ($details as $detailkey => $values) {
        //         echo '<td>' . $values . '</td>';
        //     }
        //     echo '</tr>'; // fixed <tr> to </tr>
        // }

        echo '</tbody>';
        '</table>';

        // $countorder = count($cart);
        echo '<tr>';

        '</tr>';




        '</div>';
        '</div>';
        '</div>';



        ?>



    </main>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</html>