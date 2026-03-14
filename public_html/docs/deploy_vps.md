# Deploying Astroyds to a VPS

This document outlines the steps to deploy the Astroyds application to a typical Linux VPS (e.g., Ubuntu, Debian).

**Requirements:**
- A Linux VPS
- SSH access
- A web server (Nginx or Apache)
- PHP 7.4+ or 8.x

## Step 1: Install Dependencies
Connect to your VPS and install required packages:
```bash
sudo apt update
sudo apt install nginx php php-fpm php-sqlite3 sqlite3 git
```

## Step 2: Configure Web Server (Nginx Example)
Create a new server block file for your domain (`astroyds.com`):
```bash
sudo nano /etc/nginx/sites-available/astroyds.com
```

Add the following configuration (replace `/var/www/astroyds` with your actual path):
```nginx
server {
    listen 80;
    server_name astroyds.com www.astroyds.com;

    root /var/www/astroyds/public_html;
    index index.php index.html;

    location / {
        try_files $uri $uri/ =404;
    }

    # Deny access to hidden files like .env
    location ~ /\. {
        deny all;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock; # Adjust PHP version
    }
}
```

Enable the site and restart Nginx:
```bash
sudo ln -s /etc/nginx/sites-available/astroyds.com /etc/nginx/sites-enabled/
sudo systemctl restart nginx
```

## Step 3: Deployment
1. Clone the repository to `/var/www/astroyds`.
2. Ensure the `public_html/data/` directory exists and has correct permissions for the web server to write to the SQLite database or JSON file.
   ```bash
   sudo mkdir -p /var/www/astroyds/public_html/data
   sudo chown -R www-data:www-data /var/www/astroyds/public_html/data
   sudo chmod -R 755 /var/www/astroyds/public_html/data
   ```
3. Copy `.env.example` to `.env` (either in the root or `public_html/`) and configure your environment variables.
4. (Optional) Run `sudo certbot --nginx -d astroyds.com -d www.astroyds.com` to set up SSL/TLS.

## Note on `.htaccess`
This project does **not** use `.htaccess` files, as it's designed to be deployed cleanly via server configuration. If you are using Apache, you will need to configure the `VirtualHost` directive in your main configuration files rather than relying on `.htaccess`.
