<?php include 'inc/header.php'; 
require_once '../config/db.php';

$id = $_GET['id'] ?? null;
$insight = [
    'title' => '', 'subtitle' => '', 'slug' => '', 'category' => 'Analysis', 
    'summary' => '', 'content' => '', 'topics' => '', 'reading_time' => 5,
    'is_featured' => 0, 'status' => 'draft', 'seo_title' => '', 'seo_description' => ''
];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM insights WHERE id = ?");
    $stmt->execute([$id]);
    $insight = $stmt->fetch() ?: $insight;
}
?>

<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<div class="fade-in">
    <form action="process-insight.php" method="POST" enctype="multipart/form-data">
        <?php csrf_input(); ?>
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <a href="insights.php" class="text-muted small text-decoration-none mb-2 d-block"><i class="bi bi-arrow-left"></i> Back to Publishing Center</a>
                <h1 class="display-6 fw-bold mb-1"><?php echo $id ? 'Edit Research Insight' : 'Compose New Insight'; ?></h1>
            </div>
            <div class="d-flex gap-3">
                <select name="status" class="form-select bg-dark border-white border-opacity-10 text-main rounded-pill px-4">
                    <option value="draft" <?php echo $insight['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                    <option value="published" <?php echo $insight['status'] == 'published' ? 'selected' : ''; ?>>Publish Now</option>
                </select>
                <button type="submit" class="btn btn-premium px-5">Archive Intelligence</button>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Editorial Canvas -->
                <div class="admin-card mb-4" style="border: none; background: transparent; padding: 0;">
                    <div class="mb-4">
                        <input type="text" name="title" class="form-control h1-input mb-2" value="<?php echo htmlspecialchars($insight['title']); ?>" placeholder="Article Title..." required autofocus>
                        <input type="text" name="subtitle" class="form-control subtitle-input" value="<?php echo htmlspecialchars($insight['subtitle']); ?>" placeholder="Subtitle / Dek (Optional)">
                    </div>
                    
                    <div class="editor-wrap">
                        <div id="editor-container" style="height: 700px; color: #fff; font-size: 1.25rem;">
                            <?php echo $insight['content']; ?>
                        </div>
                        <input type="hidden" name="content" id="article_content">
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Publishing Attributes -->
                <div class="admin-card mb-4">
                    <h5 class="fw-bold mb-4">Editorial Control</h5>
                    <div class="mb-4">
                        <label class="small text-muted text-uppercase fw-bold mb-2">Featured Image</label>
                        <input type="file" name="featured_image" class="form-control bg-dark border-white border-opacity-10 text-main mb-2">
                        <?php if($insight['featured_image']): ?>
                            <img src="../<?php echo $insight['featured_image']; ?>" class="img-fluid rounded mt-2 border border-white border-opacity-10">
                        <?php endif; ?>
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted text-uppercase fw-bold mb-2">Category</label>
                        <select name="category" class="form-select bg-dark border-white border-opacity-10 text-main">
                            <option value="Analysis" <?php echo $insight['category'] == 'Analysis' ? 'selected' : ''; ?>>Analysis</option>
                            <option value="Research Note" <?php echo $insight['category'] == 'Research Note' ? 'selected' : ''; ?>>Research Note</option>
                            <option value="Essay" <?php echo $insight['category'] == 'Essay' ? 'selected' : ''; ?>>Essay</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted text-uppercase fw-bold mb-2">Topic Tags</label>
                        <input type="text" name="topics" class="form-control bg-dark border-white border-opacity-10 text-main" value="<?php echo htmlspecialchars($insight['topics']); ?>" placeholder="AI, Deepfakes, Policy">
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted text-uppercase fw-bold mb-2">Est. Reading Time (min)</label>
                        <input type="number" name="reading_time" class="form-control bg-dark border-white border-opacity-10 text-main" value="<?php echo $insight['reading_time']; ?>">
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured_insight" <?php echo $insight['is_featured'] ? 'checked' : ''; ?>>
                        <label class="form-check-label small fw-bold text-uppercase" for="is_featured_insight">Sticky / Featured Article</label>
                    </div>
                </div>

                <!-- SEO Architecture -->
                <div class="admin-card mb-4">
                    <h5 class="fw-bold mb-4">SEO Architecture</h5>
                    <div class="mb-4">
                        <label class="small text-muted text-uppercase fw-bold mb-2">Custom Slug</label>
                        <input type="text" name="slug" class="form-control bg-dark border-white border-opacity-10 text-main" value="<?php echo htmlspecialchars($insight['slug']); ?>" placeholder="auto-generated">
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted text-uppercase fw-bold mb-2">SEO Title</label>
                        <input type="text" name="seo_title" class="form-control bg-dark border-white border-opacity-10 text-main" value="<?php echo htmlspecialchars($insight['seo_title']); ?>">
                    </div>
                    <div class="mb-0">
                        <label class="small text-muted text-uppercase fw-bold mb-2">Meta Description</label>
                        <textarea name="seo_description" rows="3" class="form-control bg-dark border-white border-opacity-10 text-main"><?php echo htmlspecialchars($insight['seo_description']); ?></textarea>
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
        placeholder: 'Begin your research narrative...',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                ['blockquote', 'code-block'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['link', 'image', 'video'],
                ['clean']
            ]
        }
    });

    document.querySelector('form').onsubmit = function() {
        var content = document.querySelector('#article_content');
        content.value = quill.root.innerHTML;
    };
</script>

<style>
    .ql-toolbar.ql-snow { border: none; background: rgba(255,255,255,0.02); border-radius: 12px 12px 0 0; border: 1px solid rgba(255,255,255,0.08); }
    .ql-container.ql-snow { border: 1px solid rgba(255,255,255,0.08); border-top: none; border-radius: 0 0 12px 12px; }
    .ql-editor { line-height: 1.8; padding: 2rem; }
    .h1-input { font-size: 3.5rem; font-weight: 800; border: none !important; padding: 0 !important; background: transparent !important; color: #fff !important; }
    .subtitle-input { font-size: 1.5rem; font-weight: 300; border: none !important; padding: 0 !important; background: transparent !important; color: rgba(255,255,255,0.5) !important; margin-bottom: 2rem; }
    .h1-input:focus, .subtitle-input:focus { box-shadow: none !important; }
</style>

<?php include 'inc/footer.php'; ?>
