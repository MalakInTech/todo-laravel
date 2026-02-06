# MyTodoApp - Laravel To-Do List

MyTodoApp is a simple and user-friendly **To-Do List application** built with **Laravel**, **Bootstrap**, and **Laravel Breeze** for authentication.  
It helps users organize their tasks efficiently with a clean and responsive interface.

---

## 🌟 Features

- **User Authentication**  
  - Register a new account  
  - Log in / Log out  
  - Password reset functionality

- **Task Management (CRUD)**  
  - Add new tasks  
  - Mark tasks as completed    
  - Delete tasks  

- **Responsive Design**  
  - Built with Bootstrap 5  
  - Works well on desktop, tablet, and mobile

- **User-Specific Tasks**  
  - Each user can see and manage only their own tasks

---

## 🛠️ Technology Stack

- **Backend:** Laravel 12, PHP 8.2  
- **Frontend:** HTML, Bootstrap 5  
- **Database:** MySQL  
- **Authentication:** Laravel Breeze  
- **Version Control:** Git & GitHub  

---

## 📂 Project Structure

todo-app/
├── app/ # Laravel application logic
├── resources/ # Views (Blade templates)
│ └── views/
│ ├── dashboard.blade.php
│ └── welcome.blade.php
├── routes/ # Application routes
├── database/ # Migrations and seeders
├── public/ # Public assets
├── README.md # Project documentation
├── composer.json
└── package.json 


---

## 🚀 Installation

1. Clone the repository:

```bash
git clone https://github.com/MalakInTech/todo-app.git
cd todo-app 
```

2. Install PHP dependencies:

```bash
composer install
```

3. Install Node dependencies and compile assets:

```bash
npm install
npm run dev
```

4. Copy .env.example to .env and set your database credentials:

```bash
cp .env.example .env
```

5. Generate application key:

```bash
php artisan key:generate
```

6. Run database migrations:

```bash
php artisan migrate
```

7. Start the development server:

```bash
php artisan serve
```

8. Open your browser and go to: http://127.0.0.1:8000



## 📸 Screenshots
![Landing Page](screenshots/LandingPage.png)
![Register Page](screenshots/RegisterPage.png)
![Login Page](screenshots/LoginPage.png)
![Dashboard Without Tasks](screenshots/DashboardNoTask.png)
![Dashboard With Tasks](screenshots/DashboardWithTask.png)


## 💡 Notes

- The landing page is fully styled with Bootstrap and includes Login and Register buttons.

- After logging in, users are redirected to their dashboard, where they can manage their tasks.

- Each task is linked only to the authenticated user to ensure privacy.


## 📧 Contact

  For any questions or feedback, you can reach me at:

   - Email: [el.malak.etu@gmail.com](mailto:el.malak.etu@gmail.com)
   - GitHub: [https://github.com/MalakInTech](https://github.com/MalakInTech)




