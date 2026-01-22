<?php
/**
 * API: Get Regional Administrators
 * ดึงข้อมูลเจ้าคณะปกครองระดับภาค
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
            a.region_number,
            a.region_type
        FROM admin_sangha a
        INNER JOIN monks m ON a.monk_id = m.id
        WHERE a.status = 'ดำรงอยู่'
        AND a.position LIKE '%ภาค%'
        AND a.region_number IN ('14', '15')
        AND (a.gov_province IS NULL OR a.gov_province = '')
        ORDER BY a.region_number, a.position
    ";
    
    $regions = fetchData($query);
    
    echo json_encode([
        'success' => true,
        'data' => $regions,
        'count' => count($regions)
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
