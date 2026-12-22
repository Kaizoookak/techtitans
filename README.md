# Tech Titans: Student Developer Portfolio

> **Ideas into digital solutions.**
> A custom WordPress portfolio built by four Information Technology students to introduce our team, our skills, and the systems we are building.

## 🌐 Live Website

**https://lightsteelblue-swallow-499255.hostingersite.com/**

This is the deployed version of the portfolio, hosted on Hostinger and updated automatically from the `main` branch of this repository.

---

## 📌 Project Overview

Tech Titans is a group portfolio website created by four Bachelor of Science in Information Technology (BSIT) students of **Opol Community College**. Instead of using a ready-made template, we designed and coded our own WordPress theme, **MyCustomPortfolio**, so that every section reflects how our team works and what we have learned.

The website brings together:

- who we are and what each member contributes,
- the skills and technologies we practice,
- the projects we are developing, and
- a working contact form for anyone who wants to reach us.

**Course / Subject:** _IT Elective 5 : Cloud Computing_
**Academic Year:** _SY: 2026 - 2027_

---

## 🎯 Project Objectives

1. Build a clean, readable, and professional portfolio that introduces our team to visitors.
2. Present each member's role, skills, and contact details in an organized way.
3. Showcase our featured projects and smaller coursework activities, with clear status labels and photo galleries.
4. Practice custom WordPress theme development with PHP, HTML, CSS, and JavaScript.
5. Design an interface that is responsive, accessible, and comfortable to use on any screen size.
6. Use Git and GitHub for version control, and deploy the site automatically through Hostinger.

---

## ✨ Key Features

| Feature | What it does |
|---|---|
| **Animated hero** | A floating network of dots drifts behind the team photo. It pauses when off-screen and stops completely for visitors who prefer reduced motion. |
| **Scroll animations** | Section titles, cards, and forms fade or slide in as they come into view. |
| **Light and Dark mode** | A toggle in the header switches themes. The choice is remembered in the browser, and the default is the light look. |
| **Section backgrounds** | Each section has its own soft animated background in the same style as the hero (network, floating shapes, circuit lines, grid with spotlight, rising light, ambient ripples). Only sections on screen are drawn, and reduced-motion visitors get a still picture. |
| **Team cards** | Hover (or tap) a card to flip it. The back shows a short intro and opens a full profile window. Skills for each member sit in individual panels, and on phones they become a swipeable row with arrows and dots. |
| **Group Skills ticker** | A continuous, scrolling strip of the technologies the whole team uses. |
| **Interactive projects** | Short project cards open a pop-up window with a photo gallery (arrows, thumbnails, swipe) and details: purpose, features, tools, contributions, and outcome. Closes with the X button, a click outside, or Escape. |
| **Hands-on activities** | A slim strip for smaller Arduino and IoT exercises from our coursework, opened in the same pop-up. |
| **How Ideas Become Solutions** | A six-stage process timeline with a glowing path that draws itself as you scroll. Each stage can be opened for more detail. |
| **Our Services** | Six compact cards that show what we can help with, with extra details on hover or tap. |
| **Working contact form** | Messages are sent to the team's inbox. The form is protected with a security nonce, a hidden spam trap (honeypot), and input sanitizing. |
| **Smart header** | A sticky header that shrinks on scroll, highlights the section being viewed, and shows a scroll-progress line. |
| **Mobile-friendly menu** | A hamburger menu that opens with a slide animation and closes with the Escape key or when a link is chosen. |
| **Back-to-top button** | Appears after scrolling down the page. |
| **Accessibility** | Skip link, labelled controls, keyboard focus styles, a focus-trapped project pop-up, and reduced-motion support. |

---

## 🛠️ Technologies Used

| Technology | How we use it |
|---|---|
| **WordPress** | Content management system running the website |
| **PHP** | Theme templates, contact form handling, and custom project post type |
| **HTML5** | Page structure and semantic content |
| **CSS3** | Layout, theme colors, responsive design, and animations |
| **JavaScript (vanilla)** | Menu, scroll effects, animated section backgrounds, theme toggle, flip cards, skills panels, and the project pop-up |
| **Font Awesome** | Icons across the interface |
| **Google Fonts (Poppins)** | Typography |
| **Git and GitHub** | Version control and team collaboration |
| **Local (LocalWP)** | Local WordPress development environment |
| **Hostinger** | Web hosting with Git auto-deployment |

