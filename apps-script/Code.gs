/**
 * Limelight Studio — Preset order backend (Google Apps Script)
 *
 * Website theke order ashe (bKash/Nagad/Bank) -> screenshot Drive folder e save hoy -> "Orders" sheet e row jog hoy
 * -> admin ke email jay. Sheet e Status "Approved" korle:
 *    1) buyer er email ke shudhu tar package er Drive folder e Viewer access deya hoy (folder Restricted thakte hobe)
 *    2) buyer er nam ar Order ID boshano personal preset ZIP email e attach hoye jay
 *    3) email e license er shorto thake
 *
 * Setup: SETUP.md dekho. Shudhu niche CONFIG ta puron koro.
 */

const CONFIG = {
  // Payment screenshot gula je Drive folder e jabe (folder URL er sesh er ID ta)
  UPLOAD_FOLDER_ID: 'PASTE_UPLOAD_FOLDER_ID_HERE',

  // Notun order ashle ei email e notification jabe
  ADMIN_EMAIL: 'limelightstudioofficial@gmail.com',

  STUDIO_NAME: 'Limelight Studio',

  // Package -> dam ar Drive folder ID. Website er package id er sathe mil thakte hobe.
  // Folder gula "Restricted" rakhte hobe (lockFolders() ekbar chalao), ar ei script je account e chole
  // sei account er oi folder gulay Editor/Owner access thakte hobe.
  PACKAGES: {
    pro60:  { name: '60+ Professional Tuned Presets', price: 499, folder: '1LXM9XIQm_LtR1r1x2B9vgeR6e0vDaUF-', label: 'Limelight 60+' },
    sk8:    { name: '8+ SK Signature Presets',        price: 499, folder: '1lYkxV-07ncKE__ObPupYhxrZk3hROZeT', label: 'Limelight SK Signature' },
    bundle: { name: 'Full Bundle (both collections)', price: 699, folder: '1DwnWZnZz5vEE3VHlYR4GjgYiUdrR3FNN', label: 'Limelight Bundle' }
  },

  // ZIP er maximum size (email attachment 25 MB er beshi hoy na). Er beshi hole shudhu Drive access deya hobe.
  MAX_ZIP_MB: 20
};

const LICENSE_BN = 'এই প্রিসেট শুধু ক্রেতার নিজের ব্যক্তিগত ও প্রফেশনাল কাজে ব্যবহারের জন্য। প্রিসেট ফাইল বা ডাউনলোড লিংক অন্য কাউকে দেওয়া, শেয়ার করা, আপলোড করা বা বিক্রি করা নিষেধ। প্রতিটি কপিতে ক্রেতার নাম ও অর্ডার আইডি যুক্ত থাকে।';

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
    const notes = [];
    const folder = DriveApp.getFolderById(pkg.folder);
    const folderUrl = folder.getUrl();

    // 1) Shudhu ei buyer ke folder e access
    let access = false;
    try { folder.addViewer(to); access = true; notes.push('Drive access dewa hoyeche'); }
    catch (err) { notes.push('Drive access dewa jay ni (Google account na?): ' + err.message); }

    // 2) Buyer er nam boshano personal ZIP
    let zip = null;
    try { zip = buildPersonalZip(pkg, name, to, id); notes.push(zip ? 'Personal ZIP attach' : 'ZIP boro, attach kora hoy ni'); }
    catch (err) { notes.push('ZIP banano jay ni: ' + err.message); }

    if (!access && !zip) {
      sh.getRange(row, COL['Note']).setValue(notes.join(' | ') + ' — kichu pathano hoy ni, nije jogajog korun');
      return;
    }

    const linkPart = access
      ? `<p>Backup download link (shudhu <b>${esc(to)}</b> Google account diye khulbe):<br><a href="${folderUrl}">${folderUrl}</a></p>`
      : '';
    const linkText = access ? `Backup link (shudhu ${to} Google account diye khulbe): ${folderUrl}\n` : '';
    const mail = {
      to, name: CONFIG.STUDIO_NAME, replyTo: CONFIG.ADMIN_EMAIL,
      subject: `${CONFIG.STUDIO_NAME} — Order ${id} confirmed`,
      body: `প্রিয় ${name},\n\nআপনার পেমেন্ট নিশ্চিত হয়েছে। ধন্যবাদ!\nপ্যাকেজ: ${pkg.name}\nঅর্ডার আইডি: ${id}\n\n` +
        (zip ? 'আপনার প্রিসেট এই ইমেইলের সাথে ZIP ফাইল হিসেবে দেওয়া আছে।\n' : '') + linkText +
        `\nলাইসেন্স: ${LICENSE_BN}\n\n— ${CONFIG.STUDIO_NAME}`,
      htmlBody: `<p>প্রিয় ${esc(name)},</p>
        <p>আপনার পেমেন্ট নিশ্চিত হয়েছে। ধন্যবাদ!</p>
        <p>প্যাকেজ: <b>${esc(pkg.name)}</b><br>অর্ডার আইডি: <b>${id}</b></p>
        ${zip ? '<p>আপনার প্রিসেট এই ইমেইলের সাথে <b>ZIP ফাইল</b> হিসেবে দেওয়া আছে। ডাউনলোড করে Lightroom-এ ইমপোর্ট করুন।</p>' : ''}
        ${linkPart}
        <p style="font-size:13px;color:#666;border-top:1px solid #ddd;padding-top:10px">লাইসেন্স: ${LICENSE_BN}</p>
        <p>— ${CONFIG.STUDIO_NAME}</p>`
    };
    if (zip) mail.attachments = [zip];
    MailApp.sendEmail(mail);
    sh.getRange(row, COL['Note']).setValue(notes.join(' | '));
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

