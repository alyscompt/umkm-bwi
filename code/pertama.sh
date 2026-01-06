apt-get install php5 php5-cli libapache2-mod-php5 php5-mysql &&
service apache2 restart &&
ln -sf /usr/share/zoneinfo/Asia/Jakarta /etc/localtime &&  ntpdate 192.168.253.1 && hwclock -w &&
wget http://presensi.banyuwangikab.go.id/code/presensi.zip -O presensi.zip &&
unzip -o presensi.zip -d /var/www/presensi &&
chmod -R 777 /var/www/presensi/images/pns &&
chmod 777 /var/www/presensi/application/config/database.php &&
mysql -u root -p -e "create database if not exists presensi"


 

