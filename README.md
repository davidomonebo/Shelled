<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

-   [Simple, fast routing engine](https://laravel.com/docs/routing).
-   [Powerful dependency injection container](https://laravel.com/docs/container).
-   Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
-   Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
-   Database agnostic [schema migrations](https://laravel.com/docs/migrations).
-   [Robust background job processing](https://laravel.com/docs/queues).
-   [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

-   **[Vehikl](https://vehikl.com)**
-   **[Tighten Co.](https://tighten.co)**
-   **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
-   **[64 Robots](https://64robots.com)**
-   **[Curotec](https://www.curotec.com/services/technologies/laravel)**
-   **[DevSquad](https://devsquad.com/hire-laravel-developers)**
-   **[Redberry](https://redberry.international/laravel-development)**
-   **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Deployment to cPanel

This project is configured for automated deployment to cPanel hosting using GitHub Actions via SSH.

### Setup Instructions

1. **Project Placement on Server:**

    - Place the Laravel project in `/home/USERNAME/laravel_project` (replace USERNAME with your cPanel username, e.g., `/home/megcczjz/laravel_project`)
    - The `public` folder contents will be synced to `/home/USERNAME/public_html`

2. **Update public/index.php:**

    - The `public/index.php` file has been modified to use the cPanel directory structure.
    - Paths now point to `../laravel_project/bootstrap`, `../laravel_project/vendor`, and `../laravel_project/storage`

3. **SSH Key Setup:**

    - Generate an SSH key pair on your local machine: `ssh-keygen -t rsa -b 4096 -C "deploy@yourdomain.com"`
    - Copy the private key (from `~/.ssh/id_rsa`) and add it to GitHub Secrets as `SSH_PRIVATE_KEY`
    - Add the public key (from `~/.ssh/id_rsa.pub`) to your cPanel account's SSH access authorized keys

4. **GitHub Secrets Configuration:**

    - Go to your GitHub repository > Settings > Secrets and variables > Actions
    - Add the following secrets:
        - `CPANEL_HOST`: Your cPanel server hostname (e.g., yourdomain.com or server hosting IP)
        - `CPANEL_USER`: Your cPanel username (e.g., megcczjz)
        - `SSH_PRIVATE_KEY`: The private SSH key content (paste the entire key)

5. **Trigger Deployments:**
    - Push changes to the `main` branch on GitHub
    - GitHub Actions will automatically trigger the deployment workflow
    - Monitor the deployment progress in the Actions tab

### Server Requirements

-   **PHP 8.1+** with required extensions (PDO, mbstring, etc.)
-   **Composer** for PHP dependency management
-   **Node.js and npm** for frontend asset compilation
-   **SSH access** enabled in cPanel
-   **Git** installed on the server
-   **rsync** for file synchronization

### Integration Placeholders

The `.env.example` file contains placeholders for future integrations:

-   **AWS S3 Storage**: Configure `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_BUCKET`, `AWS_DEFAULT_REGION`
-   **Email Service**: Set up SMTP configurations via `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, etc. (Supports Mailgun, SES, or any SMTP provider)
-   **GIG Logistics API**: Add `GIG_API_BASE_URL`, `GIG_EMAIL`, `GIG_PASSWORD` for API integration
