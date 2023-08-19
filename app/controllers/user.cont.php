<?php

class User extends OGS
{
    public function __construct()
    {
        $this->helper("link");
    }

    public function login()
    {
        $this->view("login");
    }

    public function register()
    {
        $this->view("register");
    }

    public function profile()
    {
        $this->view("user/profile");
    }
}
