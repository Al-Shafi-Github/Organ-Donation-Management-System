# Organ Donation Management System

A PHP and MySQL prototype that lets users submit organ requests, browse open requests by blood group, and keep a personal donation record. I started it in December 2021 as one of my first full-stack projects.

<p align="center">
  <img src="images/image%201.jpg" alt="Illustration from the original project showing a donation center" width="420">
</p>

## Project history

I wrote the original application without AI. The first frontend and authentication pages were committed on [December 9, 2021](https://github.com/Al-Shafi-Github/Organ-Donation-Management-System/commit/3f709ea303d528fdd3ceda50a0119c6f890b7e2d). By [January 20, 2022](https://github.com/Al-Shafi-Github/Organ-Donation-Management-System/commit/ceff482de46286aabb072a5e8b118015faee0592), I had connected the database and built the request, donation, and admin workflows. The 2026 security and compatibility update was AI-assisted.

<details>
<summary>Original project screenshots</summary>

![Original home page](https://github.com/Al-Shafi-Github/Organ-Donation-Management-System/assets/68460013/0862ba26-c16f-462f-824a-1d8564592bf6)

![Original home page, second view](https://github.com/Al-Shafi-Github/Organ-Donation-Management-System/assets/68460013/67f33c41-06b6-4a6b-8351-3bd5d8f4e92c)

![Original login page](https://github.com/Al-Shafi-Github/Organ-Donation-Management-System/assets/68460013/acb53bbd-1ad5-41b1-ae7c-9f2c2baebc60)

</details>

## What you can try

- Register and sign in, submit an organ request, and browse open requests by blood group.
- Apply to fulfill a matching request and keep a separate, private donation history.
- Use the administrator dashboard to review users, requests, applications, and donation records.

Use fictional data. The blood-group filter and application form demonstrate the original project’s workflow. Medical eligibility and real donation coordination require an authorized transplant program.

## Run locally

**Requirements** · PHP 8.4 or newer with MySQLi and mysqlnd, and MySQL 8.0.18 or newer. Use the latest patch release for your PHP version. The interface uses Bootstrap 5.3.9 CSS via jsDelivr.

1. Clone the repository and switch to the branch containing this README.

   ~~~sh
   git clone https://github.com/Al-Shafi-Github/Organ-Donation-Management-System.git
   cd Organ-Donation-Management-System
   ~~~

2. Open the MySQL client as a database administrator from the repository directory. Run the following and save the generated password for the application account.

   ~~~sql
   CREATE DATABASE organdb CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
   USE organdb;
   SOURCE database.sql
   CREATE USER 'organ_app'@'localhost' IDENTIFIED BY RANDOM PASSWORD;
   GRANT SELECT, INSERT, UPDATE, DELETE ON organdb.* TO 'organ_app'@'localhost';
   ~~~

3. Set the environment variables in the shell that will run PHP. In Bash, use the following commands.

   ~~~bash
   export ORGANDONATION_DB_USER=organ_app
   read -rsp "Database password: " ORGANDONATION_DB_PASSWORD
   export ORGANDONATION_DB_PASSWORD
   php -S 127.0.0.1:8080
   ~~~

   In PowerShell 7, use the following commands.

   ~~~powershell
   $env:ORGANDONATION_DB_USER = 'organ_app'
   $env:ORGANDONATION_DB_PASSWORD = Read-Host 'Database password' -MaskInput
   php -S 127.0.0.1:8080
   ~~~

   The optional variables `ORGANDONATION_DB_HOST`, `ORGANDONATION_DB_PORT`, and `ORGANDONATION_DB_NAME` default to `127.0.0.1`, `3306`, and `organdb`.

4. Open [http://127.0.0.1:8080](http://127.0.0.1:8080) and register a demo account. To try the dashboard, grant the role to that account from the MySQL administrator session, then sign in again.

   ~~~sql
   UPDATE registration SET is_admin = TRUE WHERE EMAIL = 'admin@example.test';
   ~~~

## 2026 maintenance update

- Upgraded Bootstrap 3 and 4 to 5.3.9 and removed the old jQuery and Popper scripts.
- Replaced plaintext and hard-coded credentials with password hashes, server-side sessions, and explicit administrator roles.
- Parameterized database queries, escaped rendered data, validated form inputs, and added CSRF checks to account and form actions.
- Restricted donation history to its owner and moved requesters’ contact information to the administrator dashboard. Donation submissions update the request and application together in a transaction.

### Existing databases

The original repository did not ship a SQL schema. [database.sql](database.sql) reconstructs it from the application’s queries for fresh installs. For an existing installation, back it up and compare its columns, lengths, and foreign keys against that file before upgrading. Use InnoDB for the application tables and ensure `registration.EMAIL` has a unique constraint after resolving any duplicates.

Add the new authentication columns and remove the legacy plaintext column before starting the updated application.

~~~sql
ALTER TABLE registration
    ADD COLUMN PASS_WORD_HASH VARCHAR(255) DEFAULT NULL,
    ADD COLUMN is_admin BOOLEAN NOT NULL DEFAULT FALSE,
    DROP COLUMN PASS_WORD;
~~~

Existing accounts need fresh passwords. Set `PASS_WORD_HASH` for each retained account using PHP’s `password_hash($password, PASSWORD_DEFAULT)` with a new password between 12 and 72 bytes. Use the administrator database session to assign admin access explicitly.

## Author and license

Abdullah Al Shafi · [LinkedIn](https://www.linkedin.com/in/abdullah-al-shafi200/) · [Email](mailto:abdullah.shafi1191@gmail.com) · [MIT License](LICENSE)
