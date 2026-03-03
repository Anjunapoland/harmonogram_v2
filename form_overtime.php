<?php
require_once __DIR__ . '/includes/layout.php';
$user = require_login();
$formsVisible = get_setting('forms_visible', '1') === '1';
if (!$formsVisible && !is_admin()) { header('Location: schedule.php'); exit; }
layout_start('Wniosek o czas wolny');
?>

<style>
.fwrap{max-width:800px;margin:0 auto;padding:16px 24px}
.fheader{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px}
.fheader-left{display:flex;align-items:center;gap:12px}
.fhicon{width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#ea580c,#f97316);display:flex;align-items:center;justify-content:center}
.fhicon svg{width:18px;height:18px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.fhtitle{font-size:18px;font-weight:800;color:#1c1917}
.fback{font-size:12px;color:#78716c;text-decoration:none;display:flex;align-items:center;gap:4px}
.fback:hover{color:#ea580c}
.fback svg{width:14px;height:14px}
.finput-group{margin-bottom:14px}
.finput-row{display:flex;gap:12px;flex-wrap:wrap}
.finput-row .finput-group{flex:1;min-width:180px}
.finput-label{font-size:12px;font-weight:700;color:#1c1917;margin-bottom:4px;display:block}
.finput-hint{font-size:11px;color:#a8a29e;margin-bottom:4px;display:block}
.finput{width:100%;padding:9px 12px;border:1.5px solid #e7e5e4;border-radius:10px;font-size:13px;font-family:inherit;transition:border-color .2s,box-shadow .2s;color:#1c1917;box-sizing:border-box}
.finput:focus{border-color:#ea580c;box-shadow:0 0 0 3px rgba(234,88,12,.1);outline:none}
.factions{display:flex;gap:10px;margin:16px 0;flex-wrap:wrap}

/* Dynamic rows */
.ot-rows-wrap{margin-bottom:14px}
.ot-row{display:flex;gap:8px;align-items:center;margin-bottom:6px;animation:otRowIn .25s ease-out}
@keyframes otRowIn{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:translateY(0)}}
.ot-row-num{width:24px;height:24px;border-radius:6px;background:#f5f5f4;font-size:10px;font-weight:800;color:#78716c;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.ot-row .finput{flex:1;min-width:0}
.ot-row-date{max-width:180px}
.ot-row-hrs{max-width:100px}
.ot-remove{width:28px;height:28px;border:none;background:none;color:#d6d3d1;cursor:pointer;border-radius:6px;display:flex;align-items:center;justify-content:center;transition:color .15s,background .15s;flex-shrink:0}
.ot-remove:hover{color:#dc2626;background:#fef2f2}
.ot-add-btn{display:flex;align-items:center;gap:6px;padding:8px 14px;border:1.5px dashed #e7e5e4;border-radius:10px;background:none;color:#78716c;font-size:12px;font-weight:600;cursor:pointer;transition:border-color .2s,color .2s;font-family:inherit}
.ot-add-btn:hover{border-color:#ea580c;color:#ea580c}
.ot-summary{background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;padding:12px 16px;font-size:13px;color:#9a3412;margin-bottom:14px;display:flex;gap:16px;flex-wrap:wrap}
.ot-summary strong{font-size:16px}

/* Preview */
.fpreview{background:#fff;border:1.5px solid #e7e5e4;border-radius:16px;overflow:hidden}
.fpreview-head{background:#fafaf9;padding:10px 20px;border-bottom:1px solid #f5f5f4;display:flex;align-items:center;justify-content:space-between}
.fpreview-label{font-size:11px;font-weight:700;color:#78716c;text-transform:uppercase;letter-spacing:.04em}
.fdoc{padding:28px 32px;font-family:'Times New Roman',Times,serif;font-size:12px;line-height:1.6;color:#000}
.fdoc-title{text-align:center;font-size:14px;font-weight:700;margin-bottom:16px}
.fdoc-field{border-bottom:1px dotted #999;display:inline-block;min-width:160px;padding:0 4px;font-weight:600;color:#1c1917}
.fdoc-field-sm{min-width:60px}
.fdoc-field-block{border:1px solid #ccc;min-height:24px;padding:2px 6px;margin:2px 0;border-radius:2px;display:inline-block;min-width:80px}
.fdoc-table{width:100%;border-collapse:collapse;margin:10px 0}
.fdoc-table th,.fdoc-table td{border:1px solid #999;padding:4px 8px;font-size:11px;text-align:left}
.fdoc-table th{background:#f5f5f5;font-weight:700}
.fdoc-sig{margin-top:40px;display:grid;grid-template-columns:1fr 1fr;gap:40px}
.fdoc-sig-block{text-align:center;font-size:11px;color:#666}
.fdoc-sig-line{border-top:1px solid #999;margin-top:50px;padding-top:4px}

@media print{
    body *{visibility:hidden}
    .fpreview,.fpreview *{visibility:visible}
    .fpreview{position:absolute;left:0;top:0;width:100%;border:none;border-radius:0}
    .fpreview-head{display:none}
    .fdoc{padding:15mm 20mm;font-size:11pt;line-height:1.4}
    .fdoc-title{font-size:13pt}
    .fdoc-table th,.fdoc-table td{font-size:10pt;padding:3px 6px}
}
</style>

<div class="fwrap">
    <div class="fheader">
        <div class="fheader-left">
            <div class="fhicon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
            <div class="fhtitle">Wniosek o czas wolny za nadgodziny</div>
        </div>
        <a href="forms.php" class="fback">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            Powrot do listy
        </a>
    </div>

    <!-- Editable fields -->
    <div class="finput-row">
        <div class="finput-group">
            <label class="finput-label">Imie i nazwisko</label>
            <input class="finput" type="text" id="otName" value="<?=h($user['full_name'])?>" oninput="up()">
        </div>
        <div class="finput-group">
            <label class="finput-label">Stanowisko sluzbowe</label>
            <input class="finput" type="text" id="otPosition" placeholder="np. specjalista ds. kultury" oninput="up()">
        </div>
    </div>
    <div class="finput-row">
        <div class="finput-group">
            <label class="finput-label">Data wniosku</label>
            <input class="finput" type="date" id="otDate" value="<?=date('Y-m-d')?>" oninput="up()">
        </div>
        <div class="finput-group">
            <label class="finput-label">Laczna liczba godzin nadliczbowych</label>
            <label class="finput-hint">Calkowita liczba nadgodzin na Twoim koncie</label>
            <input class="finput" type="number" id="otTotal" value="0" min="0" step="0.5" oninput="up()">
        </div>
    </div>

    <!-- Dynamic rows -->
    <div class="finput-group">
        <label class="finput-label">Dni wolne do odbioru</label>
        <label class="finput-hint">Wpisz daty i liczbe godzin do odbioru w kazdym dniu (maks. 14 wierszy)</label>
    </div>
    <div class="ot-rows-wrap" id="otRows">
        <div class="ot-row" data-idx="0">
            <span class="ot-row-num">1</span>
            <input class="finput ot-row-date" type="date" oninput="up()">
            <input class="finput ot-row-hrs" type="number" value="8.5" min="0" step="0.5" placeholder="godz." oninput="up()">
            <button class="ot-remove" onclick="removeRow(this)" title="Usun">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
    </div>
    <button class="ot-add-btn" id="otAddBtn" onclick="addRow()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Dodaj kolejny dzien
    </button>

    <!-- Summary -->
    <div class="ot-summary" id="otSummary">
        <div>Razem do odbioru: <strong id="otSumHrs">8.5</strong> godz.</div>
        <div>Pozostanie na koncie: <strong id="otRemain">0</strong> godz.</div>
    </div>

    <div class="factions">
        <button class="btn btn-primary" onclick="doPrint()">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:6px;vertical-align:-2px"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
            Drukuj / Zapisz PDF
        </button>
    </div>

    <!-- Document preview -->
    <div class="fpreview" id="printArea">
        <div class="fpreview-head">
            <span class="fpreview-label">Podglad dokumentu</span>
        </div>
        <div class="fdoc">
            <div style="text-align:right;font-size:11px;margin-bottom:8px">
                <span id="docPlace">Strzegom</span>, dnia <span class="fdoc-field fdoc-field-sm" id="docDate"></span> r.
            </div>

            <div style="margin-bottom:16px">
                <p style="margin:3px 0">Imie i nazwisko: <span class="fdoc-field" id="docName"></span></p>
                <p style="margin:3px 0">Stanowisko sluzbowe: <span class="fdoc-field" id="docPosition"></span></p>
            </div>

            <div class="fdoc-title">WNIOSEK<br>o udzielenie czasu wolnego za godziny ponadnormatywne</div>

            <p>W zwiazku z przepracowanymi godzinami ponadnormatywnymi <span class="fdoc-field fdoc-field-sm" id="docTotalHrs">0</span> godz., prosze o udzielenie mi czasu wolnego w dniach:</p>

            <table class="fdoc-table" id="docTable">
                <thead><tr><th style="width:30px">Lp.</th><th>Data</th><th style="width:100px">Liczba godzin</th></tr></thead>
                <tbody id="docTbody">
                    <tr><td>1</td><td></td><td>8.5</td></tr>
                </tbody>
            </table>

            <p style="margin-top:12px">
                Razem do odbioru: <span class="fdoc-field fdoc-field-sm" id="docSumHrs">8.5</span> godz.
                (do wykorzystania pozostalo: <span class="fdoc-field fdoc-field-sm" id="docRemain">0</span> godz.)
            </p>

            <div class="fdoc-sig">
                <div>
                    <div class="fdoc-sig-line">Podpis pracownika</div>
                </div>
                <div>
                    <div class="fdoc-sig-line">Podpis przelozonego</div>
                </div>
            </div>

            <div style="margin-top:40px;border-top:1px solid #ccc;padding-top:12px">
                <p style="font-size:11px;color:#666;margin:0"><strong>Decyzja Dyrektora:</strong></p>
                <p style="margin:6px 0">Wyraza sie zgode / Nie wyraza sie zgody*</p>
                <div style="margin-top:30px;width:250px">
                    <div class="fdoc-sig-line">Data i podpis Dyrektora</div>
                </div>
                <p style="font-size:9px;color:#999;margin-top:12px">* niepotrzebne skreslic</p>
            </div>
        </div>
    </div>
</div>

<script>
var MAX_ROWS=14;
function getRows(){return document.querySelectorAll('.ot-row');}
function addRow(){
    var rows=getRows();
    if(rows.length>=MAX_ROWS){alert('Maksymalnie '+MAX_ROWS+' wierszy.');return;}
    var n=rows.length;
    var div=document.createElement('div');
    div.className='ot-row';
    div.dataset.idx=n;
    div.innerHTML='<span class="ot-row-num">'+(n+1)+'</span>'
        +'<input class="finput ot-row-date" type="date" oninput="up()">'
        +'<input class="finput ot-row-hrs" type="number" value="8.5" min="0" step="0.5" placeholder="godz." oninput="up()">'
        +'<button class="ot-remove" onclick="removeRow(this)" title="Usun"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>';
    document.getElementById('otRows').appendChild(div);
    renumber();up();
}
function removeRow(btn){
    var rows=getRows();
    if(rows.length<=1){alert('Musi pozostac przynajmniej jeden wiersz.');return;}
    btn.closest('.ot-row').remove();
    renumber();up();
}
function renumber(){
    getRows().forEach(function(r,i){r.querySelector('.ot-row-num').textContent=i+1;});
}
function up(){
    var name=document.getElementById('otName').value;
    var pos=document.getElementById('otPosition').value;
    var dt=document.getElementById('otDate').value;
    var total=parseFloat(document.getElementById('otTotal').value)||0;

    document.getElementById('docName').textContent=name;
    document.getElementById('docPosition').textContent=pos;
    if(dt){var p=dt.split('-');document.getElementById('docDate').textContent=p[2]+'.'+p[1]+'.'+p[0];}
    document.getElementById('docTotalHrs').textContent=total;

    var tbody=document.getElementById('docTbody');
    tbody.innerHTML='';
    var sum=0;
    getRows().forEach(function(r,i){
        var d=r.querySelector('.ot-row-date').value;
        var h=parseFloat(r.querySelector('.ot-row-hrs').value)||0;
        sum+=h;
        var dp='';
        if(d){var pp=d.split('-');dp=pp[2]+'.'+pp[1]+'.'+pp[0];}
        var tr=document.createElement('tr');
        tr.innerHTML='<td>'+(i+1)+'</td><td>'+dp+'</td><td>'+h+'</td>';
        tbody.appendChild(tr);
    });

    document.getElementById('otSumHrs').textContent=sum;
    document.getElementById('docSumHrs').textContent=sum;
    var remain=Math.max(0,total-sum);
    document.getElementById('otRemain').textContent=remain;
    document.getElementById('docRemain').textContent=remain;
}
function doPrint(){
    var n=document.getElementById('otName').value.trim();
    if(!n){alert('Wypelnij imie i nazwisko.');document.getElementById('otName').focus();return;}
    window.print();
}
up();
</script>

<?php layout_end(); ?>
