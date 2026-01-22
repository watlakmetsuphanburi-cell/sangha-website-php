<?php
require_once '../config/database.php';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// ฟังก์ชันสำหรับบันทึกข้อมูล
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pdo = getDBConnection();
    
    if ($action == 'add') {
        $stmt = $pdo->prepare("INSERT INTO temples (code, name, type, sect, province, amphoe, tambon, address_no, moo, soi, road, phone, email, website, abbot_name) 
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $result = $stmt->execute([
            $_POST['code'] ?: null,
            $_POST['name'],
            $_POST['type'] ?: null,
            $_POST['sect'] ?: null,
            $_POST['province'],
            $_POST['amphoe'] ?: null,
            $_POST['tambon'] ?: null,
            $_POST['address_no'] ?: null,
            $_POST['moo'] ?: null,
            $_POST['soi'] ?: null,
            $_POST['road'] ?: null,
            $_POST['phone'] ?: null,
            $_POST['email'] ?: null,
            $_POST['website'] ?: null,
            $_POST['abbot_name'] ?: null
        ]);
        
        if ($result) {
            setFlashMessage('success', 'เพิ่มข้อมูลวัดสำเร็จ');
            header("Location: temples.php");
            exit();
        }
    } elseif ($action == 'edit' && $id) {
        $stmt = $pdo->prepare("UPDATE temples SET code=?, name=?, type=?, sect=?, province=?, amphoe=?, tambon=?, address_no=?, moo=?, soi=?, road=?, phone=?, email=?, website=?, abbot_name=? WHERE id=?");
        $result = $stmt->execute([
            $_POST['code'] ?: null,
            $_POST['name'],
            $_POST['type'] ?: null,
            $_POST['sect'] ?: null,
            $_POST['province'],
            $_POST['amphoe'] ?: null,
            $_POST['tambon'] ?: null,
            $_POST['address_no'] ?: null,
            $_POST['moo'] ?: null,
            $_POST['soi'] ?: null,
            $_POST['road'] ?: null,
            $_POST['phone'] ?: null,
            $_POST['email'] ?: null,
            $_POST['website'] ?: null,
            $_POST['abbot_name'] ?: null,
            $id
        ]);
        
        if ($result) {
            setFlashMessage('success', 'อัปเดตข้อมูลวัดสำเร็จ');
            header("Location: temples.php");
            exit();
        }
    } elseif ($action == 'delete' && $id) {
        $stmt = $pdo->prepare("DELETE FROM temples WHERE id=?");
        if ($stmt->execute([$id])) {
            setFlashMessage('success', 'ลบข้อมูลวัดสำเร็จ');
            header("Location: temples.php");
            exit();
        }
    }
}

// ดึงข้อมูล
if ($action == 'list') {
    $search = $_GET['search'] ?? '';
    if ($search) {
        $temples = fetchData("SELECT * FROM temples WHERE name LIKE ? OR province LIKE ? ORDER BY province, name", ["%$search%", "%$search%"]);
    } else {
        $temples = fetchData("SELECT * FROM temples ORDER BY province, name LIMIT 100");
    }
} elseif ($action == 'add') {
    $temple = null;
} elseif (($action == 'edit' || $action == 'delete') && $id) {
    $temple = fetchOne("SELECT * FROM temples WHERE id = ?", [$id]);
}
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">จัดการข้อมูลวัด</h1>
        <p class="text-gray-600">เพิ่ม แก้ไข ลบ ข้อมูลวัด สำนักสงฆ์ และที่พักสงฆ์</p>
    </div>
    <?php if ($action == 'list'): ?>
        <a href="temples.php?action=add" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition-colors">
            + เพิ่มข้อมูลใหม่
        </a>
    <?php endif; ?>
</div>

