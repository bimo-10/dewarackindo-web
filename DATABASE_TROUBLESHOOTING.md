# Database Deployment Troubleshooting

## Problem: SQLite Database File Not Found

If you're seeing the error:

```
ERROR: Database file at path [/var/www/html/database/database.sqlite] does not exist
```

## Quick Solutions

### Option 1: Use the Custom Artisan Command

```bash
php artisan db:setup
```

This command will:

-   Create the SQLite database file if it doesn't exist
-   Run all migrations
-   Seed the database with initial data
-   Clear caches

### Option 2: Manual Setup

```bash
# Create database directory
mkdir -p database

# Create SQLite database file
touch database/database.sqlite

# Set proper permissions (Linux/Unix)
chmod 664 database/database.sqlite
chown www-data:www-data database/database.sqlite

# Run migrations
php artisan migrate --force

# Seed database
php artisan db:seed --force
```

### Option 3: Use Deployment Script

Make the deployment script executable and run it:

```bash
chmod +x deploy.sh
./deploy.sh
```

## Docker Deployment

If using Docker, the `docker-init.sh` script should handle database setup automatically. If you need to run it manually:

```bash
# Inside the container
docker exec -it your_container_name /usr/local/bin/docker-init.sh
```

Or rebuild the container:

```bash
docker-compose down
docker-compose up --build
```

## Environment Configuration

Ensure your `.env` file has the correct database configuration:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

For containerized deployments, use:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/var/www/html/database/database.sqlite
```

## Verification Steps

1. **Check if database file exists:**

    ```bash
    ls -la database/database.sqlite
    ```

2. **Test database connection:**

    ```bash
    php artisan tinker
    > DB::connection()->getPdo();
    ```

3. **Check database tables:**

    ```bash
    php artisan tinker
    > Schema::hasTable('products');
    ```

4. **Verify data exists:**
    ```bash
    php artisan tinker
    > App\Models\Product::count();
    ```

## Common Issues

### Permission Denied

```bash
# Fix file permissions
chmod 664 database/database.sqlite
chown www-data:www-data database/database.sqlite

# Fix directory permissions
chmod 755 database/
```

### Container Startup Issues

If the container fails to start:

1. Check logs:

    ```bash
    docker logs your_container_name
    ```

2. Run initialization manually:
    ```bash
    docker exec -it your_container_name bash
    /usr/local/bin/docker-init.sh
    ```

### Migration Failures

If migrations fail:

1. Reset database:

    ```bash
    php artisan migrate:fresh --force
    ```

2. Or use the setup command with force:
    ```bash
    php artisan db:setup --force
    ```

## Production Recommendations

For production environments, consider:

1. **Use MySQL/PostgreSQL** instead of SQLite for better performance and concurrent access
2. **Regular backups** of your SQLite database
3. **Volume mounting** for persistent data in containers
4. **Health checks** to ensure database is accessible

## Monitoring

Add these health checks to your deployment:

```bash
# Check database file exists
test -f database/database.sqlite

# Check database is readable
php artisan tinker --execute="DB::connection()->getPdo();"

# Check essential tables exist
php artisan tinker --execute="Schema::hasTable('products');"
```
