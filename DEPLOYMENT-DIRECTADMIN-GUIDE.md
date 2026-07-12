# DirectAdmin Deployment Guide - Data Preservation

**Your Setup:** Laravel app with existing remote DB + seeded data  
**Goal:** Deploy code updates WITHOUT losing existing data  
**Deployment Method:** DirectAdmin File Manager (no terminal)

---

## ⚠️ CRITICAL: Data Preservation Strategy

Since you've already run seeders on your remote database:
- **DO NOT** run `RUN_SEEDERS=1` on setup
- **DO** run only migrations for any NEW database changes
- The `setup-once.php` will only migrate, not seed (unless old data conflicts)

---

## PHASE 1: Local Preparation

### Step 1.1 — Verify migrations and seeders
```bash
cd /Users/mac/Desktop/jeje/minu

# Check which migrations are pending
php artisan migrate:status

# Review which seeders you want to keep track of
ls database/seeders/
```

**Current Seeders:**
- ProductionAdminSeeder → Creates admin user
- ProductionSeeder → Creates production data
- GeographySeeder → Geographic data
- MerchantLookupSeeder → Lookup tables
- DataEntryQueueSeeder → Queue data
- MerchantDemoSeeder, UserSeeder, DemoDataSeeder (for demo only)

### Step 1.2 — Clean local cache (important!)
```bash
# Remove local cache files that shouldn't be uploaded
rm -f bootstrap/cache/config.php
rm -f bootstrap/cache/routes-v7.php
rm -f bootstrap/cache/services.php   # Will regenerate on remote
```

### Step 1.3 — Prepare upload tarball
```bash
bash deploy/prepare-upload.sh
```

This creates a tarball file in the parent directory:
- Excludes: `node_modules/`, `.git/`, temporary files
- Includes: All source code, vendor/, .env template
- Output: `minu-YYYYMMDD-HHMMSS.tar.gz` in `/Users/mac/Desktop/jeje/`

**Verify the tarball was created:**
```bash
ls -lh /Users/mac/Desktop/jeje/minu-*.tar.gz | tail -1
```

---

## PHASE 2: Remote Setup (DirectAdmin File Manager)

### Step 2.1 — PHP Version (DirectAdmin Panel)

