<?php
require 'includes/db.php'; // adjust the path as needed

$errors = [];
$success = false;

// -------------------- DELETE USER --------------------
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("SELECT profile_image FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $profile_image = $row['profile_image'];

        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            if ($profile_image != 'uploads/default.jpeg' && file_exists($profile_image)) {
                @unlink($profile_image);
            }
            $_SESSION['message'] = "Umukoresha yasibwe neza.";
            $_SESSION['msg_type'] = "success";
        } else {
            $_SESSION['message'] = "Ikosa mu gusiba: " . $conn->error;
            $_SESSION['msg_type'] = "danger";
        }
    } else {
        $_SESSION['message'] = "Umukoresha ntabonetse.";
        $_SESSION['msg_type'] = "danger";
    }
    header("location: index.php?page=users");
    exit();
}

// -------------------- REGISTER USER --------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $names = trim($_POST['names'] ?? '');
    $igihande = trim($_POST['igihande'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $leader = trim($_POST['leader'] ?? '');
    // Radio 1/0
    $is_elder = isset($_POST['is_elder']) ? (int)$_POST['is_elder'] : 0;
    $password = $_POST['password'] ?? '';
    $user_type = $_POST['user_type'] ?? '';
    $year = isset($_POST['year']) && $_POST['year'] !== '' ? (int)$_POST['year'] : null;
    $status = trim($_POST['status'] ?? '');
    $details = trim($_POST['details'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($names === '') $errors[] = "Amazina arakenewe.";
    if ($username === '') {
        $errors[] = "Username irakenewe.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) $errors[] = "Username isanzwe ibaho.";
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email siyo.";
    if ($password === '' || strlen($password) < 6) $errors[] = "Ijambobanga rigomba nibura inyuguti 6.";
    if ($status === '') $errors[] = "Hitamo Status.";
    if ($date === '') $errors[] = "Itariki irakenewe.";

    // Image
    $profile_image = "uploads/default.jpeg";
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $allowed = ['jpg','jpeg','png','gif'];
        $filename = $_FILES['profile_image']['name'];
        $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($fileExt, $allowed)) {
            $new_name = uniqid('profile_') . "." . $fileExt;
            $destination = 'uploads/' . $new_name;
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $destination)) {
                $profile_image = $destination;
            } else {
                $errors[] = "Kuzamura ifoto byanze.";
            }
        } else {
            $errors[] = "Ifoto siyo. (JPG, JPEG, PNG, GIF)";
        }
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (names, igihande, username, password, user_type, email, phone, year, leader, 
                is_elder, status, details, date, description, profile_image) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssisssssss",
            $names, $igihande, $username, $hashed_password, $user_type, $email, $phone, $year, $leader,
            $is_elder, $status, $details, $date, $description, $profile_image
        );
        if ($stmt->execute()) {
            $_SESSION['message'] = "Umukoresha yanditswe neza.";
            $_SESSION['msg_type'] = "success";
            header("location: index.php?page=users");
            exit();
        } else {
            $errors[] = "Kwiyandikisha byanze: " . $conn->error;
            $_SESSION['errors'] = $errors;
            $_SESSION['form_data'] = $_POST;
        }
    } else {
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
    }
}

