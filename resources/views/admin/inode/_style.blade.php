<style>
    /* Inode Manager: self-contained styles (forest green + gold to match the admin panel) */
    .ino { color:#1f2a24; font-size:14px; }
    .ino.card { background:#fff; border:1px solid #e3e9e5; border-radius:16px; box-shadow:0 1px 2px rgba(15,40,25,.04); }
    .ino .card-body { padding:20px; }
    @media (min-width:640px){ .ino .card-body { padding:28px; } }
    .ino h5 { font-size:18px; font-weight:700; color:#0f2a1c; margin:0 0 14px; }
    .ino h6 { font-size:14px; font-weight:700; color:#0f2a1c; margin:0 0 8px; }
    .ino .text-muted { color:#6b7a72; } .ino .text-danger { color:#dc2626; } .ino .text-warning { color:#d4a017; } .ino .text-success { color:#16a34a; }
    .ino .text-left { text-align:left !important; } .ino .text-right { text-align:right; } .ino .text-center { text-align:center; }
    .ino small { font-size:12px; } .ino hr { border:0; border-top:1px solid #e3e9e5; }
    .ino a { color:#1f6b3f; text-decoration:underline; text-underline-offset:2px; } .ino a:hover { color:#b8860b; }
    .ino code { background:#f1f5f2; padding:1px 5px; border-radius:4px; font-size:12px; word-break:break-all; }
    .ino .row { display:flex; flex-wrap:wrap; margin:0 -8px; }
    .ino .row > [class*="col-"] { padding:0 8px; width:100%; }
    .ino .col-6 { width:50% !important; } .ino .col-12 { width:100% !important; }
    @media (min-width:768px){
        .ino .col-md-1 { width:8.3333% !important; } .ino .col-md-2 { width:16.6667% !important; } .ino .col-md-3 { width:25% !important; }
        .ino .col-md-4 { width:33.3333% !important; } .ino .col-md-6 { width:50% !important; }
    }
    .ino .form-row { display:flex; flex-wrap:wrap; margin:0 -8px; }
    .ino .form-row > [class*="col-"] { padding:0 8px; width:100%; }
    .ino .form-inline { display:flex; align-items:center; flex-wrap:wrap; }
    .ino .mb-0{margin-bottom:0}.ino .mb-1{margin-bottom:4px}.ino .mb-2{margin-bottom:8px}.ino .mb-3{margin-bottom:16px}.ino .mb-4{margin-bottom:24px}
    .ino .mt-1{margin-top:4px}.ino .mt-2{margin-top:8px}.ino .mt-3{margin-top:16px}.ino .mt-4{margin-top:24px}.ino .mr-1{margin-right:4px}.ino .my-2{margin:8px 0}
    .ino .py-2{padding-top:8px;padding-bottom:8px}
    .ino .d-flex { display:flex; } .ino .flex-wrap { flex-wrap:wrap; } .ino .align-items-center { align-items:center; }
    .ino .align-items-start { align-items:flex-start; } .ino .justify-content-between { justify-content:space-between; }
    .ino .form-group { margin-bottom:14px; } .ino label { display:block; font-weight:600; font-size:13px; margin-bottom:4px; color:#1f2a24; }
    .ino label input[type=checkbox] { margin-right:6px; }
    .ino .form-control { display:block; width:100%; border:1px solid #cfd9d3; border-radius:10px; background:#fff; padding:9px 12px; font-size:14px; min-height:40px; }
    .ino .form-control:focus { outline:none; border-color:#2f9e5a; box-shadow:0 0 0 3px rgba(47,158,90,.2); }
    .ino .btn { display:inline-flex; align-items:center; justify-content:center; gap:6px; border:1px solid transparent; border-radius:10px; padding:9px 16px; font-size:14px; font-weight:600; cursor:pointer; text-decoration:none; line-height:1.2; transition:.15s; }
    .ino .btn:disabled { opacity:.55; cursor:not-allowed; }
    .ino .btn-sm { padding:6px 12px; font-size:13px; } .ino .btn-xs { padding:3px 10px; font-size:12px; } .ino .btn-block { width:100%; }
    .ino .btn-primary { background:#14442a; color:#fff; } .ino .btn-primary:hover { background:#1d5c3a; color:#fff; }
    .ino .btn-danger { background:#dc2626; color:#fff; } .ino .btn-danger:hover { background:#b91c1c; color:#fff; }
    .ino .btn-outline-primary { border-color:#14442a; color:#14442a; background:#fff; } .ino .btn-outline-primary:hover { background:#14442a; color:#fff; }
    .ino .btn-outline-secondary { border-color:#cfd9d3; color:#33443a; background:#fff; } .ino .btn-outline-secondary:hover { background:#f1f5f2; color:#14442a; }
    .ino .btn-outline-danger { border-color:#dc2626; color:#dc2626; background:#fff; } .ino .btn-outline-danger:hover { background:#dc2626; color:#fff; }
    .ino .badge { display:inline-block; border-radius:999px; padding:2px 9px; font-size:11px; font-weight:700; background:#e5e7eb; color:#374151; }
    .ino .badge-success { background:#dcfce7; color:#166534; } .ino .badge-warning { background:#fef3c7; color:#92400e; }
    .ino .badge-danger { background:#fee2e2; color:#991b1b; } .ino .badge-primary { background:#dbeafe; color:#1e40af; }
    .ino .badge-secondary { background:#e5e7eb; color:#374151; } .ino .badge-info { background:#cffafe; color:#155e75; }
    .ino .badge-dark { background:#1f2937; color:#fff; } .ino .badge-light { background:#fff; color:#374151; } .ino .border { border:1px solid #d1d5db; }
    .ino .alert { border-radius:10px; padding:10px 14px; margin-bottom:12px; } .ino .alert-success { background:#dcfce7; color:#166534; } .ino .alert-warning { background:#fef3c7; color:#92400e; }
    .ino .table-responsive { overflow-x:auto; -webkit-overflow-scrolling:touch; border:1px solid #e3e9e5; border-radius:12px; }
    .ino .table { width:100%; border-collapse:collapse; font-size:13.5px; }
    .ino .table th { background:#f4f8f5; color:#14442a; font-weight:700; text-align:center; padding:10px 12px; border-bottom:1px solid #e3e9e5; white-space:nowrap; font-size:12.5px; }
    .ino .table td { padding:9px 12px; border-bottom:1px solid #eef2ef; text-align:center; vertical-align:middle; }
    .ino .table tbody tr:hover { background:#fafcfb; } .ino .table-sm th, .ino .table-sm td { padding:6px 10px; }
    .ino .table-bordered td, .ino .table-bordered th { border:1px solid #e3e9e5; }
    .ino .pagination { display:flex; gap:4px; list-style:none; padding:0; flex-wrap:wrap; } .ino .pagination a, .ino .pagination span { display:inline-block; padding:5px 11px; border:1px solid #cfd9d3; border-radius:8px; text-decoration:none; font-size:13px; }
    .ino .pagination .active span { background:#14442a; color:#fff; border-color:#14442a; }
    .ino nav svg { width:16px; height:16px; display:inline; }
    .ino-card { border:1px solid #e3e9e5; border-radius:14px; background:#fff; padding:14px 16px; height:100%; }
    .ino-card .lbl { font-size:11.5px; color:#6b7a72; text-transform:uppercase; letter-spacing:.06em; font-weight:600; }
    .ino-card .val { font-size:24px; font-weight:700; color:#0f2a1c; line-height:1.3; word-break:break-word; }
    .ino-card .sub { font-size:12px; color:#8a988f; }
    .ino-bar { height:8px; background:#e3e9e5; border-radius:6px; overflow:hidden; }
    .ino-bar > span { display:block; height:100%; background:#2f9e5a; }
    .ino-bar.warn > span { background:#e0a21b; } .ino-bar.danger > span { background:#dc2626; }
    .ino-scanbar { border:1px solid #e3e9e5; border-radius:14px; background:#f4f8f5; padding:12px 14px; margin-bottom:16px; }
    .ino-note { font-size:13px; border-left:3px solid #2f9e5a; background:#f0f8f3; padding:8px 12px; border-radius:6px; color:#33443a; }
    .ino-note.warn { border-color:#e0a21b; background:#fffbeb; } .ino-note.bad { border-color:#dc2626; background:#fef2f2; }
    .ino-tab-link { cursor:pointer; color:#1f6b3f; }
    .ino-child td { background:#f4f8f5; } .ino-path { word-break:break-all; text-align:left !important; }
    .ino-chart { position:relative; height:280px; }
    @media (max-width:576px) { .ino-card .val { font-size:20px; } }
</style>
