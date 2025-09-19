# Internship Portal - Full Stack Application

A complete internship portal with authentication for students, companies, and admin users. Built with Node.js backend and HTML/CSS/JavaScript frontend.

## Features

- **Multi-User Authentication**: Separate login/registration for students, companies, and admin
- **Secure Authentication**: JWT tokens with bcrypt password hashing
- **Database Integration**: MySQL database with automatic table creation
- **Responsive Design**: Bootstrap-based UI
- **Admin Panel**: Admin-only access with specific credentials

## Prerequisites

- Node.js (v14 or higher)
- MySQL database (local or remote)
- npm or yarn package manager

## Installation

1. **Clone or download the project files**

2. **Install dependencies**
   ```bash
   npm install
   ```

3. **Configure database**
   - Edit `config.env` file with your database credentials:
   ```env
   DB_HOST=localhost
   DB_USER=your_username
   DB_PASSWORD=your_password
   DB_NAME=internships
   DB_PORT=3306
   ```

4. **Create database**
   - Create a MySQL database named `internships`
   - The application will automatically create all required tables

5. **Start the server**
   ```bash
   npm start
   ```
   
   For development with auto-restart:
   ```bash
   npm run dev
   ```

## Default Admin Credentials

- **Email**: admin@internship.com
- **Password**: admin123

You can change these in the `config.env` file.

## API Endpoints

### Authentication

#### Student Registration
```
POST /api/auth/student/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "gender": "male"
}
```

#### Student Login
```
POST /api/auth/student/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

#### Company Registration
```
POST /api/auth/company/register
Content-Type: application/json

{
  "name": "John Smith",
  "email": "john@company.com",
  "password": "password123",
  "company_name": "Tech Corp",
  "industry": "Technology",
  "website": "https://techcorp.com"
}
```

#### Company Login
```
POST /api/auth/company/login
Content-Type: application/json

{
  "email": "john@company.com",
  "password": "password123"
}
```

#### Admin Login
```
POST /api/auth/admin/login
Content-Type: application/json

{
  "email": "admin@internship.com",
  "password": "admin123"
}
```

#### Get User Profile
```
GET /api/auth/profile
Authorization: Bearer <jwt_token>
```

## Database Schema

The application automatically creates the following tables:

### Students
- id (Primary Key)
- name
- email (Unique)
- password (Hashed)
- gender
- created_at
- updated_at

### Companies
- id (Primary Key)
- name
- email (Unique)
- password (Hashed)
- company_name
- industry
- website
- created_at
- updated_at

### Internships
- id (Primary Key)
- company_id (Foreign Key)
- title
- description
- requirements
- duration
- stipend
- location
- type (full-time, part-time, remote, hybrid)
- status (active, inactive)
- created_at
- updated_at

### Applications
- id (Primary Key)
- student_id (Foreign Key)
- internship_id (Foreign Key)
- status (pending, accepted, rejected)
- cover_letter
- resume_url
- applied_at
- updated_at

### Notifications
- id (Primary Key)
- user_id
- user_type (student, company, admin)
- title
- message
- is_read
- created_at

## Frontend Pages

- `/` - Homepage
- `/login` - Login page for all user types
- `/signup` - Registration page for students and companies
- `/student` - Student dashboard
- `/company` - Company dashboard
- `/admin` - Admin dashboard

## Security Features

- Password hashing with bcrypt
- JWT token authentication
- Input validation and sanitization
- CORS protection
- Environment variable configuration

## Development

The application uses:
- **Backend**: Node.js, Express.js, MySQL2
- **Authentication**: JWT, bcryptjs
- **Frontend**: HTML, CSS, JavaScript, Bootstrap
- **Database**: MySQL

## Troubleshooting

1. **Database Connection Error**
   - Check your database credentials in `config.env`
   - Ensure MySQL server is running
   - Verify database exists

2. **Port Already in Use**
   - Change PORT in `config.env` or kill the process using the port

3. **Module Not Found**
   - Run `npm install` to install dependencies

## License

MIT License 