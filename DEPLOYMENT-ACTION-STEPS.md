# 🚀 Deployment Action Plan - DirectAdmin (No Terminal)

**Status:** Ready to deploy  
**Method:** File Manager upload + one-time web setup  
**Data Risk:** ✅ SAFE - Existing DB data preserved  
**Time Estimate:** 15-20 minutes

---

## ✅ STEP 1: LOCAL PREPARATION (Your Machine)

### 1.1 — Clear local cache artifacts
```bash
cd /Users/mac/Desktop/jeje/minu

# Remove stale cache files
rm -f bootstrap/cache/config.php
rm -f bootstrap/cache/routes-v7.php

# Verify they're gone
ls -la bootstrap/cache/
# Should NOT show: config.php or routes-v7.php
```

### 1.2 — Run the prepare script
```bash
bash deploy/prepare-upload.sh
```

**What this does:**
- ✓ Installs production Composer dependencies (no dev packages)
- ✓ Clears local Laravel caches
- ✓ Creates a tarball: `minu-arcaneplcs-YYYYMMDD-HHMMSS.tar.gz`
- ✓ Saves it to: `/Users/mac/Desktop/jeje/`

**Expected output:**
```
==> Installing production Composer dependencies
==> Clearing and rebuilding Laravel caches
==> Creating upload archive: ...minu-arcaneplcs-20260712-143022.tar.gz
==> Done
```

### 1.3 — Verify tarball created
```bash
ls -lh /Users/mac/Desktop/jeje/minu-*.tar.gz | tail -1
```

✅ **This file is now ready to upload.**

---

## 📤 STEP 2: UPLOAD VIA DIRECTADMIN (File Manager)

### 2.1 — Log into DirectAdmin
- URL: `https://YOUR_IP:2222` or DirectAdmin panel URL
- User: Your DirectAdmin account
- Browse to: **File Manager**

### 2.2 — Navigate to domain folder
```
File Manager → /home/YOUR_USER/domains/arcaneplcs.com/
```

### 2.3 — Upload the tarball

1. Click **Upload** button
2. Select: `/Users/mac/Desktop/jeje/minu-arcaneplcs-YYYYMMDD-HHMMSS.tar.gz`
3. Wait for upload to complete (may take 2-5 minutes depending on size)

### 2.4 — Extract the tarball

1. Right-click on the uploaded `.tar.gz` file
2. Select **Extract** (or use dropdown menu)
3. Wait for extraction complete
4. Verify you now have: `/home/YOUR_USER/domains/arcaneplcs.com/minu/`

**Folder structure should look like:**
```
arcaneplcs.com/
├── minu/
│   ├── app/
│   ├── artisan
│   ├── bootstrap/
│   ├── vendor/        ← 🔑 Important: Included in tarball
│   ├── database/
│   ├── routes/
│   ├── storage/
│   └── ...
└── public_html/       ← Will update in step 2.5
```

---

## ⚙️ STEP 3: CONFIGURE REMOTE SERVER (DirectAdmin + File Manager)

### 3.1 — Set PHP version to 8.2+

**In DirectAdmin:**
1. Click: **Account Manager** (or **Modify Domain**)
2. Find your domain: `arcaneplcs.com`
3. Look for: **PHP Version** or **PHP Settings** button (blue button)
4. Select: **PHP 8.2** or **PHP 8.3**
5. ✅ **Save**

> Note: If you don't see a PHP selector, contact your host. DirectAdmin must support it.

### 3.2 — Create .env file on remote

**Option A: Copy from template (recommended)**

1. File Manager → `minu/` folder
2. Create → New File → Name it `.env`
3. Copy-paste this content:

```
APP_NAME="Arcane"
APP_ENV=production
APP_KEY=base64:REPLACE_WITH_EXISTING_OR_GENERATE
APP_DEBUG=false
APP_URL=https://arcaneplcs.com

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=arcanegx_arcane
DB_USERNAME=arcanegx_arcane
DB_PASSWORD=YOUR_DATABASE_PASSWORD

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
CACHE_STORE=database

MAIL_MAILER=smtp
MAIL_HOST=mail.arcaneplcs.com
MAIL_PORT=587
MAIL_USERNAME=noreply@arcaneplcs.com
MAIL_PASSWORD=YOUR_MAIL_PASSWORD
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@arcaneplcs.com"
MAIL_FROM_NAME="Arcane"

FRONTEND_URL=
CORS_ALLOWED_ORIGINS=
SANCTUM_STATEFUL_DOMAINS=

SUBAGENT_SHORT_CODE=892989
SHORT_CODE_RANGE_MIN=405900
SHORT_CODE_RANGE_MAX=405924
SHORT_CODE_LOW_QUOTA_THRESHOLD=10

PRODUCTION_ADMIN_PASSWORD=Ee192168.
```

**⚠️ UPDATE THESE VALUES:**
- `APP_KEY`: Your existing APP_KEY (see below for how to generate)
- `DB_PASSWORD`: Your actual database password
- `MAIL_PASSWORD`: Your actual mail password
- `APP_URL`: Your actual domain

**How to get/generate APP_KEY:**

