# HelpDesk — Intentionally Vulnerable Ticket System

A deliberately vulnerable helpdesk / support-ticket web application, built with
**PHP + MySQL + vanilla JavaScript**, created as a hands-on learning project to
practice finding and exploiting common web application vulnerabilities.

> ⚠️ **WARNING — Intentionally vulnerable application**
>
> This project contains **real, exploitable security vulnerabilities on purpose**
> (SQL Injection, XSS, Local File Inclusion, Command Injection, XXE, and more).
>
> - **Run it only on `localhost`, inside an isolated VM or container.**
> - **Never deploy it on a public server, a shared network, or expose it to the internet.**
> - It is built for learning and practicing security testing in a controlled,
>   private environment only.

## About

HelpDesk is a simple support-ticket system with three roles:

- **Customer** — opens tickets, replies, attaches files.
- **Agent (staff)** — views all tickets, replies, imports/exports tickets.
- **Admin** — manages user accounts and roles.

Every page follows the same pattern: an HTML page, a vanilla JS file calling
the API with `fetch`, and a PHP API file returning JSON.

Each of the 11 vulnerabilities below was built, documented, and then
**practically exploited** against the running application. A full write-up
of each one — description, exploitation steps, and secure fix — is in
[SOLUTIONS.md](SOLUTIONS.md).

| # | Vulnerability | OWASP Category |
|---|---|---|
| 1 | SQL Injection | A03: Injection |
| 2 | Local File Inclusion (LFI) | A03: Injection |
| 3 | Unrestricted File Upload | A04: Insecure Design |
| 4 | XML External Entity (XXE) | A05: Security Misconfiguration |
| 5 | Insecure Deserialization | A08: Software and Data Integrity Failures |
| 6 | Command Injection | A03: Injection |
| 7 | Insecure Direct Object Reference (IDOR) | A01: Broken Access Control |
| 8 | Stored XSS + Session Hijacking | A03: Injection |
| 9 | Type Juggling (loose comparison) | A07: Identification and Authentication Failures |
| 10 | Mass Assignment | A04: Insecure Design |
| 11 | Broken Access Control / Privilege Escalation | A01: Broken Access Control |

## Setup

### Requirements
- Docker and Docker Compose
- A local machine (tested on Kali Linux in VMware)

### Run it
```bash
git clone <this-repo-url>
cd helpdesk
sudo docker-compose up -d
```

The app will be available at: **http://127.0.0.1:8080**

### Reset the database
```bash
sudo docker-compose down -v
sudo docker-compose up -d --build
```

## Test accounts

| Username | Password | Role |
|---|---|---|
| sara | sara123 | customer |
| omar | omar123 | customer |
| laila | laila123 | customer |
| agent1 | agent123 | agent |
| agent2 | agent456 | agent |
| admin | admin123 | admin |

## Project structure
```
helpdesk/
  docker-compose.yml
  Dockerfile
  PLAN.md
  SOLUTIONS.md
  README.md
  sql/
    init.sql
  www/
    *.html
    js/*.js
    api/*.php
    uploads/
```

## Disclaimer

This application is for educational purposes only. The author is not
responsible for any misuse of this code outside a private, isolated
learning environment.