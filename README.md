# Innovision – Laravel Corporate Website CMS

Innovision is a dynamic corporate website built using Laravel and MySQL.  
The system includes an admin dashboard that allows administrators to manage website content such as banners, sections, services, and media without modifying the source code.

This project demonstrates backend development concepts such as authentication, database-driven content management, form validation, and secure route handling using Laravel middleware.

---

## Features

- Dynamic corporate website built with Laravel
- Admin dashboard for managing website content
- Banner and media management from admin panel
- Server-side form validation
- SMTP email integration for contact forms
- Search and filtering functionality in the admin panel
- Role-based access control using Laravel middleware
- Database-driven dynamic page rendering
- Modular backend architecture following MVC pattern

---

## Tech Stack

Backend
- PHP
- Laravel

Database
- MySQL

Frontend
- HTML
- CSS
- JavaScript

Tools
- Git
- Composer

---

## Project Structure

app/  
Contains the core application logic such as controllers, models, and middleware.

config/  
Configuration files for the Laravel framework.

database/  
Database migrations and seeders used to define the database structure.

public/  
Publicly accessible assets and the main entry point of the application.

resources/  
Blade templates, frontend views, and assets.

routes/  
Defines web routes and API endpoints.

storage/  
Application logs, cache files, and compiled views.

tests/  
Automated tests for the application.

---

## Installation

Clone the repository

git clone https://github.com/Nikhilll1800/Innovision.git

Navigate to the project directory

cd Innovision

Install dependencies

composer install

Create environment file

copy .env.example .env

Generate application key

php artisan key:generate

Configure database credentials in the `.env` file and run migrations

php artisan migrate

Start the development server

php artisan serve

---

## Security Note

Sensitive files such as `.env`, user uploads, and large media assets are excluded from the repository using `.gitignore`.

---

## Author

Nikhil Soni  
Backend Developer