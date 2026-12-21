# Putting ICONHOD online (cPanel)

You need: a cPanel hosting account with **PHP 8.3 or newer** (8.4 recommended) and a MySQL/MariaDB database.

## 1. Build the release on your computer

Start MariaDB in XAMPP, then from the project folder run:

```
python -I deploy/build-release.py
```

This creates two files in `C:\Users\user\Documents\iconhod-release\`:

| File | What it is |
| --- | --- |
| `iconhod.zip` | The whole website, production-ready: no dev tools, built CSS/JS, uploaded photos, a production `.env`. |
| `iconhod.sql` | The database: content, settings, your admin login, roles. Test enquiries, subscribers, campaigns and visit logs are left out (empty tables). |

Your local project is not changed.

## 2. Set PHP version and extensions

cPanel → **MultiPHP Manager**: set the domain to **PHP 8.4** (or 8.3).
cPanel → **Select PHP Version → Extensions** (if your host has it): make sure these are ticked:
`bcmath, ctype, curl, dom, exif, fileinfo, gd, intl, mbstring, openssl, pdo_mysql, tokenizer, xml, zip`.
(The build prints the exact list under "PHP extensions the server must have".)

## 3. Create the database

cPanel → **MySQL® Databases**:

1. Create a database, e.g. `iconhod` → cPanel names it `CPANELUSER_iconhod`.
2. Create a user, e.g. `iconhod`, with a strong password (use the generator, copy it somewhere safe).
3. **Add user to database** → tick **ALL PRIVILEGES** → Make changes.

## 4. Import the database

cPanel → **phpMyAdmin** → click your new database on the left → **Import** tab → choose `iconhod.sql` → **Import**.
You should see ~36 tables.

## 5. Upload and extract the files

cPanel → **File Manager**. Pick ONE layout:

**Option A (recommended): app outside public_html**

1. In your home folder (`/home/CPANELUSER/`), create a folder `iconhod`.
2. Open it → **Upload** → `iconhod.zip` → when done, right-click it → **Extract** → then delete the zip.
3. Point the domain at the `public` folder: cPanel → **Domains** → your domain → **Manage** → set
   *Document Root* to `iconhod/public` → Update.
   (Your host may not allow changing the main domain's root; then use option B.)

**Option B: everything inside public_html**

1. Open `public_html` (empty it first if it has a default page) → **Upload** `iconhod.zip` → **Extract** → delete the zip.
2. The included `.htaccess` in `public_html` sends visitors into `public/` automatically and blocks access to private files.

## 6. Edit the `.env` file

In File Manager, click **Settings** (top right) → tick **Show Hidden Files (dotfiles)**.
Open the app folder, right-click `.env` → **Edit**, and change:

```
APP_URL=https://your-real-domain.co.ke
DB_DATABASE=CPANELUSER_iconhod
DB_USERNAME=CPANELUSER_iconhod
DB_PASSWORD=the password from step 3
```

Leave `APP_KEY` exactly as it is: the saved SMTP password is encrypted with it.

## 7. Folder permissions

Right-click `storage` → **Change Permissions** → `755` (tick "Recurse into subdirectories" if offered).
Do the same for `bootstrap/cache`.

## 8. Run the setup commands

**If your cPanel has Terminal** (cPanel → Advanced → **Terminal**):

```
cd ~/iconhod            # option B: cd ~/public_html
php artisan storage:link
php artisan optimize
```

**No Terminal?** Use a one-time cron job: cPanel → **Cron Jobs** → add with "Once per minute":

```
cd /home/CPANELUSER/iconhod && php artisan storage:link && php artisan optimize
```

Wait 2 minutes, check `public/storage` exists in File Manager, then **delete that cron job**.

## 9. Add the permanent cron job (queues, emails, scheduled newsletters)

cPanel → **Cron Jobs** → Common settings: **Once Per Minute** → command:

```
cd /home/CPANELUSER/iconhod && php artisan schedule:run >> /dev/null 2>&1
```

(Option B: use `/home/CPANELUSER/public_html`.) If `php` is the wrong version, use the full path your host shows
in MultiPHP, e.g. `/opt/cpanel/ea-php84/root/usr/bin/php`.

## 10. HTTPS

cPanel → **SSL/TLS Status** → **Run AutoSSL** for the domain. Visit `https://your-domain`.

## 11. Check it works

- Open the home page, a service page and a project page; photos should load.
- Log in at `https://your-domain/admin` with the same admin email and password as on your computer.
- **Settings → Email**: enter your hosting email account's SMTP details
  (host `mail.your-domain.co.ke`, port 465, SSL) → **Send test email**.
- **Settings → Leads**: replace the notification email with a real address.
- **Settings → SEO & Analytics**: paste the GA4 Measurement ID when you have one.
- Send a test enquiry from the contact form; it should appear under **Enquiries** within a minute.

## Updating the site later

Run `python -I deploy/build-release.py` again, upload the new zip, extract over the old files
(keep the server's `.env` and `storage/app/public`), then run `php artisan migrate --force` and
`php artisan optimize` (Terminal or one-time cron as in step 8). Do **not** re-import the SQL,
or you will overwrite live enquiries and subscribers.

## Troubleshooting

| Symptom | Fix |
| --- | --- |
| 500 error | Check `storage/logs/laravel-*.log`. Usually wrong DB details in `.env` or `storage` not writable. |
| Page has no styling | `APP_URL` wrong, or option B without the root `.htaccess` (enable hidden files to see it). |
| Photos missing | `public/storage` link missing: redo step 8. If your host blocks symlinks, ask support to enable them. |
| Emails never arrive | Cron job from step 9 missing, or SMTP not set in Settings → Email. Check **Email log** in admin. |
| "419 Page expired" on login | `APP_URL` must be the https address you actually use (with or without www, consistently). Before SSL is active, set `SESSION_SECURE_COOKIE=false` temporarily. |
| Very first page load is slow or errors once | Pages are being compiled for the first time. Run `php artisan optimize` (step 8) and refresh. |
