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
<title>จัดการนักศึกษา | SSRU</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
<style>
.modal-xl { max-width: 900px; }
.section-divider {
  height: 1px; background: var(--border);
  margin: 1.25rem 0;
}
</style>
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
    <a href="dashboard.php">
      <div class="nav-icon"><i class="fas fa-chart-pie"></i></div>
      <span>Dashboard</span>
    </a>
    <a href="students.php" class="active">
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
      จัดการนักศึกษา
    </div>
    <div class="ms-auto">
      <button class="btn btn-ssru btn-sm" id="btn-add">
        <i class="fas fa-plus me-1"></i>เพิ่มนักศึกษา
      </button>
    </div>
  </div>

  <!-- Body -->
  <div class="page-body">

    <!-- Header -->
    <div class="page-header">
      <h4>รายชื่อนักศึกษา</h4>
      <p>ค้นหา เพิ่ม แก้ไข และจัดการข้อมูลนักศึกษาทั้งหมด</p>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar mb-3">
      <div class="row g-2 align-items-end">
        <div class="col-md-4">
          <label class="form-label">ค้นหา</label>
          <div class="search-wrap">
            <i class="fas fa-search search-icon"></i>
            <input type="text" class="form-control form-control-sm" id="filter-search"
                   placeholder="รหัส / ชื่อ / นามสกุล / อีเมล">
          </div>
        </div>
        <div class="col-md-3">
          <label class="form-label">คณะ</label>
          <select class="form-select form-select-sm" id="filter-faculty">
            <option value="">ทุกคณะ</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">สถานะ</label>
          <select class="form-select form-select-sm" id="filter-status">
            <option value="">ทุกสถานะ</option>
            <option value="active">กำลังศึกษา</option>
            <option value="graduated">สำเร็จการศึกษา</option>
            <option value="inactive">ไม่ได้ศึกษา</option>
            <option value="suspended">พักการศึกษา</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">ชั้นปี</label>
          <select class="form-select form-select-sm" id="filter-year">
            <option value="">ทุกชั้นปี</option>
            <?php for ($y=1;$y<=8;$y++) echo "<option value='$y'>ปีที่ $y</option>"; ?>
          </select>
        </div>
        <div class="col-md-1">
          <button class="btn btn-outline-secondary btn-sm w-100" id="btn-reset" title="รีเซ็ต">
            <i class="fas fa-undo"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Table Card -->
    <div class="card">
      <div class="card-header">
        <div class="header-icon" style="background:#EFF6FF;color:#2563EB">
          <i class="fas fa-table"></i>
        </div>
        รายชื่อทั้งหมด
        <span class="topbar-badge ms-1" id="total-count">0</span>
        <div class="ms-auto d-flex gap-2">
          <button class="btn btn-sm btn-outline-secondary" id="btn-reload">
            <i class="fas fa-sync-alt"></i>
          </button>
          <button class="btn btn-sm btn-outline-success" id="btn-export">
            <i class="fas fa-file-csv me-1"></i>Export
          </button>
        </div>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table mb-0" id="students-table">
            <thead>
              <tr>
                <th>#</th>
                <th>นักศึกษา</th>
                <th>คณะ / สาขา</th>
                <th>ชั้นปี</th>
                <th>GPA</th>
                <th>สถานะ</th>
                <th class="text-center">จัดการ</th>
              </tr>
            </thead>
            <tbody id="students-tbody">
              <tr><td colspan="7" class="text-center py-5 text-muted">
                <span class="spinner-border spinner-border-sm me-2"></span>กำลังโหลด...
              </td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- ═══ MODAL: Add / Edit ═════════════════════════════════ -->
