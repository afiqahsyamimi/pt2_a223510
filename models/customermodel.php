<?php

class CustomerModel {

    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // READ ALL
    public function readAll() {

        $sql = "SELECT * FROM tbl_customers_a223510
                ORDER BY fld_customer_num ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // CREATE
    public function create($data) {

        $sql = "INSERT INTO tbl_customers_a223510
                (
                    fld_customer_num,
                    fld_customer_name,
                    fld_customer_gender,
                    fld_customer_phone,
                    fld_customer_register_date
                )
                VALUES
                (
                    :customer_num,
                    :customer_name,
                    :customer_gender,
                    :customer_phone,
                    :customer_register_date
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':customer_num', $data['customer_num']);
        $stmt->bindValue(':customer_name', $data['customer_name']);
        $stmt->bindValue(':customer_gender', $data['customer_gender']);
        $stmt->bindValue(':customer_phone', $data['customer_phone']);
        $stmt->bindValue(':customer_register_date', $data['customer_register_date']);

        return $stmt->execute();
    }

    // READ BY ID
    public function readById($id) {

        $sql = "SELECT * FROM tbl_customers_a223510
                WHERE fld_customer_num = :customer_num";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':customer_num', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE
    public function update($data) {

        $sql = "UPDATE tbl_customers_a223510
                SET
                    fld_customer_num = :new_customer_num,
                    fld_customer_name = :customer_name,
                    fld_customer_gender = :customer_gender,
                    fld_customer_phone = :customer_phone,
                    fld_customer_register_date = :customer_register_date
                WHERE fld_customer_num = :original_customer_num";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':original_customer_num', $data['original_customer_num']);
        $stmt->bindValue(':new_customer_num', $data['customer_num']);
        $stmt->bindValue(':customer_name', $data['customer_name']);
        $stmt->bindValue(':customer_gender', $data['customer_gender']);
        $stmt->bindValue(':customer_phone', $data['customer_phone']);
        $stmt->bindValue(':customer_register_date', $data['customer_register_date']);

        return $stmt->execute();
    }

    // DELETE
    public function delete($id) {

        $sql = "DELETE FROM tbl_customers_a223510
                WHERE fld_customer_num = :customer_num";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':customer_num', $id);

        return $stmt->execute();
    }
}

?>