<?php
require_once 'models/CarOwner.php';

class CarOwnerController {
    private $database;
    private $carOwner;

    public function __construct() {
        $this->database = new Database();
        $this->carOwner = new CarOwner($this->database->getConnection());
    }

    public function showOwnerLogin() {
        include 'views/carowner/login.php';
    }

    public function ownerLogin() {
        if ($_POST) {
            $name = $_POST['name'] ?? '';
            $password = $_POST['password'] ?? '';

            if ($this->carOwner->login($name, $password)) {
                $_SESSION['owner_logged_in'] = true;
                $_SESSION['owner_name'] = $name;
                $_SESSION['owner_data'] = [
                    'id' => $this->carOwner->id,
                    'name' => $this->carOwner->name,
                    'license_plate' => $this->carOwner->license_plate,
                    'phone' => $this->carOwner->phone,
                    'face_uploaded' => $this->carOwner->face_uploaded,
                    'registered_at' => $this->carOwner->registered_at
                ];
                include 'views/carowner/dashboard.php';
            } else {
                $error = __('owner_login_error');
                include 'views/carowner/login.php';
            }
        } else {
            include 'views/carowner/login.php';
        }
    }

    public function ownerSearch() {
        if (!isset($_SESSION['owner_logged_in']) || !$_SESSION['owner_logged_in']) {
            header('Location: index.php?page=owner');
            exit;
        }

        $searchType = $_POST['search_type'] ?? '';
        $searchValue = $_POST['search_value'] ?? '';
        $results = [];

        if ($searchType && $searchValue) {
            if ($searchType === 'plate') {
                $stmt = $this->carOwner->searchByPlate($searchValue);
            } elseif ($searchType === 'name') {
                $stmt = $this->carOwner->searchByName($searchValue);
            }

            if ($stmt && $stmt->rowCount() > 0) {
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        }

        include 'views/carowner/search_results.php';
    }

    public function ownerLogout() {
        unset($_SESSION['owner_logged_in']);
        unset($_SESSION['owner_name']);
        unset($_SESSION['owner_data']);
        header('Location: index.php?page=owner');
        exit;
    }
}
?>
