# Book Management System

A small web app for a librarian or admin to keep a record of books: add, view, search, edit and delete them, and manage categories. Built by **Group 5** for CCS112 using PHP, MySQL and Docker.

## Features
- Add a book (title, author, ISBN, category, year published, quantity)
- List all books
- Search by title or author, and filter by category
- Edit a book
- Delete a book with a confirmation prompt
- Add and list categories

## Tech stack
- PHP 8.2 (Apache)
- MySQL 8.0
- Docker and Docker Compose
- phpMyAdmin
- Git and GitHub

## Setup
1. Install [Git](https://git-scm.com) and [Docker Desktop](https://www.docker.com/products/docker-desktop), and start Docker Desktop.
2. Clone the repository:
   ```bash
   git clone https://github.com/khev24/book-management-group5.git
   cd book-management-group5
   ```
3. Create the environment file:
   ```bash
   cp .env.example .env
   ```
   On Windows PowerShell or Command Prompt, use `copy .env.example .env`.
4. Start the project:
   ```bash
   docker compose up -d --build
   ```
5. Open the app at http://localhost:8080 and phpMyAdmin at http://localhost:8081 (log in with `DB_USER` and `DB_PASSWORD` from `.env`).
6. Stop the project with `docker compose down`. To reset the database, use `docker compose down -v`.

## Screenshots
| Page | Screenshot |
|---|---|
| Home | ![Home](docs/screenshots/home.png) |
| Book list | ![Book list](docs/screenshots/book-list.png) |
| Search and filter | ![Search](docs/screenshots/search.png) |
| Add book | ![Add book](docs/screenshots/add-book.png) |
| Edit book | ![Edit book](docs/screenshots/edit-book.png) |
| Delete confirmation | ![Delete](docs/screenshots/delete-confirm.png) |
| Categories | ![Categories](docs/screenshots/categories.png) |

## Group members
| Member | Role | What they built |
|---|---|---|
| **Jalbuena, Khevin Franz E.** | Project Lead, QA and Documentation | Repository setup, Projects board, Categories, testing, README |
| **Huit, James Dominic L.** | Database Engineer and Backend Developer | Database and connection, List books, Search and filter |
| **Ignacio, Brent Michael S.** | DevOps / Docker Engineer and Backend Developer | Docker setup, Edit book, Delete book |
| **Ilagan, Kristia Grace** | Frontend / UI Developer | Layout and CSS, Add book, form validation |

## Merge Conflict Log
- **What conflicted:** `src/index.php`, the `<h1>` heading line. **Ilagan, Kristia Grace** changed it to "Book Management System for Librarians" and **Ignacio, Brent Michael S.** changed it to "Book Management System by Group 5" on different branches.
- **How it happened:** Both branches were created from the same `main`. **Ilagan, Kristia Grace**'s PR was merged first, so **Ignacio, Brent Michael S.**'s PR then showed a conflict.
- **How it was resolved:** **Ignacio, Brent Michael S.** ran `git pull --no-rebase origin main` on their branch, removed the `<<<<<<<`, `=======` and `>>>>>>>` markers, kept one correct line, then committed and pushed.
- **Screenshot of the conflict:** ![Conflict](docs/screenshots/conflict.png)
- **Screenshot of the resolution:** ![Resolved](docs/screenshots/conflict-resolved.png)

## Team workflow
- Feature branches (`feature/<name>`, `fix/<name>`), and no direct pushes to `main`
- Every pull request needs at least 1 approval from another member
- Tasks tracked with GitHub Issues and a Projects board
- `.env` is never committed; `.env.example` is provided