<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="creative-showcase">
  <!-- Hero Section -->
  <div class="creative-hero" style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);">
    <div class="container">
      <div class="hero-content">
        <span class="creative-tag">Fine Art</span>
        <h1>Charcoal Paintings</h1>
        <p class="lead">Expressive charcoal works exploring depth, contrast, and emotion through dramatic light and shadow, capturing raw human emotion and architectural forms.</p>
      </div>
    </div>
  </div>

  <!-- Gallery Section -->
  <div class="container">
    <div class="gallery-intro">
      <h2>Featured Collection</h2>
      <p>Each piece demonstrates the versatility of charcoal, from bold gestural marks to delicate tonal gradations, showcasing the medium's incredible expressive range.</p>
    </div>

    <div class="gallery-grid">
      <div class="gallery-item large">
        <div class="artwork">
          <img src="https://images.unsplash.com/photo-1541961017774-22349e4a1262?w=800&h=600&fit=crop" alt="Portrait Charcoal Study">
          <div class="artwork-overlay">
            <h3>Soulful Gaze</h3>
            <p>Expressive portrait capturing human emotion through dramatic contrast</p>
            <span class="artwork-details">24" × 18" • Charcoal on Paper • 2023</span>
          </div>
        </div>
      </div>

      <div class="gallery-item">
        <div class="artwork">
          <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=400&h=300&fit=crop" alt="Architectural Charcoal">
          <div class="artwork-overlay">
            <h3>Urban Shadows</h3>
            <p>Architectural study exploring light and shadow in urban spaces</p>
            <span class="artwork-details">16" × 12" • 2023</span>
          </div>
        </div>
      </div>

      <div class="gallery-item">
        <div class="artwork">
          <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=300&fit=crop" alt="Abstract Charcoal">
          <div class="artwork-overlay">
            <h3>Emotional Landscape</h3>
            <p>Abstract expression of inner turmoil and peace</p>
            <span class="artwork-details">20" × 16" • 2023</span>
          </div>
        </div>
      </div>

      <div class="gallery-item">
        <div class="artwork">
          <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400&h=300&fit=crop" alt="Figure Drawing">
          <div class="artwork-overlay">
            <h3>Human Form Study</h3>
            <p>Classical approach to figure drawing with modern interpretation</p>
            <span class="artwork-details">18" × 14" • 2023</span>
          </div>
        </div>
      </div>

      <div class="gallery-item wide">
        <div class="artwork">
          <img src="https://images.unsplash.com/photo-1481277542470-605612bd2d61?w=800&h=400&fit=crop" alt="Landscape Charcoal">
          <div class="artwork-overlay">
            <h3>Misty Mountains</h3>
            <p>Atmospheric landscape capturing the essence of solitude</p>
            <span class="artwork-details">36" × 18" • Charcoal on Paper • 2023</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Techniques Section -->
    <div class="techniques-section">
      <h2>Charcoal Techniques</h2>
      <div class="techniques-grid">
        <div class="technique-card">
          <h3>Blending & Smudging</h3>
          <p>Creating smooth tonal transitions and atmospheric effects through careful blending techniques.</p>
        </div>
        
        <div class="technique-card">
          <h3>Cross-Hatching</h3>
          <p>Building texture and depth through layered mark-making and directional strokes.</p>
        </div>
        
        <div class="technique-card">
          <h3>Erasive Drawing</h3>
          <p>Using erasers as drawing tools to create highlights and refine details in charcoal work.</p>
        </div>
        
        <div class="technique-card">
          <h3>Gestural Mark-Making</h3>
          <p>Expressive, energetic strokes that capture movement and emotion in the subject.</p>
        </div>
      </div>
    </div>

    <!-- Tools & Materials -->
    <div class="tools-section">
      <h2>Tools & Materials</h2>
      <div class="tools-grid">
        <div class="tool-category">
          <h3>Charcoal Types</h3>
          <ul>
            <li>Vine Charcoal - Soft, blendable</li>
            <li>Compressed Charcoal - Rich, dark tones</li>
            <li>Charcoal Pencils - Precise details</li>
            <li>White Charcoal - Highlights</li>
          </ul>
        </div>
        
        <div class="tool-category">
          <h3>Paper & Surfaces</h3>
          <ul>
            <li>Heavyweight drawing paper</li>
            <li>Toned paper for mid-values</li>
            <li>Canvas for mixed media</li>
            <li>Illustration board</li>
          </ul>
        </div>
        
        <div class="tool-category">
          <h3>Blending Tools</h3>
          <ul>
            <li>Tortillons and stumps</li>
            <li>Soft brushes</li>
            <li>Chamois leather</li>
            <li>Tissue paper</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Commission Information -->
    <div class="commission-section">
      <h2>Commission a Charcoal Piece</h2>
      <p>Transform your vision into a timeless charcoal artwork, perfect for personal collections or meaningful gifts.</p>
      
      <div class="commission-options">
        <div class="option-card">
          <h3>Portrait Commission</h3>
          <p>Detailed charcoal portrait capturing personality and emotion</p>
          <span class="price">Starting at $200</span>
        </div>
        
        <div class="option-card">
          <h3>Pet Portrait</h3>
          <p>Beloved pets rendered in expressive charcoal detail</p>
          <span class="price">Starting at $180</span>
        </div>
        
        <div class="option-card">
          <h3>Architectural Drawing</h3>
          <p>Homes, buildings, or favorite places in dramatic charcoal</p>
          <span class="price">Starting at $250</span>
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
