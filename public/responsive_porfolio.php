<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="project-showcase">
  <!-- Hero Section -->
  <div class="project-hero" style="background: linear-gradient(135deg, #ff6b6b 0%, #ffa500 100%);">
    <div class="container">
      <div class="hero-content">
        <span class="project-tag">Template</span>
        <h1>Responsive Portfolio Template</h1>
        <p class="lead">A lightweight, semantic, and accessible portfolio template built with vanilla HTML, CSS, and JavaScript featuring smooth animations and responsive design.</p>
        <div class="tech-stack">
          <span class="tech-badge">HTML5</span>
          <span class="tech-badge">CSS3</span>
          <span class="tech-badge">JavaScript</span>
          <span class="tech-badge">Accessibility</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Live Preview -->
  <div class="container">
    <div class="preview-section">
      <h2>Live Preview</h2>
      <p>Experience the template across different device sizes</p>
      
      <div class="device-preview">
        <div class="device-selector">
          <button class="device-btn active" onclick="switchDevice('desktop')">Desktop</button>
          <button class="device-btn" onclick="switchDevice('tablet')">Tablet</button>
          <button class="device-btn" onclick="switchDevice('mobile')">Mobile</button>
        </div>
        
        <div class="preview-frame desktop active">
          <div class="browser-mockup">
            <div class="browser-bar">
              <span class="dot red"></span>
              <span class="dot yellow"></span>
              <span class="dot green"></span>
            </div>
            <div class="browser-content">
              <iframe src="index.php" frameborder="0"></iframe>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Features Showcase -->
    <div class="features-section">
      <h2>Key Features</h2>
      <div class="features-grid">
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fas fa-mobile-alt"></i>
          </div>
          <h3>Fully Responsive</h3>
          <p>Perfectly optimized for all screen sizes from mobile to desktop</p>
        </div>
        
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fas fa-universal-access"></i>
          </div>
          <h3>Accessibility First</h3>
          <p>WCAG 2.1 compliant with semantic HTML and ARIA labels</p>
        </div>
        
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fas fa-rocket"></i>
          </div>
          <h3>Lightweight</h3>
          <p>Minimal dependencies for fast loading and optimal performance</p>
        </div>
        
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fas fa-palette"></i>
          </div>
          <h3>Customizable</h3>
          <p>Easy to customize colors, fonts, and layout to match your brand</p>
        </div>
      </div>
    </div>

    <!-- Code Structure -->
    <div class="structure-section">
      <h2>Code Structure</h2>
      <div class="file-tree">
        <div class="folder">
          <span class="folder-name">portfolio-template/</span>
          <div class="folder-content">
            <div class="file">index.html</div>
            <div class="file">about.html</div>
            <div class="file">projects.html</div>
            <div class="file">contact.html</div>
            <div class="folder">
              <span class="folder-name">assets/</span>
              <div class="folder-content">
                <div class="file">style.css</div>
                <div class="file">script.js</div>
                <div class="folder">
                  <span class="folder-name">images/</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Technical Highlights -->
    <div class="tech-highlights">
      <h2>Technical Highlights</h2>
      <div class="highlights-grid">
        <div class="highlight">
          <h3>CSS Grid & Flexbox</h3>
          <p>Modern layout techniques for responsive design</p>
          <div class="code-snippet">
            <pre><code>.grid-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 2rem;
}</code></pre>
          </div>
        </div>
        
        <div class="highlight">
          <h3>Intersection Observer API</h3>
          <p>Smooth scroll animations and lazy loading</p>
          <div class="code-snippet">
            <pre><code>const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('reveal');
    }
  });
});</code></pre>
          </div>
        </div>
        
        <div class="highlight">
          <h3>CSS Custom Properties</h3>
          <p>Easy theming and customization</p>
          <div class="code-snippet">
            <pre><code>:root {
  --primary-color: #667eea;
  --secondary-color: #764ba2;
  --text-color: #333;
}</code></pre>
          </div>
        </div>
      </div>
    </div>

    <!-- Performance Metrics -->
    <div class="performance-section">
      <h2>Performance Metrics</h2>
      <div class="performance-grid">
        <div class="perf-card">
          <div class="perf-value">98</div>
          <div class="perf-label">Lighthouse Score</div>
        </div>
        <div class="perf-card">
          <div class="perf-value">1.2s</div>
          <div class="perf-label">Load Time</div>
        </div>
        <div class="perf-card">
          <div class="perf-value">15kb</div>
          <div class="perf-label">CSS Size</div>
        </div>
        <div class="perf-card">
          <div class="perf-value">8kb</div>
          <div class="perf-label">JS Size</div>
        </div>
      </div>
    </div>

    <!-- Customization Guide -->
    <div class="customization-section">
      <h2>Easy Customization</h2>
      <div class="custom-steps">
        <div class="custom-step">
          <div class="step-number">1</div>
          <h3>Colors & Fonts</h3>
          <p>Update CSS custom properties in :root</p>
        </div>
        <div class="custom-step">
          <div class="step-number">2</div>
          <h3>Content</h3>
          <p>Edit HTML sections with your information</p>
        </div>
        <div class="custom-step">
          <div class="step-number">3</div>
          <h3>Images</h3>
          <p>Replace placeholder images in assets/images/</p>
        </div>
      </div>
    </div>

    <!-- Download & Demo -->
    <div class="cta-section">
      <h2>Ready to Use This Template?</h2>
      <p>Download the template or view the live demo</p>
      <div class="cta-buttons">
        <a href="#" class="btn primary">Download Template</a>
        <a href="index.php" class="btn ghost" target="_blank">Live Demo</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
