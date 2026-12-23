# Preset order system — setup (prothom bar, ~10 minute)

Kaj kivabe hoy:
1. Client website e package select kore, bKash/Nagad e Send Money kore, tarpor form e TrxID ar screenshot jama dey.
2. Screenshot tomar Drive folder e save hoy, order ta Google Sheet e notun row hisebe ashe, ar tomar email e notification jay.
3. Tumi bKash/Nagad app e TrxID ar amount mil koro, tarpor Sheet e **Status** ke **Approved** koro.
4. Client er email e sathe sathe preset er download link chole jay.

Preset er Drive link website er code e thake na, thake shudhu Apps Script e. Tai keu page er source dekhe link churi korte parbe na.

---

## 1. Sheet ar folder banao
Sob kaj `limelightstudioofficial@gmail.com` account theke korbe, karon email gula ei account theke jabe.

1. Google Sheets e notun Sheet kholo. Nam dao **Limelight Preset Orders**.
2. Google Drive e notun folder kholo. Nam dao **Preset Payment Screenshots**, eta private thakbe.
   Folder ta open korle address bar e `.../folders/` er porer ongsho tai **Folder ID**. Copy kore rakho.
3. Preset er Drive folder (Lightroom lut pack) er Share setting e **Anyone with the link → Viewer** deya ache ki na dekhe nao.

## 2. Script boshao
1. Sheet e **Extensions → Apps Script** e jao.
2. `Code.gs` er bhitorer sob kichu muche fele ei folder er `Code.gs` file ta puro paste koro.
3. Uporer `CONFIG` e:
   - `UPLOAD_FOLDER_ID`: step 1.2 er Folder ID boshao.
   - `PACKAGES` er `link`: tinta package er jonno alada Drive folder thakle prottek tar link alada kore dao. Ekhon tinta tei tomar deya link ache.
4. Save koro (Ctrl+S).
5. Function dropdown theke **setup** select kore **Run** dao. Google permission chaibe: **Review permissions → account select → Advanced → Go to (unsafe) → Allow**. Nijer script, tai eta safe.

## 3. Web app hisebe deploy koro
1. **Deploy → New deployment** e jao, gear icon theke **Web app** select koro.
2. **Execute as**: Me. **Who has access**: **Anyone**.
3. **Deploy** dile ekta **Web app URL** pabe (`https://script.google.com/macros/s/.../exec`). Copy koro.

## 4. Website e URL boshao
1. `index.html` e `SCRIPT_URL` khuje bero koro:
   ```js
   const SCRIPT_URL='PASTE_APPS_SCRIPT_WEB_APP_URL_HERE';
   ```
   Quote er bhitore tomar Web app URL ta boshao.
2. GitHub e push koro:
   ```bash
   git add .
   git commit -m "Preset order system"
   git push
   ```

## 5. Test koro
Live site e nije ekta order dao (ekta test TrxID diye, jemon `TEST12345`). Tarpor dekho:
- Sheet e row eseche ki na, ar Drive folder e screenshot ache ki na.
- Admin email eseche ki na.
- Status **Approved** korle test email e link jay ki na.

Test row ta pore delete kore dio.

---

## Protidin kivabe chalabe
- Notun order er email ashle bKash/Nagad app e **TrxID**, **amount** ar **sender number** mil koro.
- Mile gele Sheet e oi row er **Status** → **Approved** koro. Client link peye jabe, ar **Link sent** column e time boshe jabe.
- Na mille age **Note** column e karon likho, tarpor **Status** → **Rejected** koro. Client ke karon shoho email jabe.
- Ekoi TrxID diye dui bar order kora jay na, script nijei atkay.

## Mone rakhar moto
- Free Gmail account theke dine moto ~100 ta email pathano jay.
- `Code.gs` e kono change korle **Deploy → Manage deployments → ✏️ → Version: New version → Deploy** dite hobe. URL same thakbe.
- Claude er artifact preview te form submit hobe na, karon sekhane baire request block kora. Real site e (GitHub Pages) cholbe.
