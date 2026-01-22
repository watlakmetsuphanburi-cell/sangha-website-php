<?php
/**
 * API: Get Advisors
 * ดึงข้อมูลเจ้าคณะปกครองระดับที่ปรึกษา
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
        AND a.position LIKE '%ที่ปรึกษา%'
        AND a.region_number IN ('14', '15')
        ORDER BY a.region_number, a.position
    ";
    
    $advisors = fetchData($query);
    
    echo json_encode([
        'success' => true,
        'data' => $advisors,
        'count' => count($advisors)
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
