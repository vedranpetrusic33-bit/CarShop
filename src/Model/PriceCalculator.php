<?php

namespace CarShop\Model;

class PriceCalculator
{
    private float $taxRate;
    private int $shippingPrice;

    public function __construct(float $taxRate, int $shippingPrice)
    {
        $this->taxRate = $taxRate;
        $this->shippingPrice = $shippingPrice;
    }

    public function calculateSubtotal(Order $order): int
    {
        $subtotal = 0;

        foreach ($order->getProducts() as $product) {
            $subtotal += $product->getPrice();
        }

        return $subtotal;
    }

    public function calculateTaxAmount(Order $order): int
    {
        return (int) round($this->calculateSubtotal($order) * $this->taxRate);
    }

    public function calculateShippingCost(): int
    {
        return $this->shippingPrice;
    }

    public function calculateGrandTotal(Order $order): int
    {
        return $this->calculateSubtotal($order)
            + $this->calculateTaxAmount($order)
            + $this->calculateShippingCost();
    }
}
