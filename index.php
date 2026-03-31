<?php
// index.php - CV Generator Form
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CV Generator</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="nav-logo">📄 CV Maker</div>
    <div class="nav-right">
      <button class="theme-toggle" id="themeToggle" title="Toggle dark/light mode">🌙</button>
      <div class="hamburger" id="hamburger">
        <span></span><span></span><span></span>
      </div>
    </div>
    <ul class="nav-links" id="navLinks">
      <li><a href="#personal">Personal</a></li>
      <li><a href="#education">Education</a></li>
      <li><a href="#skills">Skills</a></li>
      <li><a href="#extras">Extras</a></li>
      <li><a href="#references">References</a></li>
    </ul>
  </nav>

  <!-- HERO -->
  <header class="hero">
    <h1>Build Your <span class="accent">CV</span> in Minutes</h1>
    <p>Fill in the form below and generate a clean, printable CV instantly.</p>
  </header>

  <!-- FORM -->
  <main class="container">
    <form action="cv.php" method="POST" enctype="multipart/form-data" class="cv-form">

      <!-- PERSONAL INFO -->
      <section class="form-section" id="personal">
        <h2><span class="section-num">01</span> Personal Information</h2>
        <div class="form-grid">
          <div class="form-group">
            <label for="full_name">Full Name <span class="req">*</span></label>
            <input type="text" id="full_name" name="full_name" placeholder="e.g. Katheleen Ewan" required />
          </div>
          <div class="form-group">
            <label for="email">Email Address <span class="req">*</span></label>
            <input type="email" id="email" name="email" placeholder="you@email.com" required />
          </div>
          <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone" placeholder="+63 912 345 6789" />
          </div>
          <div class="form-group">
            <label for="address">Address</label>
            <input type="text" id="address" name="address" placeholder="City, Province" />
          </div>
          <div class="form-group full-width">
            <label for="profile_pic">Profile Photo (optional)</label>
            <div class="file-upload-wrapper">
              <input type="file" id="profile_pic" name="profile_pic" accept="image/*" />
              <label for="profile_pic" class="file-label">📎 Choose a photo</label>
              <span class="file-name" id="fileName">No file chosen</span>
            </div>
          </div>
          <div class="form-group full-width">
            <label for="summary">About Me / Summary</label>
            <textarea id="summary" name="summary" rows="4" placeholder="Write 2–3 sentences about yourself..."></textarea>
          </div>
        </div>
      </section>

      <!-- EDUCATION -->
      <section class="form-section" id="education">
        <h2><span class="section-num">02</span> Education</h2>
        <div class="form-grid">
          <div class="form-group">
            <label for="school">School / University <span class="req">*</span></label>
            <input type="text" id="school" name="school" placeholder="e.g. Eastern Visayas State University" required />
          </div>
          <div class="form-group">
            <label for="course">Course / Program <span class="req">*</span></label>
            <input type="text" id="course" name="course" placeholder="e.g. BS Information Technology" required />
          </div>
          <div class="form-group">
            <label for="year_start">Year Started</label>
            <input type="text" id="year_start" name="year_start" placeholder="e.g. 2024" />
          </div>
          <div class="form-group">
            <label for="year_end">Year End / Expected</label>
            <input type="text" id="year_end" name="year_end" placeholder="e.g. 2028" />
          </div>
          <div class="form-group full-width">
            <label for="senior_high">Senior High School & Strand</label>
            <input type="text" id="senior_high" name="senior_high" placeholder="e.g. STI College – STEM Strand" />
          </div>
        </div>
      </section>

      <!-- SKILLS -->
      <section class="form-section" id="skills">
        <h2><span class="section-num">03</span> Skills</h2>

        <!-- TECHNICAL SKILLS with level -->
        <div class="skills-block">
          <div class="skills-block-header">
            <span class="skills-block-title">Technical Skills</span>
            <button type="button" class="btn-add-skill" onclick="addSkillRow('tech-skills-list')">+ Add Skill</button>
          </div>
          <div class="skill-rows" id="tech-skills-list">
            <div class="skill-row">
              <input type="text" name="tech_skill_name[]" placeholder="e.g. HTML & CSS" />
              <select name="tech_skill_level[]">
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
                <option value="Expert">Expert</option>
              </select>
              <button type="button" class="btn-remove-skill" onclick="removeSkillRow(this)" title="Remove">✕</button>
            </div>
          </div>
        </div>

        <!-- SOFT SKILLS with level -->
        <div class="skills-block">
          <div class="skills-block-header">
            <span class="skills-block-title">Soft Skills</span>
            <button type="button" class="btn-add-skill" onclick="addSkillRow('soft-skills-list')">+ Add Skill</button>
          </div>
          <div class="skill-rows" id="soft-skills-list">
            <div class="skill-row">
              <input type="text" name="soft_skill_name[]" placeholder="e.g. Teamwork" />
              <select name="soft_skill_level[]">
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
                <option value="Expert">Expert</option>
              </select>
              <button type="button" class="btn-remove-skill" onclick="removeSkillRow(this)" title="Remove">✕</button>
            </div>
          </div>
        </div>

        <div class="form-grid" style="margin-top: 1rem;">
          <div class="form-group full-width">
            <label for="languages">Languages Spoken</label>
            <input type="text" id="languages" name="languages" placeholder="e.g. Filipino, English, Cebuano" />
          </div>
        </div>
      </section>

      <!-- EXTRAS -->
      <section class="form-section" id="extras">
        <h2><span class="section-num">04</span> Extras</h2>
        <div class="form-grid">
          <div class="form-group full-width">
            <label for="projects">Projects (Optional)</label>
            <textarea id="projects" name="projects" rows="3" placeholder="List any school projects or personal projects..."></textarea>
          </div>
          <div class="form-group full-width">
            <label for="achievements">Achievements / Awards</label>
            <textarea id="achievements" name="achievements" rows="3" placeholder="e.g. Dean's Lister, Cheerdance Champion..."></textarea>
          </div>
          <div class="form-group full-width">
            <label for="hobbies">Hobbies & Interests</label>
            <input type="text" id="hobbies" name="hobbies" placeholder="e.g. Reading, Gaming, Photography" />
          </div>
        </div>
      </section>

      <!-- REFERENCES -->
      <section class="form-section" id="references">
        <h2><span class="section-num">05</span> References</h2>
        <p class="section-hint">Add people who can vouch for you — teachers, professors, or supervisors.</p>

        <div id="references-list">
          <div class="reference-row">
            <div class="form-grid ref-grid">
              <div class="form-group">
                <label>Reference Name</label>
                <input type="text" name="ref_name[]" placeholder="e.g. Prof. Sedrick Razeal Arcenal" />
              </div>
              <div class="form-group">
                <label>Position / Title</label>
                <input type="text" name="ref_position[]" placeholder="e.g. Professor, BS IT Dept." />
              </div>
              <div class="form-group">
                <label>Contact / Email</label>
                <input type="text" name="ref_contact[]" placeholder="e.g. sedrick.arcenal@evsu.edu.ph" />
              </div>
              <div class="form-group ref-remove-col">
                <label>&nbsp;</label>
                <button type="button" class="btn-remove-ref" onclick="removeRef(this)" title="Remove">✕ Remove</button>
              </div>
            </div>
          </div>
        </div>

        <button type="button" class="btn-add-ref" onclick="addRef()">+ Add Another Reference</button>
      </section>

      <div class="submit-wrap">
        <button type="submit" class="btn-generate">✨ Generate My CV</button>
      </div>

    </form>
  </main>

  <footer class="footer">
    <p>BSIT - 2A, Ewan, Katheleen B. &nbsp;|&nbsp; CV Maker</p>
  </footer>

  <script>
    // Hamburger
    const hamburger = document.getElementById('hamburger');
    const navLinks  = document.getElementById('navLinks');
    hamburger.addEventListener('click', () => {
      hamburger.classList.toggle('open');
      navLinks.classList.toggle('open');
    });

    // Dark/Light mode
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

    // File name display
    document.getElementById('profile_pic').addEventListener('change', function () {
      document.getElementById('fileName').textContent = this.files[0] ? this.files[0].name : 'No file chosen';
    });

    // Smooth scroll
    document.querySelectorAll('.nav-links a').forEach(link => {
      link.addEventListener('click', (e) => {
        e.preventDefault();
        const target = document.querySelector(link.getAttribute('href'));
        if (target) target.scrollIntoView({ behavior: 'smooth' });
        navLinks.classList.remove('open');
        hamburger.classList.remove('open');
      });
    });

    // Add skill row (tech or soft)
    function addSkillRow(listId) {
      const list   = document.getElementById(listId);
      const isTech = listId === 'tech-skills-list';
      const prefix = isTech ? 'tech' : 'soft';
      const ph     = isTech ? 'e.g. JavaScript' : 'e.g. Leadership';
      const row    = document.createElement('div');
      row.className = 'skill-row';
      row.innerHTML = `
        <input type="text" name="${prefix}_skill_name[]" placeholder="${ph}" />
        <select name="${prefix}_skill_level[]">
          <option value="">-- Level --</option>
          <option value="Beginner">Beginner</option>
          <option value="Elementary">Elementary</option>
          <option value="Intermediate">Intermediate</option>
          <option value="Advanced">Advanced</option>
          <option value="Expert">Expert</option>
        </select>
        <button type="button" class="btn-remove-skill" onclick="removeSkillRow(this)" title="Remove">✕</button>
      `;
      list.appendChild(row);
    }

    function removeSkillRow(btn) {
      const list = btn.closest('.skill-rows');
      if (list.querySelectorAll('.skill-row').length > 1) {
        btn.closest('.skill-row').remove();
      }
    }

    // Add reference row
    function addRef() {
      const list = document.getElementById('references-list');
      const div  = document.createElement('div');
      div.className = 'reference-row';
      div.innerHTML = `
        <div class="form-grid ref-grid">
          <div class="form-group">
            <label>Reference Name</label>
            <input type="text" name="ref_name[]" placeholder="e.g. Prof. Maria Santos" />
          </div>
          <div class="form-group">
            <label>Position / Title</label>
            <input type="text" name="ref_position[]" placeholder="e.g. Professor, BS IT Dept." />
          </div>
          <div class="form-group">
            <label>Contact / Email</label>
            <input type="text" name="ref_contact[]" placeholder="e.g. maria.santos@uc.edu.ph" />
          </div>
          <div class="form-group ref-remove-col">
            <label>&nbsp;</label>
            <button type="button" class="btn-remove-ref" onclick="removeRef(this)" title="Remove">✕ Remove</button>
          </div>
        </div>
      `;
      list.appendChild(div);
    }

    function removeRef(btn) {
      const list = document.getElementById('references-list');
      if (list.querySelectorAll('.reference-row').length > 1) {
        btn.closest('.reference-row').remove();
      }
    }
  </script>
</body>
</html>