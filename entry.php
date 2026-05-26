<?php
require_once 'header.php';
?>
<?php

$successMsg = '';
$errorMsg   = '';

// Default values
$peopleId      = '';
$centerId      = '';
$areaId        = '';
$categoryId    = '';
$names         = [''];
$mobileNumbers = [''];
$entryDate     = date('Y-m-d');
$remarksArr    = [''];
$entryCount    = 1;

$action     = $_POST['action'] ?? '';
$isGenerate = $action === 'generate';
$isSave     = $action === 'save';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peopleId      = trim($_POST['people_id']    ?? '');
    $centerId      = trim($_POST['center_id']    ?? '');
    $areaId        = trim($_POST['area_id']      ?? '');
    $categoryId    = trim($_POST['category_id']  ?? '');
    $duration      = trim($_POST['duration']     ?? '');
    $entryCount    = max(1, intval($_POST['entry_count'] ?? 1));
    $names         = $_POST['name']              ?? [];
    $mobileNumbers = $_POST['mobile_number']     ?? [];
    $remarksArr    = $_POST['remarks']           ?? [];
    $entryDate     = trim($_POST['entry_date']   ?? date('Y-m-d'));

    if ($isGenerate) {
        // Sirf fields retain karo, koi validation nahi
    } elseif ($isSave) {
        if (empty($peopleId) || empty($centerId) || empty($categoryId)) {
            $errorMsg = "Please select all required dropdown fields (People, Center, Category).";
        } elseif (empty($entryDate)) {
            $errorMsg = "Please select a valid entry date.";
        } else {
            try {
                // ── Ek unique batch_id generate karo is submit session ke liye ──
                $batchId = bin2hex(random_bytes(16));

                $stmt = $pdo->prepare("
                    INSERT INTO entries
                        (batch_id, people_id, center_id, area_id, category_id,
                         name, mobile_number, entry_date, duration, remarks)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");

                for ($i = 0; $i < $entryCount; $i++) {
                    $name    = trim($names[$i]         ?? '');
                    $mobile  = trim($mobileNumbers[$i] ?? '');
                    $remarks = $remarksArr[$i]          ?? '';

                    if (empty($name)) {
                        $errorMsg = "Entry " . ($i + 1) . ": Name is required.";
                        break;
                    }
                    if (empty($mobile) || !preg_match('/^[0-9]{10}$/', $mobile)) {
                        $errorMsg = "Entry " . ($i + 1) . ": Mobile number must be a valid 10-digit number.";
                        break;
                    }

                    $stmt->execute([
                        $batchId,
                        $peopleId,
                        $centerId,
                        $areaId !== '' ? $areaId : null,
                        $categoryId,
                        $name,
                        $mobile,
                        $entryDate,
                        $duration,
                        $remarks,
                    ]);
                }

                if (empty($errorMsg)) {
                    $successMsg    = "Data entry submitted successfully!";
                    $peopleId      = $centerId = $areaId = $categoryId = '';
                    $entryCount    = 1;
                    $names         = [''];
                    $mobileNumbers = [''];
                    $remarksArr    = [''];
                    $entryDate     = date('Y-m-d');
                }
            } catch (PDOException $e) {
                $errorMsg = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>
<?php
try {
    $peopleList     = $pdo->query("SELECT * FROM masters_people     ORDER BY name ASC")->fetchAll();
    $centersList    = $pdo->query("SELECT * FROM masters_centers    ORDER BY name ASC")->fetchAll();
    $areasList      = $pdo->query("SELECT * FROM masters_areas      ORDER BY name ASC")->fetchAll();
    $categoriesList = $pdo->query("SELECT * FROM masters_categories ORDER BY name ASC")->fetchAll();
} catch (PDOException $e) {
    die("Error loading dropdown data: " . $e->getMessage());
}

$hasMasterData = !empty($peopleList) && !empty($centersList) && !empty($categoriesList);
?>

<div class="page-header">
    <h1><i class="fa-solid fa-file-pen"></i> New Data Entry</h1>
    <p>Record a new entry with details and classifications</p>
</div>

<?php if (!empty($successMsg)): ?>
    <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i>
        <span><?php echo sanitize($successMsg); ?></span>
    </div>
<?php endif; ?>

<?php if (!empty($errorMsg)): ?>
    <div class="alert alert-error">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span><?php echo sanitize($errorMsg); ?></span>
    </div>
<?php endif; ?>

<?php if (!$hasMasterData): ?>
    <div class="glass-card" style="border-left: 4px solid var(--error);">
        <h3 style="color:#f87171; margin-bottom:0.5rem;">
            <i class="fa-solid fa-triangle-exclamation"></i> Master Data Missing!
        </h3>
        <p style="margin-bottom:1rem; color:var(--text-secondary);">
            Before you can record data entries, you must add at least one item under People, Center, and Category.
        </p>
        <a href="create_master.php" class="btn btn-accent">
            <i class="fa-solid fa-circle-plus"></i> Go to Create New Page
        </a>
    </div>
<?php else: ?>

<div class="glass-card">
    <h2 class="card-title">
        <i class="fa-solid fa-circle-info"></i> Entry Form
    </h2>

    <form action="entry.php" method="POST" id="entryForm">

        <!-- ── ROW 1 : 4 Dropdowns ── -->
        <div class="grid-4" style="margin-bottom:1.5rem;">

            <div class="form-group">
                <label class="form-label" for="people_id">
                    People <span style="color:var(--error);">*</span>
                </label>
                <select id="people_id" name="people_id" class="form-control" style="color:#ffffff;" required>
                    <option value="" style="color:#ffffff;background-color:#2d4a2d;">-- Select Person --</option>
                    <?php foreach ($peopleList as $p): ?>
                        <option value="<?php echo $p['id']; ?>"
                            style="color:#ffffff;background-color:#2d4a2d;"
                            <?php echo $peopleId == $p['id'] ? 'selected' : ''; ?>>
                            <?php echo sanitize($p['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="center_id">
                    Center <span style="color:var(--error);">*</span>
                </label>
                <select id="center_id" name="center_id" class="form-control" style="color:#ffffff;" required>
                    <option value="" style="color:#ffffff;background-color:#2d4a2d;">-- Select Center --</option>
                    <?php foreach ($centersList as $c): ?>
                        <option value="<?php echo $c['id']; ?>"
                            style="color:#ffffff;background-color:#2d4a2d;"
                            <?php echo $centerId == $c['id'] ? 'selected' : ''; ?>>
                            <?php echo sanitize($c['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="area_id">Area</label>
                <select id="area_id" name="area_id" class="form-control" style="color:#ffffff;">
                    <option value="" style="color:#ffffff;background-color:#2d4a2d;">-- Select Area --</option>
                    <?php foreach ($areasList as $a): ?>
                        <option value="<?php echo $a['id']; ?>"
                            style="color:#ffffff;background-color:#2d4a2d;"
                            <?php echo $areaId == $a['id'] ? 'selected' : ''; ?>>
                            <?php echo sanitize($a['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="category_id">
                    Category <span style="color:var(--error);">*</span>
                </label>
                <select id="category_id" name="category_id" class="form-control" style="color:#ffffff;" required>
                    <option value="" style="color:#ffffff;background-color:#2d4a2d;">-- Select Category --</option>
                    <?php foreach ($categoriesList as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"
                            style="color:#ffffff;background-color:#2d4a2d;"
                            <?php echo $categoryId == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo sanitize($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div><!-- /grid-4 -->

        <!-- ── ROW 2 : Entry Count + Go + Date + Duration ── -->
        <div style="display:flex; align-items:flex-end; gap:1.5rem; margin-bottom:1.5rem; flex-wrap:wrap;">

            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="entry_count">
                    Number of Entries <span style="color:var(--error);">*</span>
                </label>
                <div style="display:flex; align-items:center; gap:0.5rem;">
                    <input
                        type="number"
                        id="entry_count"
                        name="entry_count"
                        class="form-control"
                        min="1"
                        value="<?php echo intval($entryCount); ?>"
                        style="max-width:90px; color:#ffffff;"
                    />
                    <button type="button" class="btn btn-secondary" onclick="generateEntryFields()">
                        <i class="fa-solid fa-arrow-right"></i> Go
                    </button>
                </div>
            </div>

            <div class="form-group" style="margin-bottom:0; min-width:160px; flex:0 0 160px;">
                <label class="form-label" for="entry_date">
                    Entry Date <span style="color:var(--error);">*</span>
                </label>
                <input
                    type="date"
                    id="entry_date"
                    name="entry_date"
                    class="form-control"
                    value="<?php echo htmlspecialchars($entryDate); ?>"
                    style="color:#ffffff; width:100%; box-sizing:border-box; display:block;"
                    required
                />
            </div>

            <div class="form-group" style="margin-bottom:0; min-width:190px; flex:0 0 190px;">
                <label class="form-label" for="duration">Duration</label>
                <select id="duration" name="duration" class="form-control"
                    style="color:#ffffff; width:100%; box-sizing:border-box; display:block;">
                    <option value="" style="color:#ffffff;background-color:#2d4a2d;">-- Select Duration --</option>
                    <?php
                    $durations = [
                        '15 Min', '30 Min', '45 Min',
                        '1 Hour', '1 Hour 15 Min', '1 Hour 30 Min', '1 Hour 45 Min',
                        '2 Hours', '2 Hours 15 Min', '2 Hours 30 Min',
                        '3 Hours', '3 Hours Above'
                    ];
                    $selectedDuration = $_POST['duration'] ?? '';
                    foreach ($durations as $d):
                    ?>
                        <option value="<?php echo $d; ?>"
                            style="color:#ffffff;background-color:#2d4a2d;"
                            <?php echo $selectedDuration === $d ? 'selected' : ''; ?>>
                            <?php echo $d; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div><!-- /row-2 -->

        <!-- ── ROW 3 : Dynamic entry fields (JS se generate hoga) ── -->
        <div id="entryFieldsContainer">
        <?php
        // Error ke baad retain karo
        if ($isSave && !empty($errorMsg)):
            for ($i = 0; $i < $entryCount; $i++):
                $nameVal    = htmlspecialchars($names[$i] ?? '');
                $mobileVal  = htmlspecialchars($mobileNumbers[$i] ?? '');
                $remarksVal = htmlspecialchars($remarksArr[$i] ?? '');
                $idx        = $i + 1;
        ?>
        <div class="entry-set" style="margin-bottom:1.2rem; padding-bottom:1.2rem; border-bottom:1px solid var(--border);">
            <h4 style="margin-bottom:0.75rem; font-size:0.9rem; color:var(--text-secondary);">
                <i class="fa-solid fa-user"></i> Entry <?php echo $idx; ?>
            </h4>
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:1.25rem; align-items:start;">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Name <span style="color:var(--error);">*</span></label>
                    <input type="text" name="name[]" class="form-control"
                        style="color:#ffffff; width:100%; box-sizing:border-box;"
                        placeholder="Enter Full Name"
                        value="<?php echo $nameVal; ?>" required autocomplete="off"/>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Mobile Number <span style="color:var(--error);">*</span></label>
                    <input type="tel" name="mobile_number[]" class="form-control"
                        style="color:#ffffff; width:100%; box-sizing:border-box;"
                        placeholder="10-Digit Mobile"
                        value="<?php echo $mobileVal; ?>" required pattern="[0-9]{10}"
                        title="Must be a valid 10-digit number"/>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Remarks</label>
                    <textarea name="remarks[]" class="form-control" rows="1"
                        style="color:#ffffff; width:100%; box-sizing:border-box; resize:none;"
                        placeholder="Optional remarks..."><?php echo $remarksVal; ?></textarea>
                </div>
            </div>
        </div>
        <?php
            endfor;
        endif;
        ?>
        </div><!-- /entryFieldsContainer -->

        <!-- ── Action buttons ── -->
        <div style="display:flex; gap:1rem; margin-top:1rem;">
            <button type="submit" name="action" value="save" class="btn btn-primary">
                <i class="fa-solid fa-paper-plane"></i> Submit Entry
            </button>
            <button type="button" class="btn btn-secondary" onclick="resetForm()">
                <i class="fa-solid fa-arrows-rotate"></i> Reset Form
            </button>
        </div>

    </form>
</div>

<?php endif; ?>

<script>
function generateEntryFields() {
    const count = parseInt(document.getElementById('entry_count').value, 10);
    if (isNaN(count) || count < 1) {
        alert('Please enter a valid number of entries (minimum 1).');
        return;
    }

    const container = document.getElementById('entryFieldsContainer');
    container.innerHTML = '';

    for (let i = 0; i < count; i++) {
        const idx = i + 1;
        const div = document.createElement('div');
        div.className = 'entry-set';
        div.style.cssText = 'margin-bottom:1.2rem; padding-bottom:1.2rem; border-bottom:1px solid var(--border);';
        div.innerHTML = `
            <h4 style="margin-bottom:0.75rem; font-size:0.9rem; color:var(--text-secondary);">
                <i class="fa-solid fa-user"></i> Entry ${idx}
            </h4>
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:1.25rem; align-items:start;">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Name <span style="color:var(--error);">*</span></label>
                    <input type="text" name="name[]" class="form-control"
                        style="color:#ffffff; width:100%; box-sizing:border-box;"
                        placeholder="Enter Full Name" required autocomplete="off"/>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Mobile Number <span style="color:var(--error);">*</span></label>
                    <input type="tel" name="mobile_number[]" class="form-control"
                        style="color:#ffffff; width:100%; box-sizing:border-box;"
                        placeholder="10-Digit Mobile" required pattern="[0-9]{10}"
                        title="Must be a valid 10-digit number"/>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Remarks</label>
                    <textarea name="remarks[]" class="form-control" rows="1"
                        style="color:#ffffff; width:100%; box-sizing:border-box; resize:none;"
                        placeholder="Optional remarks..."></textarea>
                </div>
            </div>
        `;
        container.appendChild(div);
    }

    container.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function resetForm() {
    document.getElementById('people_id').value   = '';
    document.getElementById('center_id').value   = '';
    document.getElementById('area_id').value     = '';
    document.getElementById('category_id').value = '';
    document.getElementById('entry_count').value = 1;
    document.getElementById('entry_date').value  = '<?php echo date('Y-m-d'); ?>';
    document.getElementById('duration').value    = '';
    document.getElementById('entryFieldsContainer').innerHTML = '';
}

document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('entry_count').addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            generateEntryFields();
        }
    });
});
</script>

<?php require_once 'footer.php'; ?>