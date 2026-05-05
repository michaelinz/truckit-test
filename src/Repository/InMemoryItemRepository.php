<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Item;

final class InMemoryItemRepository implements ItemRepositoryInterface
{
    /**
     * @return Item[]
     */
    public function findAll(): array
    {
        return [

            new Item('Apple', 'Fruit'),
            new Item('Apricot', 'Fruit'),
            new Item('Avocado', 'Fruit'),
            new Item('Banana', 'Fruit'),
            new Item('Blueberry', 'Fruit'),
            new Item('Cherry', 'Fruit'),
            new Item('Grape', 'Fruit'),
            new Item('Kiwi', 'Fruit'),
            new Item('Mango', 'Fruit'),
            new Item('Orange', 'Fruit'),
            new Item('Peach', 'Fruit'),
            new Item('Pear', 'Fruit'),
            new Item('Strawberry', 'Fruit'),
            new Item('Watermelon', 'Fruit'),

            new Item('Artichoke', 'Vegetable'),
            new Item('Asparagus', 'Vegetable'),
            new Item('Broccoli', 'Vegetable'),
            new Item('Carrot', 'Vegetable'),
            new Item('Celery', 'Vegetable'),
            new Item('Cucumber', 'Vegetable'),
            new Item('Kale', 'Vegetable'),
            new Item('Lettuce', 'Vegetable'),
            new Item('Mushroom', 'Vegetable'),
            new Item('Onion', 'Vegetable'),
            new Item('Pepper', 'Vegetable'),
            new Item('Potato', 'Vegetable'),
            new Item('Spinach', 'Vegetable'),
            new Item('Tomato', 'Vegetable'),
            new Item('Zucchini', 'Vegetable'),
            // Meat
            new Item('Beef', 'Meat'),
            new Item('Chicken', 'Meat'),
            new Item('Duck', 'Meat'),
            new Item('Lamb', 'Meat'),
            new Item('Pork', 'Meat'),
            new Item('Salmon', 'Meat'),
            new Item('Shrimp', 'Meat'),
            new Item('Tuna', 'Meat'),
            new Item('Turkey', 'Meat'),
            new Item('Veal', 'Meat'),
        ];
    }
}
