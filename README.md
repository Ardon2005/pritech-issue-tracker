# \# PRITECH – Mini Issue Tracker (Laravel 12)

# 

# A mini issue tracker where a small team can manage projects, issues, tags, and comments.

# 

# \## Features

# 

# \- \*\*Projects\*\* – List, create, edit, delete. Show a project with its issues.

# \- \*\*Issues\*\* – List with filters (status, priority, tag) and live search with debounce. Create, edit, delete. Show issue detail with tags, comments, and assigned members.

# \- \*\*Tags\*\* – Create, list, delete. Attach/detach tags to an issue via AJAX (no page reload).

# \- \*\*Comments\*\* – Load via AJAX (paginated). Add new comment via AJAX with validation.

# \- \*\*Members\*\* – Assign/remove users to an issue via AJAX.

# \- \*\*Authorization\*\* – Only the project owner can edit or delete their project (403 for others).

# 

# \## Tech Stack

# 

# \- Laravel 12 + PHP 8.2

# \- Laravel Breeze (authentication)

# \- SQLite (default, no extra setup needed)

# \- Blade templates + Tailwind CSS

# \- Vanilla JS for AJAX interactions

# 

# \## Setup

# 

# ```bash

# composer install

# cp .env.example .env

# php artisan key:generate

# php artisan migrate

# php artisan db:seed

# php artisan serve

# ```

# 

# \## Demo Users

# 

# | Name | Email | Password | Role |

# |---|---|---|---|

# | Ardon Qerimi | ardon@example.com | password | Project Owner |

# | Test Teammate | teammate@example.com | password | Team Member |

# 

# \## Demo Data

# 

# \- \*\*6 projects\*\* — 4 seeded projects (no owner assigned), 1 created by `ardon@example.com` (Ardon's Project), 1 created by `teammate@example.com` (Team Project)

# \- Each project has \*\*4–8 issues\*\* with random tags, members, and comments

# \- \*\*6 tags\*\* seeded with colors

# \- Some issues have `teammate@example.com` assigned as a member

# 

# \## Authorization Testing

# 

# 1\. Login as `ardon@example.com`

# 2\. Create a new project

# 3\. Logout and login as `teammate@example.com`

# 4\. Try to edit or delete the project created by Ardon → \*\*403 Forbidden\*\*

# 5\. The same applies vice versa — each user can only edit/delete their own projects

# 

# > Note: The 4 seeded projects have no owner assigned, so they are editable by anyone.

# \## Bonus Features Implemented

# 

# \- ✅ Many-to-many user assignment on issues (via `issue\_user` pivot) with AJAX

# \- ✅ Project ownership policies (only owner can edit/delete)

# \- ✅ Live search on issues (title/description) with 350ms debounce via AJAX

# 

# \## Routes Overview

# 

# | Route | Description |

# |---|---|

# | `/projects` | Projects CRUD |

# | `/issues` | Issues list with filters and search |

# | `/issues/{id}` | Issue detail with tags, comments, members |

# | `/tags` | Tags list and create |

# | POST `/issues/{id}/tags` | Attach tag (AJAX) |

# | DELETE `/issues/{id}/tags/{tag}` | Detach tag (AJAX) |

# | POST `/issues/{id}/members` | Assign member (AJAX) |

# | DELETE `/issues/{id}/members/{user}` | Remove member (AJAX) |

# | GET/POST `/issues/{id}/comments` | Load/add comments (AJAX) |

