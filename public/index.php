<?php 
session_start();

// Generate CSFW token if not set
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

include __DIR__ . '/../includes/header.php'; 
?>
    <!-- Hero -->
    <section class="section hero" id="home">
      <div class="container grid-2">
        <div class="hero-copy reveal">
          <p class="eyebrow">Front-End Developer & Web Designer</p>
          <h1>Hi, I’m <span class="accent">Arjay Austria</span>.</h1>
          <p class="lead">
            I build clean, accessible, responsive interfaces. I also design visuals as a
            <strong>Multimedia/Graphic Artist</strong>. Based in Novaliches, Quezon City, Philippines.
          </p>
          <div class="cta-row">
            <a class="btn primary" href="#projects">View Projects</a>
            <a class="btn ghost" href="#contact">Contact Me</a>
          </div>
        </div>
        <div class="hero-media reveal">
          <!-- Replace with your photo or illustration -->
          <div class="placeholder" role="img" aria-label="Placeholder for profile or preview image">
            <span>Portfolio Preview</span>
          </div>
        </div>
      </div>
    </section>

    <!-- About -->
    <!-- <section class="section about" id="about">
      <div class="image-container">
        <img src="assets/images/hero1 (1).jpg" alt="About Me Image" class="about-image">
      </div>
      <div class="container narrow reveal">
        <h2>About</h2>
        <p class="lead">
          I'm a solutions-driven developer with expertise in modern web technologies and a passion for 
          creating user-centered digital experiences. My background in both technical development and 
          visual arts allows me to approach projects with unique perspective.
        </p>
        <div class="value-props">
          <div class="value-item">
            <h4>Technical Excellence</h4>
            <p>Proficient in PHP, JavaScript, and modern frameworks with focus on clean, maintainable code</p>
          </div>
          <div class="value-item">
            <h4>Creative Problem-Solving</h4>
            <p>Leveraging design thinking to create intuitive user experiences and visual solutions</p>
          </div>
        </div>
        <ul class="about-list">
          <li><strong>Location:</strong> Novaliches, Quezon City, Philippines</li>
          <li><strong>Roles:</strong> Front-End Developer, Web Designer, Multimedia/Graphic Artist</li>
          <li><strong>Open to:</strong> Full-time roles, freelance, and collaborations</li>
        </ul>
      </div>
    </section> -->

    <section class="section" id="about">
      <div class="container reveal">
        <!-- Hero Introduction -->
        <div class="about-hero text-center mb-5">
          <h2>About</h2>
        </div>

        <div class="about-grid">
          <!-- Left: Profile Media -->
          <div class="about-media">
            <div class="profile-card">
              <img src="assets/images/hero1 (2).jpg" 
                  alt="Arjay Austria - Front-End Developer" class="about-photo">
              <div class="profile-overlay">
                <div class="profile-stats">
                  <div class="stat">
                    <span class="stat-number">50+</span>
                    <span class="stat-label">Projects</span>
                  </div>
                  <div class="stat">
                    <span class="stat-number">3+</span>
                    <span class="stat-label">Years Experience</span>
                  </div>
                  <div class="stat">
                    <span class="stat-number">100%</span>
                    <span class="stat-label">Client Satisfaction</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="about-gallery">
              <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=400&auto=format&fit=crop&q=80" 
                  alt="Web Design Work" class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal">
              <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=400&auto=format&fit=crop&q=80" 
                  alt="UI/UX Project" class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal">
              <img src="https://images.unsplash.com/photo-1481277542470-605612bd2d61?w=400&auto=format&fit=crop&q=80" 
                  alt="Creative Artwork" class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal">
            </div>
          </div>

          <!-- Right: Content -->
          <div class="about-content">
            <!-- Introduction -->
            <div class="about-intro">
              <h2 class="h3">Hello! I'm Arjay 👋</h2>
              <p class="lead">
                I'm a passionate <strong>Front-End Developer &极 Web Designer</strong> based in Novaliches, Quezon City, 
                Philippines. With over 3 years of experience, I specialize in creating modern, responsive, and 
                user-friendly web applications that combine technical excellence with creative design.
              </p>
            </div>

            <!-- Quick Facts -->
            <div class="about-facts mb-4">
              <h3 class="h4 mb-3">Quick Facts</h3>
              <div class="facts-grid">
                <div class="fact-item">
                  <div>
                    <strong>Location:</strong>
                    <span>Novaliches, Quezon City, Philippines</span>
                  </div>
                </div>
                <div class="fact-item">
                  <div>
                    <strong>Focus:</strong>
                    <span>Front-End Development, UI/UX Design</span>
                  </div>
                </div>
                <div class="fact-item">
                  <div>
                    <strong>Available For:</strong>
                    <span>Full-time, Freelance, Collaborations</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Skills Overview -->
            <div class="skills-overview mb-4">
              <h3 class="h4 mb-3">Technical Expertise</h3>
              <div class="chips mb-3">
                <span class="chip">HTML5</span>
                <span class="chip">CSS3</span>
                <span class="chip">JavaScript</span>
                <span class="chip">Vue.js</span>
                <span class="chip">Laravel</span>
                <span class="chip">Bootstrap</span>
                <span class="chip">CodeIgniter</span>
                <span class="chip">UI/UX Design</span>
                <span class="chip">Responsive Design</span>
                <span class="chip">Git</span>
              </div>
            </div>

            <!-- Call to Action -->
            <div class="cta-row">
              <a href="projects.php" class="btn primary">
                <span>📂</span>
                View My Work
              </a>
              <a href="contact.php" class="btn ghost">
                <span>💬</span>
                Let's Connect
              </a>
              <a href="assets/resume.pdf" class="btn" download>
                <span>📄</span>
                Download CV
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Skills -->
    <section class="section alt" id="skills">
      <div class="container reveal">
        <h2>Skills</h2>
        <div class="chips">
          <span class="chip">HTML</span>
          <span class="chip">CSS</span>
          <span class="chip">JavaScript</span>
          <span class="chip">Responsive Design</span>
          <span class="chip">UI Components</span>
          <span class="chip">Accessibility</span>
          <span class="chip">Laravel</span>
          <span class="chip">Bootstrap</span>
          <span class="chip">CodeIgniter</span>
          <span class="chip">Vue.js</span>
          <span class="chip">Figma</span>
          <span class="chip">Graphic Design</span>
        </div>
      </div>
    </section>

    <!-- Projects -->
    <section class="section" id="projects">
      <div class="container reveal1">
        <h2>Projects</h2>
        <div class="project-grid">
          <!-- Project Card 1 -->
          <article class="card">
            <div class="card-media" role="img" aria-label="Project screenshot placeholder"></div>
            <div class="card-body">
              <h3>Prefect Management System</h3>
              <p>Web app for tracking student infractions and sending notifications. Built with PHP, MySQL, and Bootstrap; JWT-secured authentication.</p>
              <div class="card-actions">
                <a class="btn small" href="prefect_management_system.php" aria-label="View live demo of Prefect Management System">Live</a>
                <a class="btn small ghost" href="#" aria-label="View source code of Prefect Management System">Code</a>
              </div>
            </div>
          </article>

          <!-- Project Card 2 -->
          <article class="card">
            <div class="card-media" role="img" aria-label="Project screenshot placeholder"></div>
            <div class="card-body">
              <h3>School Network Architecture</h3>
              <p>Strategic enhancements implementing QR codes for healthcare services workflow optimization.</p>
              <div class="card-actions">
                <a class="btn small" href="school_network_architecture.php" aria-label="View live demo of Clinic Management System">Live</a>
                <a class="btn small ghost" href="#" aria-label="View source code of Clinic Management System">Code</a>
              </div>
            </div>
          </article>

          <!-- Project Card 3 -->
          <article class="card">
            <div class="card-media" role="img" aria-label="Project screenshot placeholder"></div>
            <div class="card-body">
              <h3>Responsive Portfolio Template</h3>
              <p>Lightweight, semantic, and accessible template using vanilla HTML, CSS, and JS with smooth scroll and section reveals.</p>
              <div class="card-actions">
                <a class="btn small" href="responsive_porfolio.php" aria-label="View live demo of Responsive Portfolio Template">Live</a>
                <a class="btn small ghost" href="#" aria-label="View source code of Responsive Portfolio Template">Code</a>
              </div>
            </div>
          </article>
        </div>
      </div>

      <div class="container reveal2">
        <h2>Cretive Fields</h2>
        <div class="project-grid">
      
          <!-- Project Card 1 -->
          <article class="card">
            <div class="card-media" role="img" aria-label="Project screenshot placeholder"></div>
            <div class="card-body">
              <h3>Charcoal Paintings</h3>
              <p>My charcoal works focus on depth, contrast, and emotion, using light and shadow to bring out intricate details and expressive forms.</p>
              <div class="card-actions">
                <a class="btn small" href="charcoal_painting.php" aria-label="View more of Prefect Management System">View More</a>
                <a class="btn small ghost" href="#" aria-label="View source code of Prefect Management System">Code</a>
              </div>
            </div>
          </article>

          <!-- Project Card 2 -->
          <article class="card">
            <div class="card-media" role="img" aria-label="Project screenshot placeholder"></div>
            <div class="card-body">
              <h3>Arcylic Paintings</h3>
              <p>I create acrylic paintings that highlight vibrant colors, layered textures, and dynamic compositions, reflecting both creativity and precision in execution.</p>
              <div class="card-actions">
                <a class="btn small" href="acrylic_painting.php" aria-label="View more of Acryclic Painting">View More</a>
                <a class="btn small ghost" href="#" aria-label="View source code of Clinic Management System">Code</a>
              </div>
            </div>
          </article>

          <!-- Project Card 3 -->
          <article class="card">
            <div class="card-media" role="img" aria-label="Project screenshot placeholder"></div>
            <div class="card-body">
              <h3>Photography</h3>
              <p>My photography emphasizes composition, lightsing, and perspective to capture meaningful moments and convey visual stories with artistic clarity.</p>
              <div class="card-actions">
                <a class="btn small" href="photography.php" aria-label="View more of Photography">Live</a>
                <a class="btn small ghost" href="#" aria-label="View source code of Responsive Portfolio Template">Code</a>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Contact -->
    <section class="section alt" id="contact">
      <div class="container narrow reveal">
        <h2>Contact</h2>
        <p>Want to collaborate or have a role in mind? Send a message and I’ll get back to you.</p>

        <form class="contact-form" name="contact" method="post" action="message.php">
          <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
          <div class="form-row">
            <label for="name">Name</label>
            <input id="name" name="name" type="text" autocomplete="name" required />
          </div>
          <div class="form-row">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" autocomplete="email" required />
          </div>
          <div class="form-row">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="6" required></textarea>
          </div>
          <div class="form-actions">
            <button class="btn primary" type="submit">Send Message</button>
          </div>
        </form>
        <div class="socials">
          <a href="https://mail.google.com/mail/u/0/#inbox?compose=new" aria-label="Email" target="_blank">Email</a>
          <a href="https://www.linkedin.com/in/arjayaustria" aria-label="LinkedIn" target="_blank">LinkedIn</a>
          <a href="https://www.instagram.com/hehezjay" aria-label="Instagram" target="_blank">Instagram</a>
        </div>
      </div>
    </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
