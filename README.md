# ระบบสารสนเทศคณะสงฆ์ ภาค 14-15 (ธรรมยุต)

เว็บไซต์สำหรับจัดการและแสดงข้อมูลคณะสงฆ์ธรรมยุต ภาค 14-15 พัฒนาด้วย PHP + MySQL

## คุณสมบัติหลัก

### 1. หน้าแรก (Dashboard)
- แสดงสถิติภาพรวม: จำนวนภาค, จังหวัด, อำเภอ, และวัด
- ลิงก์ด่วนไปยังส่วนต่างๆ ของระบบ

### 2. ทำเนียบเจ้าคณะปกครอง
- **ระดับที่ปรึกษา** - เจ้าคณะระดับที่ปรึกษา
- **ระดับภาค** - เจ้าคณะภาค 14 และ 15
- **ระดับจังหวัด** - เจ้าคณะจังหวัดในภาค 14-15
- **ระดับอำเภอ** - เจ้าคณะอำเภอ
- **ระดับตำบล** - เจ้าคณะตำบล

### 3. ทำเนียบวัดในปกครอง
- **พระอารามหลวง** - วัดพระอารามหลวงและราชวรวิหาร
- **วัดราษฎร์** - วัดราษฎร์ทั่วไป
- **สำนักสงฆ์** - สำนักสงฆ์ที่จดทะเบียน
- **ที่พักสงฆ์** - ที่พักสงฆ์

## โครงสร้างโปรเจค

```
sangha-website/
├── index.php                 # หน้าหลัก
├── config/
│   └── database.php         # การเชื่อมต่อฐานข้อมูล
├── api/
│   ├── get_stats.php        # API สถิติภาพรวม
│   ├── get_advisors.php     # API เจ้าคณะระดับที่ปรึกษา
│   ├── get_regions.php      # API เจ้าคณะระดับภาค
│   ├── get_provinces.php    # API เจ้าคณะระดับจังหวัด
│   ├── get_districts.php    # API เจ้าคณะระดับอำเภอ
│   ├── get_subdistricts.php # API เจ้าคณะระดับตำบล
│   └── get_temples.php      # API ข้อมูลวัด
├── assets/
│   ├── css/
│   └── js/
│       └── main.js          # JavaScript หลัก
└── sql/
    └── big_data.sql         # ไฟล์ SQL ฐานข้อมูล
```

## เทคโนโลยีที่ใช้

- **Frontend**: HTML5, Tailwind CSS, JavaScript (Vanilla)
- **Backend**: PHP 8.1 (Native PHP, ไม่ใช้ Framework)
- **Database**: MySQL 8.0
- **Web Server**: Apache 2.4

## การติดตั้ง

### ข้อกำหนดระบบ
- PHP 8.1 หรือสูงกว่า
- MySQL 8.0 หรือสูงกว่า
- Apache Web Server
- PHP Extensions: mysqli, pdo, pdo_mysql, mbstring

### ขั้นตอนการติดตั้ง

1. **ติดตั้ง Web Server และ Database**
```bash
sudo apt-get update
sudo apt-get install -y apache2 mysql-server php php-mysql php-mbstring libapache2-mod-php
```

