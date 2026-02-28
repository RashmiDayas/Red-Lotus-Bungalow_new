<h2>Website Settings</h2>
<div class="card mt-4 p-4" style="max-width: 800px;">
    <form method="POST">
        <h5 class="text-gold mb-3">Vibe Section</h5>
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="vibe_title" class="form-control" value="<?= getSetting('vibe_title') ?>">
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="vibe_desc" class="form-control" rows="3"><?= getSetting('vibe_desc') ?></textarea>
        </div>
        <div class="mb-3">
            <label>Features List (Comma Separated)</label>
            <input type="text" name="vibe_features" class="form-control" value="<?= getSetting('vibe_features') ?>">
        </div>
        
        <hr class="border-secondary my-4" style="color: #f8f7f5;">
        
        <h5 class="text-gold mb-3" style="color: #f8f7f5;">Contact & Footer</h5>
        <div class="mb-3">
            <label>Footer Text</label>
            <textarea name="footer_text" class="form-control" rows="2"><?= getSetting('footer_text') ?></textarea>
        </div>
        <button type="submit" name="save_settings" class="btn btn-gold" style="color: #f8f7f5;">Save Changes</button>
    </form>
</div>

<?php
function getSetting($key) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $res = $stmt->fetch();
    return $res ? $res['setting_value'] : '';
}

if (isset($_POST['save_settings'])) {
    $keys = ['vibe_title', 'vibe_desc', 'vibe_features', 'footer_text'];
    foreach ($keys as $key) {
        $val = $_POST[$key];
        $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
        $stmt->execute([$val, $key]);
    }
    echo "<div class='alert alert-success mt-3'>Settings Saved!</div>";
}
?>