# Portfolio CMS — Capstone Presentation Notes

## 1. Project Overview

Portfolio CMS is a full-stack web application that allows users to create, manage, and showcase their projects through a personal portfolio dashboard.

## 2. Problem Statement

Students and developers need a simple way to organise their projects, descriptions, publication status, live demo links, and source code links in one place.

## 3. Proposed Solution

The application provides user registration and login, a personalised project dashboard, and complete project management functionality.

## 4. Technology Stack

- Backend: PHP and Laravel
- Frontend: HTML, CSS, JavaScript, and Blade templates
- Database: SQLite
- Authentication: Laravel session-based authentication
- API: Laravel REST API with Sanctum authentication
- Testing: PHPUnit / Laravel testing tools

## 5. Main Features

- User registration, login, and logout
- Protected portfolio dashboard
- Create, view, edit, and delete projects
- Project categories and descriptions
- Draft and published status
- Optional live demo and GitHub repository links
- Responsive interface
- REST API for project operations
- Automated feature tests

## 6. Database Design

- Users: stores account information.
- Posts: stores portfolio project details and belongs to a user.
- Comments: supports the existing post-comment relationship.

Each portfolio project belongs to its owner. User-scoped dashboard queries help keep project management restricted to the authenticated user.

## 7. Testing

The complete Laravel test suite passed:

- Total tests: 12
- Assertions: 33
- Result: All tests passed

## 8. Demonstration Plan

1. Register a new account.
2. Log in to the application.
3. Create a portfolio project.
4. View the project details.
5. Edit the project.
6. Delete the project.
7. Explain the database relationships and REST API.
8. Show the automated test results.

## 9. Deployment

Deployment is pending confirmation of the hosting requirements. Add the verified live URL here after deployment.

Live Demo: Pending

## 10. Future Enhancements

- Project thumbnail uploads
- Public portfolio pages
- Search and category filters
- Pagination and sorting improvements
- Analytics for published projects
- Role-based administration

## 11. Conclusion

Portfolio CMS demonstrates full-stack web development through authentication, database relationships, CRUD operations, REST API integration, responsive UI design, and automated testing.
