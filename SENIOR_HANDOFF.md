# Medonex Moodle server: step-by-step tasks for seniors

**Server:** `http://172.134.240.97` · Azure VM **VM-Moodle-LMS** · Ubuntu 24.04 · Moodle **5.3.2+** · MySQL 8.4 · Apache
**Moodle code:** `/var/www/moodle` (web root `/var/www/moodle/public`) · **Data:** `/var/moodledata` · **Apache site:** `/etc/apache2/sites-available/moodle.conf`
**Prepared:** 16 Dec 2026 · **Full build plan:** `LIVE_SERVER_BUILD_PLAN.md`

> **How to use this document.** Each task says **why** it's needed, **where** to do it, the **exact steps**, how to **check** it worked, and how to **undo** it. Do them in the order in section 3. No passwords are written here: keep them in a password manager.

---

## 1. What has already been done (for transparency)

| What | How | Server impact |
|---|---|---|
| Rebuilt courses MEDONEX-MASTER, PROMPT-ENG and simple_prompt | Moodle web pages | Content only |
| Imported 110 clinical and 450 prompt-engineering questions, once each | Moodle import | Content only |
| Added 3 question label fields; labelled all 110 clinical questions | Web page + a small PHP script run as `www-data` | Content only |
| Built the Prompt Engineering exam and the Simple Prompt exam | Web pages | Content only |
| **Ran Moodle cron once by hand** | `sudo -u www-data php /var/www/moodle/admin/cli/cron.php` | Cleared blocked background tasks |
| Copied 3 files to `/tmp` | scp | Safe to delete: `sudo rm /tmp/apply_labels_server.php /tmp/clinical_questions_v1.php /tmp/question_labels_review.csv` |

**Not touched:** Apache config, `config.php`, MySQL, packages, firewall.
**Decided:** stay on Moodle **5.3 LTS** (security support until Oct 2029).

---

## 2. Decisions we need from you first

| # | Question | Why we ask |
|---|---|---|
| Q1 | **Which domain or subdomain** can point at the server (e.g. `lms.<company-domain>`)? | Needed for HTTPS (task A3). A free certificate can't be issued for a bare IP. |
| Q2 | **Which email account or service** should Moodle send from? | Needed for sign-up confirmations and password resets (task A4) |
| Q3 | Should candidates **self-register**, or do we create their accounts? | Self-registration only works once email works |
| Q4 | The `moodleuser` DB password in your notes **differs** from the one in `config.php`. Which is correct? | The site uses `config.php`, so that one is live. Your notes may be out of date. |
| Q5 | **Who runs the server commands:** you, or us with your approval? | Ownership and accountability |
| Q6 | Is this server **production** (real candidates) or **staging**? | Decides how careful we are with downtime |
| Q7 | Did you change anything else on the server that we should know about? | Avoid surprises |

---

## 3. Recommended order (one session of about 2–3 hours, plus waiting for DNS)

| Order | Task | Can start now? |
|---|---|---|
| 1 | **A1** Snapshot | ✅ |
| 2 | **B7** OS updates (+ reboot if needed) | ✅ |
| 3 | **A2** Permanent cron | ✅ |
| 4 | **B2** Composer packages | ✅ |
| 5 | **B1** Router config | ✅ |
| 6 | **B3** Hide private files | ✅ |
| 7 | **B4** Folder permissions | ✅ |
| 8 | **B8** Git ownership warning | ✅ |
| 9 | **A3** Domain + HTTPS | ⏳ needs Q1 |
| 10 | **A4** Email | ⏳ needs Q2 |
| 11 | **A6** Change shared passwords | ✅ |
| 12 | **A5** Install plugins | ⏳ webcam plugin needs A3 |
| 13 | **B5** Lock down SSH | ✅ (carefully) |
| 14 | **B6** Backups | ✅ |

---

## 4. Must-do tasks

### A1. Take an Azure snapshot (restore point)

**Why:** a snapshot is a copy of the whole server disk at one moment. If any later step breaks the site, Azure can restore the server exactly as it was. **Do it before every risky change.**

**Where:** Azure Portal (portal.azure.com)

**Steps:**
1. Search for **VM-Moodle-LMS** in the top bar and open it.
2. Left menu → **Disks** → click the **OS disk** name.
3. Click **+ Create snapshot**.
4. Name: `moodle-before-server-setup-2026-12-16` · Snapshot type: **Full** · Storage: **Standard HDD**.
5. **Review + create** → **Create**.

**Check:** search **Snapshots** in the portal; the new snapshot is listed.
**Undo / restore later:** Snapshot → **Create disk** → on the VM, **Disks → Swap OS disk** to the new disk.

---

