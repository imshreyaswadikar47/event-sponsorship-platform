# Event Sponsorship Platform

A containerized full-stack web application built with **PHP 8.2 (Apache)**, **MySQL 8.0**, and **Docker Compose** that connects event organizers with sponsors.

## Tech Stack
- **Backend:** PHP 8.2 (Apache)
- **Database:** MySQL 8.0 (with automated `schema.sql` initialization)
- **Containerization:** Docker & Docker Compose
- **Version Control:** Git & GitHub

## Features
- Create and list upcoming events
- Submit sponsorship proposals linked to events (foreign key relationship)
- Environment-based configuration via `.env` (excluded from Git via `.gitignore`)
- Persistent database storage using named Docker volumes

## Run Locally
1. Clone the repository:
   ```bash
   git clone [https://github.com/imshreyaswadikar47/event-sponsorship-platform.git](https://github.com/imshreyaswadikar47/event-sponsorship-platform.git)
   cd event-sponsorship-platform
   