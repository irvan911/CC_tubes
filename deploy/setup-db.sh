#!/usr/bin/env bash
# Jalankan di EC2 padang-db:  sudo DB_PASS='<DB_PASSWORD>' bash deploy/setup-db.sh
set -euo pipefail

[[ $EUID -eq 0 ]] || { echo "Jalankan dengan sudo."; exit 1; }
: "${DB_PASS:?Isi DB_PASS}"
[[ "$DB_PASS" =~ ^[A-Za-z0-9]+$ ]] || { echo "DB_PASS hanya boleh huruf dan angka."; exit 1; }

export DEBIAN_FRONTEND=noninteractive
apt-get update
apt-get install -y mysql-server

PRIVATE_IP=$(hostname -I | awk '{print $1}')

# Terima koneksi dari web server; akses dibatasi oleh sg-padang-db
cat > /etc/mysql/mysql.conf.d/zz-padang.cnf <<EOF
[mysqld]
bind-address = 0.0.0.0
EOF

systemctl enable mysql
systemctl restart mysql

mysql <<SQL
CREATE DATABASE IF NOT EXISTS rm_padang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'padang'@'%' IDENTIFIED BY '${DB_PASS}';
ALTER USER 'padang'@'%' IDENTIFIED BY '${DB_PASS}';
GRANT ALL PRIVILEGES ON rm_padang.* TO 'padang'@'%';
FLUSH PRIVILEGES;
SQL

echo
echo "Database siap. Catat nilai ini untuk web server:"
echo "DB_HOST=${PRIVATE_IP}"
