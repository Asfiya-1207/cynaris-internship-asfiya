# Laravel Blog Post CRUD Application

## Week 3 — Day 5 |&#x20;

## 📌 Project Overview

This project is a Laravel-based blog post management application that implements CRUD (Create, Read, Update, and Delete) functionality.

The application allows users to create blog posts, view the list of published posts, access individual post details, edit existing posts, and delete posts. Laravel Form Request validation is used to ensure that submitted data follows the required validation rules.

## 🛠️ Technologies Used

- **PHP** — Server-side programming language
- **Laravel** — PHP web application framework
- **Blade Templates** — Dynamic server-rendered views
- **Eloquent ORM** — Database interaction and record management
- **HTML5 and CSS3** — Page structure and styling
- **Composer** — PHP dependency management
- **Visual Studio Code** — Development environment
- **Git and GitHub** — Version control and collaboration

## ✨ Features Implemented

### 1. CRUD Operations

- **Create:** Add new blog posts using a form.
- **Read:** Display the list of blog posts and individual post details.
- **Update:** Edit existing blog posts.
- **Delete:** Remove blog posts with a confirmation prompt.

### 2. Controller Implementation

Implemented controller methods to handle post creation, listing, viewing, editing, updating, and deletion.

### 3. Form Request Validation

Created dedicated Laravel Form Request classes:

- `StorePostRequest` — Validates data when creating a post.
- `UpdatePostRequest` — Validates data when updating a post.

Validation includes required fields, minimum and maximum character limits, and unique post titles.

### 4. Validation Error Handling

Used Blade's `@error` directive to display field-specific validation error messages, helping users identify and correct invalid input.

### 5. Pagination

Implemented Laravel Eloquent's `paginate()` method to display blog posts across multiple pages instead of loading all records at once.

### 6. CSRF Protection

Used Laravel's CSRF protection for forms to help prevent cross-site request forgery attacks.

### 7. User Interface

Created and updated Blade views for:

- Blog post listing
- Create post form
- Edit post form
- Individual post details

Delete confirmation prompts were also added to help prevent accidental deletion.

### 8. Database Integration

Integrated the application with the database to persist blog posts and support CRUD operations according to the database schema and validation rules.

## 📂 Project Structure

The following is a representative Laravel project structure. Actual filenames and locations may vary depending on the implementation.

```text
laravel-crud-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── PostController.php
│   │   └── Requests/
│   │       ├── StorePostRequest.php
│   │       └── UpdatePostRequest.php
│   └── Models/
│       └── Post.php
├── database/
│   └── migrations/
├── resources/
│   └── views/
│       └── posts/
├── routes/
│   └── web.php
├── .env.example
├── composer.json
└── README.md
```

## ⚙️ Installation and Setup

### Prerequisites

- PHP
- Composer
- A database supported by the application's Laravel configuration
- Visual Studio Code or another code editor

### 1. Install Dependencies

Open a terminal in the Laravel project directory and run:

```bash
composer install
```

### 2. Configure Environment Variables

Create the local environment configuration file if it does not already exist:

```bash
cp .env.example .env
```

On Windows, you can also copy `.env.example` to `.env` using File Explorer.

Configure the database connection and credentials in `.env` according to your local environment.

### 3. Generate the Application Key

```bash
php artisan key:generate
```

### 4. Run Database Migrations

```bash
php artisan migrate
```

Ensure the configured database exists and the connection details are correct before running migrations.

### 5. Start the Development Server

```bash
php artisan serve
```

Open the local URL displayed in the terminal, usually `http://127.0.0.1:8000`.

## 🧪 Testing and Verification

The following functionality was tested during development:

- Creating a new blog post.
- Viewing the list of posts.
- Opening individual post details.
- Editing and updating existing posts.
- Deleting posts with confirmation.
- Validating required fields and character limits.
- Checking unique post title validation.
- Displaying validation errors in Blade templates.
- Verifying pagination.
- Checking database persistence and CRUD behaviour.

&#x20;📸 Screenshots

Add screenshots of the completed application to document the implemented functionality.

Suggested screenshots:

1. Blog post listing page
2. Create post form
3. Edit post form
4. Validation error messages
5. Delete confirmation prompt

Update the screenshot references to match the files included in your repository.

## 📅 Internship Deliverables

- Implemented Laravel blog post CRUD functionality.
- Configured controller methods and Form Request validation.
- Implemented Blade validation error messages and pagination.
- Added CSRF protection and delete confirmation prompts.
- Integrated and tested database operations.
- Prepared project documentation.
- Prepared Git changes for the Day 5 task and Pull Request submission.

## 🎯 Learning Outcomes

- Understanding Laravel's MVC architecture.
- Implementing CRUD operations using Laravel controllers and Eloquent ORM.
- Validating form data using dedicated Form Request classes.
- Displaying server-side validation errors using Blade directives.
- Implementing pagination and CSRF protection.
- Managing PHP dependencies with Composer.
- Using Git and GitHub for version control and code submission.



## Day 6 — CI/CD with GitHub Actions and Docker

### Project Overview
A Laravel CRUD application for managing posts, containerized with Docker and automated using GitHub Actions for continuous integration and delivery.

### Technologies Used
- **Backend:** PHP 8.4, Laravel 13
- **Frontend:** Blade templates, CSS, JavaScript, Vite
- **Database:** SQLite
- **Containerization:** Docker
- **CI/CD:** GitHub Actions
- **Container Registry:** Docker Hub
- **Deployment Platform:** Render

### Features
- Create, view, edit, and delete posts.
- Validate post input.
- Manage post authors and comments.
- Use Laravel migrations to manage database structure.
- Package the application in a Docker image.
- Automatically run tests and build frontend assets through GitHub Actions.
- Publish Docker images to Docker Hub after successful pipeline execution.
- Deploy the containerized application to Render.

### CI/CD Pipeline
The GitHub Actions workflow (`.github/workflows/day6-ci-cd.yml`) automates the following steps:

1. Check out the repository.
2. Set up PHP and Node.js.
3. Install PHP and frontend dependencies.
4. Build frontend assets using Vite.
5. Run Laravel automated tests.
6. Build the Docker image.
7. Publish the image to Docker Hub when the tests pass.

The pipeline completed successfully.

### Docker Hub
- **Repository:** `asfiyathareem12/day6-crud-app`
- **Tags:** `latest` and commit SHA
- **Purpose:** Store versioned Docker images for deployment.

### Deployment
- **Platform:** Render
- **Live application:** https://day6-crud-app-latest.onrender.com/posts
- **Status:** Deployed; the live posts page is accessible.

### Testing and Verification
- Laravel tests executed successfully in the CI/CD workflow.
- Frontend production build completed in the workflow.
- Docker image published successfully to Docker Hub.
- Render service reports a Live status.
- The live application should be checked for post creation and author assignment.

### Notes and Limitations
- The application uses SQLite. Data persistence depends on the hosting storage configuration and may not survive container replacement if stored only in ephemeral storage.
- The application uses an author user ID to associate posts with users. The database used by Render is separate from the local development database.
- Environment secrets, including `APP_KEY` and Docker Hub credentials, should be configured securely and never committed to the repository.

### Conclusion
This task demonstrates containerization of a Laravel application with Docker, automated testing and frontend builds using GitHub Actions, publishing versioned Docker images to Docker Hub, and deploying the application to Render.