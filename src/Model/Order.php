<?php

class Order
{
    protected Customer $customer;
    protected array $products = [];

    public function __construct(Customer $customer)
    {
        $this->customer = $customer;
    }

    public function addProduct(Product $product): void
    {
        $this->products[] = $product;
    }

    public function getCustomer(): Customer
    {
        return $this->customer;
    }

    public function getTotalPrice(): int
    {
    $total = 0;

    foreach ($this->products as $product) {
        $total += $product->getPrice();
    }

    return $total;
}

    public function getProducts(): array
    {
        return $this->products;
    }
}