<?php if ($action == 'list'): ?>
    <!-- Search Bar -->
    <div class="mb-6">
        <form method="GET" class="flex gap-2">
            <input type="hidden" name="action" value="list">
            <input type="text" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" placeholder="ค้นหาชื่อวัดหรือจังหวัด..." class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition-colors">ค้นหา</button>
        </form>
    </div>

    <!-- List View -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">ชื่อวัด</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">ประเภท</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">จังหวัด</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">เจ้าอาวาส</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">เบอร์โทร</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600">การกระทำ</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if (count($temples) > 0): ?>
                        <?php foreach ($temples as $temple): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-800"><?php echo htmlspecialchars($temple['name']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo htmlspecialchars($temple['type'] ?? '-'); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo htmlspecialchars($temple['province'] ?? '-'); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo htmlspecialchars($temple['abbot_name'] ?? '-'); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo htmlspecialchars($temple['phone'] ?? '-'); ?></td>
                                <td class="px-6 py-4 text-center text-sm">
                                    <a href="temples.php?action=edit&id=<?php echo $temple['id']; ?>" class="text-blue-600 hover:text-blue-800 mr-3">แก้ไข</a>
                                    <a href="temples.php?action=delete&id=<?php echo $temple['id']; ?>" class="text-red-600 hover:text-red-800" onclick="return confirm('ยืนยันการลบ?')">ลบ</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">ไม่มีข้อมูลวัด</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($action == 'add' || $action == 'edit'): ?>
    <!-- Form View -->
    <div class="bg-white rounded-xl shadow-sm p-8 max-w-4xl">
        <form method="POST">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">รหัสวัด</label>
                    <input type="text" name="code" value="<?php echo $temple['code'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">ชื่อวัด *</label>
                    <input type="text" name="name" required value="<?php echo $temple['name'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">ประเภท</label>
                    <input type="text" name="type" value="<?php echo $temple['type'] ?? ''; ?>" placeholder="เช่น วัด, สำนักสงฆ์" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">นิกาย</label>
                    <input type="text" name="sect" value="<?php echo $temple['sect'] ?? ''; ?>" placeholder="เช่น ธรรมยุต, มหาชน" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">จังหวัด *</label>
                    <input type="text" name="province" required value="<?php echo $temple['province'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">อำเภอ</label>
                    <input type="text" name="amphoe" value="<?php echo $temple['amphoe'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">ตำบล</label>
                    <input type="text" name="tambon" value="<?php echo $temple['tambon'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">เลขที่</label>
                    <input type="text" name="address_no" value="<?php echo $temple['address_no'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">หมู่ที่</label>
                    <input type="text" name="moo" value="<?php echo $temple['moo'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">ซอย</label>
                    <input type="text" name="soi" value="<?php echo $temple['soi'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">ถนน</label>
                    <input type="text" name="road" value="<?php echo $temple['road'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">เจ้าอาวาส</label>
                    <input type="text" name="abbot_name" value="<?php echo $temple['abbot_name'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">เบอร์โทร</label>
                    <input type="tel" name="phone" value="<?php echo $temple['phone'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">อีเมล</label>
                    <input type="email" name="email" value="<?php echo $temple['email'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">เว็บไซต์</label>
                    <input type="url" name="website" value="<?php echo $temple['website'] ?? ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
            </div>
            <div class="mt-8 flex gap-4">
                <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition-colors">
                    <?php echo $action == 'add' ? 'เพิ่มข้อมูล' : 'อัปเดตข้อมูล'; ?>
                </button>
                <a href="temples.php" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">ยกเลิก</a>
            </div>
        </form>
    </div>

<?php elseif ($action == 'delete' && $temple): ?>
    <!-- Delete Confirmation -->
    <div class="bg-white rounded-xl shadow-sm p-8 max-w-md">
        <p class="text-gray-700 mb-6">ยืนยันการลบข้อมูลวัด <strong><?php echo htmlspecialchars($temple['name']); ?></strong> หรือไม่?</p>
        <form method="POST">
            <div class="flex gap-4">
                <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-colors">ลบ</button>
                <a href="temples.php" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">ยกเลิก</a>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
