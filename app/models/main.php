<?php

class Main extends Database
{

    public function index($page)
    {
        try {
            $limit = 8;
            $pages = $this->pages();
            $from = (($page * $limit) - $limit);

            $sql = "SELECT * FROM products LIMIT :start , :limit";
            $stmt = $this->connect()->prepare($sql);
            $stmt->bindValue(':start', $from, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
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

    public function pages()
    {
        try {
            $limit = 8;
            $stmt = $this->connect()->prepare("SELECT * FROM products");
            $stmt->execute();
            $rows = $stmt->rowCount();
            $pages = ceil($rows / $limit);

            if ($pages != 0) {
                return $pages;
            } else {
                return $result = array('error' => 'No product Found!!!');
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }
}
