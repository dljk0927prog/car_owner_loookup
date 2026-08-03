<?php
require_once 'models/CarOwner.php';

class CarOwnerInputController {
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

        include 'views/carowner_input/index.php';
    }

    public function save() {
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

        $name = $_POST['name'] ?? '';
        $license_plate = $_POST['license_plate'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $password = $_POST['password'] ?? '';

        // 验证数据
        if (empty($name) || empty($license_plate) || empty($phone) || empty($password)) {
            echo json_encode(['success' => false, 'message' => __('err_fill_required')]);
            exit;
        }

        // 验证车牌格式（兼容所有格式）
        if (!$this->validateLicensePlate($license_plate)) {
            echo json_encode(['success' => false, 'message' => __('err_invalid_plate')]);
            exit;
        }

        // 验证手机号格式（支持多国格式）
        $phonePatterns = [
            '/^1[3-9]\d{9}$/',           // 中国大陆：1开头11位
            '/^0[1-9]\d{8,9}$/',         // 马来西亚：0开头10-11位
            '/^\+60[1-9]\d{8,9}$/',      // 马来西亚国际格式：+60开头
            '/^\+86[1-9]\d{9}$/',        // 中国国际格式：+86开头
            '/^\+1[2-9]\d{9}$/',         // 美国：+1开头
            '/^\+44[1-9]\d{9}$/',        // 英国：+44开头
            '/^\+81[1-9]\d{9,10}$/',     // 日本：+81开头
            '/^\+82[1-9]\d{8,9}$/',      // 韩国：+82开头
            '/^\+65[6-9]\d{7}$/',        // 新加坡：+65开头
            '/^\+852[5-9]\d{7}$/',       // 香港：+852开头
            '/^\+853[6]\d{7}$/',         // 澳门：+853开头
            '/^\+886[9]\d{8}$/',         // 台湾：+886开头
            '/^\d{10,15}$/'              // 通用：10-15位数字
        ];
        
        $isValidPhone = false;
        foreach ($phonePatterns as $pattern) {
            if (preg_match($pattern, $phone)) {
                $isValidPhone = true;
                break;
            }
        }
        
        if (!$isValidPhone) {
            echo json_encode(['success' => false, 'message' => __('err_invalid_phone')]);
            exit;
        }

        // 验证密码长度
        if (strlen($password) < 6) {
            echo json_encode(['success' => false, 'message' => __('err_password_min')]);
            exit;
        }

        try {
            $database = new Database();
            $conn = $database->getConnection();
            
            // 检查车牌是否已存在
            $checkQuery = "SELECT id FROM car_owners WHERE license_plate = ?";
            $checkStmt = $conn->prepare($checkQuery);
            $checkStmt->bindParam(1, $license_plate);
            $checkStmt->execute();
            
            if ($checkStmt->rowCount() > 0) {
                echo json_encode(['success' => false, 'message' => __('err_plate_exists')]);
                exit;
            }

            // 检查手机号是否已存在
            $checkPhoneQuery = "SELECT id FROM car_owners WHERE phone = ?";
            $checkPhoneStmt = $conn->prepare($checkPhoneQuery);
            $checkPhoneStmt->bindParam(1, $phone);
            $checkPhoneStmt->execute();
            
            if ($checkPhoneStmt->rowCount() > 0) {
                echo json_encode(['success' => false, 'message' => __('err_phone_exists')]);
                exit;
            }

            // 加密密码
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // 插入新车主数据
            $insertQuery = "INSERT INTO car_owners (name, license_plate, phone, password, face_uploaded, registered_at) VALUES (?, ?, ?, ?, 0, NOW())";
            $insertStmt = $conn->prepare($insertQuery);
            $insertStmt->bindParam(1, $name);
            $insertStmt->bindParam(2, $license_plate);
            $insertStmt->bindParam(3, $phone);
            $insertStmt->bindParam(4, $hashedPassword);
            
            if ($insertStmt->execute()) {
                $newOwnerId = $conn->lastInsertId();
                echo json_encode([
                    'success' => true, 
                    'message' => __('msg_owner_added'),
                    'owner_id' => $newOwnerId,
                    'owner_name' => $name
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => __('err_add_failed')]);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => __('err_db', ['message' => $e->getMessage()])]);
        }
    }
    
    /**
     * 验证车牌格式（兼容所有格式）
     */
    private function validateLicensePlate($plateNumber) {
        // 非常宽松的车牌格式验证，支持全球各种格式
        $patterns = [
            '/^[\x{4e00}-\x{9fff}]{1}[A-Z]{1}[A-Z0-9]{4}[A-Z0-9挂学警港澳]{1}$/u', // 中国车牌（完整格式）
            '/^[\x{4e00}-\x{9fff}]{1}[A-Z]{1}[A-Z0-9]{4}$/u', // 中国车牌（简化格式）
            '/^[A-Z]{1,6}[0-9]{1,6}$/', // 宽松的国际格式（如PPU5500, ABC123, XYZ7890）
            '/^[A-Z]{1,4}[0-9]{1,4}[A-Z]{0,3}$/', // 混合格式
            '/^[0-9]{1,6}[A-Z]{1,6}$/', // 数字开头格式
            '/^[A-Z0-9]{3,10}$/', // 通用格式：3-10位字母数字组合
            '/^[A-Z]{2,6}$/', // 纯字母格式（如TAUEE, PPU等）
            '/^[A-Z0-9]{2,8}$/', // 任何2-8位字母数字组合
            '/^[0-9]{2,8}$/', // 纯数字格式
            '/^[A-Z]{1}[0-9]{1,5}$/', // 单字母+数字
            '/^[0-9]{1,5}[A-Z]{1}$/', // 数字+单字母
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $plateNumber)) {
                return true;
            }
        }
        
        return false;
    }
}
?>
