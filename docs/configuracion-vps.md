# Configuración VPS - Punina Care

## PHP output_buffering (fix "Cannot modify header information")

### Local (php artisan serve)
php -d output_buffering=4096 artisan serve

### VPS (Nginx + PHP-FPM)
sudo cp /etc/php/8.4/fpm/php.ini /etc/php/8.4/fpm/php.ini.bak
sudo sed -i 's/^output_buffering = .*/output_buffering = 4096/' /etc/php/8.4/fpm/php.ini
sudo systemctl restart php8.4-fpm

### Verificar (desde web, no CLI)
echo "<?php echo ini_get('output_buffering');" | sudo tee public/_check_ob.php
curl -s https://centromedicopuninacare.tech/_check_ob.php
sudo rm public/_check_ob.php

Nota: `php -i` en CLI siempre muestra 0 (comportamiento normal de PHP-CLI).
