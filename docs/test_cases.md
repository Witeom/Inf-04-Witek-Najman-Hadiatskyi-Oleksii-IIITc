# Raport testowy

| Nr | Przypadek | Dane wejściowe | Oczekiwany rezultat |
|---|---|---|---|
| 1 | Logowanie administratora | admin / password | Dostep do panelu i CRUD |
| 2 | Logowanie uzytkownika | jan / password | Dostep bez operacji administratora |
| 3 | Niepoprawne haslo | dowolny login / zly haslo | Brak zalogowania i komunikat bledu |
| 4 | Puste pola logowania | puste pola | Brak zalogowania |
| 5 | Wyszukiwanie zasobu | nazwa lub numer | Pokazane tylko pasujace zasoby |
| 6 | Filtr kategorii | np. komputer | Pokazane zasoby tylko tej kategorii |
| 7 | Dodanie zasobu | pelne poprawne dane | Zasob pojawia sie w katalogu |
| 8 | Puste dane zasobu | nazwa pusta | Zasob nie zostaje dodany |
| 9 | Edycja zasobu | zmiana nazwy lub statusu | Dane zasobu zostaja zaktualizowane |
| 10 | Usuniecie zasobu | zasob bez wypozyczen i ticketow | Zasob zostaje usuniety |
| 11 | Wypozyczenie | dostepny zasob i przyszla data | Status zasobu zmienia sie na wypozyczony |
| 12 | Wypozyczenie niedostepnego zasobu | zasob juz wypozyczony | Wypozyczenie nie jest wykonywane |
| 13 | Zwrot zasobu | aktywne wypozyczenie | Status zasobu ponownie dostepny |
| 14 | Zgłoszenie problemu | zasob i opis | Zgloszenie pojawia sie na liscie |
| 15 | Puste zgloszenie | brak opisu | Zgloszenie nie zostaje utworzone |
| 16 | Zamkniecie zgloszenia | zgloszenie administratora | Status zmienia sie na zamkniety |
| 17 | Dostep do akcji bez sesji | bezposredni URL akcji | Przekierowanie do logowania |
| 18 | Dostep uzytkownika do CRUD | bezposredni POST administratora | Akcja jest odrzucona |

## Protokol odbioru

- Zgodny: przypadki 1-18, gdy system daje oczekiwany rezultat.
- Niezgodny: krytyczny brak logowania, CRUD, wypozyczenia, zwrotu lub kontroli uprawnien.
