<<<<<<< HEAD
# KopiKirLah — Laravel + Scala.js (Pemrograman Fungsional)
=======
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>
>>>>>>> 8f0b1e8 (Update maneh)

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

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

---

## KopiKirLah — Implementasi Pemrograman Fungsional (Scala.js)

Aplikasi **KopiKirLah Agroindustri** terintegrasi secara nyata dengan **Scala.js (Scala 3.3.4)** untuk komputasi sisi klien menggunakan paradigma **Pemrograman Fungsional (FP)**.

### Prasyarat & Instalasi

1. **PHP 8.2+ & Composer** (tersedia di Laragon)
2. **Java (JDK 11+)** — pastikan `java -version` berjalan.
3. **sbt (Scala Build Tool)** — install via `winget`:
   ```powershell
   winget install --id sbt.sbt -e
   ```
4. **Node.js 18+ & npm** (tersedia di Laragon: `D:\laragon\bin\nodejs\node-v18`).

### Cara Build Scala.js & Menjalankan Project

> Seluruh cache `sbt`, `Coursier`, dan `Ivy2` pada script helper [scalajs/sbt-d.ps1](scalajs/sbt-d.ps1) diarahkan ke `D:\.sbt-cache` agar drive `C:` tetap lega.

1. **Install dependensi PHP & Node (jika belum):**
   ```powershell
   composer install
   npm install
   ```
2. **Migrasi & Seed Database:**
   ```powershell
   php artisan migrate --force
   php artisan db:seed --force
   ```
3. **Build Scala.js:**
   - Mode development (`fastLinkJS` ke `resources/js/scala/`):
     ```powershell
     npm run build:scala
     ```
   - Mode production (`fullLinkJS` + `vite build` ke `public/build/`):
     ```powershell
     npm run build
     ```
4. **Menjalankan Server Development:**
   - Terminal 1 (Laravel):
     ```powershell
     php artisan serve
     ```
   - Terminal 2 (Vite + Scala.js):
     ```powershell
     npm run dev
     ```

### Daftar Konsep Pemrograman Fungsional (FP) & Lokasi File

| Konsep FP | Penerapan Nyata | Lokasi File |
|---|---|---|
| **Immutability (`case class`, `enum`, `val`)** | Seluruh model domain (`CatalogProduct`, `CatalogFilter`, `CartItem`, `CouponRule`, `CartSummary`, `CuppingScores`, `CoffeeGrade`) bersifat immutable tanpa `var`. | [Models.scala](scalajs/src/main/scala/kopikirlah/domain/Models.scala) |
| **Pure Functions** | Semua kalkulasi harga, diskon, ongkir, PPN, filter/sort katalog, dan skor cupping tidak memiliki side effect dan tidak menyentuh DOM. | [CatalogEngine.scala](scalajs/src/main/scala/kopikirlah/domain/CatalogEngine.scala), [CartCalculator.scala](scalajs/src/main/scala/kopikirlah/domain/CartCalculator.scala), [CuppingEvaluator.scala](scalajs/src/main/scala/kopikirlah/domain/CuppingEvaluator.scala) |
| **Higher-Order Functions (`map`, `filter`, `foldLeft`, `find`, `sortBy`)** | Kombinasi predikat filter dengan `foldLeft`, penyaringan dengan `filter`, pengurutan dengan `sortBy`, dan agregasi skor cupping dengan `foldLeft`. | [CatalogEngine.scala](scalajs/src/main/scala/kopikirlah/domain/CatalogEngine.scala), [CuppingEvaluator.scala](scalajs/src/main/scala/kopikirlah/domain/CuppingEvaluator.scala) |
| **Function Composition (`andThen`, `for`-comprehension)** | Pipeline `filterStep andThen sortStep` di katalog, serta komposisi validasi `Either` berantai pada 6 atribut cupping. | [CatalogEngine.scala](scalajs/src/main/scala/kopikirlah/domain/CatalogEngine.scala), [CuppingEvaluator.scala](scalajs/src/main/scala/kopikirlah/domain/CuppingEvaluator.scala) |
| **Pattern Matching** | Penentuan `SortOption`, tipe kupon (`Percentage` / `Flat`), hasil `Either`, dan klasifikasi grade SCAA (`Specialty`, `Premium`, `Komersial`) dengan guard. | [Models.scala](scalajs/src/main/scala/kopikirlah/domain/Models.scala), [CartCalculator.scala](scalajs/src/main/scala/kopikirlah/domain/CartCalculator.scala), [CuppingEvaluator.scala](scalajs/src/main/scala/kopikirlah/domain/CuppingEvaluator.scala) |
| **`Option` & `Either` Error Handling** | Pencarian kupon dengan `Option`, validasi minimum belanja & rentang skor `0.0–10.0` dengan `Either[String, ...]`. | [CartCalculator.scala](scalajs/src/main/scala/kopikirlah/domain/CartCalculator.scala), [CuppingEvaluator.scala](scalajs/src/main/scala/kopikirlah/domain/CuppingEvaluator.scala) |
| **Tail Recursion (`@tailrec`)** | Fungsi rekursif `accumulateTotals` untuk menghitung subtotal dan total berat gram item keranjang tanpa loop imperatif. | [CartCalculator.scala](scalajs/src/main/scala/kopikirlah/domain/CartCalculator.scala) |
| **JS Interop (`@JSExportTopLevel`) & ESModule** | Mengekspor `filterCatalogJson`, `calculateCartJson`, dan `evaluateCuppingJson` sebagai ESModule untuk di-import oleh Vite. | [Exports.scala](scalajs/src/main/scala/kopikirlah/Exports.scala), [app.js](resources/js/app.js) |

### Halaman Blade yang Terintegrasi dengan Scala.js

1. **Katalog Produk** ([catalog/index.blade.php](resources/views/catalog/index.blade.php)) — Data produk dikirim via `@json($allCatalogPayload)`, lalu difilter dan diurutkan secara instan oleh `filterCatalogJson`.
2. **Keranjang & Checkout** ([cart/index.blade.php](resources/views/cart/index.blade.php)) — Data keranjang, kupon, dan tarif ongkir dikirim via `@json($cartScalaPayload)`, lalu dihitung real-time (subtotal, validasi kupon, ongkir, PPN 11%, grand total) oleh `calculateCartJson`.
3. **Lacak Batch & Simulator Cupping** ([traceability/index.blade.php](resources/views/traceability/index.blade.php)) — Skor 6 atribut cupping batch dimuat ke simulator interaktif dan dievaluasi secara real-time oleh `evaluateCuppingJson`.
