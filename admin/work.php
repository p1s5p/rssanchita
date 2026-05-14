<?php include 'inc/header.php'; 
require_once '../config/db.php';

$stmt = $pdo->query("SELECT * FROM work ORDER BY display_order ASC");
$works = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="fade-in">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="display-6 fw-bold mb-1">Work Management</h1>
            <p class="text-muted small mb-0">Control your project portfolio and featured research cases.</p>
        </div>
        <a href="work-edit.php" class="btn btn-premium d-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i>
            <span>Add New Case Study</span>
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-12">
            <div class="admin-card">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Project</th>
                                <th>Category</th>
                                <th>Featured</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($works as $work): ?>
                            <tr>
                                <td class="opacity-30 fw-bold">#<?php echo $work['display_order']; ?></td>
                                <td>
                                    <?php if($work['status'] == 'published'): ?>
                                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-3">Live</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-20 px-3">Draft</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($work['title']); ?></div>
                                    <div class="small opacity-50 mt-1"><?php echo htmlspecialchars($work['client_name']); ?></div>
                                </td>
                                <td><span class="small text-muted"><?php echo htmlspecialchars($work['category']); ?></span></td>
                                <td>
                                    <?php if($work['is_featured']): ?>
                                        <i class="bi bi-star-fill text-warning"></i>
                                    <?php else: ?>
                                        <i class="bi bi-star text-muted opacity-20"></i>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="work-edit.php?id=<?php echo $work['id']; ?>" class="btn btn-sm btn-dark rounded-circle"><i class="bi bi-pencil"></i></a>
                                        <button class="btn btn-sm btn-dark rounded-circle" onclick="deleteItem('work', <?php echo $work['id']; ?>)"><i class="bi bi-trash text-danger"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>

                            <?php if (empty($works)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 opacity-50">No research works found in architecture.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function deleteItem(type, id) {
    if(confirm('Are you sure you want to delete this ' + type + '? This action is irreversible.')) {
        window.location.href = 'process-' + type + '.php?action=delete&id=' + id;
    }
}
</script>

<?php include 'inc/footer.php'; ?>
