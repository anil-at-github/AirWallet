# AirWallet PHP Backend

PHP backend API for the AirWallet iOS app, providing a complete alternative to the Python backend.

## Features

- **MySQL Database**: Complete integration with existing MySQL database
- **RESTful API**: All endpoints from the original Python backend
- **External Services**: 
  - AeroDataBox for flight status
  - Open-Meteo for weather forecasts
  - OpenAI ChatGPT for hotel details
- **Admin Panel**: User management and monitoring
- **CORS Support**: Ready for mobile app integration

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- PDO MySQL extension
- cURL extension
- Apache or Nginx web server

## Installation

1. Copy the `backend_php` folder to your web server
2. Configure your web server to point to the `backend_php` directory
3. Update database credentials in `config.php` if needed
4. Ensure the server can write to `server.log`

## Configuration

Edit `config.php` to set:

- Database credentials
- API keys for external services
- Server host and port
- Admin credentials

### Database Configuration

The backend uses the same MySQL database as the Python version:

```php
const DB_HOST = '82.180.143.52';
const DB_NAME = 'u422404707_flightinfo';
const DB_USER = 'u422404707_flightusr';
const DB_PASS = 'F%nZw#7u2OQ5';
```

### API Keys

Configure external service API keys in `config.php`:

```php
const AERODATABOX_API_KEY = 'your_key_here';
const OPENAI_API_KEY = 'your_key_here';
```

## API Endpoints

### User Management
- `POST /users/` - Create user
- `GET /users/{id}` - Get user
- `PUT /users/{id}` - Update user

### Flights
- `POST /flights/` - Create flight
- `GET /flights/{id}` - Get flight
- `GET /users/{user_id}/flights` - Get user's flights
- `PUT /flights/{id}` - Update flight
- `DELETE /flights/{id}` - Delete flight

### Hotels
- `POST /hotels/` - Create hotel booking
- `GET /hotels/{id}` - Get hotel
- `GET /users/{user_id}/hotels` - Get user's hotels
- `PUT /hotels/{id}` - Update hotel
- `DELETE /hotels/{id}` - Delete hotel

### Travel Companions
- `POST /companions/` - Create companion
- `GET /companions/{id}` - Get companion
- `PUT /companions/{id}` - Update companion
- `DELETE /companions/{id}` - Delete companion

### Loyalty Programs
- `POST /loyalty-programs/` - Create loyalty program
- `GET /loyalty-programs/{id}` - Get loyalty program
- `PUT /loyalty-programs/{id}` - Update loyalty program
- `DELETE /loyalty-programs/{id}` - Delete loyalty program

### Other Services
- `POST /services/` - Create other service
- `GET /services/{id}` - Get service
- `PUT /services/{id}` - Update service
- `DELETE /services/{id}` - Delete service

### Search
- `GET /airports/search?query={query}` - Search airports
- `GET /airlines/search?query={query}` - Search airlines
- `GET /weather/forecast?city={city}&country_code={code}&days={days}` - Get weather

### Sync
- `POST /sync` - Sync all user data

### Admin
- `POST /admin/login` - Admin login
- `POST /admin/logout` - Admin logout
- `GET /admin/users/all` - Get all users (admin only)
- `GET /admin/flights/all` - Get all flights (admin only)
- `GET /admin/hotels/all` - Get all hotels (admin only)

## Usage

### Starting the Server

For Apache:
- Ensure mod_rewrite is enabled
- Point DocumentRoot to backend_php directory

For PHP built-in server (development):
```bash
php -S localhost:8182 -t backend_php
```

### Testing

Test the API using curl:

```bash
curl http://localhost:8182/users/

# Create a user
curl -X POST http://localhost:8182/users/ \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","name":"Test User"}'
```

## Database Schema

The backend uses the same database schema as the Python version:

- `users` - User accounts
- `flights` - Flight bookings
- `hotels` - Hotel bookings
- `travel_companions` - Travel companions
- `loyalty_programs` - Loyalty programs
- `documents` - Documents
- `achievements` - User achievements
- `other_services` - Other services
- `airports` - Airport data
- `airlines` - Airline data
- `weather_forecasts` - Weather cache
- `hotel_data` - Hotel details cache

## Error Handling

The API returns standardized error responses:

```json
{
  "success": false,
  "error": true,
  "error_code": "ERROR_CODE",
  "message": "Error message",
  "timestamp": "2024-01-01T00:00:00Z"
}
```

## Logging

All requests and errors are logged to `server.log`:

```
[2024-01-01 12:00:00] [INFO] Created user: 123
[2024-01-01 12:00:01] [ERROR] Database connection failed
```

## CORS Configuration

The backend supports CORS for mobile app integration. Configure allowed origins in `config.php`:

```php
const CORS_ORIGINS = ['*'];
const CORS_METHODS = ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'];
const CORS_HEADERS = ['Content-Type', 'Authorization'];
```

## Security

- Admin authentication using session tokens
- SQL injection protection via prepared statements
- Input validation on all endpoints
- Error logging without exposing sensitive data
- .htaccess protection for sensitive files

## Comparison with Python Backend

The PHP backend maintains 100% feature parity with the Python backend:

✅ All API endpoints
✅ Database schema compatibility
✅ External service integrations
✅ Admin panel functionality
✅ Error handling and logging
✅ CORS support
✅ Same response format

## Troubleshooting

### Database Connection Failed
- Check database credentials in `config.php`
- Verify MySQL server is accessible
- Check firewall settings

### API Returns 404
- Ensure mod_rewrite is enabled (Apache)
- Check .htaccess file is present
- Verify file permissions

### External Service Errors
- Verify API keys in `config.php`
- Check network connectivity
- Review rate limits

## License

Same as parent project.

