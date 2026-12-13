<?php

use CarShop\Model\Address;
use CarShop\Model\Customer;
use CarShop\Model\Product;
use CarShop\Model\Order;
use CarShop\Model\PriceCalculator;

require_once 'src/Model/Address.php';
require_once 'src/Model/Customer.php';
require_once 'src/Model/Product.php';
require_once 'src/Model/Order.php';
require_once 'src/Model/PriceCalculator.php';

$address = new Address(
    'Zagreb',
    'Croatia',
    'Ilica 10',
    '10000'
);

$customer = new Customer(
    'Vedran',
    'Petrušić',
    'vedran.petrusic@gmail.com',
    '0916202483',
    $address
);

$product1 = new Product(
    'BMW',
    'M3',
    5000000,
    2022,
    'Black',
    30000
);

$product2 = new Product(
    'Audi',
    'A4',
    3000000,
    2021,
    'White',
    45000
);

$product3 = new Product(
    'Mercedes',
    'C-Class',
    4000000,
    2023,
    'Blue',
    20000
);

$order = new Order($customer);

$order->addProduct($product1);
$order->addProduct($product2);
$order->addProduct($product3);

    //var_dump($order);

$calculator = new PriceCalculator(0.25, 1500);

$total = $calculator->calculateGrandTotal($order);

echo "Order total: " . number_format($total / 100, 2) . " EUR";
