<?php
require_once 'header.php';

$successMsg = '';
$errorMsg   = '';

<<<<<<< HEAD
// ─── Handle bulk group update (batch_id se) ───────────────────────────────────
=======
// ─── Handle bulk group update ─────────────────────────────────────────────────
>>>>>>> Side
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_group') {

    $batchId    = trim($_POST['batch_id']    ?? '');
    $peopleId   = trim($_POST['people_id']   ?? '');
    $centerId   = trim($_POST['center_id']   ?? '');
    $areaId     = trim($_POST['area_id']     ?? '');
    $categoryId = trim($_POST['category_id'] ?? '');
    $entryDate  = trim($_POST['entry_date']  ?? '');
    $duration   = trim($_POST['duration']    ?? '');

    $entryIds      = $_POST['entry_ids']     ?? [];
    $names         = $_POST['name']          ?? [];
    $mobileNumbers = $_POST['mobile_number'] ?? [];
    $remarksArr    = $_POST['remarks']       ?? [];

    if (empty($peopleId) || empty($centerId) || empty($categoryId)) {
        $errorMsg = "Please fill all required dropdown fields (People, Center, Category).";
    } elseif (empty($entryDate)) {
        $errorMsg = "Please select a valid date.";
    } elseif (empty($entryIds)) {
        $errorMsg = "No entries found to update.";
    } else {
        try {
            $stmt = $pdo->prepare("
                UPDATE entries
                SET batch_id=?, people_id=?, center_id=?, area_id=?, category_id=?,
                    name=?, mobile_number=?, entry_date=?, duration=?, remarks=?
                WHERE id=?
            ");

            $hasError = false;
            foreach ($entryIds as $idx => $eid) {
                $name   = trim($names[$idx]         ?? '');
                $mobile = trim($mobileNumbers[$idx] ?? '');
                $rem    = trim($remarksArr[$idx]    ?? '');

<<<<<<< HEAD
=======
                // [Count: X] rows have no mobile — skip mobile validation for them
                $isCountRow = (bool) preg_match('/^\[Count:\s*\d+\]$/', $name);

>>>>>>> Side
                if (empty($name)) {
                    $errorMsg = "Row " . ($idx + 1) . ": Name is required.";
                    $hasError = true; break;
                }
<<<<<<< HEAD
                if (!preg_match('/^[0-9]{10}$/', $mobile)) {
=======
                if (!$isCountRow && !preg_match('/^[0-9]{10}$/', $mobile)) {
>>>>>>> Side
                    $errorMsg = "Row " . ($idx + 1) . ": Mobile must be a valid 10-digit number.";
                    $hasError = true; break;
                }

                $stmt->execute([
<<<<<<< HEAD
                    $batchId,
                    $peopleId,
                    $centerId,
                    $areaId !== '' ? $areaId : null,
                    $categoryId,
                    $name,
                    $mobile,
                    $entryDate,
                    $duration,
                    $rem,
                    $eid,
=======
                    $batchId, $peopleId, $centerId,
                    $areaId !== '' ? $areaId : null,
                    $categoryId, $name, $mobile,
                    $entryDate, $duration, $rem, $eid,
>>>>>>> Side
                ]);
            }

            if (!$hasError) {
                $successMsg = "Group updated successfully!";
            }
        } catch (PDOException $e) {
            $errorMsg = "Database error: " . $e->getMessage();
        }
    }
}

// ─── Filter params ────────────────────────────────────────────────────────────
$filterPeople     = trim($_GET['people_id']   ?? '');
$filterCenter     = trim($_GET['center_id']   ?? '');
$filterCategories = array_filter($_GET['category_id'] ?? [], fn($v) => $v !== '');
$filterDate       = trim($_GET['entry_date']  ?? '');
$filterMonth      = trim($_GET['entry_month'] ?? '');

// ─── Dropdown lists ───────────────────────────────────────────────────────────
try {
    $peopleList     = $pdo->query("SELECT * FROM masters_people     ORDER BY name ASC")->fetchAll();
    $centersList    = $pdo->query("SELECT * FROM masters_centers    ORDER BY name ASC")->fetchAll();
    $categoriesList = $pdo->query("SELECT * FROM masters_categories ORDER BY name ASC")->fetchAll();
    $areasList      = $pdo->query("SELECT * FROM masters_areas      ORDER BY name ASC")->fetchAll();
} catch (PDOException $e) {
    die("Error fetching filters: " . $e->getMessage());
}

// ─── Build filtered query ─────────────────────────────────────────────────────
$query = "
    SELECT
        e.id, e.batch_id, e.people_id, e.center_id, e.area_id, e.category_id,
        p.name   AS people_name,
        c.name   AS center_name,
        a.name   AS area_name,
        cat.name AS category_name,
        e.name   AS entry_name,
        e.mobile_number,
        e.entry_date,
        e.duration,
        e.remarks
    FROM entries e
    JOIN masters_people     p   ON e.people_id   = p.id
    JOIN masters_centers    c   ON e.center_id   = c.id
    LEFT JOIN masters_areas a   ON e.area_id     = a.id
    JOIN masters_categories cat ON e.category_id = cat.id
";

$conditions = [];
$params     = [];

if (!empty($filterPeople)) {
    $conditions[] = "e.people_id = ?";
    $params[]     = $filterPeople;
}
if (!empty($filterCenter)) {
    $conditions[] = "e.center_id = ?";
    $params[]     = $filterCenter;
}
if (!empty($filterCategories)) {
    $ph           = implode(',', array_fill(0, count($filterCategories), '?'));
    $conditions[] = "e.category_id IN ($ph)";
    $params       = array_merge($params, array_values($filterCategories));
}
if (!empty($filterDate)) {
    $conditions[] = "e.entry_date = ?";
    $params[]     = $filterDate;
}
if (!empty($filterMonth)) {
    $conditions[] = "DATE_FORMAT(e.entry_date,'%Y-%m') = ?";
    $params[]     = $filterMonth;
}

if ($conditions) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}
<<<<<<< HEAD

// Category pehle sort ho, phir date descending, phir batch
=======
>>>>>>> Side
$query .= " ORDER BY cat.name ASC, e.entry_date DESC, e.batch_id, e.id";

try {
    $st = $pdo->prepare($query);
    $st->execute($params);
    $reportData = $st->fetchAll();
} catch (PDOException $e) {
    die("Error generating report: " . $e->getMessage());
}

