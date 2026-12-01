# EduResource Manager

Prosta aplikacja webowa do zarzadzania zasobami szkolnymi, wypozyczeniami i zgloszeniami problemow.

## Wymagania

- PHP 8.1 lub nowszy
- MySQL 8 albo MariaDB
- Serwer WWW z PHP, na przyklad XAMPP lub Apache

## Uruchomienie

### XAMPP w systemie Windows

1. Zainstaluj XAMPP i uruchom **Apache** oraz **MySQL**.
2. Skopiuj katalog projektu do `C:\xampp\htdocs\EduResourceManager`.
3. Otworz `http://localhost/phpmyadmin`.
4. Zaimportuj plik `eduresource_managerdb 0.2(data).sql`.
5. Otworz `http://localhost/EduResourceManager/index.php`.

Plik SQL tworzy baze `eduresource_managerdb`, wszystkie tabele oraz przykladowe dane.

### Wlasna konfiguracja bazy

Zamiast domyslnych wartosci mozna ustawic zmienne srodowiskowe:

- `DB_HOST`
- `DB_NAME`
- `DB_USER`
- `DB_PASSWORD`

## Dane logowania

- Administrator: `admin` lub `admin@eduresource.local`, haslo `password`
- Uzytkownik: `jan` lub `jan@eduresource.local`, haslo `password`

Mozna zmienic dane logowania albo ustawienia bazowe przez zmienne srodowiskowe:

- `DB_HOST`
- `DB_NAME`
- `DB_USER`
- `DB_PASSWORD`

## Funkcje

- logowanie i role administrator/uzytkownik
- katalog zasobow z wyszukiwaniem i filtrem kategorii
- CRUD zasobow dla administratora
- wypozyczanie i zwrot zasobow
- zgloszenia problemow i zamykanie zgloszen
- raport uszkodzonych i przeterminowanych zasobow
- filtry po nazwie, numerze, kategorii, lokalizacji, stanie i statusie
