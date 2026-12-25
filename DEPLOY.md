# Limelight Studio — Laravel deploy (ExonHost cPanel)

Ei guide e live site **bondho na kore, Facebook ad er link na bodle** notun Laravel site e jaowar step lekha ache.
Ekhonkar Cloudflare site switch er age porjonto cholte thakbe.

---

## Ki ki bodlalo

| Ager | Ekhon |
|---|---|
| Static HTML (Cloudflare) | Laravel 12 (PHP 8.2+), ExonHost |
| Order → Google Sheet (Apps Script) | Order → MySQL database, **/admin** panel theke approve/reject |
| Approve → Drive access + Drive theke ZIP | Approve → server theke personal ZIP attach + 7 din er personal download link |
| Booking → Apps Script email | Booking → Laravel email (save hoy na) |
| Package/dam/number code e | Admin → **Packages** ar **Settings** theke bodlano jay |

URL same: `/`, `/presets.html`, `/presets`. GTM ar GA4 event same.

---

## 1. cPanel e prostuti (ekbar)

1. **PHP version:** cPanel → *Select PHP Version* → **8.2 ba 8.3** select koro. Extensions e `pdo_mysql`, `mbstring`, `zip`, `gd`, `fileinfo`, `openssl` tick deya ache ki na dekho.
2. **Database:** cPanel → *MySQL Databases* →
   - notun database (jemon `xxxx_limelight`),
   - notun user + strong password,
   - user ke database e **ALL PRIVILEGES** diye add koro.
   Nam, user, password likhe rakho (chat e dio na).
3. **Test subdomain:** cPanel → *Domains* → *Create A New Domain* → `new.limelightstudio.studio`,
   Document Root: **`limelight/public`** (home folder er bhitore).
4. **Cloudflare DNS** e ekta record add koro (shudhu test er jonno, main site e probhab nei):
   `A  new  →  <ExonHost server IP>`  (Proxy: on / orange cloud).

## 2. Code upload

**Release ZIP** (vendor shoho, server e Composer lagbe na):
1. Claude ba developer `bash scripts/build-release.sh` chaliye `release/limelight-….zip` banabe.
2. cPanel → *File Manager* → home folder e `limelight` nam e folder banao → ZIP upload → **Extract**.
   (Folder structure: `~/limelight/app`, `~/limelight/public`, `~/limelight/vendor` …)

## 3. `.env` set kora

1. `~/limelight/.env.production.example` copy kore `~/limelight/.env` nam dao.
2. File Manager e `.env` edit kore puron koro:
   - `APP_URL=https://new.limelightstudio.studio` (test er somoy). Switch er por `https://limelightstudio.studio`.
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` — step 1.2 er.
   - `MAIL_PASSWORD` — Gmail **App password** (niche dekho).
3. **App password (Gmail):** help.limelightstudio@gmail.com e login → Google Account → Security → **2-Step Verification** chalu → **App passwords** → nam "Limelight site" → je 16 okkhorer password dibe seta `MAIL_PASSWORD` e (space chara).

## 4. Setup command (cPanel → Terminal)

```bash
cd ~/limelight
php artisan key:generate --force
php artisan migrate --force
php artisan db:seed --force          # 3 ta package banay (age thakle bodlay na)
php artisan admin:create help.limelightstudio@gmail.com   # admin login — password chaibe
php artisan config:cache && php artisan route:cache && php artisan view:cache
chmod -R 775 storage bootstrap/cache
```

Terminal na thakle ExonHost support ke bolo ei command gula chalate, ba SSH access chao.

## 5. Preset file upload

`https://new.limelightstudio.studio/admin` → login → **Packages** → prottek package → **ZIP upload**:
- **60+**: `Other` folder ZIP kore
- **SK Signature**: `SK Signature` folder ZIP kore
- **Bundle**: pura `Lightroom lut pack` folder ZIP kore (bhitore Other, SK Bonus, SK Signature thakbe)

Drive theke folder download korle Drive nijei ZIP kore dey.

## 6. Test (sob mil na hole switch na)

- [ ] `new.limelightstudio.studio` ar `/presets.html` thik dekhay (chobi, before/after, dam, payment number).
- [ ] Presets theke test order → success modal → admin email ashe → admin panel e order dekhay, screenshot khule.
- [ ] Approve → buyer email e ZIP attach + download button → ZIP Lightroom e import hoy, group e buyer er nam.
- [ ] Reject → karon shoho email.
- [ ] Book a Date → admin email.
- [ ] GTM Preview: `view_item`, `add_to_cart`, `begin_checkout`, `purchase`, `Lead`.
- [ ] Phone theke admin panel e approve kora jay.
- Test order gula admin theke reject kore dite paro ba database theke muche dite paro.

## 7. Live switch (raat e, traffic kom thakle)

1. `.env` e `APP_URL=https://limelightstudio.studio` kore `php artisan config:cache`.
2. cPanel → *Domains* → `limelightstudio.studio` er Document Root `limelight/public` e set koro.
   (Primary domain er root bodlano na gele Terminal e: `mv ~/public_html ~/public_html_old && ln -s ~/limelight/public ~/public_html`.)
3. **Cloudflare** → Workers & Pages → purono site er **custom domain** `limelightstudio.studio` remove koro (Worker ta delete koro na — backup).
4. Cloudflare DNS → `A  @  →  <ExonHost IP>` (Proxied), `www` thakle seta o.
5. 2–3 minute por site khule check koro, ekta test order dao.

**Rollback (somossa hole):** DNS record muche Cloudflare Worker e abar custom domain add koro — 1–2 minute e purono site fire ashbe.

## 8. Switch er por

- Apps Script er trigger bondho koro (Apps Script → Triggers → `onStatusEdit` delete). Sheet ta rekhe dao (purono order er record).
- 2 shoptaho sob thik thakle Cloudflare Worker ta delete korte paro.
- Spam komate pore: nijer domain er email (`orders@limelightstudio.studio`) + SPF/DKIM — tokhon `.env` er MAIL_* bodlalei hobe.

## Code update pore

Notun release ZIP upload kore `~/limelight` e extract (`.env` ar `storage/` overwrite korbe na), tarpor:
```bash
cd ~/limelight && php artisan migrate --force && php artisan config:cache && php artisan route:cache && php artisan view:cache
```
