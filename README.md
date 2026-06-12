# AI Candidate Screening Assistant

An AI-powered tool that screens job candidates by analyzing CVs against job descriptions using Google's Gemini API.

## Features

- Paste a job description and a candidate's CV (plain text)
- AI extracts structured data from the CV (name, skills, experience, education)
- Generates a screening report with fit score, strengths, gaps, and interview questions
- Built with Laravel 13 and Tailwind CSS

## Requirements

- PHP 8.3+
- Composer
- Google Gemini API key

## Setup

```bash
# Install dependencies
composer install

# Copy environment file and edit with your settings
cp .env.example .env

# Set your Gemini API key in .env
GEMINI_API_KEY=your_key_here

# Generate app key
php artisan key:generate

# Start the development server
php artisan serve
```

## Usage

Open `http://localhost:8000` in your browser. Paste a job description and a candidate's CV, then click "Generate Screening Report".

## Running Tests

```bash
php artisan test
```

## Configuration

| Variable | Description |
|---|---|
| `GEMINI_API_KEY` | Your Google Gemini API key |
| `DB_CONNECTION` | Database driver (default: sqlite) |
