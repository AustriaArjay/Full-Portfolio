<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="creative-showcase">
  <!-- Hero Section -->
  <div class="creative-hero" style="background: linear-gradient(135deg, #ff7b7b 0%, #ff6b6b 100%);">
    <div class="container">
      <div class="hero-content">
        <span class="creative-tag">Fine Art</span>
        <h1>Acrylic Paintings</h1>
        <p class="lead">Vibrant expressions through layered acrylic techniques, exploring color theory, texture, and dynamic compositions that bring energy to any space.</p>
      </div>
    </div>
  </div>

  <!-- Gallery Section -->
  <div class="container">
    <div class="gallery-intro">
      <h2>Featured Collection</h2>
      <p>Each piece showcases the versatility of acrylics, from bold abstract expressions to detailed realistic works, demonstrating the medium's incredible range.</p>
    </div>

    <div class="gallery-grid">
      <div class="gallery-item large">
        <div class="artwork">
          <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&h=600&fit=crop" alt="Abstract Acrylic Composition">
          <div class="artwork-overlay">
            <h3>Cosmic Energy</h3>
            <p>Abstract exploration of color and movement</p>
            <span class="artwork-details">36" × 24" • Acrylic on Canvas • 2023</span>
          </div>
        </div>
      </div>

      <div class="gallery-item">
        <div class="artwork">
          <img src="https://images.unsplash.com/photo-1541961017774-22349e4a1262?w=400&h=300&fit=crop" alt="Landscape Acrylic">
          <div class="artwork-overlay">
            <h3>Sunset Dreams</h3>
            <p>Vibrant landscape capturing golden hour</p>
            <span class="artwork-details">16" × 12" • 2023</span>
          </div>
        </div>
      </div>

      <div class="gallery-item">
        <div class="artwork">
          <img src="https://images.unsplash.com/photo-1571115764595-644a1f56a55c?w=400&h=300&fit=crop" alt="Floral Acrylic">
          <div class="artwork-overlay">
            <h3>Garden Symphony</h3>
            <p>Bold floral composition with rich textures</p>
            <span class="artwork-details">20" × 16" • 2023</span>
          </div>
        </div>
      </div>

      <div class="gallery-item">
        <div class="artwork">
          <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400&h=300&fit=crop" alt="Abstract Expression">
          <div class="artwork-overlay">
            <h3>Urban Pulse</h3>
            <p>Dynamic cityscape with bold strokes</p>
            <span class="artwork-details">18" × 14" • 2023</span>
          </div>
        </div>
      </div>

      <div class="gallery-item wide">
        <div class="artwork">
          <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=800&h=400&fit=crop" alt="Seascape Acrylic">
          <div class="artwork-overlay">
            <h3>Ocean Dreams</h3>
            <p>Capturing the movement and energy of waves</p>
            <span class="artwork-details">48" × 24" • Acrylic on Canvas • 2023</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Techniques Section -->
    <div class="techniques-section">
      <h2>Acrylic Techniques</h2>
      <div class="techniques-grid">
        <div class="technique-card">
          <h3>Layering & Glazing</h3>
          <p>Building depth through transparent and opaque layers, creating luminous effects and rich color interactions.</p>
        </div>
        
        <div class="technique-card">
          <h3>Texture & Impasto</h3>
          <p>Using palette knives and thick applications to create dimensional surfaces that catch light beautifully.</p>
        </div>
        
        <div class="technique-card">
          <h3>Color Mixing</h3>
          <p>Mastering color theory to create harmonious palettes and vibrant contrasts that evoke emotion.</p>
        </div>
        
        <div class="technique-card">
          <h3>Brushwork</h3>
          <p>Varied brush techniques from fine detail work to bold, expressive strokes that convey energy.</p>
        </div>
      </div>
    </div>

    <!-- Color Palette -->
    <div class="palette-section">
      <h2>Signature Color Palette</h2>
      <div class="color-palette">
        <div class="color-swatch" style="background: #ff6b6b;">
          <span>Coral Red</span>
        </div>
        <div class="color-swatch" style="background: #4ecdc4;">
          <span>Turquoise</span>
        </div>
        <div class="color-swatch" style="background: #45b7d1;">
          <span>Sky Blue</span>
        </div>
        <div class="color-swatch" style="background: #f9ca24;">
          <span>Sunshine</span>
        </div>
        <div class="color-swatch" style="background: #6c5ce7;">
          <span>Lavender</span>
        </div>
      </div>
    </div>

    <!-- Commission Information -->
    <div class="commission-section">
      <h2>Commission a Piece</h2>
      <p>Bring your vision to life with a custom acrylic painting tailored to your space and style preferences.</p>
      
      <div class="commission-options">
        <div class="option-card">
          <h3>Abstract Commission</h3>
          <p>Custom abstract piece in your preferred color scheme</p>
          <span class="price">Starting at $250</span>
        </div>
        
        <div class="option-card">
          <h3>Landscape Commission</h3>
          <p>Your favorite place or memory captured in acrylic</p>
          <span class="price">Starting at $350</span>
        </div>
        
        <div class="option-card">
          <h3>Portrait Commission</h3>
          <p>Personal or family portraits in vibrant acrylic</p>
          <span class="price">Starting at $300</span>
        </div>
      </div>
      
      <div class="cta-buttons">
        <a href="contact.php" class="btn primary">Request Commission</a>
        <button class="btn ghost" onclick="viewGallery()">View Full Gallery</button>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
