# School CMS Website

This project is a web-based Content Management System for a school. It is built using Native PHP and follows the Model-View-Controller architecture. The application serves a public frontpage for visitors and an administrative dashboard for content management.

## Features

The application is divided into two main parts.

The first part is the public frontpage. Visitors can view the casual school website which displays information directly from the database.

The second part is the admin dashboard. Administrators can access this area by adding ?page=admin to the URL. Inside the dashboard, administrators can perform Create, Read, Update, and Delete operations on various sections of the website. The manageble sections include School Stats, Profile, News, Gallery, and Extracurricular activities.

## Tech Stack

The system uses Native PHP for the backend logic and routing through the MVC pattern. The database is powered by MySQL. The frontend uses standard HTML and CSS.

## Installation Guide

Follow these steps to set up the project locally.

1. Move the project folder into your local server root directory such as htdocs for XAMPP.
2. Start the Apache and MySQL services on your local server environment.
3. Open PHPMyAdmin and create a new database for the school project.
4. Import the provided SQL database file into the newly created database.
5. Open the configuration file located in the project directory and update the database credentials to match your local setup.
6. Open a web browser and navigate to the project folder URL to view the frontpage.
7. Append ?page=admin to the URL to access the administrative dashboard.

## Project Structure

The application uses an MVC structure to separate logic from presentation. The Models handle database interactions and data manipulation. The Views display the HTML interfaces for both the public site and the admin dashboard. The Controllers manage the user requests, fetch data from the models, and pass it to the appropriate views.
