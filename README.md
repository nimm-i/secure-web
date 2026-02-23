# Secure Web Application (Azure VM)

Security-focused web application deployed on an Azure Virtual Machine implementing authentication, encryption, role-based access control, API integration, and comprehensive access logging.

## Demo Video

[https://youtu.be/Krno66EP8rs](https://youtu.be/Krno66EP8rs)

## Features

### Authentication & Account Security
- Secure user registration and login system
- Passwords hashed with randomised salt
- SQL injection–resistant form handling
- Session security techniques implemented
- HTTPS enabled

### Data Protection
- User custom data encrypted at rest
- Secure decryption on authenticated access
- Users assigned no roles by default

### Home Page
- Accessible only to authenticated users
- Displays decrypted user data
- Integrates external web API (WordsAPI via RapidAPI using Guzzle)
- Dynamic navigation bar showing only permitted pages

### Role-Based Access Control
Unauthorised access returns HTTP 403

Roles implemented:
- Admin
- Moderator
- Basic

Admin capabilities:
- View all users
- View user roles
- Edit roles (cannot modify other admins)

### Access Logging System
All page requests are logged, including:
- Timestamp
- IP address
- Requested URL
- Username (or NULL)
- Access status (allowed/denied)

Log viewing supports:
- HTML Table
- `<ul>` List
- Raw JSON/XML
- Filtering by IP address

### Discord OAuth Integration
OAuth 2.0 account linking

Retrieves:
- Discord username
- Profile picture
- Server list
- OAuth prompt shown only on first visit

## Tech Stack
- PHP
- MySQL
- Azure Virtual Machine
- Guzzle (HTTP Client)
- RapidAPI
- Discord API (OAuth 2.0)
- HTTPS (SSL)

## Security Practices Implemented
- Password hashing with randomised salt
- Encrypted database fields
- Role-based access control
- HTTP 403 for unauthorised access
- HTTPS enabled
- Session security protections
- Structured logging

## Note
Some architectural components (e.g., MVC refactoring) were identified as potential improvements.
