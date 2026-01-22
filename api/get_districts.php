<?php
/**
 * API: Get District Administrators
 * ดึงข้อมูลเจ้าคณะปกครองระดับอำเภอ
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
            a.gov_district,
            a.region_number
        FROM admin_sangha a
        INNER JOIN monks m ON a.monk_id = m.id
        WHERE a.status = 'ดำรงอยู่'
        AND a.position LIKE '%อำเภอ%'
        AND a.region_number IN ('14', '15')
        AND a.gov_district IS NOT NULL
        AND a.gov_district != ''
        AND (a.gov_subdistrict IS NULL OR a.gov_subdistrict = '')
        ORDER BY a.region_number, a.gov_province, a.gov_district, a.position
    ";
    
    $districts = fetchData($query);
    
    // จัดกลุ่มตามจังหวัดและอำเภอ
    $groupedData = [];
    foreach ($districts as $item) {
        $province = $item['gov_province'];
        $district = $item['gov_district'];
        
        if (!isset($groupedData[$province])) {
            $groupedData[$province] = [
                'province' => $province,
                'region_number' => $item['region_number'],
                'districts' => []
            ];
        }
        
        if (!isset($groupedData[$province]['districts'][$district])) {
            $groupedData[$province]['districts'][$district] = [
                'district' => $district,
                'administrators' => []
            ];
        }
        
        $groupedData[$province]['districts'][$district]['administrators'][] = $item;
    }
    
    // แปลงเป็น array
    foreach ($groupedData as &$provinceData) {
        $provinceData['districts'] = array_values($provinceData['districts']);
    }
    
    echo json_encode([
        'success' => true,
        'data' => array_values($groupedData),
        'count' => count($districts)
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
