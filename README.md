# GraphQL Demo

A GraphQL API built with Laravel 11 and Lighthouse to demonstrate building GraphQL APIs (not just consuming them).

**GitHub**: [https://github.com/theurzil/graphql-demo](https://github.com/theurzil/graphql-demo)

## What This Demo Shows

- Building a GraphQL schema from scratch
- Defining types, queries, and mutations
- Handling relationships between entities (User has many Tasks)
- CRUD operations through GraphQL
- Single endpoint approach vs traditional REST

## Tech Stack

- Laravel 11
- Lighthouse (GraphQL for Laravel)
- SQLite database
- GraphQL Playground

---

## Installation

### Prerequisites

- PHP 8.2+
- Composer
- SQLite extension for PHP (`php-sqlite` on Arch Linux)

### Setup

1. Clone the repository
```bash
git clone https://github.com/theurzil/graphql-demo.git
cd graphql-demo
```

2. Install dependencies
```bash
composer install
```

3. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Install SQLite (if not installed)
```bash
# On Arch Linux
sudo pacman -S php-sqlite

# Verify installation
php -m | grep sqlite
```

5. Run migrations
```bash
php artisan migrate
```

6. Ready to use!

No seeding needed - follow the step-by-step workflow below to create users and tasks.

7. Start the server
```bash
php artisan serve
```

8. Open GraphQL Playground
```
http://127.0.0.1:8000/graphql-playground
```

## Step-by-Step Workflow

**Important:** Always create users first, then assign tasks to them!

---

## Example Queries

### Get all tasks
```graphql
query {
  tasks {
    id
    title
    status
    priority
  }
}
```

### Get single task with user info
```graphql
query {
  task(id: 1) {
    title
    description
    status
    user {
      name
      email
    }
  }
}
```

### Get user with their tasks
```graphql
query {
  user(id: 1) {
    name
    tasks {
      title
      status
      priority
    }
  }
}
```

---

### Step 1: Create Your First User
```graphql
mutation {
  createUser(
    name: "John Doe"
    email: "john@example.com"
    password: "password123"
  ) {
    id
    name
    email
    created_at
  }
}
```

### Step 2: Create Tasks for Your User
```graphql
mutation {
  createTask(
    title: "Build GraphQL Demo"
    description: "Create a working GraphQL API"
    status: IN_PROGRESS
    priority: HIGH
    due_date: "2024-12-15"
    user_id: 1
  ) {
    id
    title
    status
    priority
    user {
      name
    }
  }
}
```

### Step 3: View Your Data

#### Get all users with their tasks
```graphql
query {
  users {
    id
    name
    email
    tasks {
      id
      title
      status
      priority
    }
  }
}
```

#### Get all tasks
```graphql
query {
  tasks {
    id
    title
    status
    priority
    user {
      name
    }
  }
}
```

### Step 4: Create More Tasks (Minimal Syntax)
```graphql
mutation {
  createTask(
    title: "Learn GraphQL"
    user_id: 1
  ) {
    id
    title
    status
    priority
  }
}
```

---

## Additional CRUD Operations

### Update Operations

#### Update User
```graphql
mutation {
  updateUser(
    id: 1
    name: "Jane Doe"
    email: "jane@example.com"
  ) {
    id
    name
    email
  }
}
```

#### Update Task
```graphql
mutation {
  updateTask(
    id: 1
    status: DONE
    priority: LOW
  ) {
    id
    title
    status
    priority
  }
}
```

### Delete Operations

#### Delete Task
```graphql
mutation {
  deleteTask(id: 2) {
    id
    title
  }
}
```

#### Delete User
```graphql
mutation {
  deleteUser(id: 1) {
    id
    name
  }
}
```

---

## Schema Structure

The GraphQL schema is defined in `graphql/schema.graphql`:

- **Types**: User, Task, TaskStatus (enum), TaskPriority (enum)
- **Queries**: tasks, task, users, user
- **Mutations**: createUser, updateUser, deleteUser, createTask, updateTask, deleteTask

---

## GraphQL vs REST

**REST approach (multiple requests):**
```
GET /api/users/1
GET /api/users/1/tasks
```

**GraphQL approach (single request):**
```graphql
query {
  user(id: 1) {
    name
    tasks {
      title
    }
  }
}
```

GraphQL allows clients to request exactly the data they need in a single request.

---

## Error Handling Examples

### Validation Errors
When you try invalid data, GraphQL returns structured errors:

```graphql
# This will fail - invalid email
mutation {
  createUser(
    name: "Test"
    email: "invalid-email"
    password: "123"
  ) {
    id
  }
}
```

**Response:**
```json
{
  "data": { "createUser": null },
  "errors": [
    {
      "message": "Validation failed",
      "extensions": {
        "validation": {
          "email": ["The email must be a valid email address."],
          "password": ["The password must be at least 8 characters."]
        }
      }
    }
  ]
}
```

### Foreign Key Errors
```graphql
# This will fail - user doesn't exist
mutation {
  createTask(
    title: "Test Task"
    user_id: 999
  ) {
    id
  }
}
```

## Troubleshooting

**Playground not working:**
```bash
composer require mll-lab/laravel-graphql-playground
php artisan config:clear
```

**Schema errors:**
```bash
php artisan lighthouse:clear-cache
```

**DateTime scalar errors:**
Make sure the scalar definition uses `#` for comments, not quotes.

---

## Resources

- [Lighthouse Documentation](https://lighthouse-php.com/)
- [GraphQL Specification](https://graphql.org/)
- [Laravel Documentation](https://laravel.com/docs)