<?php
// Controller: handles requests, validates input and prepares view data.

// TODO (authentication partner): inject LoginDB and verify credentials here.
class LoginController
{
    public function handleRequest()
    {
        return [
            'title' => 'PunkéMart - Login'
        ];
    }
}