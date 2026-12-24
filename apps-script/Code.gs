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
  SITE_URL: 'https://limelightstudio.studio',
  FACEBOOK_URL: 'https://www.facebook.com/limelightsk',
  PHONE: '01835-951645',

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
    if (d.type === 'booking') return handleBooking(d);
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
      htmlBody: emailLayout('নতুন প্রিসেট অর্ডার', `
        ${p('Sheet e Status "Approved" korar age bKash/Nagad app ba bank statement e TrxID, amount ar sender mil kore nin.')}
        ${infoTable([['Order ID', id], ['Name', d.name], ['Email', email], ['Phone', d.phone], ['Package', pkg.name],
          ['Amount', pkg.price + ' Tk'], ['Method', method], ['Sender', d.sender], ['TrxID / Ref', trx]])}
        ${button('Screenshot dekhun', file.getUrl())}
        ${p(`<a href="${SpreadsheetApp.getActive().getUrl()}" style="color:#8a1c2c">Orders sheet khulun</a>`)}`)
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

    const linkText = access ? `ডাউনলোড লিংক (শুধু ${to} Google অ্যাকাউন্ট দিয়ে খুলবে): ${folderUrl}\n` : '';
    const mail = {
      to, name: CONFIG.STUDIO_NAME, replyTo: CONFIG.ADMIN_EMAIL,
      subject: `${CONFIG.STUDIO_NAME} — Order ${id} confirmed`,
      body: `প্রিয় ${name},\n\nআপনার পেমেন্ট নিশ্চিত হয়েছে। ধন্যবাদ!\nপ্যাকেজ: ${pkg.name}\nঅর্ডার আইডি: ${id}\n\n` +
        (zip ? 'আপনার প্রিসেট এই ইমেইলের সাথে ZIP ফাইল হিসেবে দেওয়া আছে।\n' : '') + linkText +
        `\nলাইসেন্স: ${LICENSE_BN}\n\n— ${CONFIG.STUDIO_NAME}`,
      htmlBody: approvedEmailHtml({ name, id, pkg, zip: !!zip, link: access ? folderUrl : '', email: to })
    };
    if (zip) mail.attachments = [zip];
    MailApp.sendEmail(mail);
    sh.getRange(row, COL['Note']).setValue(notes.join(' | '));
    sh.getRange(row, COL['Link sent']).setValue(new Date());
  } else if (status === 'Rejected') {
    MailApp.sendEmail({
      to, name: CONFIG.STUDIO_NAME,
      subject: `Order ${id} — payment verify kora jay ni`,
      body: `প্রিয় ${name},\n\nদুঃখিত, আপনার পেমেন্ট (TrxID ${get('TrxID')}) আমরা যাচাই করতে পারিনি।${get('Note') ? '\nকারণ: ' + get('Note') : ''}\n\nকোনো ভুল হলে Facebook পেজে বা ${CONFIG.PHONE} নম্বরে যোগাযোগ করুন।\n\n— ${CONFIG.STUDIO_NAME}`,
      htmlBody: emailLayout('পেমেন্ট যাচাই করা যায়নি', `
        ${p(`প্রিয় ${esc(name)},`)}
        ${p(`দুঃখিত, আপনার অর্ডারের পেমেন্ট আমরা যাচাই করতে পারিনি।`)}
        ${infoTable([['অর্ডার আইডি', id], ['প্যাকেজ', get('Package')], ['TrxID / Ref', get('TrxID')]].concat(get('Note') ? [['কারণ', get('Note')]] : []))}
        ${p('কোনো ভুল হয়ে থাকলে আমাদের সাথে যোগাযোগ করুন — আমরা দ্রুত ঠিক করে দেব।')}
        ${button('Facebook-এ মেসেজ দিন', CONFIG.FACEBOOK_URL)}`)
    });
    sh.getRange(row, COL['Link sent']).setValue('Rejected mail ' + new Date().toLocaleString());
  }
}

