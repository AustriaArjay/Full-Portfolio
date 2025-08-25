<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="project-showcase">
  <!-- Hero Section -->
  <div class="project-hero" style="background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);">
    <div class="container">
      <div class="hero-content">
        <span class="project-tag">Network Infrastructure</span>
        <h1>School Network Architecture</h1>
        <p class="lead">Strategic network enhancements implementing QR codes for healthcare services workflow optimization and digital transformation.</p>
        <div class="tech-stack">
          <span class="tech-badge">Network Design</span>
          <span class="tech-badge">QR Integration</span>
          <span class="tech-badge">Security</span>
          <span class="tech-badge">Scalability</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Overview -->
  <div class="container">
    <div class="overview-section">
      <h2>Project Overview</h2>
      <p>This comprehensive network architecture redesign transformed a traditional school's healthcare services through strategic QR code implementation, creating a seamless digital workflow for student health management.</p>
      
      <div class="overview-grid">
        <div class="overview-card">
          <h3>Challenge</h3>
          <p>Manual health record processes causing delays and inefficiencies in student healthcare services across the campus.</p>
        </div>
        <div class="overview-card">
          <h3>Solution</h3>
          <p>Integrated QR code system with network infrastructure for instant access to student health records and streamlined workflows.</p>
        </div>
        <div class="overview-card">
          <h3>Impact</h3>
          <p>75% reduction in health service wait times and 90% improvement in record accuracy and accessibility.</p>
        </div>
      </div>
    </div>

    <!-- Network Architecture Visualization -->
    <div class="architecture-section">
      <h2>Network Architecture</h2>
      <div class="architecture-diagram">
        <div class="network-layer">
          <div class="layer-title">User Interface Layer</div>
          <div class="components">
            <div class="component">QR Code Scanners</div>
            <div class="component">Mobile Apps</div>
            <div class="component">Web Dashboard</div>
          </div>
        </div>
        
        <div class="network-layer">
          <div class="layer-title">Application Layer</div>
          <div class="components">
            <div class="component">API Gateway</div>
            <div class="component">Health Service Engine</div>
            <div class="component">QR Code Generator</div>
          </div>
        </div>
        
        <div class="network-layer">
          <div class="layer-title">Data Layer</div>
          <div class="components">
            <div class="component">Student Health DB</div>
            <div class="component">Access Logs</div>
            <div class="component">Backup Systems</div>
          </div>
        </div>
      </div>
    </div>

    <!-- QR Workflow Demo -->
    <div class="workflow-section">
      <h2>QR Code Workflow</h2>
      <div class="workflow-steps">
        <div class="step">
          <div class="step-number">1</div>
          <h3>Student Check-in</h3>
          <p>Student scans QR code at clinic entrance</p>
          <div class="qr-demo">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=STUDENT-ID-12345" alt="Sample QR Code">
          </div>
        </div>
        
        <div class="step">
          <div class="step-number">2</div>
          <h3>Instant Access</h3>
          <p>Nurse accesses complete health record instantly</p>
          <div class="record-preview">
            <div class="record-item">Allergies: None</div>
            <div class="record-item">Medications: Vitamin D</div>
            <div class="record-item">Last Visit: 2024-01-15</div>
          </div>
        </div>
        
        <div class="step">
          <div class="step-number">3</div>
          <h3>Service Delivery</h3>
          <p>Streamlined service with digital documentation</p>
          <div class="service-metrics">
            <span class="metric">2.5 min avg service time</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Technical Specifications -->
    <div class="specs-section">
      <h2>Technical Specifications</h2>
      <div class="specs-grid">
        <div class="spec-category">
          <h3>Network Infrastructure</h3>
          <ul>
            <li>Gigabit Ethernet backbone</li>
            <li>Redundant internet connections</li>
            <li>Enterprise-grade WiFi 6</li>
            <li>VLAN segmentation for security</li>
          </ul>
        </div>
        
        <div class="spec-category">
          <h3>Security Features</h3>
          <ul>
            <li>End-to-end encryption</li>
            <li>Role-based access control</li>
            <li>Audit logging</li>
            <li>Regular security updates</li>
          </ul>
        </div>
        
        <div class="spec-category">
          <h3>Scalability</h3>
          <ul>
            <li>Cloud-ready architecture</li>
            <li>Load balancing capabilities</li>
            <li>Auto-scaling resources</li>
            <li>Future expansion planning</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Performance Metrics -->
    <div class="metrics-section">
      <h2>Performance Metrics</h2>
      <div class="metrics-grid">
        <div class="metric-card">
          <div class="metric-value">75%</div>
          <div class="metric-label">Reduction in Wait Times</div>
        </div>
        <div class="metric-card">
          <div class="metric-value">90%</div>
          <div class="metric-label">Improvement in Accuracy</div>
        </div>
        <div class="metric-card">
          <div class="metric-value">99.9%</div>
          <div class="metric-label">System Uptime</div>
        </div>
        <div class="metric-card">
          <div class="metric-value">2.5min</div>
          <div class="metric-label">Average Service Time</div>
        </div>
      </div>
    </div>

    <!-- Interactive Demo -->
    <div class="demo-section">
      <h2>Interactive Demo</h2>
      <p>Experience the QR code system in action</p>
      <div class="demo-controls">
        <button class="btn primary" onclick="simulateScan()">Simulate QR Scan</button>
        <button class="btn ghost" onclick="viewNetworkMap()">View Network Map</button>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
