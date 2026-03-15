<?php
require_once 'config/session.php';
requireLogin();
$admin = getCurrentAdmin();
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard | SSRU Student Management</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ═══ SIDEBAR ══════════════════════════════════════════ -->
<nav id="sidebar">
  <div class="sidebar-brand">
    <div class="sidebar-logo"><i class="fas fa-graduation-cap"></i></div>
    <div class="sidebar-brand-text">
      <h6>สวนสุนันทา</h6>
      <small>Student Management</small>
    </div>
  </div>

  <div class="nav-section">เมนูหลัก</div>
  <div class="sidebar-nav">
    <a href="dashboard.php" class="active">
      <div class="nav-icon"><i class="fas fa-chart-pie"></i></div>
      <span>Dashboard</span>
    </a>
    <a href="students.php">
      <div class="nav-icon"><i class="fas fa-users"></i></div>
      <span>จัดการนักศึกษา</span>
    </a>
  </div>

  <div class="nav-section">ระบบ</div>
  <div class="sidebar-nav">
    <a href="logout.php" onclick="return confirm('ออกจากระบบ?')" style="color:#EF4444">
      <div class="nav-icon"><i class="fas fa-sign-out-alt"></i></div>
      <span>ออกจากระบบ</span>
    </a>
  </div>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="sidebar-avatar"><?= mb_substr($admin['fullname'], 0, 1) ?></div>
      <div class="sidebar-user-info">
        <div class="name"><?= htmlspecialchars($admin['fullname']) ?></div>
        <div class="role"><?= htmlspecialchars($admin['role']) ?></div>
      </div>
    </div>
  </div>
</nav>

<!-- ═══ MAIN CONTENT ═════════════════════════════════════ -->
<div id="main-content">

  <!-- Topbar -->
  <div id="topbar">
    <button class="btn btn-sm btn-outline-secondary d-lg-none me-2" id="sidebar-toggle">
      <i class="fas fa-bars"></i>
    </button>
    <div class="topbar-title">
      <div class="dot"></div>
      Dashboard
    </div>
    <span class="topbar-badge d-none d-sm-inline" id="topbar-date"></span>
    <div class="ms-auto d-flex align-items-center gap-2">
      <button class="btn btn-sm btn-outline-secondary" id="btn-refresh">
        <i class="fas fa-sync-alt me-1"></i>รีเฟรช
      </button>
      <a href="logout.php" class="btn btn-sm btn-outline-danger"
         onclick="return confirm('ออกจากระบบ?')">
        <i class="fas fa-sign-out-alt me-1"></i>ออก
      </a>
    </div>
  </div>

  <!-- Body -->
  <div class="page-body">

    <!-- Header -->
    <div class="page-header d-flex align-items-start justify-content-between">
      <div>
        <h4>ภาพรวมระบบ</h4>
        <p>สรุปข้อมูลนักศึกษาทั้งหมดในระบบ มหาวิทยาลัยราชภัฎสวนสุนันทา</p>
      </div>
      <a href="students.php" class="btn btn-ssru btn-sm">
        <i class="fas fa-users me-1"></i>จัดการนักศึกษา
      </a>
    </div>

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-xl-3">
        <div class="card stat-card stat-blue">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="stat-icon"><i class="fas fa-users"></i></div>
              <div class="text-end">
                <div class="stat-value" id="stat-total">—</div>
                <div class="stat-label">นักศึกษาทั้งหมด</div>
              </div>
            </div>
            <div class="stat-change"><i class="fas fa-database me-1"></i>ในระบบทั้งหมด</div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="card stat-card stat-green">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="stat-icon"><i class="fas fa-user-check"></i></div>
              <div class="text-end">
                <div class="stat-value" id="stat-active">—</div>
                <div class="stat-label">กำลังศึกษา</div>
              </div>
            </div>
            <div class="stat-change"><i class="fas fa-circle me-1"></i>สถานะ Active</div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="card stat-card stat-purple">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="stat-icon"><i class="fas fa-graduation-cap"></i></div>
              <div class="text-end">
                <div class="stat-value" id="stat-grad">—</div>
                <div class="stat-label">สำเร็จการศึกษา</div>
              </div>
            </div>
            <div class="stat-change"><i class="fas fa-award me-1"></i>Graduated</div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3">
        <div class="card stat-card stat-amber">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div class="stat-icon"><i class="fas fa-user-plus"></i></div>
              <div class="text-end">
                <div class="stat-value" id="stat-month">—</div>
                <div class="stat-label">เพิ่มเดือนนี้</div>
              </div>
            </div>
            <div class="stat-change"><i class="fas fa-calendar me-1"></i>เดือนปัจจุบัน</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-3 mb-4">
      <div class="col-xl-8">
        <div class="card h-100">
          <div class="card-header">
            <div class="header-icon" style="background:#EFF6FF;color:#2563EB">
              <i class="fas fa-building"></i>
            </div>
            นักศึกษาแยกตามคณะ
          </div>
          <div class="card-body">
            <div class="chart-container"><canvas id="chart-faculty"></canvas></div>
          </div>
        </div>
      </div>
      <div class="col-xl-4">
        <div class="card h-100">
          <div class="card-header">
            <div class="header-icon" style="background:#F0FDF4;color:#10B981">
              <i class="fas fa-chart-pie"></i>
            </div>
            สถานะนักศึกษา
          </div>
          <div class="card-body d-flex flex-column align-items-center justify-content-center">
            <div style="width:200px"><canvas id="chart-status"></canvas></div>
            <div id="status-legend" class="mt-3 w-100"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Second Charts Row -->
    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header">
            <div class="header-icon" style="background:#FFFBEB;color:#D97706">
              <i class="fas fa-layer-group"></i>
            </div>
            นักศึกษาแยกตามชั้นปี
          </div>
          <div class="card-body">
            <div class="chart-container" style="height:220px"><canvas id="chart-year"></canvas></div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card">
          <div class="card-header">
            <div class="header-icon" style="background:#EDE9FE;color:#7C3AED">
              <i class="fas fa-calendar-alt"></i>
            </div>
            นักศึกษาเข้าใหม่รายปี
          </div>
          <div class="card-body">
            <div class="chart-container" style="height:220px"><canvas id="chart-admission"></canvas></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Table -->
    <div class="card">
      <div class="card-header">
        <div class="header-icon" style="background:#EFF6FF;color:#2563EB">
          <i class="fas fa-clock"></i>
        </div>
        นักศึกษาเพิ่มล่าสุด
        <a href="students.php" class="btn btn-ssru btn-sm ms-auto">
          <i class="fas fa-arrow-right me-1"></i>ดูทั้งหมด
        </a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table mb-0">
            <thead>
              <tr>
                <th>นักศึกษา</th>
                <th>คณะ / สาขา</th>
                <th>ชั้นปี</th>
                <th>สถานะ</th>
                <th>วันที่เพิ่ม</th>
              </tr>
            </thead>
            <tbody id="recent-tbody">
              <tr><td colspan="5" class="text-center py-4 text-muted">
                <span class="spinner-border spinner-border-sm me-2"></span>กำลังโหลด...
              </td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div><!-- /page-body -->
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
// Date
const now = new Date();
document.getElementById('topbar-date').textContent =
  now.toLocaleDateString('th-TH', { year:'numeric', month:'long', day:'numeric' });

