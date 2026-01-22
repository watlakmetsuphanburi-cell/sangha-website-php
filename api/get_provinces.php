<?php
/**
 * API: Get Provincial Administrators
 * ดึงข้อมูลเจ้าคณะปกครองระดับจังหวัด
 */

header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

try {
    $query = "
        SELECT 
            m.id,
            m.monk_name,
            m.chaya,
            m.surname as monk_surname,
            '' as monk_title,
            a.position,
            a.start_date,
            a.gov_province,
            a.region_number
        FROM admin_sangha a
        INNER JOIN monks m ON a.monk_id = m.id
        WHERE a.status = 'ดำรงอยู่'
        AND a.position LIKE '%จังหวัด%'
        AND a.region_number IN ('14', '15')
        AND a.gov_province IS NOT NULL
        AND a.gov_province != ''
        AND (a.gov_district IS NULL OR a.gov_district = '')
        ORDER BY a.region_number, a.gov_province, a.position
    ";
    
    $provinces = fetchData($query);
    
    // จัดกลุ่มตามจังหวัด
    $groupedData = [];
    foreach ($provinces as $item) {
        $province = $item['gov_province'];
        if (!isset($groupedData[$province])) {
            $groupedData[$province] = [
                'province' => $province,
                'region_number' => $item['region_number'],
                'administrators' => []
            ];
        }
        $groupedData[$province]['administrators'][] = $item;
    }
    
    echo json_encode([
        'success' => true,
        'data' => array_values($groupedData),
        'count' => count($groupedData)
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
