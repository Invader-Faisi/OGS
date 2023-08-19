<?php

class Home extends OGS
{
    public function __construct()
    {
        $this->helper("link");
        $this->main = $this->model('main');
    }

    public function index()
    {
        $data = $this->main->index();
        $this->view("index", $data);

        // foreach ($data as $row) {
        //     echo $row['name'];
        // }

        // $a = array('error' => 'fadfadfa');
        // echo $a['error'];
    }
}
