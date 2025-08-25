<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="creative-showcase">
  <!-- Hero Section -->
  <div class="creative-hero" style="background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);">
    <div class="container">
      <div class="hero-content">
        <span class="creative-tag">Photography</span>
        <h1>Photography Portfolio</h1>
        <p class="lead">Capturing moments, emotions, and stories through the lens - from dramatic landscapes to intimate portraits, each image tells a unique story.</p>
      </div>
    </div>
  </div>

  <!-- Gallery Section -->
  <div class="container">
    <div class="gallery-intro">
      <h2>Featured Photography</h2>
      <p>A curated collection showcasing various photography styles, from dramatic landscapes to intimate portraits, each image crafted with careful attention to composition, lighting, and storytelling.</p>
    </div>

    <div class="photo-categories">
      <button class="category-btn active" onclick="filterPhotos('all')">All</button>
      <button class="category-btn" onclick="filterPhotos('landscape')">Landscapes</button>
      <button class="category-btn" onclick="filterPhotos('portrait')">Portraits</button>
      <button class="category-btn" onclick="filterPhotos('street')">Street</button>
      <button class="category-btn" onclick="filterPhotos('nature')">Nature</button>
    </div>

    <div class="gallery-grid">
      <div class="gallery-item landscape">
        <div class="photo">
          <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop" alt="Mountain Landscape">
          <div class="photo-overlay">
            <h3>Alpine Majesty</h3>
            <p>Captured at golden hour in the Swiss Alps</p>
            <span class="photo-details">Canon EOS R5 • 24-70mm f/2.8 • 1/250s • ISO 100</span>
          </div>
        </div>
      </div>

      <div class="gallery-item portrait">
        <div class="photo">
          <img src="https://images.unsplash.com/photo-1527980965255-d3b416303d12?w=400&h=300&fit=crop" alt="Portrait Photography">
          <div class="photo-overlay">
            <h3>Natural Light Portrait</h3>
            <p>Window light study with dramatic shadows</p>
            <span class="photo-details">Sony A7III • 85mm f/1.4 • 1/200s • ISO 200</span>
          </div>
        </div>
      </div>

      <div class="gallery-item street">
        <div class="photo">
          <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=400&h=300&fit=crop" alt="Street Photography">
          <div class="photo-overlay">
            <h3>Urban Rhythm</h3>
            <p>Candid moment in downtown Manila</p>
            <span class="photo-details">Fujifilm X-T4 • 35mm f/2 • 1/500s • ISO 400</span>
          </div>
        </div>
      </div>

      <div class="gallery-item nature">
        <div class="photo">
          <img src="https://images.unsplash.com/photo-1481277542470-605612bd2d61?w=400&h=300&fit=crop" alt="Nature Photography">
          <div class="photo-overlay">
            <h3>Forest Whispers</h3>
            <p>Morning mist in an ancient forest</p>
            <span class="photo-details">Nikon Z7 • 14-24mm f/2.8 • 1/60s • ISO 100</span>
          </div>
        </div>
      </div>

      <div class="gallery-item landscape wide">
        <div class="photo">
          <img src="https://images.unsplash.com/photo-1470770841072-f978cf4d019e?w=800&h=400&fit=crop" alt="Seascape Photography">
          <div class="photo-overlay">
            <h3>Ocean Serenity</h3>
            <p>Long exposure seascape at sunset</p>
            <span class="photo-details">Canon EOS R6 • 16-35mm f/4 • 30s • ISO 100</span>
          </div>
        </div>
      </div>

      <div class="gallery-item portrait">
        <div class="photo">
          <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=400&h=300&fit=crop" alt="Environmental Portrait">
          <div class="photo-overlay">
            <h3>Storyteller</h3>
            <p>Environmental portrait in natural setting</p>
            <span class="photo-details">Sony A7R IV • 35mm f/1.8 • 1/125s • ISO 100</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Equipment Section -->
    <div class="equipment-section">
      <h2>Photography Equipment</h2>
      <div class="equipment-grid">
        <div class="equipment-card">
          <h3>Cameras</h3>
          <ul>
            <li>Canon EOS R5</li>
            <li>Sony A7R IV</li>
            <li>Fujifilm X-T4</li>
            <li>Nikon Z7</li>
          </ul>
        </div>
        
        <div class="equipment-card">
          <h3>Lenses</h3>
          <ul>
            <li>Canon RF 24-70mm f/2.8L</li>
            <li>Sony FE 85mm f/1.4 GM</li>
            <li>Fujifilm XF 35mm f/1.4</li>
            <li>Nikon Z 14-24mm f/2.8</li>
          </ul>
        </div>
        
        <div class="equipment-card">
          <h3>Accessories</h3>
          <ul>
            <li>Manfrotto Tripods</li>
            <li>Lee Filters System</li>
            <li>Godox Lighting Kit</li>
            <li>Peak Design Bags</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Techniques Section -->
    <div class="techniques-section">
      <h2>Photography Techniques</h2>
      <div class="techniques-grid">
        <div class="technique-card">
          <h3>Composition</h3>
          <p>Mastering the rule of thirds, leading lines, and framing to create compelling visual narratives.</p>
        </div>
        
        <div class="technique-card">
          <h3>Lighting</h3>
          <p>Understanding natural and artificial light to create mood and dimension in every shot.</p>
        </div>
        
        <div class="technique-card">
          <h3>Post-Processing</h3>
          <p>Advanced editing techniques using Lightroom and Photoshop to enhance the final image.</p>
        </div>
        
        <div class="technique-card">
          <h3>Storytelling</h3>
          <p>Capturing moments that convey emotion and tell powerful visual stories.</p>
        </div>
      </div>
    </div>

    <!-- Services Section -->
    <div class="services-section">
      <h2>Photography Services</h2>
      <div class="services-grid">
        <div class="service-card">
          <h3>Portrait Sessions</h3>
          <p>Professional portrait sessions for individuals, couples, and families</p>
          <span class="price">Starting at $200</span>
        </div>
        
        <div class="service-card">
          <h3>Event Photography</h3>
          <p>Capturing special moments at weddings, parties, and corporate events</p>
          <span class="price">Starting at $500</span>
        </div>
        
        <div class="service-card">
          <h3>Commercial Photography</h3>
          <p>Product and brand photography for businesses</p>
          <span class="price">Starting at $300</span>
        </div>
        
        <div class="service-card">
          <h3>Landscape Prints</h3>
          <p>High-quality prints of landscape photography for home or office</p>
          <span class="price">Starting at $50</span>
        </div>
      </div>
      
      <div class="cta-buttons">
        <a href="contact.php" class="btn primary">Book Session</a>
        <button class="btn ghost" onclick="viewPortfolio()">View Full Portfolio</button>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
