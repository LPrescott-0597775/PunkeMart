<?php
// Controller: handles requests, validates input and prepares view data.

class HomeController
{
    public function handleRequest()
    {
        return [
            'title' => 'PunkéMart'
        ];
    }
}