### A2. Make Moodle's background worker (cron) run every minute

**Why:** Moodle relies on a scheduled job ("cron") for:
- auto-submitting exams when time runs out
- sending emails
- recalculating grades
- cleaning up
- processing question banks

It has **never been scheduled** on this server; the question banks were locked until we ran it once by hand. Without it, **timed exams won't close properly and no emails will go out.**

**Where:** SSH

**Steps:**
```bash
sudo crontab -u www-data -e
```
If it asks for an editor, choose **nano** (option 1). Add this line at the bottom:
```
* * * * * /usr/bin/php /var/www/moodle/admin/cli/cron.php >/dev/null 2>&1
```
Save with **Ctrl+O**, **Enter**, then **Ctrl+X**.

**Check:**
- `sudo crontab -u www-data -l` shows the line.
- After 2–3 minutes: Moodle → Site administration → Reports → **System status** → **"Cron running" = OK**.

**Undo:** `sudo crontab -u www-data -e` and delete the line.

---

### A3. Domain name + HTTPS

**Why:**
- **Webcam proctoring needs HTTPS.** Chrome and Edge block camera access on plain `http://` sites, so the webcam plugin cannot work without it.
- Today **logins and passwords travel unencrypted** across the internet.
- Free certificates (Let's Encrypt) are issued for **domain names**, not bare IP addresses.

**Where:** your DNS provider + Azure Portal + SSH

**Steps:**
1. **DNS:** at the domain's DNS provider, create an **A record**:
   - Host / Name: `lms` (or whatever subdomain you choose)
   - Value: `172.134.240.97`
   - TTL: 3600
2. **Check DNS** (from any PC, after 5–30 minutes): `nslookup lms.<company-domain>` should return `172.134.240.97`.
3. **Azure firewall:** VM-Moodle-LMS → **Networking** → **Network settings** → **Create port rule → Inbound port rule**:
   - Destination port: **443**
   - Protocol: TCP
   - Action: Allow
   - Name: `Allow-HTTPS`

   Keep port **80** open too; the certificate tool needs it.
4. **Install the certificate** (SSH):
   ```bash
   sudo apt install -y certbot python3-certbot-apache
   sudo certbot --apache -d lms.<company-domain>
   ```
   It asks for an email (renewal warnings) and to accept the terms. When asked, choose to **redirect HTTP to HTTPS**.
5. **Tell Moodle its new address.** First back up the config file:
   ```bash
   sudo cp /var/www/moodle/config.php /var/www/moodle/config.php.bak-2026-12-16
   sudo nano /var/www/moodle/config.php
   ```
   Change the line to:
   ```php
   $CFG->wwwroot   = 'https://lms.<company-domain>';
   ```
   Save, then clear Moodle's caches:
   ```bash
   sudo -u www-data php /var/www/moodle/admin/cli/purge_caches.php
   ```
6. **Fix old links in content:** Moodle → Site administration → Security → **HTTPS conversion tool** → run it.

**Check:**
- `https://lms.<company-domain>` shows a padlock and the login works.
- Security checks → **"Secure cookies" = OK**.
- `sudo certbot renew --dry-run` succeeds, which means renewals will be automatic.

**Undo:** restore the config backup (`sudo cp /var/www/moodle/config.php.bak-2026-12-16 /var/www/moodle/config.php`), purge caches, and `sudo a2dissite moodle-le-ssl && sudo systemctl reload apache2`.

---

### A4. Outgoing email (SMTP)

**Why:** without email, candidates **can't confirm sign-ups** and nobody **can reset a password**, and Moodle can't send grade or proctoring notifications. Today nothing is configured.

**Where:** Moodle → Site administration → **Server → Email → Outgoing mail configuration**

**Steps** (example values; use the account decided in Q2):

| Setting | Gmail (pilot) | Microsoft 365 |
|---|---|---|
| SMTP hosts | `smtp.gmail.com:587` | `smtp.office365.com:587` |
| SMTP security | TLS | TLS |
| SMTP Auth Type | LOGIN | LOGIN |
| SMTP username | the full Gmail address | the full mailbox address |
| SMTP password | a **Gmail App Password** (needs 2-step verification on the account), not the normal password | mailbox password. IT must enable **SMTP AUTH** for this mailbox; it was blocked in our tenant before. |
| **No-reply address** | **the same Gmail address** | an address on the same domain |

Also set **Site administration → Server → Support contact → Support email**.

**Why the no-reply address must match:** if it's on a different domain from the sending account, emails get rejected or land in spam. This was a bug on our old local site.

**Check:** on the same page, click **Test outgoing mail configuration**, send to yourself, and confirm it arrives (also check spam).
**Undo:** clear the SMTP fields.

---

### A5. Install the 4 plugins (over SSH)

**Why:**

| Plugin | What it gives us |
|---|---|
| **Kopere Dashboard** | Admin dashboard; required by Kopere Proctoring |
| **Kopere Proctoring** | Integrity declaration; tab-switch and fullscreen limits; blocks copy/paste; locks the attempt on violations |
| **Webcam Proctoring** (`quizaccess_proctoring`) | Webcam photo every 30 s during the exam (**needs A3 HTTPS**) |
| **Medonex report** (our own code) | Skill and level scoring, proficiency bands, candidate and admin PDF reports, certificate code |

**Why over SSH:** the code folder is owned by `root`, so Moodle's web page installer can't write to it. That's actually a good security setup, so we keep it.

**Before you start:** take an **A1 snapshot**.

**Steps for each plugin** (Kopere Dashboard shown as the example):
1. On the Moodle Marketplace plugin page, open **Versions**, pick the newest release that lists **Moodle 5.x**, and copy the **Download** link.
2. On the server:
   ```bash
   cd /tmp
   wget -O kopere_dashboard.zip "<download link>"
   unzip -l kopere_dashboard.zip | head    # shows the top folder name, e.g. kopere_dashboard/
   sudo unzip -q kopere_dashboard.zip -d /var/www/moodle/public/local/
   ls /var/www/moodle/public/local/kopere_dashboard/version.php   # must exist
   ```
3. Run Moodle's upgrade, which installs the plugin's database tables:
   ```bash
   sudo -u www-data php /var/www/moodle/admin/cli/upgrade.php --non-interactive
   ```

| Order | Plugin | Unzip into |
|---|---|---|
| 1 | Kopere Dashboard | `/var/www/moodle/public/local/` → folder `kopere_dashboard` |
| 2 | Kopere Proctoring | `/var/www/moodle/public/local/` → folder `kopere_proctoring` |
| 3 | Webcam Proctoring (after HTTPS) | `/var/www/moodle/public/mod/quiz/accessrule/` → folder `proctoring` |
| 4 | Medonex report (we'll provide it after testing on 5.3) | `/var/www/moodle/public/local/` → folder `medonex_report` |

**Check:** Moodle → Site administration → **Notifications** shows no pending upgrade; Plugins → **Plugins overview → Additional plugins** lists the plugin.
**Undo:** Site administration → Plugins overview → **Uninstall** (removes its data), then `sudo rm -r` the folder. Or restore the snapshot.
**Not installing:** Adminer (a database tool; a security risk on a public server) and Safe Exam Browser (approach abandoned).

---

### A6. Change the passwords that were shared in chat

**Why:** the Moodle admin password and database passwords were posted in chat messages and notes, so they should be treated as exposed.

**Steps:**
1. **Moodle admin** (`moodle_admin`): log in → profile picture → **Preferences → Change password**.
2. **MySQL `moodleuser`.** Do **both** parts together, or the site goes down.
   ```bash
   sudo mysql -u root -p
   ```
   ```sql
   ALTER USER 'moodleuser'@'localhost' IDENTIFIED BY '<new strong password>';
   EXIT;
   ```
   ```bash
   sudo nano /var/www/moodle/config.php     # update $CFG->dbpass to the same new password
   ```
3. **MySQL `root`:** `ALTER USER 'root'@'localhost' IDENTIFIED BY '<new strong password>';`

**Check:** the site still loads, and you can log in with the new admin password.
**Undo:** if the site shows "Database connection failed", the password in `config.php` doesn't match MySQL. Fix whichever side is wrong.

---

## 5. Should-do tasks (Moodle's own health checks flag these)

### B1. Router configuration (System status shows **Error**)

**Why:** Moodle 5.x sends some newer page addresses through a central "router" file (`r.php`). Apache must be told to use it, otherwise some newer Moodle pages and APIs return "not found".

**Steps:**
```bash
sudo cp /etc/apache2/sites-available/moodle.conf /etc/apache2/sites-available/moodle.conf.bak-2026-12-16
sudo nano /etc/apache2/sites-available/moodle.conf
```
Inside the `<Directory /var/www/moodle/public>` … `</Directory>` block, add:
```apache
    FallbackResource /r.php
```
Then:
```bash
sudo apache2ctl configtest      # must say "Syntax OK"
sudo systemctl reload apache2
```
After A3, the HTTPS copy of this site (`moodle-le-ssl.conf`) needs the same line.

**Check:** Site administration → Reports → **System status** → "Router configuration" = OK.
**Undo:** copy the `.bak` file back and reload Apache.

### B2. Composer packages (Environment page shows a **warning**)

**Why:** Moodle was installed from Git, which doesn't include third-party libraries (the `vendor/` folder). Moodle 5.x expects them; missing libraries can break features without warning.

**Steps:**
```bash
cd /var/www/moodle
sudo COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --classmap-authoritative
```

**Check:** `ls /var/www/moodle/vendor` exists; Site administration → Server → **Environment** shows no composer warning.
**Undo:** `sudo rm -r /var/www/moodle/vendor`

### B3. Private files reachable from the internet (Security checks show **Error**)

**Why:** Moodle reports that developer test files (`/behat/`) can be opened from the internet. They can reveal internal details about the site.

**Steps:**
1. Site administration → Reports → **Security checks** → **"Check all public / private paths" → More info**. It lists the exact URLs.
2. For each URL, test it: `curl -I http://172.134.240.97/<path>`. Anything other than **403/404** is exposed.
3. Block them in `moodle.conf` (back it up first, as in B1). For example:
   ```apache
   <LocationMatch "^/behat/">
       Require all denied
   </LocationMatch>
   ```
4. `sudo apache2ctl configtest && sudo systemctl reload apache2`

**Check:** the same `curl -I` returns **403**; the Security check turns OK.

### B4. Folder permissions

**Why:** `config.php` has `$CFG->directorypermissions = 0777;`, which means **every user and program on the server can change** the files Moodle creates. `02770` limits that to the web server.

**Steps:**
```bash
sudo nano /var/www/moodle/config.php
#   change:  $CFG->directorypermissions = 0777;
#   to:      $CFG->directorypermissions = 02770;
sudo chown -R www-data:www-data /var/moodledata
sudo find /var/moodledata -type d -exec chmod 2770 {} +
sudo find /var/moodledata -type f -exec chmod 660 {} +
```

**Check:** in Moodle, upload a small file to any course (e.g. a test File resource), then delete it. It works.

### B5. Limit who can SSH in

**Why:** if port 22 is open to the whole internet, bots try to break in all day. Limiting it to known IPs removes that risk.

**Where:** Azure Portal → VM-Moodle-LMS → **Networking → Network settings → inbound rules**

**Steps:** edit the **SSH (22)** rule and change **Source** from *Any* to **IP Addresses**, listing the office and VPN public IPs of everyone who needs SSH.

**Careful:** home or mobile IPs change. Consider **Azure Bastion** or **Just-in-time VM access** instead of fixed IPs, so nobody gets locked out. Keep **80** and **443** open to all. **Never open 3306** (MySQL).

### B6. Backups

**Why:** right now there are **no backups**. Once candidates take exams, their results and proctoring evidence live only on this one disk.

**Easiest option (recommended): Azure Backup**
1. VM-Moodle-LMS → **Backup** (left menu, under Operations).
2. Create or select a **Recovery Services vault**.
3. Policy: **daily**, keep **30 days**. Click **Enable backup**.

**Check:** after the first night, **Backup items** shows a successful restore point.

**Plus a database-only dump** (easy to copy or move), as root's cron at 02:00:
```bash
sudo mkdir -p /var/backups/moodle && sudo chmod 700 /var/backups/moodle
sudo crontab -e
```
Add (credentials come from `/root/.my.cnf`, file permission 600, never in the script):
```
0 2 * * * mysqldump --single-transaction moodle | gzip > /var/backups/moodle/moodle-$(date +\%F).sql.gz && find /var/backups/moodle -name '*.sql.gz' -mtime +7 -delete
```

### B7. Operating-system updates

**Why:** the login banner shows 1 normal and 6 security updates pending. They patch known security holes.

**Steps** (take a snapshot first; best when nobody is using the site):
```bash
sudo apt update && sudo apt upgrade -y
ls /var/run/reboot-required 2>/dev/null && sudo reboot
```
**Do not** run `do-release-upgrade` (Ubuntu 26.04) yet; Moodle 5.3 support for it must be checked first.

**Check:** log back in; the banner shows no pending updates; the site loads.

### B8. Git "dubious ownership" warning

**Why:** `/var/www/moodle` is a Git checkout owned by root. Git refuses to run there for other users, which blocks checking the version or pulling updates.

**Steps:**
```bash
sudo git config --system --add safe.directory /var/www/moodle
git -C /var/www/moodle log -1 --oneline     # now works
```

---

## 6. After you're done, please tell us

- [ ] Snapshot name
- [ ] Domain chosen (Q1) and whether HTTPS works
- [ ] Email account chosen (Q2) and whether the test mail arrived
- [ ] Which tasks were completed, and any errors seen
- [ ] Who will run the plugin installs (Q5)

Next on our side: finish the 3 clinical exams, then turn on proctoring in every exam once the plugins are installed.
