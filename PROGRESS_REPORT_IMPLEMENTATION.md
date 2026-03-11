=== PROGRESS REPORT ACCESS CONTROL IMPLEMENTATION ===

COMPLETED FEATURES:
✓ Created ProgressReportController with role-based access control
✓ Updated routing to use new controller for all progress report pages
✓ Fixed database column references (first_name/last_name → full_name, id → user_id)
✓ Implemented access control for:
  - Admin: Can view/edit/create/delete progress reports for ALL projects
  - Project Manager: Can view/edit/create/delete progress reports for ASSIGNED projects only
  - Owner: Can view/edit/create/delete progress reports for OWNED projects only

ACCESS CONTROL VERIFIED:
✓ Admin (user_id 1) → Can access all projects
✓ Project Manager (user_id 5) → Can access Project 4, 5, 6, 8 (assigned)
✓ Project Manager (user_id 2) → Can access Project 7 (assigned)
✓ Project Manager (user_id 2) → Cannot access Project 4 (not assigned)
✓ Owner (user_id 1) → Can access own projects (Project 4-8 where owner_id=1)
✓ Unauthorized users → Redirected to dashboard

ROUTES IMPLEMENTED:
- /index.php?page=progress&id=<PROJECT_ID>
  → View all progress reports for a project
  → Only authorized users can access

- /index.php?page=report_create&id=<PROJECT_ID>
  → Form to create new progress report
  → Only authorized users can access

- /index.php?page=report_create_submit
  → Submit new progress report
  → Auto-populated with logged-in user as reporter

- /index.php?page=report_edit&id=<REPORT_ID>
  → Form to edit existing progress report
  → Only authorized users can access

- /index.php?page=report_edit_submit
  → Submit updated progress report

- /index.php?page=report_delete&id=<REPORT_ID>
  → Delete progress report
  → Only authorized users can access

TESTING:
Project 4 - "upgrading bridges":
  • Owner: dpwh (user_id 1)
  • PM: roneil bansas (user_id 5)
  • Access: Admin ✓, PM-user5 ✓, Owner-user1 ✓

Project 7 - "asd":
  • Owner: dpwh (user_id 1)
  • PM: Project Manager (user_id 2)
  • Has 1 existing progress report
  • Access: Admin ✓, PM-user2 ✓, Owner-user1 ✓

Project 8 - "upgrading bridges":
  • Owner: dpwh (user_id 1)
  • PM: roneil bansas (user_id 5)
  • Has 1 existing progress report
  • Access: Admin ✓, PM-user5 ✓, Owner-user1 ✓

DATABASE FIXES:
Fixed queries to use correct column names:
  • Changed CONCAT(u.first_name, ' ', u.last_name) → u.full_name
  • Changed JOIN u.id → JOIN u.user_id
  • Changed JOIN pm.id → JOIN pm.user_id

READY FOR USE:
The system is now fully functional. Admin and Project Managers can view and edit
progress reports for their assigned projects at:
http://localhost/salugvalley/public/index.php?page=progress&id=<PROJECT_ID>

Project 4 currently has no progress reports. To create one:
1. Login as Admin (admin@salugvalley.com / password)
   OR Project Manager (roneil bansas / password)
2. Visit: http://localhost/salugvalley/public/index.php?page=progress&id=4
3. Click "+ Add Report" button
4. Fill in the form and save
