<?php
require_once 'header.php';

$successMsg = '';
<<<<<<< HEAD
$errorMsg = '';
$activeTab = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id']) && isset($_POST['delete_type'])) {
        $id = intval($_POST['delete_id']);
        $type = $_POST['delete_type'];
        $table = '';
        $displayName = '';
        
=======
$errorMsg   = '';
$activeTab  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ── Delete ──
    if (isset($_POST['delete_id']) && isset($_POST['delete_type'])) {
        $id   = intval($_POST['delete_id']);
        $type = $_POST['delete_type'];
        $table = $displayName = '';

>>>>>>> Side
        switch ($type) {
            case 'people':   $table = 'masters_people';     $displayName = 'Person';   break;
            case 'center':   $table = 'masters_centers';    $displayName = 'Center';   break;
            case 'area':     $table = 'masters_areas';      $displayName = 'Area';     break;
            case 'category': $table = 'masters_categories'; $displayName = 'Category'; break;
        }
<<<<<<< HEAD
        
=======

>>>>>>> Side
        if ($table) {
            $activeTab = $type;
            try {
                $stmt = $pdo->prepare("DELETE FROM `$table` WHERE id = ?");
                $stmt->execute([$id]);
                $successMsg = "$displayName deleted successfully!";
            } catch (PDOException $e) {
                if ($e->getCode() == '23000') {
<<<<<<< HEAD
                    $errorMsg = "Cannot delete this $displayName because it is currently linked to data entries.";
=======
                    $errorMsg = "Cannot delete this $displayName because it is linked to existing entries.";
>>>>>>> Side
                } else {
                    $errorMsg = "Database error: " . $e->getMessage();
                }
            }
        }
<<<<<<< HEAD
    }
    elseif (isset($_POST['action'])) {
=======

    // ── Add / Edit ──
    } elseif (isset($_POST['action'])) {
>>>>>>> Side
        $action = trim($_POST['action']);
        $value  = trim($_POST['name'] ?? '');
        $editId = trim($_POST['edit_id'] ?? '');

        if (empty($value)) {
<<<<<<< HEAD
            $errorMsg = "Value cannot be empty!";
            $activeTab = $action;
        } else {
            $table = '';
            $displayName = '';
=======
            $errorMsg  = "Value cannot be empty!";
            $activeTab = $action;
        } else {
            $table = $displayName = '';
>>>>>>> Side

            switch ($action) {
                case 'people':   $table = 'masters_people';     $displayName = 'Person';   break;
                case 'center':   $table = 'masters_centers';    $displayName = 'Center';   break;
                case 'area':     $table = 'masters_areas';      $displayName = 'Area';     break;
                case 'category': $table = 'masters_categories'; $displayName = 'Category'; break;
            }

            if ($table) {
                $activeTab = $action;
                try {
                    if ($action === 'area') {
<<<<<<< HEAD
                        // Area ke liye center_id bhi save hoga
=======
>>>>>>> Side
                        $centerId = intval($_POST['area_center_id'] ?? 0);
                        if (empty($centerId)) {
                            $errorMsg = "Please select a center for this area.";
                        } elseif (!empty($editId)) {
<<<<<<< HEAD
                            $stmt = $pdo->prepare("SELECT id FROM masters_areas WHERE LOWER(name) = LOWER(?) AND center_id = ? AND id != ?");
=======
                            $stmt = $pdo->prepare("SELECT id FROM masters_areas WHERE LOWER(name)=LOWER(?) AND center_id=? AND id!=?");
>>>>>>> Side
                            $stmt->execute([$value, $centerId, $editId]);
                            if ($stmt->fetch()) {
                                $errorMsg = "Area '$value' already exists for this center!";
                            } else {
<<<<<<< HEAD
                                $stmt = $pdo->prepare("UPDATE masters_areas SET name = ?, center_id = ? WHERE id = ?");
=======
                                $stmt = $pdo->prepare("UPDATE masters_areas SET name=?, center_id=? WHERE id=?");
>>>>>>> Side
                                $stmt->execute([$value, $centerId, $editId]);
                                $successMsg = "Area updated to '$value' successfully!";
                            }
                        } else {
<<<<<<< HEAD
                            $stmt = $pdo->prepare("SELECT id FROM masters_areas WHERE LOWER(name) = LOWER(?) AND center_id = ?");
=======
                            $stmt = $pdo->prepare("SELECT id FROM masters_areas WHERE LOWER(name)=LOWER(?) AND center_id=?");
>>>>>>> Side
                            $stmt->execute([$value, $centerId]);
                            if ($stmt->fetch()) {
                                $errorMsg = "Area '$value' already exists for this center!";
                            } else {
                                $stmt = $pdo->prepare("INSERT INTO masters_areas (center_id, name) VALUES (?, ?)");
                                $stmt->execute([$centerId, $value]);
                                $successMsg = "Area '$value' added successfully!";
                            }
                        }
                    } elseif (!empty($editId)) {
<<<<<<< HEAD
                        $stmt = $pdo->prepare("SELECT id FROM `$table` WHERE LOWER(name) = LOWER(?) AND id != ?");
=======
                        $stmt = $pdo->prepare("SELECT id FROM `$table` WHERE LOWER(name)=LOWER(?) AND id!=?");
>>>>>>> Side
                        $stmt->execute([$value, $editId]);
                        if ($stmt->fetch()) {
                            $errorMsg = "$displayName '$value' already exists!";
                        } else {
<<<<<<< HEAD
                            $stmt = $pdo->prepare("UPDATE `$table` SET name = ? WHERE id = ?");
=======
                            $stmt = $pdo->prepare("UPDATE `$table` SET name=? WHERE id=?");
>>>>>>> Side
                            $stmt->execute([$value, $editId]);
                            $successMsg = "$displayName updated to '$value' successfully!";
                        }
                    } else {
<<<<<<< HEAD
                        $stmt = $pdo->prepare("SELECT id FROM `$table` WHERE LOWER(name) = LOWER(?)");
=======
                        $stmt = $pdo->prepare("SELECT id FROM `$table` WHERE LOWER(name)=LOWER(?)");
>>>>>>> Side
                        $stmt->execute([$value]);
                        if ($stmt->fetch()) {
                            $errorMsg = "$displayName '$value' already exists!";
                        } else {
                            $stmt = $pdo->prepare("INSERT INTO `$table` (name) VALUES (?)");
                            $stmt->execute([$value]);
                            $successMsg = "$displayName '$value' added successfully!";
                        }
                    }
                } catch (PDOException $e) {
                    $errorMsg = "Database error: " . $e->getMessage();
                }
            }
        }
    }
}

