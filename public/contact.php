<?php include __DIR__ . '/../includes/header.php'; ?>

  <section class="section alt" id="contact">
    <div class="container narrow reveal">
      <h2>Contact</h2>
      <p>Want to collaborate or have a role in mind? Send a message and I’ll get back to you.</p>
     <?php
        session_start();
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
      ?>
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