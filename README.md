<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Music app

The music page is available at `/` and `/tracks`. Admins can add, edit, publish, and
remove tracks; signed-in users can manage playlists at `/playlists`. Track audio
and cover uploads use Laravel's `public` disk, so create the storage link during
setup:

```bash
php artisan migrate
php artisan storage:link
php artisan db:seed
npm run dev
```

Public uploads use the current site's `/storage` URL by default. Set
`FILESYSTEM_PUBLIC_URL` if the public disk is served from a different URL.

To grant admin access, use Tinker with the email address of an existing account:

```bash
php artisan tinker
```

```php
$user = \App\Models\User::where('email', 'you@example.com')->firstOrFail();
$user->forceFill(['is_admin' => true])->save();
```

Uploaded audio is limited to 50 MB and cover images to 5 MB. If PHP's
`upload_max_filesize` or `post_max_size` is lower, increase those values in the
active `php.ini`.

The artist example tracks can be added without rerunning the full seeder:

```bash
php artisan db:seed --class=ArtistTracksSeeder
```

These entries have no audio files; an admin can add audio they have permission
to use by editing a track.

Tracks without an uploaded image display a local placeholder.

Artist photo credits (the app uses these Wikimedia versions unchanged):

- [Drake in 2011](https://commons.wikimedia.org/wiki/File:Drake_in_2011.jpg),
  by thecomeupshow, cropped from the original, [CC BY 2.0](https://creativecommons.org/licenses/by/2.0/).
- [Skepta photo](https://commons.wikimedia.org/wiki/File:Skepta_photo.PNG),
  by Jm131131, [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/).
- [Giveon in 2025](https://commons.wikimedia.org/wiki/File:Giveon_in_2025.jpg),
  by WBLS, cropped from the original, [CC BY 3.0](https://creativecommons.org/licenses/by/3.0/).

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
