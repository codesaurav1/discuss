# Discuss Project

## Overview
The Discuss Project is a web application that allows users to ask questions, sign up, and log in to engage in discussions. It provides a platform for users to share knowledge and seek help on various topics.

## Project Structure
```
discuss-project
├── client
│   ├── commonFiles.php
│   ├── header.php
│   ├── signup.php
│   ├── login.php
│   ├── ask.php
│   ├── question-details.php
│   └── questions.php
├── server
│   └── config.php
├── index.php
└── README.md
```

## Features
- User registration and login functionality
- Ability to ask questions and view question details
- Listing of questions with filtering options

## Setup Instructions
1. Clone the repository:
   ```
   git clone <repository-url>
   ```
2. Navigate to the project directory:
   ```
   cd discuss-project
   ```
3. Set up the server environment (e.g., XAMPP, WAMP).
4. Configure the database connection in `server/config.php`.
5. Access the application via your web browser at `http://localhost/discuss-project/index.php`.

## Usage
- To sign up, navigate to `index.php?signup`.
- To log in, go to `index.php?login`.
- To ask a question, visit `index.php?ask`.
- To view question details, use `index.php?q-id=<question-id>`.
- To see the list of questions, go to `index.php?latest` or `index.php?search=<search-term>`.