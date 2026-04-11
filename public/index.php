<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fil">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>OLSHCO | Marketing Tracker v2</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<script src="https://accounts.google.com/gsi/client" async defer></script>
<style>
:root{--maroon:#800000;--maroon-d:#5a0000;--user-accent:#1e40af;--user-accent-d:#1e3a8a;}
*{font-family:'Inter',sans-serif;box-sizing:border-box;margin:0;padding:0;}
body{background:#f1f5f9;}
body.dark-mode{background:#0f172a!important;}
body.dark-mode #sidebar{background:linear-gradient(180deg,#1a0000 0%,#0d0000 100%)!important;}
body.dark-mode .topbar{background:#1e293b!important;border-bottom-color:#334155!important;}
body.dark-mode .card{background:#1e293b!important;color:#e2e8f0!important;}
body.dark-mode .stat-card{background:#1e293b!important;color:#e2e8f0!important;}
body.dark-mode .content{background:#0f172a;}
body.dark-mode #main{background:#0f172a;}
body.dark-mode .inp{background:#1e293b!important;border-color:#334155!important;color:#e2e8f0!important;}
body.dark-mode .inp:focus{border-color:#800000!important;}
body.dark-mode .tbl td{border-bottom-color:#334155!important;color:#cbd5e1;}
body.dark-mode .tbl tr:hover td{background:#2d1010!important;}
body.dark-mode .tbl tfoot td{background:#2d1010!important;}
body.dark-mode .ann-card{background:#1e293b!important;color:#e2e8f0!important;}
body.dark-mode .trend-card{background:#1e293b!important;}
body.dark-mode .trend-title{color:#e2e8f0!important;}
body.dark-mode .user-card{background:#1e293b!important;}
body.dark-mode #notif-panel{background:#1e293b!important;border-color:#334155!important;}
body.dark-mode .notif-item{border-bottom-color:#334155!important;}
body.dark-mode .notif-item:hover{background:#2d3748!important;}
body.dark-mode .notif-item.unread{background:#2d1010!important;}
body.dark-mode .sec-hdr{background:#5a0000!important;}
body.dark-mode #pg-title{color:#f1f5f9!important;}
body.dark-mode #pg-sub{color:#94a3b8!important;}
body.dark-mode .fsel{background:#1e293b!important;border-color:#334155!important;color:#e2e8f0!important;}
body.dark-mode .log-row{color:#cbd5e1;}
body.dark-mode .modal{background:#1e293b!important;color:#e2e8f0!important;}
body.user-view.dark-mode #sidebar{background:linear-gradient(180deg,#0f1f4a 0%,#060d1f 100%)!important;}
#dm-btn{background:none;border:1px solid #e2e8f0;color:#64748b;padding:6px 11px;border-radius:8px;cursor:pointer;font-size:12px;font-weight:600;transition:all .2s;display:flex;align-items:center;gap:5px;}
body.dark-mode #dm-btn{background:rgba(255,255,255,.1);color:#e2e8f0;border-color:rgba(255,255,255,.2);}
/* USER THEME — applied when body has class "user-view" */
body.user-view #sidebar{background:linear-gradient(180deg,#1e3a8a 0%,#0f172a 100%)!important;}
body.user-view .tbl th{background:#1e3a8a!important;}
body.user-view .tbl th:hover{background:#1e40af!important;}
body.user-view .stat-card{border-left-color:#1e40af!important;}
body.user-view .sec-hdr{background:#1e3a8a!important;}
body.user-view .inp:focus{border-color:#1e40af!important;box-shadow:0 0 0 3px rgba(30,64,175,.1)!important;}
body.user-view .btn-primary{background:#1e40af!important;}
body.user-view .btn-primary:hover{background:#1e3a8a!important;}
body.user-view .btn-outline{color:#1e40af!important;border-color:#1e40af!important;}
body.user-view .btn-outline:hover{background:#1e40af!important;color:#fff!important;}
body.user-view .topbar{border-bottom:3px solid #1e40af!important;}
body.user-view .progress-fill{background:#1e40af!important;}
body.user-view ::-webkit-scrollbar-thumb{background:#1e40af!important;}
body.user-view .ann-card{border-left-color:#1e40af!important;}
body.user-view .log-dot{background:#1e40af!important;}
body.user-view #notif-panel .notif-dot{background:#1e40af!important;}
body.user-view .notif-item.unread{background:#eff6ff!important;}
body.user-view .toast{border-left-color:#1e40af!important;}
/* User role badge in topbar */
.user-role-tag{background:#1e40af;color:#fff;font-size:10px;font-weight:700;padding:2px 9px;border-radius:20px;margin-left:6px;}
.admin-role-tag{background:#800000;color:#fff;font-size:10px;font-weight:700;padding:2px 9px;border-radius:20px;margin-left:6px;}
/* Visit calendar styles */
.cal-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:4px;}
.cal-day{border-radius:8px;padding:6px;min-height:72px;background:#f8fafc;border:1px solid #f1f5f9;font-size:11px;}
.cal-day.today{background:#fef2f2;border-color:#800000;}
.cal-day.other-month{opacity:.4;}
.cal-day-num{font-weight:700;color:#374151;font-size:12px;margin-bottom:3px;}
.cal-visit{border-radius:4px;padding:2px 5px;margin-bottom:2px;font-size:10px;font-weight:600;cursor:pointer;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.cv-planned{background:#dbeafe;color:#1e40af;}
.cv-completed{background:#dcfce7;color:#166534;}
.cv-cancelled{background:#fee2e2;color:#991b1b;}
/* Session timeout warning */
#session-warn{position:fixed;top:0;left:0;right:0;background:#d97706;color:#fff;padding:10px 20px;text-align:center;font-size:13px;font-weight:700;z-index:9999;display:none;}
/* Reset password modal */
#reset-modal-wrap{position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;display:none;align-items:center;justify-content:center;backdrop-filter:blur(4px);}
#login-page{min-height:100vh;background:url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1920&q=80')center/cover;display:flex;align-items:center;justify-content:center;}
.glass{background:rgba(255,255,255,.12);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);border:1px solid rgba(255,255,255,.22);border-radius:22px;box-shadow:0 32px 64px rgba(0,0,0,.55);}
#sidebar{width:256px;height:100vh;background:linear-gradient(180deg,#800000 0%,#4d0000 100%);position:fixed;left:0;top:0;z-index:50;display:flex;flex-direction:column;transition:transform .3s ease;overflow:hidden;}
.nav-item{display:flex;align-items:center;gap:11px;padding:11px 18px;color:rgba(255,255,255,.72);cursor:pointer;border-radius:9px;margin:2px 10px;transition:all .2s;font-size:13.5px;font-weight:500;position:relative;}
.nav-item:hover,.nav-item.active{background:rgba(255,255,255,.16);color:#fff;}
.nav-item.active::before{content:'';position:absolute;left:0;top:20%;height:60%;width:3px;background:#fff;border-radius:0 3px 3px 0;margin-left:-10px;}
#main{margin-left:256px;min-height:100vh;transition:margin .3s;}
.topbar{background:#fff;border-bottom:1px solid #e2e8f0;padding:13px 24px;display:flex;align-items:center;gap:12px;position:sticky;top:0;z-index:30;box-shadow:0 1px 4px rgba(0,0,0,.06);}
.content{padding:22px 24px;}
.card{background:#fff;border-radius:14px;box-shadow:0 1px 3px rgba(0,0,0,.07);overflow:hidden;}
.stat-card{background:#fff;border-radius:13px;padding:18px 20px;box-shadow:0 1px 4px rgba(0,0,0,.07);border-left:4px solid var(--maroon);transition:transform .2s,box-shadow .2s;}
.stat-card:hover{transform:translateY(-3px);box-shadow:0 6px 16px rgba(0,0,0,.12);}
.tbl{width:100%;border-collapse:collapse;font-size:13px;}
.tbl th{background:#7f1d1d;color:#fff;padding:11px 13px;text-align:left;font-size:11.5px;font-weight:700;cursor:pointer;user-select:none;white-space:nowrap;}
.tbl th:hover{background:#991b1b;}
.tbl td{padding:10px 13px;border-bottom:1px solid #f1f5f9;vertical-align:middle;}
.tbl tr:hover td{background:#fff5f5;}
.tbl tr.selected td{background:#fef2f2;}
.tbl .num{text-align:right;font-weight:600;font-variant-numeric:tabular-nums;}
.tbl tfoot td{background:#fef2f2;font-weight:700;border-top:2px solid #800000;}
.badge{padding:3px 9px;border-radius:20px;font-size:11px;font-weight:700;display:inline-block;}
.b-active{background:#dcfce7;color:#166534;}
.b-inactive{background:#fee2e2;color:#991b1b;}
.b-admin{background:#fef9c3;color:#854d0e;}
.b-user{background:#e0f2fe;color:#075985;}
.b-high{background:#fef3c7;color:#92400e;}
.b-urgent{background:#fee2e2;color:#991b1b;}
.b-normal{background:#f1f5f9;color:#475569;}
.inp{width:100%;border:1.5px solid #e2e8f0;border-radius:9px;padding:9px 12px;font-size:13.5px;outline:none;transition:border .2s,box-shadow .2s;background:#fff;}
.inp:focus{border-color:#800000;box-shadow:0 0 0 3px rgba(128,0,0,.09);}
.inp-sm{padding:7px 10px;font-size:12.5px;}
.btn{display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:9px;cursor:pointer;font-size:13px;font-weight:600;border:none;transition:all .2s;}
.btn-primary{background:#800000;color:#fff;}.btn-primary:hover{background:#5a0000;}
.btn-outline{background:transparent;color:#800000;border:1.5px solid #800000;}.btn-outline:hover{background:#800000;color:#fff;}
.btn-ghost{background:transparent;color:#64748b;border:none;padding:7px 10px;}.btn-ghost:hover{background:#f1f5f9;color:#1e293b;}
.btn-danger{background:#dc2626;color:#fff;}.btn-danger:hover{background:#b91c1c;}
.btn-sm{padding:6px 11px;font-size:12px;}
.btn:disabled{opacity:.5;cursor:not-allowed;}
#toast-wrap{position:fixed;top:18px;right:18px;z-index:9999;display:flex;flex-direction:column;gap:8px;pointer-events:none;}
.toast{background:#fff;border-radius:11px;padding:13px 16px;box-shadow:0 10px 32px rgba(0,0,0,.18);min-width:270px;max-width:340px;display:flex;align-items:flex-start;gap:10px;font-size:13px;animation:tIn .3s ease;pointer-events:all;border-left:4px solid #800000;}
.toast.success{border-color:#16a34a;}.toast.error{border-color:#dc2626;}.toast.info{border-color:#2563eb;}.toast.warning{border-color:#d97706;}
@keyframes tIn{from{transform:translateX(110%);opacity:0}to{transform:translateX(0);opacity:1}}
@keyframes tOut{to{transform:translateX(110%);opacity:0}}
.overlay{position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:200;display:flex;align-items:center;justify-content:center;backdrop-filter:blur(4px);}
.modal{background:#fff;border-radius:18px;padding:26px;width:90%;max-width:540px;max-height:90vh;overflow-y:auto;}
#notif-panel{position:absolute;right:0;top:calc(100% + 8px);background:#fff;border-radius:14px;box-shadow:0 12px 40px rgba(0,0,0,.18);width:340px;max-height:480px;overflow-y:auto;z-index:100;border:1px solid #e2e8f0;}
.notif-item{padding:12px 16px;border-bottom:1px solid #f1f5f9;cursor:pointer;transition:background .15s;}
.notif-item:hover{background:#f8fafc;}
.notif-item.unread{background:#fff5f5;}
.notif-dot{width:8px;height:8px;background:#800000;border-radius:50%;flex-shrink:0;margin-top:5px;}
.sec-hdr{background:#7f1d1d;color:#fff;padding:12px 18px;font-weight:700;font-size:13.5px;display:flex;align-items:center;gap:8px;}
/* rc-box styles now inline for clickability fix */
.avatar-wrap{position:relative;display:inline-block;cursor:pointer;}
.avatar-wrap:hover .avatar-overlay{opacity:1;}
.avatar-overlay{position:absolute;inset:0;background:rgba(0,0,0,.45);border-radius:50%;display:flex;align-items:center;justify-content:center;opacity:0;transition:opacity .2s;}
.progress-bar{height:6px;background:#f1f5f9;border-radius:3px;overflow:hidden;}
.progress-fill{height:100%;background:#800000;border-radius:3px;transition:width .6s ease;}
::-webkit-scrollbar{width:5px;height:5px;}
::-webkit-scrollbar-track{background:#f8fafc;}
::-webkit-scrollbar-thumb{background:#800000;border-radius:3px;}
.spin{width:18px;height:18px;border:2px solid #e2e8f0;border-top-color:#800000;border-radius:50%;animation:sA .7s linear infinite;display:inline-block;}
@keyframes sA{to{transform:rotate(360deg)}}
#sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:40;}
@media(max-width:768px){#main{margin-left:0;}#sidebar{transform:translateX(-100%);}#sidebar.open{transform:translateX(0);}#sidebar-overlay.show{display:block;}}
.tab-content{display:none;}.tab-content.active{display:block;}
.fade-in{animation:fI .3s ease;}
@keyframes fI{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
.ann-card{border-radius:11px;padding:16px;margin-bottom:12px;border-left:4px solid #800000;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,.06);}
.ann-card.urgent{border-color:#dc2626;background:#fff5f5;}
.ann-card.high{border-color:#d97706;background:#fffbeb;}
.log-row{display:flex;gap:12px;padding-bottom:14px;}
.log-dot{width:10px;height:10px;background:#800000;border-radius:50%;margin-top:4px;flex-shrink:0;}
.user-card{background:#fff;border-radius:12px;padding:16px;box-shadow:0 1px 4px rgba(0,0,0,.07);display:flex;align-items:center;gap:14px;}
.trend-card{background:#fff;border-radius:12px;padding:14px 16px;box-shadow:0 1px 4px rgba(0,0,0,.07);}
.trend-title{font-size:12.5px;font-weight:700;color:#374151;margin-bottom:10px;}
.fsel{border:1.5px solid #e2e8f0;border-radius:9px;padding:8px 14px;font-size:13px;font-weight:600;color:#374151;background:#fff;cursor:pointer;outline:none;}
.fsel:focus{border-color:#800000;}
</style>
</head>
<body>
<div id="toast-wrap"></div>
<div id="sidebar-overlay" onclick="closeSidebar()"></div>
<!-- SESSION TIMEOUT WARNING -->
<div id="session-warn">
  ⚠️ Session expiring in <span id="sess-countdown">60</span> seconds due to inactivity.
  <button onclick="keepAlive()" style="background:#fff;color:#d97706;border:none;padding:4px 14px;border-radius:6px;cursor:pointer;font-weight:700;margin-left:12px;">Stay Logged In</button>
</div>
<!-- RESET PASSWORD MODAL (shown via URL token) -->
<div id="reset-modal-wrap">
  <div style="background:#fff;border-radius:18px;padding:32px;width:90%;max-width:420px;">
    <div style="text-align:center;margin-bottom:20px;">
      <div style="width:52px;height:52px;background:#fef2f2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;">
        <i data-lucide="key" style="width:24px;height:24px;color:#800000;"></i>
      </div>
      <div style="font-size:18px;font-weight:800;color:#0f172a;">Reset Password</div>
      <div style="font-size:12px;color:#94a3b8;margin-top:4px;">Enter your new password below</div>
    </div>
    <input type="hidden" id="reset-token"/>
    <div style="margin-bottom:11px;"><label style="font-size:11.5px;font-weight:700;color:#374151;">NEW PASSWORD</label>
      <input id="rp-new" type="password" class="inp" style="margin-top:5px;" placeholder="Min. 6 characters"/></div>
    <div style="margin-bottom:18px;"><label style="font-size:11.5px;font-weight:700;color:#374151;">CONFIRM PASSWORD</label>
      <input id="rp-con" type="password" class="inp" style="margin-top:5px;" placeholder="Repeat password"/></div>
    <button onclick="doResetPassword()" class="btn btn-primary" style="width:100%;justify-content:center;">
      <i data-lucide="lock" style="width:15px;height:15px;"></i> Reset Password
    </button>
  </div>
</div>

<!-- CUSTOM CONFIRM DIALOG -->
<div id="cdlg" class="overlay" style="display:none;">
  <div class="modal" style="max-width:420px;text-align:center;padding:32px 28px;">
    <div id="cdlg-icon" style="width:60px;height:60px;background:#fee2e2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
      <i data-lucide="trash-2" style="width:28px;height:28px;color:#dc2626;"></i>
    </div>
    <div id="cdlg-title" style="font-size:18px;font-weight:800;color:#0f172a;margin-bottom:8px;"></div>
    <div id="cdlg-msg" style="font-size:13.5px;color:#64748b;line-height:1.6;margin-bottom:20px;"></div>
    <div id="cdlg-warn" style="background:#fff5f5;border:1px solid #fecaca;border-radius:8px;padding:10px 14px;font-size:12.5px;color:#991b1b;margin-bottom:20px;display:none;">
      <strong>⚠️ Warning:</strong> This action <strong>cannot be undone</strong>. The record will be permanently removed.
    </div>
    <div style="display:flex;gap:10px;justify-content:center;">
      <button onclick="closeModal('cdlg')" class="btn btn-outline" style="min-width:110px;">Cancel</button>
      <button id="cdlg-ok" class="btn btn-danger" style="min-width:110px;"><i data-lucide="trash-2" style="width:14px;height:14px;"></i>Delete</button>
    </div>
  </div>
</div>

<!-- LOGIN PAGE -->
<div id="login-page">
  <div class="glass" style="width:410px;max-width:95vw;padding:36px 32px;">
    <div style="text-align:center;margin-bottom:22px;">
      <div style="width:58px;height:58px;background:rgba(255,255,255,.18);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;border:2px solid rgba(255,255,255,.3);">
        <i data-lucide="graduation-cap" style="width:28px;height:28px;color:#fff;"></i>
      </div>
      <div style="color:#fff;font-size:22px;font-weight:900;letter-spacing:-.3px;">OLSHCO</div>
      <div style="color:rgba(255,255,255,.6);font-size:12px;margin-top:2px;">Marketing Tracker System v2</div>
    </div>
    <div style="display:flex;background:rgba(0,0,0,.18);border-radius:9px;margin-bottom:20px;padding:3px;gap:3px;">
      <button onclick="authTab('login')" id="atl" style="flex:1;padding:8px;border:none;border-radius:7px;font-size:13px;font-weight:700;cursor:pointer;background:#800000;color:#fff;transition:all .2s;">Sign In</button>
      <button onclick="authTab('register')" id="atr" style="flex:1;padding:8px;border:none;background:transparent;color:rgba(255,255,255,.65);font-size:13px;font-weight:700;cursor:pointer;border-radius:7px;transition:all .2s;">Register</button>
    </div>
    <!-- LOGIN FORM -->
    <div id="lf">
      <div style="margin-bottom:13px;"><label style="color:rgba(255,255,255,.8);font-size:11px;font-weight:700;letter-spacing:.5px;">EMAIL ADDRESS</label>
        <input id="li-email" type="email" placeholder="you@olshco.edu" class="inp" style="background:rgba(255,255,255,.88);margin-top:5px;" autocomplete="email"/></div>
      <div style="margin-bottom:14px;"><label style="color:rgba(255,255,255,.8);font-size:11px;font-weight:700;letter-spacing:.5px;">PASSWORD</label>
        <input id="li-pass" type="password" placeholder="••••••••" class="inp" style="background:rgba(255,255,255,.88);margin-top:5px;" autocomplete="current-password"/></div>
      <!-- Remember Me -->
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
          <input type="checkbox" id="li-remember" style="width:15px;height:15px;accent-color:#800000;cursor:pointer;"/>
          <span style="color:rgba(255,255,255,.8);font-size:12.5px;font-weight:600;">Remember me</span>
        </label>
        <span style="color:rgba(255,255,255,.45);font-size:10.5px;">Stays logged in for 7 days</span>
      </div>
      <!-- reCAPTCHA — fixed z-index and pointer events -->
      <div id="rc-box" style="border:1.5px solid #e2e8f0;border-radius:9px;padding:11px 14px;display:flex;align-items:center;gap:12px;background:rgba(255,255,255,.92);cursor:pointer;user-select:none;transition:border .2s;position:relative;z-index:10;" onclick="doRC()">
        <div id="rc-chk" style="width:22px;height:22px;border:2px solid #bbb;border-radius:4px;display:flex;align-items:center;justify-content:center;background:#fff;flex-shrink:0;transition:all .2s;"><div id="rc-in"></div></div>
        <span style="font-size:13px;color:#374151;font-weight:600;" id="rc-txt">I'm not a robot</span>
        <div style="margin-left:auto;text-align:center;opacity:.7;font-size:9px;color:#6b7280;">reCAPTCHA<br>Privacy · Terms</div>
      </div>
      <button onclick="doLogin()" id="li-btn" class="btn btn-primary" style="width:100%;margin-top:14px;justify-content:center;font-size:14px;" disabled>
        <i data-lucide="log-in" style="width:16px;height:16px;"></i> Sign In
      </button>
      <div style="text-align:center;margin-top:10px;">
        <button onclick="authTab('forgot')" style="background:none;border:none;color:rgba(255,255,255,.6);font-size:12px;cursor:pointer;text-decoration:underline;">Forgot Password?</button>
      </div>
      <!-- Divider -->
      <div style="display:flex;align-items:center;gap:10px;margin:14px 0 10px;">
        <div style="flex:1;height:1px;background:rgba(255,255,255,.2);"></div>
        <span style="color:rgba(255,255,255,.45);font-size:11px;font-weight:600;">OR</span>
        <div style="flex:1;height:1px;background:rgba(255,255,255,.2);"></div>
      </div>
      <!-- Google Sign In — functional via Google Identity Services -->
      <div id="google-btn-wrap" style="width:100%;">
        <div id="g_id_onload"
          data-client_id="YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com"
          data-context="signin"
          data-ux_mode="popup"
          data-callback="handleGoogleLogin"
          data-auto_prompt="false">
        </div>
        <div class="g_id_signin"
          data-type="standard"
          data-shape="rectangular"
          data-theme="outline"
          data-text="signin_with"
          data-size="large"
          data-logo_alignment="left"
          data-width="346">
        </div>
      </div>
    </div>
    <!-- FORGOT PASSWORD FORM -->
    <div id="ff" style="display:none;">
      <div style="text-align:center;margin-bottom:16px;">
        <i data-lucide="mail" style="width:32px;height:32px;color:rgba(255,255,255,.7);margin:0 auto;display:block;"></i>
        <div style="color:rgba(255,255,255,.9);font-size:13px;margin-top:8px;">Enter your registered email and we'll send a reset link.</div>
      </div>
      <div style="margin-bottom:14px;"><label style="color:rgba(255,255,255,.8);font-size:11px;font-weight:700;letter-spacing:.5px;">EMAIL ADDRESS</label>
        <input id="fp-email" type="email" class="inp" style="background:rgba(255,255,255,.88);margin-top:5px;" placeholder="you@olshco.edu"/></div>
      <button onclick="doForgot()" class="btn btn-primary" style="width:100%;justify-content:center;">
        <i data-lucide="send" style="width:15px;height:15px;"></i> Send Reset Link
      </button>
      <div style="text-align:center;margin-top:10px;">
        <button onclick="authTab('login')" style="background:none;border:none;color:rgba(255,255,255,.6);font-size:12px;cursor:pointer;text-decoration:underline;">← Back to Login</button>
      </div>
    </div>

    <!-- REGISTER FORM — always creates a "user" account -->
    <div id="rf" style="display:none;">
      <div style="background:rgba(255,255,255,.1);border-radius:8px;padding:10px 12px;margin-bottom:14px;font-size:12px;color:rgba(255,255,255,.8);">
        📋 Registration creates a <strong>User</strong> account. Admin access is assigned by the system admin.
      </div>
      <div style="margin-bottom:11px;"><label style="color:rgba(255,255,255,.8);font-size:11px;font-weight:700;letter-spacing:.5px;">FULL NAME</label>
        <input id="rg-name" type="text" class="inp" style="background:rgba(255,255,255,.88);margin-top:5px;" placeholder="e.g. Juan dela Cruz"/></div>
      <div style="margin-bottom:11px;"><label style="color:rgba(255,255,255,.8);font-size:11px;font-weight:700;letter-spacing:.5px;">EMAIL</label>
        <input id="rg-email" type="email" class="inp" style="background:rgba(255,255,255,.88);margin-top:5px;"/></div>
      <div style="margin-bottom:16px;"><label style="color:rgba(255,255,255,.8);font-size:11px;font-weight:700;letter-spacing:.5px;">PASSWORD (min. 6 chars)</label>
        <input id="rg-pass" type="password" class="inp" style="background:rgba(255,255,255,.88);margin-top:5px;"/></div>
      <button onclick="doRegister()" class="btn btn-primary" style="width:100%;justify-content:center;">
        <i data-lucide="user-plus" style="width:15px;height:15px;"></i> Create Account
      </button>
    </div>
  </div>
</div>

<!-- MAIN APP -->
<div id="app" style="display:none;">
  <nav id="sidebar">
    <div style="padding:18px 14px 14px;border-bottom:1px solid rgba(255,255,255,.1);">
      <div style="display:flex;align-items:center;gap:9px;">
        <div style="width:34px;height:34px;background:rgba(255,255,255,.18);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <i data-lucide="graduation-cap" style="width:18px;height:18px;color:#fff;"></i>
        </div>
        <div><div style="color:#fff;font-weight:900;font-size:15px;">OLSHCO</div><div style="color:rgba(255,255,255,.5);font-size:10px;">Marketing Tracker v2</div></div>
      </div>
    </div>
    <div style="flex:1;overflow-y:auto;padding:10px 0;">
      <div style="padding:6px 14px 5px;color:rgba(255,255,255,.35);font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;">Main</div>
      <div class="nav-item active" onclick="go('dashboard')" id="n-dashboard"><i data-lucide="layout-dashboard" style="width:17px;height:17px;"></i>Dashboard</div>
      <div class="nav-item" onclick="go('data')" id="n-data"><i data-lucide="table-2" style="width:17px;height:17px;"></i>Enrollment Data</div>
      <div class="nav-item" onclick="go('announcements')" id="n-announcements"><i data-lucide="megaphone" style="width:17px;height:17px;"></i>Announcements</div>
      <div class="nav-item" onclick="go('visits')" id="n-visits"><i data-lucide="calendar-check" style="width:17px;height:17px;"></i>School Visits</div>
      <div style="padding:10px 14px 5px;color:rgba(255,255,255,.35);font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;">Account</div>
      <div class="nav-item" onclick="go('settings')" id="n-settings"><i data-lucide="settings-2" style="width:17px;height:17px;"></i>Settings</div>
      <div class="nav-item" id="n-reports" onclick="go('reports')" style="display:none;"><i data-lucide="bar-chart-3" style="width:17px;height:17px;"></i>Reports</div>
      <div class="nav-item" id="n-admin" onclick="go('admin')" style="display:none;"><i data-lucide="shield-check" style="width:17px;height:17px;"></i>Admin Panel</div>
    </div>
    <div style="padding:14px;border-top:1px solid rgba(255,255,255,.1);">
      <div style="display:flex;align-items:center;gap:9px;margin-bottom:10px;">
        <img id="sb-avatar" src="" style="width:36px;height:36px;border-radius:50%;border:2px solid rgba(255,255,255,.28);object-fit:cover;" alt=""/>
        <div style="flex:1;overflow:hidden;">
          <div id="sb-name" style="color:#fff;font-size:13px;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"></div>
          <div id="sb-role" style="color:rgba(255,255,255,.5);font-size:11px;"></div>
        </div>
      </div>
      <button onclick="doLogout()" style="width:100%;background:rgba(255,255,255,.09);border:none;color:rgba(255,255,255,.75);border-radius:7px;padding:7px;cursor:pointer;font-size:12.5px;font-weight:600;display:flex;align-items:center;justify-content:center;gap:6px;transition:background .2s;" onmouseover="this.style.background='rgba(255,255,255,.18)'" onmouseout="this.style.background='rgba(255,255,255,.09)'">
        <i data-lucide="log-out" style="width:14px;height:14px;"></i> Logout
      </button>
    </div>
  </nav>

  <div id="main">
    <div class="topbar">
      <button id="ham" onclick="toggleSidebar()" style="display:none;background:none;border:none;cursor:pointer;padding:4px;"><i data-lucide="menu" style="width:22px;height:22px;color:#800000;"></i></button>
      <div style="flex:1;">
        <div id="pg-title" style="font-size:17px;font-weight:800;color:#0f172a;"></div>
        <div id="pg-sub" style="font-size:11.5px;color:#94a3b8;margin-top:1px;"></div>
      </div>
      <div id="clock" style="font-size:12px;color:#64748b;font-weight:600;"></div>
      <button id="dm-btn" onclick="toggleDarkMode()" title="Toggle Dark Mode">
        <i id="dm-icon" data-lucide="moon" style="width:14px;height:14px;"></i>
        <span id="dm-lbl">Dark</span>
      </button>
      <button onclick="downloadPDF(this)" title="Download PDF Report" style="background:none;border:1px solid #e2e8f0;cursor:pointer;padding:6px 11px;border-radius:8px;display:flex;align-items:center;gap:5px;color:#64748b;font-size:12px;font-weight:600;transition:background .2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='none'">
        <i data-lucide="file-down" style="width:14px;height:14px;"></i>PDF
      </button>
      <div style="position:relative;" id="notif-wrap">
        <button onclick="toggleNP()" style="background:none;border:none;cursor:pointer;padding:6px;position:relative;border-radius:9px;transition:background .2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='none'">
          <i data-lucide="bell" style="width:20px;height:20px;color:#64748b;"></i>
          <div id="notif-badge" style="display:none;position:absolute;top:3px;right:3px;background:#dc2626;color:#fff;font-size:9px;font-weight:700;width:16px;height:16px;border-radius:50%;align-items:center;justify-content:center;"></div>
        </button>
        <div id="notif-panel" style="display:none;">
          <div style="padding:13px 16px 10px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;">
            <span style="font-weight:700;font-size:14px;color:#0f172a;">Notifications</span>
            <div style="display:flex;gap:4px;">
              <button onclick="markRead()" class="btn btn-ghost btn-sm">Mark read</button>
              <button onclick="clearNP()" class="btn btn-ghost btn-sm">Clear</button>
            </div>
          </div>
          <div id="notif-list" style="max-height:360px;overflow-y:auto;"></div>
        </div>
      </div>
      <div id="tb-role-tag"></div>
      <img id="tb-avatar" src="" style="width:32px;height:32px;border-radius:50%;border:2px solid #800000;object-fit:cover;" alt=""/>
    </div>

    <div class="content">

      <!-- DASHBOARD -->
      <div id="tab-dashboard" class="tab-content active fade-in">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:18px;">
          <div class="stat-card"><div style="display:flex;justify-content:space-between;">
            <div><div style="font-size:10.5px;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Total Students</div>
            <div id="ds-total" style="font-size:30px;font-weight:900;color:#0f172a;margin-top:3px;">—</div>
            <div style="font-size:11px;color:#94a3b8;">All schools combined</div></div>
            <div style="background:#fee2e2;padding:10px;border-radius:10px;align-self:flex-start;"><i data-lucide="users" style="width:20px;height:20px;color:#800000;"></i></div>
          </div></div>
          <div class="stat-card"><div style="display:flex;justify-content:space-between;">
            <div><div style="font-size:10.5px;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Active Schools</div>
            <div id="ds-schools" style="font-size:30px;font-weight:900;color:#0f172a;margin-top:3px;">—</div>
            <div style="font-size:11px;color:#94a3b8;">Currently active</div></div>
            <div style="background:#fee2e2;padding:10px;border-radius:10px;align-self:flex-start;"><i data-lucide="building-2" style="width:20px;height:20px;color:#800000;"></i></div>
          </div></div>
          <div class="stat-card"><div style="display:flex;justify-content:space-between;">
            <div><div style="font-size:10.5px;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">BSIT Enrollees</div>
            <div id="ds-bsit" style="font-size:30px;font-weight:900;color:#0f172a;margin-top:3px;">—</div>
            <div class="progress-bar" style="margin-top:6px;width:120px;"><div id="pb-bsit" class="progress-fill"></div></div></div>
            <div style="background:#fee2e2;padding:10px;border-radius:10px;align-self:flex-start;"><i data-lucide="monitor" style="width:20px;height:20px;color:#800000;"></i></div>
          </div></div>
          <div class="stat-card"><div style="display:flex;justify-content:space-between;">
            <div><div style="font-size:10.5px;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">BSHM Enrollees</div>
            <div id="ds-bshm" style="font-size:30px;font-weight:900;color:#0f172a;margin-top:3px;">—</div>
            <div class="progress-bar" style="margin-top:6px;width:120px;"><div id="pb-bshm" class="progress-fill"></div></div></div>
            <div style="background:#fee2e2;padding:10px;border-radius:10px;align-self:flex-start;"><i data-lucide="utensils" style="width:20px;height:20px;color:#800000;"></i></div>
          </div></div>
        </div>

        <!-- Weather + AI -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
          <div style="background:linear-gradient(135deg,#800000,#b91c1c);border-radius:14px;padding:18px;color:#fff;">
            <div style="font-size:11px;opacity:.7;margin-bottom:2px;">🌤️ Current Weather — Laguna, PH</div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
              <div><div style="font-size:38px;font-weight:900;">28°C</div><div style="font-size:13px;opacity:.85;">Partly Cloudy</div></div>
              <div style="font-size:44px;">⛅</div>
            </div>
            <div style="display:flex;gap:8px;margin-top:12px;">
              <div style="flex:1;background:rgba(255,255,255,.15);border-radius:8px;padding:7px;text-align:center;font-size:11px;"><div style="opacity:.65;">Humidity</div><div style="font-weight:700;">75%</div></div>
              <div style="flex:1;background:rgba(255,255,255,.15);border-radius:8px;padding:7px;text-align:center;font-size:11px;"><div style="opacity:.65;">Wind</div><div style="font-weight:700;">12 km/h</div></div>
              <div style="flex:1;background:rgba(255,255,255,.15);border-radius:8px;padding:7px;text-align:center;font-size:11px;"><div style="opacity:.65;">Feels</div><div style="font-weight:700;">32°C</div></div>
            </div>
          </div>
          <div style="background:linear-gradient(135deg,#1a0000,#3d0000);border-radius:14px;padding:18px;color:#fff;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
              <div><div style="font-size:13.5px;font-weight:700;">✨ AI Insights</div><div style="font-size:10px;opacity:.5;margin-top:1px;">Powered by Claude</div></div>
              <button onclick="getAI()" id="ai-btn" style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);color:#fff;padding:7px 13px;border-radius:8px;cursor:pointer;font-size:11.5px;font-weight:700;display:flex;align-items:center;gap:5px;">
                <i data-lucide="sparkles" style="width:13px;height:13px;"></i>Analyze
              </button>
            </div>
            <div id="ai-result" style="font-size:12px;opacity:.8;line-height:1.65;max-height:130px;overflow-y:auto;">
              <span style="opacity:.45;font-style:italic;">Click Analyze to generate AI-powered insights...</span>
            </div>
          </div>
        </div>

        <!-- DATA FILTER & ANALYTICS SECTION -->
        <div class="card" style="margin-bottom:20px;">
          <div style="padding:14px 20px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
            <div style="font-size:15px;font-weight:800;color:#0f172a;">Data Filter</div>
            <select id="dash-year" class="fsel" onchange="onDashYearChange()">
              <option value="all">All Years (Aggregate)</option>
              <option value="2024">2024</option>
              <option value="2025">2025</option>
              <option value="2026">2026</option>
            </select>
          </div>
          <div style="padding:16px 20px;">
            <!-- Row 1: Overall + BSIT + BSCRIM -->
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-bottom:14px;">
              <div class="trend-card">
                <div class="trend-title">Overall Enrollment Trend</div>
                <canvas id="tc-overall" style="max-height:140px;"></canvas>
              </div>
              <div class="trend-card">
                <div class="trend-title" style="color:#2563eb;">BSIT Trend</div>
                <canvas id="tc-bsit" style="max-height:140px;"></canvas>
              </div>
              <div class="trend-card">
                <div class="trend-title" style="color:#16a34a;">BSCRIM Trend</div>
                <canvas id="tc-bscrim" style="max-height:140px;"></canvas>
              </div>
            </div>
            <!-- Row 2: BSHM + BSEDUC + BSOAD -->
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-bottom:20px;">
              <div class="trend-card">
                <div class="trend-title" style="color:#dc2626;">BSHM Trend</div>
                <canvas id="tc-bshm" style="max-height:140px;"></canvas>
              </div>
              <div class="trend-card">
                <div class="trend-title" style="color:#d97706;">BSEDUC Trend</div>
                <canvas id="tc-bseduc" style="max-height:140px;"></canvas>
              </div>
              <div class="trend-card">
                <div class="trend-title" style="color:#7c3aed;">BSOAD Trend</div>
                <canvas id="tc-bsoad" style="max-height:140px;"></canvas>
              </div>
            </div>
            <!-- Row 3: Top 10 stacked bar + Donut -->
            <div style="display:grid;grid-template-columns:3fr 2fr;gap:14px;">
              <div class="trend-card">
                <div class="trend-title" id="top10-lbl">Top 10 Schools by Enrollment (All Years)</div>
                <canvas id="tc-top10" style="max-height:260px;"></canvas>
              </div>
              <div class="trend-card">
                <div class="trend-title" id="dist-lbl">Overall Course Distribution (All Years)</div>
                <canvas id="tc-dist" style="max-height:260px;"></canvas>
              </div>
            </div>
          </div>
        </div>

        <!-- Top Schools Table -->
        <div class="card">
          <div class="sec-hdr"><i data-lucide="trophy" style="width:16px;height:16px;"></i>Top Schools by Enrollment</div>
          <div style="padding:16px;overflow-x:auto;">
            <table class="tbl">
              <thead><tr><th>#</th><th>School Name</th><th class="num">BSIT</th><th class="num">BSCRIM</th><th class="num">BSHM</th><th class="num">BSEDUC</th><th class="num">BSOAD</th><th class="num" style="color:#fca5a5;">Total</th></tr></thead>
              <tbody id="top-tbl"><tr><td colspan="8" style="text-align:center;padding:20px;color:#94a3b8;">Loading...</td></tr></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Year-over-Year Comparison Chart -->
      <div class="card" style="margin-top:20px;">
        <div class="sec-hdr"><i data-lucide="trending-up" style="width:16px;height:16px;"></i>Year-over-Year Enrollment Comparison</div>
        <div style="padding:18px;">
          <div style="font-size:12px;color:#94a3b8;margin-bottom:12px;">Side-by-side comparison of all courses across 2024, 2025, and 2026</div>
          <canvas id="yoy-chart" style="max-height:280px;"></canvas>
        </div>
      </div>
      </div>

      <!-- ENROLLMENT DATA -->
      <div id="tab-data" class="tab-content fade-in">
        <div class="card">
          <div style="padding:14px 18px;border-bottom:1px solid #f1f5f9;display:flex;flex-wrap:wrap;gap:9px;align-items:center;">
            <div style="flex:1;min-width:180px;position:relative;">
              <i data-lucide="search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:15px;height:15px;color:#94a3b8;"></i>
              <input id="sr-inp" type="text" placeholder="Search schools..." class="inp inp-sm" style="padding-left:32px;" oninput="loadSchools()"/>
            </div>
            <select id="yr-fil" class="inp inp-sm" style="width:110px;" onchange="loadSchools()">
              <option value="">All Years</option>
              <option value="2026">2026</option><option value="2025">2025</option><option value="2024">2024</option><option value="2023">2023</option>
            </select>
            <select id="st-fil" class="inp inp-sm" style="width:120px;" onchange="loadSchools()">
              <option value="">All Status</option><option value="active">Active</option><option value="inactive">Inactive</option>
            </select>
            <button id="btn-add-school" onclick="showSchoolModal()" class="btn btn-primary btn-sm" style="display:none;"><i data-lucide="plus" style="width:14px;height:14px;"></i>Add School</button>
            <button onclick="exportCSV()" class="btn btn-outline btn-sm"><i data-lucide="download" style="width:14px;height:14px;"></i>CSV</button>
            <button onclick="printReport()" class="btn btn-outline btn-sm"><i data-lucide="printer" style="width:14px;height:14px;"></i>Print</button>
          </div>
          <div id="bulk-bar" style="display:none;padding:9px 18px;background:#fff5f5;border-bottom:1px solid #fecaca;align-items:center;gap:10px;">
            <span id="bulk-cnt" style="font-size:13px;font-weight:600;color:#374151;"></span>
            <button onclick="bulkDelete()" class="btn btn-danger btn-sm"><i data-lucide="trash-2" style="width:13px;height:13px;"></i>Delete Selected</button>
            <button onclick="clearSel()" class="btn btn-ghost btn-sm">Cancel</button>
          </div>
          <div style="overflow-x:auto;">
            <table class="tbl" id="sch-tbl">
              <thead>
                <tr>
                  <th id="th-chk" style="width:36px;display:none;"><input type="checkbox" id="sel-all" onchange="togSelAll(this)"/></th>
                  <th onclick="sortBy('school_name')"># School Name <span id="si-school_name" style="opacity:.6;">↕</span></th>
                  <th onclick="sortBy('bsit')" class="num">BSIT <span id="si-bsit" style="opacity:.6;">↕</span></th>
                  <th onclick="sortBy('bscrim')" class="num">BSCRIM <span id="si-bscrim" style="opacity:.6;">↕</span></th>
                  <th onclick="sortBy('bshm')" class="num">BSHM <span id="si-bshm" style="opacity:.6;">↕</span></th>
                  <th onclick="sortBy('bseduc')" class="num">BSEDUC <span id="si-bseduc" style="opacity:.6;">↕</span></th>
                  <th onclick="sortBy('bsoad')" class="num">BSOAD <span id="si-bsoad" style="opacity:.6;">↕</span></th>
                  <th onclick="sortBy('total')" class="num" style="color:#fca5a5;">Total <span id="si-total" style="opacity:.6;">↕</span></th>
                  <th onclick="sortBy('year')" class="num">Year <span id="si-year" style="opacity:.6;">↕</span></th>
                  <th onclick="sortBy('status')">Status <span id="si-status" style="opacity:.6;">↕</span></th>
                  <th id="th-act" style="width:80px;display:none;">Actions</th>
                </tr>
              </thead>
              <tbody id="sch-body"><tr><td colspan="10" style="text-align:center;padding:40px;color:#94a3b8;">Loading...</td></tr></tbody>
              <tfoot id="sch-foot"></tfoot>
            </table>
          </div>
          <div id="tbl-foot" style="padding:10px 18px;font-size:12px;color:#94a3b8;border-top:1px solid #f1f5f9;"></div>
        </div>
      </div>

      <!-- ANNOUNCEMENTS -->
      <div id="tab-announcements" class="tab-content fade-in">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
          <div class="card">
            <div class="sec-hdr"><i data-lucide="megaphone" style="width:15px;height:15px;"></i>Announcements</div>
            <div id="admin-ann-form" style="padding:14px;border-bottom:1px solid #f1f5f9;display:none;">
              <input id="ann-title" class="inp inp-sm" placeholder="Announcement title..." style="margin-bottom:8px;"/>
              <textarea id="ann-body" class="inp" style="height:75px;resize:vertical;font-size:13px;" placeholder="Content..."></textarea>
              <div style="display:flex;gap:8px;margin-top:8px;align-items:center;">
                <select id="ann-prio" class="inp inp-sm" style="width:130px;">
                  <option value="normal">📢 Normal</option><option value="high">⚡ High</option><option value="urgent">🚨 Urgent</option>
                </select>
                <button onclick="postAnn()" class="btn btn-primary btn-sm"><i data-lucide="send" style="width:13px;height:13px;"></i>Post</button>
              </div>
            </div>
            <div id="ann-list" style="padding:12px;max-height:520px;overflow-y:auto;"><div style="text-align:center;padding:24px;color:#94a3b8;">Loading...</div></div>
          </div>
          <!-- Activity Logs visible to all -->
          <div class="card">
            <div class="sec-hdr"><i data-lucide="scroll-text" style="width:15px;height:15px;"></i>Activity Logs</div>
            <div style="padding:6px 14px;">
              <select id="log-module" class="inp inp-sm" style="width:100%;margin:8px 0;" onchange="loadLogs()">
                <option value="all">All Modules</option>
                <option value="auth">Authentication</option><option value="schools">Schools</option>
                <option value="announcements">Announcements</option><option value="settings">Settings</option><option value="admin">Admin</option>
              </select>
            </div>
            <div id="log-list" style="padding:0 14px 14px;max-height:560px;overflow-y:auto;"><div style="text-align:center;padding:24px;color:#94a3b8;">Loading...</div></div>
          </div>
        </div>
      </div>

      <!-- SETTINGS -->
      <div id="tab-settings" class="tab-content fade-in">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;max-width:900px;">
          <div class="card">
            <div class="sec-hdr"><i data-lucide="user-circle" style="width:15px;height:15px;"></i>Profile Information</div>
            <div style="padding:22px;">
              <div style="text-align:center;margin-bottom:20px;">
                <div class="avatar-wrap" onclick="document.getElementById('av-inp').click()">
                  <img id="set-avatar" src="" style="width:80px;height:80px;border-radius:50%;border:3px solid #800000;object-fit:cover;" alt=""/>
                  <div class="avatar-overlay"><i data-lucide="camera" style="width:20px;height:20px;color:#fff;"></i></div>
                </div>
                <input type="file" id="av-inp" accept="image/*" style="display:none;" onchange="uploadAvatar(this)"/>
                <div style="font-size:11px;color:#94a3b8;margin-top:6px;">Click to change photo (max 2MB)</div>
              </div>
              <div style="margin-bottom:13px;"><label style="font-size:11.5px;font-weight:700;color:#374151;">FULL NAME</label>
                <input id="set-name" type="text" class="inp" style="margin-top:5px;"/></div>
              <div style="margin-bottom:13px;"><label style="font-size:11.5px;font-weight:700;color:#374151;">EMAIL ADDRESS</label>
                <input id="set-email" type="email" class="inp" style="margin-top:5px;"/></div>
              <div style="margin-bottom:16px;padding:10px 14px;background:#f8fafc;border-radius:9px;border:1px solid #e2e8f0;">
                <div style="font-size:11.5px;color:#64748b;">Account Role: <span id="set-role-badge"></span></div>
              </div>
              <button onclick="saveProfile()" class="btn btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i>Save Profile</button>
            </div>
          </div>
          <div class="card">
            <div class="sec-hdr"><i data-lucide="lock" style="width:15px;height:15px;"></i>Change Password</div>
            <div style="padding:22px;">
              <div style="margin-bottom:11px;"><label style="font-size:11.5px;font-weight:700;color:#374151;">CURRENT PASSWORD</label>
                <input id="pw-cur" type="password" class="inp" style="margin-top:5px;" placeholder="Enter current password"/></div>
              <div style="margin-bottom:11px;"><label style="font-size:11.5px;font-weight:700;color:#374151;">NEW PASSWORD</label>
                <input id="pw-new" type="password" class="inp" style="margin-top:5px;" placeholder="Min. 6 characters"/></div>
              <div style="margin-bottom:16px;"><label style="font-size:11.5px;font-weight:700;color:#374151;">CONFIRM PASSWORD</label>
                <input id="pw-con" type="password" class="inp" style="margin-top:5px;" placeholder="Repeat new password"/></div>
              <button onclick="changePassword()" class="btn btn-primary"><i data-lucide="key" style="width:15px;height:15px;"></i>Update Password</button>
            </div>
          </div>
        </div>
      </div>

      <!-- SCHOOL VISITS -->
      <div id="tab-visits" class="tab-content fade-in">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
          <div style="display:flex;align-items:center;gap:10px;">
            <button onclick="prevMonth()" class="btn btn-ghost"><i data-lucide="chevron-left" style="width:16px;height:16px;"></i></button>
            <div id="cal-month-label" style="font-size:16px;font-weight:800;color:#0f172a;min-width:160px;text-align:center;"></div>
            <button onclick="nextMonth()" class="btn btn-ghost"><i data-lucide="chevron-right" style="width:16px;height:16px;"></i></button>
          </div>
          <button onclick="showVisitModal()" class="btn btn-primary btn-sm"><i data-lucide="plus" style="width:14px;height:14px;"></i>Schedule Visit</button>
        </div>
        <!-- Calendar Header -->
        <div class="card" style="padding:16px;">
          <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:4px;margin-bottom:6px;">
            <div style="text-align:center;font-size:11px;font-weight:800;color:#94a3b8;padding:4px;">SUN</div>
            <div style="text-align:center;font-size:11px;font-weight:800;color:#94a3b8;padding:4px;">MON</div>
            <div style="text-align:center;font-size:11px;font-weight:800;color:#94a3b8;padding:4px;">TUE</div>
            <div style="text-align:center;font-size:11px;font-weight:800;color:#94a3b8;padding:4px;">WED</div>
            <div style="text-align:center;font-size:11px;font-weight:800;color:#94a3b8;padding:4px;">THU</div>
            <div style="text-align:center;font-size:11px;font-weight:800;color:#94a3b8;padding:4px;">FRI</div>
            <div style="text-align:center;font-size:11px;font-weight:800;color:#94a3b8;padding:4px;">SAT</div>
          </div>
          <div id="cal-grid" class="cal-grid"></div>
        </div>
        <!-- Visits List -->
        <div class="card" style="margin-top:14px;">
          <div class="sec-hdr"><i data-lucide="list" style="width:15px;height:15px;"></i>Visits This Month</div>
          <div id="visits-list" style="padding:14px;"></div>
        </div>
      </div>

      <!-- REPORTS (Admin) -->
      <div id="tab-reports" class="tab-content fade-in">
        <div style="display:flex;justify-content:flex-end;margin-bottom:12px;">
          <button onclick="exportPDF()" class="btn btn-danger"><i data-lucide="file-text" style="width:15px;height:15px;"></i>Export PDF Report</button>
        </div>
        <div id="rpt-content"></div>
      </div>

      <!-- ADMIN PANEL -->
      <div id="tab-admin" class="tab-content fade-in">
        <div class="card">
          <div class="sec-hdr"><i data-lucide="users-2" style="width:15px;height:15px;"></i>User Management</div>
          <div id="users-grid" style="padding:18px;display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:12px;">
            <div style="text-align:center;padding:32px;color:#94a3b8;grid-column:1/-1;">Loading users...</div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- VISIT MODAL -->
<div id="visit-modal" class="overlay" style="display:none;">
  <div class="modal" style="max-width:460px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
      <div style="font-size:16px;font-weight:800;color:#0f172a;">📅 Schedule School Visit</div>
      <button onclick="closeModal('visit-modal')" class="btn btn-ghost"><i data-lucide="x" style="width:18px;height:18px;"></i></button>
    </div>
    <input type="hidden" id="vm-id"/>
    <div style="margin-bottom:11px;"><label style="font-size:11.5px;font-weight:700;color:#374151;">SCHOOL *</label>
      <select id="vm-school" class="inp" style="margin-top:5px;"><option value="">Select school...</option></select></div>
    <div style="margin-bottom:11px;"><label style="font-size:11.5px;font-weight:700;color:#374151;">VISIT DATE *</label>
      <input id="vm-date" type="date" class="inp" style="margin-top:5px;"/></div>
    <div style="margin-bottom:11px;"><label style="font-size:11.5px;font-weight:700;color:#374151;">PURPOSE *</label>
      <input id="vm-purpose" type="text" class="inp" style="margin-top:5px;" placeholder="e.g. Enrollment drive, Marketing presentation"/></div>
    <div style="margin-bottom:11px;"><label style="font-size:11.5px;font-weight:700;color:#374151;">STATUS</label>
      <select id="vm-status" class="inp" style="margin-top:5px;">
        <option value="planned">📋 Planned</option>
        <option value="completed">✅ Completed</option>
        <option value="cancelled">❌ Cancelled</option>
      </select></div>
    <div style="margin-bottom:16px;"><label style="font-size:11.5px;font-weight:700;color:#374151;">NOTES</label>
      <textarea id="vm-notes" class="inp" style="margin-top:5px;height:70px;resize:vertical;font-size:13px;" placeholder="Additional notes or reminders..."></textarea></div>
    <div style="display:flex;justify-content:flex-end;gap:9px;">
      <button onclick="closeModal('visit-modal')" class="btn btn-outline">Cancel</button>
      <button onclick="saveVisit()" class="btn btn-primary"><i data-lucide="save" style="width:14px;height:14px;"></i>Save</button>
    </div>
  </div>
</div>

<!-- SCHOOL MODAL (Admin only) -->
<div id="sch-modal" class="overlay" style="display:none;">
  <div class="modal">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
      <div id="sm-title" style="font-size:16px;font-weight:800;color:#0f172a;">Add School</div>
      <button onclick="closeModal('sch-modal')" class="btn btn-ghost"><i data-lucide="x" style="width:18px;height:18px;"></i></button>
    </div>
    <input type="hidden" id="sm-id"/>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:11px;">
      <div style="grid-column:1/-1;"><label style="font-size:11.5px;font-weight:700;color:#374151;">SCHOOL NAME *</label><input id="sm-name" type="text" class="inp" style="margin-top:5px;"/></div>
      <div style="grid-column:1/-1;"><label style="font-size:11.5px;font-weight:700;color:#374151;">ADDRESS</label><input id="sm-addr" type="text" class="inp" style="margin-top:5px;" placeholder="City, Province"/></div>
      <div><label style="font-size:11.5px;font-weight:700;color:#374151;">CONTACT PERSON</label><input id="sm-cp" type="text" class="inp" style="margin-top:5px;"/></div>
      <div><label style="font-size:11.5px;font-weight:700;color:#374151;">CONTACT NUMBER</label><input id="sm-cn" type="text" class="inp" style="margin-top:5px;" placeholder="09XX-XXX-XXXX"/></div>
      <div><label style="font-size:11.5px;font-weight:700;color:#374151;">YEAR</label><select id="sm-year" class="inp" style="margin-top:5px;"><option value="2026">2026</option><option value="2025">2025</option><option value="2024" selected>2024</option><option value="2023">2023</option></select></div>
      <div><label style="font-size:11.5px;font-weight:700;color:#374151;">STATUS</label><select id="sm-status" class="inp" style="margin-top:5px;"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
      <div style="grid-column:1/-1;background:#fef2f2;border-radius:10px;padding:14px;">
        <div style="font-size:11.5px;font-weight:700;color:#800000;margin-bottom:10px;">📊 ENROLLMENT BY COURSE</div>
        <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:8px;">
          <div><label style="font-size:10px;font-weight:700;color:#374151;">BSIT</label><input id="sm-bsit" type="number" min="0" value="0" class="inp inp-sm" style="margin-top:4px;text-align:center;"/></div>
          <div><label style="font-size:10px;font-weight:700;color:#374151;">BSCRIM</label><input id="sm-bscrim" type="number" min="0" value="0" class="inp inp-sm" style="margin-top:4px;text-align:center;"/></div>
          <div><label style="font-size:10px;font-weight:700;color:#374151;">BSHM</label><input id="sm-bshm" type="number" min="0" value="0" class="inp inp-sm" style="margin-top:4px;text-align:center;"/></div>
          <div><label style="font-size:10px;font-weight:700;color:#374151;">BSEDUC</label><input id="sm-bseduc" type="number" min="0" value="0" class="inp inp-sm" style="margin-top:4px;text-align:center;"/></div>
          <div><label style="font-size:10px;font-weight:700;color:#374151;">BSOAD</label><input id="sm-bsoad" type="number" min="0" value="0" class="inp inp-sm" style="margin-top:4px;text-align:center;"/></div>
        </div>
      </div>
    </div>
    <div style="display:flex;justify-content:flex-end;gap:9px;margin-top:18px;">
      <button onclick="closeModal('sch-modal')" class="btn btn-outline">Cancel</button>
      <button onclick="saveSchool()" class="btn btn-primary"><i data-lucide="save" style="width:14px;height:14px;"></i>Save</button>
    </div>
  </div>
</div>

<script>
let CU=null,schools=[],sortF='id',sortD='ASC',selIds=new Set();
let TC={},top10C=null,distC=null;
let rcOK=false,rcLD=false,cfCB=null;

document.addEventListener('DOMContentLoaded',()=>{
  lucide.createIcons();
  setInterval(()=>{const el=document.getElementById('clock');if(el)el.textContent=new Date().toLocaleTimeString('en-PH',{hour:'2-digit',minute:'2-digit',second:'2-digit'});},1000);
  if(localStorage.getItem('olshco_dark')==='1') applyDark(true);
  checkSession();
});
// ── COOKIE HELPERS ──────────────────────────────────────
function setCookie(name,val,days){
  const d=new Date(); d.setTime(d.getTime()+(days*24*60*60*1000));
  document.cookie=`${name}=${encodeURIComponent(val)};expires=${d.toUTCString()};path=/;SameSite=Lax`;
}
function getCookie(name){
  const key=name+'=';
  const ca=decodeURIComponent(document.cookie).split(';');
  for(let i=0;i<ca.length;i++){let cv=ca[i].trim();if(cv.indexOf(key)===0)return cv.substring(key.length,cv.length);}
  return null;
}
function delCookie(name){document.cookie=`${name}=;expires=Thu, 01 Jan 1970 00:00:00 UTC;path=/;`;}

// ── LAST PAGE COOKIE ────────────────────────────────────
function saveLastPage(tab){setCookie('olshco_last_page',tab,30);}
function getLastPage(){return getCookie('olshco_last_page')||'dashboard';}

async function checkSession(){
  // Check remember-me cookie first
  const remEmail=getCookie('olshco_remember_email');
  const remToken=getCookie('olshco_remember_token');
  if(remEmail&&remToken){
    const fd=new FormData();
    fd.append('action','check_remember');
    fd.append('email',remEmail);
    fd.append('token',remToken);
    const rr=await fetch('api/auth.php',{method:'POST',body:fd}).then(r=>r.json()).catch(()=>({success:false}));
    if(rr.success){loginOK(rr.user,true);return;}
    else{delCookie('olshco_remember_email');delCookie('olshco_remember_token');}
  }
  // Normal session check
  const r=await fetch('api/auth.php?action=check').then(r=>r.json()).catch(()=>({success:false}));
  if(r.success)loginOK(r.user,true);
}

// CONFIRM DIALOG
function showConfirm(title,msg,cb,warn=true){
  document.getElementById('cdlg-title').textContent=title;
  document.getElementById('cdlg-msg').textContent=msg;
  document.getElementById('cdlg-warn').style.display=warn?'block':'none';
  cfCB=cb;
  document.getElementById('cdlg-ok').onclick=()=>{closeModal('cdlg');if(cfCB)cfCB();};
  document.getElementById('cdlg').style.display='flex';
  lucide.createIcons();
}

// AUTH
function authTab(t){
  document.getElementById('lf').style.display=t==='login'?'block':'none';
  document.getElementById('rf').style.display=t==='register'?'block':'none';
  document.getElementById('ff').style.display=t==='forgot'?'block':'none';
  ['login','register'].forEach(x=>{const el=document.getElementById('at'+x[0]);if(el){el.style.background=t===x?'#800000':'transparent';el.style.color=t===x?'#fff':'rgba(255,255,255,.65)';}});
}
async function doForgot(){
  const e=document.getElementById('fp-email').value.trim();
  if(!e){toast('Email required.','error');return;}
  const fd=new FormData();fd.append('action','forgot_password');fd.append('email',e);
  const r=await fetch('api/auth.php',{method:'POST',body:fd}).then(r=>r.json());
  if(r.success){
    toast(r.message,'success');
    if(r.dev_token){
      // Dev mode: show token for XAMPP testing
      setTimeout(()=>{
        if(confirm('DEV MODE: No SMTP configured.\n\nClick OK to simulate clicking the reset link.')){
          showResetModal(r.dev_token);
        }
      },800);
    }
    authTab('login');
  } else toast(r.message,'error');
}
function showResetModal(token){
  document.getElementById('reset-token').value=token;
  document.getElementById('reset-modal-wrap').style.display='flex';
  lucide.createIcons();
}
async function doResetPassword(){
  const token=document.getElementById('reset-token').value;
  const pass=document.getElementById('rp-new').value;
  const conf=document.getElementById('rp-con').value;
  if(!pass||!conf){toast('All fields required.','error');return;}
  if(pass!==conf){toast('Passwords do not match.','error');return;}
  const fd=new FormData();fd.append('action','reset_password');fd.append('token',token);fd.append('password',pass);fd.append('confirm',conf);
  const r=await fetch('api/auth.php',{method:'POST',body:fd}).then(r=>r.json());
  if(r.success){
    toast(r.message,'success');
    document.getElementById('reset-modal-wrap').style.display='none';
    document.getElementById('rp-new').value='';document.getElementById('rp-con').value='';
  } else toast(r.message,'error');
}
function doRC(){
  if(rcLD||rcOK)return; rcLD=true;
  document.getElementById('rc-in').innerHTML='<div class="spin" style="border-top-color:#800000;width:14px;height:14px;border-width:2px;"></div>';
  document.getElementById('rc-txt').textContent='Verifying...';
  setTimeout(()=>{
    rcOK=true;rcLD=false;
    const c=document.getElementById('rc-chk');c.style.background='#16a34a';c.style.borderColor='#16a34a';
    document.getElementById('rc-in').innerHTML='<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3.5"><polyline points="20 6 9 17 4 12"></polyline></svg>';
    document.getElementById('rc-txt').textContent='Verified';
    document.getElementById('rc-box').classList.add('ok');
    document.getElementById('li-btn').disabled=false;
  },1500);
}
async function doLogin(){
  if(!rcOK){toast('Please verify reCAPTCHA.','error');return;}
  const e=document.getElementById('li-email').value.trim(),p=document.getElementById('li-pass').value;
  if(!e||!p){toast('Email and password required.','error');return;}
  const remember=document.getElementById('li-remember').checked;
  const btn=document.getElementById('li-btn');btn.disabled=true;btn.innerHTML='<div class="spin"></div> Signing in...';
  const fd=new FormData();fd.append('action','login');fd.append('email',e);fd.append('password',p);fd.append('remember',remember?'1':'0');
  const r=await fetch('api/auth.php',{method:'POST',body:fd}).then(r=>r.json()).catch(()=>({success:false,message:'Connection error'}));
  if(r.success){
    if(remember&&r.remember_token){
      setCookie('olshco_remember_email',e,7);
      setCookie('olshco_remember_token',r.remember_token,7);
    }
    loginOK(r.user);
  }
  else{toast(r.message,'error');btn.disabled=false;btn.innerHTML='<i data-lucide="log-in" style="width:16px;height:16px;"></i> Sign In';lucide.createIcons();}
}
async function doRegister(){
  const n=document.getElementById('rg-name').value.trim(),e=document.getElementById('rg-email').value.trim(),p=document.getElementById('rg-pass').value;
  if(!n||!e||!p){toast('All fields required.','error');return;}
  const fd=new FormData();fd.append('action','register');fd.append('name',n);fd.append('email',e);fd.append('password',p);fd.append('role','user');
  const r=await fetch('api/auth.php',{method:'POST',body:fd}).then(r=>r.json());
  if(r.success){toast(r.message,'success');authTab('login');}else toast(r.message,'error');
}
async function doLogout(){
  await fetch('api/auth.php',{method:'POST',body:new URLSearchParams({action:'logout'})});
  CU=null;
  document.getElementById('app').style.display='none';
  document.getElementById('login-page').style.display='flex';
  // Clear user theme
  document.body.classList.remove('user-view');
  document.getElementById('session-warn').style.display='none';
  clearInterval(sessTimer);
  // Reset reCAPTCHA fully
  rcOK=false; rcLD=false;
  document.getElementById('li-btn').disabled=true;
  document.getElementById('li-btn').innerHTML='<i data-lucide="log-in" style="width:16px;height:16px;"></i> Sign In';
  document.getElementById('rc-chk').style.background='#fff';
  document.getElementById('rc-chk').style.borderColor='#bbb';
  document.getElementById('rc-in').innerHTML='';
  document.getElementById('rc-txt').textContent="I'm not a robot";
  document.getElementById('rc-box').classList.remove('ok');
  document.getElementById('li-email').value='';
  document.getElementById('li-pass').value='';
  document.getElementById('li-remember').checked=false;
  // Clear remember-me cookies
  delCookie('olshco_remember_email');
  delCookie('olshco_remember_token');
  lucide.createIcons();
  toast('Logged out successfully.','info');
}
function loginOK(u, restore=false){
  CU=u;
  document.getElementById('login-page').style.display='none';document.getElementById('app').style.display='block';
  const av=u.avatar||`https://api.dicebear.com/7.x/initials/svg?seed=${encodeURIComponent(u.name)}&backgroundColor=800000&fontColor=ffffff`;
  ['sb-avatar','tb-avatar','set-avatar'].forEach(id=>{const el=document.getElementById(id);if(el)el.src=av;});
  document.getElementById('sb-name').textContent=u.name;
  document.getElementById('sb-role').textContent=u.role==='admin'?'Admin':'User';
  document.getElementById('set-name').value=u.name;
  document.getElementById('set-email').value=u.email;
  document.getElementById('set-role-badge').innerHTML=`<span class="badge b-${u.role}">${u.role==='admin'?'Admin':'User'}</span>`;
  // Always hide admin elements first, then show if admin
  ['n-reports','n-admin'].forEach(id=>document.getElementById(id).style.display='none');
  document.getElementById('admin-ann-form').style.display='none';
  document.getElementById('th-chk').style.display='none';
  document.getElementById('th-act').style.display='none';
  document.getElementById('btn-add-school').style.display='none';
  document.getElementById('bulk-bar').style.display='none';
  // Hide Enrollment Data nav for regular users
  if(u.role==='admin'){
    ['n-reports','n-admin','n-data'].forEach(id=>document.getElementById(id).style.display='flex');
    document.getElementById('admin-ann-form').style.display='block';
    document.getElementById('th-chk').style.display='table-cell';
    document.getElementById('th-act').style.display='table-cell';
    document.getElementById('btn-add-school').style.display='inline-flex';
  } else {
    document.getElementById('n-data').style.display='none';
  }
  if(window.innerWidth<768)document.getElementById('ham').style.display='block';
  // Apply role-based theme
  if(u.role==='admin'){
    document.body.classList.remove('user-view');
    document.getElementById('tb-role-tag').innerHTML='<span class="admin-role-tag">ADMIN</span>';
  } else {
    document.body.classList.add('user-view');
    document.getElementById('tb-role-tag').innerHTML='<span class="user-role-tag">USER</span>';
  }
  startSessionTimer();
  // Restore last visited page from cookie
  const lastPage = restore ? getLastPage() : 'dashboard';
  go(lastPage); loadDashboard(); loadNotifs(); lucide.createIcons();
  toast(`Maligayang pagdating, ${u.name.split(' ')[0]}! 🎓`,'success');
}

// NAV
const PAGES={dashboard:['Dashboard','Enrollment overview & analytics'],data:['Enrollment Data','View school enrollment records'],announcements:['Announcements','Announcements and activity logs'],visits:['School Visit Tracker','Calendar of planned and completed school visits'],settings:['Settings','Profile and password settings'],reports:['Admin Reports','System statistics'],admin:['Admin Panel','User management']};
function go(tab){
  document.querySelectorAll('.tab-content').forEach(el=>el.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(el=>el.classList.remove('active'));
  // Save last visited page in cookie
  if(CU) saveLastPage(tab);
  const tc=document.getElementById(`tab-${tab}`),ni=document.getElementById(`n-${tab}`);
  if(tc){tc.classList.add('active');tc.classList.add('fade-in');}
  if(ni)ni.classList.add('active');
  const[t,s]=PAGES[tab]||['',''];
  document.getElementById('pg-title').textContent=t;document.getElementById('pg-sub').textContent=s;
  if(tab==='data'){
    if(CU?.role!=='admin'){go('dashboard');toast('Access restricted to admin only.','warning');return;}
    loadSchools();
  }
  if(tab==='announcements'){loadAnns();loadLogs();}
  if(tab==='visits'){loadCalendar();}
  if(tab==='admin')loadUsers();
  if(tab==='reports')loadReports();
  if(window.innerWidth<768)closeSidebar();
}
function toggleSidebar(){document.getElementById('sidebar').classList.toggle('open');document.getElementById('sidebar-overlay').classList.toggle('show');}
function closeSidebar(){document.getElementById('sidebar').classList.remove('open');document.getElementById('sidebar-overlay').classList.remove('show');}

// NOTIFICATIONS
async function loadNotifs(){
  const r=await fetch('api/data.php?action=get_notifications').then(r=>r.json()).catch(()=>({success:false}));
  if(!r.success)return;
  const b=document.getElementById('notif-badge');
  if(r.unread>0){b.style.display='flex';b.textContent=r.unread>9?'9+':r.unread;}else b.style.display='none';
  const list=document.getElementById('notif-list');
  if(!r.data?.length){list.innerHTML='<div style="text-align:center;padding:24px;color:#94a3b8;font-size:13px;">No notifications</div>';return;}
  list.innerHTML=r.data.map(n=>`<div class="notif-item ${n.is_read?'':'unread'}">
    <div style="display:flex;gap:10px;align-items:flex-start;">
      ${!n.is_read?'<div class="notif-dot"></div>':''}
      <div style="flex:1;">
        <div style="font-size:13px;font-weight:600;color:#0f172a;">${esc(n.title)}</div>
        <div style="font-size:12px;color:#64748b;margin-top:2px;">${esc(n.message)}</div>
        <div style="font-size:10.5px;color:#94a3b8;margin-top:4px;">${fmtDate(n.created_at)}</div>
      </div>
    </div></div>`).join('');
}
function toggleNP(){const p=document.getElementById('notif-panel');p.style.display=p.style.display==='none'?'block':'none';if(p.style.display==='block')markRead();}
async function markRead(){await fetch('api/data.php',{method:'POST',body:new URLSearchParams({action:'mark_notifications_read'})});document.getElementById('notif-badge').style.display='none';loadNotifs();}
async function clearNP(){await fetch('api/data.php',{method:'POST',body:new URLSearchParams({action:'clear_notifications'})});document.getElementById('notif-list').innerHTML='<div style="text-align:center;padding:24px;color:#94a3b8;font-size:13px;">No notifications</div>';document.getElementById('notif-badge').style.display='none';document.getElementById('notif-panel').style.display='none';toast('Notifications cleared.','info');}
document.addEventListener('click',e=>{if(!document.getElementById('notif-wrap').contains(e.target))document.getElementById('notif-panel').style.display='none';});

// MULTI-YEAR TREND DATA
const TD={2024:{bsit:222,bscrim:184,bshm:265,bseduc:265,bsoad:63,total:999},2025:{bsit:248,bscrim:190,bshm:252,bseduc:310,bsoad:64,total:1064},2026:{bsit:294,bscrim:226,bshm:295,bseduc:340,bsoad:66,total:1221}};

async function loadDashboard(){
  const r=await fetch('api/schools.php?action=list').then(r=>r.json()).catch(()=>({success:false}));
  if(!r.success)return;
  const s=r.stats,gt=parseInt(s.grand_total)||0;
  document.getElementById('ds-total').textContent=gt.toLocaleString();
  document.getElementById('ds-schools').textContent=s.active_count||0;
  document.getElementById('ds-bsit').textContent=parseInt(s.bsit||0).toLocaleString();
  document.getElementById('ds-bshm').textContent=parseInt(s.bshm||0).toLocaleString();
  if(gt>0){document.getElementById('pb-bsit').style.width=Math.round((s.bsit||0)/gt*100)+'%';document.getElementById('pb-bshm').style.width=Math.round((s.bshm||0)/gt*100)+'%';}
  buildTrendCharts();buildTop10(r.data);buildDist(s);
  document.getElementById('top-tbl').innerHTML=[...r.data].sort((a,b)=>b.total-a.total).slice(0,8).map((sc,i)=>`<tr><td style="color:#94a3b8;font-weight:700;">${i+1}</td><td style="font-weight:600;color:#0f172a;">${esc(sc.school_name)}</td><td class="num">${sc.bsit||0}</td><td class="num">${sc.bscrim||0}</td><td class="num">${sc.bshm||0}</td><td class="num">${sc.bseduc||0}</td><td class="num">${sc.bsoad||0}</td><td class="num" style="color:#800000;font-weight:800;">${sc.total||0}</td></tr>`).join('');
  renderYoYChart();
}

function onDashYearChange(){buildTrendCharts();}

function buildTrendCharts(){
  const yr=document.getElementById('dash-year').value;
  const yrs=yr==='all'?['2024','2025','2026']:[yr];
  const lbl=yr==='all'?'All Years':'Year '+yr;
  document.getElementById('top10-lbl').textContent=`Top 10 Schools by Enrollment (${lbl})`;
  document.getElementById('dist-lbl').textContent=`Overall Course Distribution (${lbl})`;
  const defs=[
    {id:'tc-overall',key:'total',label:'Total',color:'#800000',type:'bar'},
    {id:'tc-bsit',key:'bsit',label:'BSIT',color:'#2563eb',type:'line',fill:true},
    {id:'tc-bscrim',key:'bscrim',label:'BSCRIM',color:'#16a34a',type:'line',fill:true},
    {id:'tc-bshm',key:'bshm',label:'BSHM',color:'#dc2626',type:'line',fill:false},
    {id:'tc-bseduc',key:'bseduc',label:'BSEDUC',color:'#d97706',type:'line',fill:false},
    {id:'tc-bsoad',key:'bsoad',label:'BSOAD',color:'#7c3aed',type:'line',fill:false},
  ];
  defs.forEach(def=>{
    const vals=yrs.map(y=>TD[y]?.[def.key]||0);
    const canvas=document.getElementById(def.id);if(!canvas)return;
    if(TC[def.id])TC[def.id].destroy();
    TC[def.id]=new Chart(canvas.getContext('2d'),{
      type:def.type,
      data:{labels:yrs,datasets:[{label:def.label,data:vals,backgroundColor:def.type==='bar'?def.color:`${def.color}18`,borderColor:def.color,borderWidth:2,borderRadius:def.type==='bar'?6:0,fill:def.fill||false,tension:.4,pointBackgroundColor:def.color,pointRadius:4,pointHoverRadius:6,borderSkipped:false}]},
      options:{responsive:true,maintainAspectRatio:true,plugins:{legend:{display:false},tooltip:{callbacks:{label:c=>`${def.label}: ${c.raw}`}}},scales:{y:{beginAtZero:true,grid:{color:'rgba(0,0,0,.04)'},ticks:{font:{size:10}}},x:{grid:{display:false},ticks:{font:{size:11,weight:'600'}}}}}
    });
  });
}

function buildTop10(data){
  const top=[...data].sort((a,b)=>b.total-a.total).slice(0,10);
  const labels=top.map(s=>s.school_name.length>18?s.school_name.substring(0,16)+'...':s.school_name);
  const canvas=document.getElementById('tc-top10');if(!canvas)return;
  if(top10C)top10C.destroy();
  top10C=new Chart(canvas.getContext('2d'),{type:'bar',data:{labels,datasets:[
    {label:'BSCRIM',data:top.map(s=>s.bscrim||0),backgroundColor:'#7f1d1d',stack:'s'},
    {label:'BSEDUC',data:top.map(s=>s.bseduc||0),backgroundColor:'#ef4444',stack:'s'},
    {label:'BSHM',data:top.map(s=>s.bshm||0),backgroundColor:'#f87171',stack:'s'},
    {label:'BSIT',data:top.map(s=>s.bsit||0),backgroundColor:'#1a0000',stack:'s'},
    {label:'BSOAD',data:top.map(s=>s.bsoad||0),backgroundColor:'#fca5a5',stack:'s'},
  ]},options:{responsive:true,maintainAspectRatio:true,plugins:{legend:{position:'bottom',labels:{font:{size:11},padding:12,boxWidth:12}}},scales:{y:{beginAtZero:true,grid:{color:'rgba(0,0,0,.04)'},ticks:{font:{size:10}}},x:{grid:{display:false},ticks:{font:{size:10},maxRotation:45}}}}});
}

function buildDist(s){
  const canvas=document.getElementById('tc-dist');if(!canvas)return;
  if(distC)distC.destroy();
  distC=new Chart(canvas.getContext('2d'),{type:'doughnut',data:{labels:['BSCRIM','BSEDUC','BSHM','BSIT','BSOAD'],datasets:[{data:[s.bscrim||0,s.bseduc||0,s.bshm||0,s.bsit||0,s.bsoad||0],backgroundColor:['#7f1d1d','#ef4444','#f87171','#1a0000','#fca5a5'],borderWidth:2,borderColor:'#fff'}]},options:{responsive:true,maintainAspectRatio:true,cutout:'55%',plugins:{legend:{position:'bottom',labels:{font:{size:11},padding:12,boxWidth:12}},tooltip:{callbacks:{label:c=>`${c.label}: ${c.raw} students`}}}}});
}

// AI
async function getAI(){
  const btn=document.getElementById('ai-btn');btn.disabled=true;btn.innerHTML='<div class="spin" style="border-top-color:white;width:13px;height:13px;border-width:2px;"></div>';
  document.getElementById('ai-result').innerHTML='<span style="opacity:.5;font-style:italic;">Analyzing data...</span>';
  try{
    const r=await fetch('api/schools.php?action=list').then(r=>r.json());const s=r.stats;
    const res=await fetch('https://api.anthropic.com/v1/messages',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({model:'claude-sonnet-4-20250514',max_tokens:600,messages:[{role:'user',content:`OLSHCO enrollment: Total=${s.grand_total}, BSIT=${s.bsit}, BSCRIM=${s.bscrim}, BSHM=${s.bshm}, BSEDUC=${s.bseduc}, BSOAD=${s.bsoad}. Give 3 bullet insights: top course analysis, marketing tip, growth opportunity. Markdown, concise.`}]})});
    const data=await res.json();
    document.getElementById('ai-result').innerHTML=mdH(data.content?.map(b=>b.text||'').join('')||'No response.');
  }catch(e){document.getElementById('ai-result').innerHTML='<span style="color:#fca5a5;">⚠️ Could not connect to AI.</span>';}
  btn.disabled=false;btn.innerHTML='<i data-lucide="sparkles" style="width:13px;height:13px;"></i>Analyze';lucide.createIcons();
}
function mdH(t){return t.replace(/\*\*(.+?)\*\*/g,'<strong>$1</strong>').replace(/^[-*] (.+)$/gm,'<li style="margin:3px 0;">$1</li>').replace(/(<li[^>]*>.*<\/li>\n?)+/g,'<ul style="padding-left:14px;margin:5px 0;">$&</ul>').replace(/\n\n/g,'<br/>');}

// SCHOOLS
async function loadSchools(){
  const sr=document.getElementById('sr-inp')?.value||'',yr=document.getElementById('yr-fil')?.value||'',st=document.getElementById('st-fil')?.value||'';
  const r=await fetch(`api/schools.php?action=list&search=${encodeURIComponent(sr)}&year=${yr}&status=${st}&sort=${sortF}&dir=${sortD}`).then(r=>r.json());
  if(!r.success)return;
  schools=r.data;renderTable(schools,r.stats);
  document.getElementById('tbl-foot').textContent=`Showing ${schools.length} records`;
}
function renderTable(rows,stats){
  const isAdmin=CU?.role==='admin';
  const tbody=document.getElementById('sch-body');
  if(!rows.length){tbody.innerHTML=`<tr><td colspan="${isAdmin?11:9}" style="text-align:center;padding:40px;color:#94a3b8;">No records found</td></tr>`;return;}
  tbody.innerHTML=rows.map((s,i)=>`
    <tr id="r${s.id}" class="${selIds.has(String(s.id))?'selected':''}">
      ${isAdmin?`<td><input type="checkbox" class="rc" value="${s.id}" ${selIds.has(String(s.id))?'checked':''} onchange="rowSel(this)"/></td>`:''}
      <td><span style="color:#94a3b8;font-size:11px;">${i+1}</span> <strong style="color:#0f172a;">${esc(s.school_name)}</strong></td>
      <td class="num">${s.bsit||0}</td><td class="num">${s.bscrim||0}</td><td class="num">${s.bshm||0}</td>
      <td class="num">${s.bseduc||0}</td><td class="num">${s.bsoad||0}</td>
      <td class="num" style="font-weight:800;color:#800000;">${s.total||0}</td>
      <td class="num">${s.year}</td>
      <td><span class="badge b-${s.status}">${s.status}</span></td>
      ${isAdmin?`<td><div style="display:flex;gap:3px;">
        <button onclick="editSchool(${s.id})" class="btn btn-ghost" style="padding:5px;color:#800000;"><i data-lucide="pencil" style="width:14px;height:14px;"></i></button>
        <button onclick="cDelSch(${s.id},'${esc(s.school_name)}')" class="btn btn-ghost" style="padding:5px;color:#dc2626;"><i data-lucide="trash-2" style="width:14px;height:14px;"></i></button>
      </div></td>`:''}
    </tr>`).join('');
  if(stats){document.getElementById('sch-foot').innerHTML=`<tr>${isAdmin?'<td></td>':''}<td style="font-weight:700;font-size:12px;color:#800000;">GRAND TOTAL</td><td class="num">${stats.bsit||0}</td><td class="num">${stats.bscrim||0}</td><td class="num">${stats.bshm||0}</td><td class="num">${stats.bseduc||0}</td><td class="num">${stats.bsoad||0}</td><td class="num" style="color:#800000;font-size:15px;">${stats.grand_total||0}</td><td colspan="${isAdmin?3:2}"></td></tr>`;}
  lucide.createIcons();
}
function sortBy(f){if(sortF===f)sortD=sortD==='ASC'?'DESC':'ASC';else{sortF=f;sortD='ASC';}document.querySelectorAll('[id^="si-"]').forEach(e=>e.textContent='↕');const si=document.getElementById('si-'+f);if(si)si.textContent=sortD==='ASC'?'↑':'↓';loadSchools();}
function togSelAll(cb){document.querySelectorAll('.rc').forEach(c=>{c.checked=cb.checked;cb.checked?selIds.add(c.value):selIds.delete(c.value);document.getElementById('r'+c.value)?.classList[cb.checked?'add':'remove']('selected');});updBulk();}
function rowSel(cb){cb.checked?selIds.add(cb.value):selIds.delete(cb.value);document.getElementById('r'+cb.value)?.classList[cb.checked?'add':'remove']('selected');updBulk();}
function updBulk(){const b=document.getElementById('bulk-bar'),cnt=document.getElementById('bulk-cnt');if(selIds.size>0){b.style.display='flex';cnt.textContent=`${selIds.size} selected`;}else b.style.display='none';}
function clearSel(){selIds.clear();document.querySelectorAll('.rc').forEach(c=>c.checked=false);const sa=document.getElementById('sel-all');if(sa)sa.checked=false;updBulk();document.querySelectorAll('[id^="r"]').forEach(r=>r.classList.remove('selected'));}
function showSchoolModal(){document.getElementById('sm-title').textContent='Add School';document.getElementById('sm-id').value='';['sm-name','sm-addr','sm-cp','sm-cn'].forEach(id=>document.getElementById(id).value='');['sm-bsit','sm-bscrim','sm-bshm','sm-bseduc','sm-bsoad'].forEach(id=>document.getElementById(id).value=0);document.getElementById('sch-modal').style.display='flex';}
function editSchool(id){const s=schools.find(x=>x.id==id);if(!s)return;document.getElementById('sm-title').textContent='Edit School';document.getElementById('sm-id').value=id;document.getElementById('sm-name').value=s.school_name;document.getElementById('sm-addr').value=s.address||'';document.getElementById('sm-cp').value=s.contact_person||'';document.getElementById('sm-cn').value=s.contact_number||'';document.getElementById('sm-year').value=s.year;document.getElementById('sm-status').value=s.status;['bsit','bscrim','bshm','bseduc','bsoad'].forEach(c=>document.getElementById('sm-'+c).value=s[c]||0);document.getElementById('sch-modal').style.display='flex';}
async function saveSchool(){const id=document.getElementById('sm-id').value;const fd=new FormData();fd.append('action',id?'update':'create');if(id)fd.append('id',id);const m={name:'school_name',addr:'address',cp:'contact_person',cn:'contact_number',year:'year',status:'status',bsit:'bsit',bscrim:'bscrim',bshm:'bshm',bseduc:'bseduc',bsoad:'bsoad'};Object.entries(m).forEach(([k,v])=>fd.append(v,document.getElementById('sm-'+k).value));const r=await fetch('api/schools.php',{method:'POST',body:fd}).then(r=>r.json());if(r.success){toast(r.message,'success');closeModal('sch-modal');loadSchools();loadDashboard();}else toast(r.message,'error');}
function cDelSch(id,name){showConfirm('Delete School Record',`You are about to permanently delete "${name}" and all its enrollment data from the system.`,async()=>{const fd=new FormData();fd.append('action','delete');fd.append('ids[]',id);const r=await fetch('api/schools.php',{method:'POST',body:fd}).then(r=>r.json());if(r.success){toast(r.message,'success');loadSchools();loadDashboard();}else toast(r.message,'error');});}
async function bulkDelete(){if(!selIds.size)return;const names=schools.filter(s=>selIds.has(String(s.id))).map(s=>s.school_name);showConfirm(`Delete ${selIds.size} School(s)`,`Permanently delete: ${names.slice(0,3).join(', ')}${names.length>3?` and ${names.length-3} more`:''}.`,async()=>{const fd=new FormData();fd.append('action','delete');selIds.forEach(id=>fd.append('ids[]',id));const r=await fetch('api/schools.php',{method:'POST',body:fd}).then(r=>r.json());if(r.success){toast(r.message,'success');selIds.clear();updBulk();loadSchools();loadDashboard();}else toast(r.message,'error');});}
function exportCSV(){window.location.href='api/schools.php?action=export_csv';toast('CSV download started...','info');}
function printReport(){const win=window.open('','_blank');const rows=schools.map((s,i)=>`<tr><td>${i+1}</td><td>${esc(s.school_name)}</td><td>${s.bsit||0}</td><td>${s.bscrim||0}</td><td>${s.bshm||0}</td><td>${s.bseduc||0}</td><td>${s.bsoad||0}</td><td><strong>${s.total||0}</strong></td><td>${s.year}</td><td>${s.status}</td></tr>`).join('');const tot=schools.reduce((a,s)=>({bsit:a.bsit+(s.bsit||0),bscrim:a.bscrim+(s.bscrim||0),bshm:a.bshm+(s.bshm||0),bseduc:a.bseduc+(s.bseduc||0),bsoad:a.bsoad+(s.bsoad||0),total:a.total+(s.total||0)}),{bsit:0,bscrim:0,bshm:0,bseduc:0,bsoad:0,total:0});win.document.write(`<!DOCTYPE html><html><head><title>OLSHCO Report</title><style>body{font-family:Arial;margin:24px;}h1{color:#800000;}table{width:100%;border-collapse:collapse;font-size:12px;}th{background:#800000;color:#fff;padding:8px;}td{padding:7px;border-bottom:1px solid #e5e7eb;}tr:nth-child(even)td{background:#fef2f2;}tfoot td{background:#ffe4e4;font-weight:700;}</style></head><body><h1>🎓 OLSHCO Enrollment Report</h1><p style="color:#64748b;font-size:12px;">${new Date().toLocaleDateString('en-PH',{year:'numeric',month:'long',day:'numeric'})}</p><table><thead><tr><th>#</th><th>School</th><th>BSIT</th><th>BSCRIM</th><th>BSHM</th><th>BSEDUC</th><th>BSOAD</th><th>Total</th><th>Year</th><th>Status</th></tr></thead><tbody>${rows}</tbody><tfoot><tr><td colspan="2">GRAND TOTAL</td><td>${tot.bsit}</td><td>${tot.bscrim}</td><td>${tot.bshm}</td><td>${tot.bseduc}</td><td>${tot.bsoad}</td><td>${tot.total}</td><td colspan="2"></td></tr></tfoot></table><script>window.onload=()=>window.print();</body></html>`);win.document.close();}

// ANNOUNCEMENTS
async function loadAnns(){const r=await fetch('api/data.php?action=list_announcements').then(r=>r.json());const list=document.getElementById('ann-list');if(!r.data?.length){list.innerHTML='<div style="text-align:center;padding:24px;color:#94a3b8;">No announcements yet.</div>';return;}list.innerHTML=r.data.map(a=>`<div class="ann-card ${a.priority}"><div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px;"><div style="font-weight:700;font-size:14px;color:#0f172a;">${esc(a.title)}</div><div style="display:flex;gap:6px;align-items:center;"><span class="badge b-${a.priority}">${a.priority}</span>${CU?.role==='admin'?`<button onclick="delAnn(${a.id})" class="btn btn-ghost" style="padding:3px;color:#dc2626;"><i data-lucide="x" style="width:13px;height:13px;"></i></button>`:''}</div></div><div style="font-size:13px;color:#4b5563;line-height:1.6;">${esc(a.content)}</div><div style="font-size:11px;color:#94a3b8;margin-top:8px;">👤 ${esc(a.author)} • ${fmtDate(a.created_at)}</div></div>`).join('');lucide.createIcons();}
async function postAnn(){const t=document.getElementById('ann-title').value.trim(),c=document.getElementById('ann-body').value.trim(),p=document.getElementById('ann-prio').value;if(!t||!c){toast('Title and content required.','error');return;}const fd=new FormData();fd.append('action','post_announcement');fd.append('title',t);fd.append('content',c);fd.append('priority',p);const r=await fetch('api/data.php',{method:'POST',body:fd}).then(r=>r.json());if(r.success){toast(r.message,'success');document.getElementById('ann-title').value='';document.getElementById('ann-body').value='';loadAnns();}else toast(r.message,'error');}
function delAnn(id){showConfirm('Delete Announcement','This announcement will be permanently removed.',async()=>{const fd=new FormData();fd.append('action','delete_announcement');fd.append('id',id);const r=await fetch('api/data.php',{method:'POST',body:fd}).then(r=>r.json());if(r.success){toast(r.message,'success');loadAnns();}else toast(r.message,'error');},false);}
async function loadLogs(){const mod=document.getElementById('log-module')?.value||'all';const r=await fetch(`api/data.php?action=list_logs&module=${mod}`).then(r=>r.json());const c=document.getElementById('log-list');if(!r.data?.length){c.innerHTML='<div style="text-align:center;padding:24px;color:#94a3b8;">No logs yet.</div>';return;}const mc={auth:'#2563eb',schools:'#800000',announcements:'#d97706',settings:'#16a34a',admin:'#9333ea',general:'#64748b'};c.innerHTML=r.data.map((l,i)=>`<div class="log-row"><div style="display:flex;flex-direction:column;align-items:center;width:12px;"><div class="log-dot" style="background:${mc[l.module]||'#800000'};"></div>${i<r.data.length-1?'<div style="width:2px;flex:1;background:#e2e8f0;margin-top:3px;min-height:20px;"></div>':''}</div><div><div style="font-size:12.5px;color:#334155;">${esc(l.action)}</div><div style="font-size:11px;color:#94a3b8;margin-top:2px;"><strong style="color:#64748b;">${esc(l.user_name||'System')}</strong> • ${fmtDate(l.created_at)} <span class="badge" style="background:#f1f5f9;color:#475569;margin-left:4px;">${l.module||'general'}</span></div></div></div>`).join('');}

// SETTINGS
async function saveProfile(){const n=document.getElementById('set-name').value.trim(),e=document.getElementById('set-email').value.trim();const fd=new FormData();fd.append('action','update_profile');fd.append('name',n);fd.append('email',e);const r=await fetch('api/auth.php',{method:'POST',body:fd}).then(r=>r.json());if(r.success){toast(r.message,'success');CU.name=r.name;CU.email=r.email;document.getElementById('sb-name').textContent=r.name;if(!CU.avatar){const av=`https://api.dicebear.com/7.x/initials/svg?seed=${encodeURIComponent(r.name)}&backgroundColor=800000&fontColor=ffffff`;['sb-avatar','tb-avatar','set-avatar'].forEach(id=>document.getElementById(id).src=av);}}else toast(r.message,'error');}
async function changePassword(){const c=document.getElementById('pw-cur').value,n=document.getElementById('pw-new').value,co=document.getElementById('pw-con').value;const fd=new FormData();fd.append('action','change_password');fd.append('current_password',c);fd.append('new_password',n);fd.append('confirm_password',co);const r=await fetch('api/auth.php',{method:'POST',body:fd}).then(r=>r.json());if(r.success){toast(r.message,'success');['pw-cur','pw-new','pw-con'].forEach(id=>document.getElementById(id).value='');}else toast(r.message,'error');}
async function uploadAvatar(input){if(!input.files[0])return;const fd=new FormData();fd.append('action','upload_avatar');fd.append('avatar',input.files[0]);toast('Uploading...','info');const r=await fetch('api/auth.php',{method:'POST',body:fd}).then(r=>r.json());if(r.success){toast(r.message,'success');CU.avatar=r.avatar;['sb-avatar','tb-avatar','set-avatar'].forEach(id=>{const el=document.getElementById(id);if(el)el.src=r.avatar+'?t='+Date.now();});}else toast(r.message,'error');}

// REPORTS
async function loadReports(){const r=await fetch('api/data.php?action=get_reports').then(r=>r.json());if(!r.success)return;const s=r.stats;document.getElementById('rpt-content').innerHTML=`<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:18px;">${[['Total Users',s.total_users,'users','#800000'],['Admin Users',s.admin_count,'shield','#d97706'],['User Accounts',s.user_count,'user','#2563eb'],['Total Schools',s.total_schools,'building-2','#16a34a'],['Total Students',s.total_students,'graduation-cap','#800000'],['Activity Logs',s.total_logs,'scroll-text','#7c3aed']].map(([lbl,val,ico,col])=>`<div class="stat-card" style="border-color:${col};"><div style="display:flex;justify-content:space-between;align-items:flex-start;"><div><div style="font-size:10.5px;color:#94a3b8;font-weight:700;text-transform:uppercase;">${lbl}</div><div style="font-size:26px;font-weight:900;color:#0f172a;">${Number(val).toLocaleString()}</div></div><div style="background:#fef2f2;padding:9px;border-radius:9px;"><i data-lucide="${ico}" style="width:18px;height:18px;color:${col};"></i></div></div></div>`).join('')}</div><div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;"><div class="card"><div class="sec-hdr"><i data-lucide="pie-chart" style="width:15px;height:15px;"></i>Course Distribution</div><div style="padding:18px;">${[['BSIT',s.total_bsit,s.total_students],['BSCRIM',s.total_bscrim,s.total_students],['BSHM',s.total_bshm,s.total_students],['BSEDUC',s.total_bseduc,s.total_students],['BSOAD',s.total_bsoad,s.total_students]].map(([c,v,t])=>`<div style="margin-bottom:12px;"><div style="display:flex;justify-content:space-between;font-size:12.5px;font-weight:600;color:#374151;margin-bottom:4px;"><span>${c}</span><span>${v} (${t>0?Math.round(v/t*100):0}%)</span></div><div class="progress-bar"><div class="progress-fill" style="width:${t>0?Math.round(v/t*100):0}%;"></div></div></div>`).join('')}</div></div><div class="card"><div class="sec-hdr"><i data-lucide="trophy" style="width:15px;height:15px;"></i>Top 5 Schools</div><div style="padding:18px;">${r.top_schools.map((sc,i)=>`<div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;"><div style="width:24px;height:24px;background:${i===0?'#800000':i===1?'#a0a0a0':'#cd7f32'};border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;font-weight:700;flex-shrink:0;">${i+1}</div><div style="flex:1;overflow:hidden;font-size:12.5px;font-weight:600;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${esc(sc.school_name)}</div><div style="font-size:13px;font-weight:800;color:#800000;">${sc.total}</div></div>`).join('')}</div></div></div>`;lucide.createIcons();}

// PDF EXPORT (Admin Reports page)
function exportPDF(){
  // Use downloadPDF which is already safe
  const btn=document.querySelector('button[onclick="exportPDF()"]');
  downloadPDF(btn||document.createElement('button'));
}


// ADMIN
async function loadUsers(){const r=await fetch('api/data.php?action=list_users').then(r=>r.json());const grid=document.getElementById('users-grid');if(!r.data?.length){grid.innerHTML='<div style="text-align:center;padding:32px;color:#94a3b8;grid-column:1/-1;">No users found.</div>';return;}grid.innerHTML=r.data.map(u=>`<div class="user-card"><img src="${u.avatar_path||`https://api.dicebear.com/7.x/initials/svg?seed=${encodeURIComponent(u.name)}&backgroundColor=800000&fontColor=ffffff`}" style="width:46px;height:46px;border-radius:50%;border:2px solid #800000;object-fit:cover;" alt=""/><div style="flex:1;overflow:hidden;"><div style="font-size:13.5px;font-weight:700;color:#0f172a;">${esc(u.name)}</div><div style="font-size:11.5px;color:#64748b;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${esc(u.email)}</div><div style="margin-top:5px;display:flex;align-items:center;gap:6px;"><select onchange="setRole(${u.id},this.value)" class="inp" style="padding:3px 7px;font-size:11px;width:auto;"><option ${u.role==='admin'?'selected':''} value="admin">Admin</option><option ${u.role==='user'||u.role==='staff'?'selected':''} value="user">User</option></select>${u.id!=CU?.id?`<button onclick="cDelUser(${u.id},'${esc(u.name)}')" class="btn btn-danger" style="padding:4px 10px;font-size:11px;"><i data-lucide="trash-2" style="width:12px;height:12px;"></i> Delete</button>`:'<span style="font-size:11px;color:#94a3b8;font-style:italic;">You</span>'}</div></div></div>`).join('');lucide.createIcons();}
async function setRole(id,role){const fd=new FormData();fd.append('action','update_user_role');fd.append('id',id);fd.append('role',role);const r=await fetch('api/data.php',{method:'POST',body:fd}).then(r=>r.json());if(r.success)toast(r.message,'success');else toast(r.message,'error');}
function cDelUser(id,name){showConfirm('Delete User Account',`Permanently delete the account of "${name}". They will lose all system access immediately.`,async()=>{const fd=new FormData();fd.append('action','delete_user');fd.append('id',id);const r=await fetch('api/data.php',{method:'POST',body:fd}).then(r=>r.json());if(r.success){toast(r.message,'success');loadUsers();}else toast(r.message,'error');});}

// TOAST
function toast(msg,type='success'){const c=document.getElementById('toast-wrap');const icons={success:'check-circle',error:'alert-circle',info:'info',warning:'alert-triangle'};const cols={success:'#16a34a',error:'#dc2626',info:'#2563eb',warning:'#d97706'};const d=document.createElement('div');d.className=`toast ${type}`;d.style.borderColor=cols[type];d.innerHTML=`<i data-lucide="${icons[type]||'info'}" style="width:17px;height:17px;color:${cols[type]};flex-shrink:0;margin-top:1px;"></i><div style="flex:1;"><div style="font-weight:600;color:#0f172a;font-size:13px;">${esc(msg)}</div></div><button onclick="this.parentElement.remove()" style="margin-left:auto;background:none;border:none;cursor:pointer;padding:2px;color:#94a3b8;"><i data-lucide="x" style="width:14px;height:14px;"></i></button>`;c.appendChild(d);lucide.createIcons();setTimeout(()=>{d.style.animation='tOut .3s ease forwards';setTimeout(()=>d.remove(),300);},4500);}

// ================ SESSION TIMER (5 min = 300s) ================
let sessTimer=null, sessWarn=null, SESS_LIMIT=300;
function startSessionTimer(){
  clearInterval(sessTimer); clearTimeout(sessWarn);
  let idle=0;
  const reset=()=>{ idle=0; document.getElementById('session-warn').style.display='none'; };
  ['mousemove','keydown','click','scroll','touchstart'].forEach(e=>document.addEventListener(e,reset,{passive:true}));
  sessTimer=setInterval(async()=>{
    idle++;
    const remaining=SESS_LIMIT-idle;
    if(remaining<=60 && remaining>0){
      document.getElementById('session-warn').style.display='block';
      document.getElementById('sess-countdown').textContent=remaining;
    }
    if(remaining<=0){
      clearInterval(sessTimer);
      document.getElementById('session-warn').style.display='none';
      toast('Session expired. Please log in again.','warning');
      setTimeout(()=>doLogout(),1500);
    }
  },1000);
}
async function keepAlive(){
  await fetch('api/auth.php',{method:'POST',body:new URLSearchParams({action:'keep_alive'})});
  document.getElementById('session-warn').style.display='none';
  startSessionTimer();
  toast('Session extended!','success');
}

// ================ SCHOOL VISITS CALENDAR ================
let calYear=new Date().getFullYear(), calMonth=new Date().getMonth()+1, visitSchools=[], calVisits=[];
const MNAMES=['January','February','March','April','May','June','July','August','September','October','November','December'];

async function loadCalendar(){
  const ym=`${calYear}-${String(calMonth).padStart(2,'0')}`;
  document.getElementById('cal-month-label').textContent=`${MNAMES[calMonth-1]} ${calYear}`;
  const [vr,sr]=await Promise.all([
    fetch(`api/visits.php?action=list&month=${ym}`).then(r=>r.json()).catch(()=>({success:false,data:[]})),
    fetch('api/visits.php?action=schools_list').then(r=>r.json()).catch(()=>({success:false,data:[]}))
  ]);
  calVisits=vr.data||[]; visitSchools=sr.data||[];
  renderCalendar(); renderVisitsList();
  // Populate school dropdown
  const sel=document.getElementById('vm-school');
  sel.innerHTML='<option value="">Select school...</option>'+visitSchools.map(s=>`<option value="${s.id}">${esc(s.school_name)}</option>`).join('');
}

function renderCalendar(){
  const grid=document.getElementById('cal-grid'); if(!grid) return;
  const firstDay=new Date(calYear,calMonth-1,1).getDay();
  const daysInMonth=new Date(calYear,calMonth,0).getDate();
  const daysInPrev=new Date(calYear,calMonth-1,0).getDate();
  const today=new Date(); const todayStr=today.toISOString().split('T')[0];
  let html='';
  // Prev month days
  for(let i=firstDay-1;i>=0;i--) html+=`<div class="cal-day other-month"><div class="cal-day-num">${daysInPrev-i}</div></div>`;
  // Current month
  for(let d=1;d<=daysInMonth;d++){
    const ds=`${calYear}-${String(calMonth).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
    const dayVisits=calVisits.filter(v=>v.visit_date===ds);
    const isToday=ds===todayStr;
    html+=`<div class="cal-day${isToday?' today':''}">
      <div class="cal-day-num"${isToday?` style="color:#800000;"`:''}>${d}${isToday?'<span style="font-size:8px;color:#800000;font-weight:900;"> ●</span>':''}</div>
      ${dayVisits.map(v=>`<div class="cal-visit cv-${v.status}" onclick="viewVisit(${v.id})" title="${esc(v.purpose)}">${esc(v.school_name?.substring(0,14)||'Visit')}</div>`).join('')}
    </div>`;
  }
  // Next month fill
  const total=firstDay+daysInMonth; const rem=total%7===0?0:7-(total%7);
  for(let i=1;i<=rem;i++) html+=`<div class="cal-day other-month"><div class="cal-day-num">${i}</div></div>`;
  grid.innerHTML=html;
}

function renderVisitsList(){
  const el=document.getElementById('visits-list'); if(!el) return;
  if(!calVisits.length){el.innerHTML='<div style="text-align:center;padding:20px;color:#94a3b8;">No visits scheduled this month.</div>';return;}
  const stColors={planned:'#dbeafe|#1e40af',completed:'#dcfce7|#166534',cancelled:'#fee2e2|#991b1b'};
  el.innerHTML=calVisits.map(v=>{
    const [bg,col]=(stColors[v.status]||'#f1f5f9|#374151').split('|');
    return `<div style="display:flex;gap:12px;align-items:flex-start;padding:12px;border-radius:10px;background:#f8fafc;margin-bottom:8px;border-left:4px solid ${col};">
      <div style="text-align:center;min-width:38px;"><div style="font-size:18px;font-weight:900;color:#0f172a;line-height:1;">${new Date(v.visit_date+'T00:00:00').getDate()}</div><div style="font-size:9px;color:#94a3b8;font-weight:700;">${MNAMES[calMonth-1].substring(0,3).toUpperCase()}</div></div>
      <div style="flex:1;"><div style="font-weight:700;font-size:13.5px;color:#0f172a;">${esc(v.school_name)}</div>
      <div style="font-size:12px;color:#475569;margin-top:2px;">${esc(v.purpose)}</div>
      ${v.notes?`<div style="font-size:11px;color:#94a3b8;margin-top:2px;">📝 ${esc(v.notes)}</div>`:''}
      </div>
      <div style="display:flex;flex-direction:column;align-items:flex-end;gap:5px;">
        <span style="background:${bg};color:${col};padding:2px 9px;border-radius:20px;font-size:10px;font-weight:700;">${v.status}</span>
        ${CU?.role==='admin'?`<button onclick="delVisit(${v.id})" class="btn btn-ghost" style="padding:3px 7px;font-size:11px;color:#dc2626;"><i data-lucide="trash-2" style="width:12px;height:12px;"></i></button>`:''}
      </div>
    </div>`;
  }).join('');
  lucide.createIcons();
}

function prevMonth(){if(calMonth===1){calMonth=12;calYear--;}else calMonth--;loadCalendar();}
function nextMonth(){if(calMonth===12){calMonth=1;calYear++;}else calMonth++;loadCalendar();}

function showVisitModal(id=null){
  document.getElementById('vm-id').value=id||'';
  document.getElementById('vm-date').value=new Date().toISOString().split('T')[0];
  document.getElementById('vm-purpose').value='';
  document.getElementById('vm-notes').value='';
  document.getElementById('vm-status').value='planned';
  document.getElementById('visit-modal').style.display='flex';
}

function viewVisit(id){
  const v=calVisits.find(x=>x.id==id); if(!v) return;
  document.getElementById('vm-id').value=v.id;
  document.getElementById('vm-date').value=v.visit_date;
  document.getElementById('vm-purpose').value=v.purpose;
  document.getElementById('vm-notes').value=v.notes||'';
  document.getElementById('vm-status').value=v.status;
  document.getElementById('vm-school').value=v.school_id;
  document.getElementById('visit-modal').style.display='flex';
}

async function saveVisit(){
  const id=document.getElementById('vm-id').value;
  const fd=new FormData();
  if(id){fd.append('action','update');fd.append('id',id);fd.append('status',document.getElementById('vm-status').value);fd.append('notes',document.getElementById('vm-notes').value);}
  else{fd.append('action','create');fd.append('school_id',document.getElementById('vm-school').value);fd.append('visit_date',document.getElementById('vm-date').value);fd.append('purpose',document.getElementById('vm-purpose').value);fd.append('notes',document.getElementById('vm-notes').value);fd.append('status',document.getElementById('vm-status').value);}
  const r=await fetch('api/visits.php',{method:'POST',body:fd}).then(r=>r.json());
  if(r.success){toast(r.message,'success');closeModal('visit-modal');loadCalendar();}else toast(r.message,'error');
}

function delVisit(id){
  showConfirm('Delete Visit','This visit record will be permanently removed.',async()=>{
    const fd=new FormData();fd.append('action','delete');fd.append('id',id);
    const r=await fetch('api/visits.php',{method:'POST',body:fd}).then(r=>r.json());
    if(r.success){toast(r.message,'success');loadCalendar();}else toast(r.message,'error');
  },false);
}

// ================ YEAR-OVER-YEAR COMPARISON (Dashboard) ================
function renderYoYChart(){
  const canvas=document.getElementById('yoy-chart'); if(!canvas) return;
  const courses=['BSIT','BSCRIM','BSHM','BSEDUC','BSOAD'];
  const colors=['#2563eb','#16a34a','#dc2626','#d97706','#7c3aed'];
  if(window.yoyChart) window.yoyChart.destroy();
  window.yoyChart=new Chart(canvas.getContext('2d'),{
    type:'bar',
    data:{
      labels:courses,
      datasets:[
        {label:'2024',data:[TD[2024].bsit,TD[2024].bscrim,TD[2024].bshm,TD[2024].bseduc,TD[2024].bsoad],backgroundColor:'rgba(128,0,0,.35)',borderColor:'#800000',borderWidth:2,borderRadius:5},
        {label:'2025',data:[TD[2025].bsit,TD[2025].bscrim,TD[2025].bshm,TD[2025].bseduc,TD[2025].bsoad],backgroundColor:'rgba(128,0,0,.6)',borderColor:'#800000',borderWidth:2,borderRadius:5},
        {label:'2026',data:[TD[2026].bsit,TD[2026].bscrim,TD[2026].bshm,TD[2026].bseduc,TD[2026].bsoad],backgroundColor:'#800000',borderColor:'#5a0000',borderWidth:2,borderRadius:5},
      ]
    },
    options:{responsive:true,maintainAspectRatio:true,plugins:{legend:{position:'top',labels:{font:{size:12},padding:14}}},scales:{y:{beginAtZero:true,grid:{color:'rgba(0,0,0,.04)'},ticks:{font:{size:11}}},x:{grid:{display:false},ticks:{font:{size:12,weight:'700'}}}}}
  });
}

// Check URL for reset token on page load
document.addEventListener('DOMContentLoaded',()=>{
  const params=new URLSearchParams(window.location.search);
  const rt=params.get('reset_token');
  if(rt){ showResetModal(rt); history.replaceState({},'',window.location.pathname); }
});

// ── GOOGLE LOGIN ────────────────────────────────────────
async function handleGoogleLogin(response){
  if(!response||!response.credential){toast('Google login failed.','error');return;}
  const fd=new FormData();
  fd.append('action','google_login');
  fd.append('credential',response.credential);
  const r=await fetch('api/auth.php',{method:'POST',body:fd}).then(r=>r.json()).catch(()=>({success:false,message:'Connection error'}));
  if(r.success){
    toast('Signed in with Google! 🎉','success');
    loginOK(r.user);
  } else {
    toast(r.message||'Google login failed. Make sure your Google account is registered.','error');
  }
}

// ── DARK MODE ────────────────────────────────────────────
function applyDark(on){
  if(on){
    document.body.classList.add('dark-mode');
    const lbl=document.getElementById('dm-lbl');
    const ico=document.getElementById('dm-icon');
    if(lbl)lbl.textContent='Light';
    if(ico){ico.setAttribute('data-lucide','sun');lucide.createIcons();}
  } else {
    document.body.classList.remove('dark-mode');
    const lbl=document.getElementById('dm-lbl');
    const ico=document.getElementById('dm-icon');
    if(lbl)lbl.textContent='Dark';
    if(ico){ico.setAttribute('data-lucide','moon');lucide.createIcons();}
  }
}
function toggleDarkMode(){
  const isDark=document.body.classList.contains('dark-mode');
  applyDark(!isDark);
  localStorage.setItem('olshco_dark',isDark?'0':'1');
}

// ── PDF REPORT ────────────────────────────────────────────
async function downloadPDF(btn){
  const orig=btn.innerHTML;
  btn.disabled=true;
  btn.innerHTML='<div class="spin" style="width:13px;height:13px;border-width:2px;border-top-color:#800000;"></div>';
  try{
    const [sr,vr]=await Promise.all([
      fetch('api/schools.php?action=list').then(r=>r.json()).catch(()=>({success:false,data:[],stats:{}})),
      fetch('api/visits.php?action=list&month='+new Date().toISOString().slice(0,7)).then(r=>r.json()).catch(()=>({success:false,data:[]})),
    ]);
    const rr=CU?.role==='admin'
      ? await fetch('api/data.php?action=get_reports').then(r=>r.json()).catch(()=>({success:false,stats:{}}))
      : {success:false,stats:{}};
    if(!sr.success){toast('Could not load data.','error');return;}
    const s=sr.stats||{},data=sr.data||[],visits=vr.data||[],rs=rr.stats||{};
    const d=new Date().toLocaleDateString('en-PH',{year:'numeric',month:'long',day:'numeric'});
    const top10=[...data].sort((a,b)=>b.total-a.total).slice(0,10);
    const win=window.open('','_blank');
    if(!win){toast('Allow popups to generate PDF.','warning');return;}
    const rows=data.map((sc,i)=>`<tr><td>${i+1}</td><td>${esc(sc.school_name)}</td><td>${sc.bsit||0}</td><td>${sc.bscrim||0}</td><td>${sc.bshm||0}</td><td>${sc.bseduc||0}</td><td>${sc.bsoad||0}</td><td><b style="color:#800000">${sc.total||0}</b></td><td>${sc.year}</td><td><span class="badge b-${sc.status}">${sc.status}</span></td></tr>`).join('');
    const topRows=top10.map((sc,i)=>`<tr><td>${i+1}</td><td><b>${esc(sc.school_name)}</b></td><td>${sc.bsit||0}</td><td>${sc.bscrim||0}</td><td>${sc.bshm||0}</td><td>${sc.bseduc||0}</td><td>${sc.bsoad||0}</td><td><b style="color:#800000">${sc.total||0}</b></td></tr>`).join('');
    const distRows=[['BSIT',s.bsit||0],['BSCRIM',s.bscrim||0],['BSHM',s.bshm||0],['BSEDUC',s.bseduc||0],['BSOAD',s.bsoad||0]].map(([cn,cv])=>{const pct=(s.grand_total||0)>0?Math.round(cv/s.grand_total*100):0;return `<div style="margin-bottom:8px"><div style="display:flex;justify-content:space-between;font-size:11.5px;font-weight:600;margin-bottom:2px"><span>${cn}</span><span>${cv} (${pct}%)</span></div><div style="height:5px;background:#f1f5f9;border-radius:3px;overflow:hidden"><div style="height:100%;width:${pct}%;background:#800000;border-radius:3px"></div></div></div>`;}).join('');
    const visitRows=visits.length>0?`<h2>School Visits — This Month</h2><table><thead><tr><th>Date</th><th>School</th><th>Purpose</th><th>Notes</th><th>Status</th></tr></thead><tbody>${visits.map(v=>`<tr><td>${v.visit_date}</td><td>${esc(v.school_name||'—')}</td><td>${esc(v.purpose)}</td><td style="color:#64748b;font-size:10px">${esc(v.notes||'—')}</td><td><span class="badge b-${v.status}">${v.status}</span></td></tr>`).join('')}</tbody></table>`:'';
    const adminStats=CU?.role==='admin'?`<div class="sbox"><div class="slbl">Total Users</div><div class="sval">${rs.total_users||0}</div></div><div class="sbox"><div class="slbl">Activity Logs</div><div class="sval">${rs.total_logs||0}</div></div><div class="sbox"><div class="slbl">Announcements</div><div class="sval">${rs.total_announcements||0}</div></div>`:'';
    win.document.write(`<!DOCTYPE html><html><head><meta charset="UTF-8"/><title>OLSHCO Report</title><style>*{box-sizing:border-box;margin:0;padding:0;}body{font-family:Arial,sans-serif;padding:24px;color:#1e293b;}.header{background:#800000;color:#fff;padding:20px 24px;border-radius:10px;margin-bottom:20px;text-align:center;}.header h1{font-size:20px;font-weight:900;}.header p{font-size:11px;opacity:.75;margin-top:3px;}h2{font-size:13px;font-weight:800;color:#800000;border-left:4px solid #800000;padding-left:9px;margin:18px 0 10px;}.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:9px;margin-bottom:16px;}.sbox{border:1.5px solid #e2e8f0;border-radius:8px;padding:11px;border-left:4px solid #800000;background:#fff9f9;}.slbl{font-size:9px;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.5px;}.sval{font-size:22px;font-weight:900;color:#0f172a;margin-top:1px;}table{width:100%;border-collapse:collapse;font-size:11px;margin-bottom:14px;}th{background:#800000;color:#fff;padding:7px 9px;text-align:left;font-size:10px;font-weight:700;}td{padding:6px 9px;border-bottom:1px solid #f1f5f9;}tr:nth-child(even)td{background:#fff9f9;}tfoot td{background:#fef2f2;font-weight:700;border-top:2px solid #800000;}.badge{padding:1px 7px;border-radius:20px;font-size:9px;font-weight:700;}.b-active,.b-completed{background:#dcfce7;color:#166534;}.b-inactive,.b-cancelled{background:#fee2e2;color:#991b1b;}.b-planned{background:#dbeafe;color:#1e40af;}.footer{text-align:center;font-size:10px;color:#94a3b8;border-top:1px solid #e2e8f0;padding-top:12px;margin-top:20px;}@media print{@page{margin:.8cm}body{padding:0}}</style></head><body>
    <div class="header"><h1>🎓 OLSHCO Marketing Tracker — Enrollment Report</h1><p>Our Lady of the Sacred Heart College of Guimba, Inc.</p><p style="margin-top:5px;opacity:.6;">Generated: ${d} &nbsp;|&nbsp; By: ${esc(CU?.name||'')} (${CU?.role||''})</p></div>
    <h2>System Overview</h2><div class="stats"><div class="sbox"><div class="slbl">Total Schools</div><div class="sval">${s.school_count||data.length}</div></div><div class="sbox"><div class="slbl">Active Schools</div><div class="sval">${s.active_count||0}</div></div><div class="sbox"><div class="slbl">Total Students</div><div class="sval">${Number(s.grand_total||0).toLocaleString()}</div></div><div class="sbox"><div class="slbl">BSIT</div><div class="sval">${s.bsit||0}</div></div><div class="sbox"><div class="slbl">BSCRIM</div><div class="sval">${s.bscrim||0}</div></div><div class="sbox"><div class="slbl">BSHM</div><div class="sval">${s.bshm||0}</div></div><div class="sbox"><div class="slbl">BSEDUC</div><div class="sval">${s.bseduc||0}</div></div><div class="sbox"><div class="slbl">BSOAD</div><div class="sval">${s.bsoad||0}</div></div>${adminStats}</div>
    <h2>Course Distribution</h2>${distRows}
    <h2>Top 10 Schools</h2><table><thead><tr><th>#</th><th>School Name</th><th>BSIT</th><th>BSCRIM</th><th>BSHM</th><th>BSEDUC</th><th>BSOAD</th><th>Total</th></tr></thead><tbody>${topRows}</tbody></table>
    <h2>All Schools Record</h2><table><thead><tr><th>#</th><th>School Name</th><th>BSIT</th><th>BSCRIM</th><th>BSHM</th><th>BSEDUC</th><th>BSOAD</th><th>Total</th><th>Year</th><th>Status</th></tr></thead><tbody>${rows}</tbody><tfoot><tr><td colspan="2"><strong>GRAND TOTAL</strong></td><td>${s.bsit||0}</td><td>${s.bscrim||0}</td><td>${s.bshm||0}</td><td>${s.bseduc||0}</td><td>${s.bsoad||0}</td><td><strong>${s.grand_total||0}</strong></td><td colspan="2"></td></tr></tfoot></table>
    ${visitRows}
    <div class="footer">OLSHCO Marketing Tracker &nbsp;|&nbsp; Confidential &nbsp;|&nbsp; ${d}</div>
    </body></html>`);
    win.document.close();
    setTimeout(()=>win.print(), 700);
    toast('PDF opening...','info');
  } catch(err){toast('PDF error: '+err.message,'error');console.error(err);}
  finally{btn.disabled=false;btn.innerHTML=orig;lucide.createIcons();}
}

// HELPERS
function esc(s){if(!s)return '';return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');}
function fmtDate(dt){if(!dt)return '';return new Date(dt).toLocaleDateString('en-PH',{year:'numeric',month:'short',day:'numeric',hour:'2-digit',minute:'2-digit'});}
function closeModal(id){document.getElementById(id).style.display='none';}
document.addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('.overlay').forEach(m=>m.style.display='none');});
window.addEventListener('resize',()=>{if(window.innerWidth>=768){document.getElementById('sidebar').classList.remove('open');document.getElementById('sidebar-overlay').classList.remove('show');}document.getElementById('ham').style.display=window.innerWidth<768?'block':'none';});
</script>
</body>
</html>
