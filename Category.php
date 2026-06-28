<?php
class Category
{
    private $name;
    private $list_products;

    public function __construct($name, $list_products = [])
    {
        $this->name = $name;
        $this->list_products = $list_products;
    }

    public function getCategoryName()
    {
        return $this->name;
    }

    public function getCategoryProducts()
    {
        return is_array($this->list_products) ? $this->list_products : [];
    }

    public function addProduct($product_name, $price)
    {
        $this->list_products[$product_name] = $price;
    }

    public function removeProduct($product_name)
    {
        unset($this->list_products[$product_name]);
    }

    public static function findCategoryByName($categories, $name)
    {
        foreach ($categories as $category) {
            if ($category->getCategoryName() === $name) {
                return $category;
            }
        }
        return null;
    }
}
?>