/** Website er "Book a date" form theke booking ashe ekhane — shudhu ADMIN_EMAIL e mail jay, kothao save hoy na. */
function handleBooking(d) {
  if (d.website) return out({ ok: true, bookingId: 'BK-0' }); // spam bot (honeypot)
  const name = String(d.name || '').trim(), phone = String(d.phone || '').trim(), email = String(d.email || '').trim();
  if (name.length < 2) return out({ ok: false, error: 'Please enter your name.' });
  if (!/^\+?[0-9 \-]{10,16}$/.test(phone)) return out({ ok: false, error: 'Please enter a valid phone number.' });
  if (email && !/^\S+@\S+\.\S+$/.test(email)) return out({ ok: false, error: 'Please enter a valid email.' });

  const id = 'BK' + Utilities.formatDate(new Date(), 'Asia/Dhaka', 'yyMMdd') + '-' + Math.random().toString(36).slice(2, 6).toUpperCase();
  const date = /^\d{4}-\d{2}-\d{2}$/.test(d.date || '') ? d.date : '';

  const rows = [['Booking ID', id], ['Name', name], ['Phone', phone], ['Email', email || '—'],
    ['Event date', date || 'Not fixed yet'], ['Package', d.pkg || '—'], ['Details', d.msg || '—']];
  const digits = phone.replace(/\D/g, '').replace(/^0/, '880');
  MailApp.sendEmail({
    to: CONFIG.ADMIN_EMAIL, name: CONFIG.STUDIO_NAME, replyTo: email || CONFIG.ADMIN_EMAIL,
    subject: `New booking enquiry ${id} — ${name}${date ? ' (' + date + ')' : ''}`,
    body: rows.map(r => r[0] + ': ' + r[1]).join('\n'),
    htmlBody: emailLayout('নতুন বুকিং এনকোয়ারি', `
      ${p('Website er Book a date form theke notun booking esheche. Druto jogajog korun.')}
      ${infoTable(rows)}
      ${button('WhatsApp e message din', 'https://wa.me/' + digits, true)}
      ${p(`<a href="tel:${esc(phone)}" style="color:${C.wine}">Call: ${esc(phone)}</a>`)}`)
  });

  return out({ ok: true, bookingId: id });
}

/* ===================== Email templates ===================== */
const C = { maroon: '#2a0810', wine: '#8a1c2c', gold: '#c9a24a', cream: '#fbf7f1', ink: '#2b1a1d', mute: '#7a6a6c', line: '#eadfd3' };
const FONT = "'Hind Siliguri','Noto Sans Bengali',Arial,sans-serif";

function emailLayout(title, inner) {
  return `<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;padding:0;background:${C.cream}">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:${C.cream}"><tr><td align="center" style="padding:28px 12px">
 <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border:1px solid ${C.line};border-radius:10px;overflow:hidden">
  <tr><td align="center" style="background:${C.maroon};padding:26px 20px 22px">
   <img src="${CONFIG.SITE_URL}/images/logo.png" width="72" alt="${CONFIG.STUDIO_NAME}" style="display:block;height:auto;border:0">
  </td></tr>
  <tr><td style="height:3px;background:${C.gold};line-height:3px;font-size:0">&nbsp;</td></tr>
  <tr><td style="padding:30px 30px 8px;font-family:${FONT};color:${C.ink}">
   <h1 style="margin:0 0 16px;font-family:Georgia,${FONT};font-size:24px;line-height:1.3;color:${C.wine};font-weight:600">${title}</h1>
   ${inner}
  </td></tr>
  <tr><td style="padding:18px 30px 26px;font-family:${FONT};font-size:12.5px;line-height:1.6;color:${C.mute};border-top:1px solid ${C.line}">
   <b style="color:${C.ink}">${CONFIG.STUDIO_NAME}</b> · Baridhara DOHS, Dhaka<br>
   <a href="${CONFIG.SITE_URL}" style="color:${C.wine};text-decoration:none">${CONFIG.SITE_URL.replace('https://', '')}</a> ·
   <a href="${CONFIG.FACEBOOK_URL}" style="color:${C.wine};text-decoration:none">Facebook</a> · ${CONFIG.PHONE}
  </td></tr>
 </table>
</td></tr></table></body></html>`;
}

