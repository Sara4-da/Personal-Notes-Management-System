# My Notes System

### Project Documentation & User Guide

## 1. Project Overview

My Notes System is a web-based application designed to help users create, organize, manage, and store their personal notes.

The system provides a simple and user-friendly interface that allows users to perform basic note management operations.

### Main Features

- Create new notes.
- View all saved notes.
- Edit existing notes.
- Delete notes.
- Search notes by title.
- Filter notes by category.
- Display notes in organized cards.

---

## 2. Technologies Used

The project was developed using the following technologies:

### 2.1 HTML5

HTML is used to build the structure of the web pages.

It defines the elements displayed to the user, such as:

- Forms.
- Text fields.
- Buttons.
- Navigation links.
- Text areas.
- Dropdown lists.

### 2.2 CSS3

CSS is used to design and style the application.

It controls:

- Colors and backgrounds.
- Fonts and text sizes.
- Page layout.
- Sidebar navigation.
- Note cards.
- Buttons and forms.
- Responsive design for different screen sizes.

### 2.3 PHP

PHP 

It handles:

- Receiving form data.
- Validating user input.
- Processing CRUD operations.
- Executing SQL queries.
- Communicating with the database.
- Displaying dynamic content.

### 2.4 MySQL

The database stores the notes and their information.

### 2.5 PDO (PHP Data Objects)

PDO is used to establish a connection between PHP and MySQL.

It allows the application to execute SQL queries using prepared statements and parameter binding.

### 2.6 WAMP&#x20;

WAMP provides the local development environment.

It is used to run:

- Apache Web Server.
- PHP.
- MySQL Database Server.

### 2.7 Visual Studio Code

Visual Studio Code is used to write, edit, and manage the project's source code.

### 2.8 phpMyAdmin

phpMyAdmin is used to manage the MySQL database through a web interface.

It allows us to create databases, create tables, insert records, and view stored data.

---

## 3. Project Structure

The project is organized into separate files and folders.

```text
MyNotesSystem/
│
├── index1.php
├── add.php
├── saveNote.php
├── update.php
├── delete.php
│
├── config/
│   └── datab.php
│
├── assets/
│   └── css.css
│
├── database/
│   └── noteApp.sql
│
└── README.md
```

### Description of Each File

| File                 | Responsibility                                                             |
| -------------------- | -------------------------------------------------------------------------- |
| index1.php           | Main dashboard, displays notes, search, category filtering, and edit form. |
| add.php              | Displays the form for creating a new note.                                 |
| saveNote.php         | Receives and saves new note information into the database.                 |
| update.php           | Updates an existing note.                                                  |
| delete.php           | Deletes a selected note.                                                   |
| config/datab.php     | Establishes the database connection using PDO.                             |
| assets/css.css       | Contains the application's styles and layout.                              |
| database/noteApp.sql | Database export used to recreate the database.                             |
| README.md            | Project documentation and setup instructions.                              |

---

## 4. Database Design

### Database Name

`noteApp`

### Table Name

`note`

### Table Columns

| Column   | Description                        |
| -------- | ---------------------------------- |
| id       | Unique identifier for each note.   |
| title    | The title of the note.             |
| content  | The note's content.                |
| category | The category assigned to the note. |

### Available Categories

- University
- Personal
- Work
- Exams

The database stores the notes and allows PHP to retrieve, insert, update, and delete records.

---

## 5. How the Application Works

The application follows a simple client-server architecture.

### Application Workflow

1. The user opens the application through a web browser.
2. Apache receives the request and processes the PHP file.
3. PHP communicates with the MySQL database using PDO.
4. MySQL returns the requested data.
5. PHP processes the results and generates dynamic HTML.
6. The browser displays the resulting page to the user.

### How the Files Are Connected

**Database Connection**

`config/datab.php` establishes the connection to the MySQL database.

Other PHP files include this connection using:

```php
require_once __DIR__ . "/config/datab.php";
```

**Create Operation**

1. The user opens `add.php`.
2. The user enters the note title, category, and content.
3. The form sends the information to `saveNote.php` using POST.
4. PHP validates the submitted information.
5. PDO executes an INSERT query.
6. The user is redirected to `index1.php`.

**Read Operation**

1. The user opens `index1.php`.
2. PHP retrieves notes from the database using SELECT.
3. The results are stored in an array.
4. PHP displays each note using a loop.
5. Notes appear as individual cards.

**Update Operation**