// Sidebar
$('#sidebar-toggle').on('click', () => $('#sidebar').toggleClass('show'));

// Status helpers
const STATUS_MAP = {
  active:    { label:'กำลังศึกษา',      cls:'badge-active',    color:'#10B981' },
  graduated: { label:'สำเร็จการศึกษา',  cls:'badge-graduated', color:'#3B82F6' },
  inactive:  { label:'ไม่ได้ศึกษา',    cls:'badge-inactive',  color:'#EF4444' },
  suspended: { label:'พักการศึกษา',     cls:'badge-suspended', color:'#F59E0B' },
};

function statusBadge(s) {
  const m = STATUS_MAP[s] || { label: s, cls:'badge-inactive', color:'#999' };
  return `<span class="${m.cls}">${m.label}</span>`;
}

// Chart refs
let charts = {};
function destroyChart(k) { if (charts[k]) { charts[k].destroy(); delete charts[k]; } }

Chart.defaults.font.family = "'Sarabun', 'Inter', sans-serif";
Chart.defaults.font.size   = 12;

function loadDashboard() {
  $('#btn-refresh').prop('disabled', true).html('<i class="fas fa-sync-alt fa-spin me-1"></i>โหลด...');

  $.getJSON('api/dashboard.php', function (res) {
    if (!res.success) return;
    const { summary: s, by_faculty, by_year, by_admission, recent } = res.data;

    // Cards
    animateCount('#stat-total',  s.total);
    animateCount('#stat-active', s.active);
    animateCount('#stat-grad',   s.graduated);
    animateCount('#stat-month',  s.new_month);

    // Faculty chart
    destroyChart('faculty');
    charts.faculty = new Chart(document.getElementById('chart-faculty'), {
      type: 'bar',
      data: {
        labels: by_faculty.map(r => r.name.length > 22 ? r.name.slice(0,22)+'…' : r.name),
        datasets: [{
          label: 'จำนวนนักศึกษา',
          data:  by_faculty.map(r => r.total),
          backgroundColor: by_faculty.map((_, i) => `hsl(${215 + i*8},70%,${55 - i*2}%)`),
          borderRadius: 6,
          borderSkipped: false,
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, ticks: { stepSize: 1, color:'#94A3B8' },
               grid: { color:'#F1F5F9' } },
          x: { ticks: { color:'#64748B', font:{ size:11 } }, grid: { display:false } }
        }
      }
    });

    // Status donut
    destroyChart('status');
    const statuses = ['active','graduated','inactive','suspended'].map(k => ({
      key: k, val: s[k] || 0
    })).filter(x => x.val > 0);

    charts.status = new Chart(document.getElementById('chart-status'), {
      type: 'doughnut',
      data: {
        labels: statuses.map(x => STATUS_MAP[x.key]?.label || x.key),
        datasets: [{ data: statuses.map(x => x.val),
          backgroundColor: statuses.map(x => STATUS_MAP[x.key]?.color || '#ccc'),
          borderWidth: 3, borderColor: '#fff', hoverOffset: 6 }]
      },
      options: {
        responsive: true, maintainAspectRatio: true,
        cutout: '68%',
        plugins: { legend: { display: false } }
      }
    });

    // Legend
    $('#status-legend').html(statuses.map(x => `
      <div class="d-flex align-items-center justify-content-between mb-1 px-1">
        <div class="d-flex align-items-center gap-2">
          <div style="width:10px;height:10px;border-radius:3px;background:${STATUS_MAP[x.key]?.color};flex-shrink:0"></div>
          <span style="font-size:.78rem;color:var(--muted)">${STATUS_MAP[x.key]?.label}</span>
        </div>
        <span style="font-size:.8rem;font-weight:700;color:var(--text)">${x.val}</span>
      </div>`).join(''));

    // Year bar
    destroyChart('year');
    charts.year = new Chart(document.getElementById('chart-year'), {
      type: 'bar',
      data: {
        labels: by_year.map(r => 'ปีที่ ' + r.yr),
        datasets: [{
          label: 'จำนวน',
          data: by_year.map(r => r.total),
          backgroundColor: '#FCD34D',
          borderRadius: 5,
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, ticks: { stepSize: 1, color:'#94A3B8' }, grid: { color:'#F1F5F9' } },
          x: { ticks: { color:'#64748B' }, grid: { display: false } }
        }
      }
    });

    // Admission line
    destroyChart('admission');
    charts.admission = new Chart(document.getElementById('chart-admission'), {
      type: 'line',
      data: {
        labels: by_admission.map(r => r.yr),
        datasets: [{
          label: 'นักศึกษาเข้าใหม่',
          data: by_admission.map(r => r.total),
          borderColor: '#8B5CF6',
          backgroundColor: 'rgba(139,92,246,.08)',
          fill: true,
          tension: .4,
          pointRadius: 5,
          pointBackgroundColor: '#8B5CF6',
          pointBorderColor: '#fff',
          pointBorderWidth: 2,
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, ticks: { stepSize: 1, color:'#94A3B8' }, grid: { color:'#F1F5F9' } },
          x: { ticks: { color:'#64748B' }, grid: { display: false } }
        }
      }
    });

    // Recent table
    if (!recent.length) {
      $('#recent-tbody').html(`<tr><td colspan="5">
        <div class="empty-state">
          <div class="empty-icon"><i class="fas fa-inbox"></i></div>
          <p>ยังไม่มีข้อมูลนักศึกษา</p>
        </div></td></tr>`);
    } else {
      $('#recent-tbody').html(recent.map(r => {
        const name = r.prefix + r.firstname + ' ' + r.lastname;
        const date = new Date(r.created_at).toLocaleDateString('th-TH', {
          year:'numeric', month:'short', day:'numeric'
        });
        return `<tr>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="student-avatar">${r.firstname.charAt(0)}</div>
              <div>
                <div class="fw-700" style="font-size:.875rem">${name}</div>
                <code class="id-badge">${r.student_id}</code>
              </div>
            </div>
          </td>
          <td>
            <div style="font-size:.82rem;color:var(--text)">${r.faculty_name || '—'}</div>
            <div style="font-size:.75rem;color:var(--muted)">${r.department_name || '—'}</div>
          </td>
          <td><span class="year-badge">ปีที่ ${r.year_of_study || '—'}</span></td>
          <td>${statusBadge(r.status)}</td>
          <td style="font-size:.8rem;color:var(--muted)">${date}</td>
        </tr>`;
      }).join(''));
    }

  }).always(() => {
    $('#btn-refresh').prop('disabled', false).html('<i class="fas fa-sync-alt me-1"></i>รีเฟรช');
  });
}

function animateCount(sel, target) {
  let current = 0;
  const step  = Math.ceil(target / 40);
  const timer = setInterval(() => {
    current = Math.min(current + step, target);
    $(sel).text(current.toLocaleString());
    if (current >= target) clearInterval(timer);
  }, 25);
}

$(function () { loadDashboard(); });
$('#btn-refresh').on('click', loadDashboard);
</script>
</body>
</html>