If you already deployed before, use the SAME key from your remote `.env` (don't change it or sessions break).

If deploying for the first time, generate locally:
```bash
cd /Users/mac/Desktop/jeje/minu
php artisan key:generate
grep APP_KEY .env  # Copy the value to your remote .env
```

Output will be: `APP_KEY=base64:xyz123abcdef456...`

**Option B: Upload from local file**

1. Local: `deploy/.env.arcaneplcs.upload`
2. File Manager → Upload to: `minu/.env`
3. Edit in File Manager to update DB credentials if needed

### 3.3 — Clear bad cache files (CRITICAL!)

1. File Manager → Navigate to: `minu/bootstrap/cache/`
2. **DELETE these if they exist:**
   - ❌ `config.php`
   - ❌ `routes-v7.php`
3. **LEAVE these alone:**
   - ✅ `packages.php` (keep as-is)
   - ✅ `services.php` (keep as-is)

> These files will auto-regenerate. They must be fresh!

### 3.4 — Update public_html entry point

1. **Upload from local** `deploy/public_html/index.php` → `public_html/index.php`
2. **Upload from local** `deploy/public_html/.htaccess` → `public_html/.htaccess`
3. **DELETE from `public_html/`:**
   - ❌ `index.html` (old "Coming Soon" page if it exists)

---

## 🌐 STEP 4: RUN ONE-TIME WEB SETUP

### 4.1 — Upload setup script

1. Local file: `deploy/setup-once.php`
2. Upload to: `public_html/setup-once.php` (via File Manager)

### 4.2 — Run setup in your browser

1. **Open URL:**
   ```
   https://arcaneplcs.com/setup-once.php?token=ArcaneSetup2026
   ```

2. **You'll see output like:**
   ```
   === Arcane one-time setup ===
   Laravel root: /home/USER/domains/arcaneplcs.com/minu
   PHP: 8.2.x
   Checking database connection... ✓
   Running migrations...
   ✓ Migration: 2024_01_01_000010_create_users_table (already migrated)
   ✓ Migration: 2024_01_01_000020_create_field_records_table (already migrated)
   ... (NEW migrations run here if any)
   
   SUCCESS: Setup complete!
   ```

3. **If you see errors:**
   - ❌ Database connection refused → Check `.env` DB_HOST, DB_USERNAME, DB_PASSWORD
   - ❌ PHP version too old → Verify step 3.1 (PHP 8.2+)
   - ❌ Missing PHP extensions → Contact host or enable in DirectAdmin

### 4.3 — DELETE setup-once.php immediately

1. File Manager → Delete: `public_html/setup-once.php`
2. ⚠️ **Do NOT leave this on production!**

---

## ✔️ STEP 5: VERIFY DEPLOYMENT

### 5.1 — Health check

Open these in browser (should work):

```
https://arcaneplcs.com/up
```
**Expected:** `{"status":"ok"}`

```
https://arcaneplcs.com/login
```
**Expected:** Login page displays

### 5.2 — Verify data is intact

1. **Log in** with existing admin credentials:
   - Username: (from your seeded data)
   - Password: (from your seeded data)

2. **Check database** via DirectAdmin:
   - MySQL Management → Your database
   - Verify tables have data (NOT empty)

### 5.3 — Check logs if any issues

File Manager → `minu/storage/logs/laravel.log`
- Read the last 50 lines for errors

---

## 🐛 TROUBLESHOOTING

| Issue | Solution |
|-------|----------|
| **500 Error** | Delete `bootstrap/cache/config.php` again, wait 30 seconds, refresh |
| **Database connection refused** | Check `.env` DB_* credentials match DirectAdmin → MySQL Management |
| **"setup-once.php shows blank page"** | Check `minu/storage/logs/laravel.log` for error |
| **PHP still showing old version** | Clear browser cache (Ctrl+Shift+Del) and refresh |
| **Existing data is missing** | **STOP!** Check remote database credentials; don't re-seed |

---

## 📋 QUICK CHECKLIST

- [ ] Step 1.1: Cleared local cache files
- [ ] Step 1.2: Ran `prepare-upload.sh` ✓ Created tarball
- [ ] Step 1.3: Verified tarball exists in `/Users/mac/Desktop/jeje/`
- [ ] Step 2.1-2.4: Uploaded & extracted tarball in DirectAdmin
- [ ] Step 3.1: Set PHP to 8.2+ in DirectAdmin
- [ ] Step 3.2: Created `.env` file on remote with correct DB credentials
- [ ] Step 3.3: Deleted `bootstrap/cache/config.php` and `routes-v7.php`
- [ ] Step 3.4: Updated `public_html/index.php` and `.htaccess`
- [ ] Step 4.1: Uploaded `setup-once.php`
- [ ] Step 4.2: Ran setup-once.php in browser → SUCCESS
- [ ] Step 4.3: Deleted `setup-once.php`
- [ ] Step 5.1: Tested `/up` and `/login` endpoints ✓
- [ ] Step 5.2: Verified existing data is intact ✓

---

## ⏭️ WHAT'S NEXT?

After deployment:

### **Cache regeneration** (automatic)
```
✓ bootstrap/cache/config.php (auto-created on first request)
✓ bootstrap/cache/routes-v7.php (auto-created on first request)
```

### **For future small updates**
Just upload changed files → Delete `config.php` → Refresh page

### **For future database changes**
Upload `setup-once.php` again → Run it → Delete it

---

**Ready? Start with STEP 1! 🚀**

If you get stuck at any step, check the detailed guide: `DEPLOYMENT-DIRECTADMIN-GUIDE.md`

