<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="flex">
  <?php include __DIR__ . '/../layout/sidebar.php'; ?>

  <div class="flex-1 p-6 bg-gray-50 overflow-auto">
    <div class="max-w-6xl mx-auto bg-white rounded-lg shadow-md">
  <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 rounded-t-lg">
    <h1 class="text-2xl font-bold text-white">Users Management</h1>
    <p class="text-blue-100 text-sm mt-1">View and manage all system users</p>
  </div>

  <div class="p-6">
    <!-- DataTables CSS (simple modern) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- Add User Button -->
    <div class="mb-6 flex justify-between items-center">
      <div class="text-gray-600">
        <p class="text-sm">Total Users: <span class="font-bold text-lg text-blue-600"><?php echo count($users ?? []); ?></span></p>
      </div>
      <a href="index.php?page=users-add" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
        </svg>
        Add New User
      </a>
    </div>

    <!-- Users Table -->
    <?php if (!empty($users)): ?>
      <div class="overflow-x-auto">
        <table id="usersTable" class="display stripe hover" style="width:100%">
          <thead>
            <tr>
              <th>Fullname</th>
              <th>Email</th>
              <th>Role</th>
              <th>Phone</th>
              <th>Status</th>
              <th>Created</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $user): ?>
              <tr>
                <td>
                  <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:32px;height:32px;border-radius:999px;background:#0066cc;color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;">
                      <?php echo strtoupper(substr($user['last_name'] ?? $user['first_name'] ?? $user['username'], 0, 1)); ?>
                    </div>
                    <div><?php
                      $fullname = trim((($user['last_name'] ?? '') ? ($user['last_name'] . ',') : '') . ' ' . ($user['first_name'] ?? '') . ' ' . ($user['middle_name'] ?? ''));
                      $fullname = trim(preg_replace('/\s+/', ' ', $fullname));
                      echo htmlspecialchars($fullname ?: ($user['username'] ?? ''));
                    ?></div>
                  </div>
                </td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo ucfirst(str_replace('_',' ', $user['role'] ?? '')); ?></td>
                <td><?php echo htmlspecialchars($user['phoneNumber'] ?? '-'); ?></td>
                <td><?php echo htmlspecialchars($user['status'] ?? '-'); ?></td>
                <td><?php echo !empty($user['created_at']) ? date('Y-m-d', strtotime($user['created_at'])) : '-'; ?></td>
                <td>
                  <button type="button" class="open-edit-btn text-blue-600" 
                    data-id="<?php echo $user['id'] ?? $user['user_id'] ?? ''; ?>"
                    data-first_name="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>"
                    data-middle_name="<?php echo htmlspecialchars($user['middle_name'] ?? ''); ?>"
                    data-last_name="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>"
                    data-email="<?php echo htmlspecialchars($user['email'] ?? ''); ?>"
                    data-phone="<?php echo htmlspecialchars($user['phoneNumber'] ?? ''); ?>"
                    data-role="<?php echo htmlspecialchars($user['role'] ?? ''); ?>"
                    data-status="<?php echo htmlspecialchars($user['status'] ?? ''); ?>"
                  >Edit</button>
                  &nbsp;|&nbsp;
                  <a href="index.php?page=users-delete&id=<?php echo $user['id'] ?? $user['user_id'] ?? ''; ?>" onclick="return confirm('Delete this user?');" class="text-red-600">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="text-center py-12">
        <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path d="M12 4.354a4 4 0 110 5.292M15 12H9m6 0a6 6 0 11-12 0 6 6 0 0112 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
        </svg>
        <p class="text-gray-600 text-lg font-medium">No users found</p>
        <p class="text-gray-500 text-sm">Start by creating a new user</p>
        <a href="index.php?page=users-add" class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-200">
          Create First User
        </a>
      </div>
    <?php endif; ?>
  </div>
</div>

<style>
  table tbody tr:hover {
    background-color: #f9fafb;
  }