<div class="modal fade" id="modal-form" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modal-title">
          <i class="fas fa-user-plus me-2"></i>เพิ่มข้อมูลนักศึกษา
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="student-form" enctype="multipart/form-data" novalidate>
          <input type="hidden" id="f-id" name="id">

          <!-- Photo upload -->
          <div class="photo-upload-area mb-4" id="photo-drop-area">
            <div id="photo-placeholder">
              <i class="fas fa-camera fa-2x mb-2" style="color:var(--subtle)"></i>
              <p class="mb-1" style="font-size:.85rem;font-weight:600;color:var(--muted)">อัปโหลดรูปภาพ</p>
              <p class="mb-0" style="font-size:.72rem;color:var(--subtle)">JPG, PNG, WebP — ไม่เกิน 2MB</p>
            </div>
            <div id="photo-preview" class="d-none">
              <img id="photo-preview-img" src="" alt="">
              <p class="mb-0 mt-2" style="font-size:.75rem;color:var(--muted)">คลิกเพื่อเปลี่ยนรูป</p>
            </div>
            <input type="file" id="f-photo" name="photo" class="d-none"
                   accept="image/jpeg,image/png,image/webp">
          </div>

          <!-- ① ข้อมูลส่วนตัว -->
          <div class="form-section">
            <i class="fas fa-id-card"></i>ข้อมูลส่วนตัว
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-3">
              <label class="form-label">รหัสนักศึกษา <span class="required-star">*</span></label>
              <input type="text" class="form-control" id="f-student_id" name="student_id"
                     placeholder="เช่น 6611100001" required>
            </div>
            <div class="col-md-2">
              <label class="form-label">คำนำหน้า</label>
              <select class="form-select" id="f-prefix" name="prefix">
                <option value="นาย">นาย</option>
                <option value="นาง">นาง</option>
                <option value="นางสาว">นางสาว</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">ชื่อ (ไทย) <span class="required-star">*</span></label>
              <input type="text" class="form-control" id="f-firstname" name="firstname"
                     placeholder="ชื่อ" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">นามสกุล (ไทย) <span class="required-star">*</span></label>
              <input type="text" class="form-control" id="f-lastname" name="lastname"
                     placeholder="นามสกุล" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">First Name (EN)</label>
              <input type="text" class="form-control" id="f-firstname_en" name="firstname_en" placeholder="First name">
            </div>
            <div class="col-md-4">
              <label class="form-label">Last Name (EN)</label>
              <input type="text" class="form-control" id="f-lastname_en" name="lastname_en" placeholder="Last name">
            </div>
            <div class="col-md-2">
              <label class="form-label">เพศ</label>
              <select class="form-select" id="f-gender" name="gender">
                <option value="male">ชาย</option>
                <option value="female">หญิง</option>
                <option value="other">อื่นๆ</option>
              </select>
            </div>
            <div class="col-md-2">
              <label class="form-label">วันเกิด</label>
              <input type="date" class="form-control" id="f-birthdate" name="birthdate">
            </div>
            <div class="col-md-4">
              <label class="form-label">เลขบัตรประชาชน</label>
              <input type="text" class="form-control" id="f-national_id" name="national_id"
                     placeholder="13 หลัก" maxlength="13">
            </div>
          </div>

          <!-- ② ข้อมูลการศึกษา -->
          <div class="section-divider"></div>
          <div class="form-section">
            <i class="fas fa-university"></i>ข้อมูลการศึกษา
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label">คณะ</label>
              <select class="form-select" id="f-faculty_id" name="faculty_id">
                <option value="">— เลือกคณะ —</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">สาขาวิชา</label>
              <select class="form-select" id="f-department_id" name="department_id">
                <option value="">— เลือกสาขาวิชา —</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">ชั้นปี</label>
              <select class="form-select" id="f-year_of_study" name="year_of_study">
                <?php for ($y=1;$y<=8;$y++) echo "<option value='$y'>ปีที่ $y</option>"; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">ปีการศึกษาที่เข้า</label>
              <input type="number" class="form-control" id="f-admission_year" name="admission_year"
                     placeholder="เช่น 2566" min="2500" max="2600">
            </div>
            <div class="col-md-3">
              <label class="form-label">เกรดเฉลี่ย (GPA)</label>
              <input type="number" class="form-control" id="f-gpa" name="gpa"
                     value="0.00" min="0" max="4" step="0.01">
            </div>
            <div class="col-md-3">
              <label class="form-label">สถานะ</label>
              <select class="form-select" id="f-status" name="status">
                <option value="active">กำลังศึกษา</option>
                <option value="graduated">สำเร็จการศึกษา</option>
                <option value="inactive">ไม่ได้ศึกษา</option>
                <option value="suspended">พักการศึกษา</option>
              </select>
            </div>
          </div>

          <!-- ③ ข้อมูลติดต่อ -->
          <div class="section-divider"></div>
          <div class="form-section">
            <i class="fas fa-phone"></i>ข้อมูลติดต่อ
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label">อีเมล</label>
              <input type="email" class="form-control" id="f-email" name="email"
                     placeholder="example@email.com">
            </div>
            <div class="col-md-6">
              <label class="form-label">เบอร์โทรศัพท์</label>
              <input type="tel" class="form-control" id="f-phone" name="phone"
                     placeholder="08x-xxx-xxxx">
            </div>
            <div class="col-12">
              <label class="form-label">ที่อยู่</label>
              <textarea class="form-control" id="f-address" name="address"
                        rows="2" placeholder="บ้านเลขที่ ถนน แขวง เขต จังหวัด รหัสไปรษณีย์"></textarea>
            </div>
          </div>

          <!-- ④ หมายเหตุ -->
          <div class="section-divider"></div>
          <div class="form-section"><i class="fas fa-sticky-note"></i>หมายเหตุ</div>
          <textarea class="form-control" id="f-note" name="note"
                    rows="2" placeholder="หมายเหตุเพิ่มเติม (ถ้ามี)"></textarea>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">
          <i class="fas fa-times me-1"></i>ยกเลิก
        </button>
        <button class="btn btn-ssru" id="btn-save">
          <span class="t"><i class="fas fa-save me-1"></i>บันทึกข้อมูล</span>
          <span class="l d-none"><span class="spinner-border spinner-border-sm me-1"></span>กำลังบันทึก...</span>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- ═══ MODAL: View ═══════════════════════════════════════ -->
