/**
 * Limelight Studio — Preset order backend (Google Apps Script)
 *
 * Website theke order ashe (bKash/Nagad/Bank) -> screenshot Drive folder e save hoy -> "Orders" sheet e row jog hoy
 * -> admin ke email jay. Sheet e Status "Approved" korle client er email e preset link chole jay.
 *
 * Setup: SETUP.md dekho. Shudhu niche CONFIG ta puron koro.
 */

const CONFIG = {
  // Payment screenshot gula je Drive folder e jabe (folder URL er sesh er ID ta)
  UPLOAD_FOLDER_ID: 'PASTE_UPLOAD_FOLDER_ID_HERE',

  // Notun order ashle ei email e notification jabe
  ADMIN_EMAIL: 'limelightstudioofficial@gmail.com',

  STUDIO_NAME: 'Limelight Studio',

  // Package -> dam ar delivery link. Website er package id er sathe mil thakte hobe.
  // Alada alada pack er alada Drive link thakle ekhane bodle dao.
  PACKAGES: {
    pro60:  { name: '60+ Professional Tuned Presets', price: 499, link: 'https://drive.google.com/drive/folders/1DwnWZnZz5vEE3VHlYR4GjgYiUdrR3FNN' },
    sk8:    { name: '8+ SK Signature Presets',        price: 499, link: 'https://drive.google.com/drive/folders/1DwnWZnZz5vEE3VHlYR4GjgYiUdrR3FNN' },
    bundle: { name: 'Full Bundle (both collections)', price: 699, link: 'https://drive.google.com/drive/folders/1DwnWZnZz5vEE3VHlYR4GjgYiUdrR3FNN' }
  }
};

const SHEET_NAME = 'Orders';
const HEADERS = ['Time', 'Order ID', 'Name', 'Email', 'Phone', 'Package', 'Amount (Tk)',
  'Method', 'Sender number', 'TrxID', 'Screenshot', 'Status', 'Note', 'Link sent'];
const COL = Object.fromEntries(HEADERS.map((h, i) => [h, i + 1]));
const MAX_BYTES = 5 * 1024 * 1024;

/** Ekbar chalao: sheet, dropdown ar approve trigger set kore dey. */
function setup() {
  const ss = SpreadsheetApp.getActive();
  let sh = ss.getSheetByName(SHEET_NAME);
  if (!sh) sh = ss.insertSheet(SHEET_NAME);
  sh.getRange(1, 1, 1, HEADERS.length).setValues([HEADERS]).setFontWeight('bold');
  sh.setFrozenRows(1);
  const rule = SpreadsheetApp.newDataValidation()
    .requireValueInList(['Pending', 'Approved', 'Rejected'], true).build();
  sh.getRange(2, COL['Status'], sh.getMaxRows() - 1, 1).setDataValidation(rule);

  ScriptApp.getProjectTriggers()
    .filter(t => t.getHandlerFunction() === 'onStatusEdit')
    .forEach(t => ScriptApp.deleteTrigger(t));
  ScriptApp.newTrigger('onStatusEdit').forSpreadsheet(ss).onEdit().create();

  DriveApp.getFolderById(CONFIG.UPLOAD_FOLDER_ID); // folder ID thik ache ki na check
}

