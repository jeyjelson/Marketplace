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

1. Install [XAMPP](https://www.apachefriends.org) (PHP + MySQL) and [Git for Windows](https://git-scm.com/download/win).
2. Clone the repo in Git Bash, or download the ZIP from GitHub and extract it:
   ```bash
   git clone https://github.com/jeyjelson/Marketplace.git
   ```
3. Open the XAMPP Control Panel and start **MySQL**.
4. Open the **XAMPP Shell**, `cd` to the project folder, and run:
   ```bash
   mysql -u root < schema.sql
   mysql -u root -e "CREATE USER IF NOT EXISTS 'market'@'localhost' IDENTIFIED BY 'market'; GRANT ALL ON marketplace.* TO 'market'@'localhost';"
   php seed.php
   ```
5. Start the app and open <http://localhost:8000>:
   ```bash
   php -S localhost:8000 -t public
   ```

Notes: XAMPP's MySQL `root` user usually has no password. DB settings can be overridden with
`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`.

## Demo logins (Linux and Windows)

| Role   | Email              | Password     |
|--------|--------------------|--------------|
| admin  | admin@market.local | Admin123!    |
| seller | sam@market.local   | Password123! |
| seller | priya@market.local | Password123! |
| buyer  | alice@market.local | Password123! |
| buyer  | bob@market.local   | Password123! |
| buyer  | carla@market.local | Password123! |
