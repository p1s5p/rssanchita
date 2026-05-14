<?php include 'inc/header.php'; 
require_once '../config/db.php';

$stmt = $pdo->query("SELECT * FROM insights ORDER BY published_at DESC");
$insights = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="fade-in">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="display-6 fw-bold mb-1">Insights & Research</h1>
            <p class="text-muted small mb-0">Publish long-form research, analysis, and institutional essays.</p>
        </div>
        <a href="insights-edit.php" class="btn btn-premium d-flex align-items-center gap-2">
            <i class="bi bi-feather"></i>
            <span>Compose New Insight</span>
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-12">
            <div class="admin-card">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Article Title</th>
                                <th>Category</th>
                                <th>Published</th>
                                <th>Featured</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($insights as $insight): ?>
                            <tr>
                                <td>
                                    <?php if($insight['status'] == 'published'): ?>
                                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-3">Live</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-20 px-3">Draft</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($insight['title']); ?></div>
                                    <div class="small opacity-50 mt-1"><?php echo htmlspecialchars($insight['topics']); ?></div>
                                </td>
                                <td><span class="small text-muted"><?php echo htmlspecialchars($insight['category']); ?></span></td>
                                <td class="small opacity-50"><?php echo date('M d, Y', strtotime($insight['published_at'])); ?></td>
                                <td>
                                    <?php if($insight['is_featured']): ?>
                                        <i class="bi bi-lightning-fill text-info"></i>
                                    <?php else: ?>
                                        <i class="bi bi-lightning text-muted opacity-20"></i>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="insights-edit.php?id=<?php echo $insight['id']; ?>" class="btn btn-sm btn-dark rounded-circle"><i class="bi bi-pencil"></i></a>
                                        <button class="btn btn-sm btn-dark rounded-circle" onclick="deleteItem('insight', <?php echo $insight['id']; ?>)"><i class="bi bi-trash text-danger"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>

                            <?php if (empty($insights)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 opacity-50">No research insights published yet.</td>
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
    if(confirm('Are you sure you want to delete this ' + type + '?')) {
        window.location.href = 'process-' + type + '.php?action=delete&id=' + id;
    }
}
</script>

<?php include 'inc/footer.php'; ?>
