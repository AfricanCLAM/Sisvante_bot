# Telegram AI Bot Specification

## Overview

Build a Telegram bot in **native PHP** that integrates with an **OpenAI-compatible API provided by SumoPod**.

The bot has three primary commands:

```
/start
/password
/chat
```

The bot must support:

* user authentication
* conversation storage
* AI chat integration
* personality injection
* persistent memory

The OpenAI-compatible API endpoint:

```
https://ai.sumopod.com/v1/chat/completions
```

The API key is stored in `.env`.

```
OPENAI_COMPATIBLE_KEY=
```

---

# Environment Variables

`.env`

```
PASSWORD=
OPENAI_COMPATIBLE_KEY=
```

`PASSWORD` is used to authenticate Telegram users.

---

# Database Schema

## users

Stores Telegram users and authorization status.

| column      | type      |
| ----------- | --------- |
| id          | int       |
| telegram_id | bigint    |
| authorized  | tinyint   |
| created_at  | timestamp |

Example:

```
authorized = 0 -> not authenticated
authorized = 1 -> authenticated
```

---

## conversations

Stores every AI conversation message.

| column      | type      |
| ----------- | --------- |
| id          | int       |
| telegram_id | bigint    |
| role        | varchar   |
| message     | text      |
| created_at  | timestamp |

`role` values:

```
system
user
assistant
```

---

# Command Behaviour

## /start

When a user sends:

```
/start
```

Bot response:

```
Who might you be?
```

No authentication happens here.

---

# /password

Usage:

```
/password <input>
```

Example:

```
/password password123
```

### Logic

1. Extract `<input>`
2. Compare with `PASSWORD` in `.env`

### If incorrect

Bot response:

```
Don't act too friendly would you.
```

### If correct

Bot response:

```
Ah, so you were the friend of that Goat Fellow! why don't you say so!
```

Then:

1. Store `telegram_id`
2. Set `authorized = 1`

If user already exists → update record.

---

# /chat

Usage:

```
/chat <message>
```

Example:

```
/chat Tell me a joke
```

### Authorization Check

If `authorized = 0` or user not in database:

```
Access denied.
```

---

# AI Chat Flow

When `/chat` is called:

1. Extract user message
2. Save message in `conversations`

```
role = user
```

3. Fetch conversation history

Example query:

```
SELECT role, message
FROM conversations
WHERE telegram_id = ?
ORDER BY created_at ASC
LIMIT 20
```

4. Inject **system prompt**

System prompt defines the **personality** of the bot.

Example:

```
You are a mysterious and slightly whimsical assistant.
You speak in a friendly but cryptic tone.
You enjoy subtle humor and occasionally reference goats.
Keep responses concise and engaging.
```

5. Build messages array

Example:

```
[
 { role: "system", content: "personality prompt" },
 { role: "user", content: "hello" },
 { role: "assistant", content: "greeting" },
 { role: "user", content: "Tell me a joke" }
]
```

---

# API Request

POST

```
https://ai.sumopod.com/v1/chat/completions
```

Headers:

```
Authorization: Bearer OPENAI_COMPATIBLE_KEY
Content-Type: application/json
```

Body:

```
{
  "model": "gpt-4o-mini",
  "messages": [...],
  "max_tokens": 150,
  "temperature": 0.7
}
```

---

# Response Handling

Extract:

```
response.choices[0].message.content
```

Send the message back to the Telegram user.

---

# Store AI Response

Insert into conversations table:

```
role = assistant
message = response
telegram_id = user
```

---

# Conversation Memory

Conversation history must be included in each AI request.

Limit:

```
last 20 messages
```

This keeps context without excessive token usage.

---

# Personality Injection

Every request must include a **system prompt**.

Purpose:

* define tone
* control AI personality
* guide response style

Example personality:

```
You are a whimsical assistant who speaks with playful mystery.
You sometimes reference goats or curious adventures.
Your tone is warm, clever, and slightly mischievous.
Avoid long explanations.
```

---

# Error Handling

If AI API fails:

Bot response:

```
The winds of thought are quiet right now. Try again later.
```

Log the error internally.

---

# Implementation Notes

Recommended PHP tools:

```
PDO
cURL
dotenv
```

API request should use **cURL**.

Example flow:

```
Telegram message
   ↓
Command parser
   ↓
Authorization check
   ↓
Database storage
   ↓
Fetch conversation history
   ↓
Send request to AI API
   ↓
Receive response
   ↓
Store response
   ↓
Reply to Telegram
```

---

# Optional Improvements

Future enhancements:

* conversation summarization
* rate limiting per user
* token usage tracking
* multi-personality modes
* memory compression
