# 🚀 Sourav Gupta — Personal Portfolio Website

<div align="center">

![Portfolio Banner](https://img.shields.io/badge/Portfolio-Live-blueviolet?style=for-the-badge&logo=google-chrome&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

**A modern, fully responsive personal portfolio website** built with pure HTML, CSS & JavaScript — featuring glassmorphism design, smooth animations, and a dark purple theme.

[🌐 View Live](#) &nbsp;·&nbsp; [📬 Contact Me](mailto:souravrrr75@gmail.com) &nbsp;·&nbsp; [💼 LinkedIn](https://linkedin.com/in/souravgupta-18bb62251)

</div>

---

## 📸 Preview

> *Dark glassmorphism UI with animated hero, scroll-reveal sections, and interactive project grid.*

---

## ✨ Features

- **Glassmorphism design** — frosted glass cards with subtle purple border glow on hover
- **Animated hero section** — typing effect cycling through roles, floating particles, cursor glow
- **Scroll-reveal animations** — elements fade in with staggered delays as you scroll
- **Project showcase** — filterable grid (All / Web Dev / ML·AI / Full Stack / Python) with status badges (✓ Completed / 🚧 In Progress)
- **Skill proficiency bars** — animated gradient bars with shimmer, across 4 categories (Languages, Dev Tools, ML & AI, Business & Analytics)
- **Interactive experience timeline** — chronological work history with tech stack pills
- **Working contact form** — PHP SMTP mailer with live character counter, loading state, and success/error feedback
- **Dynamic date** — status pills and footer year auto-update every month/year without code changes
- **Fully responsive** — mobile nav toggle, adaptive grids, fluid typography with `clamp()`
- **Performance** — no frameworks, no build tools, zero dependencies except Font Awesome & Iconify icons

---

## 🗂️ Project Structure

```
portfolio/
│
├── index.html              # Landing page — hero, about, skills, experience, certifications
├── projects.html           # Projects showcase with filter tabs (12 projects)
├── contact.html            # Contact form + social links
│
├── css/
│   ├── style.css           # Global design system — variables, navbar, cards, buttons, animations
│   ├── index.css           # Landing page overrides
│   ├── projects.css        # Project grid, filter buttons, card styles
│   └── contact.css         # Contact form, social pills, grid layout
│
├── js/
│   ├── main.js             # Navbar scroll, typing effect, scroll-reveal, counters, particles, cursor glow
│   ├── projects.js         # Project filter logic
│   └── contact.js          # Form submission, validation, character counter
│
└── RESUME-SOURAV (9).pdf   # Downloadable CV
```

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Markup | HTML5 (semantic) |
| Styling | CSS3 — custom properties, flexbox, grid, `clamp()`, `backdrop-filter` |
| Scripting | Vanilla JavaScript (ES6+) — IntersectionObserver, requestAnimationFrame |
| Icons | Font Awesome 6.5 · Iconify 3.1 |
| Fonts | Google Fonts — Montserrat (headings) · Poppins (body) |
| Form backend | PHP `mail()` / SMTP |
| Hosting | Any static host (Netlify, Vercel, GitHub Pages, cPanel) |

---

## 📄 Pages

### `index.html` — Landing Page
| Section | Description |
|---------|-------------|
| **Hero** | Full-screen with typing animation, status pill (auto-updating month), particle system, quick-highlight chips |
| **About** | Bio, Deloitte badge, 4-stat grid (CGPA, Experience, Projects, Certs), soft skills |
| **Education** | B.Tech KIIT · 12th ISC · 10th ICSE |
| **Skills** | 4 animated proficiency-bar cards — Languages, Dev Tools, ML & AI, Business & Analytics |
| **Experience** | Timeline — DIY Solutions, Nirmala Enterprises, CodSoft, Bharat Intern |
| **Certifications** | IBM ML · Gen AI · Infosys · AICTE · IIM-A · CU Boulder |

### `projects.html` — Projects (12 total)
- **1 In Progress** — Stock Price Prediction (LSTM · yfinance)
- **11 Completed** — KIIT-GPT, DIY Solutions, VisionX CNN, Odisha Agro Predictor, FORMI.AI, Money Tracker, Tic-Tac-Toe AI, Netflix Clone, Registration Form, CodSoft Landing Page, Calculator

### `contact.html` — Contact
- Direct email, phone, location
- Social links — LinkedIn, GitHub, Instagram
- Contact form with subject dropdown and character counter
- Availability banner with dynamic date

---

## 🚀 Getting Started

### Run locally
```bash
git clone https://github.com/SouravGupta778/portfolio-website.git
cd portfolio-website
```
Open `index.html` in your browser — no build step needed.

### Deploy to GitHub Pages
```bash
# In your repo settings → Pages → Deploy from branch → main → / (root)
```

### Deploy to Netlify / Vercel
Just drag and drop the folder — zero config required.

### Enable the contact form
The form posts to `send_mail.php`. To activate it:
1. Host on a server that supports PHP (cPanel, shared hosting, etc.)
2. Update `action="send_mail.php"` in `contact.html`
3. Configure SMTP credentials inside `send_mail.php`

---

## 🎨 Design System

All design tokens live in `css/style.css` under `:root`:

```css
--bg:           #0a0a0f   /* Page background        */
--bg2:          #121218   /* Slightly lighter bg     */
--bg3:          #1a1a24   /* Card backgrounds        */
--purple:       #A855F7   /* Primary accent          */
--purple-light: #D8B4FE   /* Headings / highlights   */
--purple-dark:  #7C3AED   /* Buttons / gradients     */
--glass:        rgba(255,255,255,0.03)   /* Card fill   */
--glass-border: rgba(168,85,247,0.2)     /* Card border */
--text:         #ffffff
--text-muted:   #9CA3AF
```

To change the colour scheme, update just these variables — every component adapts automatically.

---

## 📱 Responsive Breakpoints

| Breakpoint | Behaviour |
|-----------|-----------|
| `> 768px` | Full desktop layout, horizontal nav |
| `≤ 768px` | Hamburger nav, single-column grids, stacked about section |
| `≤ 480px` | Fluid typography, compressed skill bars |

---

## 🔑 Key Customisations

| What | Where |
|------|-------|
| Typing roles in hero | `js/main.js` → `typeEffect(...)` array |
| Profile stats (CGPA, projects, certs) | `index.html` → `data-count` attributes |
| Resume file | Replace `RESUME-SOURAV(9).pdf` and update `href` in `index.html` + `contact.html` |
| Social links | `index.html` CTA section · `contact.html` social pills |
| Project cards | `projects.html` — each card has `data-category` for filtering |
| Skill proficiency levels | `index.html` skills section → `.skill-fill` inline `width` percentages |

---

## 📬 Contact

**Sourav Gupta**

[![Email](https://img.shields.io/badge/Email-souravrrr75@gmail.com-D14836?style=flat&logo=gmail&logoColor=white)](mailto:souravrrr75@gmail.com)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-souravgupta-0077B5?style=flat&logo=linkedin&logoColor=white)](https://linkedin.com/in/souravgupta-18bb62251)
[![GitHub](https://img.shields.io/badge/GitHub-SouravGupta778-181717?style=flat&logo=github&logoColor=white)](https://github.com/SouravGupta778)
[![Instagram](https://img.shields.io/badge/Instagram-sourav__gupta02-E4405F?style=flat&logo=instagram&logoColor=white)](https://www.instagram.com/sourav_gupta02/)

---

## 📜 License

This project is open source under the [MIT License](LICENSE).
Feel free to use it as a template — a credit or star ⭐ is always appreciated!

---

<div align="center">

**Crafted with 💜 by Sourav Gupta**

*B.Tech CSE Graduate · KIIT University · Incoming Analyst @ Deloitte USI*

</div>
