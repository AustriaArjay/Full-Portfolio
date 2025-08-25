<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="project-showcase">
  <!-- Hero Section -->
  <div class="project-hero">
    <div class="container">
      <div class="hero-content">
        <span class="project-tag">Web Application</span>
        <h1>Prefect Management System</h1>
        <p class="lead">A comprehensive web platform for managing student discipline records with real-time notifications and secure authentication.</p>
        <div class="tech-stack">
          <span class="tech-badge">PHP</span>
          <span class="tech-badge">MySQL</span>
          <span class="tech-badge">Bootstrap</span>
          <span class="tech-badge">JWT</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Live Demo Section -->
  <div class="container">
    <div class="demo-section">
      <h2>Live Demo</h2>
      <p>Experience the system in action with our interactive demo environment.</p>
      
      <div class="demo-container">
        <div class="login-demo">
          <h3>Admin Dashboard</h3>
          <div class="credentials">
            <p><strong>Demo Account:</strong> admin@school.edu</p>
            <p><strong>Password:</strong> demo123</p>
          </div>
          <button class="btn primary" onclick="openDemo()">Launch Demo</button>
        </div>
      </div>
    </div>

    <!-- Dashboard Preview -->
    <div class="dashboard-preview">
      <h2>Dashboard Overview</h2>
      <div class="dashboard-grid">
        <div class="dashboard-card">
          <div class="card-icon">
            <i class="fas fa-users"></i>
          </div>
          <div class="card-content">
            <h3>Student Management</h3>
            <p>Add, edit, and manage student profiles with comprehensive details</p>
            <div class="stats">
              <span class="stat">1,247 Students</span>
            </div>
          </div>
        </div>

        <div class="dashboard-card">
          <div class="card-icon">
            <i class="fas fa-exclamation-triangle"></i>
          </div>
          <div class="card-content">
            <h3>Infraction Tracking</h3>
            <p>Record and categorize student violations with severity levels</p>
            <div class="stats">
              <span class="stat">23 Active Cases</span>
            </div>
          </div>
        </div>

        <div class="dashboard-card">
          <div class="card-icon">
            <i class="fas fa-bell"></i>
          </div>
          <div class="card-content">
            <h3>Real-time Notifications</h3>
            <p>Instant alerts to parents and faculty via email and SMS</p>
            <div class="stats">
              <span class="stat">89% Response Rate</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Features Section -->
    <div class="features-section">
      <h2>Key Features</h2>
      <div class="features-grid">
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-shield-alt"></i>
          </div>
          <h3>Secure Authentication</h3>
          <p>JWT-based authentication with role-based access control for admins, teachers, and parents.</p>
        </div>

        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-chart-line"></i>
          </div>
          <h3>Analytics Dashboard</h3>
          <p>Visual reports and analytics for tracking disciplinary trends and student behavior patterns.</p>
        </div>

        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-mobile-alt"></i>
          </div>
          <h3>Mobile Responsive</h3>
          <p>Fully responsive design that works seamlessly across all devices and screen sizes.</p>
        </div>

        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-database"></i>
          </div>
          <h3>Data Management</h3>
          <p>Efficient MySQL database design with optimized queries for handling large datasets.</p>
        </div>
      </div>
    </div>

    <!-- Technical Details -->
    <div class="technical-details">
      <h2>Technical Implementation</h2>
      <div class="tech-details-grid">
        <div class="tech-detail">
          <h3>Backend Architecture</h3>
          <ul>
            <li>PHP 8.1 with Object-Oriented Programming</li>
            <li>RESTful API design</li>
            <li>JWT token management</li>
            <li>Input validation and sanitization</li>
          </ul>
        </div>

        <div class="tech-detail">
          <h3>Database Design</h3>
          <ul>
            <li>Normalized MySQL database structure</li>
            <li>Indexed tables for performance</li>
            <li>Foreign key constraints</li>
            <li>Backup and recovery procedures</li>
          </ul>
        </div>

        <div class="tech-detail">
          <h3>Frontend Features</h3>
          <ul>
            <li>Bootstrap 5 for responsive design</li>
            <li>AJAX for dynamic content updates</li>
            <li>Real-time form validation</li>
            <li>Interactive charts and graphs</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Call to Action -->
    <div class="cta-section">
      <h2>Ready to Explore More?</h2>
      <p>Check out the live demo or view the source code on GitHub</p>
      <div class="cta-buttons">
        <button class="btn primary" onclick="openDemo()">Live Demo</button>
        <a href="#" class="btn ghost">View Code</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
