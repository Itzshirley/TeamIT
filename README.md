# TeamIT

A PHP and MySQL project board for small teams. Each project has a membership list, task assignments, messages and files. The Kanban view groups work by status, while the calendar shows upcoming deadlines.

## Explore the implementation

| Question | Start here |
| --- | --- |
| How does the project creator become the leader? | [Project creation](create_project.php) |
| How do members assign work and exchange messages? | [Project workspace](project.php) |
| How are tasks grouped by status? | [Kanban board](kanban.php) |
| How do deadlines reach the calendar? | [Calendar events](calendar_events.php) |
| How do the records fit together? | [Database schema](schema.sql) |

## Local setup

Use PHP 8.2 with mysqli and a local MySQL or MariaDB instance. Open a MySQL session with permission to create a development database and run these statements from the repository root.

```sql
CREATE DATABASE teamit_db CHARACTER SET utf8mb4;
USE teamit_db;
SOURCE schema.sql;
```

Check the local database settings in [config/db.php](config/db.php). Keep any local credential changes out of Git. Create a writable `uploads/profile` directory under the project root for local file uploads. Start the development server with `php -S 127.0.0.1:8080` and open [the registration page](http://127.0.0.1:8080/register.php).

## Walkthrough

1. Register two sample users. Create a project as the first user and add the second as a member.
2. Assign a task with a deadline. Check that the board and calendar show the same task.
3. Sign in as the assignee, complete the task and check the Completed column.

This is a local learning project. Use sample records only. Before public hosting, review query parameterisation, access controls and upload handling.
