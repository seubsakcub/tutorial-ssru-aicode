<?php
require_once 'config/session.php';
if (isLoggedIn()) { header('Location: dashboard.php'); exit; }
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>เข้าสู่ระบบ | SSRU Student Management</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-page">

  <!-- LEFT PANEL -->
  <div class="login-left">
    <div class="login-left-content">
      <div class="login-left-logo">
        <i class="fas fa-graduation-cap"></i>
      </div>
      <h2>ระบบจัดการ<br>ข้อมูลนักศึกษา</h2>
      <p>มหาวิทยาลัยราชภัฎสวนสุนันทา<br>Suan Sunandha Rajabhat University</p>

      <div class="login-feature">
        <div class="feat-icon"><i class="fas fa-users"></i></div>
        <span>จัดการข้อมูลนักศึกษาได้ครบถ้วน</span>
      </div>
      <div class="login-feature">
        <div class="feat-icon"><i class="fas fa-chart-bar"></i></div>
        <span>Dashboard สรุปผลแบบ Real-time</span>
      </div>
      <div class="login-feature">
        <div class="feat-icon"><i class="fas fa-shield-alt"></i></div>
        <span>ระบบปลอดภัย สำหรับเจ้าหน้าที่</span>
      </div>
    </div>
  </div>

  <!-- RIGHT PANEL -->
  <div class="login-right">
    <div class="login-form-box">

      <div class="logo-sm">
        <i class="fas fa-graduation-cap"></i>
      </div>
      <h4>ยินดีต้อนรับ</h4>
      <p class="sub">กรุณาเข้าสู่ระบบเพื่อดำเนินการต่อ</p>

      <div id="alert-box" class="d-none mb-3"></div>

      <form id="login-form" autocomplete="off">
        <div class="mb-3">
          <label class="form-label">ชื่อผู้ใช้งาน</label>
          <div class="input-icon-wrap">
            <i class="fas fa-user icon"></i>
            <input type="text" id="username" name="username"
                   class="form-control" placeholder="กรอก Username" required autofocus>
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label">รหัสผ่าน</label>
          <div class="input-icon-wrap has-right">
            <i class="fas fa-lock icon"></i>
            <input type="password" id="password" name="password"
                   class="form-control" placeholder="กรอก Password" required>
            <button type="button" class="icon-right" id="toggle-pw" tabindex="-1">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-login" id="btn-login">
          <span class="btn-text"><i class="fas fa-sign-in-alt me-2"></i>เข้าสู่ระบบ</span>
          <span class="btn-loading d-none">
            <span class="spinner-border spinner-border-sm me-2"></span>กำลังเข้าสู่ระบบ...
          </span>
        </button>
      </form>

      <p class="text-center mt-4 mb-0" style="color:var(--subtle);font-size:.78rem">
        <i class="fas fa-shield-alt me-1"></i>
        ระบบนี้สำหรับเจ้าหน้าที่ที่ได้รับอนุญาตเท่านั้น
      </p>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(function () {
  $('#toggle-pw').on('click', function () {
    const pw = $('#password'), icon = $(this).find('i');
    const isHide = pw.attr('type') === 'password';
    pw.attr('type', isHide ? 'text' : 'password');
    icon.toggleClass('fa-eye', !isHide).toggleClass('fa-eye-slash', isHide);
  });

  $('#login-form').on('submit', function (e) {
    e.preventDefault();
    const btn = $('#btn-login');
    btn.find('.btn-text').addClass('d-none');
    btn.find('.btn-loading').removeClass('d-none');
    btn.prop('disabled', true);
    $('#alert-box').addClass('d-none');

    $.ajax({
      url: 'api/auth.php',
      method: 'POST',
      data: { action:'login', username: $('#username').val(), password: $('#password').val() },
      dataType: 'json',
      success(res) {
        if (res.success) {
          $('#alert-box').removeClass('d-none')
            .html('<div class="alert alert-success mb-0 py-2"><i class="fas fa-check-circle me-2"></i>' + res.message + '</div>');
          setTimeout(() => { location.href = res.data?.redirect || 'dashboard.php'; }, 600);
        } else {
          showError(res.message);
        }
      },
      error() { showError('เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง'); },
    });
  });

  function showError(msg) {
    $('#alert-box').removeClass('d-none')
      .html('<div class="alert alert-danger mb-0 py-2"><i class="fas fa-exclamation-circle me-2"></i>' + msg + '</div>');
    const btn = $('#btn-login');
    btn.find('.btn-text').removeClass('d-none');
    btn.find('.btn-loading').addClass('d-none');
    btn.prop('disabled', false);
  }
});
</script>
</body>
</html>
