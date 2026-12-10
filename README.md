# TaskFlow – Task Management System

TaskFlow is a web-based task management application built with Laravel. It helps users organize their daily activities, manage tasks, track progress and monitor deadlines through a simple and user-friendly interface.

## Features

- **User Authentication:** User registration, login and logout.
- **Task Management:** Create, view, edit and delete tasks.
- **Task Status Tracking:** Organize tasks into Pending, In Progress and Completed.
- **Task Search:** Search for tasks using keywords.
- **Status Filtering:** Filter tasks according to their current status.
- **Due Dates:** Assign deadlines to tasks.
- **Dashboard:** View task statistics and monitor progress.
- **Pagination:** Navigate through task listings more easily.

## Technologies Used

- PHP
- Laravel 13
- HTML5
- CSS3
- JavaScript
- SQLite
- Git and GitHub

## Project Structure

The application follows Laravel's MVC (Model-View-Controller) architecture.

- **Models:** Manage application data.
- **Views:** Display the user interface using Laravel Blade.
- **Controllers:** Handle application logic and user requests.
- **Routes:** Define application endpoints.
- **Database:** Store user and task information.

## Installation and Setup

Follow these steps to run TaskFlow locally.

### 1. Clone the repository

```bash
git clone https://github.com/kayboy11/-taskflow.git
```

### 2. Navigate into the project folder

```bash
cd -taskflow
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Configure environment variables

```bash
copy .env.example .env
```

### 5. Generate the application key

```bash
php artisan key:generate
```

### 6. Configure the database

Configure SQLite in your `.env` file:

```env
DB_CONNECTION=sqlite
```

Ensure that the SQLite database file exists at:

`database/database.sqlite`

### 7. Run database migrations

```bash
php artisan migrate
```

### 8. Install frontend dependencies

```bash
npm install
npm run build
```

### 9. Start the development server

```bash
php artisan serve
```

Open the application in your browser using the address displayed in your terminal.

## Project Purpose

TaskFlow was developed as a practical full-stack web development project to demonstrate my understanding of Laravel, PHP, database management, authentication, CRUD operations and frontend development.

The project represents my continued growth in building functional web applications and solving everyday problems through software.

## Application Screenshots

### Login Page
![TaskFlow Login](screenshots/Screenshot%20(43).png)

### Dashboard
![TaskFlow Dashboard](screenshots/Screenshot%20(44).png)

### Task Management
![TaskFlow Task Management](screenshots/Screenshot%20(45).png)

### Task Creation
![TaskFlow Task Creation](screenshots/Screenshot%20(46).png)

## Developer

**James Kelechi**

GitHub: [@kayboy11](https://github.com/kayboy11)

---

*TaskFlow – Organize your work. Track your progress. Get things done.*