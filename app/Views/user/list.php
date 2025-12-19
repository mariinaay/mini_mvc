<link rel="stylesheet" href="../css/style.css">

<h1>Liste des clients</h1>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-number"><?= count($clients) ?></div>
        <p class="stat-label">Clients inscrits</p>
    </div>
    <!-- Ajouter d'autres statistiques si nécessaire -->
</div>

<!-- Table des clients -->
<div class="table-container">
    <table class="clients-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom complet</th>
                <th>Email</th>
                <th>Ville</th>
                <th>Date d'inscription</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clients as $client): ?>
                <tr>
                    <td><strong>#<?= htmlspecialchars($client['id']) ?></strong></td>
                    <td><?= htmlspecialchars($client['prenom'] . ' ' . $client['nom']) ?></td>
                    <td><?= htmlspecialchars($client['email']) ?></td>
                    <td><?= htmlspecialchars($client['ville']) ?></td>
                    <td><?= date('d/m/Y', strtotime($client['date_inscription'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="total-box">
    <p><strong>Total :</strong> <?= count($clients) ?> utilisateur(s) inscrit(s)</p>
</div>
