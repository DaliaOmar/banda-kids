# Banda Kids

Professional responsive children clothing e-commerce website with Arabic and English support, product search/filtering, cart, checkout, reviews, and a protected admin area.

## Local setup

1. Copy `.env.example` to `.env` or configure the same variables in Apache/PHP.
2. Create/import the existing `banda_kids` MySQL database. The application does not change the database schema automatically.
3. Set `BANDA_SITE_URL` and the database variables for the target server.
4. Start Apache and MySQL from XAMPP and open `/banda-kids/`.

## Admin

Open `/admin/admin-login.php`. Set `BANDA_ADMIN_USERNAME` and `BANDA_ADMIN_PASSWORD_HASH` in the server environment. Generate the hash with PHP:

```php
<?php echo password_hash('your-new-password', PASSWORD_DEFAULT);
```

Do not commit real passwords, database credentials, or encryption keys. Admin login is disabled until the server environment variables are configured.

## Deployment notes

- Use HTTPS and set `BANDA_COOKIE_SECURE=1`.
- Keep `uploads/` writable by the web server if product images are uploaded through the admin.
- Configure courier delivery prices outside the code because courier fees can change.
- Run the PHP lint and JavaScript checks before publishing.

## Render deployment

The repository includes `Dockerfile`, `render.yaml`, and `health.php` for Render. Create a Render Web Service from this repository and choose the Docker runtime, or use **Blueprint** so Render reads `render.yaml`. Configure the database environment variables with the internal MySQL service hostname and port; do not put credentials in GitHub. Render filesystems are ephemeral by default, so attach persistent storage or use external object storage before enabling product-image uploads in production.
