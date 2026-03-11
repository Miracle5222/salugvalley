# Salug Valley Project Management System - Quick Start Guide

## System Access Routes

### Admin Dashboard
```
URL: http://localhost/salugvalley/public/?page=admin_dashboard
Requirements: role = 'admin'
```

**Admin Features**:
- User management (create, edit, list)
- Project registration and approval
- Financial reporting
- Progress tracking
- Overdue project monitoring

**Available Routes**:
```
?page=admin_dashboard        - Main dashboard with KPIs
?page=admin_users           - List all users
?page=admin_user_create     - Create new user
?page=admin_user_edit&id=X  - Edit user
?page=admin_projects        - List projects (with status filter)
?page=admin_project_create  - Create new project
?page=admin_project_approve&id=X&action=approve|reject
?page=admin_report_financial - Budget analysis
?page=admin_report_progress - Progress reports
```

---

### Project Manager Dashboard
```
URL: http://localhost/salugvalley/public/?page=pm_dashboard
Requirements: role = 'project_manager'
```

**PM Features**:
- View assigned projects
- Track budget vs actual
- Create tasks for contractors
- Submit progress reports
- Upload project documents
- View notifications

**Available Routes**:
```
?page=pm_dashboard           - Main dashboard
?page=pm_project_detail&id=X - Project details
?page=pm_task_create        - Create new task
?page=pm_report_submit      - Submit progress
?page=pm_document_upload    - Upload document
?page=pm_notifications      - View alerts
```

---

### Owner Dashboard
```
URL: http://localhost/salugvalley/public/?page=owner_dashboard
Requirements: role = 'owner'
```

**Owner Features**:
- View project portfolio
- Track completion percentage
- View budget by category
- Track progress and phases
- Access documents
- View project alerts

**Available Routes**:
```
?page=owner_dashboard        - Portfolio view
?page=owner_project_detail&id=X - Project details
?page=owner_budget&id=X      - Budget breakdown
?page=owner_progress&id=X    - Progress tracking
?page=owner_documents&id=X   - Document repository
?page=owner_notifications    - View alerts
```

---

## Database Schema

### Users Table
```sql
SELECT * FROM users;
-- Fields: user_id, email, full_name, phone, role, is_active, created_at
-- Roles: 'admin', 'project_manager', 'owner', 'contractor'
```

### Projects Table
```sql
SELECT * FROM projects;
-- Fields: project_id, project_name, budget, start_date, target_end_date, status, owner_id, project_manager_id
-- Statuses: 'proposed', 'approved', 'ongoing', 'completed', 'rejected'
```

### Budget Allocations
```sql
SELECT * FROM budget_allocations;
-- Fields: id, project_id, category, allocated_budget
-- Categories: 'labor', 'materials', 'equipment', 'services', 'contingency'
```

### Progress Reports
```sql
SELECT * FROM progress_reports;
-- Fields: id, project_id, work_completed, issues, next_steps, status, labor_hours
-- Status: 'on_track', 'at_risk', 'behind_schedule'
```

---

## Key Components

### Controllers
- `AdminController.php` - Admin operations (9 methods)
- `ProjectManagerController.php` - PM operations (7 methods)
- `OwnerController.php` - Owner operations (6 methods)

### Views (22 files)
- **Admin**: 7 views (dashboard, users, forms, reports)
- **PM**: 7 views (dashboard, forms, notifications)
- **Owner**: 7 views (dashboard, budget, progress, documents)

### Database
- **10 Tables**: users, projects, budget_allocations, expenses, progress_reports, documents, tasks, notifications, audit_log, project_phases
- **Relationships**: Foreign keys link all tables for data integrity
- **Indexes**: Performance indexes on frequently queried fields

---

## Testing the System

### 1. Create Test User (Admin)
```php
// In AuthController or directly in database
INSERT INTO users (email, full_name, phone, role, password, is_active)
VALUES ('admin@salugvalley.local', 'Admin User', '555-0001', 'admin', 
        '$2y$10$...', 1);
```

### 2. Create Test Project
Visit: `?page=admin_project_create`
- Fill: Name, Owner (select owner role user), Budget, Dates
- Submit to create "Proposed" project
- Approve from: `?page=admin_projects`

### 3. Assign Project Manager
Visit: `?page=admin_user_create` or edit project
- Assign PM role user to project
- PM can now see in `?page=pm_dashboard`

### 4. Create Tasks
As PM, visit: `?page=pm_task_create`
- Create work items for contractors
- Assign priorities and due dates

### 5. Track Progress
- **PM**: Submit via `?page=pm_report_submit`
- **Owner**: View via `?page=owner_progress&id=X`
- **Admin**: Aggregate in `?page=admin_report_progress`

---

## UI Colors & Styling

```css
Primary Color: #0066cc (Blue)
Secondary: #004d99 (Dark Blue)
Muted: #f0f0f0 (Light Gray)

Tailwind CSS (CDN): https://cdn.tailwindcss.com

Responsive Grid:
- 1 column: mobile
- 2 columns: tablet (md:)
- 4 columns: desktop (xl:)
```

---

## Important Notes

✅ **All routes are integrated in** `public/index.php`
✅ **All views are created and styled**
✅ **Database schema ready in** `sql/schema.sql`
✅ **Controllers have full role-based access control**
✅ **Views include data validation and error handling**

⚠️ **Setup Required**:
1. Run `sql/schema.sql` to create tables
2. Seed initial users
3. Configure `config.php` database connection
4. Access via `public/index.php?page=login`

---

## Troubleshooting

### Can't Access Page?
1. Check role in `$_SESSION['user']['role']`
2. Verify access control method (checkAdmin, checkPM, checkOwner)
3. Ensure session is initialized in `public/index.php`

### Missing View?
1. Verify view file exists: `app/views/<module>/<action>.php`
2. Check controller calls correct view file
3. Verify layout file: `app/views/layouts/app.php`

### Database Errors?
1. Run `sql/schema.sql` in MySQL
2. Check `config.php` connection settings
3. Verify PDO is configured in `public/index.php`

---

**System Ready**: ✅ All three modules (Admin, PM, Owner) are fully implemented and ready for testing.