</style>

<!-- DataTables scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    if (window.jQuery && typeof jQuery.fn.DataTable === 'function') {
      jQuery('#usersTable').DataTable({
        responsive: true,
        pageLength: 10,
        lengthChange: false,
        searching: true,
        ordering: true,
        columnDefs: [ { orderable: false, targets: -1 } ],
        language: { search: "Filter:" }
      });
    }
  });
</script>

<!-- Edit User Modal -->
<div id="editUserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
  <div class="bg-white rounded-lg w-11/12 md:w-2/3 lg:w-1/2 p-6">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-lg font-medium">Edit User</h3>
      <button id="closeEditModal" class="text-gray-500 hover:text-gray-700">Close</button>
    </div>
    <form id="editUserForm" method="POST" action="">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Username removed; users are identified by email -->
        <div>
          <label class="block text-sm font-medium text-gray-700">Password (leave blank to keep)</label>
          <input type="password" name="password" id="edit_password" class="mt-1 block w-full border rounded px-3 py-2">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">First name</label>
          <input type="text" name="first_name" id="edit_first_name" class="mt-1 block w-full border rounded px-3 py-2" required>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Middle name</label>
          <input type="text" name="middle_name" id="edit_middle_name" class="mt-1 block w-full border rounded px-3 py-2">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Last name</label>
          <input type="text" name="last_name" id="edit_last_name" class="mt-1 block w-full border rounded px-3 py-2" required>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Email</label>
          <input type="email" name="email" id="edit_email" class="mt-1 block w-full border rounded px-3 py-2">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Phone</label>
          <input type="text" name="phone" id="edit_phone" class="mt-1 block w-full border rounded px-3 py-2">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Role</label>
          <select name="role" id="edit_role" class="mt-1 block w-full border rounded px-3 py-2">
            <option value="owner">Owner</option>
            <option value="pm">PM</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Status</label>
          <input type="text" name="status" id="edit_status" class="mt-1 block w-full border rounded px-3 py-2">
        </div>
      </div>
      <div class="mt-4 flex justify-end gap-2">
        <button type="button" id="cancelEdit" class="px-4 py-2 bg-gray-200 rounded">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('editUserModal');
    const form = document.getElementById('editUserForm');

    function openModalWithData(data) {
      // set form action
      form.action = 'index.php?page=admin_user_edit&id=' + encodeURIComponent(data.id);
      const setIf = (id, value) => { const el = document.getElementById(id); if (el) el.value = value; };
      setIf('edit_first_name', data.first_name || '');
      setIf('edit_middle_name', data.middle_name || '');
      setIf('edit_last_name', data.last_name || '');
      setIf('edit_email', data.email || '');
      setIf('edit_phone', data.phone || '');
      setIf('edit_role', data.role || '');
      setIf('edit_status', data.status || '');
      setIf('edit_password', '');
      modal.classList.remove('hidden');
      modal.style.display = 'flex';
    }

    // Use document-level delegation so it works regardless of DataTables redraws
    document.addEventListener('click', function(e) {
      const btn = e.target.closest && e.target.closest('.open-edit-btn');
      if (!btn) return;
      console.log('open-edit clicked', btn.dataset && btn.dataset.id);
      const d = btn.dataset;
      openModalWithData({
        id: d.id,
        first_name: d.first_name,
        middle_name: d.middle_name,
        last_name: d.last_name,
        email: d.email,
        phone: d.phone,
        role: d.role,
        status: d.status
      });
    });

    function closeModal() {
      modal.classList.add('hidden');
      modal.style.display = 'none';
    }

    document.getElementById('closeEditModal').addEventListener('click', closeModal);
    document.getElementById('cancelEdit').addEventListener('click', closeModal);
    modal.addEventListener('click', function(e) {
      if (e.target === modal) closeModal();
    });
  });
</script>

    </div>
  </div>
</div>
</body>
</html>