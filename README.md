# Competition Scoring System

A comprehensive Laravel-based competition scoring system with real-time ranking, multi-role access control, and detailed scoring breakdown.

## Features

### 🏆 Competition Management
- Create and manage multiple competitions
- Set competition schedules and status
- Participant registration and management
- Judge assignment and criteria setup

### 👥 Multi-Role System
- **Admin**: Full system access and configuration
- **Panitia**: Operational control during competitions
- **Juri**: Scoring interface for assigned criteria
- **Public**: Real-time ranking viewing (no login required)

### 📊 Advanced Scoring System
- Weighted criteria scoring
- Multiple judges per competition
- Penalty system for rule violations
- Real-time score calculation and ranking

### 📱 Responsive Design
- Mobile-friendly interface
- Real-time updates
- Professional dashboard layouts
- Touch-optimized scoring interface

## Technology Stack

- **Framework**: Laravel 11
- **Database**: MySQL/PostgreSQL
- **Frontend**: Tailwind CSS + Blade
- **Authentication**: Laravel's built-in auth system
- **Real-time**: Auto-refresh for live competitions

## Installation

### Prerequisites
- PHP 8.2+
- Composer
- MySQL/PostgreSQL
- Node.js (for frontend assets)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd competition-scoring-system
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=competition_scoring
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Run migrations and seeders**
   ```bash
   php artisan migrate
   php artisan db:seed --class=RoleUserSeeder
   ```

6. **Compile assets**
   ```bash
   npm run build
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```

## Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@competition.com | password |
| Panitia | panitia@competition.com | password |
| Juri 1 | juri1@competition.com | password |
| Juri 2 | juri2@competition.com | password |
| Juri 3 | juri3@competition.com | password |

## System Workflow

### 1. Admin Setup
1. Login as Admin
2. Create competition
3. Add judges and assign fields
4. Create scoring criteria with weights
5. Register participants

### 2. Competition Day (Panitia)
1. Activate competition
2. Set current participant
3. Monitor scoring progress
4. Apply penalties if needed
5. Approve judge comments

### 3. Scoring Process (Juri)
1. Login as assigned judge
2. View active participant
3. Score based on assigned criteria
4. Add comments if needed
5. Submit scores

### 4. Public Viewing
1. Visit homepage
2. Select competition
3. View real-time rankings
4. Click for detailed scoring breakdown

## Database Schema

### Core Tables
- `users` - User accounts with role assignments
- `roles` - System roles (admin, panitia, juri)
- `competitions` - Competition information
- `participants` - Participant registration
- `judges` - Judge assignments to competitions
- `criteria` - Scoring criteria with weights
- `scores` - Individual judge scores
- `penalties` - Penalty records
- `judge_comments` - Judge comments with approval

## Scoring Formula

```
Weighted Score = (Raw Score / Max Score) × Weight (%)
Judge Total = Σ Weighted Score (all criteria for that judge)
Total Score = Σ Judge Total (all judges)
Final Score = Total Score - Total Penalty
```

## API Endpoints

### Public Routes
- `GET /` - Competition listing
- `GET /ranking/{competition}` - Competition ranking
- `GET /participant/{participant}/detail` - Participant details

### Admin Routes (Protected)
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/competitions` - Competition management
- `GET /admin/participants` - Participant management
- `GET /admin/judges` - Judge management
- `GET /admin/criteria` - Criteria management

### Panitia Routes (Protected)
- `GET /panitia/dashboard` - Panitia dashboard
- `GET /panitia/active-participant` - Active participant control
- `GET /panitia/penalties` - Penalty management
- `GET /panitia/comments/pending` - Comment approval

### Jury Routes (Protected)
- `GET /jury/dashboard` - Jury dashboard
- `GET /jury/scoring` - Scoring interface
- `POST /jury/scoring` - Submit scores

## Security Features

- Role-based access control
- Input validation and sanitization
- CSRF protection
- SQL injection prevention
- XSS protection
- Secure password hashing

## Performance Optimizations

- Efficient database queries with eager loading
- Optimized scoring calculations
- Real-time updates without page reload
- Caching for static data
- Database indexing for fast lookups

## Testing

Run the test suite:
```bash
php artisan test
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is licensed under the MIT License.

## Support

For support and questions:
- Create an issue in the repository
- Contact the development team
- Check the documentation

---

**Note**: This is a comprehensive competition scoring system designed for transparency, accuracy, and real-time updates. All scoring calculations are performed server-side to ensure data integrity.