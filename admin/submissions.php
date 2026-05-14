<?php include 'inc/header.php'; 
require_once '../config/db.php';

$stmt = $pdo->query("SELECT * FROM contact_submissions ORDER BY submitted_at DESC");
$submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="fade-in">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="display-6 fw-bold mb-1">Inbox</h1>
            <p class="text-muted small mb-0">Manage incoming inquiries and research collaborations.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-12">
            <div class="admin-card">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>From</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($submissions as $sub): ?>
                            <tr>
                                <td class="small"><?php echo date('M d, Y H:i', strtotime($sub['submitted_at'])); ?></td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($sub['name']); ?></div>
                                    <div class="small opacity-50"><?php echo htmlspecialchars($sub['email']); ?></div>
                                </td>
                                <td><span class="badge bg-dark border border-white border-opacity-10 px-2 py-1"><?php echo htmlspecialchars($sub['subject']); ?></span></td>
                                <td class="small opacity-70">
                                    <?php echo mb_strimwidth(htmlspecialchars($sub['message']), 0, 100, "..."); ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-dark rounded-circle" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $sub['id']; ?>"><i class="bi bi-eye"></i></button>
                                        <button class="btn btn-sm btn-dark rounded-circle"><i class="bi bi-trash text-danger"></i></button>
                                    </div>
                                </td>
                            </tr>

                            <!-- View Modal -->
                            <div class="modal fade" id="viewModal<?php echo $sub['id']; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content bg-dark text-main border-white border-opacity-10">
                                        <div class="modal-header border-white border-opacity-5">
                                            <h5 class="modal-title fw-bold"><?php echo htmlspecialchars($sub['subject']); ?></h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-4">
                                                <label class="small text-muted text-uppercase fw-bold tracking-widest d-block mb-1">Sender</label>
                                                <p class="mb-0 fw-bold"><?php echo htmlspecialchars($sub['name']); ?> (<?php echo htmlspecialchars($sub['email']); ?>)</p>
                                                <span class="small opacity-50"><?php echo $sub['submitted_at']; ?></span>
                                            </div>
                                            <div>
                                                <label class="small text-muted text-uppercase fw-bold tracking-widest d-block mb-1">Message</label>
                                                <p class="opacity-80"><?php echo nl2br(htmlspecialchars($sub['message'])); ?></p>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-white border-opacity-5">
                                            <a href="mailto:<?php echo $sub['email']; ?>" class="btn btn-premium btn-sm px-4">Reply via Email</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>

                            <?php if (empty($submissions)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 opacity-50">No submissions found.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>
