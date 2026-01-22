<?php
/**
 * API: Get Subdistrict Administrators
 * ดึงข้อมูลเจ้าคณะปกครองระดับตำบล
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
            a.gov_subdistrict,
            a.region_number
        FROM admin_sangha a
        INNER JOIN monks m ON a.monk_id = m.id
        WHERE a.status = 'ดำรงอยู่'
        AND a.position LIKE '%ตำบล%'
        AND a.region_number IN ('14', '15')
        AND a.gov_subdistrict IS NOT NULL
        AND a.gov_subdistrict != ''
        ORDER BY a.region_number, a.gov_province, a.gov_district, a.gov_subdistrict, a.position
    ";
    
    $subdistricts = fetchData($query);
    
    // จัดกลุ่มตามจังหวัด อำเภอ และตำบล
    $groupedData = [];
    foreach ($subdistricts as $item) {
        $province = $item['gov_province'];
        $district = $item['gov_district'];
        $subdistrict = $item['gov_subdistrict'];
        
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
                'subdistricts' => []
            ];
        }
        
        if (!isset($groupedData[$province]['districts'][$district]['subdistricts'][$subdistrict])) {
            $groupedData[$province]['districts'][$district]['subdistricts'][$subdistrict] = [
                'subdistrict' => $subdistrict,
                'administrators' => []
            ];
        }
        
        $groupedData[$province]['districts'][$district]['subdistricts'][$subdistrict]['administrators'][] = $item;
    }
    
    // แปลงเป็น array
    foreach ($groupedData as &$provinceData) {
        foreach ($provinceData['districts'] as &$districtData) {
            $districtData['subdistricts'] = array_values($districtData['subdistricts']);
        }
        $provinceData['districts'] = array_values($provinceData['districts']);
    }
    
    echo json_encode([
        'success' => true,
        'data' => array_values($groupedData),
        'count' => count($subdistricts)
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
