# SkillNest — V3

Online course catalogue: MySQL database + PHP site (PDO, sessions , oop), run with Docker Compose.

## Project structure
```
SkillNest-V3/
├── docker-compose.yml # web (8080) + MySQL (3307)
├── Dockerfile         # PHP 8.4 + Apache + pdo_mysql
├── index.php          # Home Page
├── register.php       # SingUp Page
├── login.php          # SingIn Page
├── enroll.php         # Enroll a course
├── my-course.php      # Own Courses
├── logout.php         # SignOut Page
├── db/
│   ├── schema.sql     # Tables 
│   ├── queries.sql    # Queries
│   ├── seed.sql       # Seeds / Demo Data
│   └── errors.sql     # SQL Tests 
├── docs/
│   ├── diagramme-classes.png # Classes Plan
│   ├── structure-projet.png  # Project Structure
│   └── notions-poo.md        # OOP Keywords
├── src/ 
│   ├── admin/
│   │   ├── course-form.php
│   │   └── courses.php
│   ├── classes/
│   |   ├── admin.php
│   │   ├── category.php
│   │   ├── database.php
│   │   ├── enrollment.php
│   │   ├── learner.php
│   │   └── user.php
│   ├── includes/
│   │   ├── bootstrap.php
│   │   ├── footer.php
│   │   └── header.php    
│   ├── repositories/
│   │   ├── category_repository.php
│   │   ├── course_repository.php
│   │   ├── enrollment_repository.php
│   │   └── user_repository.php
└── └── style/
        └── style.css

