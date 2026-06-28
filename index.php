<?php
include 'Category.php';
include 'get_products.php';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <title>Категории и продукты</title>
</head>
<body>
<h1>Создайте категории, добавляйте и удаляйте продукты</h1>
<h2>Добавить категорию</h2>
<form method="post" action="">
    <input type="text" name="category_name" placeholder="Название категории" required />
    <button type="submit" name="add_category">Добавить</button>
</form>
<h2>Добавить продукт в категорию</h2>
<form method="post" action="">
    <select name="category_select" required>
        <option value="">Выберите категорию</option>
        <?php
        foreach ($categories as $category) {
            echo '<option value="' . htmlspecialchars($category->getCategoryName()) . '">'
                . htmlspecialchars($category->getCategoryName()) . '</option>';
        }
        ?>
    </select>
    <input type="text" name="product_name" placeholder="Название продукта" required />
    <input type="text" name="product_price" placeholder="Цена" required />
    <button type="submit" name="add_product">Добавить продукт</button>
</form>
<h2>Удалить категорию</h2>
<form method="post" action="">
    <select name="category_name_delete" required>
        <option value="">Выберите категорию</option>
        <?php
        foreach ($categories as $category) {
            echo '<option value="' . htmlspecialchars($category->getCategoryName()) . '">'
                . htmlspecialchars($category->getCategoryName()) . '</option>';
        }
        ?>
    </select>
    <button type="submit" name="delete_category">Удалить категорию</button>
</form>
<h2>Удалить продукт из категории</h2>
<form method="post" action="">
    <select name="category_select" required>
        <option value="">Выберите категорию</option>
        <?php
        foreach ($categories as $category) {
            echo '<option value="' . htmlspecialchars($category->getCategoryName()) . '">'
                . htmlspecialchars($category->getCategoryName()) . '</option>';
        }
        ?>
    </select>
    <input type="text" name="product_name_delete" placeholder="Название продукта" required />
    <button type="submit" name="delete_product">Удалить продукт</button>
</form>
<h2>Список категорий и продуктов</h2>
<ul>
    <?php
    foreach ($categories as $category) 
    {
        echo '<li><strong>' . htmlspecialchars($category->getCategoryName()) . '</strong>';
        $products = $category->getCategoryProducts();
        if (is_array($products) && count($products) > 0) {
            echo '<ul>';
            foreach ($products as $product => $price) {
                echo '<li>' . htmlspecialchars($product) . ' — ' . htmlspecialchars($price) . ' руб.</li>';
            }
            echo '</ul>';
        } else {
            echo ' (нет продуктов)';
        }
        echo '</li>';
    }
    ?>
</ul>
</body>
</html>