---

## 🎨 Design Identity

The site keeps one consistent visual identity from top to bottom:

- **Navy** (`#07172f`) for the header, footer, and contact panel
- **Electric blue** (`#1680ff` and `#0866df`) for accents, buttons, and highlights
- **Soft blue-white** (`#f5f8ff`) for page backgrounds in Light mode
- **Deep navy** (`#0f2038` cards on a darker page) in Dark mode
- **Poppins** as the main typeface

---

## 📂 Project Structure

The repository root is the WordPress `themes` directory. The theme itself lives inside `MyCustomPortfolio/`.

```
techtitans/                      (repository root = wp-content/themes)
├── README.md
├── index.php                    (blank file that prevents directory listing)
└── MyCustomPortfolio/           (the custom theme)
    ├── style.css                (theme header and base styles)
    ├── functions.php            (theme setup, asset loading, contact form handler)
    ├── header.php               (site header and navigation)
    ├── footer.php               (site footer)
    ├── index.php                (homepage: hero, about, team, skills, projects, process, services, contact)
    ├── archive-project.php      (projects archive template)
    ├── single-project.php       (single project article template)
    ├── css/
    │   └── modern.css           (redesign layer: readability, animations, polish)
    ├── includes/
    │   └── project-functions.php (custom "Project" post type and its fields)
    ├── js/
    │   ├── main.js              (mobile menu, active navigation, card reveal)
    │   ├── background.js        (animated backgrounds for the hero and every section)
    │   ├── animations.js        (scroll reveals, section background control)
    │   ├── team-flip.js         (flip team cards and the full profile window)
    │   ├── header-effects.js    (header shrink, progress line, back-to-top, form state)
    │   └── project-articles.js  (table of contents and image preview for project articles)
    └── assets/
        └── images/              (team photos, group photos, project previews)
            └── projects/        (gallery photos for TEMU, PechayGuard, the portfolio, and Arduino activities)
```

---

## ⚙️ File Descriptions

### PHP templates

| File | Purpose |
|---|---|
| `functions.php` | Turns on theme features, loads the stylesheets and scripts, handles the contact form submission, and loads the project post type. |
| `header.php` | Outputs the opening HTML, skip link, logo, and navigation menu. |
| `footer.php` | Outputs the footer and closes the page. |
| `index.php` | Builds the whole homepage. Team, skills, projects, process stages, and services are stored in PHP arrays, so details only need to be edited in one place. |
| `archive-project.php` / `single-project.php` | Templates prepared for individual project case studies. These are not linked from the homepage yet. |
| `includes/project-functions.php` | Registers the Project content type and its details (status, category, technologies, external link). |

### Styles

| File | Purpose |
|---|---|
| `style.css` | Theme information and the base design of every section. |
| `css/modern.css` | Loaded after `style.css`. Holds the redesign: readability, animations, Dark mode, flip cards, skills panels, process, services, and the project pop-up, without changing the original file. |

### JavaScript

| File | Purpose |
|---|---|
| `js/main.js` | Hamburger menu behavior, highlighting the current section in the navigation, and fade-in for cards. |
| `js/background.js` | Draws the soft animated backgrounds behind the hero and each section using one shared canvas loop. Only visible sections are drawn. |
| `js/team-flip.js` | Flips the team cards (hover on desktop, tap on touch screens) and opens the full profile window. |
| `js/animations.js` | Reveals sections as they scroll into view and pauses off-screen background animations. |
| `js/header-effects.js` | Shrinks the header on scroll, draws the scroll-progress line, shows the back-to-top button, and prevents double submission of the contact form. |
| `js/project-articles.js` | Reading progress, automatic table of contents, and image preview for project articles. |

### Images

| Folder | Contents |
|---|---|
| `assets/images/` | Individual member photos, group photos, the TEMU login preview, and the PechayGuard system illustration. |
| `assets/images/projects/` | Gallery photos shown in the project pop-up: TEMU, PechayGuard, the portfolio website, and the Arduino activities. |

---

## 🚀 Featured Projects

