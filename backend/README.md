# Boardly – szerver (Laravel REST API)

A telepítés és az indítás leírása a [fő README-ben](../README.md) található.

## Felépítés

| Mappa / fájl | Tartalom |
| --- | --- |
| `database/boardly.sql` | Az adatbázis sémája a dokumentáció szerint: 11 tábla, 20 idegen kulcs, 16 index, ellenőrző feltételek |
| `app/Console/Commands/InstallCommand.php` | A `boardly:install` parancs: az adatbázis létrehozása a sémafájlból |
| `database/seeders/DatabaseSeeder.php` | Bemutató adatok mind a 11 táblába |
| `app/Models` | Eloquent modellek a 11 táblához (`User`, `Project`, `BoardColumn`, `Task`, `Label`, `Comment`, `ActivityLog`, `Notification`; a kapcsolótáblákat a modellek kapcsolatai kezelik) |
| `app/Http/Controllers/Api` | Az API végpontjai |
| `app/Http/Middleware/SetLocale.php` | A nyelv (magyar / angol) beállítása az `Accept-Language` fejléc alapján |
| `app/Http/Middleware/EnsureUserIsActive.php` | Az inaktivált fiók munkamenetének megszüntetése |
| `lang/hu.json`, `lang/hu` | Magyar hibaüzenetek és validációs üzenetek (az angolokat a Laravel adja) |
| `routes/api.php` | Az útvonalak |
| `tests/Feature` | Automatikus tesztek (`php artisan test`) |

### Az adatbázis

- Az adatbázist a `php artisan boardly:install` parancs hozza létre a `database/boardly.sql` fájlból;
  a `--seed` kapcsoló bemutató adatokat is betölt, a `--force` kérdés nélkül felülírja a meglévőt.
- Az adatbázisban csak a dokumentációban leírt 11 tábla van: a Laravel migrációs, munkamenet- és
  gyorsítótár-tábláit nem használjuk (a munkamenetek és a gyorsítótár fájlokban tárolódnak).
- Az SQLite a deklarált típust csak ajánlásként kezeli, ezért minden mezőhöz ellenőrző feltétel
  (`ck_<tábla>_<mező>_type` / `_length`) tartozik; a hibás adatot így maga az adatbázis is elutasítja.
- A jelszó hash-e a `users.password_hash` oszlopban van, ahogy az adatszótár leírja.

## Hitelesítés

A bejelentkezést a Laravel munkamenete tartja meg: sikeres `/api/register` vagy `/api/login` után a
böngésző munkamenet-sütit kap, a további kérések ezzel azonosítják a felhasználót. A módosító
kéréseket (`POST`, `PATCH`, `PUT`, `DELETE`) CSRF-token védi: a szerver az `XSRF-TOKEN` sütiben
küldi, a kliens az `X-XSRF-TOKEN` fejlécben adja vissza. Ajánlott fejlécek:

```
Accept: application/json
Accept-Language: hu
```

## Végpontok

Minden útvonal a `/api` előtag alatt érhető el.

| Metódus | Útvonal | Leírás | Jogosultság |
| --- | --- | --- | --- |
| GET | `/status` | A szerver és az adatbázis állapota, a táblák listája | bárki |
| POST | `/register` | Regisztráció (`email`, `username`, `full_name`, `password`, `password_confirmation`) | bárki |
| POST | `/login` | Bejelentkezés (`email`, `password`) | bárki |
| POST | `/logout` | Kijelentkezés (a munkamenet megszűnik) | bejelentkezett |
| GET | `/session` | A munkamenet állapota: a bejelentkezett felhasználó vagy `null` | bárki |
| GET | `/me` | Saját adatok | bejelentkezett |
| PATCH | `/me` | `full_name`, `theme` (`light` / `dark` / `system`) módosítása | bejelentkezett |
| PUT | `/me/password` | Jelszócsere (`current_password`, `password`, `password_confirmation`) | bejelentkezett |

Válaszkódok: `401` – nincs bejelentkezve, `403` – nincs jogosultság, `404` – nem létezik, `419` – lejárt CSRF-token, `422` – hibás adatok (az `errors` mező mezőnként tartalmazza az üzeneteket).

## Szerveroldali szabályok

- Az e-mail-cím és a felhasználónév mentés előtt kisbetűssé alakul; a felhasználónév 3–30 karakter, csak kisbetű, szám és alulvonás.
- Jelszócsere után a többi eszközön a bejelentkezés megszűnik.
