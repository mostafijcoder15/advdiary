# URL Deep Linking & Server Verification Guide (`advdiary`)

The app supports both **Custom Scheme** (`advdiary://...`) and **HTTPS App Links / Universal Links** (`https://advdiary.lawsuitbd.com/app/...`) via `app_links`.

Ready-to-upload server files are saved inside `docs/.well-known/`:
- `docs/.well-known/assetlinks.json`
- `docs/.well-known/apple-app-site-association` (must have **no `.json` extension**)

---

## 1. Supported Deep Link URLs

| Target Screen | Custom Scheme URL | HTTPS App / Universal Link |
| :--- | :--- | :--- |
| Home | `advdiary://home` | `https://advdiary.lawsuitbd.com/app/home` |
| Today's Case List | `advdiary://today-cases` | `https://advdiary.lawsuitbd.com/app/today-cases` |
| Pending Next Date | `advdiary://pending-next-date` | `https://advdiary.lawsuitbd.com/app/pending-next-date` |
| Case Details | `advdiary://case/<case_id>` | `https://advdiary.lawsuitbd.com/app/case/<case_id>` |
| Support Token List | `advdiary://support` | `https://advdiary.lawsuitbd.com/app/support` |
| Support Chat Thread | `advdiary://support/<token_id>` | `https://advdiary.lawsuitbd.com/app/support/<token_id>` |
| Packages | `advdiary://packages` | `https://advdiary.lawsuitbd.com/app/packages` |
| Archive | `advdiary://archive` | `https://advdiary.lawsuitbd.com/app/archive` |
| Query Param Style | `advdiary://open?route=CASE_DETAILS&id=123` | `https://advdiary.lawsuitbd.com/app?route=CASE_DETAILS&id=123` |

---

## 2. Step-by-Step Server Deployment Procedure

### Step 1: Fill in the 2 Placeholders
1. **Android SHA-256 Fingerprint (`assetlinks.json`):**
   - If the app is on **Google Play Store** (Play App Signing enabled):
     - Open **Google Play Console** -> select **Advocates Diary** -> **Test and release** -> **Setup** -> **App signing**.
     - Copy **SHA-256 certificate fingerprint** under *App signing key certificate*.
   - For **local release/debug keystore testing**, run:
     ```bash
     keytool -list -v -keystore <path-to-keystore.jks> -alias <your-key-alias>
     ```
   - Paste it into `docs/.well-known/assetlinks.json` replacing `<REPLACE_WITH_SHA256_FINGERPRINT>`. *(You can list both Play Signing SHA-256 and Debug SHA-256 in the array during testing.)*

2. **Apple Team ID (`apple-app-site-association`):**
   - Log in to https://developer.apple.com/account -> **Membership details** -> copy your 10-character **Team ID** (e.g., `AB12CD34EF`).
   - Replace `<APPLE_TEAM_ID>` in `docs/.well-known/apple-app-site-association` so `appID` looks like `AB12CD34EF.com.lawsuitbd.advdiary.advdiary`.

### Step 2: Upload Both Files to Laravel `public/.well-known/`
Upload both files to the Laravel web root so they are publicly accessible at:
- `https://advdiary.lawsuitbd.com/.well-known/assetlinks.json`
- `https://advdiary.lawsuitbd.com/.well-known/apple-app-site-association`

*(Important rules:)*
- Must return **HTTP 200 OK** over **HTTPS** with **no redirects** (do not redirect to `/login` or `www.`).
- Must return `Content-Type: application/json` (especially important for `apple-app-site-association`, which has no `.json` extension).

### Step 3: Web Server Config for `Content-Type: application/json`

**If using Nginx**, add inside the `server { ... }` block:
```nginx
location = /.well-known/apple-app-site-association {
    default_type application/json;
    add_header Content-Type application/json;
}

location = /.well-known/assetlinks.json {
    default_type application/json;
    add_header Content-Type application/json;
}
```

**If using Apache (`.htaccess` inside `public/.well-known/.htaccess`)**:
```apache
<Files "apple-app-site-association">
    ForceType application/json
</Files>
```

---

## 3. Verification Commands

### Check Server URLs via `curl`
```bash
curl -i https://advdiary.lawsuitbd.com/.well-known/assetlinks.json
curl -i https://advdiary.lawsuitbd.com/.well-known/apple-app-site-association
```
Confirm both return `HTTP/2 200` and `content-type: application/json`.

### Test Deep Links on Android Device (`adb`)
```bash
# Test custom scheme (works immediately without server files)
adb shell am start -a android.intent.action.VIEW -d "advdiary://today-cases" com.lawsuitbd.advdiary

# Test HTTPS App Link (requires assetlinks.json on server)
adb shell am start -a android.intent.action.VIEW -d "https://advdiary.lawsuitbd.com/app/case/123" com.lawsuitbd.advdiary

# Check Android App Link verification status
adb shell pm get-app-links com.lawsuitbd.advdiary
```
