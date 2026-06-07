# EduSpace - Enhanced Learning Management System

EduSpace adalah platform LMS modern yang dirancang dengan fokus pada UX dan aksesibilitas, menggabungkan fitur Google Classroom dengan peningkatan signifikan untuk pengalaman pengguna.

## Fitur Utama

### 1. The "Zen" Dashboard
- Urgency-First Banner untuk tugas mendesak
- Visual Progress Ring dengan color coding
- Smart Notification Hub (Mandatory vs Informational)
- Upcoming assignments sidebar

### 2. Auto-Vault
- Zero-effort categorization dengan AI
- Universal file preview (PDF, text, zip)
- Organized by course, week, dan topic

### 3. Contextual Micro-Forum
- Reddit-style threaded discussions
- Upvote system (no downvote)
- Embedded di assignment/material

### 4. Collaborative Group Hub
- Task-based progress tracking
- One-click gentle nudge
- Auto-escalation ke dosen
- Shared sandbox untuk files

### 5. Helicopter View Dashboard
- Color-coded status matrix
- Bulk action panel
- One-screen grading dengan AI assistance

## Teknologi

- **Framework**: Laravel 12
- **PHP**: 8.2+
- **Database**: SQLite (dev), MySQL/PostgreSQL (production)
- **Queue**: Database driver
- **Cache**: Database driver
- **Frontend**: Blade, Alpine.js, Tailwind CSS

## Instalasi

### Requirements
- PHP 8.2 atau lebih tinggi
- Composer
- Node.js & NPM

### Setup

```bash
# Clone repository
git clone <repository-url>
cd eduspace

# Install dependencies
composer install
npm install

# Setup environment
copy .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate

# Seed database (optional)
php artisan db:seed

# Build assets
npm run build

# Start development server
php artisan serve

# Start queue worker (terminal terpisah)
php artisan queue:work
```

## Konfigurasi

Edit `.env` untuk menyesuaikan:

```env
# Submission Settings
SUBMISSION_UNDO_PERIOD=10
SUBMISSION_MAX_SIZE=10

# Material Settings
MATERIAL_MAX_SIZE=50
MATERIAL_AI_THRESHOLD=80

# Nudge Settings
NUDGE_MAX_PER_HOUR=5
NUDGE_ESCALATION_THRESHOLD=3

# Plagiarism Detection
PLAGIARISM_CHECK_ENABLED=true
PLAGIARISM_THRESHOLD=80
```

## Arsitektur

### Backend Structure
```
app/
├── Actions/              # Single-purpose actions
├── Contracts/            # Interfaces
├── DataTransferObjects/  # DTOs
├── Enums/               # Type-safe enums
├── Events/              # Domain events
├── Exceptions/          # Custom exceptions
├── Helpers/             # Helper classes
├── Http/
│   ├── Controllers/     # Request handlers
│   ├── Middleware/      # HTTP middleware
│   ├── Requests/        # Form requests
│   └── Resources/       # API resources
├── Jobs/                # Queue jobs
├── Listeners/           # Event listeners
├── Models/              # Eloquent models
├── Observers/           # Model observers
├── Policies/            # Authorization
├── Repositories/        # Data access layer
├── Services/            # Business logic
├── Traits/              # Reusable traits
└── View/
    └── Components/      # Blade components
```

### Security Features
- UUID primary keys
- Policy-based authorization
- Rate limiting
- CSRF protection
- File validation
- SQL injection prevention
- XSS protection

### Performance Optimization
- Strategic caching
- Query optimization dengan scopes
- Eager loading
- Database indexing
- Queue untuk heavy tasks

## API Documentation

### Authentication
Semua endpoint memerlukan autentikasi kecuali login.

### Endpoints

#### Submissions
- `GET /api/submissions/{id}` - Get submission details
- `GET /api/submissions/{id}/undo-status` - Check undo availability

#### Groups
- `GET /api/groups/{id}/progress` - Get group progress
- `GET /api/groups/{id}/escalation/{userId}` - Check escalation status

#### Notifications
- `GET /api/notifications` - List notifications
- `PATCH /api/notifications/{id}/read` - Mark as read
- `POST /api/notifications/read-all` - Mark all as read

## Testing

```bash
# Run tests
php artisan test

# Run specific test
php artisan test --filter SubmissionTest
```

## Scheduled Tasks

Tasks dijadwalkan di `routes/console.php`:

- **Every minute**: Cleanup expired submissions
- **Hourly**: Send deadline reminders

Jalankan scheduler:
```bash
php artisan schedule:work
```

## Contributing

1. Fork repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Create Pull Request

## License

MIT License