| Project | Status | Description |
|---|---|---|
| **TEMU: Traffic Enforcement and Management Unit** | In Development | Our BSIT capstone project: a web-based system for the Traffic Enforcement and Management Unit of El Salvador City. |
| **PechayGuard: IoT-Based Automatic Pest Monitoring and Spraying System for Pechay using ESP32** | Defended Prototype | An ESP32-based IoT project. A PIR sensor detects motion, an LCD shows the status, an LED and buzzer raise an alert, and a relay-controlled 12V pump sprays for a set duration. |
| **Tech Titans Portfolio Website** | Team Portfolio | This repository: our custom WordPress portfolio, managed with GitHub. |
| **Hands-On Arduino and IoT Activities** | Practice Labs | Smaller coursework exercises (relay and pump control, multi-LED control, LCD status display, LDR light sensor) that taught the basics behind our bigger projects. |

Each project opens a pop-up with a photo gallery and full details. All project text lives in the `$projects` list near the top of the Projects section in `index.php`.

---

## 👥 Team Members

We are four BSIT students who each take a distinct role in the project.

| Member | Role | Contribution |
|---|---|---|
| **Jessa Mae Villanueva** | Project Manager | Leads the team, coordinates tasks, and guides the project toward its goals. |
| **Luis Karl Consolacion** | Programmer | Develops and maintains the website and brings the team's ideas to life. |
| **Johnpaul Balasabas** | Analyst | Studies project needs, organizes information, and helps define system requirements. |
| **Juliane Detchos** | Technical Writer | Prepares project documentation and communicates technical information. |

**Team email:** occ.techtitans@gmail.com
**Institution:** Opol Community College, Bachelor of Science in Information Technology

---

## 🔄 Development Workflow

```
Local (LocalWP)  →  Git commit  →  GitHub (main branch)  →  Hostinger auto-deployment  →  Live website
```

1. We build and test changes on a local WordPress site (`techtitans.local`).
2. Changes are committed with Git, working on a branch when we are making larger updates.
3. Updates are pushed to the `main` branch of this repository.
4. Hostinger detects the push and deploys the latest files to the live site.
5. We review the live site after every deployment.

---

## 💻 Run It Locally

1. Install [Local](https://localwp.com/) and create a new WordPress site.
2. Copy the `MyCustomPortfolio` folder into `app/public/wp-content/themes/` of that site.
3. In WordPress Admin, go to **Appearance → Themes** and activate **MyCustomPortfolio**.
4. Open the local site in your browser to view the portfolio.

---

## 📈 Development Progress

- [x] Set up the local WordPress development environment
- [x] Build the custom WordPress theme (header, footer, homepage)
- [x] Create the Team, About, Skills, Projects, and Contact sections
- [x] Build a working contact form with spam protection
- [x] Add the custom Project post type and article templates
- [x] Create the GitHub repository and push the theme
- [x] Deploy the website to Hostinger through Git auto-deployment
- [x] Audit the existing code and back up the theme before redesigning
- [x] Redesign phase: improved text size, contrast, and readability
- [x] Redesign phase: animated hero background and scroll animations
- [x] Redesign phase: animated section backgrounds, smart header, and back-to-top button
- [x] Correct member information and final project list
- [x] Light and Dark mode with a saved preference
- [x] Hover-to-flip team cards with a full profile window
- [x] Skills redesign: individual panels, Group Skills ticker, and swipeable row on phones
- [x] Add the How Ideas Become Solutions process section
- [x] Add the Our Services section
- [x] Interactive Projects: short cards, photo gallery pop-up, and Arduino activities
- [x] Team profile pop-ups now include an Educational Background section.
- [ ] Final testing on real phones, tablets, and different browsers
- [ ] Review and confirm each member's skill percentages
- [ ] Publish project case studies when each project is ready
- [ ] Connect a custom domain name

> Skill percentages shown on the website are initial estimates and will be reviewed and confirmed by each team member.

---

## 🎓 Academic Information

| | |
|---|---|
| **Program** | Bachelor of Science in Information Technology (BSIT) |
| **Institution** | Opol Community College |
| **Subject** | _IT Elective 5 : Cloud Computing_ |
| **Project** | Custom WordPress Student Portfolio |
| **Developed by** | The Tech Titans team |

---

## 🔗 Repository

**GitHub:** https://github.com/Kaizoookak/techtitans

&copy; Tech Titans | Information Technology Students
