<!doctype html>
<html lang="th" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ระบบสารสนเทศคณะสงฆ์ ภาค 14-15 (ธรรมยุต)</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&family=Noto+Serif+Thai:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      box-sizing: border-box;
    }
    .font-serif-thai {
      font-family: 'Noto Serif Thai', serif;
    }
    .font-sarabun {
      font-family: 'Sarabun', sans-serif;
    }
    .nav-item {
      position: relative;
    }
    .nav-item .dropdown {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      min-width: 220px;
      z-index: 50;
    }
    .nav-item:hover .dropdown {
      display: block;
    }
    .lotus-pattern {
      background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 5c-2 8-8 14-16 16 8 2 14 8 16 16 2-8 8-14 16-16-8-2-14-8-16-16z' fill='%237C3AED' fill-opacity='0.04'/%3E%3C/svg%3E");
    }
    .gold-gradient {
      background: linear-gradient(135deg, #7C3AED 0%, #A78BFA 50%, #7C3AED 100%);
    }
    .card-hover {
      transition: all 0.3s ease;
      border: 2px solid #E9D5FF;
      box-shadow: 0 4px 12px rgba(124, 58, 237, 0.08);
    }
    .card-hover:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 24px rgba(124, 58, 237, 0.15);
      border-color: #C4B5FD;
    }
    .mobile-menu {
      display: none;
    }
    .mobile-menu.active {
      display: block;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
      animation: fadeIn 0.6s ease-out forwards;
    }
    .section-content {
      display: none;
    }
    .section-content.active {
      display: block;
    }
    .loading {
      text-align: center;
      padding: 2rem;
      color: #7C3AED;
    }
  </style>
