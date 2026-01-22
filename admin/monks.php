<?php
require_once '../config/database.php';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// ฟังก์ชันสำหรับบันทึกข้อมูล
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pdo = getDBConnection();
    
    if ($action == 'add') {
        $stmt = $pdo->prepare("INSERT INTO monks (monk_name, chaya, surname, birth_date, ordination_date, temple_id, phone_number, origin_province, current_temple) 
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $result = $stmt->execute([
            $_POST['monk_name'],
            $_POST['chaya'],
            $_POST['surname'],
            $_POST['birth_date'] ?: null,
            $_POST['ordination_date'] ?: null,
            $_POST['temple_id'] ?: null,
            $_POST['phone_number'] ?: null,
            $_POST['origin_province'] ?: null,
            $_POST['current_temple'] ?: null
        ]);
        
        if ($result) {
            setFlashMessage('success', 'เพิ่มข้อมูลพระภิกษุสงฆ์สำเร็จ');
            header("Location: monks.php");
            exit();
        }
    } elseif ($action == 'edit' && $id) {
        $stmt = $pdo->prepare("UPDATE monks SET monk_name=?, chaya=?, surname=?, birth_date=?, ordination_date=?, temple_id=?, phone_number=?, origin_province=?, current_temple=? WHERE id=?");
        $result = $stmt->execute([
            $_POST['monk_name'],
            $_POST['chaya'],
            $_POST['surname'],
            $_POST['birth_date'] ?: null,
            $_POST['ordination_date'] ?: null,
            $_POST['temple_id'] ?: null,
            $_POST['phone_number'] ?: null,
            $_POST['origin_province'] ?: null,
            $_POST['current_temple'] ?: null,
            $id
        ]);
        
        if ($result) {
            setFlashMessage('success', 'อัปเดตข้อมูลพระภิกษุสงฆ์สำเร็จ');
            header("Location: monks.php");
            exit();
        }
    } elseif ($action == 'delete' && $id) {
        $stmt = $pdo->prepare("DELETE FROM monks WHERE id=?");
        if ($stmt->execute([$id])) {
            setFlashMessage('success', 'ลบข้อมูลพระภิกษุสงฆ์สำเร็จ');
            header("Location: monks.php");
            exit();
        }
    }
}

// ดึงข้อมูล
if ($action == 'list') {
    $monks = fetchData("SELECT * FROM monks ORDER BY monk_name");
} elseif ($action == 'add') {
    $monk = null;
} elseif (($action == 'edit' || $action == 'delete') && $id) {
    $monk = fetchOne("SELECT * FROM monks WHERE id = ?", [$id]);
}

// ดึงรายชื่อวัด
$temples = fetchData("SELECT id, name FROM temples ORDER BY name");
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">จัดการข้อมูลพระภิกษุสงฆ์</h1>
        <p class="text-gray-600">เพิ่ม แก้ไข ลบ ข้อมูลพระภิกษุสงฆ์</p>
    </div>
    <?php if ($action == 'list'): ?>
        <a href="monks.php?action=add" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition-colors">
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
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">ชัยา</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">นามสกุล</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">วัดปัจจุบัน</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">เบอร์โทร</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600">การกระทำ</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if (count($monks) > 0): ?>
                        <?php foreach ($monks as $monk): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-800"><?php echo htmlspecialchars($monk['monk_name']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo htmlspecialchars($monk['chaya']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo htmlspecialchars($monk['surname']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo htmlspecialchars($monk['current_temple'] ?? '-'); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo htmlspecialchars($monk['phone_number'] ?? '-'); ?></td>
                                <td class="px-6 py-4 text-center text-sm">
                                    <a href="monks.php?action=edit&id=<?php echo $monk['id']; ?>" class="text-blue-600 hover:text-blue-800 mr-3">แก้ไข</a>
                                    <a href="monks.php?action=delete&id=<?php echo $monk['id']; ?>" class="text-red-600 hover:text-red-800" onclick="return confirm('ยืนยันการลบ?')">ลบ</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">ไม่มีข้อมูลพระภิกษุสงฆ์</td>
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
                    <label class="block text-sm font-medium text-gray-700 mb-2">ชื่อพระ *</label>
                    <input type="text" name="monk_name" required value="<?php echo $monk['monk_name'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">ชัยา</label>
                    <input type="text" name="chaya" value="<?php echo $monk['chaya'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">นามสกุล *</label>
                    <input type="text" name="surname" required value="<?php echo $monk['surname'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">วันเกิด</label>
                    <input type="date" name="birth_date" value="<?php echo $monk['birth_date'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">วันบวช</label>
                    <input type="date" name="ordination_date" value="<?php echo $monk['ordination_date'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">วัดปัจจุบัน</label>
                    <input type="text" name="current_temple" value="<?php echo $monk['current_temple'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">เบอร์โทร</label>
                    <input type="tel" name="phone_number" value="<?php echo $monk['phone_number'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">จังหวัดเกิด</label>
                    <input type="text" name="origin_province" value="<?php echo $monk['origin_province'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
            </div>
            <div class="mt-8 flex gap-4">
                <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition-colors">
                    <?php echo $action == 'add' ? 'เพิ่มข้อมูล' : 'อัปเดตข้อมูล'; ?>
                </button>
                <a href="monks.php" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">ยกเลิก</a>
            </div>
        </form>
    </div>

<?php elseif ($action == 'delete' && $monk): ?>
    <!-- Delete Confirmation -->
    <div class="bg-white rounded-xl shadow-sm p-8 max-w-md">
        <p class="text-gray-700 mb-6">ยืนยันการลบข้อมูลพระ <strong><?php echo htmlspecialchars($monk['monk_name']); ?></strong> หรือไม่?</p>
        <form method="POST">
            <div class="flex gap-4">
                <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-colors">ลบ</button>
                <a href="monks.php" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">ยกเลิก</a>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
