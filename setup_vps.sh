#!/bin/bash
# =============================================================
# setup_vps.sh - Script Setup VPS untuk Coffee Catalog API
# VPS: 43.133.135.80 (Ubuntu 24.04.4 LTS)
# =============================================================
# CARA PAKAI:
#   chmod +x setup_vps.sh
#   sudo ./setup_vps.sh
# =============================================================

set -e  # Berhenti jika ada error

echo "============================================="
echo "  Setup VPS - Coffee Catalog API (CoCa)"
echo "============================================="

# ----- [1] Install LAMP Stack -----
echo ""
echo "[1/6] Menginstall Apache, MySQL, PHP..."
apt update -y
apt install -y apache2 mysql-server php php-mysql php-json libapache2-mod-php unzip git

# ----- [2] Aktifkan mod_rewrite (untuk .htaccess) -----
echo ""
echo "[2/6] Mengaktifkan Apache mod_rewrite..."
a2enmod rewrite
systemctl restart apache2

# ----- [3] Setup MySQL -----
echo ""
echo "[3/6] Membuat database dan user MySQL..."

# Generate password otomatis atau bisa diganti manual
DB_PASS="CoCa@VPS$(date +%Y)"
DB_USER="coca_user"
DB_NAME="coffee_catalog"

mysql -u root <<MYSQL_SCRIPT
CREATE DATABASE IF NOT EXISTS ${DB_NAME}
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';
GRANT ALL PRIVILEGES ON ${DB_NAME}.* TO '${DB_USER}'@'localhost';
FLUSH PRIVILEGES;
MYSQL_SCRIPT

echo "   Database: ${DB_NAME}"
echo "   User    : ${DB_USER}"
echo "   Password: ${DB_PASS}"
echo "   ⚠️  CATAT PASSWORD INI! Akan dimasukkan ke .env"

# ----- [4] Clone / Copy project -----
echo ""
echo "[4/6] Menyiapkan direktori project..."
PROJECT_DIR="/var/www/html/coffee-catalog-api"

if [ -d "$PROJECT_DIR" ]; then
    echo "   Folder sudah ada, skip clone."
else
    # Jika pakai Git:
    # git clone https://github.com/USERNAME/coffee-catalog-api.git $PROJECT_DIR
    mkdir -p $PROJECT_DIR
    echo "   Folder $PROJECT_DIR dibuat. Upload file project ke sini."
fi

# ----- [5] Setup folder logs -----
echo ""
echo "[5/6] Menyiapkan folder logs..."
mkdir -p $PROJECT_DIR/logs
chown -R www-data:www-data $PROJECT_DIR
chmod -R 755 $PROJECT_DIR
chmod 775 $PROJECT_DIR/logs

# ----- [6] Konfigurasi Apache VirtualHost -----
echo ""
echo "[6/6] Membuat konfigurasi Apache VirtualHost..."

cat > /etc/apache2/sites-available/coca-api.conf <<APACHE_CONF
<VirtualHost *:80>
    ServerAdmin admin@coca.local
    DocumentRoot /var/www/html/coffee-catalog-api
    ServerName 43.133.135.80

    <Directory /var/www/html/coffee-catalog-api>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog \${APACHE_LOG_DIR}/coca-error.log
    CustomLog \${APACHE_LOG_DIR}/coca-access.log combined
</VirtualHost>
APACHE_CONF

a2ensite coca-api.conf
a2dissite 000-default.conf
systemctl reload apache2

echo ""
echo "============================================="
echo "  ✅ Setup selesai!"
echo "============================================="
echo ""
echo "LANGKAH SELANJUTNYA:"
echo "1. Upload file project ke: $PROJECT_DIR"
echo "2. Edit file .env:"
echo "   nano $PROJECT_DIR/.env"
echo "   Ganti DB_PASS dengan: ${DB_PASS}"
echo "   Ganti DB_USER dengan: ${DB_USER}"
echo ""
echo "3. Setup database (jalankan SQL):"
echo "   mysql -u root ${DB_NAME} < $PROJECT_DIR/sql/coffee_catalog_final.sql"
echo ""
echo "4. Test API:"
echo "   curl http://43.133.135.80/"
echo "   curl http://43.133.135.80/api/ping.php"
echo ""
echo "5. Hapus file admin setelah setup:"
echo "   rm $PROJECT_DIR/install.php"
echo "   rm $PROJECT_DIR/api/migrate.php"
echo "   rm $PROJECT_DIR/api/seed_terjemahan.php"
echo "============================================="
