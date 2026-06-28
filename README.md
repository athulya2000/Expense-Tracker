# Expense Tracker

A Laravel-based Expense Tracker application that helps users manage daily expenses, categorize spending, and generate expense reports.

---

## Features

### User Management

* User Registration
* User Login
* User Logout
* Profile Management
* Form Validation
* Authentication using Laravel Breeze

---

### Expense Management

Users can:

* Add Expenses
* Edit Expenses
* Delete Expenses
* View Expense List
* Filter Expenses by:

  * Category
  * Date Range

Expense Fields:

* Amount
* Description
* Category
* Expense Date

---

### Categories

Predefined Categories:

* Food
* Transportation
* Entertainment
* Shopping
* Healthcare
* Education
* Bills & Utilities
* Travel
* Others

Categories are seeded using Laravel Seeder.

---

### Dashboard

Dashboard provides:

* Total Expenses This Month
* Total Expenses This Week
* Average Daily Expense
* Recent Expenses
* Top Spending Categories
* Monthly Expense Trend

---

### Reporting

Reports include:

#### 1. Total Expenses Per Category For A Specific Month

Displays category-wise spending for the selected month and year.

#### 2. Average Daily Expenses For A Specific Month

Calculates:

Average Daily Expense = Monthly Total / Number of Days in Month

#### 3. Total Expenses Per Category For Current User

Displays overall spending grouped by category for the logged-in user.

#### Additional Filters

* Month
* Year
* Category

---

### Email Functionality

Laravel Mail is configured using Ethereal Email.

Supported Features:

* Email Verification
* Password Reset Email
* SMTP Configuration Ready

For testing purposes, Ethereal Email credentials can be configured in the `.env` file.

---

## Technology Stack

### Backend

* PHP 8.2
* Laravel 12

### Frontend

* Blade Templates
* Custom CSS
* Laravel Vite

### Database

* MySQL

### Authentication

* Laravel Breeze
---

## Database Schema

### Categories Table

| Column     | Type      |
| ---------- | --------- |
| id         | bigint    |
| name       | string    |
| created_at | timestamp |
| updated_at | timestamp |

### Expenses Table

| Column       | Type          |
| ------------ | ------------- |
| id           | bigint        |
| user_id      | foreign key   |
| category_id  | foreign key   |
| amount       | decimal(10,2) |
| description  | text          |
| expense_date | date          |
| created_at   | timestamp     |
| updated_at   | timestamp     |

---

## Installation

### Clone Repository


git clone <repository-url>
cd expense-tracker


### Install Dependencies


composer install
npm install

### Create Environment File


cp .env.example .env


### Generate Application Key

php artisan key:generate

### Configure Database

Update `.env`


DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=expense_tracker
DB_USERNAME=root
DB_PASSWORD=

### Run Migrations


php artisan migrate


### Seed Categories


php artisan db:seed

or


php artisan db:seed --class=CategorySeeder


### Build Assets

npm run dev

### Start Application


php artisan serve

Application URL:


http://127.0.0.1:8000


---

## Test User

Create a new account using the Register page.

---

## Code Optimization

The following optimizations were implemented:

### Eager Loading

Used:

Expense::with('category')
to avoid N+1 query problems.

### Database Aggregation

Used:
SUM(amount)

for reporting instead of calculating totals in PHP.

### User-Level Data Protection

All expense operations are restricted to the authenticated user:


where('user_id', Auth::id())


### Request Validation

Separate Form Request classes used:

* StoreExpenseRequest
* UpdateExpenseRequest

This keeps controllers clean and maintainable.

---

## Additional Improvements

* Responsive Custom UI
* Soft Green Modern Theme
* Dashboard Analytics
* Expense Filtering
* Category-based Reporting
* Pagination
* Validation Error Handling
* Success Messages

## Author

Athulya V

Laravel Developer




