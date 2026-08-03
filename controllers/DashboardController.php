<?php
require_once 'models/CarOwner.php';

class DashboardController {
    private $database;
    private $carOwner;

    public function __construct() {
        $this->database = new Database();
        $this->carOwner = new CarOwner($this->database->getConnection());
    }

    public function index() {
        if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
            header('Location: index.php?page=login');
            exit;
        }

        $carOwners = $this->carOwner->getAll();
        include 'views/dashboard/index.php';
    }

    public function update() {
        if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => __('err_unauthorized')]);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => __('err_method_not_allowed')]);
            exit;
        }

        $id = $_POST['id'] ?? '';
        $name = $_POST['name'] ?? '';
        $license_plate = $_POST['license_plate'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $face_uploaded = $_POST['face_uploaded'] ?? '0';

        // 验证数据
        if (empty($id) || empty($name) || empty($license_plate) || empty($phone)) {
            echo json_encode(['success' => false, 'message' => __('err_fill_required')]);
            exit;
        }

        try {
            $database = new Database();
            $conn = $database->getConnection();
            
            // 检查车牌是否已被其他车主使用
            $checkQuery = "SELECT id FROM car_owners WHERE license_plate = ? AND id != ?";
            $checkStmt = $conn->prepare($checkQuery);
            $checkStmt->bindParam(1, $license_plate);
            $checkStmt->bindParam(2, $id);
            $checkStmt->execute();
            
            if ($checkStmt->rowCount() > 0) {
                echo json_encode(['success' => false, 'message' => __('err_plate_taken')]);
                exit;
            }

            // 更新数据
            $updateQuery = "UPDATE car_owners SET name = ?, license_plate = ?, phone = ?, face_uploaded = ? WHERE id = ?";
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->bindParam(1, $name);
            $updateStmt->bindParam(2, $license_plate);
            $updateStmt->bindParam(3, $phone);
            $updateStmt->bindParam(4, $face_uploaded);
            $updateStmt->bindParam(5, $id);
            
            if ($updateStmt->execute()) {
                echo json_encode(['success' => true, 'message' => __('msg_update_ok')]);
            } else {
                echo json_encode(['success' => false, 'message' => __('err_update_failed')]);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => __('err_db', ['message' => $e->getMessage()])]);
        }
    }

    public function delete() {
        if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => __('err_unauthorized')]);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => __('err_method_not_allowed')]);
            exit;
        }

        $id = $_POST['id'] ?? '';

        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => __('err_missing_owner_id')]);
            exit;
        }

        try {
            $database = new Database();
            $conn = $database->getConnection();
            
            // 删除数据
            $deleteQuery = "DELETE FROM car_owners WHERE id = ?";
            $deleteStmt = $conn->prepare($deleteQuery);
            $deleteStmt->bindParam(1, $id);
            
            if ($deleteStmt->execute()) {
                if ($deleteStmt->rowCount() > 0) {
                    echo json_encode(['success' => true, 'message' => __('msg_delete_ok')]);
                } else {
                    echo json_encode(['success' => false, 'message' => __('err_owner_not_found')]);
                }
            } else {
                echo json_encode(['success' => false, 'message' => __('err_delete_failed')]);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => __('err_db', ['message' => $e->getMessage()])]);
        }
    }

    public function removeFace() {
        if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => __('err_unauthorized')]);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => __('err_method_not_allowed')]);
            exit;
        }

        $id = $_POST['id'] ?? '';

        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => __('err_missing_owner_id')]);
            exit;
        }

        try {
            $database = new Database();
            $conn = $database->getConnection();
            
            // 解除人脸录入
            $updateQuery = "UPDATE car_owners SET face_uploaded = 0, face_data = NULL WHERE id = ?";
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->bindParam(1, $id);
            
            if ($updateStmt->execute()) {
                if ($updateStmt->rowCount() > 0) {
                    echo json_encode(['success' => true, 'message' => __('msg_face_removed')]);
                } else {
                    echo json_encode(['success' => false, 'message' => __('err_owner_not_found')]);
                }
            } else {
                echo json_encode(['success' => false, 'message' => __('err_remove_failed')]);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => __('err_db', ['message' => $e->getMessage()])]);
        }
    }
}
?>
