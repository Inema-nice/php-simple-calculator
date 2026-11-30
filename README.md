# php-simple-calculator
A beginner-friendly PHP calculator built with custom CSS gradients, featuring two distinct UI themes.
# PHP Simple Calculator — UI/UX Iterations

A responsive, beginner-friendly calculator built with **PHP**, **HTML5**, and **custom CSS**. This repository showcases two distinct visual iterations of the same core PHP logic, demonstrating how color contrast, typography, and visual hierarchy improve user experience.

---

## Features
* **Core Arithmetic Operations:** Supports addition (`+`), subtraction (`−`), multiplication (`×`), and division (`÷`).
* **Input Validation & Safety:** Prevents division-by-zero errors and validates numeric inputs using server-side PHP.
* **State Persistence:** Retains user inputs across form submissions and includes a one-click **Reset** button.

---

## UI Showcase & Design Comparison

### Version 1: Bold Dark-Gradient Theme (`v1-dark-gradient`)
*Features a cohesive crimson-and-black linear gradient across the backdrop, input fields, and action buttons for a bold, high-energy dark aesthetic.*

![Version 1 Dark Gradient Calculator](screenshots/v1-dark-gradient.png)

---

### Version 2: High-Contrast Clean UI (`v2-clean-light`)
*Refines the user experience with neutral light-gray input fields for effortless readability, standardized math symbols (`×`, `÷`), a distinct slate Reset button, and a separated read-only answer banner.*

![Version 2 Clean Light Calculator](screenshots/v2-clean-light.png)

---

## Project Structure

```text
php-simple-calculator/
├── README.md
├── screenshots/
│   ├── v1-dark-gradient.png
│   └── v2-clean-light.png
├── v1-dark-gradient/
│   └── calculator.php
└── v2-clean-light/
    └── calculator.php
```

---

## How to Run Locally
1. Install a local PHP server environment such as **XAMPP**, **WAMP**, or **Laragon**.
2. Clone or download this repository into your server's root directory (e.g., `C:\xampp\htdocs\`).
3. Start **Apache** from your control panel.
4. Open your browser and visit `http://localhost/php-simple-calculator/v2-clean-light/calculator.php`.
