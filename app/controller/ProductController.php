<?php

require_once __DIR__ . '/../model/Product.php';

class ProductController
{

    public function index() {
        $product = new Product();
        $products = $product->all();

        $data = compact('products');
        return $data;
    }

    public function store($data) {
        $products = [
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'sku' => $data['sku'],
            'description' => $data['description'],
            'price' => $data['price'],
            'stock' => $data['stock']
        ];

        $data = $product->create($products);

        $dataProducts = compact('data');
        return $dataProducts;
    }
}