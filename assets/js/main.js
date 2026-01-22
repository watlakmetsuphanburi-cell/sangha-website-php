// Section navigation
function showSection(sectionId) {
  document.querySelectorAll('.section-content').forEach(section => {
    section.classList.remove('active');
  });
  const targetSection = document.getElementById('section-' + sectionId);
  if (targetSection) {
    targetSection.classList.add('active');
    targetSection.classList.add('animate-fade-in');
    
    // Load data when section is shown
    loadSectionData(sectionId);
  }
  
  // Scroll to top
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Mobile menu toggle
function toggleMobileMenu() {
  const menu = document.getElementById('mobile-menu');
  menu.classList.toggle('active');
}

// Load statistics
async function loadStats() {
  try {
    const response = await fetch('api/get_stats.php');
    const result = await response.json();
    
    if (result.success) {
      document.getElementById('stat-regions').textContent = result.data.regions;
      document.getElementById('stat-provinces').textContent = result.data.provinces;
      document.getElementById('stat-districts').textContent = result.data.districts + '+';
      document.getElementById('stat-temples').textContent = result.data.temples + '+';
    }
  } catch (error) {
    console.error('Error loading stats:', error);
  }
}

// Load section data
let loadedSections = {};

async function loadSectionData(sectionId) {
  // Skip if already loaded
  if (loadedSections[sectionId]) {
    return;
  }
  
  const contentDiv = document.getElementById(sectionId + '-content');
  if (!contentDiv) return;
  
  try {
    let apiUrl = '';
    switch (sectionId) {
      case 'advisor':
        apiUrl = 'api/get_advisors.php';
        break;
      case 'region':
        apiUrl = 'api/get_regions.php';
        break;
      case 'province':
        apiUrl = 'api/get_provinces.php';
        break;
      case 'district':
        apiUrl = 'api/get_districts.php';
        break;
      case 'subdistrict':
        apiUrl = 'api/get_subdistricts.php';
        break;
      case 'royal':
        apiUrl = 'api/get_temples.php?type=royal';
        break;
      case 'public':
        apiUrl = 'api/get_temples.php?type=public';
        break;
      case 'monastery':
        apiUrl = 'api/get_temples.php?type=monastery';
        break;
      case 'residence':
        apiUrl = 'api/get_temples.php?type=residence';
        break;
      default:
        return;
    }
    
    const response = await fetch(apiUrl);
    const result = await response.json();
    
    if (result.success) {
      if (['advisor', 'region'].includes(sectionId)) {
        renderAdministrators(contentDiv, result.data);
      } else if (['province'].includes(sectionId)) {
        renderProvinces(contentDiv, result.data);
      } else if (['district'].includes(sectionId)) {
        renderDistricts(contentDiv, result.data);
      } else if (['subdistrict'].includes(sectionId)) {
        renderSubdistricts(contentDiv, result.data);
      } else if (['royal', 'public', 'monastery', 'residence'].includes(sectionId)) {
        renderTemples(contentDiv, result.data);
      }
      
      loadedSections[sectionId] = true;
    } else {
      contentDiv.innerHTML = '<div class="text-center p-8 text-red-600">เกิดข้อผิดพลาด: ' + result.error + '</div>';
    }
  } catch (error) {
    console.error('Error loading section data:', error);
    contentDiv.innerHTML = '<div class="text-center p-8 text-red-600">ไม่สามารถโหลดข้อมูลได้</div>';
  }
}

// Render administrators (for advisor and region sections)
function renderAdministrators(container, data) {
  if (data.length === 0) {
    container.innerHTML = '<div class="text-center p-8 opacity-70">ไม่พบข้อมูล</div>';
    return;
  }
  
  let html = '<div class="grid md:grid-cols-2 gap-6">';
  
  data.forEach(item => {
    const fullName = (item.monk_title || '') + (item.monk_name || '') + ' ' + (item.monk_surname || '');
    const startDate = item.start_date ? formatThaiDate(item.start_date) : '-';
    
    html += `
      <div class="person-card rounded-xl p-6 card-hover bg-white">
        <div class="flex items-start gap-4">
          <div class="p-3 rounded-lg bg-purple-50">
            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </div>
          <div class="flex-1">
            <h3 class="font-serif-thai text-lg font-semibold mb-1">${fullName}</h3>
            <p class="text-purple-600 font-medium mb-2">${item.position || '-'}</p>
            <div class="text-sm opacity-70">
              <p>ภาค ${item.region_number || '-'}</p>
              ${item.gov_province ? '<p>จังหวัด' + item.gov_province + '</p>' : ''}
              <p>ดำรงตำแหน่ง: ${startDate}</p>
            </div>
          </div>
        </div>
      </div>
    `;
  });
  
  html += '</div>';
  container.innerHTML = html;
}

// Render provinces
function renderProvinces(container, data) {
  if (data.length === 0) {
    container.innerHTML = '<div class="text-center p-8 opacity-70">ไม่พบข้อมูล</div>';
    return;
  }
  
  let html = '';
  
  data.forEach(provinceData => {
    html += `
      <div class="province-card rounded-xl p-6 mb-6 bg-white">
        <h3 class="font-serif-thai text-xl font-bold mb-4 text-purple-600">
          จังหวัด${provinceData.province} (ภาค ${provinceData.region_number})
        </h3>
        <div class="grid md:grid-cols-2 gap-4">
    `;
    
    provinceData.administrators.forEach(admin => {
      const fullName = (admin.monk_title || '') + (admin.monk_name || '') + ' ' + (admin.monk_surname || '');
      const startDate = admin.start_date ? formatThaiDate(admin.start_date) : '-';
      
      html += `
        <div class="person-card rounded-xl p-4 border border-purple-100">
          <h4 class="font-semibold mb-1">${fullName}</h4>
          <p class="text-sm text-purple-600 mb-1">${admin.position || '-'}</p>
          <p class="text-xs opacity-70">ดำรงตำแหน่ง: ${startDate}</p>
        </div>
      `;
    });
    
    html += `
        </div>
      </div>
    `;
  });
  
  container.innerHTML = html;
}

// Render districts
function renderDistricts(container, data) {
  if (data.length === 0) {
    container.innerHTML = '<div class="text-center p-8 opacity-70">ไม่พบข้อมูล</div>';
    return;
  }
  
  let html = '';
  
  data.forEach(provinceData => {
    html += `
      <div class="province-card rounded-xl p-6 mb-6 bg-white">
        <h3 class="font-serif-thai text-xl font-bold mb-4 text-purple-600">
          จังหวัด${provinceData.province} (ภาค ${provinceData.region_number})
        </h3>
    `;
    
    provinceData.districts.forEach(districtData => {
      html += `
        <div class="mb-4">
          <h4 class="font-semibold text-lg mb-2">อำเภอ${districtData.district}</h4>
          <div class="grid md:grid-cols-2 gap-3 ml-4">
      `;
      
      districtData.administrators.forEach(admin => {
        const fullName = (admin.monk_title || '') + (admin.monk_name || '') + ' ' + (admin.monk_surname || '');
        const startDate = admin.start_date ? formatThaiDate(admin.start_date) : '-';
        
        html += `
          <div class="person-card rounded-lg p-3 border border-purple-100">
            <h5 class="font-medium text-sm mb-1">${fullName}</h5>
            <p class="text-xs text-purple-600 mb-1">${admin.position || '-'}</p>
            <p class="text-xs opacity-70">ดำรงตำแหน่ง: ${startDate}</p>
          </div>
        `;
      });
      
      html += `
          </div>
        </div>
      `;
    });
    
    html += `
      </div>
    `;
  });
  
  container.innerHTML = html;
}

// Render subdistricts
function renderSubdistricts(container, data) {
  if (data.length === 0) {
    container.innerHTML = '<div class="text-center p-8 opacity-70">ไม่พบข้อมูล</div>';
    return;
  }
  
  let html = '';
  
  data.forEach(provinceData => {
    html += `
      <div class="province-card rounded-xl p-6 mb-6 bg-white">
        <h3 class="font-serif-thai text-xl font-bold mb-4 text-purple-600">
          จังหวัด${provinceData.province} (ภาค ${provinceData.region_number})
        </h3>
    `;
    
    provinceData.districts.forEach(districtData => {
      html += `
        <div class="mb-4">
          <h4 class="font-semibold text-lg mb-2">อำเภอ${districtData.district}</h4>
      `;
      
      districtData.subdistricts.forEach(subdistrictData => {
        html += `
          <div class="ml-4 mb-3">
            <h5 class="font-medium mb-2">ตำบล${subdistrictData.subdistrict}</h5>
            <div class="grid md:grid-cols-2 gap-2 ml-4">
        `;
        
        subdistrictData.administrators.forEach(admin => {
          const fullName = (admin.monk_title || '') + (admin.monk_name || '') + ' ' + (admin.monk_surname || '');
          const startDate = admin.start_date ? formatThaiDate(admin.start_date) : '-';
          
          html += `
            <div class="person-card rounded-lg p-3 border border-purple-100">
              <h6 class="font-medium text-sm mb-1">${fullName}</h6>
              <p class="text-xs text-purple-600 mb-1">${admin.position || '-'}</p>
              <p class="text-xs opacity-70">ดำรงตำแหน่ง: ${startDate}</p>
            </div>
          `;
        });
        
        html += `
            </div>
          </div>
        `;
      });
      
      html += `
        </div>
      `;
    });
    
    html += `
      </div>
    `;
  });
  
  container.innerHTML = html;
}

// Render temples
function renderTemples(container, data) {
  if (data.length === 0) {
    container.innerHTML = '<div class="text-center p-8 opacity-70">ไม่พบข้อมูล</div>';
    return;
  }
  
  let html = '';
  
  data.forEach(provinceData => {
    html += `
      <div class="province-card rounded-xl p-6 mb-6 bg-white">
        <h3 class="font-serif-thai text-xl font-bold mb-4 text-purple-600">
          จังหวัด${provinceData.province}
        </h3>
        <div class="grid md:grid-cols-2 gap-4">
    `;
    
    provinceData.temples.forEach(temple => {
      const abbotName = temple.monk_name ? 
        ((temple.monk_title || '') + (temple.monk_name || '') + ' ' + (temple.monk_surname || '')) : 
        'ไม่มีข้อมูล';
      
      html += `
        <div class="temple-card rounded-xl overflow-hidden border border-purple-100">
          <div class="temple-header gold-gradient p-4">
            <h4 class="font-serif-thai text-lg font-bold text-white">${temple.temple_name || '-'}</h4>
            <span class="temple-badge inline-block px-3 py-1 rounded-full text-xs font-medium mt-2 bg-white text-purple-600">
              ${temple.temple_type || '-'}
            </span>
          </div>
          <div class="p-4">
            <div class="text-sm space-y-1">
              <p><strong>เจ้าอาวาส:</strong> ${abbotName}</p>
              ${temple.district ? '<p><strong>อำเภอ:</strong> ' + temple.district + '</p>' : ''}
              ${temple.subdistrict ? '<p><strong>ตำบล:</strong> ' + temple.subdistrict + '</p>' : ''}
              ${temple.address ? '<p class="text-xs opacity-70 mt-2">' + temple.address + '</p>' : ''}
            </div>
          </div>
        </div>
      `;
    });
    
    html += `
        </div>
      </div>
    `;
  });
  
  container.innerHTML = html;
}

// Format Thai date
function formatThaiDate(dateString) {
  if (!dateString) return '-';
  
  const date = new Date(dateString);
  const thaiMonths = [
    'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.',
    'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'
  ];
  
  const day = date.getDate();
  const month = thaiMonths[date.getMonth()];
  const year = date.getFullYear() + 543;
  
  return `${day} ${month} ${year}`;
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
  loadStats();
});
