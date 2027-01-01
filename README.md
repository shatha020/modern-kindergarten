# Modern Kindergarten | روضة الأطفال الحديثة

**An individual academic web development project · 2024**

Modern Kindergarten is an educational website prototype designed to introduce a kindergarten for children aged three to six, communicate its values and services, and help parents explore its learning environment and activity offerings.

## Project overview

The concept combines early education, play-based learning, a safe environment, healthy nutrition, and family-oriented information. The academic study also proposed Islamic education and Qur'an memorization, supervised transportation, and accessible tuition as part of the kindergarten concept.

This is an academic website prototype, not a live kindergarten website or a real registration service.

## Features

- Colorful landing page with animated decorative elements and responsive navigation.
- About section with vision, mission, and values.
- Overview of kindergarten services, including learning, activities, teaching and care.
- Interactive activity cards with detailed modal views.
- Responsive gallery carousel and lightbox interaction.
- Child and guardian registration interface.
- Login and password-reset interface prototypes.
- Contact interface prototype.

## Technologies

| Technology | Use |
| --- | --- |
| PHP | Modular page templates and shared includes |
| HTML5 | Page structure |
| CSS3 | Visual design, layout, responsive styles and animations |
| JavaScript | Navigation, modal interactions, animations and gallery behavior |
| Bootstrap 5.3.2 | Layout, components and responsive interfaces |
| jQuery & Owl Carousel 2.3.4 | Gallery carousel |
| Bootstrap Icons & Font Awesome | UI icons |

Registration, login, password reset and contact are interface prototypes. The project does not include authentication, a database connection or form processing. Do not enter real personal information.

## My role

I designed and developed this project individually as an academic web development project in 2024. My work included the website structure, visual design, responsive user interface, page templates, and interactive front-end components.

## Project structure

```text
modern-kindergarten/
  index.php           Main page
  header.php          Shared navigation and page header
  footer.php          Contact interface and footer
  section-head.php    Shared section include
  sec-hero.php        Hero and services
  sec-about.php       About, vision, mission and values
  sec-activites.php   Interactive activity cards
  sec-gallary.php     Gallery carousel and lightbox
  login.php           Login and reset-password prototype
  register.php        Child registration prototype
  images/             Project logo and gallery/background images
```

## Run locally

A PHP runtime and internet access for the CDN-hosted UI libraries are required.

```bash
php -S localhost:8000
```

Open `http://localhost:8000/index.php`. Full PHP runtime execution has not been verified.

## Future development

A future production version would require a secure parent portal, authentication, protected data storage, form handling, multilingual support, and accessible event and feedback features.
