<?php
require_once 'config/database.php';

class CarOwner {
    private $conn;
    private $table_name = "car_owners";

    public $id;
    public $name;
    public $license_plate;
    public $phone;
    public $password;
    public $face_data;
    public $face_uploaded;
    public $registered_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT id, name, license_plate, phone, face_uploaded, registered_at FROM " . $this->table_name . " ORDER BY registered_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function searchByPlate($license_plate) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE license_plate = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $license_plate);
        $stmt->execute();
        return $stmt;
    }

    public function searchByName($name) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE name = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $name);
        $stmt->execute();
        return $stmt;
    }

    public function login($name, $password) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE name = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $name);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if(password_verify($password, $row['password'])) {
                $this->id = $row['id'];
                $this->name = $row['name'];
                $this->license_plate = $row['license_plate'];
                $this->phone = $row['phone'];
                $this->face_uploaded = $row['face_uploaded'];
                $this->registered_at = $row['registered_at'];
                return true;
            }
        }
        return false;
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->name = $row['name'];
            $this->license_plate = $row['license_plate'];
            $this->phone = $row['phone'];
            $this->face_data = $row['face_data'];
            $this->face_uploaded = $row['face_uploaded'];
            $this->registered_at = $row['registered_at'];
            return true;
        }
        return false;
    }

    public function findByLicensePlate($license_plate) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE license_plate = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $license_plate);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return [
                'success' => true,
                'data' => [
                    'id' => $row['id'],
                    'name' => $row['name'],
                    'license_plate' => $row['license_plate'],
                    'phone' => $row['phone'],
                    'face_uploaded' => $row['face_uploaded'],
                    'registered_at' => $row['registered_at']
                ]
            ];
        }
        return [
            'success' => false,
            'message' => '未找到该车牌的车主信息'
        ];
    }
}
?>
