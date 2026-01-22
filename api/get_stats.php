<?php
/**
 * API: Get Statistics
 * ดึงข้อมูลสถิติภาพรวมของระบบ
 */

header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

try {
    // นับจำนวนภาค (ภาค 14 และ 15)
    $regionCount = countRows("
        SELECT COUNT(DISTINCT region_number) 
        FROM admin_sangha 
        WHERE region_number IN ('14', '15') 
        AND status = 'ดำรงอยู่'
    ");
    
    // นับจำนวนจังหวัดในภาค 14-15
    $provinceCount = countRows("
        SELECT COUNT(DISTINCT gov_province) 
        FROM admin_sangha 
        WHERE region_number IN ('14', '15') 
        AND status = 'ดำรงอยู่'
        AND gov_province IS NOT NULL
        AND gov_province != ''
    ");
    
    // นับจำนวนอำเภอในภาค 14-15
    $districtCount = countRows("
        SELECT COUNT(DISTINCT gov_district) 
        FROM admin_sangha 
        WHERE region_number IN ('14', '15') 
        AND status = 'ดำรงอยู่'
        AND gov_district IS NOT NULL
        AND gov_district != ''
    ");
    
    // นับจำนวนวัดทั้งหมด
    $templeCount = countRows("SELECT COUNT(*) FROM temples");
    
    $stats = [
        'success' => true,
        'data' => [
            'regions' => $regionCount > 0 ? $regionCount : 2,
            'provinces' => $provinceCount > 0 ? $provinceCount : 14,
            'districts' => $districtCount > 0 ? $districtCount : 120,
            'temples' => $templeCount > 0 ? $templeCount : 500
        ]
    ];
    
    echo json_encode($stats, JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