1. Log into DirectAdmin → Account Manager
2. Find your domain (`arcaneplcs.com` or similar)
3. Click **"Modify Domain"** or **"PHP Settings"**
4. Select **PHP 8.2** or **PHP 8.3** (NOT 8.0/8.1)
5. **Confirm** extensions enabled: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`
6. Save

### Step 2.2 — Upload Tarball via File Manager

1. DirectAdmin → File Manager
2. Navigate to: `/home/YOUR_USER/domains/arcaneplcs.com/`
3. **Upload** the tarball: `minu-YYYYMMDD-HHMMSS.tar.gz`
4. **Extract** (right-click → Extract)
   - Creates: `minu/` folder with all files + vendor/
5. **Verify structure:**
   ```
   arcaneplcs.com/
   ├── minu/
   │   ├── app/
   │   ├── artisan
   │   ├── vendor/
   │   ├── .env         (WILL CREATE IN STEP 2.3)
   │   ├── bootstrap/
   │   └── ...
   └── public_html/     (WILL UPDATE IN STEP 2.4)
   ```

### Step 2.3 — Upload & Configure .env

1. **Download template** from local:
   ```bash
   cat deploy/.env.production.example
   ```

2. **Create remote .env** (File Manager → New File):
   - Name: `.env`
   - Path: `minu/.env`
   - Content:
     ```
     APP_NAME="Arcane"
     APP_ENV=production
     APP_KEY=[EXISTING_KEY_FROM_OLD_SERVER OR GENERATE_NEW_KEY_BELOW]
     APP_DEBUG=false
     APP_URL=https://arcaneplcs.com

     DB_CONNECTION=mysql
     DB_HOST=localhost
     DB_PORT=3306
     DB_DATABASE=arcanegx_arcane        # Your existing DB name
     DB_USERNAME=arcanegx_arcane        # Your existing DB user
     DB_PASSWORD=YOUR_DB_PASSWORD       # Your existing DB password
     
     # ... rest of config from .env.production.example
     ```

   **How to generate a new APP_KEY (first deployment only):**
   ```bash
   cd /Users/mac/Desktop/jeje/minu
   php artisan key:generate
   # Copy the APP_KEY=base64:... value from your local .env
   # Paste it into remote .env
   ```

   ⚠️ **IMPORTANT:** If you already deployed before, use the SAME APP_KEY from your previous deployment. Changing it breaks user sessions!

3. **OR upload** `deploy/.env.arcaneplcs.upload`:
   - File Manager → Upload → `deploy/.env.arcaneplcs.upload`
   - Location: `minu/.env`
   - Edit DB credentials if different

### Step 2.4 — Clear Bad Cache Files (CRITICAL!)

1. File Manager → Navigate to `minu/bootstrap/cache/`
2. **DELETE if present:**
   - ❌ `config.php`
   - ❌ `routes-v7.php`
3. **KEEP:**
   - ✅ `packages.php`
   - ✅ `services.php`

> These files will regenerate on first request and must be fresh.

### Step 2.5 — Update public_html Entry Point

1. **Upload these files to `public_html/`:**

   **From:** `deploy/public_html/index.php`  
   **To:** `public_html/index.php`

   **From:** `deploy/public_html/.htaccess`  
   **To:** `public_html/.htaccess`

2. **DELETE any old files in `public_html/`:**
   - ❌ `index.html` (old "Coming Soon")
   - ❌ Other legacy files (keep only `setup-once.php` from next step)

---

## PHASE 3: One-Time Web Setup (No Terminal Required!)

### Step 3.1 — Upload setup-once.php

1. **From:** `deploy/setup-once.php`
2. **To:** `public_html/setup-once.php` (via File Manager → Upload)

### Step 3.2 — Run Setup in Browser

1. Open in browser:
   ```
   https://arcaneplcs.com/setup-once.php?token=ArcaneSetup2026
   ```

2. **You should see output like:**
   ```
   === Arcane one-time setup ===
   Laravel root: /home/USER/domains/arcaneplcs.com/minu
   PHP: 8.2.x
   Checking database connection...
   Running migrations...
   ✓ Migration: 2024_01_01_000010_create_users_table (already migrated)
   ✓ Migration: 2024_01_01_000020_create_field_records_table (already migrated)
   ... (only NEW migrations will run)
   
   SUCCESS: Setup complete!
   ```

3. **If you see errors:**
   - Check `minu/storage/logs/laravel.log` (File Manager → View)
   - Common issues:
     - Database credentials wrong → Edit `.env` DB_* values
     - PHP extensions missing → DirectAdmin → PHP Settings
     - `config.php` cache still exists → Delete it again

### Step 3.3 — DELETE setup-once.php Immediately

1. File Manager → Delete `public_html/setup-once.php`
2. ⚠️ **Do NOT leave this file on production!**

---

## PHASE 4: Verification & Testing

### Step 4.1 — Health Check

Open these URLs in browser:

```
✓ https://arcaneplcs.com/up
  Should show: {"status":"ok"}

✓ https://arcaneplcs.com/login
  Should show: Login page (verify login works with existing users)
