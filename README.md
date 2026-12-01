# CleanTech - Day 13: Laravel Fundamentals

## Overview
A Laravel-based Task Management application demonstrating MVC architecture, routing, controllers, middleware, database migrations, validation and CRUD operations.

## Technologies
- PHP 8.5
- Laravel 13
- Composer
- SQLite
- Blade Templates

## Features
- Display all tasks
- Create new tasks
- Update existing tasks
- Validate task inputs
- Custom request middleware
- SQLite database integration
- Laravel resource routes

## Database
Tasks table fields:
- id
- title
- description
- status
- due_date
- created_at
- updated_at

## Installation

Install dependencies:
composer install

Generate application key:
php artisan key:generate

Run migrations:
php artisan migrate

Start development server:
php artisan serve

Open:
http://127.0.0.1:8000/tasks

## Artisan Commands
- php artisan about
- php artisan route:list
- php artisan make:model Task -mcr
- php artisan make:middleware TaskRequestMiddleware
- php artisan migrate
- php artisan migrate:status
- php artisan db:show
- php artisan optimize:clear

## Validation
Task title is required, status must be pending, in_progress or completed, and due_date must be a valid date when provided.

## Middleware
Custom TaskRequestMiddleware is registered using the task.request alias and attached to Task resource routes.

## Learning Outcomes
Understanding Laravel request flow, MVC conventions, routes, controllers, middleware, configuration, environment variables, Artisan commands and migrations.
