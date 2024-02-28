# Product Requirements Document (PRD)

**Project Title:** Laravel Bug Tracker AI
**Category:** PHP/Laravel - AI SaaS
**Target Audience:** Development Teams.

## 1. Executive Summary & Objective
A lightweight Jira alternative. The "Laravel Bug Tracker AI" allows QA testers to submit a bug report with a screenshot. The Laravel backend passes the screenshot to the Vision API, which automatically drafts the "Steps to Reproduce", guesses the component failing, and assigns a priority level (Low/Medium/High) based on the visual severity.

## 2. Core Features & Capabilities
- **Image Upload:** Standard file upload handled by Laravel Storage.
- **Vision AI Triage:** Sends the image and any user comments to OpenAI Vision.
- **Board UI:** A simple Kanban or Table view built in Blade/Livewire to manage the AI-triaged bugs.

## 3. Technical Specifications & Architecture
- **Language/Framework:** PHP 8.2+, Laravel 10/11.
- **Paradigm:** Project Management SaaS.
- **Dependencies:** `openai-php/client`, `livewire/livewire`.

### 3.1 Required Directory Structure
```text
Laravel_Bug_Tracker_AI/
├── Laravel_Bug_Tracker_AI_PRD.md
├── README.md
├── composer.json
├── .gitignore
├── LICENSE
├── app/
│   ├── Http/Controllers/BugController.php
│   ├── Services/VisionTriage.php
│   └── Models/BugTicket.php
├── public/
│   └── index.php
└── routes/
    └── web.php
```

## 4. Organic Git & Anti-Bot Strategy
- **README Style:** "Agile Tooling" style.
- **Commit Strategy (Backdating Script):**
  - **Commit 1:** Message: `Init Laravel Bug Tracker`.
  - **Commit 2:** Message: `Add image upload and BugTicket database schema`.
  - **Commit 3:** Message: `Integrate Vision API for automated triage and Steps to Reproduce`.

## 5. Security & Edge Cases
- **Image Size Limits:** Users might upload 4K screenshots. The backend must compress the image (e.g., using Intervention Image) to a standard 1080p width before sending it to the Vision API to save on token costs and latency.
