<?php
/**
 * API: Get Temples
 * ดึงข้อมูลวัดตามประเภท
 */

header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

try {
    // รับพารามิเตอร์ type (royal, public, monastery, residence)
    $type = isset($_GET['type']) ? $_GET['type'] : 'all';
    
    $whereClause = "";
    switch ($type) {
        case 'royal':
            $whereClause = "WHERE t.type LIKE '%พระอารามหลวง%' OR t.type LIKE '%ราชวรวิหาร%'";
            break;
        case 'public':
            $whereClause = "WHERE t.type LIKE '%วัดราษฎร์%' OR t.type = 'วัด'";
            break;
        case 'monastery':
            $whereClause = "WHERE t.type LIKE '%สำนักสงฆ์%'";
            break;
        case 'residence':
            $whereClause = "WHERE t.type LIKE '%ที่พักสงฆ์%'";
            break;
        default:
            $whereClause = "";
    }
    
    $query = "
        SELECT 
            t.id,
            t.name as temple_name,
            t.type as temple_type,
            t.province,
            t.amphoe as district,
            t.tambon as subdistrict,
            CONCAT_WS(' ', t.address_no, 'หมู่ที่', t.moo, 'ซอย', t.soi, 'ถนน', t.road, 'ตำบล', t.tambon, 'อำเภอ', t.amphoe, 'จังหวัด', t.province) as address,
            t.abbot_name,
            t.phone,
            t.email
        FROM temples t
        $whereClause
        ORDER BY t.province, t.amphoe, t.name
    ";
    
    $temples = fetchData($query);
    
    // จัดกลุ่มตามจังหวัด
    $groupedData = [];
    foreach ($temples as $item) {
        $province = $item['province'] ?? 'ไม่ระบุจังหวัด';
        
        if (!isset($groupedData[$province])) {
            $groupedData[$province] = [
                'province' => $province,
                'temples' => []
            ];
        }
        
        // ปรับรูปแบบข้อมูล
        $templeData = [
            'id' => $item['id'],
            'temple_name' => $item['temple_name'],
            'temple_type' => $item['temple_type'],
            'province' => $item['province'],
            'district' => $item['district'],
            'subdistrict' => $item['subdistrict'],
            'address' => $item['address'],
            'abbot_name' => $item['abbot_name'],
            'phone' => $item['phone'],
            'email' => $item['email']
        ];
        
        $groupedData[$province]['temples'][] = $templeData;
    }
    
    echo json_encode([
        'success' => true,
        'data' => array_values($groupedData),
        'count' => count($temples),
        'type' => $type
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
