<?php include __DIR__ . '/../includes/header.php'; ?>
<section class="section alt" id="confirmation">
  <div class="container narrow reveal text-center">
    <div class="checkmark">
      <svg viewBox="0 0 52 52">
        <circle cx="26" cy="26" r="25" fill="none" />
        <path fill="none" d="M14 27l7 7 16-16" />
      </svg>
    </div>
    <h2>Message Sent!</h2>
    <p>Thank you for reaching out. I’ll get back to you soon.</p>
    <a href="index.php#contact" class="btn">Back to Contact</a>
  </div>
</section>

<style>
.checkmark {
  width: 80px;
  height: 80px;
  margin: 20px auto;
}
.checkmark svg {
  width: 100%;
  height: 100%;
  stroke: #4caf50;
  stroke-width: 4;
  stroke-linecap: round;
  stroke-linejoin: round;
  fill: none;
  animation: scaleUp 0.5s ease forwards;
}
.checkmark circle {
  stroke-dasharray: 166;
  stroke-dashoffset: 166;
  animation: dash 0.6s ease-out forwards;
}
.checkmark path {
  stroke-dasharray: 48;
  stroke-dashoffset: 48;
  animation: dash-check 0.4s 0.7s ease-out forwards;
}
@keyframes dash {
  to { stroke-dashoffset: 0; }
}
@keyframes dash-check {
  to { stroke-dashoffset: 0; }
}
@keyframes scaleUp {
  0% { transform: scale(0.8); opacity: 0; }
  100% { transform: scale(1); opacity: 1; }
}
</style>
<?php include __DIR__ . '/../includes/footer.php'; ?>