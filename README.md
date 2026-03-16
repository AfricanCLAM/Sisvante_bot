
<p align="center">

<img src="Sisvante.jpg" width="220">

</p>

<h1 align="center">

Sisvante BOT

</h1>

<p align="center">

A Telegram AI chatbot built with <b> native PHP</b>,
SQLite, and an <b>OpenAI‑compatible API</b>.

</p>


------------------------------------------------------------------------

# Overview

Sisvante BOT is a lightweight Telegram bot designed for:

-   AI conversation using an OpenAI‑compatible API
-   User authentication via password
-   Persistent conversation memory
-   SQLite database storage
-   Simple deployment with PHP

The bot is designed to remain minimal while still supporting persistent
AI conversations and personality injection.

------------------------------------------------------------------------

# Project Structure

    php_telegram_bot/
    ├── .gitignore
    ├── app/
    │   ├── AI/
    │   │   └── AIClient.php
    │   ├── Commands.php
    │   ├── Handlers/
    │   │   ├── PollingHandler.php
    │   │   └── WebhookHandler.php
    │   ├── helper_function.php
    │   ├── log/
    │   │   ├── debug.log
    │   │   ├── debug.log.example
    │   │   ├── error.log
    │   │   └── error.log.example
    │   └── TelegramBot.php
    ├── composer.json
    ├── composer.lock
    ├── config/
    │   └── env_loader.php
    ├── database/
    │   ├── bot_example.db
    │   └── bot.db
    ├── env.example
    ├── flow.md
    ├── index.php
    ├── project_structure.md
    ├── README.md
    ├── Sisvante.jpg
    └── telegram_api.php

------------------------------------------------------------------------

# Requirements

### 1. PHP

Version **8.2+**

Download: https://www.php.net/downloads.php

------------------------------------------------------------------------

### 2. Composer

Used to install PHP dependencies.

Download: https://getcomposer.org/download/

------------------------------------------------------------------------

### 3. Ngrok (optional)

Required only for **Webhook mode** during local development.

Download: https://download.ngrok.com/windows

------------------------------------------------------------------------

# Installation

### 1. Clone the repository

    git clone <your_repo>
    cd php_telegram_bot

------------------------------------------------------------------------

### 2. Install dependencies

    composer install

or

    composer update

------------------------------------------------------------------------

### 3. Setup Environment Variables

Copy the example environment file:

    cp env.example .env

Then open `.env` and configure:

    BOT_TOKEN=your_telegram_bot_token
    OPENAI_COMPATIBLE_KEY=your_openai_compatible_key
    PASSWORD=your_secret_password
    BOT_MODE=polling

### Environment Variables Explained

  Variable                Purpose
  ----------------------- -------------------------------------------
  BOT_TOKEN               Telegram bot token from BotFather
  OPENAI_COMPATIBLE_KEY   API key for OpenAI‑compatible provider
  PASSWORD                Password used to authorize Telegram users
  BOT_MODE                `polling` or `webhook`

------------------------------------------------------------------------

# OpenAI Compatible API

The bot uses an **OpenAI‑compatible endpoint**.

Example endpoint:

    https://ai.sumopod.com/v1/chat/completions

Example request:

    POST /v1/chat/completions
    Authorization: Bearer OPENAI_COMPATIBLE_KEY
    Content-Type: application/json

Body:

    {
      "model": "gpt-4o-mini",
      "messages": [...],
      "temperature": 0.7,
      "max_tokens": 150
    }

------------------------------------------------------------------------

# Database Setup

The project uses **SQLite**.

Database file:

    database/bot.db

Example database is included:

    database/bot_example.db

If you need to recreate the database:

### users table

    CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        telegram_id TEXT UNIQUE NOT NULL,
        authorized INTEGER DEFAULT 0,
        authorized_at DATETIME,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );

### conversations table

    CREATE TABLE conversations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        telegram_id TEXT NOT NULL,
        role TEXT NOT NULL,
        message TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );

------------------------------------------------------------------------

# Log Files

Logs are stored in:

    app/log/

Files:

    debug.log
    error.log

Example files are included:

    debug.log.example
    error.log.example

These ensure the log files exist when the project is cloned.

Typical usage:

| File      | Purpose                |
|-----------|------------------------|
| debug.log | debugging messages     |
| error.log | runtime or API errors  |

------------------------------------------------------------------------

# Bot Commands

## /start

    /start

Response:

    Who might you be?

No authentication occurs here.

------------------------------------------------------------------------

## /password

Usage:

    /password <your_password>

Example:

    /password mysecret

### If password is incorrect

    Don't act too friendly would you.

### If password is correct

    Ah, so you were the friend of that Goat Fellow! why don't you say so!

The bot then:

-   stores the Telegram user ID
-   marks the user as `authorized = 1`

------------------------------------------------------------------------

## /chat

Usage:

    /chat <message>

Example:

    /chat Tell me a story

If the user is **not authorized**:

    Access denied.

If authorized:

1.  User message is stored in the database
2.  Last 20 conversation messages are retrieved
3.  Personality prompt is injected
4.  Request is sent to the AI API
5.  AI response is stored
6.  Bot replies to the user

------------------------------------------------------------------------

# Running the Bot

### Long Polling Mode

Default and simplest method.

Run:

    php index.php

------------------------------------------------------------------------

# Webhook Mode (Local Development)

### 1. Start PHP Server

    php -S localhost:3000

------------------------------------------------------------------------

### 2. Start Ngrok

    ngrok http 3000

------------------------------------------------------------------------

### 3. Set Telegram Webhook

    https://api.telegram.org/botBOT_TOKEN/setWebhook?url=NGROK_URL

Replace:

    BOT_TOKEN
    NGROK_URL

------------------------------------------------------------------------

# Notes

### Long Polling

Pros:

-   very easy setup
-   good for development

Cons:

-   must restart bot to reload code changes

------------------------------------------------------------------------

### Webhook

Pros:

-   real‑time
-   production friendly

Cons:

-   requires public endpoint

------------------------------------------------------------------------

# Future Improvements

Possible upgrades:

-   rate limiting
-   token usage tracking
-   memory compression

------------------------------------------------------------------------

# License

MIT License