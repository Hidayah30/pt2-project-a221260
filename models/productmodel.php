<?php

class ProductModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function readAll() {
        $sql = "SELECT * FROM tbl_products_a221260 ORDER BY fld_product_num ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readById($id) {
        $sql = "SELECT * FROM tbl_products_a221260 WHERE fld_product_num = :product_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':product_num', $id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO tbl_products_a221260
                (fld_product_num, fld_product_name, fld_product_price,
                fld_product_brand, fld_product_condition, fld_product_year,
                fld_product_quantity, fld_product_image)
                VALUES
                (:product_num, :product_name, :product_price,
                :product_brand, :product_condition, :product_year,
                :product_quantity, :product_image)";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':product_num',       $data['product_num'],       PDO::PARAM_STR);
        $stmt->bindValue(':product_name',      $data['product_name'],      PDO::PARAM_STR);
        $stmt->bindValue(':product_price',     $data['product_price']);
        $stmt->bindValue(':product_brand',     $data['product_brand'],     PDO::PARAM_STR);
        $stmt->bindValue(':product_condition', $data['product_condition'], PDO::PARAM_STR);
        $stmt->bindValue(':product_year',      $data['product_year'],      PDO::PARAM_INT);
        $stmt->bindValue(':product_quantity',  $data['product_quantity'],  PDO::PARAM_INT);
        $stmt->bindValue(':product_image',     $data['product_image'] ?? '', PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function update($data) {
        $sql = "UPDATE tbl_products_a221260
                SET fld_product_num = :new_product_num,
                    fld_product_name = :product_name,
                    fld_product_price = :product_price,
                    fld_product_brand = :product_brand,
                    fld_product_condition = :product_condition,
                    fld_product_year = :product_year,
                    fld_product_quantity = :product_quantity,
                    fld_product_image = :product_image
                WHERE fld_product_num = :original_product_num";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':original_product_num', $data['original_product_num'], PDO::PARAM_STR);
        $stmt->bindValue(':new_product_num',      $data['product_num'],          PDO::PARAM_STR);
        $stmt->bindValue(':product_name',         $data['product_name'],         PDO::PARAM_STR);
        $stmt->bindValue(':product_price',        $data['product_price']);
        $stmt->bindValue(':product_brand',        $data['product_brand'],        PDO::PARAM_STR);
        $stmt->bindValue(':product_condition',    $data['product_condition'],    PDO::PARAM_STR);
        $stmt->bindValue(':product_year',         $data['product_year'],         PDO::PARAM_INT);
        $stmt->bindValue(':product_quantity',     $data['product_quantity'],     PDO::PARAM_INT);
        $stmt->bindValue(':product_image',        $data['product_image'] ?? '', PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM tbl_products_a221260 WHERE fld_product_num = :product_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':product_num', $id, PDO::PARAM_STR);
        return $stmt->execute();
    }
}

?>