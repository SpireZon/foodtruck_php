<?php
namespace App\Entity;

class Product {
    public ?int $id;
    public string $name;
    public float $price;
    public string $category;
    public ?string $description;

    public function __construct(string $name, float $price, string $category, ?string $description) {
        $this->id = rand(1, 1000);
        $this->name = $name;
        $this->price = $price;
        $this->category = $category;
        $this->description = $description;
    }
}