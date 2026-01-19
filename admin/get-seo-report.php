<?php
session_start();
require_once '../includes/session_security.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>Invalid report ID</p>";
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM seo_reports WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p>Report not found</p>";
    exit;
}

$report = $result->fetch_assoc();
$stmt->close();

// Format score class
$score_class = '';
if ($report['score'] >= 80) {
    $score_class = 'score-good';
} elseif ($report['score'] >= 50) {
    $score_class = 'score-medium';
} else {
    $score_class = 'score-bad';
}

// Format suggestions
$suggestions = explode("\n", $report['suggestion']);
?>

<div class="report-header">
    <div class="score <?php echo $score_class; ?>" style="float: right; margin-left: 20px;">
        <?php echo $report['score']; ?>
    </div>
    <h3><?php echo htmlspecialchars($report['meta_title'] ?: 'No Title'); ?></h3>
    <p><a href="<?php echo htmlspecialchars($report['url']); ?>" target="_blank"><?php echo htmlspecialchars($report['url']); ?></a></p>
    <p><small>Analyzed on: <?php echo date('F j, Y, g:i a', strtotime($report['created_at'])); ?></small></p>
</div>

<div class="report-section">
    <h4>Meta Information</h4>
    <p>
        <span class="label">Title:</span> 
        <?php echo htmlspecialchars($report['meta_title'] ?: 'Not found'); ?>
        <small>(<?php echo strlen($report['meta_title']); ?> characters)</small>
    </p>
    <p>
        <span class="label">Description:</span> 
        <?php echo htmlspecialchars($report['meta_description'] ?: 'Not found'); ?>
        <small>(<?php echo strlen($report['meta_description']); ?> characters)</small>
    </p>
    <p>
        <span class="label">H1 Tag:</span> 
        <?php echo htmlspecialchars($report['h1_tag'] ?: 'Not found'); ?>
    </p>
</div>

<div class="report-section">
    <h4>Content Analysis</h4>
    <p>
        <span class="label">Word Count:</span> 
        <?php echo $report['word_count']; ?> words
        <?php if ($report['word_count'] < 300): ?>
            <span style="color: #ff0000;">(Too thin, aim for at least 300 words)</span>
        <?php elseif ($report['word_count'] >= 300 && $report['word_count'] < 600): ?>
            <span style="color: #ffa500;">(Acceptable, but could be improved)</span>
        <?php else: ?>
            <span style="color: #00ff00;">(Good content length)</span>
        <?php endif; ?>
    </p>
    <p>
        <span class="label">Keywords:</span> 
        <?php echo htmlspecialchars($report['keywords'] ?: 'No keywords detected'); ?>
    </p>
</div>

<div class="report-section">
    <h4>Technical Factors</h4>
    <p>
        <span class="label">Load Time:</span> 
        <?php echo round($report['load_time'], 2); ?> seconds
        <?php if ($report['load_time'] > 3): ?>
            <span style="color: #ff0000;">(Slow, aim for under 3 seconds)</span>
        <?php elseif ($report['load_time'] > 1.5): ?>
            <span style="color: #ffa500;">(Acceptable, but could be improved)</span>
        <?php else: ?>
            <span style="color: #00ff00;">(Good load time)</span>
        <?php endif; ?>
    </p>
    <p>
        <span class="label">Mobile Friendly:</span> 
        <?php if ($report['mobile_friendly']): ?>
            <span style="color: #00ff00;">Yes</span>
        <?php else: ?>
            <span style="color: #ff0000;">No</span>
        <?php endif; ?>
    </p>
</div>

<div class="report-section suggestions">
    <h4>Improvement Suggestions</h4>
    <?php if (count($suggestions) > 0 && !empty($suggestions[0])): ?>
        <ul>
            <?php foreach ($suggestions as $suggestion): ?>
                <li><?php echo htmlspecialchars($suggestion); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No suggestions - this page is well optimized!</p>
    <?php endif; ?>
</div>

<div class="report-actions" style="margin-top: 20px; text-align: right;">
    <a href="?delete=<?php echo $report['id']; ?>" class="btn btn-danger" style="background-color: rgba(255, 0, 0, 0.2); color: #ff0000; padding: 8px 15px; border-radius: 4px; text-decoration: none;" onclick="return confirm('Are you sure you want to delete this report?')">
        <i class="fas fa-trash"></i> Delete Report
    </a>
</div>