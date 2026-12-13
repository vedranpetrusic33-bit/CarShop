# CarShop

CarShop is a PHP project for representing customers, products and orders, and calculating order prices.
Project structure
The project uses the CarShop\Model namespace for its model classes.
- Address – represents a customer's address.
- Customer – represents a customer.
- Product – represents a product and its price.
- Order – stores the customer and the products included in the order.
- PriceCalculator – calculates the financial totals for an order.
- index.php – project entry point and example usage.
Price calculation
PriceCalculator receives an Order through dependency injection. Its constructor also receives the tax rate and shipping price.

The calculator provides methods to calculate:
- Subtotal
- Tax amount
- Shipping cost
- Grand total
Prices are handled in cents to avoid floating-point inaccuracies in monetary calculations.

The tax rate is supplied to the calculator. The rates specified for the project are:
Country	Tax rate
Croatia	25%

Requirements
- PHP
Running the project
From the project directory, run:
php index.php
The entry point demonstrates the order price calculation and prints the total in EUR.
Code style
The project follows the PSR-12 coding standard and uses the CarShop\Model namespace for its model classes.