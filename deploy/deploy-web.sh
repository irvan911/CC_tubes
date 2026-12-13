#!/usr/bin/env bash
# Jalankan di EC2 web server (Ubuntu 24.04).
# Wajib : REPO_URL, DB_HOST, DB_PASS
# Web 1 : RUN_MIGRATE=1
# Web 2 : APP_KEY='<APP_KEY dari web 1>'
# Opsi  : ADMIN_PASSWORD, APP_URL
set -euo pipefail

if [[ $EUID -ne 0 ]]; then
  exec sudo --preserve-env=REPO_URL,DB_HOST,DB_PASS,APP_KEY,RUN_MIGRATE,ADMIN_PASSWORD,APP_URL bash "$0" "$@"
fi

: "${REPO_URL:?Isi REPO_URL}" "${DB_HOST:?Isi DB_HOST}" "${DB_PASS:?Isi DB_PASS}"
RUN_MIGRATE="${RUN_MIGRATE:-0}"
APP_KEY="${APP_KEY:-}"
APP_DIR=/var/www/rm-padang
OWNER="${SUDO_USER:-root}"

# Jika dijalankan ulang, pakai nilai lama dari .env
old() { [[ -f $APP_DIR/.env ]] && sed -n "s/^$1=//p" $APP_DIR/.env | head -1 || true; }
[[ -n "$APP_KEY" ]] || APP_KEY=$(old APP_KEY)
ADMIN_PASSWORD="${ADMIN_PASSWORD:-$(old ADMIN_PASSWORD)}"
ADMIN_PASSWORD="${ADMIN_PASSWORD:-admin123}"
APP_URL="${APP_URL:-http://localhost}"

if [[ -z "$APP_KEY" && "$RUN_MIGRATE" != "1" ]]; then
  echo "APP_KEY kosong. Di web server 2, isi APP_KEY yang sama dengan web server 1."; exit 1
fi

echo "== Swap (cadangan memori untuk composer) =="
if [[ ! -f /swapfile ]]; then
  fallocate -l 1G /swapfile && chmod 600 /swapfile && mkswap /swapfile
  if swapon /swapfile; then echo '/swapfile none swap sw 0 0' >> /etc/fstab; fi
fi

echo "== Install paket =="
export DEBIAN_FRONTEND=noninteractive
apt-get update
apt-get install -y nginx php8.3-fpm php8.3-cli php8.3-mysql php8.3-mbstring \
  php8.3-xml php8.3-curl php8.3-zip git unzip curl openssl composer mysql-client

echo "== Ambil kode =="
mkdir -p /var/www
if [[ -d $APP_DIR/.git ]]; then
  git -c safe.directory=$APP_DIR -C $APP_DIR pull
else
  git clone "$REPO_URL" $APP_DIR
fi
cd $APP_DIR
[[ -f artisan ]] || { echo "File artisan tidak ada. Root repo harus folder rm-padang."; exit 1; }
grep -q trustProxies bootstrap/app.php || echo "PERINGATAN: trustProxies belum ada di bootstrap/app.php"

echo "== Tulis .env =="
[[ -n "$APP_KEY" ]] || APP_KEY="base64:$(openssl rand -base64 32)"
cat > .env <<EOF
APP_NAME="RM Padang Minang Rasa"
APP_ENV=production
APP_KEY=${APP_KEY}
APP_DEBUG=false
APP_URL=${APP_URL}
APP_LOCALE=id

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=${DB_HOST}
DB_PORT=3306
DB_DATABASE=rm_padang
DB_USERNAME=padang
DB_PASSWORD=${DB_PASS}

SESSION_DRIVER=database
SESSION_LIFETIME=120
CACHE_STORE=database
QUEUE_CONNECTION=database

ADMIN_PASSWORD=${ADMIN_PASSWORD}
EOF

echo "== Composer install =="
mkdir -p storage/framework/{cache/data,sessions,views} storage/logs bootstrap/cache
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader --no-interaction

echo "== Izin file =="
git config core.fileMode false
chown -R "$OWNER":www-data $APP_DIR
chmod -R ug+rwX storage bootstrap/cache
find storage bootstrap/cache -type d -exec chmod g+s {} +
chmod 640 .env

echo "== Cek koneksi database =="
H="$DB_HOST" P="$DB_PASS" php -r 'new PDO("mysql:host=".getenv("H").";port=3306;dbname=rm_padang","padang",getenv("P"));' \
  || { echo "GAGAL konek ke database. Cek sg-padang-db, DB_HOST, dan DB_PASS."; exit 1; }

if [[ "$RUN_MIGRATE" == "1" ]]; then
  echo "== Migrasi dan seed =="
  sudo -u www-data php artisan migrate --seed --force
fi

echo "== Nginx =="
cat > /etc/nginx/sites-available/rm-padang <<'EOF'
server {
    listen 80 default_server;
    server_name _;
    root /var/www/rm-padang/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~ /\.(?!well-known).* { deny all; }
}
EOF
ln -sf /etc/nginx/sites-available/rm-padang /etc/nginx/sites-enabled/rm-padang
rm -f /etc/nginx/sites-enabled/default
nginx -t
systemctl enable php8.3-fpm nginx
systemctl restart php8.3-fpm nginx

echo
echo "== Tes /health =="
curl -s http://localhost/health; echo
echo
echo "APP_KEY (untuk web server 2, JANGAN masukkan ke laporan):"
echo "$APP_KEY"
