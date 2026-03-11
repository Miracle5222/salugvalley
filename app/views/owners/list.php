<?php include __DIR__ . '/../layout/header.php'; ?>
<div class="flex">
  <?php include __DIR__ . '/../layout/sidebar.php'; ?>

  <div class="flex-1 p-6 bg-gray-50 overflow-auto">
    <div class="max-w-6xl mx-auto bg-white rounded-lg shadow-md">
      <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 rounded-t-lg">
        <h1 class="text-2xl font-bold text-white">Owners Management</h1>
        <p class="text-blue-100 text-sm mt-1">View and manage all system owners</p>
      </div>

      <div class="p-6">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded flex items-center gap-3">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
              </svg>
              <span><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></span>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded flex items-center gap-3">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
              </svg>
              <span><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></span>
            </div>
        <?php endif; ?>

        <!-- Add Owner Button -->
        <div class="mb-6 flex justify-between items-center">
          <div class="text-gray-600">
            <p class="text-sm">Total Owners: <span class="font-bold text-lg text-blue-600"><?php echo count($owners ?? []); ?></span></p>
          </div>
          <a href="index.php?page=owners-add" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
            </svg>
            Add New Owner
          </a>
        </div>

        <?php if (!empty($owners)): ?>
          <div class="overflow-x-auto">
            <table class="w-full border-collapse" style="width:100%">
              <thead>
                <tr class="bg-gray-100 border-b">
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">ID</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Name</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Email</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Phone</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Address</th>
                  <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                  <th class="px-4 py-3 text-center font-semibold text-gray-700">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($owners as $owner): ?>
                    <tr class="border-b hover:bg-gray-50">
                      <td class="px-4 py-3 text-gray-800"><?php echo htmlspecialchars($owner['ownerID']); ?></td>
                      <td class="px-4 py-3 text-gray-800">
                        <div style="display:flex;align-items:center;gap:10px;">
                          <div style="width:32px;height:32px;border-radius:999px;background:#0066cc;color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;">
                            <?php echo strtoupper(substr($owner['owner_name'], 0, 1)); ?>
                          </div>
                          <div><?php echo htmlspecialchars($owner['owner_name']); ?></div>
                        </div>
                      </td>
                      <td class="px-4 py-3 text-gray-800"><?php echo htmlspecialchars($owner['email']); ?></td>
                      <td class="px-4 py-3 text-gray-800"><?php echo htmlspecialchars($owner['phone_number'] ?? '-'); ?></td>
                      <td class="px-4 py-3 text-gray-800"><?php echo htmlspecialchars($owner['address'] ?? '-'); ?></td>
                      <td class="px-4 py-3">
                        <span class="px-3 py-1 rounded-full text-sm font-semibold <?php echo ($owner['status'] === 'active') ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                          <?php echo htmlspecialchars(ucfirst($owner['status'])); ?>
                        </span>
                      </td>
                      <td class="px-4 py-3 text-center">
                        <a href="index.php?page=owners-edit&id=<?php echo $owner['ownerID']; ?>" class="text-blue-600 hover:text-blue-800 font-medium inline-block mr-3">Edit</a>
                        <a href="index.php?page=owners-delete&id=<?php echo $owner['ownerID']; ?>" class="text-red-600 hover:text-red-800 font-medium" onclick="return confirm('Are you sure you want to delete this owner?');">Delete</a>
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
            <p class="text-gray-600 text-lg font-medium">No owners found</p>
            <p class="text-gray-500 text-sm">Start by creating a new owner</p>
            <a href="index.php?page=owners-add" class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-200">
              Create First Owner
            </a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>