<div class="modal fade" id="modal-view" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-user me-2"></i>ข้อมูลนักศึกษา</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="view-body">
        <div class="text-center py-4"><span class="spinner-border text-primary"></span></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">ปิด</button>
        <button class="btn btn-ssru" id="btn-edit-from-view">
          <i class="fas fa-edit me-1"></i>แก้ไข
        </button>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
'use strict';

let dt, viewId = null;
const modalForm = new bootstrap.Modal('#modal-form');
const modalView = new bootstrap.Modal('#modal-view');

const STATUS = {
  active:    { label:'กำลังศึกษา',     cls:'badge-active'    },
  graduated: { label:'สำเร็จการศึกษา', cls:'badge-graduated' },
  inactive:  { label:'ไม่ได้ศึกษา',   cls:'badge-inactive'  },
  suspended: { label:'พักการศึกษา',    cls:'badge-suspended' },
};

const GENDER = { male:'ชาย', female:'หญิง', other:'อื่นๆ' };

function statusBadge(s) {
  const m = STATUS[s] || { label:s, cls:'badge-inactive' };
  return `<span class="${m.cls}">${m.label}</span>`;
}

$(function () {
  loadFaculties();
  loadStudents();
  initEvents();
});

/* ─── Faculties ─────────────────────────────────────────── */
function loadFaculties() {
  $.getJSON('api/faculties.php?action=list', function (res) {
    if (!res.success) return;
    const opts = res.data.map(f => `<option value="${f.id}">${f.name_th}</option>`).join('');
    $('#filter-faculty, #f-faculty_id').append(opts);
  });
}

function loadDepartments(facultyId, sel, selectedId = null) {
  $(sel).html('<option value="">กำลังโหลด...</option>').prop('disabled', true);
  if (!facultyId) {
    $(sel).html('<option value="">— เลือกสาขาวิชา —</option>').prop('disabled', false);
    return;
  }
  $.getJSON('api/faculties.php', { action:'departments', faculty_id:facultyId }, function (res) {
    $(sel).html('<option value="">— เลือกสาขาวิชา —</option>');
    if (res.success) res.data.forEach(d => {
      $(sel).append(`<option value="${d.id}" ${selectedId == d.id ? 'selected' : ''}>${d.name_th}</option>`);
    });
    $(sel).prop('disabled', false);
  });
}

