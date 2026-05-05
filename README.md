# University Management System (KIIT Portal)

A full-stack web application built with PHP and MySQL that serves as a university portal. It includes a modern, responsive frontend for the university and a secure backend administrative panel for managing students and contact submissions.

## 🌟 Features

### Public Facing Website
- **Modern UI/UX**: A clean, responsive design tailored for educational institutions.
- **Dynamic Sections**: Home, About, Academics, Admissions, and Contact pages.
- **Contact Form Integration**: Submissions are securely stored in the database for admin review.

### Admin Panel
- **Secure Login**: Protected portal for administrators.
- **Student Management**: Add, view, edit, and delete student records.
- **Inquiry Management**: View and manage contact form submissions.

### Student Portal
- **Student View**: A dedicated dashboard for students to view their details.

## 💻 Technologies Used

- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Backend**: PHP (Core)
- **Database**: MySQL
- **Server Environment**: XAMPP / Apache

## 🚀 Installation & Setup

Follow these steps to run the project locally on your machine:

1. **Install XAMPP**: Download and install [XAMPP](https://www.apachefriends.org/index.html).
2. **Clone the Repository**:
   Clone this repository into your XAMPP `htdocs` directory (`C:\xampp\htdocs\`).
   ```bash
   git clone https://github.com/Pritam1234678/<YOUR-REPO-NAME>.git
   ```
   *(Alternatively, extract the downloaded ZIP file into the `htdocs` folder).*

3. **Start the Servers**:
   Open the XAMPP Control Panel and start the **Apache** and **MySQL** modules.

4. **Set Up the Database**:
   - Open your browser and go to `http://localhost/phpmyadmin/`.
   - Create a new database named `collez`.
   - Import the provided SQL file (if available) or create the necessary tables for students and contacts based on the PHP models.
   - *Note: Database connection settings are configured in `config.php`.*

5. **Run the Project**:
   Open your web browser and navigate to:
   ```text
   http://localhost/<YOUR-FOLDER-NAME>/
   ```

## 📂 Project Structure

```text
├── index.html          # Main landing page for the university
├── style.css           # Global stylesheet
├── config.php          # Database connection configuration
├── admin.php           # Admin dashboard
├── admin.html          # Admin panel UI wrapper
├── login.html          # Admin login interface
├── student_view.php    # Student portal interface
├── add_student.php     # Logic for adding a student
├── display.php         # Logic for displaying records
└── ...
```

## 🤝 Contributing
Feel free to fork this project, submit pull requests, or send suggestions to improve the codebase or UI!
