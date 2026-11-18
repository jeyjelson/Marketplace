# Marketplace

A local buy/sell marketplace in plain PHP + MySQL. Demo app with synthetic data only.

**On Windows? Start with "Windows setup" right below.** On Linux, skip to "Linux setup". Demo logins are at the bottom.

## Windows setup (XAMPP)

Do the steps in order. Every command is a block you can copy and paste. Total time: about 15 minutes.

**Step 1. Install XAMPP.** Download it from <https://www.apachefriends.org>, run the installer, and accept the defaults (it installs to `C:\xampp`).

**Step 2. Install Git.** Download it from <https://git-scm.com/download/win>, run the installer, and accept the defaults.

**Step 3. Download the project.** Open **Git Bash** (search for it in the Start menu), then copy and paste:
```bash
cd /c/
git clone https://github.com/jeyjelson/Marketplace.git
```
A browser window opens asking you to sign in to GitHub. Sign in and approve. The project is now in `C:\Marketplace`.

*No Git? Instead, open the repo on GitHub, click **Code > Download ZIP**, extract it into `C:\`, and rename the folder to `Marketplace`.*

**Step 4. Start MySQL.** Open the **XAMPP Control Panel** and click **Start** next to **MySQL**. Wait until it turns green.

**Step 5. Open the XAMPP Shell.** In the XAMPP Control Panel click **Shell** (right-hand side). A black window opens.

**Step 6. Set up the database.** Copy and paste this whole block into the Shell and press Enter. It goes to the project, creates the database and user, and loads the demo data:
```
cd C:\Marketplace
mysql -u root < schema.sql
mysql -u root -e "CREATE USER IF NOT EXISTS 'market'@'localhost' IDENTIFIED BY 'market'; GRANT ALL ON marketplace.* TO 'market'@'localhost';"
php seed.php
```
When it finishes it prints the demo logins.

**Step 7. Start the app.** In the same Shell window, copy and paste:
```
php -S localhost:8000 -t public
```
If Windows Firewall asks, click **Allow**. Leave this window open while you use the app.

**Step 8. Open it.** Go to <http://localhost:8000> in your browser and log in with a demo account below.

**Next time:** start MySQL (Step 4), open the Shell (Step 5), then paste:
```
cd C:\Marketplace
php -S localhost:8000 -t public
```
Press `Ctrl+C` in the Shell to stop the app.

**Get the latest updates** (in Git Bash):
```bash
cd /c/Marketplace
git pull
```

**Problems?**
- `'php' is not recognized`: you are not in the XAMPP Shell (Step 5).
- `Can't connect to server`: MySQL is not started (Step 4).
- MySQL will not start: something else is using port 3306. Close other MySQL programs and try again.
- Want fresh demo data: run `php seed.php` again in `C:\Marketplace`.
- XAMPP's MySQL `root` user normally has no password. DB settings can be overridden with `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`.

## Linux setup

### Requirements
- PHP 8.1+ with `pdo_mysql` and `mbstring`
- MySQL 8 or MariaDB 10.4+

Ubuntu/Debian: `sudo apt install php-cli php-mysql php-mbstring mysql-server`

### Commands

```bash
# 1. Create the database and tables (drops and recreates `marketplace`)
sudo mysql < schema.sql

# 2. Create the DB user from config.php (market / market)
sudo mysql -e "CREATE USER IF NOT EXISTS 'market'@'localhost' IDENTIFIED BY 'market'; GRANT ALL ON marketplace.* TO 'market'@'localhost';"

# 3. Load demo data (re-run any time to reset)
php seed.php

# 4. Start the app
php -S localhost:8000 -t public
```

Open <http://localhost:8000>. Override DB settings with `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`.

## Demo logins (Linux and Windows)

| Role   | Email              | Password     |
|--------|--------------------|--------------|
| admin  | admin@market.local | Admin123!    |
| seller | sam@market.local   | Password123! |
| seller | priya@market.local | Password123! |
| buyer  | alice@market.local | Password123! |
| buyer  | bob@market.local   | Password123! |
| buyer  | carla@market.local | Password123! |
