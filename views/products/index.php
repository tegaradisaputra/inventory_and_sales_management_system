<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/products" method="post">
        <label for="category_id">Category Id</label>
        <select name="category_id" id="category_id">
            <option value="">Select Category</option>
            <option value="1">Makanan</option>
            <option value="2">Minuman</option>
        </select>

        <label for="name">Name</label>
        <input type="text" name="name" placeholder="Name">

        <label for="sku">SKU</label>
        <input type="text" name="sku" placeholder="SKU">

        <label for="description">Description</label>
        <textarea name="description" id="description" placeholder="Description"></textarea>

        <label for="price">Price</label>
        <input type="number" name="price" placeholder="Price">

        <label for="stock">Stock</label>
        <input type="number" name="stock" placeholder="Stock">

        <button type="submit">Create</button>
    </form>

    <?php foreach ($data['products'] as $item): ?>
        <h2>
            <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
        </h2>
    <?php endforeach; ?>
</body>
</html>