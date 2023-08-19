<?php

class Main extends Database
{

    public function index()
    {
        try {
            $sql = "SELECT * FROM products";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll();

            if ($result) {
                return $result;
            } else {
                return $result = array('error' => 'No product Found!!!');
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }
}
