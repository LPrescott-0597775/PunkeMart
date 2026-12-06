<?php
// Controller: handles requests, validates input and prepares view data.

class CartController
{
    public function handleRequest()
    {
        return [
            'title' => 'Shopping Cart',
            'heading' => 'Your Shopping Cart'
        ];
    }
}