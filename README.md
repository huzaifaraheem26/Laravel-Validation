#  Laravel Validation System

A modern Laravel web application demonstrating secure form validation, file upload handling, and event broadcasting using clean MVC architecture.

---

##  About the Project  and idea
Laravel Validation System is built to simulate a real-world user registration system where user input is validated, files are securely uploaded, and events are triggered after successful actions.  

This project follows Laravel best practices and helps understand how modern applications handle user data securely and efficiently.

---

##  Project Objective  

- Laravel Form Handling  
- Server-side Validation (Form Request)  
- File & Image Upload System  
- Event & Broadcasting System  
- Database Integration using MySQL  
- Clean and Responsive UI  

---

##  Validation Rules  

###  Name  
- Required  
- Minimum: 5 characters  
- Maximum: 50 characters  

###  Email  
- Required  
- Must be valid format  
- Must be unique  

###  Age  
- Required  
- Must be integer  
- Range: 18 – 100  

---

##  File Upload System  

###  Profile Photo  
- Required  
- Formats: JPG, JPEG, PNG, WebP  
- Max Size: 2MB  

---

##  Storage Configuration  

Files are stored in:
storage/app/public/photos

Run:
php artisan storage:link

---

##  Events & Broadcasting  

event(new UserRegistered($user));

Channels:
- Public  
- Private  
- Presence  

---

##  Database Structure  

Database: validation_app  

Table: users  

- id  
- name  
- email  
- age  
- profile_photo  
- created_at  
- updated_at  

---

##  Project Structure  

app/  
├── Http/  
│   ├── Controllers/UserController.php  
│   └── Requests/UserRequest.php  
├── Events/UserRegistered.php  
├── Models/User.php  

resources/views/  
├── layouts/app.blade.php  
└── users/  

---

##  Technologies  

- Laravel 13  
- PHP 8.3  
- MySQL  
- Bootstrap 5  

---

##  Installation  

git clone https://github.com/huzaifaraheem26/Laravel-Validation.git  
cd laravel-validation-system  
composer install  
cp .env.example .env  
php artisan key:generate  
php artisan migrate  
php artisan storage:link  
php artisan serve  

---

##  Links  

Data Validation Demo : https://drive.google.com/file/d/1yKhOu8uFqK9lagImoyNtl5LQkfOBp9CO/view?usp=sharing

GitHub Repo: https://github.com/huzaifaraheem26/Laravel-Validation.git   

File Upload Validation Demo : https://drive.google.com/file/d/1r6AfQ5jKctv9ZRA2RUHjLHu2IIt2oF4Y/view?usp=sharing

---

##  License  

MIT License