2. **สร้างฐานข้อมูล**
```bash
sudo mysql -e "CREATE DATABASE big_data CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

3. **สร้าง MySQL User**
```bash
sudo mysql -e "CREATE USER 'webapp'@'localhost' IDENTIFIED BY 'webapp123';"
sudo mysql -e "GRANT ALL PRIVILEGES ON big_data.* TO 'webapp'@'localhost';"
sudo mysql -e "FLUSH PRIVILEGES;"
```

4. **Import ข้อมูล**
```bash
sudo mysql big_data < sql/big_data.sql
```

5. **คัดลอกไฟล์ไปยัง Web Root**
```bash
sudo cp -r /path/to/sangha-website/* /var/www/html/
sudo chown -R www-data:www-data /var/www/html
```

6. **เริ่มต้น Web Server**
```bash
sudo service apache2 start
```

## การกำหนดค่า

แก้ไขไฟล์ `config/database.php` เพื่อกำหนดค่าการเชื่อมต่อฐานข้อมูล:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'big_data');
define('DB_USER', 'webapp');
define('DB_PASS', 'webapp123');
define('DB_CHARSET', 'utf8mb4');
```

## โครงสร้างฐานข้อมูล

### ตารางหลัก

1. **monks** - ข้อมูลพระภิกษุสงฆ์
2. **admin_sangha** - ข้อมูลเจ้าคณะปกครองสงฆ์
3. **admin_temple** - ข้อมูลผู้บริหารวัด
4. **temples** - ข้อมูลวัด สำนักสงฆ์ และที่พักสงฆ์
5. **provinces** - ข้อมูลจังหวัด
6. **districts** - ข้อมูลอำเภอ
7. **sub_districts** - ข้อมูลตำบล

## API Endpoints

### GET /api/get_stats.php
ดึงข้อมูลสถิติภาพรวม

**Response:**
```json
{
  "success": true,
  "data": {
    "regions": 2,
    "provinces": 14,
    "districts": 120,
    "temples": 187
  }
}
```

### GET /api/get_temples.php?type={type}
ดึงข้อมูลวัดตามประเภท

**Parameters:**
- `type`: royal, public, monastery, residence, all

**Response:**
```json
{
  "success": true,
  "data": [...],
  "count": 180,
  "type": "public"
}
```

### GET /api/get_advisors.php
ดึงข้อมูลเจ้าคณะระดับที่ปรึกษา

### GET /api/get_regions.php
ดึงข้อมูลเจ้าคณะระดับภาค

### GET /api/get_provinces.php
ดึงข้อมูลเจ้าคณะระดับจังหวัด

### GET /api/get_districts.php
ดึงข้อมูลเจ้าคณะระดับอำเภอ

### GET /api/get_subdistricts.php
ดึงข้อมูลเจ้าคณะระดับตำบล

## การพัฒนาต่อยอด

### ฟีเจอร์ที่แนะนำให้เพิ่มในอนาคต

1. **ระบบ Authentication**
   - Login สำหรับผู้ดูแลระบบ
   - จัดการสิทธิ์การเข้าถึง

2. **ระบบ CRUD**
   - เพิ่ม แก้ไข ลบ ข้อมูลเจ้าคณะปกครอง
   - เพิ่ม แก้ไข ลบ ข้อมูลวัด

3. **ระบบค้นหา**
   - ค้นหาพระภิกษุสงฆ์ตามชื่อ
   - ค้นหาวัดตามจังหวัด/อำเภอ
   - ค้นหาขั้นสูงด้วยหลายเงื่อนไข

4. **ระบบรายงาน**
   - สร้างรายงาน PDF
   - Export ข้อมูลเป็น Excel
   - สถิติและกราฟแสดงข้อมูล

5. **ระบบแผนที่**
   - แสดงตำแหน่งวัดบนแผนที่
   - ใช้ Google Maps API

6. **ระบบอัปโหลดรูปภาพ**
   - อัปโหลดรูปพระภิกษุสงฆ์
   - อัปโหลดรูปวัด

## การแก้ไขปัญหา

### ไม่สามารถเชื่อมต่อฐานข้อมูล
- ตรวจสอบว่า MySQL service กำลังทำงาน: `sudo service mysql status`
- ตรวจสอบ username และ password ใน `config/database.php`
- ตรวจสอบสิทธิ์ของ MySQL user

### หน้าเว็บแสดงเป็นข้อความ PHP
- ตรวจสอบว่า Apache PHP module ถูกเปิดใช้งาน: `sudo a2enmod php8.1`
- Restart Apache: `sudo service apache2 restart`

### API ไม่ส่งข้อมูลกลับ
- ตรวจสอบ PHP error log: `sudo tail -f /var/log/apache2/error.log`
- ตรวจสอบว่าข้อมูลในฐานข้อมูลมีอยู่จริง

## ข้อมูลติดต่อ

สำหรับข้อสงสัยหรือปัญหาในการใช้งาน กรุณาติดต่อผู้พัฒนาระบบ

---

© ๒๕๖๘ ระบบสารสนเทศคณะสงฆ์ธรรมยุต ภาค 14-15
