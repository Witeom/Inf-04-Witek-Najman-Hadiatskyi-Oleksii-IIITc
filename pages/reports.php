<?php
require_once __DIR__ . '/../auth/guard.php';
requireLogin();

$damaged = $pdo->query(
    "SELECT * FROM zasoby_szkolne
     WHERE Stan IN ('uszkodzony', 'do naprawy') OR Status IN ('w naprawie', 'zutylizowany')
     ORDER BY Nazwa"
)->fetchAll();

$overdue = $pdo->query(
    "SELECT w.*, z.Nazwa, z.Numer, u.Imie, u.Nazwisko
     FROM wyporzyczenia w
     JOIN zasoby_szkolne z ON z.ID = w.Zasob_ID
     JOIN uzytkownicy u ON u.ID = w.Uzytkownik_ID
     WHERE w.Status_Wypozyczenia = 'aktywne'
       AND w.Przewidywana_data_zwrotu < CURDATE()
     ORDER BY w.Przewidywana_data_zwrotu"
)->fetchAll();

function escReport($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
   <meta charset="UTF-8">
   <title>Raporty</title>
   <link rel="stylesheet" href="../style.css">
</head>
<body>
<main class="app-page">
   <nav class="app-nav">
      <a href="dashboard.php">Panel</a>
      <a href="catalog.php">Zasoby</a>
      <a href="loan_issue.php">Wypozyczenia</a>
      <a href="tickets.php">Zgloszenia</a>
      <a href="reports.php">Raporty</a>
      <a href="profile.php">Profil</a>
      <form action="../auth/logout.php" method="POST"><button type="submit">Wyloguj</button></form>
   </nav>
   <h1>Raporty</h1>

   <h2>Zasoby uszkodzone, w naprawie lub zutylizowane</h2>
   <table class="app-table">
      <thead><tr><th>Nazwa</th><th>Numer</th><th>Kategoria</th><th>Stan</th><th>Status</th><th>Lokalizacja</th></tr></thead>
      <tbody>
      <?php foreach ($damaged as $resource) : ?>
      <tr>
         <td><?php echo escReport($resource['Nazwa']); ?></td>
         <td><?php echo escReport($resource['Numer']); ?></td>
         <td><?php echo escReport($resource['Kategoria']); ?></td>
         <td><?php echo escReport($resource['Stan']); ?></td>
         <td><?php echo escReport($resource['Status']); ?></td>
         <td><?php echo (int) $resource['Budynek'] . '/' . (int) $resource['Pietro'] . '/' . (int) $resource['Sala']; ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
   </table>

   <h2>Wypozyczenia po terminie zwrotu</h2>
   <table class="app-table">
      <thead><tr><th>Zasob</th><th>Uzytkownik</th><th>Zwrot przewidywany</th></tr></thead>
      <tbody>
      <?php foreach ($overdue as $loan) : ?>
      <tr>
         <td><?php echo escReport($loan['Nazwa'] . ' (' . $loan['Numer'] . ')'); ?></td>
         <td><?php echo escReport($loan['Imie'] . ' ' . $loan['Nazwisko']); ?></td>
         <td><?php echo escReport($loan['Przewidywana_data_zwrotu']); ?></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
   </table>
</main>
</body>
</html>