/* ─── Load Students ─────────────────────────────────────── */
function loadStudents() {
  if (dt) { dt.destroy(); dt = null; }

  $('#students-tbody').html(`<tr><td colspan="7" class="text-center py-5 text-muted">
    <span class="spinner-border spinner-border-sm me-2"></span>กำลังโหลด...</td></tr>`);

  const params = {
    action:        'list',
    search:        $('#filter-search').val(),
    faculty_id:    $('#filter-faculty').val(),
    status:        $('#filter-status').val(),
    year_of_study: $('#filter-year').val(),
  };

  $.getJSON('api/students.php', params, function (res) {
    if (!res.success) { toast('error', res.message); return; }
    const students = res.data.students;
    $('#total-count').text(res.data.total.toLocaleString());

    if (!students.length) {
      $('#students-tbody').html(`<tr><td colspan="7">
        <div class="empty-state">
          <div class="empty-icon"><i class="fas fa-user-slash"></i></div>
          <p>ไม่พบข้อมูลนักศึกษา</p>
        </div></td></tr>`);
      return;
    }

    $('#students-tbody').html(students.map((s, i) => {
      const name   = s.prefix + s.firstname + ' ' + s.lastname;
      const gpa    = parseFloat(s.gpa || 0).toFixed(2);
      const gpaCls = gpa >= 3.5 ? 'gpa-high' : gpa >= 2.0 ? 'gpa-mid' : 'gpa-low';
      const avatar = s.photo
        ? `<img src="uploads/photos/${s.photo}" style="width:38px;height:38px;border-radius:10px;object-fit:cover">`
        : `<div class="student-avatar">${s.firstname.charAt(0)}</div>`;

      return `<tr>
        <td class="fs-xs text-muted">${i+1}</td>
        <td>
          <div class="d-flex align-items-center gap-2">
            ${avatar}
            <div>
              <div class="fw-700" style="font-size:.875rem">${name}</div>
              <code class="id-badge">${s.student_id}</code>
            </div>
          </div>
        </td>
        <td>
          <div style="font-size:.82rem">${s.faculty_name || '<span class="text-muted">—</span>'}</div>
          <div class="fs-xs text-muted">${s.department_name || ''}</div>
        </td>
        <td><span class="year-badge">ปีที่ ${s.year_of_study || '—'}</span></td>
        <td><span class="${gpaCls}">${gpa}</span></td>
        <td>${statusBadge(s.status)}</td>
        <td>
          <div class="d-flex justify-content-center gap-1">
            <button class="action-btn view btn-view" data-id="${s.id}" title="ดูข้อมูล">
              <i class="fas fa-eye"></i>
            </button>
            <button class="action-btn edit btn-edit" data-id="${s.id}" title="แก้ไข">
              <i class="fas fa-pen"></i>
            </button>
            <button class="action-btn delete btn-delete" data-id="${s.id}" data-name="${name}" title="ลบ">
              <i class="fas fa-trash"></i>
            </button>
          </div>
        </td>
      </tr>`;
    }).join(''));

    dt = $('#students-table').DataTable({
      paging: true, pageLength: 25, searching: false, ordering: true, order: [],
      language: {
        lengthMenu: 'แสดง _MENU_ รายการ',
        info:       'แสดง _START_–_END_ จาก _TOTAL_ รายการ',
        infoEmpty:  'ไม่มีข้อมูล',
        paginate:   { first:'«', last:'»', next:'›', previous:'‹' },
        emptyTable: 'ไม่มีข้อมูล',
      },
      columnDefs: [{ orderable: false, targets: [0, 6] }],
    });
  });
}

/* ─── Events ─────────────────────────────────────────────── */
function initEvents() {
  $('#sidebar-toggle').on('click', () => $('#sidebar').toggleClass('show'));
  $('#btn-add').on('click', () => openModal('add'));
  $('#btn-save').on('click', saveStudent);
  $('#btn-reload').on('click', loadStudents);
  $('#btn-edit-from-view').on('click', () => { modalView.hide(); if (viewId) openModal('edit', viewId); });

  // Photo upload area
  $('#photo-drop-area').on('click', () => $('#f-photo').trigger('click'));
  $('#f-photo').on('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
      $('#photo-preview-img').attr('src', e.target.result);
      $('#photo-placeholder').addClass('d-none');
      $('#photo-preview').removeClass('d-none');
    };
    reader.readAsDataURL(file);
  });

  // Faculty → departments (form)
  $('#f-faculty_id').on('change', function () {
    loadDepartments($(this).val(), '#f-department_id');
  });

  // Filter
  let ft;
  $('#filter-search').on('input', () => { clearTimeout(ft); ft = setTimeout(loadStudents, 380); });
  $('#filter-faculty, #filter-status, #filter-year').on('change', loadStudents);
  $('#btn-reset').on('click', () => {
    $('#filter-search').val('');
    $('#filter-faculty, #filter-status, #filter-year').val('');
    loadStudents();
  });

  // Export
  $('#btn-export').on('click', exportCSV);

  // Table delegates
  $(document).on('click', '.btn-view',   function () { viewStudent($(this).data('id')); });
  $(document).on('click', '.btn-edit',   function () { openModal('edit', $(this).data('id')); });
  $(document).on('click', '.btn-delete', function () { deleteStudent($(this).data('id'), $(this).data('name')); });
}