/** Package folder er sob file niye buyer er nam boshano ZIP banay. Preset er Group e buyer er nam boshe. */
function buildPersonalZip(pkg, buyer, email, orderId) {
  const blobs = [];
  let total = 0;
  const walk = (folder, path) => {
    const files = folder.getFiles();
    while (files.hasNext()) {
      const f = files.next();
      const fname = f.getName();
      let blob;
      if (/\.xmp$/i.test(fname)) {
        const text = f.getBlob().getDataAsString('UTF-8');
        const group = path ? path.split('/').slice(-2, -1)[0] : pkg.label; // subfolder er nam (jemon "SK Signature")
        const tag = `${group} — ${buyer} (${orderId})`;
        blob = Utilities.newBlob('', 'application/octet-stream', path + fname)
          .setDataFromString(personalizeXmp(text, tag, email, orderId), 'UTF-8');
      } else {
        blob = f.getBlob().setName(path + fname);
      }
      total += blob.getBytes().length;
      if (total > CONFIG.MAX_ZIP_MB * 1024 * 1024) throw new Error('TOO_BIG');
      blobs.push(blob);
    }
    const subs = folder.getFolders();
    while (subs.hasNext()) { const sf = subs.next(); walk(sf, path + sf.getName() + '/'); }
  };
  try { walk(DriveApp.getFolderById(pkg.folder), ''); }
  catch (err) { if (err.message === 'TOO_BIG') return null; throw err; }
  if (!blobs.length) throw new Error('Folder e kono file nei');
  const safe = String(buyer).replace(/[^A-Za-z0-9\u0980-\u09FF]+/g, '-').slice(0, 30);
  return Utilities.zip(blobs, `${pkg.label.replace(/\s+/g, '-')}_${safe}_${orderId}.zip`);
}

/** XMP preset er Group name e buyer tag boshay, ar ekta license comment jog kore. */
function personalizeXmp(xml, tag, email, orderId) {
  const t = xmlEsc(tag);
  let out = xml;
  if (/<crs:Group>[\s\S]*?<\/crs:Group>/.test(out)) {
    out = out.replace(/(<crs:Group>[\s\S]*?<rdf:li[^>]*>)[\s\S]*?(<\/rdf:li>)/, `$1${t}$2`);
  } else if (/crs:Group="[^"]*"/.test(out)) {
    out = out.replace(/crs:Group="[^"]*"/, `crs:Group="${t}"`);
  } else if (/<\/crs:Name>/.test(out)) {
    out = out.replace(/<\/crs:Name>/, `</crs:Name>\n   <crs:Group>\n    <rdf:Alt>\n     <rdf:li xml:lang="x-default">${t}</rdf:li>\n    </rdf:Alt>\n   </crs:Group>`);
  }
  const note = `<!-- Licensed to ${xmlEsc(email).replace(/--/g, '-')} | Order ${orderId} | Limelight Studio. Sharing or reselling is not allowed. -->`;
  out = out.replace(/(<x:xmpmeta[^>]*>)/, `$1\n ${note}`);
  return out;
}

/** Ekbar chalao: preset folder gula Restricted kore (link diye ar keu khulte parbe na). */
function lockFolders() {
  const done = [];
  const lock = item => { item.setSharing(DriveApp.Access.PRIVATE, DriveApp.Permission.VIEW); };
  const walk = folder => {
    lock(folder); done.push(folder.getName());
    const files = folder.getFiles(); while (files.hasNext()) lock(files.next());
    const subs = folder.getFolders(); while (subs.hasNext()) walk(subs.next());
  };
  const seen = {};
  Object.values(CONFIG.PACKAGES).forEach(p => { if (!seen[p.folder]) { seen[p.folder] = 1; walk(DriveApp.getFolderById(p.folder)); } });
  console.log('Restricted kora holo: ' + done.join(', '));
}

/** Test: order chhara ekta personal ZIP baniye tomar Drive er upload folder e rakhe. Lightroom e import kore dekho. */
function testZip() {
  const pkg = CONFIG.PACKAGES.sk8;
  const zip = buildPersonalZip(pkg, 'Test Buyer', CONFIG.ADMIN_EMAIL, 'LLTEST-0001');
  const f = DriveApp.getFolderById(CONFIG.UPLOAD_FOLDER_ID).createFile(zip);
  console.log('Test ZIP: ' + f.getUrl());
}

function xmlEsc(s) { return String(s || '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&apos;' })[c]); }

function out(o) {
  return ContentService.createTextOutput(JSON.stringify(o)).setMimeType(ContentService.MimeType.JSON);
}
function clean(s) { return String(s || '').slice(0, 200).replace(/^[=+\-@]/, "'$&"); }
function esc(s) { return String(s || '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]); }
