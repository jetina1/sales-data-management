# ⚡ DEPLOYMENT QUICK REFERENCE CARD

Print this and keep it open while deploying!

---

## 🖥️ LOCAL MACHINE (5 min)

```bash
cd /Users/mac/Desktop/jeje/minu

# 1. Clear cache
rm -f bootstrap/cache/config.php bootstrap/cache/routes-v7.php

# 2. Prepare upload
bash deploy/prepare-upload.sh

# 3. Find tarball
ls -lh /Users/mac/Desktop/jeje/minu-*.tar.gz | tail -1
```

✅ **Now have:** `minu-arcaneplcs-20260712-HHMMSS.tar.gz`

---

## 📤 DIRECTADMIN (10 min)

### Phase 1: Upload
1. **File Manager** → `/home/USER/domains/arcaneplcs.com/`
2. **Upload:** `minu-arcaneplcs-*.tar.gz`
3. **Extract** (right-click → Extract)
4. ✅ **Verify:** `minu/` folder exists with `vendor/` inside

### Phase 2: Configure
1. **DirectAdmin Panel** → **Modify Domain** → **PHP Version** → Select **8.2** → Save
2. **File Manager** → `minu/` → **Create .env** with:
   ```
   APP_NAME="Arcane"
   APP_ENV=production
   APP_KEY=base64:YOUR_EXISTING_KEY_OR_RUN_GENERATE_BELOW
   APP_DEBUG=false
   APP_URL=https://arcaneplcs.com
   
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=arcanegx_arcane
   DB_USERNAME=arcanegx_arcane
   DB_PASSWORD=YOUR_DATABASE_PASSWORD
   
   SESSION_DRIVER=database
   QUEUE_CONNECTION=database
   CACHE_STORE=database
   
   LOG_CHANNEL=stack
   MAIL_MAILER=smtp
   MAIL_HOST=mail.arcaneplcs.com
   MAIL_PORT=587
   MAIL_USERNAME=noreply@arcaneplcs.com
   MAIL_PASSWORD=YOUR_MAIL_PASSWORD
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS="noreply@arcaneplcs.com"
   MAIL_FROM_NAME="Arcane"
   
   PRODUCTION_ADMIN_PASSWORD=Ee192168.
   ```
   
   **To generate APP_KEY locally (first time only):**
   ```bash
   cd /Users/mac/Desktop/jeje/minu
   php artisan key:generate
   grep APP_KEY .env  # Copy the value above
   ```

3. **File Manager** → `minu/bootstrap/cache/` → **DELETE:**
   - `config.php`
   - `routes-v7.php`

4. **File Manager** → **Upload to `public_html/`:**
   - `deploy/public_html/index.php`
   - `deploy/public_html/.htaccess`
   - Delete old `index.html` if exists

---

## 🌐 WEB SETUP (1 min)

1. **Upload:** `deploy/setup-once.php` → `public_html/setup-once.php`

2. **Open in browser:**
   ```
   https://arcaneplcs.com/setup-once.php?token=ArcaneSetup2026
   ```

3. **Wait for:** `SUCCESS: Setup complete!`

4. **Delete:** `setup-once.php` from `public_html/`

---

## ✔️ VERIFY (2 min)

### Test URLs:
```
https://arcaneplcs.com/up
→ Should show: {"status":"ok"}

https://arcaneplcs.com/login
→ Should show: Login page
```

### Verify data exists:
- Log in with existing credentials
- Check DirectAdmin → MySQL → Table rows exist

---

## ⚠️ IF 500 ERROR

1. **Delete cache:**
   ```
   File Manager → minu/bootstrap/cache/config.php → DELETE
   ```

2. **Refresh page** (Ctrl+Shift+Del for full cache clear)

3. **Check logs:**
   ```
   File Manager → minu/storage/logs/laravel.log
   → Read last 20 lines for error
   ```

4. **Verify DB credentials:**
   ```
   DirectAdmin → MySQL Management → Check user password
   ```

---

## 🛡️ DATA SAFETY

| What | Your DB |
|-----|---------|
| Upload code | ✅ Not touched |
| Create .env | ✅ Not touched |
| Run migrations | ✅ Only adds schema |
| Login works | ✅ Data exists |

**Your data is safe! Just follow the steps.** 🛡️

---

## 📞 SUPPORT FILES

| File | Purpose |
|------|---------|
| `DEPLOYMENT-ACTION-STEPS.md` | Detailed step-by-step (this doc) |
| `DEPLOYMENT-DIRECTADMIN-GUIDE.md` | Full guide with troubleshooting |
| `DATA-PRESERVATION-GUIDE.md` | Data safety checklist |

---

**Ready? Start with LOCAL MACHINE section above! 🚀**

