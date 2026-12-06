<?php
// Controller: handles requests, validates input and prepares view data.

class ShopController
{
    private InventoryDB $inventory_db;

    public function __construct(InventoryDB $inventoryDB)
    {
        $this->inventory_db = $inventoryDB;
    }

    public function handleRequest()
    {
        return [
            'title' => 'PunkéMart - Shop',
            'heading' => 'Shop',
            'items' => $this->inventory_db->getAllItems()
        ];
    }
}