</head>
<body class="h-full font-sarabun" style="background-color: #F7F5FF;">
  <div id="app-wrapper" class="h-full w-full flex flex-col overflow-auto">
    <!-- Header -->
    <header id="header" class="w-full shadow-lg sticky top-0 z-40">
      <!-- Top Bar -->
      <div class="gold-gradient py-2">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-center">
          <div class="flex items-center gap-3">
            <!-- Dharma Wheel SVG -->
            <svg class="w-10 h-10 text-white" viewBox="0 0 100 100" fill="currentColor">
              <circle cx="50" cy="50" r="45" fill="none" stroke="currentColor" stroke-width="3" />
              <circle cx="50" cy="50" r="12" fill="currentColor" />
              <path d="M50 5 L50 38 M50 62 L50 95" stroke="currentColor" stroke-width="3" />
              <path d="M5 50 L38 50 M62 50 L95 50" stroke="currentColor" stroke-width="3" />
              <path d="M18 18 L40 40 M60 60 L82 82" stroke="currentColor" stroke-width="3" />
              <path d="M82 18 L60 40 M40 60 L18 82" stroke="currentColor" stroke-width="3" />
            </svg>
            <div class="text-center">
              <h1 class="font-serif-thai text-xl md:text-2xl font-bold text-white">ระบบสารสนเทศคณะสงฆ์</h1>
              <p class="text-sm text-white opacity-90">ภาค 14-15 (ธรรมยุต)</p>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Navigation -->
      <nav id="main-nav" class="py-3" style="background-color: #FFFFFF;">
        <div class="max-w-7xl mx-auto px-4">
          <!-- Desktop Menu -->
          <ul class="hidden md:flex items-center justify-center gap-1">
            <li>
              <button onclick="showSection('home')" class="nav-link px-5 py-2.5 rounded-lg font-medium transition-all duration-200 hover:opacity-80">
                หน้าแรก
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link px-5 py-2.5 rounded-lg font-medium transition-all duration-200 hover:opacity-80 flex items-center gap-1">
                ทำเนียบเจ้าคณะปกครอง
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <div class="dropdown rounded-xl shadow-xl border overflow-hidden" style="background-color: #FFFFFF;">
                <button onclick="showSection('advisor')" class="dropdown-item w-full text-left px-5 py-3 transition-colors">เจ้าคณะปกครองระดับที่ปรึกษา</button>
                <button onclick="showSection('region')" class="dropdown-item w-full text-left px-5 py-3 transition-colors">เจ้าคณะปกครองระดับภาค</button>
                <button onclick="showSection('province')" class="dropdown-item w-full text-left px-5 py-3 transition-colors">เจ้าคณะปกครองระดับจังหวัด</button>
                <button onclick="showSection('district')" class="dropdown-item w-full text-left px-5 py-3 transition-colors">เจ้าคณะปกครองระดับอำเภอ</button>
                <button onclick="showSection('subdistrict')" class="dropdown-item w-full text-left px-5 py-3 transition-colors">เจ้าคณะปกครองระดับตำบล</button>
              </div>
            </li>
            <li class="nav-item">
              <button class="nav-link px-5 py-2.5 rounded-lg font-medium transition-all duration-200 hover:opacity-80 flex items-center gap-1">
                ทำเนียบวัดในปกครอง
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <div class="dropdown rounded-xl shadow-xl border overflow-hidden" style="background-color: #FFFFFF;">
                <button onclick="showSection('royal')" class="dropdown-item w-full text-left px-5 py-3 transition-colors">พระอารามหลวง</button>
                <button onclick="showSection('public')" class="dropdown-item w-full text-left px-5 py-3 transition-colors">วัดราษฎร์</button>
                <button onclick="showSection('monastery')" class="dropdown-item w-full text-left px-5 py-3 transition-colors">สำนักสงฆ์</button>
                <button onclick="showSection('residence')" class="dropdown-item w-full text-left px-5 py-3 transition-colors">ที่พักสงฆ์</button>
              </div>
            </li>
          </ul>
          
          <!-- Mobile Menu Button -->
          <div class="md:hidden flex justify-center">
            <button onclick="toggleMobileMenu()" class="p-2 rounded-lg">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
            </button>
          </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="mobile-menu md:hidden px-4 pb-4">
          <div class="rounded-xl shadow-lg overflow-hidden mt-3" style="background-color: #FFFFFF;">
            <button onclick="showSection('home'); toggleMobileMenu()" class="mobile-menu-item w-full text-left px-5 py-3 font-medium border-b">หน้าแรก</button>
            <div class="border-b">
              <p class="px-5 py-2 text-sm font-semibold">ทำเนียบเจ้าคณะปกครอง</p>
              <button onclick="showSection('advisor'); toggleMobileMenu()" class="mobile-menu-item w-full text-left px-8 py-2.5 text-sm">ระดับที่ปรึกษา</button>
              <button onclick="showSection('region'); toggleMobileMenu()" class="mobile-menu-item w-full text-left px-8 py-2.5 text-sm">ระดับภาค</button>
              <button onclick="showSection('province'); toggleMobileMenu()" class="mobile-menu-item w-full text-left px-8 py-2.5 text-sm">ระดับจังหวัด</button>
              <button onclick="showSection('district'); toggleMobileMenu()" class="mobile-menu-item w-full text-left px-8 py-2.5 text-sm">ระดับอำเภอ</button>
              <button onclick="showSection('subdistrict'); toggleMobileMenu()" class="mobile-menu-item w-full text-left px-8 py-2.5 text-sm">ระดับตำบล</button>
            </div>
            <div>
              <p class="px-5 py-2 text-sm font-semibold">ทำเนียบวัดในปกครอง</p>
              <button onclick="showSection('royal'); toggleMobileMenu()" class="mobile-menu-item w-full text-left px-8 py-2.5 text-sm">พระอารามหลวง</button>
              <button onclick="showSection('public'); toggleMobileMenu()" class="mobile-menu-item w-full text-left px-8 py-2.5 text-sm">วัดราษฎร์</button>
              <button onclick="showSection('monastery'); toggleMobileMenu()" class="mobile-menu-item w-full text-left px-8 py-2.5 text-sm">สำนักสงฆ์</button>
              <button onclick="showSection('residence'); toggleMobileMenu()" class="mobile-menu-item w-full text-left px-8 py-2.5 text-sm">ที่พักสงฆ์</button>
            </div>
          </div>
        </div>
      </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-1 w-full lotus-pattern">
      <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Home Section -->
        <section id="section-home" class="section-content active">
          <!-- Hero -->
          <div class="gold-gradient p-8 md:p-12 mb-8 rounded-2xl text-center animate-fade-in">
            <div class="max-w-3xl mx-auto">
              <svg class="w-24 h-24 mx-auto mb-6 text-purple-100" viewBox="0 0 100 100" fill="currentColor">
                <path d="M50 5 L65 25 L85 25 L85 45 L95 45 L50 85 L5 45 L15 45 L15 25 L35 25 Z" />
                <rect x="40" y="55" width="20" height="30" fill="currentColor" />
                <circle cx="50" cy="35" r="8" fill="currentColor" opacity="0.5" />
              </svg>
              <h2 class="font-serif-thai text-3xl md:text-4xl font-bold text-white mb-4">ยินดีต้อนรับ</h2>
              <p class="text-lg text-purple-100 mb-8">ระบบสารสนเทศเพื่อการบริหารกิจการคณะสงฆ์ธรรมยุต ภาค 14-15</p>
              <div class="flex flex-wrap justify-center gap-4">
                <button onclick="showSection('advisor')" class="px-6 py-3 bg-white text-purple-600 rounded-xl font-medium shadow-lg transition-all hover:shadow-xl">
                  ทำเนียบเจ้าคณะปกครอง
                </button>
                <button onclick="showSection('royal')" class="px-6 py-3 border-2 border-white text-white rounded-xl font-medium transition-all hover:bg-white hover:text-purple-600">
                  ทำเนียบวัดในปกครอง
                </button>
              </div>
            </div>
          </div>

          <!-- Stats -->
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8" id="stats-container">
            <div class="stat-card rounded-xl p-6 text-center card-hover bg-white">
              <div class="text-3xl md:text-4xl font-bold mb-2 text-purple-600" id="stat-regions">-</div>
              <div class="text-sm opacity-80">ภาค</div>
            </div>
            <div class="stat-card rounded-xl p-6 text-center card-hover bg-white">
              <div class="text-3xl md:text-4xl font-bold mb-2 text-purple-600" id="stat-provinces">-</div>
              <div class="text-sm opacity-80">จังหวัด</div>
            </div>
            <div class="stat-card rounded-xl p-6 text-center card-hover bg-white">
              <div class="text-3xl md:text-4xl font-bold mb-2 text-purple-600" id="stat-districts">-</div>
              <div class="text-sm opacity-80">อำเภอ</div>
            </div>
            <div class="stat-card rounded-xl p-6 text-center card-hover bg-white">
              <div class="text-3xl md:text-4xl font-bold mb-2 text-purple-600" id="stat-temples">-</div>
              <div class="text-sm opacity-80">วัด</div>
            </div>
          </div>

          <!-- Quick Links -->
          <div class="grid md:grid-cols-2 gap-6">
            <div class="quick-card rounded-xl p-6 card-hover bg-white">
              <div class="flex items-start gap-4">
                <div class="p-3 rounded-lg bg-purple-50 text-purple-600">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                </div>
                <div class="flex-1">
                  <h3 class="font-serif-thai text-xl font-semibold mb-2">ทำเนียบเจ้าคณะปกครอง</h3>
                  <p class="text-sm opacity-70 mb-4">ข้อมูลเจ้าคณะปกครองสงฆ์ในระดับต่างๆ ตั้งแต่ระดับที่ปรึกษา ภาค จังหวัด อำเภอ และตำบล</p>
                  <button onclick="showSection('advisor')" class="text-purple-600 font-medium hover:underline">ดูรายละเอียด →</button>
                </div>
              </div>
            </div>
            
            <div class="quick-card rounded-xl p-6 card-hover bg-white">
              <div class="flex items-start gap-4">
                <div class="p-3 rounded-lg bg-purple-50 text-purple-600">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                  </svg>
                </div>
                <div class="flex-1">
                  <h3 class="font-serif-thai text-xl font-semibold mb-2">ทำเนียบวัดในปกครอง</h3>
                  <p class="text-sm opacity-70 mb-4">รายชื่อวัด สำนักสงฆ์ และที่พักสงฆ์ในเขตปกครองภาค 14-15</p>
                  <button onclick="showSection('royal')" class="text-purple-600 font-medium hover:underline">ดูรายละเอียด →</button>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Advisor Section -->
        <section id="section-advisor" class="section-content">
          <div class="content-header rounded-xl p-6 mb-6 bg-white">
            <h2 class="font-serif-thai text-2xl md:text-3xl font-bold">เจ้าคณะปกครองระดับที่ปรึกษา</h2>
            <p class="opacity-70 mt-2">รายชื่อเจ้าคณะปกครองระดับที่ปรึกษา ภาค 14-15</p>
          </div>
          <div id="advisor-content" class="loading">กำลังโหลดข้อมูล...</div>
        </section>

        <!-- Region Section -->
        <section id="section-region" class="section-content">
          <div class="content-header rounded-xl p-6 mb-6 bg-white">
            <h2 class="font-serif-thai text-2xl md:text-3xl font-bold">เจ้าคณะปกครองระดับภาค</h2>
            <p class="opacity-70 mt-2">รายชื่อเจ้าคณะปกครองระดับภาค 14-15</p>
          </div>
          <div id="region-content" class="loading">กำลังโหลดข้อมูล...</div>
        </section>

        <!-- Province Section -->
        <section id="section-province" class="section-content">
          <div class="content-header rounded-xl p-6 mb-6 bg-white">
            <h2 class="font-serif-thai text-2xl md:text-3xl font-bold">เจ้าคณะปกครองระดับจังหวัด</h2>
            <p class="opacity-70 mt-2">รายชื่อเจ้าคณะปกครองระดับจังหวัดในภาค 14-15</p>
          </div>
          <div id="province-content" class="loading">กำลังโหลดข้อมูล...</div>
        </section>

        <!-- District Section -->
        <section id="section-district" class="section-content">
          <div class="content-header rounded-xl p-6 mb-6 bg-white">
            <h2 class="font-serif-thai text-2xl md:text-3xl font-bold">เจ้าคณะปกครองระดับอำเภอ</h2>
            <p class="opacity-70 mt-2">รายชื่อเจ้าคณะปกครองระดับอำเภอในภาค 14-15</p>
          </div>
          <div id="district-content" class="loading">กำลังโหลดข้อมูล...</div>
        </section>

        <!-- Subdistrict Section -->
        <section id="section-subdistrict" class="section-content">
          <div class="content-header rounded-xl p-6 mb-6 bg-white">
            <h2 class="font-serif-thai text-2xl md:text-3xl font-bold">เจ้าคณะปกครองระดับตำบล</h2>
            <p class="opacity-70 mt-2">รายชื่อเจ้าคณะปกครองระดับตำบลในภาค 14-15</p>
          </div>
          <div id="subdistrict-content" class="loading">กำลังโหลดข้อมูล...</div>
        </section>

        <!-- Royal Temple Section -->
        <section id="section-royal" class="section-content">
          <div class="content-header rounded-xl p-6 mb-6 bg-white">
            <h2 class="font-serif-thai text-2xl md:text-3xl font-bold">พระอารามหลวง</h2>
            <p class="opacity-70 mt-2">รายชื่อพระอารามหลวงในเขตปกครองภาค 14-15</p>
          </div>
          <div id="royal-content" class="loading">กำลังโหลดข้อมูล...</div>
        </section>

        <!-- Public Temple Section -->
        <section id="section-public" class="section-content">
          <div class="content-header rounded-xl p-6 mb-6 bg-white">
            <h2 class="font-serif-thai text-2xl md:text-3xl font-bold">วัดราษฎร์</h2>
            <p class="opacity-70 mt-2">รายชื่อวัดราษฎร์ในเขตปกครองภาค 14-15</p>
          </div>
          <div id="public-content" class="loading">กำลังโหลดข้อมูล...</div>
        </section>

        <!-- Monastery Section -->
        <section id="section-monastery" class="section-content">
          <div class="content-header rounded-xl p-6 mb-6 bg-white">
            <h2 class="font-serif-thai text-2xl md:text-3xl font-bold">สำนักสงฆ์</h2>
            <p class="opacity-70 mt-2">รายชื่อสำนักสงฆ์ในเขตปกครองภาค 14-15</p>
          </div>
          <div id="monastery-content" class="loading">กำลังโหลดข้อมูล...</div>
        </section>

        <!-- Residence Section -->
        <section id="section-residence" class="section-content">
          <div class="content-header rounded-xl p-6 mb-6 bg-white">
            <h2 class="font-serif-thai text-2xl md:text-3xl font-bold">ที่พักสงฆ์</h2>
            <p class="opacity-70 mt-2">รายชื่อที่พักสงฆ์ในเขตปกครองภาค 14-15</p>
          </div>
          <div id="residence-content" class="loading">กำลังโหลดข้อมูล...</div>
        </section>
      </div>
    </main>

    <!-- Footer -->
    <footer class="w-full py-8 gold-gradient">
      <div class="max-w-7xl mx-auto px-4">
        <div class="text-center">
          <svg class="w-12 h-12 mx-auto mb-4 opacity-60 text-white" viewBox="0 0 100 100" fill="currentColor">
            <path d="M50 20 Q60 40 50 60 Q40 40 50 20" />
            <path d="M30 35 Q50 45 50 60 Q35 50 30 35" />
            <path d="M70 35 Q50 45 50 60 Q65 50 70 35" />
            <path d="M20 50 Q45 55 50 60 Q30 60 20 50" />
            <path d="M80 50 Q55 55 50 60 Q70 60 80 50" />
            <ellipse cx="50" cy="75" rx="25" ry="8" opacity="0.3" />
          </svg>
          <p class="text-sm opacity-70 mb-2 text-white">© ๒๕๖๘ ระบบสารสนเทศคณะสงฆ์ธรรมยุต ภาค 14-15</p>
          <p class="text-xs opacity-50 text-white">พัฒนาเพื่อการบริหารกิจการคณะสงฆ์</p>
        </div>
      </div>
    </footer>
  </div>

  <script src="assets/js/main.js"></script>
</body>
</html>
