<?php
// cv.php — Processes $_POST and $_FILES to display the generated CV

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.php');
  exit;
}

function clean($value) {
  return htmlspecialchars(trim($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// ── Personal ──────────────────────────────────────────
$full_name    = clean($_POST['full_name']   ?? '');
$email        = clean($_POST['email']       ?? '');
$phone        = clean($_POST['phone']       ?? '');
$address      = clean($_POST['address']     ?? '');
$summary      = clean($_POST['summary']     ?? '');

// ── Education ─────────────────────────────────────────
$school       = clean($_POST['school']      ?? '');
$course       = clean($_POST['course']      ?? '');
$year_start   = clean($_POST['year_start']  ?? '');
$year_end     = clean($_POST['year_end']    ?? '');
$senior_high  = clean($_POST['senior_high'] ?? '');

// ── Skills with levels ────────────────────────────────
$tech_names   = $_POST['tech_skill_name']  ?? [];
$tech_levels  = $_POST['tech_skill_level'] ?? [];
$soft_names   = $_POST['soft_skill_name']  ?? [];
$soft_levels  = $_POST['soft_skill_level'] ?? [];

$tech_skills = [];
foreach ($tech_names as $i => $name) {
  $n = trim($name);
  if ($n !== '') {
    $tech_skills[] = [
      'name'  => htmlspecialchars($n, ENT_QUOTES, 'UTF-8'),
      'level' => htmlspecialchars(trim($tech_levels[$i] ?? ''), ENT_QUOTES, 'UTF-8'),
    ];
  }
}

$soft_skills = [];
foreach ($soft_names as $i => $name) {
  $n = trim($name);
  if ($n !== '') {
    $soft_skills[] = [
      'name'  => htmlspecialchars($n, ENT_QUOTES, 'UTF-8'),
      'level' => htmlspecialchars(trim($soft_levels[$i] ?? ''), ENT_QUOTES, 'UTF-8'),
    ];
  }
}

$languages    = clean($_POST['languages'] ?? '');

// ── Extras ────────────────────────────────────────────
$projects     = clean($_POST['projects']     ?? '');
$achievements = clean($_POST['achievements'] ?? '');
$hobbies      = clean($_POST['hobbies']      ?? '');

// ── References ────────────────────────────────────────
$ref_names    = $_POST['ref_name']     ?? [];
$ref_positions= $_POST['ref_position'] ?? [];
$ref_contacts = $_POST['ref_contact']  ?? [];

$references = [];
foreach ($ref_names as $i => $name) {
  $n = trim($name);
  if ($n !== '') {
    $references[] = [
      'name'     => htmlspecialchars($n, ENT_QUOTES, 'UTF-8'),
      'position' => htmlspecialchars(trim($ref_positions[$i] ?? ''), ENT_QUOTES, 'UTF-8'),
      'contact'  => htmlspecialchars(trim($ref_contacts[$i]  ?? ''), ENT_QUOTES, 'UTF-8'),
    ];
  }
}

// ── Profile Photo ($_FILES) ───────────────────────────
$photo_html = '';
if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
  $tmp  = $_FILES['profile_pic']['tmp_name'];
  $type = $_FILES['profile_pic']['type'];
  $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
  if (in_array($type, $allowed)) {
    $imageData  = base64_encode(file_get_contents($tmp));
    $photo_html = '<img src="data:' . htmlspecialchars($type) . ';base64,' . $imageData . '" alt="Profile Photo" class="cv-photo" />';
  }
}

// Level → badge color class
function levelClass($level) {
  $map = [
    'Beginner'     => 'lvl-beginner',
    'Intermediate' => 'lvl-intermediate',
    'Advanced'     => 'lvl-advanced',
    'Expert'       => 'lvl-expert',
  ];
  return $map[$level] ?? '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My CV — <?= $full_name ?: 'Generated' ?></title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
</head>
<body>

  <nav class="navbar">
    <div class="nav-logo">📄 CV Maker</div>
    <div class="nav-right">
      <button class="theme-toggle" id="themeToggle" title="Toggle dark/light mode">🌙</button>
    </div>
  </nav>

  <div class="cv-wrapper">
    <div class="cv-top-bar">
      <a href="index.php">&#8592; Back to Form</a>
      <button class="btn-print" onclick="window.print()">🖨️ Print / Save as PDF</button>
    </div>

    <div class="cv-card">

      <!-- HEADER -->
      <div class="cv-header">
        <?= $photo_html ?>
        <div class="cv-header-info">
          <h1><?= $full_name ?: 'Your Name' ?></h1>
          <?php if ($course): ?>
            <p style="color:var(--accent); font-size:0.95rem; margin-top:0.25rem;"><?= $course ?></p>
          <?php endif; ?>
          <div class="cv-contact">
            <?php if ($email):    ?><span>&#9993; <?= $email ?></span><?php endif; ?>
            <?php if ($phone):    ?><span>&#128222; <?= $phone ?></span><?php endif; ?>
            <?php if ($address):  ?><span>&#128205; <?= $address ?></span><?php endif; ?>
          </div>
        </div>
      </div>

      <!-- ABOUT ME -->
      <?php if ($summary): ?>
      <div class="cv-section">
        <h2>About Me</h2>
        <p><?= nl2br($summary) ?></p>
      </div>
      <?php endif; ?>

      <!-- EDUCATION -->
      <?php if ($school || $senior_high): ?>
      <div class="cv-section">
        <h2>Education</h2>
        <?php if ($school): ?>
        <div class="edu-entry" style="margin-bottom: 0.75rem;">
          <div>
            <strong><?= $school ?></strong>
            <?php if ($course): ?><span><?= $course ?></span><?php endif; ?>
          </div>
          <?php if ($year_start || $year_end): ?>
            <div class="edu-year"><?= $year_start ?><?= ($year_start && $year_end) ? ' &ndash; ' : '' ?><?= $year_end ?></div>
          <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php if ($senior_high): ?>
        <div class="edu-entry">
          <div>
            <strong>Senior High School</strong>
            <span><?= $senior_high ?></span>
          </div>
        </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <!-- TECHNICAL SKILLS -->
      <?php if (!empty($tech_skills)): ?>
      <div class="cv-section">
        <h2>Technical Skills</h2>
        <ul class="skill-list">
          <?php foreach ($tech_skills as $s): ?>
            <li class="skill-item">
              <span class="skill-name"><?= $s['name'] ?></span>
              <?php if ($s['level']): ?>
                <span class="skill-badge <?= levelClass($s['level']) ?>"><?= $s['level'] ?></span>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <!-- SOFT SKILLS -->
      <?php if (!empty($soft_skills)): ?>
      <div class="cv-section">
        <h2>Soft Skills</h2>
        <ul class="skill-list">
          <?php foreach ($soft_skills as $s): ?>
            <li class="skill-item">
              <span class="skill-name"><?= $s['name'] ?></span>
              <?php if ($s['level']): ?>
                <span class="skill-badge <?= levelClass($s['level']) ?>"><?= $s['level'] ?></span>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <!-- LANGUAGES -->
      <?php if ($languages): ?>
      <div class="cv-section">
        <h2>Languages</h2>
        <p><?= $languages ?></p>
      </div>
      <?php endif; ?>

      <!-- PROJECTS -->
      <?php if ($projects): ?>
      <div class="cv-section">
        <h2>Projects</h2>
        <p class="plain-text"><?= nl2br($projects) ?></p>
      </div>
      <?php endif; ?>

      <!-- ACHIEVEMENTS -->
      <?php if ($achievements): ?>
      <div class="cv-section">
        <h2>Achievements &amp; Awards</h2>
        <p class="plain-text"><?= nl2br($achievements) ?></p>
      </div>
      <?php endif; ?>

      <!-- HOBBIES -->
      <?php if ($hobbies): ?>
      <div class="cv-section">
        <h2>Hobbies &amp; Interests</h2>
        <p><?= $hobbies ?></p>
      </div>
      <?php endif; ?>

      <!-- REFERENCES -->
      <?php if (!empty($references)): ?>
      <div class="cv-section">
        <h2>References</h2>
        <div class="ref-grid-cv">
          <?php foreach ($references as $r): ?>
          <div class="ref-card">
            <strong><?= $r['name'] ?></strong>
            <?php if ($r['position']): ?><span><?= $r['position'] ?></span><?php endif; ?>
            <?php if ($r['contact']): ?><span class="ref-contact">&#9993; <?= $r['contact'] ?></span><?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

    </div><!-- end .cv-card -->
  </div><!-- end .cv-wrapper -->

  <footer class="footer">
    <p> &#10084;&#65039; BSIT - 2A, Ewan, Katheleen B. &nbsp;|&nbsp; CV Maker</p>
  </footer>

  <script>
    const themeToggle = document.getElementById('themeToggle');
    const savedTheme  = localStorage.getItem('theme') || 'light';
    document.body.dataset.theme = savedTheme;
    themeToggle.textContent = savedTheme === 'dark' ? '☀️' : '🌙';
    themeToggle.addEventListener('click', () => {
      const next = document.body.dataset.theme === 'dark' ? 'light' : 'dark';
      document.body.dataset.theme = next;
      localStorage.setItem('theme', next);
      themeToggle.textContent = next === 'dark' ? '☀️' : '🌙';
    });
  </script>
</body>
</html>