<?php
session_start();
if (!isset($_SESSION['categories'])) {
    $_SESSION['categories'] = [];
}
$categories = &$_SESSION['categories'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_category'])) {
        $category_name = trim($_POST['category_name']);
        if ($category_name !== '') {
            $existing = Category::findCategoryByName($categories, $category_name);
            if (!$existing) {
                $categories[] = new Category($category_name);
            }
        }
    }
    if (isset($_POST['add_product'])) {
        $category_name = isset($_POST['category_select']) ? trim($_POST['category_select']) : '';
        $product_name = trim($_POST['product_name']);
        $product_price = trim($_POST['product_price']);

        if ($category_name !== '' && $product_name !== '' && is_numeric($product_price)) {
            $category = Category::findCategoryByName($categories, $category_name);
            if ($category) {
                $category->addProduct($product_name, (float)$product_price);
            }
        }
    }
    if (isset($_POST['delete_category'])) {
        $category_name = trim($_POST['category_name_delete']);
        foreach ($categories as $index => $category) {
            if ($category->getCategoryName() === $category_name) {
                unset($categories[$index]);
                break;
            }
        }
    }
    if (isset($_POST['delete_product'])) {
        $category_name = isset($_POST['category_select']) ? trim($_POST['category_select']) : '';
        $product_name = trim($_POST['product_name_delete']);
        $category = Category::findCategoryByName($categories, $category_name);
        if ($category && $product_name !== '') {
            $category->removeProduct($product_name);
        }
    }

    $_SESSION['categories'] = $categories;
}
?>