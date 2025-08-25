// Acrylic  And Charcoal Painting JS
function viewGallery() {
  alert('Full gallery would open here with:\n- High-resolution images\n- Zoom functionality\n- Detailed artwork information\n- Purchase options');
}

// Photography JS
function filterPhotos(category) {
  // Update active button
  document.querySelectorAll('.category-btn').forEach(btn => btn.classList.remove('active'));
  event.target.classList.add('active');
  
  // In a real implementation, this would filter the gallery
  console.log('Filtering photos by:', category);
}

function viewPortfolio() {
  alert('Full portfolio would open here with:\n- High-resolution images\n- Category filtering\n- Detailed photo information\n- Purchase options');
}

// Prefect Management System JS
function openDemo() {
  alert('Demo environment opening...\n\nThis would typically open in a new tab with:\n- Live database connection\n- Sample data\n- Full functionality\n\nFor now, this is a showcase page.');
}

// Reponsive Portfolio JS
function switchDevice(device) {
  // Remove active class from all buttons
  document.querySelectorAll('.device-btn').forEach(btn => btn.classList.remove('active'));
  
  // Add active class to clicked button
  event.target.classList.add('active');
  
  // In a real implementation, this would change the iframe size
  const iframe = document.querySelector('.browser-content iframe');
  if (device === 'mobile') {
    iframe.style.maxWidth = '375px';
  } else if (device === 'tablet') {
    iframe.style.maxWidth = '768px';
  } else {
    iframe.style.maxWidth = '100%';
  }
}

// School Network Architecture  JS
function simulateScan() {
  alert('QR Code Scanned!\n\nStudent: John Doe (ID: 12345)\nHealth Record: Access Granted\nAllergies: None\nLast Visit: 2024-01-15');
}

function viewNetworkMap() {
  alert('Network Map:\n\n- 3 Layer Architecture\n- Gigabit Ethernet Backbone\n- WiFi 6 Coverage\n- VLAN Security\n- Redundant Connections');
}