/* ─── Open Modal ────────────────────────────────────────── */
function openModal(mode, id = null) {
  $('#student-form')[0].reset();
  $('#f-id').val('');
  $('#photo-placeholder').removeClass('d-none');
  $('#photo-preview').addClass('d-none');
  $('#f-department_id').html('<option value="">— เลือกสาขาวิชา —</option>');
  $('#modal-title').html(mode === 'add'
    ? '<i class="fas fa-user-plus me-2"></i>เพิ่มข้อมูลนักศึกษา'
    : '<i class="fas fa-user-edit me-2"></i>แก้ไขข้อมูลนักศึกษา');

  if (mode === 'edit' && id) {
    $.getJSON('api/students.php', { action:'get', id }, function (res) {
      if (!res.success) { toast('error', res.message); return; }
      const s = res.data;
      ['student_id','prefix','firstname','lastname','firstname_en','lastname_en',
       'faculty_id','year_of_study','admission_year','gender','birthdate',
       'national_id','email','phone','address','gpa','status','note']
        .forEach(k => $(`#f-${k}`).val(s[k] || ''));
      $('#f-id').val(s.id);
      if (s.faculty_id) loadDepartments(s.faculty_id, '#f-department_id', s.department_id);
      if (s.photo) {
        $('#photo-preview-img').attr('src', 'uploads/photos/' + s.photo);
        $('#photo-placeholder').addClass('d-none');
        $('#photo-preview').removeClass('d-none');
      }
    });
  }
  modalForm.show();
}

/* ─── Save ──────────────────────────────────────────────── */
function saveStudent() {
  const btn = $('#btn-save');
  btn.find('.t').addClass('d-none');
  btn.find('.l').removeClass('d-none');
  btn.prop('disabled', true);

  const fd = new FormData($('#student-form')[0]);
  fd.set('action', $('#f-id').val() ? 'edit' : 'add');

  $.ajax({
    url: 'api/students.php', method: 'POST',
    data: fd, processData: false, contentType: false, dataType: 'json',
    success(res) {
      if (res.success) { modalForm.hide(); toast('success', res.message); loadStudents(); }
      else             { toast('error', res.message); }
    },
    error() { toast('error', 'เกิดข้อผิดพลาดในการเชื่อมต่อ'); },
    complete() {
      btn.find('.t').removeClass('d-none');
      btn.find('.l').addClass('d-none');
      btn.prop('disabled', false);
    }
  });
}

/* ─── View ──────────────────────────────────────────────── */
function viewStudent(id) {
  viewId = id;
  $('#view-body').html('<div class="text-center py-4"><span class="spinner-border text-primary"></span></div>');
  modalView.show();

  $.getJSON('api/students.php', { action:'get', id }, function (res) {
    if (!res.success) { $('#view-body').html(`<p class="text-danger text-center">${res.message}</p>`); return; }
    const s    = res.data;
    const name = s.prefix + s.firstname + ' ' + s.lastname;
    const photo = s.photo
      ? `<img src="uploads/photos/${s.photo}" style="width:90px;height:90px;object-fit:cover;border-radius:50%;border:3px solid var(--blue-100)">`
      : `<div class="student-avatar" style="width:90px;height:90px;font-size:2rem;border-radius:22px">${s.firstname.charAt(0)}</div>`;

    const field = (label, val, full = false) => val
      ? `<div class="${full ? 'col-12' : 'col-sm-6'} mb-2">
           <div class="fs-xs text-muted fw-700 mb-1" style="text-transform:uppercase;letter-spacing:.05em">${label}</div>
           <div style="font-size:.9rem">${val}</div>
         </div>` : '';

    $('#view-body').html(`
      <div class="text-center mb-4">
        ${photo}
        <h5 class="mt-2 mb-0 fw-800">${name}</h5>
        <code class="id-badge mt-1 d-inline-block">${s.student_id}</code>
        <div class="mt-2">${statusBadge(s.status)}</div>
      </div>
      <div class="row">
        ${field('คณะ', s.faculty_name)}
        ${field('สาขาวิชา', s.department_name)}
        ${field('ชั้นปี', s.year_of_study ? 'ปีที่ ' + s.year_of_study : null)}
        ${field('ปีการศึกษาที่เข้า', s.admission_year)}
        ${field('เกรดเฉลี่ย', s.gpa ? `<span class="${parseFloat(s.gpa) >= 3.5 ? 'gpa-high' : parseFloat(s.gpa) >= 2.0 ? 'gpa-mid' : 'gpa-low'}">${parseFloat(s.gpa).toFixed(2)}</span>` : null)}
        ${field('เพศ', GENDER[s.gender] || s.gender)}
        ${field('วันเกิด', s.birthdate ? new Date(s.birthdate).toLocaleDateString('th-TH') : null)}
        ${field('เลขบัตรประชาชน', s.national_id)}
        ${field('อีเมล', s.email ? `<a href="mailto:${s.email}">${s.email}</a>` : null)}
        ${field('โทรศัพท์', s.phone)}
        ${field('ชื่อ-สกุล (EN)', s.firstname_en ? `${s.firstname_en} ${s.lastname_en||''}` : null)}
        ${field('ที่อยู่', s.address, true)}
        ${field('หมายเหตุ', s.note, true)}
      </div>
      <div class="fs-xs text-muted text-end mt-2">
        เพิ่มข้อมูลเมื่อ: ${new Date(s.created_at).toLocaleDateString('th-TH', {year:'numeric',month:'long',day:'numeric'})}
      </div>
    `);
  });
}