<<<<<<< HEAD
// ─── Group by batch_id (har submit = alag group) ─────────────────────────────
$groups = [];
foreach ($reportData as $row) {
    // batch_id nahi hai (purana data) to fallback: people+center+area+cat+date
    $key = !empty($row['batch_id'])
        ? $row['batch_id']
        : implode('|', [
            $row['people_id'],
            $row['center_id'],
            $row['area_id'] ?? '',
            $row['category_id'],
            $row['entry_date'],
=======
// ─── Group by batch_id ────────────────────────────────────────────────────────
$groups = [];
foreach ($reportData as $row) {
    $key = !empty($row['batch_id'])
        ? $row['batch_id']
        : implode('|', [
            $row['people_id'], $row['center_id'],
            $row['area_id'] ?? '', $row['category_id'], $row['entry_date'],
>>>>>>> Side
          ]);

    if (!isset($groups[$key])) {
        $groups[$key] = [
            'batch_id'      => $row['batch_id'],
            'people_id'     => $row['people_id'],
            'center_id'     => $row['center_id'],
            'area_id'       => $row['area_id'] ?? '',
            'category_id'   => $row['category_id'],
            'people_name'   => $row['people_name'],
            'center_name'   => $row['center_name'],
            'area_name'     => $row['area_name'],
            'category_name' => $row['category_name'],
            'entry_date'    => $row['entry_date'],
            'duration'      => $row['duration'] ?? '',
            'rows'          => [],
        ];
    }
    $groups[$key]['rows'][] = [
        'id'            => $row['id'],
        'entry_name'    => $row['entry_name'],
        'mobile_number' => $row['mobile_number'],
        'remarks'       => $row['remarks'],
    ];
}
?>

<div class="page-header">
<<<<<<< HEAD
    <h1><i class="fa-solid fa-chart-bar"></i> Report Dashboard</h1>
    <p>Filter entries, view reports, and export to PDF/Print</p>
=======
    <h1><i class="fa-solid fa-chart-bar"></i> Sant Seva Report Dashboard</h1>
    <p>Filter entries, view Sant Seva reports, and export to PDF / Print</p>
>>>>>>> Side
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

<!-- ── Filters ── -->
<div class="glass-card filter-section">
<<<<<<< HEAD
    <h2 class="card-title" style="font-size:1.15rem; margin-bottom:1rem; border-bottom:none; padding-bottom:0;">
=======
    <h2 class="card-title">
>>>>>>> Side
        <i class="fa-solid fa-filter"></i> Filter Data
    </h2>
    <form action="reports.php" method="GET">
        <div class="grid-4" style="margin-bottom:1rem;">

            <div class="form-group">
                <label class="form-label" for="filter_people">People</label>
<<<<<<< HEAD
                <select id="filter_people" name="people_id" class="form-control" style="color:#ffffff;">
                    <option value="" style="color:#ffffff; background-color:#2d4a2d;">-- All People --</option>
                    <?php foreach ($peopleList as $p): ?>
                        <option value="<?php echo $p['id']; ?>"
                            style="color:#ffffff; background-color:#2d4a2d;"
=======
                <select id="filter_people" name="people_id" class="form-control">
                    <option value="">-- All People --</option>
                    <?php foreach ($peopleList as $p): ?>
                        <option value="<?php echo $p['id']; ?>"
>>>>>>> Side
                            <?php echo $filterPeople == $p['id'] ? 'selected' : ''; ?>>
                            <?php echo sanitize($p['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="filter_center">Center</label>
<<<<<<< HEAD
                <select id="filter_center" name="center_id" class="form-control" style="color:#ffffff;">
                    <option value="" style="color:#ffffff; background-color:#2d4a2d;">-- All Centers --</option>
                    <?php foreach ($centersList as $c): ?>
                        <option value="<?php echo $c['id']; ?>"
                            style="color:#ffffff; background-color:#2d4a2d;"
=======
                <select id="filter_center" name="center_id" class="form-control">
                    <option value="">-- All Centers --</option>
                    <?php foreach ($centersList as $c): ?>
                        <option value="<?php echo $c['id']; ?>"
>>>>>>> Side
                            <?php echo $filterCenter == $c['id'] ? 'selected' : ''; ?>>
                            <?php echo sanitize($c['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Category</label>
<<<<<<< HEAD
                <div class="checkbox-group" style="max-height:150px; overflow-y:auto;">
                    <?php foreach ($categoriesList as $cat): ?>
                        <label class="checkbox-inline" style="display:block; margin-bottom:0.25rem;">
=======
                <div class="checkbox-group">
                    <?php foreach ($categoriesList as $cat): ?>
                        <label class="checkbox-inline">
>>>>>>> Side
                            <input type="checkbox" name="category_id[]"
                                value="<?php echo $cat['id']; ?>"
                                <?php echo in_array($cat['id'], $filterCategories) ? 'checked' : ''; ?> />
                            <?php echo sanitize($cat['name']); ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="filter_date">Date</label>
                <input type="date" id="filter_date" name="entry_date" class="form-control"
<<<<<<< HEAD
                    style="color:#ffffff;"
=======
>>>>>>> Side
                    value="<?php echo sanitize($filterDate); ?>">
            </div>

        </div>
<<<<<<< HEAD
        <div class="grid-4" style="align-items:end;">
            <div class="form-group">
                <label class="form-label" for="filter_month">Month</label>
                <input type="month" id="filter_month" name="entry_month" class="form-control"
                    style="color:#ffffff;"
                    value="<?php echo sanitize($filterMonth); ?>">
            </div>
            <div style="grid-column:span 3; display:flex; gap:0.75rem; justify-content:flex-end;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-magnifying-glass"></i> Filter Report
=======

        <div style="display:flex; align-items:flex-end; gap:1rem; flex-wrap:wrap;">
            <div class="form-group" style="margin-bottom:0; min-width:180px;">
                <label class="form-label" for="filter_month">Month</label>
                <input type="month" id="filter_month" name="entry_month" class="form-control"
                    value="<?php echo sanitize($filterMonth); ?>">
            </div>
            <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-magnifying-glass"></i> Apply Filter
>>>>>>> Side
                </button>
                <a href="reports.php" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-rotate-left"></i> Reset
                </a>
            </div>
        </div>
    </form>
</div>

<!-- ── Report Table ── -->
<div class="glass-card">
    <div style="display:flex; justify-content:space-between; align-items:center;
                margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
        <h2 class="card-title" style="margin-bottom:0; border:none; padding:0;">
            <i class="fa-solid fa-table"></i>
            Report Details
<<<<<<< HEAD
            (<?php echo count($groups); ?> Group<?php echo count($groups) !== 1 ? 's' : ''; ?>,
             <?php echo count($reportData); ?> Record<?php echo count($reportData) !== 1 ? 's' : ''; ?>)
        </h2>
        <?php if (!empty($groups)): ?>
        <div style="display:flex; gap:0.75rem;">
            <button onclick="printReport()" class="btn btn-secondary">
                <i class="fa-solid fa-print"></i> Print Report
            </button>
            <button onclick="exportPDF()" class="btn btn-accent">
                <i class="fa-solid fa-file-pdf"></i> Export to PDF
=======
            <span style="font-size:0.82rem; font-weight:500; color:var(--text-muted); margin-left:0.5rem;">
                (<?php echo count($groups); ?> group<?php echo count($groups) !== 1 ? 's' : ''; ?>,
                 <?php echo count($reportData); ?> record<?php echo count($reportData) !== 1 ? 's' : ''; ?>)
            </span>
        </h2>
        <?php if (!empty($groups)): ?>
        <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
            <button onclick="printReport()" class="btn btn-secondary no-print">
                <i class="fa-solid fa-print"></i> Print
            </button>
            <button onclick="exportPDF()" class="btn btn-accent no-print">
                <i class="fa-solid fa-file-pdf"></i> Export PDF
>>>>>>> Side
            </button>
        </div>
        <?php endif; ?>
    </div>

    <?php if (empty($groups)): ?>
<<<<<<< HEAD
        <div style="text-align:center; padding:3rem 1rem; color:var(--text-secondary);">
            <i class="fa-solid fa-inbox" style="font-size:3rem; margin-bottom:1rem; opacity:0.5;"></i>
=======
        <div style="text-align:center; padding:3rem 1rem; color:var(--text-muted);">
            <i class="fa-solid fa-inbox" style="font-size:2.5rem; margin-bottom:1rem; opacity:0.4; display:block;"></i>
>>>>>>> Side
            <p>No entries found matching the filter criteria.</p>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table" id="reportTable">
            <thead>
                <tr>
<<<<<<< HEAD
                    <th style="width:55px;">Seq</th>
                    <th>People / Center / Area</th>
                    <th>Category</th>
                    <th>Name</th>
                    <th>Mobile</th>
                    <th>Remarks</th>
                    <th>Date</th>
                    <th>Duration</th>
                    <th class="no-print" style="width:90px;">Action</th>
=======
                    <th style="width:50px; text-align:center;">#</th>
                    <th>People / Center / Area</th>
                    <th>Category</th>
                    <th>Name</th>
                    <th style="text-align:center;">Mobile</th>
                    <th>Remarks</th>
                    <th style="text-align:center;">Date</th>
                    <th style="text-align:center;">Duration</th>
                    <th class="no-print" style="width:80px; text-align:center;">Action</th>
>>>>>>> Side
                </tr>
            </thead>
            <tbody>
            <?php
<<<<<<< HEAD
            $seqNo       = 1;
            $groupIdx    = 0;
            $colors      = ['#ffffff', '#f0f4ff'];
            $prevCat     = null; // track category change

            foreach ($groups as $g):
                $rowCount  = count($g['rows']);
                $firstRow  = true;
                $bgColor   = $colors[$groupIdx % 2];
                $groupIdx++;

                // ── Category section header — jab category badal jaaye ──
=======
            $seqNo    = 1;
            $groupIdx = 0;
            $prevCat  = null;
            $rowBg    = ['rgba(255,255,255,0.02)', 'rgba(124,58,237,0.04)'];

            foreach ($groups as $g):
                $rowCount = count($g['rows']);
                $firstRow = true;
                $bg       = $rowBg[$groupIdx % 2];
                $groupIdx++;

>>>>>>> Side
                if ($prevCat !== $g['category_name']):
                    $prevCat = $g['category_name'];
            ?>
                <tr>
<<<<<<< HEAD
                    <td colspan="9"
                        style="background:#3b4f8a; color:#ffffff; font-weight:700;
                               font-size:0.88rem; padding:0.5rem 0.85rem;
                               letter-spacing:0.03em; border-top:3px solid #2d3a6e;">
                        <i class="fa-solid fa-tag" style="margin-right:0.4rem; opacity:0.85;"></i>
=======
                    <td colspan="9" style="
                        background: rgba(124,58,237,0.18);
                        color: var(--primary-light);
                        font-weight: 700;
                        font-size: 0.78rem;
                        padding: 0.5rem 1rem;
                        letter-spacing: 0.06em;
                        text-transform: uppercase;
                        border-top: 2px solid rgba(124,58,237,0.35);
                    ">
                        <i class="fa-solid fa-tag" style="margin-right:0.4rem; opacity:0.8;"></i>
>>>>>>> Side
                        <?php echo sanitize($g['category_name']); ?>
                    </td>
                </tr>
            <?php
<<<<<<< HEAD
                    // Category badli to seq reset aur groupIdx bhi reset karo
                    $seqNo    = 1;
                    $groupIdx = 1; // 1 because we already incremented above
                    $bgColor  = $colors[0];
                endif;

                foreach ($g['rows'] as $r):
                    $trStyle = 'background:' . $bgColor . ';'
                             . ($firstRow && $groupIdx > 1 ? 'border-top:2px solid #c7d2fe;' : '');
            ?>
                <tr style="<?php echo $trStyle; ?>">

                    <?php if ($firstRow): ?>
                    <!-- Seq — rowspan -->
                    <td rowspan="<?php echo $rowCount; ?>"
                        style="vertical-align:middle; text-align:center; font-weight:bold;
                               background:<?php echo $bgColor; ?>;">
                        <?php echo $seqNo++; ?>
                    </td>

                    <!-- People / Center / Area — rowspan -->
                    <td rowspan="<?php echo $rowCount; ?>"
                        style="vertical-align:middle; font-size:0.85rem; line-height:1.7;
                               background:<?php echo $bgColor; ?>;">
                        <strong><?php echo sanitize($g['people_name']); ?></strong><br>
                        <span style="color:var(--text-secondary);">
                            <?php echo sanitize($g['center_name']); ?>
                        </span>
                        <?php if (!empty($g['area_name'])): ?>
                            <br><span style="color:var(--text-secondary); font-size:0.8rem;">
=======
                    $seqNo    = 1;
                    $groupIdx = 1;
                    $bg       = $rowBg[0];
                endif;

                foreach ($g['rows'] as $r):
                    $borderTop = ($firstRow && $groupIdx > 1)
                        ? 'border-top:1px solid rgba(124,58,237,0.15);' : '';
            ?>
                <tr style="<?php echo $borderTop; ?>">

                    <?php if ($firstRow): ?>
                    <td rowspan="<?php echo $rowCount; ?>"
                        style="text-align:center; font-weight:700; vertical-align:middle;
                               background:<?php echo $bg; ?>; color:var(--text-primary);">
                        <?php echo $seqNo++; ?>
                    </td>

                    <td rowspan="<?php echo $rowCount; ?>"
                        style="vertical-align:middle; font-size:0.85rem; line-height:1.7;
                               background:<?php echo $bg; ?>;">
                        <strong style="color:var(--text-primary);"><?php echo sanitize($g['people_name']); ?></strong><br>
                        <span style="color:var(--text-muted); font-size:0.82rem;">
                            <?php echo sanitize($g['center_name']); ?>
                        </span>
                        <?php if (!empty($g['area_name'])): ?>
                            <br><span style="color:var(--text-muted); font-size:0.78rem;">
                                <i class="fa-solid fa-location-dot" style="font-size:0.7rem;"></i>
>>>>>>> Side
                                <?php echo sanitize($g['area_name']); ?>
                            </span>
                        <?php endif; ?>
                    </td>

<<<<<<< HEAD
                    <!-- Category — rowspan -->
                    <td rowspan="<?php echo $rowCount; ?>"
                        style="vertical-align:middle; background:<?php echo $bgColor; ?>;">
=======
                    <td rowspan="<?php echo $rowCount; ?>"
                        style="vertical-align:middle; background:<?php echo $bg; ?>; color:var(--text-secondary);">
>>>>>>> Side
                        <?php echo sanitize($g['category_name']); ?>
                    </td>
                    <?php endif; ?>

<<<<<<< HEAD
                    <!-- Per-person cells — same group bg -->
                    <td style="background:<?php echo $bgColor; ?>;">
                        <?php
                        $displayName = sanitize($r['entry_name']);
                        // [Count: X] ko People: X format mein dikhao
                        if (preg_match('/^\[Count:\s*(\d+)\]$/', $r['entry_name'], $m)) {
                            $displayName = '<strong style="color:var(--primary);">People: ' . $m[1] . '</strong>';
                        }
                        echo $displayName;
                        ?>
                    </td>
                    <td style="background:<?php echo $bgColor; ?>;">
                        <?php echo !empty($r['mobile_number']) ? sanitize($r['mobile_number']) : '<span style="color:var(--text-secondary);">—</span>'; ?>
                    </td>
                    <td style="background:<?php echo $bgColor; ?>;">
                        <?php echo !empty($r['remarks']) ? sanitize($r['remarks']) : '<span style="color:var(--text-secondary);">—</span>'; ?>
                    </td>

                    <?php if ($firstRow): ?>
                    <!-- Date — rowspan -->
                    <td rowspan="<?php echo $rowCount; ?>"
                        style="vertical-align:middle; text-align:center;
                               background:<?php echo $bgColor; ?>;">
                        <?php echo formatDate($g['entry_date']); ?>
                    </td>

                    <!-- Duration — rowspan -->
                    <td rowspan="<?php echo $rowCount; ?>"
                        style="vertical-align:middle; text-align:center;
                               background:<?php echo $bgColor; ?>;">
                        <?php echo sanitize($g['duration'] ?? ''); ?>
                    </td>

                    <!-- Edit button — rowspan -->
                    <td rowspan="<?php echo $rowCount; ?>"
                        style="vertical-align:middle; text-align:center;
                               background:<?php echo $bgColor; ?>;" class="no-print">
                        <button
                            onclick='openEditModal(<?php echo htmlspecialchars(json_encode($g), ENT_QUOTES, "UTF-8"); ?>)'
                            class="btn btn-accent"
                            style="padding:0.4rem 0.75rem; font-size:0.82rem;">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
=======
                    <td style="background:<?php echo $bg; ?>; color:var(--text-primary);">
                        <?php
                        $rawName = $r['entry_name'];
                        if (preg_match('/^\[Count:\s*(\d+)\]$/', $rawName, $m)) {
                            echo '<span style="color:var(--accent); font-weight:700;">
                                    <i class="fa-solid fa-users" style="font-size:0.78rem;"></i>
                                    People: ' . $m[1] . '
                                  </span>';
                        } else {
                            echo sanitize($rawName);
                        }
                        ?>
                    </td>
                    <td style="background:<?php echo $bg; ?>; color:var(--text-secondary); text-align:center;">
                        <?php echo !empty($r['mobile_number'])
                            ? sanitize($r['mobile_number'])
                            : '<span style="color:var(--text-muted);">—</span>'; ?>
                    </td>
                    <td style="background:<?php echo $bg; ?>; color:var(--text-secondary);">
                        <?php echo !empty($r['remarks'])
                            ? sanitize($r['remarks'])
                            : '<span style="color:var(--text-muted);">—</span>'; ?>
                    </td>

                    <?php if ($firstRow): ?>
                    <td rowspan="<?php echo $rowCount; ?>"
                        style="vertical-align:middle; text-align:center; background:<?php echo $bg; ?>;
                               color:var(--text-secondary); white-space:nowrap;">
                        <?php echo formatDate($g['entry_date']); ?>
                    </td>

                    <td rowspan="<?php echo $rowCount; ?>"
                        style="vertical-align:middle; text-align:center; background:<?php echo $bg; ?>; color:var(--text-secondary);">
                        <?php echo !empty($g['duration'])
                            ? sanitize($g['duration'])
                            : '<span style="color:var(--text-muted);">—</span>'; ?>
                    </td>

                    <td rowspan="<?php echo $rowCount; ?>"
                        style="vertical-align:middle; text-align:center; background:<?php echo $bg; ?>;" class="no-print">
                        <button
                            onclick='openEditModal(<?php echo htmlspecialchars(json_encode($g), ENT_QUOTES, "UTF-8"); ?>)'
                            class="btn btn-accent"
                            style="padding:0.35rem 0.7rem; font-size:0.8rem;">
                            <i class="fa-solid fa-pen-to-square"></i>
>>>>>>> Side
                        </button>
                    </td>
                    <?php endif; ?>

                </tr>
            <?php
                $firstRow = false;
                endforeach;
            endforeach;
            ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- ── Edit Group Modal ── -->
<div class="modal-overlay" id="editModalOverlay">
<<<<<<< HEAD
    <div class="modal-container" style="max-width:860px; width:95%;">
=======
    <div class="modal-container" style="max-width:880px;">
>>>>>>> Side
        <div class="modal-header">
            <h3><i class="fa-solid fa-pen-to-square"></i> Edit Group Entry</h3>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
<<<<<<< HEAD
        <div class="modal-body" style="background:#faf9f6;">
=======
        <div class="modal-body">
>>>>>>> Side
            <form action="reports.php" method="POST" id="editModalForm">
                <input type="hidden" name="action"   value="update_group">
                <input type="hidden" name="batch_id" id="edit_batch_id">

<<<<<<< HEAD
                <!-- Preserve active GET filters so page reloads with same view -->
=======
>>>>>>> Side
                <?php foreach ($_GET as $gk => $gv):
                    if (is_array($gv)):
                        foreach ($gv as $gvi): ?>
                            <input type="hidden" name="<?php echo htmlspecialchars($gk); ?>[]"
                                value="<?php echo htmlspecialchars($gvi); ?>">
                        <?php endforeach;
                    else: ?>
                        <input type="hidden" name="<?php echo htmlspecialchars($gk); ?>"
                            value="<?php echo htmlspecialchars($gv); ?>">
                    <?php endif;
                endforeach; ?>

<<<<<<< HEAD
                <!-- Common fields for the whole group -->
                <div class="grid-4" style="margin-bottom:1.25rem;">
                    <div class="form-group">
                        <label class="form-label">People <span style="color:var(--error);">*</span></label>
                        <select id="edit_people_id" name="people_id" class="form-control"
                            style="color:#ffffff;" required>
                            <option value="" style="color:#ffffff;background-color:#2d4a2d;">-- Select --</option>
                            <?php foreach ($peopleList as $p): ?>
                                <option value="<?php echo $p['id']; ?>"
                                    style="color:#ffffff;background-color:#2d4a2d;">
=======
                <div class="grid-4" style="margin-bottom:1.25rem;">
                    <div class="form-group">
                        <label class="form-label">People <span style="color:var(--error);">*</span></label>
                        <select id="edit_people_id" name="people_id" class="form-control" required>
                            <option value="">-- Select --</option>
                            <?php foreach ($peopleList as $p): ?>
                                <option value="<?php echo $p['id']; ?>">
>>>>>>> Side
                                    <?php echo sanitize($p['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Center <span style="color:var(--error);">*</span></label>
<<<<<<< HEAD
                        <select id="edit_center_id" name="center_id" class="form-control"
                            style="color:#ffffff;" required>
                            <option value="" style="color:#ffffff;background-color:#2d4a2d;">-- Select --</option>
                            <?php foreach ($centersList as $c): ?>
                                <option value="<?php echo $c['id']; ?>"
                                    style="color:#ffffff;background-color:#2d4a2d;">
=======
                        <select id="edit_center_id" name="center_id" class="form-control" required>
                            <option value="">-- Select --</option>
                            <?php foreach ($centersList as $c): ?>
                                <option value="<?php echo $c['id']; ?>">
>>>>>>> Side
                                    <?php echo sanitize($c['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Area</label>
<<<<<<< HEAD
                        <select id="edit_area_id" name="area_id" class="form-control"
                            style="color:#ffffff;">
                            <option value="" style="color:#ffffff;background-color:#2d4a2d;">-- Select --</option>
                            <?php foreach ($areasList as $a): ?>
                                <option value="<?php echo $a['id']; ?>"
                                    style="color:#ffffff;background-color:#2d4a2d;">
=======
                        <select id="edit_area_id" name="area_id" class="form-control">
                            <option value="">-- Select --</option>
                            <?php foreach ($areasList as $a): ?>
                                <option value="<?php echo $a['id']; ?>">
>>>>>>> Side
                                    <?php echo sanitize($a['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category <span style="color:var(--error);">*</span></label>
<<<<<<< HEAD
                        <select id="edit_category_id" name="category_id" class="form-control"
                            style="color:#ffffff;" required>
                            <option value="" style="color:#ffffff;background-color:#2d4a2d;">-- Select --</option>
                            <?php foreach ($categoriesList as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"
                                    style="color:#ffffff;background-color:#2d4a2d;">
=======
                        <select id="edit_category_id" name="category_id" class="form-control" required>
                            <option value="">-- Select --</option>
                            <?php foreach ($categoriesList as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>">
>>>>>>> Side
                                    <?php echo sanitize($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

<<<<<<< HEAD
                <!-- Date + Duration — same row -->
                <div style="display:flex; gap:1.5rem; margin-bottom:1.25rem; flex-wrap:wrap; align-items:flex-end;">
                    <div class="form-group" style="margin-bottom:0; min-width:160px; flex:0 0 160px;">
                        <label class="form-label">
                            Entry Date <span style="color:var(--error);">*</span>
                        </label>
                        <input type="date" id="edit_entry_date" name="entry_date"
                            class="form-control"
                            style="color:#ffffff; width:100%; box-sizing:border-box;" required>
                    </div>
                    <div class="form-group" style="margin-bottom:0; min-width:190px; flex:0 0 190px;">
                        <label class="form-label">Duration</label>
                        <select id="edit_duration" name="duration" class="form-control"
                            style="color:#ffffff; width:100%; box-sizing:border-box;">
                            <option value="" style="color:#ffffff;background-color:#2d4a2d;">-- Select Duration --</option>
=======
                <div style="display:flex; gap:1.25rem; margin-bottom:1.25rem; flex-wrap:wrap; align-items:flex-end;">
                    <div class="form-group" style="margin-bottom:0; min-width:155px; flex:0 0 155px;">
                        <label class="form-label">Entry Date <span style="color:var(--error);">*</span></label>
                        <input type="date" id="edit_entry_date" name="entry_date"
                            class="form-control" required>
                    </div>
                    <div class="form-group" style="margin-bottom:0; min-width:185px; flex:0 0 185px;">
                        <label class="form-label">Duration</label>
                        <select id="edit_duration" name="duration" class="form-control">
                            <option value="">-- Select Duration --</option>
>>>>>>> Side
                            <?php
                            $durations = [
                                '15 Min','30 Min','45 Min',
                                '1 Hour','1 Hour 15 Min','1 Hour 30 Min','1 Hour 45 Min',
                                '2 Hours','2 Hours 15 Min','2 Hours 30 Min',
                                '3 Hours','3 Hours Above'
                            ];
<<<<<<< HEAD
                            foreach ($durations as $d):
                            ?>
                            <option value="<?php echo $d; ?>"
                                style="color:#ffffff;background-color:#2d4a2d;">
                                <?php echo $d; ?>
                            </option>
=======
                            foreach ($durations as $d): ?>
                            <option value="<?php echo $d; ?>"><?php echo $d; ?></option>
>>>>>>> Side
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

<<<<<<< HEAD
                <!-- Per-person rows -->
=======
>>>>>>> Side
                <div style="margin-bottom:1.25rem;">
                    <label class="form-label" style="margin-bottom:0.6rem; display:block;">
                        <i class="fa-solid fa-users"></i> People in this Group
                    </label>
<<<<<<< HEAD
                    <!-- Column headers -->
                    <div style="display:grid; grid-template-columns:1fr 1fr 1fr;
                                gap:1.5rem; margin-bottom:0.4rem; padding:0 2px;">
                        <span class="form-label" style="margin:0;">Name <span style="color:var(--error);">*</span></span>
                        <span class="form-label" style="margin:0;">Mobile <span style="color:var(--error);">*</span></span>
                        <span class="form-label" style="margin:0;">Remarks</span>
                    </div>
                    <!-- JS se rows inject hongi -->
                    <div id="editGroupRows"></div>
                </div>

                <div style="display:flex; gap:1rem; justify-content:flex-end;">
=======
                    <div style="display:grid; grid-template-columns:1fr 1fr 1fr;
                                gap:1.25rem; margin-bottom:0.4rem; padding:0 2px;">
                        <span class="form-label" style="margin:0;">Name <span style="color:var(--error);">*</span></span>
                        <span class="form-label" style="margin:0;">Mobile</span>
                        <span class="form-label" style="margin:0;">Remarks</span>
                    </div>
                    <div id="editGroupRows"></div>
                </div>

                <div style="display:flex; gap:1rem; justify-content:flex-end; flex-wrap:wrap;">
>>>>>>> Side
                    <button type="button" class="btn btn-secondary" onclick="closeEditModal()">
                        <i class="fa-solid fa-xmark"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
<<<<<<< HEAD
                        <i class="fa-solid fa-save"></i> Save All Changes
=======
                        <i class="fa-solid fa-save"></i> Save Changes
>>>>>>> Side
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<<<<<<< HEAD
<!-- PHP se groups data JS mein pass karo — PDF/Print dono iske liye use karenge -->
<script>
// Saara grouped data PHP se JS mein inject ho raha hai
// PDF aur Print dono isi data se bante hain — DOM parsing nahi
const REPORT_GROUPS = <?php
    $jsGroups = [];
    $seq      = 1;
=======
<!-- PHP groups → JS -->
<script>
const REPORT_GROUPS = <?php
    $jsGroups  = [];
    $seq       = 1;
>>>>>>> Side
    $prevCatJs = null;
    foreach ($groups as $g) {
        $rows = [];
        foreach ($g['rows'] as $r) {
<<<<<<< HEAD
            $rawName = $r['entry_name'];
            // [Count: X] → People: X
            $displayName = preg_match('/^\[Count:\s*(\d+)\]$/', $rawName, $m)
                ? 'People: ' . $m[1]
                : $rawName;
            $rows[] = [
                'name'   => $displayName,
                'mobile' => $r['mobile_number'] !== '' ? $r['mobile_number'] : '—',
                'remarks'=> $r['remarks'] !== '' ? $r['remarks'] : '—',
=======
            $rawName     = $r['entry_name'];
            $isCountRow  = (bool) preg_match('/^\[Count:\s*(\d+)\]$/', $rawName, $m);
            $displayName = $isCountRow ? 'People: ' . $m[1] : $rawName;
            $rows[] = [
                'id'         => $r['id'],
                'name'       => $displayName,
                'raw_name'   => $rawName,
                'is_count'   => $isCountRow,
                'mobile'     => $r['mobile_number'] !== '' ? $r['mobile_number'] : '',
                'remarks'    => $r['remarks'] !== '' ? $r['remarks'] : '',
>>>>>>> Side
            ];
        }
        $catChanged = ($prevCatJs !== $g['category_name']);
        if ($catChanged) { $seq = 1; $prevCatJs = $g['category_name']; }
        $jsGroups[] = [
            'seq'            => $seq++,
<<<<<<< HEAD
=======
            'batch_id'       => $g['batch_id'],
            'people_id'      => $g['people_id'],
            'center_id'      => $g['center_id'],
            'area_id'        => $g['area_id'],
            'category_id'    => $g['category_id'],
>>>>>>> Side
            'people'         => $g['people_name'],
            'center'         => $g['center_name'],
            'area'           => $g['area_name'] ?? '',
            'category'       => $g['category_name'],
            'category_start' => $catChanged,
            'date'           => date('d-m-Y', strtotime($g['entry_date'])),
<<<<<<< HEAD
=======
            'entry_date'     => $g['entry_date'],
>>>>>>> Side
            'duration'       => $g['duration'] ?? '',
            'rows'           => $rows,
        ];
    }
    echo json_encode($jsGroups, JSON_UNESCAPED_UNICODE);
?>;

<<<<<<< HEAD
// Active filters string (header ke liye)
=======
>>>>>>> Side
const ACTIVE_FILTERS = <?php
    $fParts = [];
    if (!empty($filterPeople)) {
        foreach ($peopleList as $p) {
            if ($p['id'] == $filterPeople) { $fParts[] = 'People: ' . $p['name']; break; }
        }
    }
    if (!empty($filterCenter)) {
        foreach ($centersList as $c) {
            if ($c['id'] == $filterCenter) { $fParts[] = 'Center: ' . $c['name']; break; }
        }
    }
    if (!empty($filterCategories)) {
        $catNames = [];
        foreach ($categoriesList as $cat) {
            if (in_array($cat['id'], $filterCategories)) $catNames[] = $cat['name'];
        }
        if ($catNames) $fParts[] = 'Category: ' . implode(', ', $catNames);
    }
    if (!empty($filterDate))  $fParts[] = 'Date: '  . date('d-m-Y', strtotime($filterDate));
    if (!empty($filterMonth)) {
        $months = ['January','February','March','April','May','June',
                   'July','August','September','October','November','December'];
        [$yr, $mo] = explode('-', $filterMonth);
        $fParts[] = 'Month: ' . $months[(int)$mo - 1] . ' ' . $yr;
    }
    echo json_encode(empty($fParts) ? 'None' : implode(' | ', $fParts));
?>;
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>

<script>
<<<<<<< HEAD
=======
// ── Helpers ───────────────────────────────────────────────────────────────────
function escHtml(str) {
    return String(str || '')
        .replace(/&/g,'&amp;').replace(/"/g,'&quot;')
        .replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

>>>>>>> Side
// ── Edit Modal ────────────────────────────────────────────────────────────────
function openEditModal(group) {
    document.getElementById('edit_batch_id').value    = group.batch_id   || '';
    document.getElementById('edit_people_id').value   = group.people_id;
    document.getElementById('edit_center_id').value   = group.center_id;
    document.getElementById('edit_area_id').value     = group.area_id    || '';
    document.getElementById('edit_category_id').value = group.category_id;
    document.getElementById('edit_entry_date').value  = group.entry_date;
    document.getElementById('edit_duration').value    = group.duration   || '';

    const container = document.getElementById('editGroupRows');
    container.innerHTML = '';

    group.rows.forEach(function(r) {
<<<<<<< HEAD
=======
        // Hidden entry id
>>>>>>> Side
        const idInput = document.createElement('input');
        idInput.type  = 'hidden';
        idInput.name  = 'entry_ids[]';
        idInput.value = r.id;
        container.appendChild(idInput);

<<<<<<< HEAD
        const row = document.createElement('div');
        row.style.cssText = 'display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.5rem;margin-bottom:0.75rem;align-items:start;padding:0 2px;';
        row.innerHTML = `
            <div style="min-width:0;">
                <input type="text" name="name[]" class="form-control"
                    style="color:#ffffff;width:100%;box-sizing:border-box;display:block;"
                    placeholder="Full Name" value="${escHtml(r.entry_name)}" required autocomplete="off">
            </div>
            <div style="min-width:0;">
                <input type="tel" name="mobile_number[]" class="form-control"
                    style="color:#ffffff;width:100%;box-sizing:border-box;display:block;"
                    placeholder="10-digit Mobile" value="${escHtml(r.mobile_number)}"
                    required pattern="[0-9]{10}" title="Must be 10 digits" maxlength="10">
            </div>
            <div style="min-width:0;">
                <input type="text" name="remarks[]" class="form-control"
                    style="color:#ffffff;width:100%;box-sizing:border-box;display:block;"
                    placeholder="Remarks (optional)" value="${escHtml(r.remarks || '')}">
=======
        const isCount = r.is_count;

        const row = document.createElement('div');
        row.style.cssText = 'display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.25rem;margin-bottom:0.75rem;align-items:start;';

        // For [Count:X] rows show name as read-only and mobile as disabled
        row.innerHTML = `
            <div style="min-width:0;">
                <input type="text" name="name[]" class="form-control"
                    style="width:100%;box-sizing:border-box;display:block;
                           ${isCount ? 'opacity:0.6;cursor:not-allowed;' : ''}"
                    placeholder="Full Name"
                    value="${escHtml(r.raw_name || r.name)}"
                    ${isCount ? 'readonly' : 'required'}
                    autocomplete="off">
            </div>
            <div style="min-width:0;">
                <input type="tel" name="mobile_number[]" class="form-control"
                    style="width:100%;box-sizing:border-box;display:block;
                           ${isCount ? 'opacity:0.6;cursor:not-allowed;' : ''}"
                    placeholder="${isCount ? 'N/A (count entry)' : '10-digit Mobile'}"
                    value="${escHtml(r.mobile)}"
                    ${isCount ? 'readonly' : 'required pattern="[0-9]{10}" title="Must be 10 digits" maxlength="10"'}>
            </div>
            <div style="min-width:0;">
                <input type="text" name="remarks[]" class="form-control"
                    style="width:100%;box-sizing:border-box;display:block;"
                    placeholder="Remarks (optional)"
                    value="${escHtml(r.remarks || '')}">
>>>>>>> Side
            </div>`;
        container.appendChild(row);
    });

    document.getElementById('editModalOverlay').classList.add('active');
<<<<<<< HEAD
=======
    document.body.style.overflow = 'hidden';
>>>>>>> Side
}

function closeEditModal() {
    document.getElementById('editModalOverlay').classList.remove('active');
<<<<<<< HEAD
=======
    document.body.style.overflow = '';
>>>>>>> Side
}

window.addEventListener('click', function(e) {
    if (e.target === document.getElementById('editModalOverlay')) closeEditModal();
});

<<<<<<< HEAD
function escHtml(str) {
    return String(str)
        .replace(/&/g,'&amp;').replace(/"/g,'&quot;')
        .replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

// ── Shared: build flat rows array for PDF/Print ───────────────────────────────
// Returns array of objects: { seq, people, center, area, category, name, mobile, remarks, date, isFirst, rowCount }
=======
window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeEditModal();
});

// ── Build flat rows for PDF/Print ─────────────────────────────────────────────
>>>>>>> Side
function buildFlatRows() {
    const flat = [];
    REPORT_GROUPS.forEach(function(g) {
        g.rows.forEach(function(r, ri) {
            flat.push({
                seq      : ri === 0 ? String(g.seq) : '',
                people   : ri === 0 ? g.people + (g.center ? '\n' + g.center : '') + (g.area ? '\n' + g.area : '') : '',
                category : ri === 0 ? g.category : '',
                name     : r.name,
<<<<<<< HEAD
                mobile   : r.mobile,
                remarks  : r.remarks,
                date     : ri === 0 ? g.date : '',
=======
                mobile   : r.mobile || '—',
                remarks  : r.remarks || '—',
                date     : ri === 0 ? g.date : '',
                duration : ri === 0 ? (g.duration || '') : '',
>>>>>>> Side
                isFirst  : ri === 0,
                rowCount : g.rows.length,
            });
        });
    });
    return flat;
}

// ── PDF Export ────────────────────────────────────────────────────────────────
function exportPDF() {
    const { jsPDF } = window.jspdf;
<<<<<<< HEAD
    const doc = new jsPDF('l', 'pt', 'a4'); // Landscape for more columns

=======
    const doc   = new jsPDF('l', 'pt', 'a4');
>>>>>>> Side
    const pageW = doc.internal.pageSize.getWidth();
    const pageH = doc.internal.pageSize.getHeight();
    const margin = 30;

<<<<<<< HEAD
    // ── Title ──
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(22);
    doc.setTextColor(30, 41, 59);
    doc.text('Sant Entry System — Report', margin, 38);

    // ── Sub-info ──
    doc.setFont('helvetica', 'normal');
    doc.setFontSize(11);
    doc.setTextColor(100, 116, 139);
    doc.text('Filters: ' + ACTIVE_FILTERS, margin, 55);
    doc.text('Generated: ' + new Date().toLocaleString('en-IN'), margin, 69);

    // ── Divider ──
    doc.setDrawColor(200, 210, 225);
    doc.setLineWidth(0.5);
    doc.line(margin, 76, pageW - margin, 76);

    // ── Build table body from REPORT_GROUPS — category headers included ──
=======
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(16);
    doc.setTextColor(30, 41, 59);
    doc.text('Sant Seva Report', margin, 35);

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(8.5);
    doc.setTextColor(100, 116, 139);
    doc.text('Filters: ' + ACTIVE_FILTERS, margin, 50);
    doc.text('Generated: ' + new Date().toLocaleString('en-IN'), margin, 62);

    doc.setDrawColor(200, 210, 225);
    doc.setLineWidth(0.5);
    doc.line(margin, 68, pageW - margin, 68);

>>>>>>> Side
    const head = [['#', 'People / Center / Area', 'Category', 'Name', 'Mobile', 'Remarks', 'Date', 'Duration']];
    const body = [];

    REPORT_GROUPS.forEach(function(g) {
        if (g.category_start) {
<<<<<<< HEAD
            body.push([
                { content: g.category, colSpan: 8,
                  styles: { fillColor: [59, 79, 138], textColor: [255,255,255],
                            fontStyle: 'bold', fontSize: 11, halign: 'left',
                            cellPadding: { top:5, bottom:5, left:7, right:7 } } }
            ]);
        }
        g.rows.forEach(function(r, ri) {
            const peopleCell = ri === 0
=======
            body.push([{
                content: g.category, colSpan: 8,
                styles: { fillColor: [59, 79, 138], textColor: [255,255,255],
                          fontStyle: 'bold', fontSize: 8.5, halign: 'left',
                          cellPadding: { top:4, bottom:4, left:6, right:6 } }
            }]);
        }
        g.rows.forEach(function(r, ri) {
            const pc = ri === 0
>>>>>>> Side
                ? g.people + (g.center ? '\n' + g.center : '') + (g.area ? '\n' + g.area : '')
                : '';
            body.push([
                ri === 0 ? String(g.seq) : '',
<<<<<<< HEAD
                peopleCell,
                ri === 0 ? g.category : '',
                r.name,
                r.mobile,
                r.remarks || '',
=======
                pc,
                ri === 0 ? g.category : '',
                r.name,
                r.mobile || '—',
                r.remarks || '—',
>>>>>>> Side
                ri === 0 ? g.date : '',
                ri === 0 ? (g.duration || '') : '',
            ]);
        });
    });

    const usableW = pageW - margin * 2;

    doc.autoTable({
<<<<<<< HEAD
        head : head,
        body : body,
        startY: 84,
=======
        head, body,
        startY: 76,
>>>>>>> Side
        margin: { left: margin, right: margin },
        tableWidth: usableW,
        theme: 'grid',
        headStyles: {
<<<<<<< HEAD
            fillColor  : [55, 65, 120],
            textColor  : [255, 255, 255],
            fontStyle  : 'bold',
            fontSize   : 11,
            cellPadding: 6,
            halign     : 'center',
            valign     : 'middle',
        },
        bodyStyles: {
            fontSize   : 10,
            textColor  : [40, 50, 70],
            cellPadding: 5,
            valign     : 'middle',
            lineColor  : [210, 218, 230],
            lineWidth  : 0.3,
        },
        alternateRowStyles: {
            fillColor: [245, 247, 252],
        },
        columnStyles: {
            0: { cellWidth: usableW * 0.04,  halign: 'center', fontStyle: 'bold' },
            1: { cellWidth: usableW * 0.18 },
            2: { cellWidth: usableW * 0.11 },
            3: { cellWidth: usableW * 0.16 },
            4: { cellWidth: usableW * 0.11,  halign: 'center' },
            5: { cellWidth: usableW * 0.16 },
            6: { cellWidth: usableW * 0.12,  halign: 'center' },
            7: { cellWidth: usableW * 0.12,  halign: 'center' },
        },
        // Draw light top border for each new group (first sub-row)
        didParseCell: function(data) {
            if (data.section === 'body') {
                const rowIdx = data.row.index;
                // Find flat rows to check isFirst
                let flat = buildFlatRows();
                if (flat[rowIdx] && flat[rowIdx].isFirst && rowIdx > 0) {
                    data.cell.styles.lineColor = [100, 120, 200];
                    data.cell.styles.lineWidth = { top: 1, right: 0.3, bottom: 0.3, left: 0.3 };
                }
            }
        },
        didDrawPage: function(data) {
            // Footer
            doc.setFontSize(10);
            doc.setTextColor(160, 170, 185);
            const pageNum = 'Page ' + doc.internal.getNumberOfPages();
            doc.text(pageNum, pageW - margin, pageH - 15, { align: 'right' });
            doc.text('Sant Entry System', margin, pageH - 15);
        },
    });

    doc.save('Sant_Entry_Report_' + new Date().toISOString().slice(0,10) + '.pdf');
}

// ── Print — exact same layout & colors as PDF ────────────────────────────────
function printReport() {
    const groupColors = ['#ffffff', '#f0f4ff'];
    const headerBg    = '#374178';
    const catHeaderBg = '#3b4f8a';
    const borderColor = '#c7d2fe';
    const groupBorder = '2px solid ' + borderColor;

    let tableRows = '';
    let catGroupIdx = 0; // reset per category

    REPORT_GROUPS.forEach(function(g, gi) {
        // ── Category header row ──
        if (g.category_start) {
            catGroupIdx = 0;
            tableRows += `<tr>
                <td colspan="8"
                    style="background:${catHeaderBg};color:#fff;font-weight:700;
                           font-size:12px;padding:6px 9px;
                           border-top:3px solid #2d3a6e;letter-spacing:0.03em;">
=======
            fillColor: [55, 65, 120], textColor: [255,255,255],
            fontStyle: 'bold', fontSize: 8.5, cellPadding: 5,
            halign: 'center', valign: 'middle',
        },
        bodyStyles: {
            fontSize: 8, textColor: [40, 50, 70],
            cellPadding: 4, valign: 'middle',
            lineColor: [210, 218, 230], lineWidth: 0.3,
        },
        alternateRowStyles: { fillColor: [245, 247, 252] },
        columnStyles: {
            0: { cellWidth: usableW * 0.04, halign: 'center', fontStyle: 'bold' },
            1: { cellWidth: usableW * 0.18 },
            2: { cellWidth: usableW * 0.11 },
            3: { cellWidth: usableW * 0.16 },
            4: { cellWidth: usableW * 0.11, halign: 'center' },
            5: { cellWidth: usableW * 0.16 },
            6: { cellWidth: usableW * 0.12, halign: 'center' },
            7: { cellWidth: usableW * 0.12, halign: 'center' },
        },
        didDrawPage: function(data) {
            doc.setFontSize(7.5);
            doc.setTextColor(160, 170, 185);
            doc.text('Page ' + doc.internal.getNumberOfPages(), pageW - margin, pageH - 15, { align: 'right' });
            doc.text('Sant Seva Report', margin, pageH - 15);
        },
    });

    doc.save('Sant_Seva_Report_' + new Date().toISOString().slice(0,10) + '.pdf');
}

// ── Print ─────────────────────────────────────────────────────────────────────
function printReport() {
    const groupColors = ['#ffffff', '#f5f3ff'];
    const headerBg    = '#374178';
    const catHeaderBg = '#4c1d95';
    const borderColor = '#c4b5fd';

    let tableRows = '';
    let catGroupIdx = 0;

    REPORT_GROUPS.forEach(function(g) {
        if (g.category_start) {
            catGroupIdx = 0;
            tableRows += `<tr>
                <td colspan="8" style="background:${catHeaderBg};color:#fff;font-weight:700;
                    font-size:9.5px;padding:5px 8px;border-top:3px solid #2d1b69;letter-spacing:0.04em;">
>>>>>>> Side
                    &#127991; ${g.category}
                </td>
            </tr>`;
        }

        const bg  = groupColors[catGroupIdx % 2];
        catGroupIdx++;
        const rc  = g.rows.length;
<<<<<<< HEAD
        const topBorderStyle = !g.category_start || catGroupIdx > 1
            ? 'border-top:' + groupBorder + ';' : '';

        g.rows.forEach(function(r, ri) {
            const isFirst = ri === 0;
            const trStyle = 'background:' + bg + ';' + (isFirst && catGroupIdx > 1 ? topBorderStyle : '');

=======
        const topBorder = catGroupIdx > 1 ? 'border-top:2px solid ' + borderColor + ';' : '';

        g.rows.forEach(function(r, ri) {
            const isFirst  = ri === 0;
            const trStyle  = 'background:' + bg + ';' + (isFirst ? topBorder : '');
>>>>>>> Side
            tableRows += `<tr style="${trStyle}">`;

            if (isFirst) {
                tableRows += `<td rowspan="${rc}" style="text-align:center;font-weight:700;vertical-align:middle;background:${bg};border:1px solid #dde3ef;">${g.seq}</td>`;
<<<<<<< HEAD
                const areaLine = g.area
                    ? `<br><span style="color:#6b7280;font-size:0.78em;">${g.area}</span>`
                    : '';
=======
                const areaLine = g.area ? `<br><span style="color:#6b7280;font-size:0.78em;">${g.area}</span>` : '';
>>>>>>> Side
                tableRows += `<td rowspan="${rc}" style="vertical-align:middle;background:${bg};border:1px solid #dde3ef;">
                    <strong>${g.people}</strong><br>
                    <span style="color:#6b7280;">${g.center}</span>${areaLine}
                </td>`;
                tableRows += `<td rowspan="${rc}" style="vertical-align:middle;background:${bg};border:1px solid #dde3ef;">${g.category}</td>`;
            }

            tableRows += `<td style="background:${bg};border:1px solid #dde3ef;">${r.name}</td>`;
<<<<<<< HEAD
            tableRows += `<td style="text-align:center;background:${bg};border:1px solid #dde3ef;">${r.mobile}</td>`;
=======
            tableRows += `<td style="text-align:center;background:${bg};border:1px solid #dde3ef;">${r.mobile || '—'}</td>`;
>>>>>>> Side
            tableRows += `<td style="background:${bg};border:1px solid #dde3ef;">${r.remarks || ''}</td>`;

            if (isFirst) {
                tableRows += `<td rowspan="${rc}" style="text-align:center;vertical-align:middle;background:${bg};border:1px solid #dde3ef;">${g.date}</td>`;
                tableRows += `<td rowspan="${rc}" style="text-align:center;vertical-align:middle;background:${bg};border:1px solid #dde3ef;">${g.duration || ''}</td>`;
            }

            tableRows += '</tr>';
        });
    });

    const totalRecords = REPORT_GROUPS.reduce(function(s, g) { return s + g.rows.length; }, 0);

    const html = `<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<<<<<<< HEAD
<title>Sant Entry Report</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body {
    font-family: Arial, sans-serif;
    font-size: 10.5px;
    color: #1e293b;
    padding: 18px 20px;
  }

  /* ── Header ── */
  .rpt-title {
    font-size: 20px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 4px;
  }
  .rpt-meta {
    font-size: 11px;
    color: #64748b;
    margin-bottom: 3px;
  }
  .rpt-divider {
    border: none;
    border-top: 1.5px solid #c7d2fe;
    margin: 10px 0 13px;
  }
  .rpt-summary {
    font-size: 11px;
    color: #374151;
    margin-bottom: 10px;
  }

  /* ── Table ── */
  table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
  }
  thead tr {
    background: ${headerBg};
    color: #fff;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }
  thead th {
    padding: 7px 6px;
    text-align: left;
    font-weight: 600;
    border: 1px solid #4f5897;
    font-size: 12px;
  }
  thead th.c { text-align: center; }
  tbody td {
    padding: 6px 6px;
    vertical-align: middle;
    font-size: 11.5px;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }

  /* ── Footer ── */
  .rpt-footer {
    margin-top: 12px;
    font-size: 10px;
    color: #94a3b8;
    display: flex;
    justify-content: space-between;
  }

  @media print {
    body { padding: 6px 8px; }
    @page { margin: 8mm; size: A4 landscape; }
  }
</style>
</head>
<body>

<div class="rpt-title">Sant Entry System &mdash; Report</div>
=======
<title>Sant Seva Report</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family:Arial,sans-serif; font-size:10.5px; color:#1e293b; padding:18px 20px; }
  .rpt-title  { font-size:16px; font-weight:700; color:#1e293b; margin-bottom:3px; }
  .rpt-meta   { font-size:8.5px; color:#64748b; margin-bottom:2px; }
  .rpt-divider{ border:none; border-top:1.5px solid #c4b5fd; margin:9px 0 11px; }
  .rpt-summary{ font-size:9px; color:#374151; margin-bottom:9px; }
  table { width:100%; border-collapse:collapse; font-size:9.5px; }
  thead tr { background:${headerBg}; color:#fff; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
  thead th { padding:6px 5px; text-align:left; font-weight:600; border:1px solid #4f5897; }
  thead th.c { text-align:center; }
  tbody td { padding:5px; vertical-align:middle; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
  .rpt-footer { margin-top:10px; font-size:8px; color:#94a3b8; display:flex; justify-content:space-between; }
  @media print { body { padding:6px 8px; } @page { margin:8mm; size:A4 landscape; } }
</style>
</head>
<body>
<div class="rpt-title">Sant Seva Report</div>
>>>>>>> Side
<div class="rpt-meta">Filters: ${ACTIVE_FILTERS}</div>
<div class="rpt-meta">Generated: ${new Date().toLocaleString('en-IN')}</div>
<hr class="rpt-divider">
<div class="rpt-summary">${REPORT_GROUPS.length} group(s) &nbsp;&bull;&nbsp; ${totalRecords} record(s)</div>
<<<<<<< HEAD

=======
>>>>>>> Side
<table>
  <thead>
    <tr>
      <th class="c" style="width:4%">#</th>
      <th style="width:16%">People / Center / Area</th>
      <th style="width:10%">Category</th>
      <th style="width:15%">Name</th>
      <th class="c" style="width:11%">Mobile</th>
      <th style="width:16%">Remarks</th>
      <th class="c" style="width:10%">Date</th>
      <th class="c" style="width:10%">Duration</th>
    </tr>
  </thead>
<<<<<<< HEAD
  <tbody>
    ${tableRows}
  </tbody>
</table>

<div class="rpt-footer">
  <span>Sant Entry System</span>
  <span>Printed: ${new Date().toLocaleString('en-IN')}</span>
</div>

=======
  <tbody>${tableRows}</tbody>
</table>
<div class="rpt-footer">
  <span>Sant Seva Report</span>
  <span>Printed: ${new Date().toLocaleString('en-IN')}</span>
</div>
>>>>>>> Side
</body>
</html>`;

    const win = window.open('', '_blank', 'width=1100,height=720');
    win.document.write(html);
    win.document.close();
    win.focus();
    setTimeout(function() { win.print(); }, 450);
}
</script>

<?php require_once 'footer.php'; ?>