# Day 5 — Laravel Blog CRUD Application

A Laravel-based blog management application developed as part of Week 3 of the Cynaris internship.

## Overview

This project demonstrates CRUD (Create, Read, Update, Delete) operations using Laravel, Blade templates, Eloquent ORM, and a database.

## Features

- Create new blog posts.
- View a paginated list of posts.
- View individual post details.
- Edit existing posts.
- Delete posts with confirmation.
- Validate forms using Laravel Form Request classes.
- Display field-specific validation errors using Blade `@error`.
- Prevent duplicate post titles.
- Apply minimum and maximum length rules.
- Protect forms against CSRF attacks using `@csrf`.
- Display success messages after operations.

## Technology Stack

- PHP
- Laravel
- Blade templates
- Eloquent ORM
- Database configured through Laravel's `.env` file
- HTML and CSS
- Composer

## Validation Rules

| Field     | Rules                                                          |
| --------- | -------------------------------------------------------------- |
| Title     | Required, 3–255 characters, unique                             |
| Content   | Required, 10–5000 characters                                   |
| Author ID | Required, must reference an existing user when creating a post |

When updating a post, its existing title is excluded from the uniqueness check.

## Installation and Setup

### Prerequisites

- PHP and required Laravel extensions
- Composer
- A supported database configured for the project

### 1. Install dependencies

```bash
composer install
```

### 2. Configure environment variables

Copy `.env.example` to `.env` and configure the database credentials.

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

If `.env` already exists, do not overwrite your existing configuration.

### 3. Generate the application key

```bash
php artisan key:generate
```

### 4. Run database migrations

```bash
php artisan migrate
```

### 5. Start the development server

```bash
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

## Testing

Run the automated tests with:

```bash
php artisan test
```

## Screenshots

The following screenshots demonstrate the working Laravel Blog CRUD application.

1. **Posts List:** `screenshots/posts-list.png`
2. **Create Post:** `screenshots/create-post.png`
3. **Edit Post:** `screenshots/edit-post.png`
4. **Validation Error:** `screenshots/validation-error.png`
5. **Delete Post:** `screenshots/delete-post.png`

These screenshots demonstrate the CRUD operations and form validation implemented in the application.

## Internship Deliverables

- [x] CRUD routes and controller
- [x] Form Request validation
- [x] Blade validation error display
- [x] Pagination
- [x] CSRF protection
- [x] Application screenshots
- [ ] Pull request link

**Pull Request:** Add the GitHub pull request URL after creating the PR.
