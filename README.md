# Discipline Management System Module

A modern, secure, and feature-rich **Discipline Management Module** designed for seamless integration into a university/college **Student ERP** system. This module streamlines the tracking, reporting, and resolution of student disciplinary actions through a collaborative workflow involving students, mentors, department in-charges, advisors, discipline coordinators (DC), and higher authorities.

---

## Key Features

*   **Role-Based Access Workflows**:
    *   **Student**: View personal discipline history, status updates, and remarks.
    *   **Mentor**: Enter remarks/actions taken on assigned mentees, request record unlocks, and download reports.
    *   **Advisor**: Track and review students under advisement.
    *   **Department In-charge (HOD)**: Approve or reject unlock requests for mentors, monitor department-wide records.
    *   **Discipline Coordinator (DC)**: Log incidents, set occurrences, manage locked files, configure session variables, and handle override flags.
    *   **Higher Authority**: Gain macro-level dashboard insights, review suspension files, and track statistics.
*   **Time-Based Security & Lockout**:
    *   Incident remark windows automatically close by the weekly Saturday deadline (`23:59:59` IST).
    *   Automatic locking forces request-unlock workflows to ensure audit trails.
*   **Safe File Upload Handling**:
    *   Robust server-side MIME type verification, file extension filtering (PDF, JPEG, PNG), and size limits (2MB) for supporting evidence.
*   **Dynamic Data Export**:
    *   Generate styled reports in **Excel (Real .xlsx format)**, **PDF (via jsPDF-AutoTable)**, or **CSV** directly from the browser.
*   **Self-Healing Database Scheme**:
    *   Built-in auto-migration checks missing columns (`unlocked_at`, `previous_status`, `feedback`, `rejection_feedback`) and expands enums automatically on the first server load.

---

## Tech Stack

*   **Backend**: PHP (Object-oriented & prepared SQL statements)
*   **Database**: MySQL / MariaDB
*   **Frontend**: Bootstrap 5, Vanilla CSS, jQuery, FontAwesome 6, Bootstrap Icons
*   **Libraries & Plugins**:
    *   [DataTables](https://datatables.net/) (Responsive, server-side paginated tables)
    *   [SweetAlert2](https://sweetalert2.github.io/) (Polished interactive dialogs)
    *   [SheetJS (XLSX)](https://sheetjs.com/) (Excel generation)
    *   [jsPDF & AutoTable](https://github.com/simonbengtsson/jsPDF-AutoTable) (PDF generation)

---

## Installation & Local Setup

### Prerequisites
*   [XAMPP](https://www.apachefriends.org/) (with PHP 8.0+ and MySQL)

### Step-by-Step Guide
1.  **Clone the Repository**:
    ```bash
    git clone https://github.com/ARUNAGIRINATHAN-K/Discipline-Management-System.git
    ```
2.  **Move to Webroot**:
    Move the cloned folder into your XAMPP server's document root (usually `C:\xampp\htdocs\`). Ensure the directory is named `Discipline-Management-System`.
3.  **Database Configuration**:
    *   Open your XAMPP Control Panel and start **Apache** and **MySQL**.
    *   Go to `http://localhost/phpmyadmin/` and create a new database named `student_discipline_db`.
    *   Import the provided database dump file: `student_discipline_db.sql`.
4.  **Verify DB Credentials**:
    Open `db-connection.php` and verify connection details:
    ```php
    $db_server = "localhost";
    $db_user = "root";
    $db_password = "";
    $db_name = "student_discipline_db";
    ```
5.  **Access the Module**:
    Open your web browser and navigate to:
    ```
    http://localhost/Discipline-Management-System/
    ```

---

## Repository Structure

*   `db-connection.php`: Database connector with built-in schema migration support.
*   `DC_discipline_api.php`: Central REST API handling all AJAX operations securely.
*   `sidebar.php` & `topbar.php`: Dynamic navigation blocks displaying session-specific options.
*   `mentor_module.php`: Mentor dashboard for action-taking on incidents.
*   `department_module.php`: Department in-charge dashboard for unlock approvals.
*   `DC_module.php` / `admin-page.php`: Administration and discipline coordination setup pages.
*   `student_discipline_db.sql`: Database schema configuration.

---

## Security Implementations

*   **Parametrized SQL Queries**: Mitigates SQL Injection (SQLi) risks.
*   **Input Sanitization**: Rejects unauthorized file format injections or path traversal payloads.
*   **Session Guard Architecture**: Built to consume secure ERP authorization tokens.

---
*Default Branch: `master`*
