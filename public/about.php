<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="section" id="about">
  <div class="container reveal">
    <!-- Hero Introduction -->
    <div class="about-hero text-center mb-5">
      <h1 class="display-4 fw-bold mb-3">About Arjay Austria</h1>
      <p class="lead fs-5 text-muted">Front-End Developer & Creative Web Designer</p>
    </div>

    <div class="about-grid">
      <!-- Left: Profile Media -->
      <div class="about-media">
        <div class="profile-card">
          <img src="https://images.unsplash.com/photo-1527980965255-d3b416303d12?w=600&auto=format&fit=crop&q=80" 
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
        <div class="about-intro mb-4">
          <h2 class="h3 mb-3">Hello! I'm Arjay 👋</h2>
          <p class="lead">
            I'm a passionate <strong>Front-End Developer & Web Designer</strong> based in Novaliches, Quezon City, 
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
        <div class="">
          <div class="d-flex gap-3 flex-wrap">
            <a href="projects.php" class="btn btn-primary">
              <span class="me-2">📂</span>
              View My Work
            </a>
            <a href="contact.php" class="btn btn-outline-light">
              <span class="me-2">💬</span>
              Let's Connect
            </a>
            <a href="assets/resume.pdf" class="btn btn-outline-secondary" download>
              <span class="me-2">📄</span>
              Download CV
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Additional Sections -->
    <div class="about-sections mt-5">
      <!-- Experience Timeline -->
      <div class="section-divider"></div>
      <div class="timeline-section">
        <h2 class="text-center mb-4">My Journey</h2>
        <div class="timeline">
          <div class="timeline-item">
            <div class="timeline-content">
              <h4>Front-End Developer</h4>
              <span class="timeline-date">2022 - Present</span>
              <p>Developing responsive web applications and creating engaging user experiences</p>
            </div>
          </div>
          <div class="timeline-item">
            <div class="timeline-content">
              <h4>Web Designer</h4>
              <span class="timeline-date">2021 - 2022</span>
              <p>Designing intuitive interfaces and creating visual assets for web projects</p>
            </div>
          </div>
          <div class="timeline-item">
            <div class="timeline-content">
              <h4>Multimedia Artist</h4>
              <span class="timeline-date">2020 - 2021</span>
              <p>Creating digital artwork and multimedia content for various platforms</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Testimonials -->
      <div class="section-divider"></div>
      <div class="testimonials-section">
        <h2 class="text-center mb-4">What People Say</h2>
        <div class="testimonials-grid">
          <div class="testimonial-card">
            <div class="testimonial-text">
              "Arjay delivered exceptional front-end work with great attention to detail. Highly recommended!"
            </div>
            <div class="testimonial-author">
              <strong>Sarah Chen</strong>
              <span>Project Manager</span>
            </div>
          </div>
          <div class="testimonial-card">
            <div class="testimonial-text">
              "Creative solutions and clean code. A pleasure to work with on complex projects."
            </div>
            <div class="testimonial-author">
              <strong>Michael Rodriguez</strong>
              <span>UX Designer</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Gallery Modal -->
<div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Project Gallery</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <img src="" class="img-fluid modal-image" alt="">
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
