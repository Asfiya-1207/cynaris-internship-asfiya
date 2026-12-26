# Portfolio CMS — Full Stack Capstone

## Project Overview

Portfolio CMS is a full-stack web application that allows authenticated users to create, manage, update, view, and delete portfolio projects from a single dashboard.

## Technologies Used

- Backend: PHP and Laravel
- Frontend: HTML, CSS, and Blade Templates
- Database: SQLite
- Authentication: Laravel session-based authentication
- Testing: PHPUnit

## Features

- User registration and login
- Authentication-protected dashboard
- Create, view, edit, and delete portfolio projects
- Project categories and publication status
- Live demo and GitHub repository links
- Form validation and success/error messages
- Responsive user interface
- Pagination for portfolio projects

## Database

The application uses a `users` table and a `posts` table. Portfolio projects belong to their respective users through a user relationship.

## Installation and Setup

1. Install PHP, Composer, and the required Laravel dependencies.
2. Open the project directory in the terminal.
3. Install dependencies:

    composer install

4. Configure the database in the `.env` file.
5. Run database migrations:

    php artisan migrate

6. Start the development server:

    php artisan serve

7. Open http://127.0.0.1:8000 in your browser.

## Testing

Run the complete test suite:

php artisan test

All 12 tests passed with 33 assertions during local verification.

## Deployment

Live deployment is pending until hosting access and requirements are confirmed.
