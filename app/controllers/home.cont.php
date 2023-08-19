<?php

class Home extends OGS
{
    public function __construct()
    {
        $this->helper("link");
    }

    public function index()
    {
        $this->view("index");
    }
}