function p(html) { return `<p style="margin:0 0 14px;font-size:15.5px;line-height:1.7">${html}</p>`; }

function button(label, url, full) {
  return `<table role="presentation" ${full ? 'width="100%" ' : ''}cellpadding="0" cellspacing="0" style="margin:8px 0 18px"><tr><td align="center" style="background:${C.wine};border-radius:6px">
    <a href="${url}" style="display:${full ? 'block' : 'inline-block'};padding:${full ? '15px' : '13px'} 26px;font-family:${FONT};font-size:${full ? '16px' : '15px'};font-weight:600;color:#ffffff;text-decoration:none;text-align:center">${label}</a>
  </td></tr></table>`;
}

function infoTable(rows) {
  return `<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:4px 0 20px;border:1px solid ${C.line};border-radius:8px;border-collapse:separate;background:${C.cream}">
    ${rows.map(([k, v], i) => `<tr><td style="padding:10px 14px;font-size:13.5px;color:${C.mute};width:38%;${i ? `border-top:1px solid ${C.line};` : ''}">${esc(k)}</td>
      <td style="padding:10px 14px;font-size:14.5px;color:${C.ink};font-weight:600;${i ? `border-top:1px solid ${C.line};` : ''}">${esc(v)}</td></tr>`).join('')}
  </table>`;
}

function approvedEmailHtml(o) {
  return emailLayout('আপনার প্রিসেট তৈরি! 🎉', `
    ${p(`প্রিয় ${esc(o.name)},`)}
    ${p('আপনার পেমেন্ট নিশ্চিত হয়েছে। Limelight Studio-র প্রিসেট বেছে নেওয়ার জন্য ধন্যবাদ!')}
    ${infoTable([['অর্ডার আইডি', o.id], ['প্যাকেজ', o.pkg.name], ['মূল্য', '৳' + o.pkg.price]])}
    ${o.zip ? p('📎 আপনার নামে তৈরি প্রিসেট এই ইমেইলের সাথে <b>ZIP ফাইল</b> হিসেবে দেওয়া আছে।') : ''}
    ${o.link ? button('প্রিসেট ডাউনলোড করুন', o.link, true) + p(`<span style="font-size:13.5px;color:${C.mute}">লিংকটি শুধু <b>${esc(o.email)}</b> Google অ্যাকাউন্ট দিয়েই খুলবে।</span>`) : ''}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:6px 0 18px"><tr><td style="padding:16px 18px;background:${C.cream};border-left:3px solid ${C.gold};font-family:${FONT};font-size:14px;line-height:1.7;color:${C.ink}">
     <b>Lightroom-এ ইমপোর্ট করবেন যেভাবে</b><br>
     ১. ZIP ফাইলটি ডাউনলোড করে আনজিপ করুন।<br>
     ২. Lightroom-এ Presets প্যানেলে গিয়ে <b>Import Presets</b> বেছে নিন।<br>
     ৩. ফাইলগুলো সিলেক্ট করুন — প্রিসেট আপনার নামে একটি গ্রুপে দেখাবে।
    </td></tr></table>
    <p style="margin:0 0 16px;font-size:12.5px;line-height:1.6;color:${C.mute}">লাইসেন্স: ${LICENSE_BN}</p>`);
}

/** Test: ekta sample "approved" email ADMIN_EMAIL e pathay, template kemon dekhay dekhar jonno. */
function testEmail() {
  const pkg = CONFIG.PACKAGES.bundle;
  MailApp.sendEmail({
    to: CONFIG.ADMIN_EMAIL, name: CONFIG.STUDIO_NAME,
    subject: `[TEST] ${CONFIG.STUDIO_NAME} — Order LLTEST-0001 confirmed`,
    htmlBody: approvedEmailHtml({ name: 'Test Buyer', id: 'LLTEST-0001', pkg, zip: true, link: CONFIG.SITE_URL, email: CONFIG.ADMIN_EMAIL })
  });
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