/* ─── Delete ────────────────────────────────────────────── */
function deleteStudent(id, name) {
  Swal.fire({
    title: 'ยืนยันการลบ',
    html:  `ต้องการลบข้อมูลของ<br><strong>${name}</strong> ใช่หรือไม่?`,
    icon:  'warning',
    showCancelButton:   true,
    confirmButtonColor: '#EF4444',
    cancelButtonColor:  '#6c757d',
    confirmButtonText:  '<i class="fas fa-trash me-1"></i>ลบเลย',
    cancelButtonText:   'ยกเลิก',
    customClass: { popup: 'rounded-4' },
  }).then(r => {
    if (!r.isConfirmed) return;
    $.post('api/students.php', { action:'delete', id }, function (res) {
      if (res.success) { toast('success', res.message); loadStudents(); }
      else             { toast('error', res.message); }
    }, 'json').fail(() => toast('error', 'เกิดข้อผิดพลาด'));
  });
}

/* ─── Export CSV ────────────────────────────────────────── */
function exportCSV() {
  const params = new URLSearchParams({
    action:'list', search:$('#filter-search').val(),
    faculty_id:$('#filter-faculty').val(), status:$('#filter-status').val(),
    year_of_study:$('#filter-year').val(),
  });
  $.getJSON('api/students.php?' + params, function (res) {
    if (!res.success || !res.data.students.length) { toast('warning','ไม่มีข้อมูลสำหรับ Export'); return; }
    const hdrs = ['รหัสนักศึกษา','คำนำหน้า','ชื่อ','นามสกุล','First Name','Last Name',
                  'คณะ','สาขาวิชา','ชั้นปี','ปีที่เข้า','เพศ','อีเมล','โทรศัพท์','GPA','สถานะ'];
    const rows = res.data.students.map(s => [
      s.student_id, s.prefix, s.firstname, s.lastname,
      s.firstname_en||'', s.lastname_en||'',
      s.faculty_name||'', s.department_name||'',
      s.year_of_study, s.admission_year||'',
      GENDER[s.gender]||s.gender, s.email||'', s.phone||'',
      parseFloat(s.gpa||0).toFixed(2),
      STATUS[s.status]?.label || s.status,
    ].map(v => `"${String(v).replace(/"/g,'""')}"`).join(','));

    const blob = new Blob(['\uFEFF' + [hdrs.join(','),...rows].join('\n')],
                          { type:'text/csv;charset=utf-8;' });
    const a = Object.assign(document.createElement('a'),
              { href:URL.createObjectURL(blob), download:'students_ssru.csv' });
    document.body.appendChild(a); a.click(); a.remove();
  });
}

/* ─── Toast ─────────────────────────────────────────────── */
function toast(icon, title) {
  Swal.fire({ icon, title, toast:true, position:'top-end',
              timer:2600, timerProgressBar:true, showConfirmButton:false });
}
</script>
</body>
</html>