try {
    $peopleList     = $pdo->query("SELECT * FROM masters_people     ORDER BY name ASC")->fetchAll();
    $centersList    = $pdo->query("SELECT * FROM masters_centers    ORDER BY name ASC")->fetchAll();
<<<<<<< HEAD
    // Area ke saath center name bhi fetch karo JOIN se
=======
>>>>>>> Side
    $areasList      = $pdo->query("
        SELECT a.*, c.name AS center_name
        FROM masters_areas a
        LEFT JOIN masters_centers c ON a.center_id = c.id
        ORDER BY c.name ASC, a.name ASC
    ")->fetchAll();
    $categoriesList = $pdo->query("SELECT * FROM masters_categories ORDER BY name ASC")->fetchAll();
} catch (PDOException $e) {
    die("Error fetching master lists: " . $e->getMessage());
}
?>

<div class="page-header">
<<<<<<< HEAD
    <h1><i class="fa-solid fa-folder-plus"></i> Create Master Data</h1>
    <p>Manage list options for People, Centers, Areas, and Categories</p>
=======
    <h1><i class="fa-solid fa-folder-plus"></i> Master Data</h1>
    <p>Manage People, Centers, Areas, and Categories</p>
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

<<<<<<< HEAD
<?php $inputStyle = 'color:#ffffff; padding-left:0.9rem; padding-right:0.9rem;'; ?>

=======
>>>>>>> Side
<div class="grid-2">

    <!-- ── People ── -->
    <div class="glass-card">
        <h2 class="card-title">
<<<<<<< HEAD
            <i class="fa-solid fa-users"></i> Add New People
=======
            <i class="fa-solid fa-users"></i> People
            <span class="badge" style="margin-left:auto;"><?php echo count($peopleList); ?></span>
>>>>>>> Side
        </h2>
        <form action="create_master.php" method="POST" id="form-people">
            <input type="hidden" name="action" value="people">
            <div class="form-group">
                <label class="form-label" for="people_name">Person's Name</label>
                <input type="text" id="people_name" name="name" class="form-control"
<<<<<<< HEAD
                    style="<?php echo $inputStyle; ?>"
                    placeholder="Enter person name..." required autocomplete="off">
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Add Person
            </button>
        </form>
        <div style="margin-top:1.5rem;">
            <h4 class="form-label">Existing People (<?php echo count($peopleList); ?>)</h4>
            <div class="master-item-list">
                <?php if (empty($peopleList)): ?>
                    <span style="color:var(--text-secondary); font-size:0.85rem;">No items yet.</span>
                <?php else: ?>
                    <?php foreach ($peopleList as $p): ?>
                        <div class="master-item">
                            <span><i class="fa-solid fa-user"></i> <?php echo sanitize($p['name']); ?></span>
                            <div class="master-actions">
                                <button type="button" class="action-btn edit-btn"
                                    onclick="editMaster('people', <?php echo $p['id']; ?>, '<?php echo sanitize(addslashes($p['name'])); ?>')"
                                    title="Edit"><i class="fa-solid fa-pen"></i></button>
                                <form action="create_master.php" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Are you sure you want to delete this person?');">
                                    <input type="hidden" name="delete_id" value="<?php echo $p['id']; ?>">
                                    <input type="hidden" name="delete_type" value="people">
                                    <button type="submit" class="action-btn delete-btn" title="Delete">
                                        <i class="fa-solid fa-trash"></i></button>
=======
                    placeholder="Enter person name..." required autocomplete="off">
            </div>
            <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Add Person
                </button>
            </div>
        </form>

        <div style="margin-top:1.5rem;">
            <p class="form-label" style="margin-bottom:0.5rem;">Existing People</p>
            <div class="master-item-list">
                <?php if (empty($peopleList)): ?>
                    <span style="color:var(--text-muted); font-size:0.85rem; padding:0.5rem;">No items yet.</span>
                <?php else: ?>
                    <?php foreach ($peopleList as $p): ?>
                        <div class="master-item">
                            <span>
                                <i class="fa-solid fa-user"></i>
                                <?php echo sanitize($p['name']); ?>
                            </span>
                            <div class="master-actions">
                                <button type="button" class="action-btn edit-btn"
                                    onclick="editMaster('people', <?php echo $p['id']; ?>, '<?php echo sanitize(addslashes($p['name'])); ?>')"
                                    title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form action="create_master.php" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Delete this person?');">
                                    <input type="hidden" name="delete_id"   value="<?php echo $p['id']; ?>">
                                    <input type="hidden" name="delete_type" value="people">
                                    <button type="submit" class="action-btn delete-btn" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
>>>>>>> Side
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ── Center ── -->
    <div class="glass-card">
        <h2 class="card-title">
<<<<<<< HEAD
            <i class="fa-solid fa-hotel"></i> Add New Center
=======
            <i class="fa-solid fa-hotel"></i> Centers
            <span class="badge" style="margin-left:auto;"><?php echo count($centersList); ?></span>
>>>>>>> Side
        </h2>
        <form action="create_master.php" method="POST" id="form-center">
            <input type="hidden" name="action" value="center">
            <div class="form-group">
                <label class="form-label" for="center_name">Center Name</label>
                <input type="text" id="center_name" name="name" class="form-control"
<<<<<<< HEAD
                    style="<?php echo $inputStyle; ?>"
                    placeholder="Enter center name..." required autocomplete="off">
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Add Center
            </button>
        </form>
        <div style="margin-top:1.5rem;">
            <h4 class="form-label">Existing Centers (<?php echo count($centersList); ?>)</h4>
            <div class="master-item-list">
                <?php if (empty($centersList)): ?>
                    <span style="color:var(--text-secondary); font-size:0.85rem;">No items yet.</span>
                <?php else: ?>
                    <?php foreach ($centersList as $c): ?>
                        <div class="master-item">
                            <span><i class="fa-solid fa-map-pin"></i> <?php echo sanitize($c['name']); ?></span>
                            <div class="master-actions">
                                <button type="button" class="action-btn edit-btn"
                                    onclick="editMaster('center', <?php echo $c['id']; ?>, '<?php echo sanitize(addslashes($c['name'])); ?>')"
                                    title="Edit"><i class="fa-solid fa-pen"></i></button>
                                <form action="create_master.php" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Are you sure you want to delete this center?');">
                                    <input type="hidden" name="delete_id" value="<?php echo $c['id']; ?>">
                                    <input type="hidden" name="delete_type" value="center">
                                    <button type="submit" class="action-btn delete-btn" title="Delete">
                                        <i class="fa-solid fa-trash"></i></button>
=======
                    placeholder="Enter center name..." required autocomplete="off">
            </div>
            <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Add Center
                </button>
            </div>
        </form>

        <div style="margin-top:1.5rem;">
            <p class="form-label" style="margin-bottom:0.5rem;">Existing Centers</p>
            <div class="master-item-list">
                <?php if (empty($centersList)): ?>
                    <span style="color:var(--text-muted); font-size:0.85rem; padding:0.5rem;">No items yet.</span>
                <?php else: ?>
                    <?php foreach ($centersList as $c): ?>
                        <div class="master-item">
                            <span>
                                <i class="fa-solid fa-map-pin"></i>
                                <?php echo sanitize($c['name']); ?>
                            </span>
                            <div class="master-actions">
                                <button type="button" class="action-btn edit-btn"
                                    onclick="editMaster('center', <?php echo $c['id']; ?>, '<?php echo sanitize(addslashes($c['name'])); ?>')"
                                    title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form action="create_master.php" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Delete this center?');">
                                    <input type="hidden" name="delete_id"   value="<?php echo $c['id']; ?>">
                                    <input type="hidden" name="delete_type" value="center">
                                    <button type="submit" class="action-btn delete-btn" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
>>>>>>> Side
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ── Area ── -->
    <div class="glass-card">
        <h2 class="card-title">
<<<<<<< HEAD
            <i class="fa-solid fa-map"></i> Add New Area
=======
            <i class="fa-solid fa-map"></i> Areas
            <span class="badge" style="margin-left:auto;"><?php echo count($areasList); ?></span>
>>>>>>> Side
        </h2>
        <form action="create_master.php" method="POST" id="form-area">
            <input type="hidden" name="action" value="area">

<<<<<<< HEAD
            <!-- Center dropdown — pehle center select karo -->
=======
>>>>>>> Side
            <div class="form-group">
                <label class="form-label" for="area_center_id">
                    Select Center <span style="color:var(--error);">*</span>
                </label>
<<<<<<< HEAD
                <select id="area_center_id" name="area_center_id" class="form-control"
                    style="color:#ffffff;" required>
                    <option value="" style="color:#ffffff;background-color:#2d4a2d;">-- Select Center --</option>
                    <?php foreach ($centersList as $c): ?>
                        <option value="<?php echo $c['id']; ?>"
                            style="color:#ffffff;background-color:#2d4a2d;">
=======
                <select id="area_center_id" name="area_center_id" class="form-control" required>
                    <option value="">-- Select Center --</option>
                    <?php foreach ($centersList as $c): ?>
                        <option value="<?php echo $c['id']; ?>">
>>>>>>> Side
                            <?php echo sanitize($c['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

<<<<<<< HEAD
            <!-- Area name -->
=======
>>>>>>> Side
            <div class="form-group">
                <label class="form-label" for="area_name">
                    Area Name <span style="color:var(--error);">*</span>
                </label>
                <input type="text" id="area_name" name="name" class="form-control"
<<<<<<< HEAD
                    style="<?php echo $inputStyle; ?>"
                    placeholder="Enter area name..." required autocomplete="off">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Add Area
            </button>
        </form>

        <div style="margin-top:1.5rem;">
            <h4 class="form-label">Existing Areas (<?php echo count($areasList); ?>)</h4>
            <div class="master-item-list">
                <?php if (empty($areasList)): ?>
                    <span style="color:var(--text-secondary); font-size:0.85rem;">No items yet.</span>
=======
                    placeholder="Enter area name..." required autocomplete="off">
            </div>

            <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Add Area
                </button>
            </div>
        </form>

        <div style="margin-top:1.5rem;">
            <p class="form-label" style="margin-bottom:0.5rem;">Existing Areas</p>
            <div class="master-item-list">
                <?php if (empty($areasList)): ?>
                    <span style="color:var(--text-muted); font-size:0.85rem; padding:0.5rem;">No items yet.</span>
>>>>>>> Side
                <?php else: ?>
                    <?php
                    $prevCenter = null;
                    foreach ($areasList as $a):
<<<<<<< HEAD
                        // Center group header
                        if ($prevCenter !== ($a['center_name'] ?? '')):
                            $prevCenter = $a['center_name'] ?? '';
                    ?>
                        <div style="font-size:0.75rem; font-weight:700; color:var(--accent);
                                    padding:0.25rem 0.5rem; margin-top:0.25rem;
                                    letter-spacing:0.04em; text-transform:uppercase;">
                            <i class="fa-solid fa-hotel" style="margin-right:0.3rem;"></i>
=======
                        if ($prevCenter !== ($a['center_name'] ?? '')):
                            $prevCenter = $a['center_name'] ?? '';
                    ?>
                        <div style="
                            font-size:0.72rem; font-weight:700;
                            color:var(--accent); padding:0.3rem 0.5rem 0.1rem;
                            letter-spacing:0.06em; text-transform:uppercase;
                            display:flex; align-items:center; gap:0.35rem;
                        ">
                            <i class="fa-solid fa-hotel"></i>
>>>>>>> Side
                            <?php echo sanitize($prevCenter ?: 'No Center'); ?>
                        </div>
                    <?php endif; ?>
                        <div class="master-item" style="margin-left:0.5rem;">
                            <span>
                                <i class="fa-solid fa-compass"></i>
                                <?php echo sanitize($a['name']); ?>
                            </span>
                            <div class="master-actions">
                                <button type="button" class="action-btn edit-btn"
                                    onclick="editArea(<?php echo $a['id']; ?>, '<?php echo sanitize(addslashes($a['name'])); ?>', <?php echo intval($a['center_id']); ?>)"
<<<<<<< HEAD
                                    title="Edit"><i class="fa-solid fa-pen"></i></button>
                                <form action="create_master.php" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Are you sure you want to delete this area?');">
                                    <input type="hidden" name="delete_id" value="<?php echo $a['id']; ?>">
                                    <input type="hidden" name="delete_type" value="area">
                                    <button type="submit" class="action-btn delete-btn" title="Delete">
                                        <i class="fa-solid fa-trash"></i></button>
=======
                                    title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form action="create_master.php" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Delete this area?');">
                                    <input type="hidden" name="delete_id"   value="<?php echo $a['id']; ?>">
                                    <input type="hidden" name="delete_type" value="area">
                                    <button type="submit" class="action-btn delete-btn" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
>>>>>>> Side
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ── Category ── -->
    <div class="glass-card">
        <h2 class="card-title">
<<<<<<< HEAD
            <i class="fa-solid fa-tags"></i> Add New Category
=======
            <i class="fa-solid fa-tags"></i> Categories
            <span class="badge" style="margin-left:auto;"><?php echo count($categoriesList); ?></span>
>>>>>>> Side
        </h2>
        <form action="create_master.php" method="POST" id="form-category">
            <input type="hidden" name="action" value="category">
            <div class="form-group">
                <label class="form-label" for="category_name">Category Name</label>
                <input type="text" id="category_name" name="name" class="form-control"
<<<<<<< HEAD
                    style="<?php echo $inputStyle; ?>"
                    placeholder="Enter category name..." required autocomplete="off">
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Add Category
            </button>
        </form>
        <div style="margin-top:1.5rem;">
            <h4 class="form-label">Existing Categories (<?php echo count($categoriesList); ?>)</h4>
            <div class="master-item-list">
                <?php if (empty($categoriesList)): ?>
                    <span style="color:var(--text-secondary); font-size:0.85rem;">No items yet.</span>
                <?php else: ?>
                    <?php foreach ($categoriesList as $cat): ?>
                        <div class="master-item">
                            <span><i class="fa-solid fa-tag"></i> <?php echo sanitize($cat['name']); ?></span>
                            <div class="master-actions">
                                <button type="button" class="action-btn edit-btn"
                                    onclick="editMaster('category', <?php echo $cat['id']; ?>, '<?php echo sanitize(addslashes($cat['name'])); ?>')"
                                    title="Edit"><i class="fa-solid fa-pen"></i></button>
                                <form action="create_master.php" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Are you sure you want to delete this category?');">
                                    <input type="hidden" name="delete_id" value="<?php echo $cat['id']; ?>">
                                    <input type="hidden" name="delete_type" value="category">
                                    <button type="submit" class="action-btn delete-btn" title="Delete">
                                        <i class="fa-solid fa-trash"></i></button>
=======
                    placeholder="Enter category name..." required autocomplete="off">
            </div>
            <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Add Category
                </button>
            </div>
        </form>

        <div style="margin-top:1.5rem;">
            <p class="form-label" style="margin-bottom:0.5rem;">Existing Categories</p>
            <div class="master-item-list">
                <?php if (empty($categoriesList)): ?>
                    <span style="color:var(--text-muted); font-size:0.85rem; padding:0.5rem;">No items yet.</span>
                <?php else: ?>
                    <?php foreach ($categoriesList as $cat): ?>
                        <div class="master-item">
                            <span>
                                <i class="fa-solid fa-tag"></i>
                                <?php echo sanitize($cat['name']); ?>
                            </span>
                            <div class="master-actions">
                                <button type="button" class="action-btn edit-btn"
                                    onclick="editMaster('category', <?php echo $cat['id']; ?>, '<?php echo sanitize(addslashes($cat['name'])); ?>')"
                                    title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form action="create_master.php" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Delete this category?');">
                                    <input type="hidden" name="delete_id"   value="<?php echo $cat['id']; ?>">
                                    <input type="hidden" name="delete_type" value="category">
                                    <button type="submit" class="action-btn delete-btn" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
>>>>>>> Side
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div><!-- /grid-2 -->

<script>
// Generic edit for People, Center, Category
function editMaster(type, id, name) {
<<<<<<< HEAD
    const input     = document.getElementById(type + '_name');
    const form      = document.getElementById('form-' + type);
=======
    const input  = document.getElementById(type + '_name');
    const form   = document.getElementById('form-' + type);
>>>>>>> Side

    input.value = name;

    let editInput = form.querySelector('input[name="edit_id"]');
    if (!editInput) {
        editInput      = document.createElement('input');
        editInput.type = 'hidden';
        editInput.name = 'edit_id';
        form.appendChild(editInput);
    }
    editInput.value = id;

    const submitBtn   = form.querySelector('button[type="submit"]');
    const displayType = type.charAt(0).toUpperCase() + type.slice(1);
    const label       = displayType === 'People' ? 'Person' : displayType;
    submitBtn.innerHTML = '<i class="fa-solid fa-pen-to-square"></i> Update ' + label;

    let cancelBtn = form.querySelector('.btn-cancel-edit');
    if (!cancelBtn) {
        cancelBtn           = document.createElement('button');
        cancelBtn.type      = 'button';
        cancelBtn.className = 'btn btn-secondary btn-cancel-edit';
        cancelBtn.style.marginLeft = '0.5rem';
        cancelBtn.innerHTML = '<i class="fa-solid fa-xmark"></i> Cancel';
        cancelBtn.onclick   = function () {
            input.value     = '';
            editInput.value = '';
            submitBtn.innerHTML = '<i class="fa-solid fa-plus"></i> Add ' + label;
            cancelBtn.remove();
        };
        submitBtn.after(cancelBtn);
    }
    input.focus();
<<<<<<< HEAD
}

// Special edit for Area — center dropdown bhi set karo
=======
    form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// Special edit for Area
>>>>>>> Side
function editArea(id, name, centerId) {
    const form      = document.getElementById('form-area');
    const nameInput = document.getElementById('area_name');
    const centerSel = document.getElementById('area_center_id');

<<<<<<< HEAD
    nameInput.value  = name;
    centerSel.value  = centerId;
=======
    nameInput.value = name;
    centerSel.value = centerId;
>>>>>>> Side

    let editInput = form.querySelector('input[name="edit_id"]');
    if (!editInput) {
        editInput      = document.createElement('input');
        editInput.type = 'hidden';
        editInput.name = 'edit_id';
        form.appendChild(editInput);
    }
    editInput.value = id;

    const submitBtn = form.querySelector('button[type="submit"]');
    submitBtn.innerHTML = '<i class="fa-solid fa-pen-to-square"></i> Update Area';

    let cancelBtn = form.querySelector('.btn-cancel-edit');
    if (!cancelBtn) {
        cancelBtn           = document.createElement('button');
        cancelBtn.type      = 'button';
        cancelBtn.className = 'btn btn-secondary btn-cancel-edit';
        cancelBtn.style.marginLeft = '0.5rem';
        cancelBtn.innerHTML = '<i class="fa-solid fa-xmark"></i> Cancel';
        cancelBtn.onclick   = function () {
<<<<<<< HEAD
            nameInput.value  = '';
            centerSel.value  = '';
            editInput.value  = '';
=======
            nameInput.value = '';
            centerSel.value = '';
            editInput.value = '';
>>>>>>> Side
            submitBtn.innerHTML = '<i class="fa-solid fa-plus"></i> Add Area';
            cancelBtn.remove();
        };
        submitBtn.after(cancelBtn);
    }
    nameInput.focus();
<<<<<<< HEAD
}
</script>

<?php require_once 'footer.php'; ?>
=======
    form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}
</script>

<?php require_once 'footer.php'; ?>
>>>>>>> Side
