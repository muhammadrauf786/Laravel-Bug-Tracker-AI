# Laravel Bug Tracker AI

An Agile Tooling SaaS for development teams. Instead of manually writing out lengthy Jira tickets, a QA tester simply uploads a screenshot of the bug along with a brief comment. The backend compresses the image, sends it to OpenAI Vision, and automatically drafts the "Steps to Reproduce", assigns a Priority, and categorizes the component before dropping it onto a Kanban board.

## Features
- **Vision AI Triage:** Automatically infers reproduction steps and priority based on visual evidence.
- **Image Compression:** Uses Intervention Image to downscale massive 4K screenshots to save on Vision API tokens.
- **Livewire UI:** A simple dynamic dashboard to manage and view the triaged bugs.

## Setup & Installation
1. Install dependencies:
   ```bash
   composer install
   ```
2. Copy environment file:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Set your OpenAI key:
   ```text
   OPENAI_API_KEY="sk-..."
   ```
4. Link storage and run migrations:
   ```bash
   php artisan storage:link
   php artisan migrate
   ```
5. Start server:
   ```bash
   php artisan serve
   ```
