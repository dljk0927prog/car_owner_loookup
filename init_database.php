<?php
/**
 * 数据库初始化脚本
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🗄️ 数据库初始化</h1>";

try {
    // 连接MySQL服务器（不指定数据库）
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p>✅ 成功连接到MySQL服务器</p>";
    
    // 创建数据库
    $pdo->exec("CREATE DATABASE IF NOT EXISTS car_owner_system CHARACTER SET utf8 COLLATE utf8_general_ci");
    echo "<p>✅ 数据库 car_owner_system 创建成功</p>";
    
    // 选择数据库
    $pdo->exec("USE car_owner_system");
    
    // 创建表
    $createTableSQL = "
    CREATE TABLE IF NOT EXISTS car_owners (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        license_plate VARCHAR(20) NOT NULL UNIQUE,
        phone VARCHAR(20),
        password VARCHAR(255),
        face_data LONGTEXT,
        face_uploaded TINYINT(1) DEFAULT 0,
        registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8
    ";
    
    $pdo->exec($createTableSQL);
    echo "<p>✅ 表 car_owners 创建成功</p>";
    
        // 插入测试数据
        $checkData = $pdo->query("SELECT COUNT(*) FROM car_owners")->fetchColumn();
        
        if ($checkData == 0) {
            $insertSQL = "
            INSERT INTO car_owners (name, license_plate, phone, password, face_uploaded) VALUES 
            ('张三', 'PPU5500', '13800138000', '" . password_hash('123456', PASSWORD_DEFAULT) . "', 1),
            ('李四', 'VS2277', '13800138001', '" . password_hash('123456', PASSWORD_DEFAULT) . "', 0),
            ('王五', 'ABC1234', '13800138002', '" . password_hash('123456', PASSWORD_DEFAULT) . "', 1),
            ('赵六', 'XYZ5678', '13800138003', '" . password_hash('123456', PASSWORD_DEFAULT) . "', 0),
            ('孙七', 'DEF9012', '13800138004', '" . password_hash('123456', PASSWORD_DEFAULT) . "', 1),
            ('周八', 'GHI3456', '13800138005', '" . password_hash('123456', PASSWORD_DEFAULT) . "', 0),
            ('吴九', 'JKL7890', '13800138006', '" . password_hash('123456', PASSWORD_DEFAULT) . "', 1),
            ('郑十', 'MNO1357', '13800138007', '" . password_hash('123456', PASSWORD_DEFAULT) . "', 0)
            ";
            
            $pdo->exec($insertSQL);
            echo "<p>✅ 测试数据插入成功（8个车牌）</p>";
        } else {
            // 检查是否需要添加更多数据
            $existingPlates = $pdo->query("SELECT license_plate FROM car_owners")->fetchAll(PDO::FETCH_COLUMN);
            
            $newPlates = [
                'VS2277' => ['name' => '李四', 'phone' => '13800138001'],
                'DEF9012' => ['name' => '孙七', 'phone' => '13800138004'],
                'GHI3456' => ['name' => '周八', 'phone' => '13800138005'],
                'JKL7890' => ['name' => '吴九', 'phone' => '13800138006'],
                'MNO1357' => ['name' => '郑十', 'phone' => '13800138007']
            ];
            
            $addedCount = 0;
            foreach ($newPlates as $plate => $info) {
                if (!in_array($plate, $existingPlates)) {
                    $stmt = $pdo->prepare("INSERT INTO car_owners (name, license_plate, phone, password, face_uploaded) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $info['name'],
                        $plate,
                        $info['phone'],
                        password_hash('123456', PASSWORD_DEFAULT),
                        0
                    ]);
                    $addedCount++;
                }
            }
            
            if ($addedCount > 0) {
                echo "<p>✅ 新增了 {$addedCount} 个车牌数据</p>";
            } else {
                echo "<p>ℹ️ 数据已完整，无需添加</p>";
            }
        }
    
    // 显示数据
    echo "<h2>📋 当前数据</h2>";
    $stmt = $pdo->query("SELECT id, name, license_plate, phone, face_uploaded, registered_at FROM car_owners");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>姓名</th><th>车牌号</th><th>电话</th><th>人脸已上传</th><th>注册时间</th></tr>";
    
    foreach ($data as $row) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['license_plate'] . "</td>";
        echo "<td>" . $row['phone'] . "</td>";
        echo "<td>" . ($row['face_uploaded'] ? '是' : '否') . "</td>";
        echo "<td>" . $row['registered_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<p style='color: green;'><strong>✅ 数据库初始化完成！</strong></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ 错误: " . $e->getMessage() . "</p>";
}

echo "<p><a href='index.php?page=perfect_scan'>🚀 现在测试扫描功能</a></p>";
?>
