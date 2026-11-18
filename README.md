# Marketplace

A local buy/sell marketplace in plain PHP + MySQL. Demo app with synthetic data only.

## Requirements
- PHP 8.1+ with `pdo_mysql` and `mbstring`
- MySQL 8 or MariaDB 10.4+

Ubuntu/Debian: `sudo apt install php-cli php-mysql php-mbstring mysql-server`

## Setup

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

## Windows setup (XAMPP)

Follow these steps in order. It takes about 15 minutes.

### 1. Install the tools
- **XAMPP** (gives you PHP and MySQL): <https://www.apachefriends.org>. Use the default install location, `C:\xampp`. You only need the **MySQL** and **PHP** parts; Apache is not used.
- **Git for Windows**: <https://git-scm.com/download/win>. Accept the defaults.

### 2. Get the code
The repo is private, so you must be added as a collaborator and accept the invite email from GitHub first.

**Option A: with Git.** Open **Git Bash** and run:
```bash
cd ~/Documents
git clone https://github.com/jeyjelson/Marketplace.git
```
Sign in to GitHub in the browser window that pops up. The project is now in `Documents\Marketplace`.

**Option B: ZIP, no Git needed.** On the GitHub repo page click **Code > Download ZIP**, then right-click the ZIP and **Extract All**. The folder is called `Marketplace-main`.

### 3. Start MySQL
Open the **XAMPP Control Panel** and click **Start** next to **MySQL**. Wait until the name turns green.

### 4. Create the database and demo data
In the XAMPP Control Panel click **Shell**. Go to the project folder (adjust the path to where you put it):
```
cd C:\Users\YOUR_NAME\Documents\Marketplace
```
Then run these three commands one at a time:
```
mysql -u root < schema.sql
mysql -u root -e "CREATE USER IF NOT EXISTS 'market'@'localhost' IDENTIFIED BY 'market'; GRANT ALL ON marketplace.* TO 'market'@'localhost';"
php seed.php
```
The last command prints the demo logins when it finishes.

### 5. Run the app
In the same Shell window:
```
php -S localhost:8000 -t public
```
Open <http://localhost:8000> in your browser and log in with a demo account below. If Windows Firewall asks, click **Allow**. Keep the Shell window open while you use the app; press `Ctrl+C` to stop it.

Next time, just start MySQL in XAMPP, open the Shell, `cd` to the folder and run the `php -S` command again.

### Troubleshooting
- **`'php' is not recognized`**: you are not in the XAMPP Shell. Open it from the XAMPP Control Panel.
- **`Can't connect to server on 'localhost'`**: MySQL is not running. Start it in the XAMPP Control Panel.
- **MySQL won't start (port 3306 in use)**: another MySQL is running. Stop it, or stop its Windows service.
- **`Access denied for user 'root'`**: XAMPP's root user normally has no password. If you set one, use `mysql -u root -p`.
- **Reset the demo data**: run `php seed.php` again (or step 4 from the top to rebuild the database).
- **Different DB settings**: override with the environment variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`.

## Demo logins (Linux and Windows)

| Role   | Email              | Password     |
|--------|--------------------|--------------|
| admin  | admin@market.local | Admin123!    |
| seller | sam@market.local   | Password123! |
| seller | priya@market.local | Password123! |
| buyer  | alice@market.local | Password123! |
| buyer  | bob@market.local   | Password123! |
| buyer  | carla@market.local | Password123! |