// -------------------- UPDATE USER --------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $id = (int)($_POST['id'] ?? 0);
    $names = trim($_POST['names'] ?? '');
    $igihande = trim($_POST['igihande'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $leader = trim($_POST['leader'] ?? '');
    $is_elder = isset($_POST['is_elder']) ? (int)$_POST['is_elder'] : 0; // 0/1
    $user_type = $_POST['user_type'] ?? '';
    $year = isset($_POST['year']) && $_POST['year'] !== '' ? (int)$_POST['year'] : null;
    $status = $_POST['status'] ?? '';
    $details = trim($_POST['details'] ?? '');
    $date = $_POST['date'] ?? '';
    $description = trim($_POST['description'] ?? '');

    if ($names === '') $errors[] = "Amazina arakenewe.";
    if ($username === '') {
        $errors[] = "Username irakenewe.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $stmt->bind_param("si", $username, $id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) $errors[] = "Username isanzwe ibaho.";
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email siyo.";

    $password_sql = "";
    $password_params = [];
    if (!empty($_POST['password'])) {
        if (strlen($_POST['password']) < 6) {
            $errors[] = "Ijambobanga rigomba nibura inyuguti 6.";
        } else {
            $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $password_sql = ", password = ?";
            $password_params[] = $hashed_password;
        }
    }

    $profile_image_sql = "";
    $profile_image_params = [];
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $allowed = ['jpg','jpeg','png','gif'];
        $filename = $_FILES['profile_image']['name'];
        $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($fileExt, $allowed)) {
            $new_name = uniqid('profile_') . "." . $fileExt;
            $destination = 'uploads/' . $new_name;
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $destination)) {
                $profile_image_sql = ", profile_image = ?";
                $profile_image_params[] = 'uploads/' . $new_name;

                $stmt = $conn->prepare("SELECT profile_image FROM users WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $old = $stmt->get_result()->fetch_assoc();
                if ($old && $old['profile_image'] != 'uploads/default.jpeg' && file_exists($old['profile_image'])) {
                    @unlink($old['profile_image']);
                }
            } else {
                $errors[] = "Kuzamura ifoto byanze.";
            }
        } else {
            $errors[] = "Ifoto siyo. (JPG, JPEG, PNG, GIF)";
        }
    }

    if (empty($errors)) {
        $sql = "UPDATE users SET names = ?, igihande = ?, username = ?, user_type = ?, email = ?, 
                phone = ?, year = ?, leader = ?, is_elder = ?, status = ?, details = ?, date = ?, description = ?
                $password_sql $profile_image_sql
                WHERE id = ?";

        $param_types = "ssssssissssss";
        $param_values = [
            $names, $igihande, $username, $user_type, $email,
            $phone, $year, $leader, $is_elder, $status, $details, $date, $description
        ];
        if (!empty($password_params)) {
            $param_types .= "s";
            $param_values = array_merge($param_values, $password_params);
        }
        if (!empty($profile_image_params)) {
            $param_types .= "s";
            $param_values = array_merge($param_values, $profile_image_params);
        }
        $param_types .= "i";
        $param_values[] = $id;

        $stmt = $conn->prepare($sql);
        $stmt->bind_param($param_types, ...$param_values);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Byahinduwe neza.";
            $_SESSION['msg_type'] = "success";
            header("location: index.php?page=users");
            exit();
        } else {
            $errors[] = "Guhindura byanze: " . $conn->error;
            $_SESSION['errors'] = $errors;
        }
    } else {
        $_SESSION['errors'] = $errors;
    }
}

// -------------------- FETCH FOR CARDS VIEW --------------------
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$users = [];
if (!empty($search_query)) {
    $search_term = "%{$search_query}%";
    $sql = "SELECT * FROM users WHERE names LIKE ? OR username LIKE ? OR email LIKE ? OR phone LIKE ? OR leader LIKE ? ORDER BY names";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $search_term, $search_term, $search_term, $search_term, $search_term);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM users ORDER BY names";
    $result = $conn->query($sql);
}
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) $users[] = $row;
}
$total_users = count($users);
$users_per_page = 3;
$total_pages = ceil($total_users / $users_per_page);
$current_page = isset($_GET['current_page']) ? (int)$_GET['current_page'] : 1;
$current_page = max(1, min($current_page, $total_pages > 0 ? $total_pages : 1));
$start_index = ($current_page - 1) * $users_per_page;
$current_users = array_slice($users, $start_index, $users_per_page);

