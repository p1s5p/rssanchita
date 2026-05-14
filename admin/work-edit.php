<?php include 'inc/header.php'; 
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
$work = [
    'title' => '', 'subtitle' => '', 'slug' => '', 'category' => '', 
    'client_name' => '', 'short_description' => '', 'full_content' => '',
    'problem' => '', 'strategy' => '', 'outcome' => '',
    'cta_text' => 'View Case Study', 'cta_url' => '', 'is_featured' => 0,
    'status' => 'draft', 'seo_title' => '', 'seo_description' => ''
];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM work WHERE id = ?");
    $stmt->execute([$id]);
    $work = $stmt->fetch() ?: $work;
}
?>

<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<div class="fade-in">
    <form action="process-work.php" method="POST" enctype="multipart/form-data">
        <?php csrf_input(); ?>
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <a href="work.php" class="text-muted small text-decoration-none mb-2 d-block"><i class="bi bi-arrow-left"></i> Back to Archive</a>
                <h1 class="display-6 fw-bold mb-1"><?php echo $id ? 'Edit Case Study' : 'New Case Study'; ?></h1>
            </div>
            <div class="d-flex gap-3">
                <select name="status" class="form-select bg-dark border-white border-opacity-10 text-main rounded-pill px-4">
                    <option value="draft" <?php echo $work['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                    <option value="published" <?php echo $work['status'] == 'published' ? 'selected' : ''; ?>>Published</option>
                </select>
                <button type="submit" class="btn btn-premium px-5">Save Intelligence</button>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Content Section -->
                <div class="admin-card mb-4">
                    <h5 class="fw-bold mb-4">Core Narrative</h5>
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="small text-muted text-uppercase fw-bold mb-2">Project Title</label>
                            <input type="text" name="title" class="form-control bg-dark border-white border-opacity-10 text-main h1-input" value="<?php echo htmlspecialchars($work['title']); ?>" required>
                        </div>
                        <div class="col-md-12">
                            <label class="small text-muted text-uppercase fw-bold mb-2">Subtitle / Dek</label>
                            <input type="text" name="subtitle" class="form-control bg-dark border-white border-opacity-10 text-main" value="<?php echo htmlspecialchars($work['subtitle']); ?>">
                        </div>
                        <div class="col-md-12 mt-5">
                            <label class="small text-muted text-uppercase fw-bold mb-2">Full Case Study Narrative</label>
                            <div id="editor-container" style="height: 500px; color: #fff;">
                                <?php echo $work['full_content']; ?>
                            </div>
                            <input type="hidden" name="full_content" id="full_content">
                        </div>
                    </div>
                </div>

                <!-- Detailed Breakdown -->
                <div class="admin-card mb-4">
                    <h5 class="fw-bold mb-4">The Challenge, Strategy & Outcome</h5>
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="small text-muted text-uppercase fw-bold mb-2">Problem Statement</label>
                            <textarea name="problem" rows="4" class="form-control bg-dark border-white border-opacity-10 text-main"><?php echo htmlspecialchars($work['problem']); ?></textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="small text-muted text-uppercase fw-bold mb-2">Strategic Framework</label>
                            <textarea name="strategy" rows="4" class="form-control bg-dark border-white border-opacity-10 text-main"><?php echo htmlspecialchars($work['strategy']); ?></textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="small text-muted text-uppercase fw-bold mb-2">Quantifiable Outcome</label>
                            <textarea name="outcome" rows="4" class="form-control bg-dark border-white border-opacity-10 text-main"><?php echo htmlspecialchars($work['outcome']); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Attributes -->
                <div class="admin-card mb-4">
                    <h5 class="fw-bold mb-4">Metadata</h5>
                    <div class="mb-4">
                        <label class="small text-muted text-uppercase fw-bold mb-2">Featured Image</label>
                        <input type="file" name="featured_image" class="form-control bg-dark border-white border-opacity-10 text-main mb-2">
                        <?php if($work['featured_image']): ?>
                            <img src="../<?php echo $work['featured_image']; ?>" class="img-fluid rounded mt-2 border border-white border-opacity-10">
                        <?php endif; ?>
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted text-uppercase fw-bold mb-2">Category</label>
                        <input type="text" name="category" class="form-control bg-dark border-white border-opacity-10 text-main" value="<?php echo htmlspecialchars($work['category']); ?>">
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted text-uppercase fw-bold mb-2">Client / Organization</label>
                        <input type="text" name="client_name" class="form-control bg-dark border-white border-opacity-10 text-main" value="<?php echo htmlspecialchars($work['client_name']); ?>">
                    </div>
                    <div class="form-check form-switch mt-4">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" <?php echo $work['is_featured'] ? 'checked' : ''; ?>>
                        <label class="form-check-label small fw-bold text-uppercase" for="is_featured">Featured on Homepage</label>
                    </div>
                </div>

                <!-- SEO -->
                <div class="admin-card mb-4">
                    <h5 class="fw-bold mb-4">Search Engine Architecture</h5>
                    <div class="mb-4">
                        <label class="small text-muted text-uppercase fw-bold mb-2">Custom Slug</label>
                        <input type="text" name="slug" class="form-control bg-dark border-white border-opacity-10 text-main" value="<?php echo htmlspecialchars($work['slug']); ?>" placeholder="auto-generated-if-empty">
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted text-uppercase fw-bold mb-2">SEO Title</label>
                        <input type="text" name="seo_title" class="form-control bg-dark border-white border-opacity-10 text-main" value="<?php echo htmlspecialchars($work['seo_title']); ?>">
                    </div>
                    <div class="mb-0">
                        <label class="small text-muted text-uppercase fw-bold mb-2">Meta Description</label>
                        <textarea name="seo_description" rows="3" class="form-control bg-dark border-white border-opacity-10 text-main"><?php echo htmlspecialchars($work['seo_description']); ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    var quill = new Quill('#editor-container', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                ['blockquote', 'code-block'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['link', 'image'],
                ['clean']
            ]
        }
    });

    // On form submit, copy Quill content to hidden input
    document.querySelector('form').onsubmit = function() {
        var fullContent = document.querySelector('#full_content');
        fullContent.value = quill.root.innerHTML;
    };
</script>

<style>
    .ql-toolbar.ql-snow { border: 1px solid rgba(255,255,255,0.08); background: rgba(255,255,255,0.02); }
    .ql-container.ql-snow { border: 1px solid rgba(255,255,255,0.08); font-size: 1.1rem; }
    .ql-editor { background: rgba(0,0,0,0.1); }
    .h1-input { font-size: 2.5rem; font-weight: 800; border: none !important; padding: 0 !important; background: transparent !important; }
    .h1-input:focus { box-shadow: none !important; }
</style>

<?php include 'inc/footer.php'; ?>
