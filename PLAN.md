# PLAN.md: Book Management System

**Group:** Group 5
**Repository:** [book-management-group5]
**Duration:** December 11 to 18, 2026

## Task Distribution Plan

| Member name | Role | Assigned tasks / features | Branch name(s) | Target date |
|---|---|---|---|---|
| Jalbuena, Khevin Franz E. | Project Lead, QA and Documentation | Repository setup, Projects board, merging PRs, Categories (add, list), testing, README | `feature/project-setup`, `feature/categories`, `feature/readme` | Dec 11, 13, 17 |
| Huit, James Dominic L. | Database Engineer and Backend Developer | Database schema and seed data, database connection, List books, Search and filter | `feature/database`, `feature/list-books`, `feature/search-filter` | Dec 12, 13, 15 |
| Ignacio, Brent Michael S. | DevOps / Docker Engineer and Backend Developer | Docker setup, Edit book, Delete book, merge conflict exercise | `feature/docker-setup`, `feature/edit-book`, `feature/delete-book`, `feature/title-group` | Dec 12, 15, 16 |
| Ilagan, Kristia Grace | Frontend / UI Developer | Layout and CSS, Add book, form validation, merge conflict exercise | `feature/layout`, `feature/add-book`, `feature/title-librarian` | Dec 12, 14, 16 |

## Team Agreements

### Branch naming
- Features: `feature/<short-name>` (example: `feature/add-book`)
- Bug fixes: `fix/<short-name>` (example: `fix/search-error`)

### Commit messages
- Short and starts with a verb (example: `Add search by author on book list`)
- One meaningful change per commit
- Each member makes at least 5 meaningful commits from their own GitHub account

### Pull Requests and reviews
- No one pushes directly to `main`
- Every Pull Request needs at least 1 approval from another member before merging
- The reviewer leaves at least 1 comment, then approves or requests changes
- Every PR description includes `Closes #<issue-number>`, plus a screenshot if the change is visible
- Merge using "Create a merge commit", then delete the branch

| Author | Reviewer |
|---|---|
| Member 1 | Member 4 |
| Member 2 | Member 1 |
| Member 3 | Member 2 |
| Member 4 | Member 3 |

### Projects board
- **To Do:** not started
- **In Progress:** being worked on
- **In Review:** Pull Request is open
- **Done:** merged into `main`

### Communication
- Main channel: [Messenger / Discord group chat]
- Daily update at 8:30 PM: what is done, what is next, and any problems
- Tell the group early if you cannot meet a deadline

### Security
- Never commit `.env` or real passwords
- Commit `.env.example` only