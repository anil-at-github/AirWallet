# PHP Backend Deployment Guide

## Quick Start

The PHP backend is ready to deploy alongside or as a replacement for the Python backend.

## Prerequisites

- PHP 7.4+ with PDO, curl, and JSON extensions
- Apache with mod_rewrite or Nginx
- MySQL database (same as Python backend uses)

## Deployment Steps

### Option 1: Apache Deployment

1. **Upload Files**
   ```bash
   scp -r backend_php/ user@your-server:/var/www/html/
   ```

2. **Set Permissions**
   ```bash
   chmod 755 /var/www/html/backend_php
   chmod 666 /var/www/html/backend_php/server.log
   ```

3. **Configure Virtual Host** (if using separate domain)
   ```apache
   <VirtualHost *:80>
       ServerName api.airwallet.com
       DocumentRoot /var/www/html/backend_php
       
       <Directory /var/www/html/backend_php>
           AllowOverride All
           Require all granted
       </Directory>
       
       ErrorLog ${APACHE_LOG_DIR}/airwallet_error.log
       CustomLog ${APACHE_LOG_DIR}/airwallet_access.log combined
   </VirtualHost>
   ```

4. **Enable mod_rewrite** (if not already)
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

### Option 2: Nginx Deployment

1. **Upload Files**
   ```bash
   scp -r backend_php/ user@your-server:/var/www/airwallet-api/
   ```

2. **Configure Nginx**
   ```nginx
   server {
       listen 80;
       server_name api.airwallet.com;
       root /var/www/airwallet-api/backend_php;
       index index.php;
       
       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }
       
       location ~ \.php$ {
           fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
           fastcgi_index index.php;
           include fastcgi_params;
           fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
       }
       
       location ~ /\. {
           deny all;
       }
   }
   ```

3. **Reload Nginx**
   ```bash
   sudo systemctl reload nginx
   ```

### Option 3: PHP Built-in Server (Development)

For testing locally or on simple hosting:

```bash
cd backend_php
php -S 0.0.0.0:8182
```

The server will be available at `http://localhost:8182`

## Configuration

### Update Database Credentials

Edit `config.php`:
```php
const DB_HOST = 'your-db-host';
const DB_NAME = 'your-db-name';
const DB_USER = 'your-db-user';
const DB_PASS = 'your-db-password';
```

### Configure API Keys

Edit `config.php`:
```php
const AERODATABOX_API_KEY = 'your-api-key';
const OPENAI_API_KEY = 'your-openai-key';
```

## Testing

### Test Database Connection

```bash
curl http://your-server:8182/users/
```

### Test User Creation

```bash
curl -X POST http://your-server:8182/users/ \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","name":"Test User"}'
```

### Test Flight Creation

```bash
curl -X POST http://your-server:8182/flights/ \
  -H "Content-Type: application/json" \
  -d '{
    "user_id": 1,
    "added_by": 1,
    "flight_iata": "EK123",
    "flight_number": "123",
    "airline": "Emirates",
    "departure_airport": "DXB",
    "arrival_airport": "LHR",
    "departure_time": "2024-06-01T10:00:00Z",
    "arrival_time": "2024-06-01T14:00:00Z"
  }'
```

## iOS App Integration

Update the iOS app to use the PHP backend URL:

1. Open `AirWallet/Managers/NetworkService.swift`
2. Update base URL:
   ```swift
   private let baseURL = "http://your-server:8182"
   ```

## Monitoring

### Check Logs

```bash
tail -f backend_php/server.log
```

### Monitor Performance

```bash
# Apache logs
tail -f /var/log/apache2/airwallet_access.log

# Nginx logs
tail -f /var/log/nginx/airwallet_api.log
```

## Security Considerations

1. **Production Setup**
   - Change admin credentials in `config.php`
   - Use HTTPS
   - Restrict CORS origins
   - Enable firewall rules

2. **API Keys**
   - Store sensitive keys in environment variables
   - Use `.env` file for local development
   - Never commit `.env` to version control

3. **Database**
   - Use strong passwords
   - Limit database user permissions
   - Enable SSL for database connections

## Troubleshooting

### 404 Errors
- Ensure mod_rewrite is enabled (Apache)
- Check `.htaccess` file exists
- Verify file permissions (755 for directories, 644 for files)

### Database Connection Failures
- Verify database credentials
- Check MySQL server is running
- Test network connectivity to database server

### CORS Issues
- Add your domain to CORS_ORIGINS in `config.php`
- Check server response headers

### Performance Issues
- Enable PHP OPcache
- Use connection pooling
- Implement caching for frequently accessed data

## Migration from Python Backend

1. The PHP backend uses the same database
2. No data migration needed
3. Just update iOS app URL to point to PHP backend
4. Both backends can run simultaneously if needed

## Rollback Plan

If issues occur, simply switch iOS app URL back to Python backend:

```swift
private let baseURL = "http://original-python-backend:8182"
```

## Support

For issues or questions:
- Check logs in `server.log`
- Review error messages in responses
- Test individual endpoints with curl
- Verify database connectivity

