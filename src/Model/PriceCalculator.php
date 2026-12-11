<?php

class PriceCalculator
{
    public function calculateTotal(Order $order): int
    {
        $total = 0;

        foreach ($order->getProducts() as $product) {
            $total += $product->getPrice();
        }

        return $total;
    }
}