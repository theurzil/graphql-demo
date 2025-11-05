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

4. Run migrations
```bash
php artisan migrate
```

5. Seed sample data

Open tinker:
```bash
php artisan tinker
```

Run these commands:
```php
$user = \App\Models\User::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'password' => bcrypt('password')
]);

\App\Models\Task::create([
    'title' => 'Build GraphQL Demo',
    'description' => 'Create a working GraphQL API',
    'status' => 'in_progress',
    'priority' => 'high',
    'due_date' => '2024-11-10',
    'user_id' => $user->id
]);

\App\Models\Task::create([
    'title' => 'Learn GraphQL',
    'description' => 'Understand queries and mutations',
    'status' => 'done',
    'priority' => 'medium',
    'user_id' => $user->id
]);
```

Type `exit` to leave tinker.

6. Start the server
```bash
php artisan serve
```

7. Open GraphQL Playground
```
http://127.0.0.1:8000/graphql-playground
```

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

## Example Mutations

### Create a task
```graphql
mutation {
  createTask(
    title: "New Task"
    description: "Task description"
    status: TODO
    priority: HIGH
    due_date: "2024-11-15"
    user_id: 1
  ) {
    id
    title
    status
  }
}
```

### Update a task
```graphql
mutation {
  updateTask(
    id: 1
    status: DONE
  ) {
    id
    title
    status
  }
}
```

### Delete a task
```graphql
mutation {
  deleteTask(id: 2) {
    id
    title
  }
}
```

---

## Schema Structure

The GraphQL schema is defined in `graphql/schema.graphql`:

- **Types**: User, Task, TaskStatus (enum), TaskPriority (enum)
- **Queries**: tasks, task, users, user
- **Mutations**: createTask, updateTask, deleteTask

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

---

## Resources

- [Lighthouse Documentation](https://lighthouse-php.com/)
- [GraphQL Specification](https://graphql.org/)
- [Laravel Documentation](https://laravel.com/docs)