/** Website theke order ashe (bKash/Nagad/Bank) ekhane. */
function doPost(e) {
  const lock = LockService.getScriptLock();
  try {
    lock.waitLock(20000);
    const d = JSON.parse(e.postData.contents);
    const pkg = CONFIG.PACKAGES[d.package];
    const email = String(d.email || '').trim();
    const trx = String(d.trxId || '').trim().toUpperCase().replace(/\s/g, '');
    const method = ['bKash', 'Nagad', 'Bank'].includes(d.method) ? d.method : 'bKash';

    if (!pkg) return out({ ok: false, error: 'Package pawa jay ni.' });
    if (!d.name || !/^\S+@\S+\.\S+$/.test(email)) return out({ ok: false, error: 'Nam ar sothik email din.' });
    const trxOk = method === 'Bank' ? /^[A-Z0-9\-\/]{4,30}$/.test(trx) : /^[A-Z0-9]{8,12}$/.test(trx);
    if (!trxOk) return out({ ok: false, error: 'TrxID / reference number ta sothik na.' });
    if (!d.file || !/^image\//.test(d.mime || '')) return out({ ok: false, error: 'Payment screenshot upload korun.' });

    const sh = SpreadsheetApp.getActive().getSheetByName(SHEET_NAME);
    const last = sh.getLastRow();
    if (last > 1) {
      const used = sh.getRange(2, COL['TrxID'], last - 1, 1).getValues().flat().map(String);
      if (used.includes(trx)) return out({ ok: false, error: 'Ei TrxID diye age order kora hoyeche.' });
    }

    const bytes = Utilities.base64Decode(d.file);
    if (bytes.length > MAX_BYTES) return out({ ok: false, error: 'Screenshot 5 MB er beshi.' });

    const id = 'LL' + Utilities.formatDate(new Date(), 'Asia/Dhaka', 'yyMMdd') + '-' +
      Math.random().toString(36).slice(2, 6).toUpperCase();
    const ext = (d.mime.split('/')[1] || 'jpg').replace('jpeg', 'jpg');
    const file = DriveApp.getFolderById(CONFIG.UPLOAD_FOLDER_ID)
      .createFile(Utilities.newBlob(bytes, d.mime, `${id}_${trx.replace(/\//g, '-')}.${ext}`));

    sh.appendRow([new Date(), id, clean(d.name), email, clean(d.phone), pkg.name, pkg.price,
      method, clean(d.sender), trx, file.getUrl(), 'Pending', '', '']);

    MailApp.sendEmail({
      to: CONFIG.ADMIN_EMAIL,
      subject: `Notun preset order ${id} — ${pkg.name} (${pkg.price} Tk)`,
      htmlBody: `<p><b>${esc(d.name)}</b> (${esc(email)}, ${esc(d.phone)})</p>
        <p>Package: ${esc(pkg.name)} — ${pkg.price} Tk<br>${method} sender: ${esc(d.sender)}<br>TrxID / Ref: <b>${esc(trx)}</b></p>
        <p><a href="${file.getUrl()}">Screenshot dekhun</a> · <a href="${SpreadsheetApp.getActive().getUrl()}">Orders sheet</a></p>
        <p>bKash/Nagad app ba bank statement e TrxID mil kore Sheet e Status "Approved" korun — client automatic link peye jabe.</p>`
    });

    return out({ ok: true, orderId: id });
  } catch (err) {
    console.error(err);
    return out({ ok: false, error: 'Server e somossa hoyeche, abar chesta korun.' });
  } finally {
    try { lock.releaseLock(); } catch (_) {}
  }
}

function doGet() {
  return out({ ok: true, service: 'Limelight preset orders' });
}

/** Status column "Approved" / "Rejected" korle client ke email jay. (installable trigger) */
function onStatusEdit(e) {
  const r = e.range, sh = r.getSheet();
  if (sh.getName() !== SHEET_NAME || r.getColumn() !== COL['Status'] || r.getRow() < 2 || r.getNumRows() > 1) return;
  const row = r.getRow();
  const v = sh.getRange(row, 1, 1, HEADERS.length).getValues()[0];
  const get = h => v[COL[h] - 1];
  if (get('Link sent')) return; // ekbar pathano hoye geche

  const status = String(e.value || '');
  const pkg = Object.values(CONFIG.PACKAGES).find(p => p.name === get('Package'));
  const to = get('Email'), name = get('Name'), id = get('Order ID');

  if (status === 'Approved' && pkg) {
    MailApp.sendEmail({
      to, name: CONFIG.STUDIO_NAME,
      subject: `Apnar preset ready — ${pkg.name} (${id})`,
      htmlBody: `<p>Hi ${esc(name)},</p>
        <p>Apnar payment confirm hoyeche. Dhonnobad! Niche theke apnar preset download korun:</p>
        <p><a href="${pkg.link}" style="background:#8a1c2c;color:#fff;padding:12px 22px;text-decoration:none;border-radius:4px;display:inline-block">${esc(pkg.name)} download</a></p>
        <p>Link: ${pkg.link}</p>
        <p>Order ID: ${id}<br>— ${CONFIG.STUDIO_NAME}</p>`
    });
    sh.getRange(row, COL['Link sent']).setValue(new Date());
  } else if (status === 'Rejected') {
    MailApp.sendEmail({
      to, name: CONFIG.STUDIO_NAME,
      subject: `Order ${id} — payment verify kora jay ni`,
      htmlBody: `<p>Hi ${esc(name)},</p><p>Dukkhito, apnar payment (TrxID ${esc(get('TrxID'))}) amra verify korte pari ni.
        ${get('Note') ? 'Karon: ' + esc(get('Note')) : ''}</p>
        <p>Kono vul hole Facebook page e ba ${CONFIG.ADMIN_EMAIL} e jogajog korun.</p><p>— ${CONFIG.STUDIO_NAME}</p>`
    });
    sh.getRange(row, COL['Link sent']).setValue('Rejected mail ' + new Date().toLocaleString());
  }
}

function out(o) {
  return ContentService.createTextOutput(JSON.stringify(o)).setMimeType(ContentService.MimeType.JSON);
}
function clean(s) { return String(s || '').slice(0, 200).replace(/^[=+\-@]/, "'$&"); }
function esc(s) { return String(s || '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]); }