```

### Step 4.2 — Verify Existing Data is Intact

1. **Check database:** DirectAdmin → MySQL Management
   - Database: `arcanegx_arcane` should exist
   - Data tables populated (NOT empty)

2. **Check in app:**
   - Log in as existing admin user
   - Verify your seeded data is present

### Step 4.3 — Cache Verification

On first request, Laravel will regenerate:
- `bootstrap/cache/config.php` ✓ (auto-created)
- `bootstrap/cache/routes-v7.php` ✓ (auto-created)

You do NOT manually create these.

---

## PHASE 5: Optional — Enable SSL & Cron

### SSL Certificate (Optional)

DirectAdmin → Modify Domain → Check "Force SSL with https redirect"

### Cron Jobs (For background tasks)

1. DirectAdmin → Account Manager → Cron Jobs
2. Create new cron with content from: `deploy/cron.example`
3. Update PHP path if needed: `/usr/local/bin/php` or `php82`
4. Example (every minute):
   ```
   */1 * * * * /usr/local/bin/php /home/USER/domains/arcaneplcs.com/minu/artisan schedule:run >> /dev/null 2>&1
   ```

---

## Troubleshooting

### Still Getting 500 Error?

1. **Delete cache again:**
   - File Manager → Delete `minu/bootstrap/cache/config.php`

2. **Check logs:**
   - File Manager → `minu/storage/logs/laravel.log`
   - Look for exact error message

3. **Verify document root:**
   - DirectAdmin → Modify Domain → Document Root
   - Should point to: `/home/USER/domains/arcaneplcs.com/minu/public`

4. **Check PHP version:**
   - DirectAdmin → PHP Settings → Must be 8.2+

### "Database connection refused"

- Edit `.env` with correct credentials
- Test with DirectAdmin → MySQL Management
- Re-run `setup-once.php?token=ArcaneSetup2026`

### "setup-once.php shows blank page"

- Check if `info.php` works:
  - Upload `deploy/info.php` to `public_html/info.php`
  - Open: `https://arcaneplcs.com/info.php`
  - Should show: "PHP works: 8.2.x"

---

## Quick Checklist

- [ ] **Local:** Ran `bash deploy/prepare-upload.sh` ✓
- [ ] **Local:** Verified tarball created ✓
- [ ] **Remote:** Set PHP to 8.2+ in DirectAdmin ✓
- [ ] **Remote:** Uploaded & extracted tarball ✓
- [ ] **Remote:** Created/uploaded `.env` with correct DB credentials ✓
- [ ] **Remote:** Deleted `bootstrap/cache/config.php` and `routes-v7.php` ✓
- [ ] **Remote:** Uploaded `public_html/index.php` and `.htaccess` ✓
- [ ] **Remote:** Uploaded `setup-once.php` ✓
- [ ] **Browser:** Opened `setup-once.php?token=ArcaneSetup2026` → SUCCESS ✓
- [ ] **Remote:** Deleted `setup-once.php` ✓
- [ ] **Browser:** Verified `/up` and `/login` work ✓
- [ ] **Database:** Verified existing data is intact ✓

---

## After Deployment — Code Updates

For future deployments (smaller updates):

1. **Upload only changed files** via File Manager (not full tarball)
2. **Clear cache:**
   ```
   File Manager → Delete minu/bootstrap/cache/config.php
   ```
3. **Run migrations only (if schema changed):**
   - Upload `deploy/setup-once.php` again
   - Visit: `https://arcaneplcs.com/setup-once.php?token=ArcaneSetup2026`
   - Delete `setup-once.php`
4. **Or update via Git** (if available):
   - SSH: `cd minu && git pull && composer install --no-dev`

---

## Support Files Reference

| File | Purpose |
|------|---------|
| `deploy/prepare-upload.sh` | Creates tarball for upload |
| `deploy/.env.production.example` | .env template (copy to .env) |
| `deploy/setup-once.php` | Web-based setup (runs migrations) |
| `deploy/public_html/index.php` | Entry point for public_html |
| `deploy/public_html/.htaccess` | URL rewriting for public_html |
| `deploy/info.php` | PHP diagnostic (optional) |
| `deploy/cron.example` | Cron job template (optional) |

---

**Questions?** Check the related deployment docs:
- `PUBLIC_HTML-DEPLOY.txt` — If document root is locked to `public_html/`
- `NO-TERMINAL-DEPLOY.txt` — If you have no SSH access (you're using this!)
- `INSTRUCTIONS.txt` — General deployment steps