1. The user clicks the Edit button.
2. The note ID is sent through GET.
3. `index1.php` retrieves the selected note.
4. The existing information appears in the edit form.
5. The user changes the information.
6. The form sends the updated data to `update.php` using POST.
7. PHP executes an UPDATE query.
8. The user returns to the dashboard.

**Delete Operation**

1. The user clicks Delete.
2. The selected note ID is sent to `delete.php` using POST.
3. PHP validates the ID.
4. PDO executes a DELETE query.
5. The user returns to the dashboard.

---

## 6. CRUD Operations

The application implements the four basic database operations:

| Operation | SQL Command | PHP File     |
| --------- | ----------- | ------------ |
| Create    | INSERT      | saveNote.php |
| Read      | SELECT      | index1.php   |
| Update    | UPDATE      | update.php   |
| Delete    | DELETE      | delete.php   |

### Additional Features

**Search**

The user can search for notes by title using the SQL LIKE operator.

**Category Filtering**

The user can select a category to display only notes belonging to that category.

**Combined Search and Filtering**

The application supports searching by title while filtering by category.

---

## 7. How to Install and Run the Project

### Requirements

- Windows operating system.
- WAMP or XAMPP.
- PHP.
- MySQL.
- A modern web browser.

### Step 1: Install and Start WAMP or XAMPP

1. Install WAMP or XAMPP.
2. Open the control panel.
3. Start Apache.
4. Start MySQL.

Both services must be running.

### Step 2: Copy the Project

For WAMP, copy the project folder into:

`C:\wamp64\www\`

### Step 3: Create the Database

1. Open your browser.
2. Visit:

`http://localhost/phpmyadmin`

3. Create a database named:

`noteApp`

4. Select the database.
5. Open the Import tab.
6. Select `noteApp.sql`.
7. Import the database.

### Step 4: Configure the Database Connection

Open:

`config/datab.php`

Check the connection settings:

```php
$host = "localhost";
$dbname = "noteApp";
$username = "root";
$password = "";
```

Make sure these settings match your local MySQL configuration.

### Step 5: Run the Application

Open your browser and visit:

For WAMP :

`http://localhost/MyNotesSystem/index1.php`

If the project folder is named `notes`, use:

`http://localhost/notes/index1.php`

The main dashboard should now appear.

---

## 8. User Interface and Navigation

### Dashboard (index1.php)

The dashboard is the main page of the application.

It includes:

- Sidebar navigation.
- Dashboard heading.
- Add Note button.
- Search field.
- Category navigation.
- Notes displayed in cards.
- Edit and Delete buttons.

### Add Note Page (add.php)

This page allows users to create a new note.

It contains:

- Note Title field.
- Category selection.
- Note Content field.
- Save Note button.
- Back to Dashboard link.

### Edit Note Section

The edit form appears on the dashboard when the user selects Edit.

It displays the existing note information and allows the user to update it.

### Search and Category Navigation

Users can search for notes by title or select a category from the sidebar.

The application retrieves and displays matching notes.

---

## 9. Application Design

The application uses a simple and organized interface.

### Main Colors

| Color      | Hex Code | Usage                |
| ---------- | -------- | -------------------- |
| Blue       | #354F96  | Sidebar and headings |
| Light Blue | #5B91F0  | Main background      |
| White      | #FDFDFE  | Cards and forms      |
| Lime       | #E0F354  | Main buttons         |
| Dark Gray  | #202B3C  | Text                 |

### Layout

The interface uses:

- Flexbox for the main page layout.
- CSS Grid for displaying note cards.
- Media Queries for responsive layouts.
- Reusable CSS classes for consistent styling.

---

## 10. Security and Data Validation

The application uses several techniques to improve data handling:

- Prepared statements through PDO.
- Input validation before database operations.
- `trim()` to remove unnecessary whitespace.
- `filter_var()` to validate note IDs.
- `htmlspecialchars()` to safely display user-provided text.
- POST requests for creating, updating, and deleting records.

---

## 11. Conclusion

My Notes System demonstrates the integration of HTML, CSS, PHP, and MySQL to develop a dynamic web application.

The project implements the fundamental CRUD operations and provides additional features such as searching and category filtering.

The application is organized into separate files to make the code easier to understand, maintain, and extend in the future.

**Project Name:** My Notes System

**Project Type:** Web Application

**Database:** MySQL

**Backend Language:** PHP

**Frontend:** HTML5 and CSS3
