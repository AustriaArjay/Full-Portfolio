# Portfolio Website Wireframe - Arjay Austria

## Overview
Comprehensive wireframe for a professional portfolio website showcasing front-end development, web design, and creative artwork projects.

## Site Architecture

### 1. Global Structure
- **Header** (includes/header.php)
  - Logo: "AA" + "Arjay Austria" 
  - Responsive navigation (Bootstrap collapse)
  - Navigation items: Home, About, Skills, Projects, Contact
  - Mobile hamburger menu

- **Footer** (includes/footer.php)
  - Copyright information
  - Simple centered layout

### 2. Page Hierarchy
```
Portfolio Website
├── Home (index.php) - Single page with all sections
├── About (about.php) - Detailed about page
├── Skills (skills.php) - Skills showcase
├── Projects (projects.php) - Main projects gallery
│   ├── Prefect Management System (prefect_management_system.php)
│   ├── School Network Architecture (school_network_architecture.php)
│   ├── Responsive Portfolio (responsive_porfolio.php)
│   ├── Java Projects (java.php)
│   ├── Photography (photography.php)
│   ├── Acrylic Painting (acrylic_painting.php)
│   ├── Charcoal Painting (charcoal_painting.php)
│   └── Chess (chess.php)
├── Contact (contact.php) - Contact form
├── Message Processing (message.php)
├── Confirmation (confirmation.php)
└── Error Handling (error_message.php)
```

## Detailed Page Wireframes

### Home Page (index.php)
**Layout**: Single page with smooth scroll sections

**Hero Section**:
- Full-width container with grid layout
- Left column: Introduction text with eyebrow, name, tagline
- Right column: Profile image placeholder
- CTA buttons: "View Projects" and "Contact Me"

**About Section**:
- Centered narrow container
- Brief professional description
- Key information list (Location, Roles, Availability)
- Skills chips display

**Skills Section**:
- Alternate background color
- Skills displayed as chip badges
- HTML, CSS, JavaScript, Responsive Design, UI Components, Accessibility
- Frameworks: Laravel, Bootstrap, CodeIgniter, Vue.js
- Tools: Figma, Graphic Design

**Projects Section**:
- Two main categories: Technical Projects and Creative Fields
- **Technical Projects Grid** (3 columns):
  - Prefect Management System
  - School Network Architecture (Clinic Management)
  - Responsive Portfolio Template
- **Creative Fields Grid** (3 columns):
  - Charcoal Paintings
  - Acrylic Paintings
  - Photography
- Each project card includes:
  - Image placeholder
  - Title
  - Description
  - Action buttons (Live/View More + Code)

**Contact Section**:
- Alternate background color
- Contact form with CSRF protection
- Name, Email, Message fields
- Social media links (Email, LinkedIn, Instagram)

### About Page (about.php)
**Layout**: Two-column grid layout

**Left Column**:
- Large profile image
- Gallery of work samples (3 images)
- Visual portfolio showcase

**Right Column**:
- Detailed about text
- Professional summary
- Key information list
- Skills chips
- Connect button

### Projects Page (projects.php)
**Layout**: Categorized project grids

**Technical Projects Section**:
- Grid of 3 project cards
- Each card with image placeholder, title, description, action buttons
- Projects: Prefect Management, Clinic Management, Portfolio Template

**Creative Fields Section**:
- Grid of 3 creative works
- Charcoal Paintings, Acrylic Paintings, Photography
- Each with description and action buttons

### Individual Project Pages
**Common Structure**:
- Project hero section with large image
- Project details and description
- Technology stack
- Features list
- Live demo and code links
- Image gallery/screenshots

### Contact Page (contact.php)
**Expected Structure**:
- Contact form similar to home page
- Additional contact information
- Social media links
- Location details

## Design System

### Color Scheme
- Primary: Bootstrap default colors
- Accent colors for highlights
- Dark footer background
- Alternate section backgrounds

### Typography
- Bootstrap default typography
- Clear hierarchy (h1, h2, h3, p.lead, etc.)
- Responsive text sizing

### Components
- **Cards**: Project cards with consistent styling
- **Buttons**: Primary and ghost variants
- **Chips**: Skill badges
- **Forms**: Clean, accessible form styling
- **Navigation**: Bootstrap responsive nav

### Responsive Behavior
- Mobile-first design
- Grid systems (Bootstrap grid)
- Collapsible navigation
- Responsive images
- Touch-friendly interactions

## User Flow
1. **Landing**: Hero section with clear CTAs
2. **Navigation**: Smooth scroll to sections or separate pages
3. **Projects**: Browse technical and creative works
4. **Contact**: Easy access to contact form
5. **Details**: Individual project pages for deeper exploration

## Technical Features
- PHP session management with CSRF protection
- Bootstrap 5.3.3 framework
- Custom CSS organization (style.css, pages.css, ass.css)
- JavaScript for interactions (script.js)
- Responsive design patterns
- Accessibility features (skip links, ARIA labels)

## Content Strategy
- Professional introduction and branding
- Clear project categorization
- Visual storytelling through images
- Contact and social media integration
- Consistent messaging across pages

## Future Enhancements
- Project filtering system
- Image optimization and lazy loading
- Blog/Articles section
- Testimonials section
- Analytics integration
- Dark/light theme toggle
