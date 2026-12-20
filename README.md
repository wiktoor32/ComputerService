# ComputerService – System zarządzania serwisem komputerowym

## Opis projektu

ComputerService to aplikacja internetowa wspomagająca zarządzanie
serwisem komputerowym, realizowana w ramach projektu uczelnianego.

Aplikacja przeznaczona jest zarówno dla pracowników serwisu,
jak i jego klientów.

Celem projektu jest usprawnienie całego procesu obsługi serwisowej,
począwszy od zgłoszenia sprzętu do naprawy, poprzez realizację
zlecenia, aż do wydania urządzenia klientowi i rozliczenia usługi.

## Planowane funkcjonalności

### Panel klienta

- Zgłaszanie sprzętu do naprawy bez konieczności logowania.
- Generowanie indywidualnego numeru zlecenia oraz kodu odbioru.
- Sprawdzanie aktualnego statusu naprawy.

### Panel pracownika

- Logowanie, wylogowywanie i autoryzacja pracowników.
- Przeglądanie, wyszukiwanie i filtrowanie zleceń serwisowych.
- Zarządzanie przebiegiem i statusem zleceń.
- Rejestrowanie historii zmian zleceń.
- Dokumentowanie wykonanych napraw i wykorzystanych części.
- Obliczanie kosztów naprawy.
- Wydawanie urządzeń i rozliczanie usług.
- Generowanie rachunków.
- Przeglądanie historii zakończonych zleceń.

### Zarządzanie i raportowanie

- Zarządzanie danymi klientów.
- Zarządzanie kontami pracowników.
- Zarządzanie częściami komputerowymi.
- Konfiguracja parametrów biznesowych serwisu.
- Generowanie raportów dotyczących działalności serwisu.

## Wykorzystane technologie

- PHP
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- Tabler UI
- PDO
- XAMPP
- Git i GitHub

## Status projektu

Projekt jest obecnie w trakcie realizacji.

Na obecnym etapie przygotowano podstawową strukturę aplikacji,
interfejs użytkownika oraz mechanizm konfiguracji połączenia
z bazą danych.

## Uruchomienie projektu

### Wymagania

- PHP
- Serwer Apache (np. XAMPP)
- Git

### Instrukcja konfiguracji

1. Sklonuj repozytorium do katalogu obsługiwanego przez
   lokalny serwer Apache (domyślnie `htdocs` w XAMPP).
2. Uruchom serwer Apache.
3. Otwórz aplikację w przeglądarce pod adresem wynikającym
   z konfiguracji lokalnego serwera.

   Przykładowy adres: http://localhost/ComputerService/

## Autorzy

- Łukasz Piwowar
- Wiktor Kościelak
