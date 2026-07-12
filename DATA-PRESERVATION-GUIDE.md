# 🛡️ DATA PRESERVATION CHECKLIST

**Your Concern:** "I don't want to lose data on my remote DB"  
**Status:** ✅ Your data is SAFE with this deployment plan

---

## Why Your Data is Safe

### ✅ Migration-Only Approach
- `setup-once.php` **only runs migrations** (schema changes)
- It does **NOT run seeders** (which add/reset data)
- Your existing data remains untouched

### ✅ Fresh Database Connection
- Remote DB is separate from local
- Uploading code does NOT touch existing DB
- Only `.env` credentials connect to your DB

### ✅ Selective Migration
- Only **NEW** migrations (not run before) will execute
- Already-migrated tables are **skipped**
- Your existing records stay intact

---

## Pre-Deployment Verification

### Before uploading, confirm:

- [ ] You can access DirectAdmin **MySQL Management**
  - Write down your current database name: `_________________`
  - Write down your DB username: `_________________`
  - Write down your DB password: `_________________`

- [ ] Your remote database has existing tables:
  - Expected tables: `users`, `merchants`, `field_records`, `tasks`, `audit_logs`, etc.
  - ✅ If you see them → Your seeded data is there

- [ ] You have the correct APP_KEY from production:
  - Get it from your current `.env` on the server OR
  - DirectAdmin might have it in `minu/.env` (if already deployed once)
  - Copy it to your local note

---

## During Deployment

### ⚠️ DO NOT:
- ❌ Delete the remote database before uploading
- ❌ Run `php artisan migrate:refresh` (this clears data!)
- ❌ Run `RUN_SEEDERS=1` (this re-seeds data)
- ❌ Change database name in `.env`
- ❌ Create a NEW database instead of using existing

### ✅ DO:
- ✅ Use your **existing** database credentials in `.env`
- ✅ Keep the **same APP_KEY** (or it won't decrypt sessions)
- ✅ Run **setup-once.php** exactly once after upload
- ✅ Delete **setup-once.php** immediately after success
- ✅ Verify login works with existing users

---

## Data Preservation Steps

### Step 1: Save current database credentials
```bash
# Find your current .env (local or on old server)
cat .env | grep "^DB_"
```

**Output should show:**
```
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=arcanegx_arcane
DB_USERNAME=arcanegx_arcane
DB_PASSWORD=mysecurepassword
```

**Write these down or copy to new .env**

### Step 2: Verify current APP_KEY
```bash
# Local
cat .env | grep "APP_KEY"

# Output: APP_KEY=base64:xyz123...
```

**Use this SAME key in remote .env**

### Step 3: Upload with existing credentials
In Step 3.2 of the action plan:
- Use your **existing DB credentials** (from Step 1)
- Use your **existing APP_KEY** (from Step 2)
- Use your **existing domain name** in APP_URL

### Step 4: Run setup-once.php
```
https://arcaneplcs.com/setup-once.php?token=ArcaneSetup2026
```

**Expected behavior:**
- Connects to your existing database ✓
- Runs NEW migrations only ✓
- Does NOT delete existing records ✓
- Shows: `SUCCESS: Setup complete!`

### Step 5: Verify data survived
```bash
1. Log in to app with existing user credentials
2. Check DirectAdmin → MySQL Management → arcanegx_arcane
3. Count rows in tables (should match before)
```

---

## What Each Part Does (Data Impact)

| Component | Data Impact | Action |
|-----------|------------|--------|
| **Tarball upload** | ✅ None - just code | Upload the file |
| **Extract tarball** | ✅ None - just code | Extract in File Manager |
| **Create .env** | ✅ None - just config | Use existing DB credentials |
| **Delete cache files** | ✅ None - recreated | Delete `config.php`, `routes-v7.php` |
| **Update public_html** | ✅ None - just entry point | Upload new `index.php` |
| **Run setup-once.php** | ✅ Safe - migrations only | Adds new columns/tables if needed |
| **Delete setup-once.php** | ✅ None - removes file | Delete after success |

**Bottom line:** Only `setup-once.php` touches the DB, and it only adds schema changes (no data deletion).

---

## If Something Goes Wrong

### "I accidentally ran a seeder and data was reset!"

**Recovery:** You can restore from:
1. **Backup** (if your host provides daily backups)
2. **Restore from git** (if you have git history)
3. **Re-run the seeder** with the original data

### "I see 'database error' when running setup-once.php"

**Do NOT panic!** Your data is fine:
1. Check `.env` DB credentials are correct
2. Try again → DB not touched until migration runs
3. Check `minu/storage/logs/laravel.log` for details

### "Existing users can't log in after deployment"

**Likely cause:** Wrong APP_KEY
1. Fix `.env` APP_KEY to match original
2. Delete `bootstrap/cache/config.php`
3. Try login again

**Your data is NOT deleted, just locked with wrong key.**

---

## Verification Checklist

### After deployment, verify:

- [ ] **Can log in** with existing user credentials
  - If YES ✓ → Data survived, APP_KEY is correct
  - If NO → Check .env APP_KEY

- [ ] **Database tables exist** with correct row counts
  - File Manager → View: `minu/storage/logs/laravel.log`
  - Or DirectAdmin → MySQL Management → Tables

- [ ] **Seeded data visible** in app
  - Open `/` or `/login` → See your data
  - Geography seeded → Regions/zones visible
  - Merchants seeded → View existing merchants

- [ ] **No "migrations pending"** errors
  - `setup-once.php` showed SUCCESS
  - No migration errors in log

---

## When You Can Re-Deploy Safely

After this first deployment:

1. **Small code updates:** Just upload changed files (no data risk)
2. **Database schema changes:** Use `setup-once.php` again (migrations only)
3. **Data resets:** Only intentional with `php artisan migrate:refresh --seed` (DON'T DO unless you mean to!)

---

## Emergency: Rollback to Previous Version

If deployment fails and data is affected:

1. **Don't panic** — backup exists on your host
2. **Contact your host:**
   - "Restore database: arcanegx_arcane to before deployment time"
3. **Local rollback** (if using git):
   ```bash
   git log --oneline | head -5
   # Find the commit before your change
   git revert <commit-hash>
   ```
4. **Re-deploy** with rolled-back code

---

## Summary

| Scenario | Your Data |
|----------|-----------|
| Upload tarball | ✅ Safe - not touched |
| Create .env | ✅ Safe - just config |
| Run setup-once.php | ✅ Safe - migrations only |
| Log in with existing user | ✅ Safe - data exists |
| Future small updates | ✅ Safe - no seeding |
| **Future full reset** (intentional) | ⚠️ Destructive - only if needed |

**You're protected! Follow the action steps and your data will be fine. 🛡️**

