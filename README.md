# Task Management System

![Laravel](https://img.shields.io/badge/Laravel-10-red)
![PHP](https://img.shields.io/badge/PHP-8-blue)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3-blue)
![License](https://img.shields.io/badge/license-MIT-green)

A web-based **Task Management System** built with **Laravel** and **TailwindCSS**. It allows users to register, log in, and manage tasks efficiently using a clean blue-and-white themed interface.

---

## Features

- User registration and login
- Dashboard with a welcome message
- Task Manager tab to:
  - Create tasks with title and description
  - Edit tasks using a modal
  - Delete tasks
  - Mark tasks as **Pending** or **Completed**
  - Filter tasks by status
  - Pagination for task lists
- Fully responsive **blue-and-white UI**

---

## Screenshots

### Landing Page
(screenshots/<img width="1366" height="684" alt="welcome page" src="https://github.com/user-attachments/assets/966a4730-b26c-43ed-b287-3aa5a6a712af" />
)



### Task Manager
(screenshots/<img width="1366" height="728" alt="Task Manager" src="https://github.com/user-attachments/assets/8291ae10-2355-41e7-8c7e-38241cae629c" />


---

## Technologies Used

- **Laravel** – Backend framework
- **PHP** – Server-side language
- **Blade** – Templating engine
- **Tailwind CSS** – Styling
- **Vite** – Frontend build tool
- **MySQL** – Database

---

## Installation

1. **Clone the repository**
```bash
git clone https://github.com/isumk/Task-Management-REST-API.git
cd task-manager
```
2. **Install PHP dependencies**
```bash
composer install
```
**Install Node dependencies**
note** after this command leave the terminal as is and use new terminal for the other commands
```bash
npm install
````
**Copy environment file**
```bash
cp .env.example .env
````
**Update .env**
```bash
Set your database credentials:

DB_DATABASE=your_database
DB_USERNAME=your_user
DB_PASSWORD=your_password
````
**Generate application key**
```bash
php artisan key:generate
````
**Run database migrations**
```bash
php artisan migrate
````
**Compile frontend assets**
```bash
npm run dev
```
**Start the server**
```bash
php artisan serve
````

then simply click and 
Visit the app at http://127.0.0.1:8000.
---
#**Usage**

1.Register a new user account or log in if you already have one.

2.After logging in, go to the Task Manager tab on the navigation bar.

3.Create a new task: Enter a title and optional description, then click Add Task.

4.Edit a task: Click the Edit button on a task card to open the modal, make changes, and save.

5.Change status: Use the Mark Completed or Mark Pending button to toggle a task's status.

6.Delete a task: Click the Delete button.

7.Filter tasks: Use the dropdown above the task list to view All, Pending, or Completed tasks.

8.Pagination is available if there are many tasks.


--
License

This project is licensed under the MIT License. You are free to use and modify it for educational purposes.

--
Credits

Built with ❤️ using Laravel, PHP, and TailwindCSS

Inspired by modern task management apps
