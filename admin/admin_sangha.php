<?php
require_once '../config/database.php';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// ฟังก์ชันสำหรับบันทึกข้อมูล
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pdo = getDBConnection();
    
    if ($action == 'add') {
        $stmt = $pdo->prepare("INSERT INTO admin_sangha (monk_id, position, start_date, status, region_number, region_type, gov_province, gov_district, gov_subdistrict) 
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $result = $stmt->execute([
            $_POST['monk_id'],
            $_POST['position'],
            $_POST['start_date'] ?: null,
            $_POST['status'] ?? 'ดำรงอยู่',
            $_POST['region_number'],
            $_POST['region_type'] ?: null,
            $_POST['gov_province'] ?: null,
            $_POST['gov_district'] ?: null,
            $_POST['gov_subdistrict'] ?: null
        ]);
        
        if ($result) {
            setFlashMessage('success', 'เพิ่มข้อมูลเจ้าคณะปกครองสำเร็จ');
            header("Location: admin_sangha.php");
            exit();
        }
    } elseif ($action == 'edit' && $id) {
        $stmt = $pdo->prepare("UPDATE admin_sangha SET monk_id=?, position=?, start_date=?, status=?, region_number=?, region_type=?, gov_province=?, gov_district=?, gov_subdistrict=? WHERE id=?");
        $result = $stmt->execute([
            $_POST['monk_id'],
            $_POST['position'],
            $_POST['start_date'] ?: null,
            $_POST['status'] ?? 'ดำรงอยู่',
            $_POST['region_number'],
            $_POST['region_type'] ?: null,
            $_POST['gov_province'] ?: null,
            $_POST['gov_district'] ?: null,
            $_POST['gov_subdistrict'] ?: null,
            $id
        ]);
        
        if ($result) {
            setFlashMessage('success', 'อัปเดตข้อมูลเจ้าคณะปกครองสำเร็จ');
            header("Location: admin_sangha.php");
            exit();
        }
    } elseif ($action == 'delete' && $id) {
        $stmt = $pdo->prepare("DELETE FROM admin_sangha WHERE id=?");
        if ($stmt->execute([$id])) {
            setFlashMessage('success', 'ลบข้อมูลเจ้าคณะปกครองสำเร็จ');
            header("Location: admin_sangha.php");
            exit();
        }
    }
}

// ดึงข้อมูล
if ($action == 'list') {
    $admins = fetchData("SELECT a.*, m.monk_name FROM admin_sangha a LEFT JOIN monks m ON a.monk_id = m.id ORDER BY a.region_number, a.position");
} elseif ($action == 'add') {
    $admin = null;
} elseif (($action == 'edit' || $action == 'delete') && $id) {
    $admin = fetchOne("SELECT * FROM admin_sangha WHERE id = ?", [$id]);
}

// ดึงรายชื่อพระ
$monks = fetchData("SELECT id, monk_name FROM monks ORDER BY monk_name");
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">จัดการข้อมูลเจ้าคณะปกครอง</h1>
        <p class="text-gray-600">เพิ่ม แก้ไข ลบ ข้อมูลเจ้าคณะปกครองสงฆ์</p>
    </div>
    <?php if ($action == 'list'): ?>
        <a href="admin_sangha.php?action=add" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition-colors">
            + เพิ่มข้อมูลใหม่
        </a>
    <?php endif; ?>
</div>

<?php if ($action == 'list'): ?>
    <!-- List View -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">ชื่อพระ</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">ตำแหน่ง</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">ภาค</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">จังหวัด</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">สถานะ</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600">การกระทำ</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if (count($admins) > 0): ?>
                        <?php foreach ($admins as $admin): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-800"><?php echo htmlspecialchars($admin['monk_name'] ?? '-'); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo htmlspecialchars($admin['position']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo htmlspecialchars($admin['region_number']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo htmlspecialchars($admin['gov_province'] ?? '-'); ?></td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium <?php echo $admin['status'] == 'ดำรงอยู่' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?>">
                                        <?php echo htmlspecialchars($admin['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-sm">
                                    <a href="admin_sangha.php?action=edit&id=<?php echo $admin['id']; ?>" class="text-blue-600 hover:text-blue-800 mr-3">แก้ไข</a>
                                    <a href="admin_sangha.php?action=delete&id=<?php echo $admin['id']; ?>" class="text-red-600 hover:text-red-800" onclick="return confirm('ยืนยันการลบ?')">ลบ</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">ไม่มีข้อมูลเจ้าคณะปกครอง</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($action == 'add' || $action == 'edit'): ?>
    <!-- Form View -->
    <div class="bg-white rounded-xl shadow-sm p-8 max-w-2xl">
        <form method="POST">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">พระภิกษุสงฆ์ *</label>
                    <select name="monk_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">-- เลือกพระ --</option>
                        <?php foreach ($monks as $m): ?>
                            <option value="<?php echo $m['id']; ?>" <?php echo ($admin['monk_id'] ?? '') == $m['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($m['monk_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">ตำแหน่ง *</label>
                    <input type="text" name="position" required value="<?php echo $admin['position'] ?? ''; ?>" placeholder="เช่น เจ้าคณะภาค, เจ้าคณะจังหวัด" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">ภาค *</label>
                    <input type="text" name="region_number" required value="<?php echo $admin['region_number'] ?? ''; ?>" placeholder="เช่น 14, 15" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">ประเภทภาค</label>
                    <input type="text" name="region_type" value="<?php echo $admin['region_type'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">จังหวัด</label>
                    <input type="text" name="gov_province" value="<?php echo $admin['gov_province'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">อำเภอ</label>
                    <input type="text" name="gov_district" value="<?php echo $admin['gov_district'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">ตำบล</label>
                    <input type="text" name="gov_subdistrict" value="<?php echo $admin['gov_subdistrict'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">วันที่เริ่มดำรงตำแหน่ง</label>
                    <input type="date" name="start_date" value="<?php echo $admin['start_date'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">สถานะ</label>
                    <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="ดำรงอยู่" <?php echo ($admin['status'] ?? 'ดำรงอยู่') == 'ดำรงอยู่' ? 'selected' : ''; ?>>ดำรงอยู่</option>
                        <option value="ออกจากตำแหน่ง" <?php echo ($admin['status'] ?? '') == 'ออกจากตำแหน่ง' ? 'selected' : ''; ?>>ออกจากตำแหน่ง</option>
                    </select>
                </div>
            </div>
            <div class="mt-8 flex gap-4">
                <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition-colors">
                    <?php echo $action == 'add' ? 'เพิ่มข้อมูล' : 'อัปเดตข้อมูล'; ?>
                </button>
                <a href="admin_sangha.php" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">ยกเลิก</a>
            </div>
        </form>
    </div>

<?php elseif ($action == 'delete' && $admin): ?>
    <!-- Delete Confirmation -->
    <div class="bg-white rounded-xl shadow-sm p-8 max-w-md">
        <p class="text-gray-700 mb-6">ยืนยันการลบข้อมูลเจ้าคณะ <strong><?php echo htmlspecialchars($admin['position']); ?></strong> หรือไม่?</p>
        <form method="POST">
            <div class="flex gap-4">
                <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-colors">ลบ</button>
                <a href="admin_sangha.php" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">ยกเลิก</a>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
