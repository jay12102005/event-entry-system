<?php
require_once 'header.php';

$successMsg = '';
$errorMsg   = '';

$peopleId           = '';
$centerId           = '';
$areaId             = '';
$categoryId         = '';
$names              = [''];
$mobileNumbers      = [''];
$entryDate          = date('Y-m-d');
$remarksArr         = [''];
$entryCount         = 0;
$peopleCount        = '';
$peopleCountRemarks = '';
$duration           = '';

$action     = $_POST['action'] ?? '';
$isGenerate = $action === 'generate';
$isSave     = $action === 'save';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peopleId           = trim($_POST['people_id']            ?? '');
    $centerId           = trim($_POST['center_id']            ?? '');
    $areaId             = trim($_POST['area_id']              ?? '');
    $categoryId         = trim($_POST['category_id']          ?? '');
    $duration           = trim($_POST['duration']             ?? '');
    $entryCount         = max(0, intval($_POST['entry_count'] ?? 0));
    $peopleCount        = trim($_POST['people_count']         ?? '');
    $peopleCountRemarks = trim($_POST['people_count_remarks'] ?? '');
    $names              = $_POST['name']                      ?? [];
    $mobileNumbers      = $_POST['mobile_number']             ?? [];
    $remarksArr         = $_POST['remarks']                   ?? [];
    $entryDate          = trim($_POST['entry_date']           ?? date('Y-m-d'));

    if ($isSave) {
        if (empty($peopleId) || empty($centerId) || empty($categoryId)) {
            $errorMsg = "Please select all required dropdown fields (People, Center, Category).";
        } elseif (empty($entryDate)) {
            $errorMsg = "Please select a valid entry date.";
        } elseif ($entryCount === 0 && $peopleCount === '') {
            $errorMsg = "Please either add entries OR enter a People Count.";
        } else {
            try {
                $batchId = bin2hex(random_bytes(16));

                // ── Case 1: Detailed entries (name + mobile) ──
                if ($entryCount > 0) {
                    $stmt = $pdo->prepare("
                        INSERT INTO entries
                            (batch_id, people_id, center_id, area_id, category_id,
                             name, mobile_number, entry_date, duration, remarks)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");

                    for ($i = 0; $i < $entryCount; $i++) {
                        $name    = trim($names[$i]         ?? '');
                        $mobile  = trim($mobileNumbers[$i] ?? '');
                        $remarks = trim($remarksArr[$i]    ?? '');

                        if (empty($name)) {
                            $errorMsg = "Entry " . ($i + 1) . ": Name is required.";
                            break;
                        }
                        if (empty($mobile) || !preg_match('/^[0-9]{10}$/', $mobile)) {
                            $errorMsg = "Entry " . ($i + 1) . ": Mobile number must be a valid 10-digit number.";
                            break;
                        }

                        $stmt->execute([
                            $batchId, $peopleId, $centerId,
                            $areaId !== '' ? $areaId : null,
                            $categoryId, $name, $mobile,
                            $entryDate, $duration, $remarks,
                        ]);
                    }
                }

                // ── Case 2: People count only ──
                if (empty($errorMsg) && $peopleCount !== '') {
                    $countVal = intval($peopleCount);
                    if ($countVal < 1) {
                        $errorMsg = "People Count must be at least 1.";
                    } else {
                        $stmtCount = $pdo->prepare("
                            INSERT INTO entries
                                (batch_id, people_id, center_id, area_id, category_id,
                                 name, mobile_number, entry_date, duration, remarks)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                        ");
                        $stmtCount->execute([
                            $batchId, $peopleId, $centerId,
                            $areaId !== '' ? $areaId : null,
                            $categoryId,
                            '[Count: ' . $countVal . ']',
                            '',
                            $entryDate, $duration,
                            $peopleCountRemarks,
                        ]);
                    }
                }

                if (empty($errorMsg)) {
                    $successMsg         = "Data entry submitted successfully!";
                    $peopleId           = $centerId = $areaId = $categoryId = '';
                    $entryCount         = 0;
                    $peopleCount        = '';
                    $peopleCountRemarks = '';
                    $duration           = '';
                    $names              = [''];
                    $mobileNumbers      = [''];
                    $remarksArr         = [''];
                    $entryDate          = date('Y-m-d');
                }
            } catch (PDOException $e) {
                $errorMsg = "Database error: " . $e->getMessage();
            }
        }
    }
}

try {
    $peopleList     = $pdo->query("SELECT * FROM masters_people     ORDER BY name ASC")->fetchAll();
    $centersList    = $pdo->query("SELECT * FROM masters_centers    ORDER BY name ASC")->fetchAll();
    $areasList      = $pdo->query("SELECT * FROM masters_areas      ORDER BY name ASC")->fetchAll();
    $categoriesList = $pdo->query("SELECT * FROM masters_categories ORDER BY name ASC")->fetchAll();
} catch (PDOException $e) {
    die("Error loading dropdown data: " . $e->getMessage());
}

$hasMasterData = !empty($peopleList) && !empty($centersList) && !empty($categoriesList);

$areasByCenter = [];
foreach ($areasList as $a) {
    $cid = $a['center_id'] ?? 0;
    $areasByCenter[$cid][] = ['id' => $a['id'], 'name' => $a['name']];
}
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
    <div class="glass-card" style="border-left: 3px solid var(--error);">
        <h3 style="color:var(--error); margin-bottom:0.6rem; display:flex; align-items:center; gap:0.5rem;">
            <i class="fa-solid fa-triangle-exclamation"></i> Master Data Missing!
        </h3>
        <p style="margin-bottom:1.25rem; color:var(--text-secondary);">
            Before recording entries, you must add at least one item under <strong>People</strong>, <strong>Center</strong>, and <strong>Category</strong>.
        </p>
        <a href="create_master.php" class="btn btn-accent">
            <i class="fa-solid fa-circle-plus"></i> Go to Master Data Page
        </a>
    </div>
<?php else: ?>

<div class="glass-card">
    <h2 class="card-title">
        <i class="fa-solid fa-circle-info"></i> Entry Form
    </h2>

    <form action="entry.php" method="POST" id="entryForm">

        <!-- ── ROW 1: 4 Dropdowns ── -->
        <div class="grid-4" style="margin-bottom:1.5rem;">

            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="people_id">
                    People <span style="color:var(--error);">*</span>
                </label>
                <select id="people_id" name="people_id" class="form-control" required>
                    <option value="">-- Select Person --</option>
                    <?php foreach ($peopleList as $p): ?>
                        <option value="<?php echo $p['id']; ?>"
                            <?php echo $peopleId == $p['id'] ? 'selected' : ''; ?>>
                            <?php echo sanitize($p['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="center_id">
                    Center <span style="color:var(--error);">*</span>
                </label>
                <select id="center_id" name="center_id" class="form-control" required
                    onchange="filterAreas(this.value)">
                    <option value="">-- Select Center --</option>
                    <?php foreach ($centersList as $c): ?>
                        <option value="<?php echo $c['id']; ?>"
                            <?php echo $centerId == $c['id'] ? 'selected' : ''; ?>>
                            <?php echo sanitize($c['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="area_id">Area</label>
                <select id="area_id" name="area_id" class="form-control">
                    <option value="">-- Select Area --</option>
                    <?php foreach ($areasList as $a): ?>
                        <option value="<?php echo $a['id']; ?>"
                            data-center="<?php echo intval($a['center_id']); ?>"
                            <?php echo $areaId == $a['id'] ? 'selected' : ''; ?>>
                            <?php echo sanitize($a['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="category_id">
                    Category <span style="color:var(--error);">*</span>
                </label>
                <select id="category_id" name="category_id" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categoriesList as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"
                            <?php echo $categoryId == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo sanitize($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div><!-- /grid-4 -->

        <!-- ── ROW 2: Entry Count + Date + Duration + People Count ── -->
        <div class="entry-row2" style="display:flex; align-items:flex-end; gap:1.25rem; margin-bottom:1.5rem; flex-wrap:wrap;">

            <!-- Number of entries -->
            <div class="form-group" style="margin-bottom:0; flex:0 0 auto;">
                <label class="form-label" for="entry_count">
                    No. of Entries
                    <span style="font-size:0.75rem; color:var(--text-muted); font-weight:400; text-transform:none;">(optional)</span>
                </label>
                <div style="display:flex; align-items:center; gap:0.5rem;">
                    <input
                        type="number"
                        id="entry_count"
                        name="entry_count"
                        class="form-control"
                        min="0"
                        value="<?php echo intval($entryCount); ?>"
                        style="max-width:90px;"
                        placeholder="0"
                    />
                    <button type="button" class="btn btn-secondary" onclick="generateEntryFields()" style="white-space:nowrap;">
                        <i class="fa-solid fa-arrow-right"></i> Go
                    </button>
                </div>
            </div>

            <!-- Entry Date -->
            <div class="form-group" style="margin-bottom:0; min-width:155px; flex:0 0 155px;">
                <label class="form-label" for="entry_date">
                    Entry Date <span style="color:var(--error);">*</span>
                </label>
                <input
                    type="date"
                    id="entry_date"
                    name="entry_date"
                    class="form-control"
                    value="<?php echo htmlspecialchars($entryDate); ?>"
                    required
                />
            </div>

            <!-- Duration -->
            <div class="form-group" style="margin-bottom:0; min-width:185px; flex:0 0 185px;">
                <label class="form-label" for="duration">Duration</label>
                <select id="duration" name="duration" class="form-control">
                    <option value="">-- Select Duration --</option>
                    <?php
                    $durations = [
                        '15 Min','30 Min','45 Min',
                        '1 Hour','1 Hour 15 Min','1 Hour 30 Min','1 Hour 45 Min',
                        '2 Hours','2 Hours 15 Min','2 Hours 30 Min',
                        '3 Hours','3 Hours Above'
                    ];
                    foreach ($durations as $d):
                    ?>
                        <option value="<?php echo $d; ?>"
                            <?php echo $duration === $d ? 'selected' : ''; ?>>
                            <?php echo $d; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- People Count -->
            <div class="form-group" style="margin-bottom:0; min-width:110px; flex:0 0 110px;">
                <label class="form-label" for="people_count">
                    People Count
                    <span style="font-size:0.75rem; color:var(--text-muted); font-weight:400; text-transform:none;">(optional)</span>
                </label>
                <input
                    type="number"
                    id="people_count"
                    name="people_count"
                    class="form-control"
                    min="1"
                    value="<?php echo htmlspecialchars($peopleCount); ?>"
                    placeholder="e.g. 25"
                    oninput="toggleCountRemarks()"
                />
            </div>

            <!-- Count Remarks — only shown when people_count is filled -->
            <div class="form-group" id="countRemarksWrapper"
                style="margin-bottom:0; min-width:200px; flex:1;
                       display:<?php echo $peopleCount !== '' ? 'block' : 'none'; ?>;">
                <label class="form-label" for="people_count_remarks">Count Remarks</label>
                <input
                    type="text"
                    id="people_count_remarks"
                    name="people_count_remarks"
                    class="form-control"
                    value="<?php echo htmlspecialchars($peopleCountRemarks); ?>"
                    placeholder="Optional remarks for count..."
                    autocomplete="off"
                />
            </div>

        </div><!-- /row-2 -->

        <!-- ── ROW 3: Dynamic entry fields ── -->
        <div id="entryFieldsContainer">
        <?php
        if ($isSave && !empty($errorMsg)):
            for ($i = 0; $i < $entryCount; $i++):
                $nameVal    = htmlspecialchars($names[$i] ?? '');
                $mobileVal  = htmlspecialchars($mobileNumbers[$i] ?? '');
                $remarksVal = htmlspecialchars($remarksArr[$i] ?? '');
                $idx        = $i + 1;
        ?>
        <div class="entry-set">
            <h4><i class="fa-solid fa-user"></i> Entry <?php echo $idx; ?></h4>
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:1.25rem; align-items:start;">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Name <span style="color:var(--error);">*</span></label>
                    <input type="text" name="name[]" class="form-control"
                        placeholder="Enter Full Name"
                        value="<?php echo $nameVal; ?>" required autocomplete="off"/>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Mobile Number <span style="color:var(--error);">*</span></label>
                    <input type="tel" name="mobile_number[]" class="form-control"
                        placeholder="10-Digit Mobile"
                        value="<?php echo $mobileVal; ?>" required pattern="[0-9]{10}"
                        title="Must be a valid 10-digit number" maxlength="10"/>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Remarks</label>
                    <textarea name="remarks[]" class="form-control" rows="1"
                        placeholder="Optional remarks..."><?php echo $remarksVal; ?></textarea>
                </div>
            </div>
        </div>
        <?php
            endfor;
        endif;
        ?>
        </div><!-- /entryFieldsContainer -->

        <!-- ── Action Buttons ── -->
        <div style="display:flex; gap:1rem; margin-top:1.25rem; flex-wrap:wrap;">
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

<!-- Areas data PHP → JS -->
<script>
const AREAS_BY_CENTER = <?php echo json_encode($areasByCenter, JSON_UNESCAPED_UNICODE); ?>;

function filterAreas(centerId) {
    const areaSel = document.getElementById('area_id');
    areaSel.innerHTML = '<option value="">-- Select Area --</option>';
    if (!centerId) return;
    const areas = AREAS_BY_CENTER[centerId] || [];
    areas.forEach(function(a) {
        const opt = document.createElement('option');
        opt.value = a.id;
        opt.text  = a.name;
        areaSel.appendChild(opt);
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const centerVal = document.getElementById('center_id').value;
    if (centerVal) {
        filterAreas(centerVal);
        const savedArea = '<?php echo $areaId; ?>';
        if (savedArea) {
            document.getElementById('area_id').value = savedArea;
        }
    }
    document.getElementById('entry_count').addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { e.preventDefault(); generateEntryFields(); }
    });
});

function toggleCountRemarks() {
    const val     = document.getElementById('people_count').value.trim();
    const wrapper = document.getElementById('countRemarksWrapper');
    wrapper.style.display = val !== '' ? 'block' : 'none';
}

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
        div.innerHTML = `
            <h4><i class="fa-solid fa-user"></i> Entry ${idx}</h4>
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:1.25rem; align-items:start;">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Name <span style="color:var(--error);">*</span></label>
                    <input type="text" name="name[]" class="form-control"
                        placeholder="Enter Full Name" required autocomplete="off"/>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Mobile Number <span style="color:var(--error);">*</span></label>
                    <input type="tel" name="mobile_number[]" class="form-control"
                        placeholder="10-Digit Mobile" required pattern="[0-9]{10}"
                        title="Must be a valid 10-digit number" maxlength="10"/>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Remarks</label>
                    <textarea name="remarks[]" class="form-control" rows="1"
                        placeholder="Optional remarks..."></textarea>
                </div>
            </div>
        `;
        container.appendChild(div);
    }

    container.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function resetForm() {
    document.getElementById('people_id').value            = '';
    document.getElementById('center_id').value            = '';
    document.getElementById('area_id').innerHTML          = '<option value="">-- Select Area --</option>';
    document.getElementById('category_id').value          = '';
    document.getElementById('entry_count').value          = 0;
    document.getElementById('entry_date').value           = '<?php echo date('Y-m-d'); ?>';
    document.getElementById('duration').value             = '';
    document.getElementById('people_count').value         = '';
    document.getElementById('people_count_remarks').value = '';
    document.getElementById('countRemarksWrapper').style.display = 'none';
    document.getElementById('entryFieldsContainer').innerHTML   = '';
}
</script>

<?php require_once 'footer.php'; ?>
