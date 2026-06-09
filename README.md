<p align="center"><img src="rdf.png" width="400" alt="Reve de Foot Logo"></a></p>
<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About REVE DE FOOT

What is Reve de Foot ? Reve de Foot is a social media who help people follow the League of Champions and players they love in this competitions. It's a luxury sports social network for UEFA Champions League fans, built with Laravel 12 and Tailwind CSS.
Let's go to show you the functionality

## Use Cases (Lesson Plan)
- Post or edit a message with an optional title and content
- Search for teams by name, country, or code (full-text search)
- Follow players and teams (flexible system)
- Customized feed (only people you follow)
  
## Features 
- Authentication — Laravel Breeze (login, registration, password reset, email verification)
- Full-text search — Laravel Scout (database driver)
- Daily CSV reporting — Job queue + task scheduling + file storage
- Admin panel — Dashboard, stats, moderation, user/post deletion

## Features bonus
- Sport & Luxury Design
- Clickable logo → return to home page from any page
- ESPN API (100% free, no API key, no quotas) to sync all 36 UCL clubs, their full rosters (~1,200 players), and the season’s 180+ matches ( We add the 2024-2025 season and the 2025-2026 season)
- Automatic alerts on suspicious posts (3 reports → automatically flagged) 

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

##  Demo accounts (password : `password`)

| Email | Role |
|---|---|
| `admin@reve-de-foot.test` | **Admin** (access to the dashboard `/admin`) |
| `alice@reve-de-foot.test` | Member |
| `bob@reve-de-foot.test` | Member |
| `charlie@reve-de-foot.test` | Member |


## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
