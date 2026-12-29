# HelpDesk - Vulnerable Web App for Learning (Plan)

A deliberately vulnerable helpdesk/ticket app, built with **PHP + MySQL + vanilla JS**.
You write every page yourself (A to Z) so you understand what each page does, how the
pages connect, and why each weakness is dangerous and how to fix it.

**Run and attack it only on your own Kali machine, bound to localhost. Never deploy it
on a public server or a shared network.**

---

## Roles
- **Customer** - opens tickets, replies, attaches files.
- **Agent (staff)** - sees all tickets, replies, imports/exports tickets.
- **Admin** - manages users.

## Page pattern
Every page = 3 files:
- `www/page.html` - the page the user opens
- `www/js/page.js` - browser code, loaded with `<script src="js/page.js">`
- `www/api/page.php` - server code, returns JSON, called with `fetch("api/page.php")`

---

## The 10 deliberate weaknesses (one per feature)

| # | Where | Weakness | What you learn | Secure fix |
|---|-------|----------|----------------|------------|
| 1 | Ticket search | SQL injection (UNION) | read other tables | prepared statements |
| 2 | `?lang=` switcher | Local file inclusion | read local files | whitelist of allowed values |
| 3 | Attachments | weak extension blacklist | dangerous file upload | whitelist + store outside webroot |
| 4 | Staff XML import | XXE | read files via XML entities | disable external entities |
| 5 | "Remember me" cookie | `unserialize()` on user input | object injection | signed token / JSON |
| 6 | Ticket export | command injection in `shell_exec` | run commands | `escapeshellarg` / no shell |
| 7 | `ticket.php?id=` | IDOR | read others' tickets | check the ticket owner |
| 8 | Ticket replies | stored XSS + cookie missing HttpOnly | session risk | output encoding + HttpOnly |
| 9 | Password reset | type juggling (`==` on tokens) | reset another account | `hash_equals`, strict `===` |
| 10 | Profile update | mass assignment (`role`) | privilege escalation | allow-list of editable fields |

**Attack chain to practice a full report:**
customer -> agent (via stored XSS) -> shell (via export or XXE) -> admin.

---

## Build order (stages)

Each stage: explain what the page does + where the weakness goes -> you write it ->
you test it -> you try it from Kali -> we note the fix in `SOLUTIONS.md`.

1. **Project skeleton** - Docker (PHP/Apache + MySQL), `db.php`.
2. **Database + seed** - users, tickets, replies, attachments, password_resets.
3. **Register + login + session** - me.php, logout.php, index.
4. **Tickets** - list, new ticket, ticket view (IDOR #7).
5. **Replies** - stored XSS (#8).
6. **Search** - SQL injection (#1).
7. **Attachments** - upload weakness (#3).
8. **Profile** - mass assignment (#10).
9. **Language switcher** - LFI (#2).
10. **Password reset** - type juggling (#9).
    - **Remember me** cookie - `unserialize()` (#5), before stage 11.
11. **Staff panel** - XML import XXE (#4), export command injection (#6).
12. **Admin users page**.
13. **SOLUTIONS.md** - hint + exploit steps + secure fix for each weakness.
14. **README** - setup steps + the warning to keep it local only.

---

## Progress
- [x] Stage 1: skeleton (Docker + db.php)
- [x] Stage 2: database + seed
- [x] Stage 3: register + login + session
- [x] Stage 4: tickets (list, new, view + IDOR #7)
- [x] Stage 5: replies (stored XSS #8)
- [x] Stage 6: search (SQL injection #1)
- [x] Stage 7: attachments (upload #3)
- [x] Stage 8: profile (mass assignment #10)
- [x] Stage 9: language switcher (LFI #2)
- [x] Stage 10: password reset (type juggling #9)  <- next
- [x] Remember me cookie (unserialize #5)
- [x] Stage 11: staff panel (XXE #4, command injection #6)
- [x] Stage 12: admin users page
- [x] Stage 13: SOLUTIONS.md
- [x] Stage 14: README

## Notes for SOLUTIONS.md (collected while building)
- IDOR fix: customers query `WHERE t.id = ? AND t.user_id = ?`.
- XSS fix: build replies with `createElement` + `textContent`, not `innerHTML`.
- SQLi fix: `prepare` with `LIKE ?` and bind `"%" . $q . "%"`.
- Upload fix: whitelist of extensions, random name, store outside `www/`.
- Mass assignment fix: remove `role` from `$allowed`.
- LFI fix: `in_array($lang, ["en", "ar"], true)` before `include`.
- Info leak: PHP errors show file paths and SQL; turn off `display_errors`.
- Login form without `method="POST"` puts the password in the URL if JS fails.

---

## Setup reminders
- Editor: **VS Code** on Kali + PHP Intelephense.
- Open project: `cd ~/helpdesk && code .`
- Start (after reboot): `cd ~/helpdesk && sudo docker-compose up -d`
- Reset database (re-runs sql/init.sql): `sudo docker-compose down -v` then `sudo docker-compose up -d --build`
- Check a table: `sudo docker-compose exec db mysql -uhelpdesk -phelpdesk123 helpdesk -e "DESCRIBE replies;"`
- Debug: F12 -> Console for JS errors, Network -> Response for PHP errors.
- Attack tools on Kali: Burp Suite, sqlmap, ffuf, netcat, curl.

## Folder structure
```
helpdesk/
  docker-compose.yml
  Dockerfile
  PLAN.md
  sql/
    init.sql
  www/
    index.html  login.html  register.html
    tickets.html  ticket.html  new_ticket.html
    search.html  profile.html  lang.html
    js/
      index.js  login.js  register.js
      tickets.js  ticket.js  new_ticket.js
      search.js  profile.js  lang.js
    api/
      db.php  login.php  register.php  me.php  logout.php
      tickets.php  ticket.php  new_ticket.php
      replies.php  add_reply.php
      search.php  upload.php  attachments.php
      profile.php  lang.php
      lang/
        en.php  ar.php
    uploads/
```

Still to come: reset (stage 10), staff (stage 11), admin (stage 12),
then `SOLUTIONS.md` and `README.md` in `helpdesk/`.