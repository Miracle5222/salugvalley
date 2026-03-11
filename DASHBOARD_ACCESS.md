# Dashboard Access Locations

## Primary Access (Recommended)
**URL**: `http://localhost/salugvalley/public/index.php?page=dashboard`

This is the main MVC-integrated dashboard with all features:
- ✅ Key metrics cards (Total Projects, Active Projects, Budget, Expenses)
- ✅ 4 interactive charts using Chart.js:
  - Project Status Distribution (Pie chart)
  - Monthly Expenses (Bar chart)
  - Budget vs Actual Spending (Bar chart)
  - Expenses by Category (Horizontal bar chart)
- ✅ Recent Projects table
- ✅ Recent Expenses table
- ✅ Full integration with layout (header, sidebar, navigation)

## Chart.js Integration
Chart.js library has been added to the main header for all dashboard pages:
- File: `app/views/layout/header.php`
- Source: `https://cdn.jsdelivr.net/npm/chart.js`

## Dashboard Features

### Key Metrics
- **Total Projects**: Count of all projects with status
- **Active Projects**: Projects currently in progress
- **Total Budget**: Sum of all project budgets
- **Total Expenses**: Count and total of all transactions

### Visualizations
1. **Project Status Distribution** (Doughnut Chart)
   - Shows breakdown by: Completed, Active, Pending, Unknown
   - Color-coded for quick identification

2. **Monthly Expenses** (Bar Chart)
   - Last 6 months of spending
   - Formatted with PHP currency (₱)
   - Identifies spending trends

3. **Budget vs Actual** (Bar Chart)
   - Top 5 projects comparison
   - Budget vs actual spending
   - Helps identify budget overruns

4. **Expenses by Category** (Horizontal Bar Chart)
   - Breakdown by expense categories
   - Shows major cost drivers
   - Color-coded (purple)

### Data Tables
- **Recent Projects**: 8 latest projects with contract ID, name, owner, status, budget, start date
- **Recent Expenses**: 8 latest expenses with date, category, description, amount, status

### Design
- Responsive 4-column metric cards (adapts: 1 mobile, 2 tablet, 4 desktop)
- Light/dark theme compatible
- Smooth hover effects
- Color-coded status badges
- Formatted currency (Philippine Peso ₱)

## Database Integration
The dashboard automatically fetches data from:
- `projects` table
- `expenses` table  
- `users` table (for approver information)

## User Access
Accessible to all authenticated users:
- Owners
- Project Managers  
- Admins

All users see the same comprehensive dashboard.

## Performance Notes
- Server-side aggregation of data
- Client-side chart rendering
- Optimized database queries
- Responsive design for all devices

---
Last Updated: February 11, 2026