// EDIT fetch for modal
$edit_user = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows == 1) $edit_user = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="rw">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Igenzura ry’Abakoresha</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  .container{max-width:1100px;margin:16px auto;padding:0 12px}
  .alert{padding:10px;border-radius:8px;margin-bottom:10px}
  .alert-success{background:#e7f7ee;color:#0b5}
  .alert-danger{background:#fdecea;color:#c22}
  .user-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:12px}
  .user-card{border:1px solid #eee;border-radius:12px;padding:12px;box-shadow:0 1px 4px rgba(0,0,0,.06)}
  .profile-image{width:100%;height:160px;object-fit:cover;border-radius:10px;border:1px solid #ddd}
  .card-actions{display:flex;gap:8px;margin-top:8px}
  .btn{background:#222;color:#fff;border:none;padding:8px 12px;border-radius:8px;cursor:pointer}
  .btn:hover{opacity:.9}
  .btn-delete{background:#c0392b}
  .btn-edit{background:#1e88e5}
  .btn-register{background:#2e7d32}
  .pagination{display:flex;gap:10px;align-items:center;margin:10px 0}
  .no-results{padding:16px;text-align:center;color:#666}

  .search-container{margin:10px 0}
  .search-form{position:relative;max-width:420px}
  .search-form input{width:100%;padding:10px 40px 10px 12px;border:1px solid #ddd;border-radius:8px}
  .search-icon,.clear-icon{position:absolute;top:50%;transform:translateY(-50%);right:10px;cursor:pointer;color:#666}
  .clear-icon{right:34px}

  .modal{display:none;position:fixed;z-index:1000;left:0;top:0;width:100%;height:100%;background:rgba(0,0,0,.4)}
  .modal-content{background:#fff;margin:40px auto;padding:16px;border:1px solid #888;width:min(900px,96%);border-radius:12px}
  .close-button{float:right;font-size:28px;cursor:pointer}
  .form-container .form-group{margin-bottom:10px}
  .form-container input,.form-container select,.form-container textarea{width:100%;padding:8px;border:1px solid #ddd;border-radius:8px}

  .view-toggle{display:flex;gap:.5rem;margin:.5rem 0 1rem}
  #cardsView{display:block}
  #tableView{display:none}

  .table-toolbar{display:flex;gap:.5rem;align-items:center;margin:.5rem 0}
  .table-wrap{max-height:65vh;overflow:auto;border:1px solid #ddd;border-radius:8px}
  #usersTable{width:100%;border-collapse:collapse}
  #usersTable th,#usersTable td{padding:.5rem;border-bottom:1px solid #eee;font-size:.95rem}
  #usersTable th[data-field]{cursor:pointer}
  #usersTable th[data-field][data-sort="asc"]::after{content:" ↑"}
  #usersTable th[data-field][data-sort="desc"]::after{content:" ↓"}
  .loading,.end{text-align:center;padding:.75rem;color:#666}
  .table-hint{font-size:.9rem;color:#666;margin-top:6px}
</style>
</head>
<body>
<div class="container">
  <h1>Igenzura ry’Abizera</h1>

  <?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?= $_SESSION['msg_type'] ?>" id="session-message">
      <?php echo $_SESSION['message']; unset($_SESSION['message'], $_SESSION['msg_type']); ?>
    </div>
    <script>
      setTimeout(()=>{const e=document.getElementById('session-message'); if(e){e.style.transition="opacity .5s";e.style.opacity=0;setTimeout(()=>{e.style.display="none"},500)}},4000);
    </script>
  <?php endif; ?>

  <?php if (!empty($_SESSION['errors'])): ?>
    <div class="alert alert-danger" id="error-message">
      <ul><?php foreach ($_SESSION['errors'] as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
    </div>
    <?php unset($_SESSION['errors']); ?>
    <script>
      setTimeout(()=>{const e=document.getElementById('error-message'); if(e){e.style.transition="opacity .5s";e.style.opacity=0;setTimeout(()=>{e.style.display="none"},500)}},4000);
    </script>
  <?php endif; ?>

  <!-- View Toggle -->
  <div class="view-toggle">
    <button id="btnCards" class="btn">Reba nk’ Amakarita</button>
    <button id="btnTable" class="btn">Reba nk’ Imbonerahamwe</button>
  </div>

  <!-- Search for cards view (client-side param to PHP) -->
  <div class="search-container" id="cardsSearchBar">
    <div class="search-form">
      <input type="text" id="userSearch" placeholder="Shakisha abakoresha…" value="<?= htmlspecialchars($search_query) ?>">
      <div id="searchIcon" class="search-icon"><i class="fas fa-search"></i></div>
      <?php if (!empty($search_query)): ?>
        <div id="clearSearch" class="clear-icon"><i class="fas fa-times"></i></div>
      <?php endif; ?>
    </div>
  </div>

  <!-- CARDS VIEW -->
  <div id="cardsView">
    <div class="user-grid">
      <?php foreach ($current_users as $user): ?>
      <div class="user-card">
        <img src="<?= htmlspecialchars($user['profile_image']) ?>" alt="<?= htmlspecialchars($user['names']) ?>" class="profile-image">
        <h3><?= htmlspecialchars($user['names']) ?></h3>
        <p><?= !empty($user['username']) ? '@' . htmlspecialchars($user['username']) : 'nta username' ?></p>
        <p><?= !empty($user['email']) ? htmlspecialchars($user['email']) : 'nta email' ?></p>
        <p><?= htmlspecialchars($user['leader']) ?></p>
        <div class="card-actions">
          <button class="btn btn-edit" onclick="openEditModal(<?= (int)$user['id'] ?>)">Hindura</button>
          <button class="btn btn-delete" onclick="confirmDelete(<?= (int)$user['id'] ?>, '<?= htmlspecialchars($user['names'], ENT_QUOTES) ?>')">Siba</button>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <?php if (empty($current_users)): ?>
      <div class="no-results">
        <?php if (!empty($search_query)): ?>
          <p>Nta bizara babonetse bijyanye na “<?= htmlspecialchars($search_query) ?>”.</p>
        <?php else: ?>
          <p>Nta bizera babonetse.</p>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="pagination">
      <p>Urupapuro <?= $current_page ?> / <?= $total_pages ?></p>
      <?php if ($current_page > 1): ?>
        <a href="index.php?page=users&amp;current_page=<?= $current_page - 1 ?><?= !empty($search_query) ? '&amp;search=' . urlencode($search_query) : '' ?>" class="btn">Ugaruke</a>
      <?php endif; ?>
      <?php if ($current_page < $total_pages): ?>
        <a href="index.php?page=users&amp;current_page=<?= $current_page + 1 ?><?= !empty($search_query) ? '&amp;search=' . urlencode($search_query) : '' ?>" class="btn">Komezanya</a>
      <?php endif; ?>
    </div>

    <div class="register-container">
      <button class="btn btn-register" onclick="openRegisterModal()">Iyandikishe Umwizera mushya</button>
    </div>
  </div>

  <!-- TABLE VIEW (DB-powered) -->
  <div id="tableView">
    <div class="table-toolbar">
      <input type="text" id="tblSearch" placeholder="Shakisha muri database…">
      <select id="tblStatus">
        <option value="">— Status zose —</option>
        <option value="yarabatijwe">Yarabatijwe</option>
        <option value="yarakiriwe">Yarakiriwe</option>
        <option value="kubwokwizera">Kubwokwizera</option>
        <option value="abahanwe">Abahanwe</option>
        <option value="yarahejwe">Yarahejwe</option>
        <option value="yarazimiye">Yarazimiye</option>
        <option value="PCM">PCM</option>
      </select>
      <select id="tblUserType">
        <option value="">— Ubwoko bwose —</option>
        <option value="admin">admin</option>
        <option value="secretary">secretary</option>
        <option value="comminicator">Communicator</option>
        <option value="staff">Umwizera</option>
      </select>
    </div>

    <div class="table-wrap">
      <table id="usersTable">
        <thead>
          <tr>
            <th data-field="names">Amazina</th>
            <th data-field="username">@username</th>
            <th data-field="email">Email</th>
            <th data-field="phone">Telefone</th>
            <th data-field="leader">Ubuyobozi</th>
            <th data-field="status">Status</th>
            <th data-field="user_type">Ubwoko</th>
            <th data-field="year">Umwaka</th>
            <th data-field="is_elder">Elder?</th>
            <th data-field="date">Itariki</th>
            <th>Ibikorwa</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
      <div id="tblLoading" class="loading" style="display:none">Kuzana…</div>
      <div id="tblNoMore" class="end" style="display:none">Ntibindi bisigaye.</div>
    </div>
    <div class="table-hint">Manura hasi (scroll) kugira ngo ubone abandi 50 byikurikiranya.</div>

    <div style="margin-top:10px">
      <button class="btn btn-register" onclick="openRegisterModal()">Andikishe Umwizera</button>
    </div>
  </div>
</div>

<!-- REGISTER MODAL -->
<div id="registerModal" class="modal">
  <div class="modal-content register-modal">
    <span class="close-button" onclick="closeRegisterModal()">&times;</span>
    <h1>Iyandikishe Umukoresha</h1>
    <div class="form-container">
      <form action="index.php?page=users" method="post" enctype="multipart/form-data">
        <div class="form-group"><input type="text" name="names" placeholder="Amazina" required></div>
        <div class="form-group"><input type="text" name="igihande" placeholder="Igihande" required></div>
        <div class="form-group"><input type="text" name="username" placeholder="Username" required></div>
        <div class="form-group"><input type="email" name="email" placeholder="Email"></div>
        <div class="form-group"><input type="tel" name="phone" placeholder="Telefone"></div>
        <div class="form-group"><input type="text" name="leader" placeholder="Inshingano (urug: Elder, Pastor…)"></div>

        <div class="form-group">
          <label for="description">Ibisobanuro birambuye</label>
          <textarea id="description" name="description" rows="4" placeholder="Andika ibisobanuro hano..."></textarea>
        </div>

        <div class="form-group">
          <label>Umukuriye Itorero? (Elder)</label>
          <div class="radio-group">
            <label><input type="radio" name="is_elder" value="1"> Yego</label>
            <label><input type="radio" name="is_elder" value="0" checked> Oya</label>
          </div>
        </div>

        <div class="form-group"><input type="number" name="year" placeholder="Umwaka (urug: 2025)" min="1900" max="2100"></div>

        <div class="form-group">
          <select id="status" name="status" required>
            <option value="">-- hitamo status --</option>
            <option value="yarabatijwe">Yarabatijwe</option>
            <option value="yarakiriwe">Yarakiriwe</option>
            <option value="kubwokwizera">Kubwokwizera</option>
            <option value="abahanwe">Abahanwe</option>
            <option value="yarahejwe">Yarahejwe</option>
            <option value="yarazimiye">Yarazimiye</option>
            <option value="PCM">PCM</option>
          </select>
        </div>

        <div class="form-group" id="extra-question">
          <label id="extra-label" for="extra-input"></label>
          <input type="text" id="extra-input" />
        </div>

        <div class="form-group">
          <label for="details">Aho avuye / Ikigo (byuzuza byikora)</label>
          <input type="text" id="details" name="details" readonly />
        </div>

        <div class="form-group">
          <label for="date">Itariki</label>
          <input type="date" id="date" name="date" class="styled-date" required />
        </div>

        <div class="form-group">
          <select name="user_type" required>
            <option value="" disabled selected>— Hitamo ubwoko —</option>
            <option value="admin">admin</option>
            <option value="secretary">secretary</option>
            <option value="comminicator">Communicator</option>
            <option value="staff">Umwizera</option>
          </select>
        </div>

        <div class="form-group">
          <label>Ifoto</label>
          <input type="file" name="profile_image">
        </div>

        <div class="form-group">
          <input type="hidden" name="password" value="Amahoro@1" required>
          <input type="hidden" name="register" value="1">
          <button type="submit" class="btn btn-register">Ohereza</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- EDIT MODAL -->
<div id="editModal" class="modal">
  <div class="modal-content edit-modal">
    <span class="close-button" onclick="closeEditModal()">&times;</span>
    <h1>Hindura Umukoresha</h1>
    <div class="form-container" id="editFormContent"></div>
  </div>
</div>

<!-- DELETE MODAL -->
<div id="deleteModal" class="modal">
  <div class="modal-content delete-modal">
    <span class="close-button" onclick="closeDeleteModal()">&times;</span>
    <h2>Emeza gusiba</h2>
    <p>Uremeza gusiba: <span id="userName"></span>?</p>
    <div class="modal-actions">
      <button id="confirmDelete" class="btn btn-delete">Siba</button>
      <button id="cancelDelete" class="btn" onclick="closeDeleteModal()">Hagarika</button>
    </div>
  </div>
</div>

<script>
// --------------- Cards search (client param) ---------------
document.addEventListener('DOMContentLoaded', function() {
  initializeSearch();
  initializeFormHandlers('status','extra-question','extra-label','extra-input','details');
  initializeModalHandlers();
});
function initializeSearch() {
  const searchInput = document.getElementById('userSearch');
  const clearButton = document.getElementById('clearSearch');
  let searchTimeout = null;
  if (!searchInput) return;
  function performSearch() {
    const searchValue = searchInput.value.trim();
    let url = 'index.php?page=users';
    if (searchValue) url += '&search=' + encodeURIComponent(searchValue);
    window.location.href = url;
  }
  searchInput.addEventListener('input', function() {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(performSearch, 500);
  });
  searchInput.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') { searchInput.value = ''; performSearch(); }
  });
  if (clearButton) clearButton.addEventListener('click', function() {
    searchInput.value = ''; performSearch();
  });
}

// --------------- Details auto-fill based on status ---------------
function initializeFormHandlers(statusId, extraQuestionId, extraLabelId, extraInputId, detailsId) {
  const statusSelect = document.getElementById(statusId);
  const extraQuestionDiv = document.getElementById(extraQuestionId);
  const extraLabel = document.getElementById(extraLabelId);
  const extraInput = document.getElementById(extraInputId);
  const detailsInput = document.getElementById(detailsId);
  if (!(statusSelect && extraQuestionDiv && extraLabel && extraInput && detailsInput)) return;

  updateFormBasedOnStatus(statusSelect.value, extraQuestionDiv, extraLabel, extraInput, detailsInput);
  statusSelect.addEventListener('change', () => {
    updateFormBasedOnStatus(statusSelect.value, extraQuestionDiv, extraLabel, extraInput, detailsInput);
  });
  extraInput.addEventListener('input', () => {
    const status = statusSelect.value;
    if (status === 'yarakiriwe' || status === 'kubwokwizera' || status === 'PCM') {
      detailsInput.value = extraInput.value;
    }
  });
}
function updateFormBasedOnStatus(status, extraQuestionDiv, extraLabel, extraInput, detailsInput) {
  detailsInput.value = '';
  extraQuestionDiv.style.display = 'none';
  extraInput.value = '';
  if (status === 'yarakiriwe' || status === 'kubwokwizera') {
    extraQuestionDiv.style.display = 'block';
    extraLabel.textContent = 'Avuye kurihe torero?';
  } else if (status === 'PCM') {
    extraQuestionDiv.style.display = 'block';
    extraLabel.textContent = 'Ikigo yigagaho';
  } else if (['yarabatijwe','abahanwe','mumugayo','yarahejwe','yarazimiye'].includes(status)) {
    detailsInput.value = 'Elayono';
  }
}

// --------------- Modals (cards + table share same handlers) ---------------
function initializeModalHandlers() {
  window.openRegisterModal = function() {
    document.getElementById('registerModal').style.display = 'block';
  };
  window.closeRegisterModal = function() {
    document.getElementById('registerModal').style.display = 'none';
  };
  window.openEditModal = function(id) {
    // Redirect with edit param; PHP will render form and auto-open modal
    window.location.href = 'index.php?page=users&edit=' + id;
  };
  window.closeEditModal = function() {
    document.getElementById('editModal').style.display = 'none';
  };
  window.confirmDelete = function(id, name) {
    document.getElementById('userName').textContent = name;
    document.getElementById('deleteModal').style.display = 'block';
    document.getElementById('confirmDelete').onclick = function() {
      window.location.href = 'index.php?page=users&delete=' + id;
    };
  };
  window.closeDeleteModal = function() {
    document.getElementById('deleteModal').style.display = 'none';
  };
  window.onclick = function(event) {
    if (event.target == document.getElementById('registerModal')) closeRegisterModal();
    if (event.target == document.getElementById('editModal')) closeEditModal();
    if (event.target == document.getElementById('deleteModal')) closeDeleteModal();
  };
}

// --------------- Toggle between Cards / Table ---------------
(function(){
  const btnCards  = document.getElementById('btnCards');
  const btnTable  = document.getElementById('btnTable');
  const cardsView = document.getElementById('cardsView');
  const tableView = document.getElementById('tableView');
  const cardsSearchBar = document.getElementById('cardsSearchBar');

  if (btnCards) btnCards.addEventListener('click', () => {
    cardsView.style.display = 'block';
    tableView.style.display = 'none';
    if (cardsSearchBar) cardsSearchBar.style.display = 'block';
  });
  if (btnTable) btnTable.addEventListener('click', () => {
    cardsView.style.display = 'none';
    tableView.style.display = 'block';
    if (cardsSearchBar) cardsSearchBar.style.display = 'none';
    if (document.querySelector('#usersTable tbody').children.length === 0) {
      resetAndLoad();
    }
  });
})();

// --------------- TABLE (DB) Search/Filter/Sort/Infinite Scroll ---------------
(function(){
  let page = 1, perPage = 50, q = '', status = '', userType = '', sortBy = 'names', sortDir = 'asc';
  let loading = false, hasMore = true;

  const tblSearch   = document.getElementById('tblSearch');
  const tblStatus   = document.getElementById('tblStatus');
  const tblUserType = document.getElementById('tblUserType');
  const usersTable  = document.getElementById('usersTable');
  const tBody       = usersTable ? usersTable.querySelector('tbody') : null;
  const tblLoading  = document.getElementById('tblLoading');
  const tblNoMore   = document.getElementById('tblNoMore');
  const tableWrap   = document.querySelector('.table-wrap');

  function debounce(fn, ms){ let h; return (...args)=>{ clearTimeout(h); h=setTimeout(()=>fn.apply(this,args),ms); }; }
  function escapeHtml(s){ return String(s).replace(/[&<>"']/g, m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
  function resetAndLoad(){ page=1; hasMore=true; if (tBody) tBody.innerHTML=''; loadRows(); }
  async function loadRows(){
    if (loading || !hasMore) return;
    loading = true; tblLoading.style.display='block'; tblNoMore.style.display='none';
    const params = new URLSearchParams({page, per_page: perPage, sort_by: sortBy, sort_dir: sortDir});
    if (q) params.set('q', q);
    if (status) params.set('status', status);
    if (userType) params.set('user_type', userType);
    try {
      const res = await fetch('users_api.php?' + params.toString());
      const data = await res.json();
      hasMore = !!data.has_more;
      for (const u of data.data) {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${escapeHtml(u.names || '')}</td>
          <td>${u.username ? '@'+escapeHtml(u.username) : ''}</td>
          <td>${escapeHtml(u.email || '')}</td>
          <td>${escapeHtml(u.phone || '')}</td>
          <td>${escapeHtml(u.leader || '')}</td>
          <td>${escapeHtml(u.status || '')}</td>
          <td>${escapeHtml(u.user_type || '')}</td>
          <td>${u.year ?? ''}</td>
          <td>${u.is_elder == 1 ? 'Yego' : 'Oya'}</td>
          <td>${escapeHtml(u.date || '')}</td>
          <td>
            <button class="btn btn-edit" onclick="openEditModal(${u.id})">Hindura</button>
            <button class="btn btn-delete" onclick="confirmDelete(${u.id}, '${escapeHtml(u.names || '')}')">Siba</button>
          </td>`;
        tBody.appendChild(tr);
      }
      if (!hasMore) tblNoMore.style.display='block'; else page += 1;
    } catch (e) {
      console.error(e); alert('Hari ikibazo mu kuzana amakuru y’ameza.');
    } finally {
      loading=false; tblLoading.style.display='none';
    }
  }
  // expose for first load
  window.resetAndLoad = resetAndLoad;

  if (tblSearch) tblSearch.addEventListener('input', debounce(()=>{ q=tblSearch.value.trim(); resetAndLoad(); }, 400));
  if (tblStatus) tblStatus.addEventListener('change', ()=>{ status=tblStatus.value; resetAndLoad(); });
  if (tblUserType) tblUserType.addEventListener('change', ()=>{ userType=tblUserType.value; resetAndLoad(); });

  if (usersTable) {
    usersTable.querySelectorAll('th[data-field]').forEach(th=>{
      th.addEventListener('click', ()=>{
        const field = th.getAttribute('data-field');
        if (sortBy === field) { sortDir = (sortDir==='asc'?'desc':'asc'); }
        else { sortBy = field; sortDir = 'asc'; }
        usersTable.querySelectorAll('th').forEach(h=>h.removeAttribute('data-sort'));
        th.setAttribute('data-sort', sortDir);
        resetAndLoad();
      });
    });
  }
  if (tableWrap) {
    tableWrap.addEventListener('scroll', ()=>{
      const nearBottom = tableWrap.scrollTop + tableWrap.clientHeight >= (tableWrap.scrollHeight - 40);
      if (nearBottom) loadRows();
    });
  }
})();

// --------------- Render EDIT form from PHP on page load ---------------
<?php if (isset($_GET['edit']) && $edit_user): 
$eu = $edit_user; 
$edit_form = '
<form action="index.php?page=users" method="post" enctype="multipart/form-data">
  <input type="hidden" name="id" value="'.(int)$eu['id'].'">
  <input type="hidden" name="update" value="1">

  <div class="form-group">
    <label for="names">Amazina</label>
    <input type="text" name="names" id="names" value="'.htmlspecialchars($eu['names']).'" required>
  </div>

  <div class="form-group">
    <label for="igihande">Igihande</label>
    <input type="text" name="igihande" id="igihande" value="'.htmlspecialchars($eu['igihande']).'" required>
  </div>

  <div class="form-group">
    <label for="username">Username</label>
    <input type="text" name="username" id="username" value="'.htmlspecialchars($eu['username']).'" required>
  </div>

  <div class="form-group">
    <label for="email">Email</label>
    <input type="email" name="email" id="email" value="'.htmlspecialchars($eu['email']).'">
  </div>

  <div class="form-group">
    <label for="phone">Telefone</label>
    <input type="tel" name="phone" id="phone" value="'.htmlspecialchars($eu['phone']).'">
  </div>

  <div class="form-group">
    <label for="leader">Ubuyobozi</label>
    <input type="text" name="leader" id="leader" value="'.htmlspecialchars($eu['leader']).'">
  </div>

  <div class="form-group">
    <label for="year">Umwaka</label>
    <input type="number" name="year" id="year" value="'.htmlspecialchars($eu['year']).'" min="1900" max="2100">
  </div>

  <div class="form-group">
    <label>Umukuriye Itorero? (Elder)</label>
    <div class="radio-group">
      <label><input type="radio" name="is_elder" value="1" '.((int)$eu['is_elder']===1 ? 'checked' : '').'> Yego</label>
      <label><input type="radio" name="is_elder" value="0" '.((int)$eu['is_elder']===0 ? 'checked' : '').'> Oya</label>
    </div>
  </div>

  <div class="form-group">
    <label for="status">Status</label>
    <select id="edit_status" name="status" required>
      <option value="">-- hitamo status --</option>
      <option value="yarabatijwe" '.($eu['status']=='yarabatijwe'?'selected':'').'>Yarabatijwe</option>
      <option value="yarakiriwe" '.($eu['status']=='yarakiriwe'?'selected':'').'>Yarakiriwe</option>
      <option value="kubwokwizera" '.($eu['status']=='kubwokwizera'?'selected':'').'>Kubwokwizera</option>
      <option value="mumugayo" '.($eu['status']=='mumugayo'?'selected':'').'>Mumugayo</option>
      <option value="yarahejwe" '.($eu['status']=='yarahejwe'?'selected':'').'>Yarahejwe</option>
      <option value="yarazimiye" '.($eu['status']=='yarazimiye'?'selected':'').'>Yarazimiye</option>
      <option value="PCM" '.($eu['status']=='PCM'?'selected':'').'>PCM</option>
    </select>
  </div>

  <div class="form-group" id="edit_extra_question" style="display:none;">
    <label id="edit_extra_label" for="edit_extra_input"></label>
    <input type="text" id="edit_extra_input">
  </div>

  <div class="form-group">
    <label for="details">Details</label>
    <input type="text" id="edit_details" name="details" value="'.htmlspecialchars($eu['details']).'">
  </div>

  <div class="form-group">
    <label for="date">Itariki</label>
    <input type="date" id="edit_date" name="date" class="styled-date" value="'.htmlspecialchars($eu['date']).'" required>
  </div>

  <div class="form-group">
    <label for="description">Ibisobanuro birambuye</label>
    <textarea id="edit_description" name="description" rows="4">'.htmlspecialchars($eu['description']).'</textarea>
  </div>

  <div class="form-group">
    <label for="user_type">Ubwoko</label>
    <select name="user_type" id="user_type" required>
      <option value="admin" '.($eu['user_type']=='admin'?'selected':'').'>admin</option>
      <option value="secretary" '.($eu['user_type']=='secretary'?'selected':'').'>secretary</option>
      <option value="comminicator" '.($eu['user_type']=='comminicator'?'selected':'').'>Communicator</option>
      <option value="staff" '.($eu['user_type']=='staff'?'selected':'').'>Umwizera</option>
    </select>
  </div>

  <div class="form-group">
    <label for="profile_image">Ifoto</label>
    <input type="file" name="profile_image" id="profile_image">
    <small>Udasize aha, ifoto isanzwe iraguma.</small>
    '.(!empty($eu['profile_image']) ? '<div class="current-image"><img src="'.htmlspecialchars($eu['profile_image']).'" alt="Current profile" style="max-width:100px;border:1px solid #ddd;border-radius:6px"></div>' : '').'
  </div>

  <div class="form-group">
    <input type="hidden" value="Amahoro@1" name="password" id="password">
  </div>

  <div class="form-group">
    <button type="submit" class="btn btn-edit">Emeza Impinduka</button>
  </div>
</form>';
?>
document.addEventListener("DOMContentLoaded", function() {
  document.getElementById("editFormContent").innerHTML = `<?= str_replace('`','\`',$edit_form) ?>`;
  document.getElementById("editModal").style.display = "block";

  // link the same dynamic details logic to edit form
  (function(){
    const s = document.getElementById('edit_status');
    const q = document.getElementById('edit_extra_question');
    const l = document.getElementById('edit_extra_label');
    const i = document.getElementById('edit_extra_input');
    const d = document.getElementById('edit_details');
    if (!(s && q && l && i && d)) return;

    function apply(){
      d.value = '';
      q.style.display = 'none'; i.value = '';
      if (s.value === 'yarakiriwe' || s.value === 'kubwokwizera') {
        q.style.display = 'block'; l.textContent = 'Avuye kurihe torero?'; i.value = d.value;
      } else if (s.value === 'PCM') {
        q.style.display = 'block'; l.textContent = 'Ikigo yigagaho'; i.value = d.value;
      } else if (['yarabatijwe','abahanwe','mumugayo','yarahejwe','yarazimiye'].includes(s.value)) {
        d.value = 'Elayono';
      }
    }
    apply();
    s.addEventListener('change', apply);
    i.addEventListener('input', ()=>{ if (['yarakiriwe','kubwokwizera','PCM'].includes(s.value)) d.value = i.value; });
  })();
});
<?php endif; ?>
</script>
</body>
</html>
