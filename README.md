# KopiKirLah Agroindustri — Laravel + Scala.js (Pemrograman Fungsional)

Aplikasi web pemesanan & manajemen kopi agroindustri berbasis **Laravel** yang terintegrasi secara nyata dengan **Scala.js (Scala 3.3.4)** untuk komputasi sisi klien menggunakan paradigma **Pemrograman Fungsional (FP)**.

---

## Prasyarat & Instalasi

1. **PHP 8.2+ & Composer** (tersedia di Laragon)
2. **Java (JDK 11+)** — pastikan `java -version` berjalan.
3. **sbt (Scala Build Tool)** — install via `winget`:
   ```powershell
   winget install --id sbt.sbt -e
   ```
4. **Node.js 18+ & npm** (tersedia di Laragon: `D:\laragon\bin\nodejs\node-v18`).

---

## Cara Build Scala.js & Menjalankan Project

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

---

## Daftar Konsep Pemrograman Fungsional (FP) & Lokasi File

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

---

## Halaman Blade yang Terintegrasi dengan Scala.js

1. **Katalog Produk** ([catalog/index.blade.php](resources/views/catalog/index.blade.php)) — Data produk dikirim via `@json($allCatalogPayload)`, lalu difilter dan diurutkan secara instan oleh `filterCatalogJson`.
2. **Keranjang & Checkout** ([cart/index.blade.php](resources/views/cart/index.blade.php)) — Data keranjang, kupon, dan tarif ongkir dikirim via `@json($cartScalaPayload)`, lalu dihitung real-time (subtotal, validasi kupon, ongkir, PPN 11%, grand total) oleh `calculateCartJson`.
3. **Lacak Batch & Simulator Cupping** ([traceability/index.blade.php](resources/views/traceability/index.blade.php)) — Skor 6 atribut cupping batch dimuat ke simulator interaktif dan dievaluasi secara real-time oleh `evaluateCuppingJson`.
