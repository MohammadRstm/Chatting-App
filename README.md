# AI-Enhanced Chat Application (PHP, MySQL, OpenAI)

A real-time messaging system with read/delivered tracking and AI-powered conversation summaries.  
The backend and database are designed for a scalable multi-user chat system.

---

## Description

This project is a fully functional **1:1 chat application** built using **HTML, CSS, JavaScript (ES6), PHP, and MySQL**.  
It includes modern messaging features such as:

- Delivered / read indicators  
- Real-time message updates  
- Message status timestamps  
- AI-generated catch-up summaries when a user misses multiple messages  

The system integrates with the **OpenAI API** to summarize conversations when a user returns to more than **3 unread messages**, allowing them to quickly understand what they missed.

The database schema is structured as a general-purpose messaging system that can scale to multiple users and conversations.

---

## Features

### Core Features
- **User Authentication**  
  - Email + password registration and login  
  - Secure password hashing  

- **1:1 Chat Interface**  
  - Send and receive messages asynchronously  
  - No page reloads  
  - Real-time updates via JavaScript polling/axios  

- **Message Status Tracking**  
  - ✓ Sent  
  - ✓✓ Delivered  
  - ✓✓ (colored) Read  
  - Tooltip timestamps: “Delivered at 12:03”, “Read at 12:07”

- **MySQL Message Storage**  
  - Scalable design for future multi-user / multi-conversation support  

### AI Features
- **AI Catch-Up Summaries (OpenAI Integration)**  
  - Automatically summarizes missed messages when a user has 3+ unread  
  - Short, helpful summaries to quickly re-engage with the chat  

### Additional
- Clean, responsive UI  
- Organized PHP backend with clear endpoints  
- Secure session handling  
- Error and edge-case handling  

## Installation & Setup Guide

### Prerequisites

- XAMPP Installation
- Download and install from: https://www.apachefriends.org/index.html

### Server Setup
- Start Services in XAMPP Control Panel
	- Apache Server
	- MySQL Server
	
### MySQL Port Configuration

- Default port: 3307 (no action required)
- If using different port: Change to 3307 in MySQL configuration

### Database Configuration

- Access phpMyAdmin
- Click "Admin" button next to MySQL in XAMPP control panel
- Import Database
- Import file: myproject/server/database/file.sql
- Update Database Name
- Modify connection file with your chosen database name

### Launch Application
Access in Browser

- Enter localhost URL in preferred browser (s.a : http://localhost/myProject/client)

Application ready to use

--- 

## Configuration

### Backend Configuration
### Configuration File: config.php
The backend configuration file contains the following environment variables:

#### *GPT_VER*
- Specifies the version of the LLM model used for AI features

#### *OPENAI_API_KEY*
- Your OpenAI API key for communicating with OpenAI services

#### *MAX_TOKEN*
- Maximum token limit for AI responses

#### *PICTURE_URL*
- Default path for user profile pictures

### Frontend Configuration
### Configuration File: config.js
The frontend configuration file contains the following settings:

#### *DEFAULT_PIC_PATH*
- Default profile picture path for users

#### *BASE_URL*
- Base URL for backend API communication

#### *POLL_INTERVAL*
- Frequency (in milliseconds) for polling server updates
