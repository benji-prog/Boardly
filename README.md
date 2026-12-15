<p align="center">
  <img src="frontend/src/assets/logo.png" alt="Boardly" width="320">
</p>

# Boardly

Webes projekt- és feladatkezelő alkalmazás Kanban-táblával.

**Vizsgaremek:** Szoftverfejlesztés és -tesztelés
**Készítették:** Berta Krisztián Attila, Theodos Benjamin
**Iskola:** Érdi SZC MOL Százhalombattai Széchenyi István Technikum és Gimnázium

## Funkciók

- **Alapok:** a teljes SQLite adatbázis a dokumentáció szerinti 11 táblával, REST API, menüsáv, kezdőlap és rendszerállapot-oldal, amely a kliens, a szerver és az adatbázis kapcsolatát mutatja
- **Felhasználói fiókok:** regisztráció, bejelentkezés, kijelentkezés, profil szerkesztése, jelszócsere, világos és sötét téma
- Magyar és angol nyelvű, reszponzív felület asztali gépre, táblagépre és telefonra

## Technológiák

| Réteg | Technológia |
| --- | --- |
| Kliens | Vue 3, Vue Router, Vite |
| Szerver | PHP 8.3, Laravel 13 (REST API) |
| Adatbázis | SQLite 3 |

A kliens és a szerver JSON formátumban, az `/api` kezdetű végpontokon kommunikál. Fejlesztés közben
a Vite fejlesztői szervere továbbítja az `/api` kéréseket a Laravelnek, így a kettő egy címen érhető el.

## Könyvtárszerkezet

```
boardly/
├── backend/    Laravel REST API és az adatbázis (database/boardly.sql)
├── frontend/   Vue webes kliens
└── docs/       Projektdokumentáció és adatbázis-diagramok
```

## Rendszerkövetelmények

- PHP 8.3 vagy újabb, a `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo` és `curl` bővítménnyel
- Composer 2
- Node.js 22 LTS (legalább 20.19) és npm

## Telepítés

### Szerver

```bash
cd backend
composer install
copy .env.example .env
php artisan key:generate
php artisan boardly:install --seed
```

A `boardly:install` parancs a `database/boardly.sql` fájlból hozza létre a `database/database.sqlite`
adatbázist. Az adatbázis pontosan a dokumentációban leírt 11 táblát tartalmazza; a munkamenetek és a
gyorsítótár fájlokban tárolódnak. A `--seed` kapcsoló bemutató adatokat is betölt.

### Kliens

```bash
cd frontend
npm install
```

## Futtatás

A szervert és a klienst két külön terminálban kell elindítani:

```bash
cd backend
php artisan serve
```

```bash
cd frontend
npm run dev
```

Az alkalmazás a `http://localhost:5173` címen érhető el. A kliens fejlesztői szervere az `/api`
kéréseket a `http://127.0.0.1:8000` címen futó szerverhez továbbítja; ettől eltérő cím a
`frontend/.env` fájl `BACKEND_URL` beállításával adható meg (minta: `frontend/.env.example`).

## Bemutató adatok

Belépési adatok:

| E-mail-cím | Jelszó | Szerepkör |
| --- | --- | --- |
| `demo@boardly.test` | `password` | felhasználó |
| `anna@boardly.test` | `password` | felhasználó |
| `bence@boardly.test` | `password` | felhasználó |
| `admin@boardly.test` | `password` | rendszeradminisztrátor |

A rendszeradminisztrátor a Rendszerállapot oldalon a táblák sorainak számát is látja.

## Tesztek

```bash
cd backend
php artisan test
```

A tesztek memóriában futó SQLite adatbázist használnak, amelyet ugyanaz a `database/boardly.sql` fájl
hoz létre; a fejlesztői adatbázis tartalmát nem módosítják.

## Dokumentáció

| Dokumentum | Fájl |
| --- | --- |
| Projektdokumentáció | [`docs/Boardly-Projektdokumentacio.pdf`](docs/Boardly-Projektdokumentacio.pdf), [`.docx`](docs/Boardly-Projektdokumentacio.docx) |
| Egyed-kapcsolat diagram | [`docs/Boardly-EK-diagram-Chen.png`](docs/Boardly-EK-diagram-Chen.png) |
| Relációs adatmodell | [`docs/Boardly-Relacios-adatmodell.png`](docs/Boardly-Relacios-adatmodell.png) |
| Az adatbázis sémája | [`backend/database/boardly.sql`](backend/database/boardly.sql) |
| A szerver felépítése és végpontjai | [`backend/README.md`](backend/README.md) |
| A kliens felépítése | [`frontend/README.md`](frontend/README.md) |
