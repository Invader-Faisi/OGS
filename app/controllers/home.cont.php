<?php

class Home extends OGS
{
    public function __construct()
    {
        $this->helper("link");
        $this->main = $this->model('main');
    }

    public function index($page = 1)
    {
        $data = $this->main->index($page);
        $pages = $this->main->pages();
        $this->view("index", $data, $pages);
    }
}
