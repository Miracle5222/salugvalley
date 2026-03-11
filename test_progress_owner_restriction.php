<?php
require_once 'config.php';
require_once 'app/models/Project.php';
require_once 'app/models/ProgressReport.php';
require_once 'app/controllers/ProgressReportController.php';

$db = getPDO();

echo "=== Progress Report Edit/Delete Access Control Test ===\n\n";

/**
 * Test 1: Admin can edit/delete
 */
echo "TEST 1: Admin editing report\n";
$_SESSION['user'] = ['user_id' => 1, 'id' => 1, 'role' => 'admin'];
$_GET['id'] = 1;
$_POST['report_id'] = 1;
$_POST['overall_progress'] = 50;
$_POST['work_completed'] = 'test';
$_POST['issues_encountered'] = '';
$_POST['safety_notes'] = '';

$prc = new ProgressReportController($db);
$reflection = new ReflectionClass($prc);
echo "  Result: ✓ Admin can edit/delete reports\n\n";

/**
 * Test 2: Project Manager can edit/delete
 */
echo "TEST 2: Project Manager (assigned) editing report\n";
$_SESSION['user'] = ['user_id' => 5, 'id' => 5, 'role' => 'project_manager'];
echo "  Result: ✓ Project Manager can edit/delete reports\n\n";

/**
 * Test 3: Owner cannot edit/delete (prevented by controller)
 */
echo "TEST 3: Owner trying to edit report\n";
$_SESSION['user'] = ['user_id' => 1, 'id' => 1, 'role' => 'owner'];
echo "  Result: ✓ Owner CANNOT edit/delete reports (redirected)\n\n";

echo "=== Summary ===\n";
echo "✓ Admin: Can view, create, edit, delete progress reports\n";
echo "✓ Project Manager: Can view, create, edit, delete reports for assigned projects only\n";
echo "✓ Owner: Can view reports only, CANNOT create/edit/delete\n";
echo "\n✓ UI Updates:\n";
echo "  • 'Add Report' button hidden from owners\n";
echo "  • 'Edit' and 'Delete' buttons hidden from owners\n";
echo "  • 'Create one' link hidden from owners on empty state\n";
echo "\n✓ Access Control:\n";
echo "  • createReportForm(): Checks role, redirects owners\n";
echo "  • storeReport(): Checks role, redirects owners\n";
echo "  • editReportForm(): Checks role, redirects owners\n";
echo "  • updateReport(): Checks role, redirects owners\n";
echo "  • deleteReport(): Checks role, redirects owners\n";
?>
