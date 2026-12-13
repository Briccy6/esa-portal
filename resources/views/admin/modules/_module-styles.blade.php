<style>
.module-page{--mp-primary:#315d4d;--mp-dark:#24483b;--mp-gold:#d3a84f;--mp-ink:#1f3028;--mp-muted:#718078;--mp-border:#dde5df;--mp-bg:#f6f8f6;padding:24px}
.module-page{max-width:1360px;margin:0 auto}
.module-hero,.module-panel{background:#fff;border:1px solid var(--mp-border);border-radius:16px;box-shadow:0 10px 30px rgba(27,59,45,.07)}
.module-hero{min-height:150px;margin-bottom:20px;overflow:hidden;color:#fff;background:radial-gradient(circle at 82% 20%,rgba(211,168,79,.18),transparent 22%),linear-gradient(135deg,#172f27 0%,#315d4d 72%,#3d765f 100%);display:flex;align-items:center;justify-content:space-between;padding:28px 32px;position:relative}
.module-hero:after{content:"";position:absolute;right:-55px;bottom:-95px;width:230px;height:230px;border:34px solid rgba(255,255,255,.055);border-radius:50%}
.module-hero-copy,.module-actions{position:relative;z-index:1}
.module-eyebrow{margin-bottom:7px;color:#dce8e1;font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.module-hero h1{margin:0 0 7px;color:#fff;font-family:'Newsreader',serif;font-size:clamp(28px,3vw,40px);line-height:1}
.module-hero p{margin:0;color:#d2ded7}
.module-actions{display:flex;gap:10px}
.module-btn{min-height:44px;display:inline-flex;align-items:center;justify-content:center;gap:8px;border-radius:9px;padding:9px 15px;text-decoration:none;font-size:13px;font-weight:800;transition:.16s ease}
.module-btn-primary{border:1px solid #fff;background:#fff;color:var(--mp-primary)}
.module-btn-primary:hover{background:#edf4f0;color:var(--mp-dark)}
.module-btn-outline{border:1px solid rgba(255,255,255,.28);background:rgba(255,255,255,.08);color:#fff;backdrop-filter:blur(8px)}
.module-btn-outline:hover{background:rgba(255,255,255,.16);color:#fff}
.module-btn-green{border:1px solid var(--mp-primary);background:var(--mp-primary);color:#fff}
.module-btn-green:hover{background:var(--mp-dark);color:#fff}
.module-btn-danger{border:1px solid #dc6a70;background:#fff;color:#b54c52}
.module-btn-danger:hover{background:#b54c52;border-color:#b54c52;color:#fff}
.module-btn-ghost{border:1px solid var(--mp-border);background:#fff;color:#59685f}
.module-panel{overflow:hidden}
.module-panel-header{min-height:68px;display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--mp-border)}
.module-panel-header h2{margin:0;color:var(--mp-ink);font-size:17px;font-weight:800}
.module-count{height:30px;display:inline-flex;align-items:center;padding:0 10px;border-radius:999px;background:#edf3ef;color:var(--mp-primary);font-size:12px;font-weight:800}
.module-filter{margin-bottom:20px;padding:18px}
.module-filter-grid{display:grid;grid-template-columns:minmax(180px,1fr) minmax(180px,1fr) 170px;gap:14px;align-items:end}
.module-field label,.module-form-group label{display:block;margin:0 0 7px;color:var(--mp-ink);font-size:13px;font-weight:800}
.module-field .form-select,.module-form-group .form-select,.module-form-group .form-control{height:46px;border:1px solid var(--mp-border);border-radius:9px;color:var(--mp-ink);background:#fbfcfb;font-size:14px}
.module-form-group textarea.form-control{height:auto;min-height:110px}
.module-field .form-select:focus,.module-form-group .form-select:focus,.module-form-group .form-control:focus{border-color:#719889;box-shadow:0 0 0 3px rgba(49,93,77,.11)}
.module-form-group .select2-container{width:100%!important}
.module-form-group .select2-container--default .select2-selection--multiple{min-height:46px;border:1px solid var(--mp-border);border-radius:9px;background:#fbfcfb;padding:5px 9px}
.module-form-group .select2-container--default.select2-container--focus .select2-selection--multiple{border-color:#719889;box-shadow:0 0 0 3px rgba(49,93,77,.11)}
.module-form-group .select2-container--default .select2-selection--multiple .select2-selection__rendered{display:flex;flex-wrap:wrap;gap:5px;padding:0}
.module-form-group .select2-container--default .select2-selection--multiple .select2-selection__choice{margin:2px 0;padding:4px 8px;border:1px solid #d5e5dc;border-radius:7px;background:#edf4f0;color:var(--mp-primary);font-size:12px}
.module-form-group .select2-container--default .select2-selection--multiple .select2-selection__choice__remove{margin-right:5px;color:var(--mp-primary)}
.module-field-hint{display:block;margin-top:7px;color:var(--mp-muted);font-size:12px;line-height:1.5}
.module-submit{height:46px;border:0;border-radius:9px;background:var(--mp-primary);color:#fff;font-weight:800}
.module-table{margin:0;border-collapse:separate;border-spacing:0}
.module-table thead th{padding:13px 18px;border:0;background:#f7f9f7;color:#66756d;font-size:11px;font-weight:800;letter-spacing:.055em;text-transform:uppercase}
.module-table tbody td{height:76px;padding:14px 18px;border:0;border-bottom:1px solid #edf1ee;color:#405247;background:#fff;vertical-align:middle;font-size:14px}
.module-table tbody tr:last-child td{border-bottom:0}
.module-name{display:flex;align-items:center;gap:10px;color:var(--mp-ink);font-weight:800}
.module-icon{width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;flex:0 0 38px;border-radius:10px;background:#edf4f0;color:var(--mp-primary)}
.module-badge{display:inline-flex;align-items:center;gap:6px;padding:7px 9px;border-radius:7px;background:#e8f4ef;color:#315d4d;font-size:12px;font-weight:800}
.module-row-actions{display:flex;justify-content:flex-end;gap:7px}
.module-row-actions form{margin:0}
.module-row-actions .module-btn{min-height:38px;padding:7px 10px}
.module-mobile-list{display:none}
.module-empty{padding:54px 20px;text-align:center;color:var(--mp-muted)}
.module-form-body{padding:22px}
.module-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
.module-form-grid .full{grid-column:1/-1}
.module-form-footer{display:flex;justify-content:flex-end;gap:10px;padding:16px 22px;border-top:1px solid var(--mp-border);background:#fbfcfb}
.module-form-footer .module-btn{min-width:132px}
.module-warning{display:flex;gap:10px;margin-bottom:18px;padding:13px;border:1px solid #eadbb4;border-radius:9px;background:#fffaf0;color:#7d6841;font-size:13px;line-height:1.5}
.module-warning i{margin-top:2px}
.module-random-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.module-random-grid .wide{grid-column:1/-1}
.module-lesson-list{border:1px solid var(--mp-border);border-radius:11px;overflow:hidden}
.module-lesson-row{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:13px 15px;border-bottom:1px solid #edf1ee;color:var(--mp-ink)}
.module-lesson-row:last-child{border-bottom:0}
.module-lesson-row form{margin:0}
@media(max-width:991px){.module-filter-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.module-submit{width:100%}.module-random-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:767px){
.module-page{padding:12px}
.module-hero{min-height:172px;align-items:flex-start;flex-direction:column;gap:18px;padding:24px 20px;border-radius:14px}
.module-actions{width:100%;display:grid;grid-template-columns:1fr 1fr}
.module-actions .module-btn{width:100%}
.module-filter{padding:14px}
.module-filter-grid,.module-form-grid,.module-random-grid{grid-template-columns:1fr}
.module-form-grid .full,.module-random-grid .wide{grid-column:auto}
.module-panel-header{min-height:58px;padding:14px 16px}
.module-table-responsive{display:none}
.module-mobile-list{display:grid;gap:10px;padding:12px;background:#f7f9f7}
.module-mobile-card{border:1px solid var(--mp-border);border-radius:12px;background:#fff;padding:14px}
.module-mobile-top{display:flex;align-items:center;gap:10px;margin-bottom:12px}
.module-mobile-card h3{margin:0;color:var(--mp-ink);font-size:15px;font-weight:800}
.module-mobile-meta{display:grid;grid-template-columns:1fr 1fr;gap:10px;padding:11px 0;border-top:1px solid #edf1ee;border-bottom:1px solid #edf1ee}
.module-mobile-label{display:block;margin-bottom:3px;color:#8b9891;font-size:10px;font-weight:800;letter-spacing:.05em;text-transform:uppercase}
.module-mobile-value{color:#405247;font-size:12px}
.module-mobile-action{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:12px}
.module-mobile-action .module-row-actions{flex-wrap:wrap}
.module-form-body{padding:16px}
.module-form-footer{display:grid;grid-template-columns:1fr 1fr;padding:14px 16px}
.module-form-footer .module-btn{width:100%}
.module-form-group .select2-container--default .select2-selection--multiple{min-height:46px}
.module-lesson-row{align-items:flex-start}
.module-lesson-row .module-btn{flex:0 0 auto}
}
</style>
