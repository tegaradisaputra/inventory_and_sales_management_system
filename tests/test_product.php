<?php



$productPath = require_once __DIR__ . '/../app/model/Product.php';
$product = new Product();

$data = [
    'category_id' => 1,
    'name' =>"test",
    'sku' =>"SF1002",
    'description' =>"updated description",
    'price' =>100000,
    'stock' =>10
];

// $hasil = $product->update(2, $data);
// var_dump($hasil);

$result = $product->delete(2);
var_dump($result);
