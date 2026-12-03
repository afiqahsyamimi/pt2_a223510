<?php

class StaffModel {

    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // READ ALL
    public function readAll() {

        $sql = "SELECT * FROM tbl_staffs_a223510
                ORDER BY fld_staff_num ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // CREATE
    public function create($data) {

        $sql = "INSERT INTO tbl_staffs_a223510
                (
                    fld_staff_num,
                    fld_staff_name,
                    fld_staff_phone,
                    fld_staff_email
                )
                VALUES
                (
                    :staff_num,
                    :staff_name,
                    :staff_phone,
                    :staff_email
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':staff_num', $data['staff_num']);
        $stmt->bindValue(':staff_name', $data['staff_name']);
        $stmt->bindValue(':staff_phone', $data['staff_phone']);
        $stmt->bindValue(':staff_email', $data['staff_email']);

        return $stmt->execute();
    }

    // READ BY ID
    public function readById($id) {

        $sql = "SELECT * FROM tbl_staffs_a223510
                WHERE fld_staff_num = :staff_num";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE
    public function update($data) {

        $sql = "UPDATE tbl_staffs_a223510
                SET
                    fld_staff_num = :new_staff_num,
                    fld_staff_name = :staff_name,
                    fld_staff_phone = :staff_phone,
                    fld_staff_email = :staff_email
                WHERE fld_staff_num = :original_staff_num";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':original_staff_num', $data['original_staff_num']);
        $stmt->bindValue(':new_staff_num', $data['staff_num']);
        $stmt->bindValue(':staff_name', $data['staff_name']);
        $stmt->bindValue(':staff_phone', $data['staff_phone']);
        $stmt->bindValue(':staff_email', $data['staff_email']);

        return $stmt->execute();
    }

    // DELETE
    public function delete($id) {

        $sql = "DELETE FROM tbl_staffs_a223510
                WHERE fld_staff_num = :staff_num";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $id);

        return $stmt->execute();
    }
}

?>