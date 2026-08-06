<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_role([1, 2]);

$facultyStats = $pdo->query('SELECT f.nom, COUNT(i.id) AS total FROM inscriptions i JOIN facultes f ON i.faculte_id = f.id GROUP BY f.id ORDER BY total DESC')->fetchAll();
$departmentStats = $pdo->query('SELECT d.nom, COUNT(i.id) AS total FROM inscriptions i JOIN departements d ON i.departement_id = d.id GROUP BY d.id ORDER BY total DESC')->fetchAll();
$promotionStats = $pdo->query('SELECT p.nom, COUNT(i.id) AS total FROM inscriptions i JOIN promotions p ON i.promotion_id = p.id GROUP BY p.id ORDER BY total DESC')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<main class="dashboard-page">
    <section class="page-header">
        <h1>Statistiques</h1>
        <p>Visualisation des répartitions par faculté, département et promotion.</p>
    </section>

    <section class="panel card">
        <div class="chart-card">
            <h2>Répartition par faculté</h2>
            <canvas id="chartFacultes"></canvas>
        </div>
    </section>

    <section class="panel card">
        <div class="chart-card">
            <h2>Répartition par département</h2>
            <canvas id="chartDepartements"></canvas>
        </div>
    </section>

    <section class="panel card">
        <div class="chart-card">
            <h2>Répartition par promotion</h2>
            <canvas id="chartPromotions"></canvas>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const facultesLabels = <?php echo json_encode(array_column($facultyStats, 'nom')); ?>;
        const facultesValues = <?php echo json_encode(array_column($facultyStats, 'total')); ?>;
        const departementsLabels = <?php echo json_encode(array_column($departmentStats, 'nom')); ?>;
        const departementsValues = <?php echo json_encode(array_column($departmentStats, 'total')); ?>;
        const promotionsLabels = <?php echo json_encode(array_column($promotionStats, 'nom')); ?>;
        const promotionsValues = <?php echo json_encode(array_column($promotionStats, 'total')); ?>;

        function createChart(ctx, labels, data) {
            return new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Nombre d\'inscriptions',
                        data: data,
                        backgroundColor: 'rgba(59,130,246,0.7)',
                        borderColor: 'rgba(37,99,235,0.9)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        createChart(document.getElementById('chartFacultes'), facultesLabels, facultesValues);
        createChart(document.getElementById('chartDepartements'), departementsLabels, departementsValues);
        createChart(document.getElementById('chartPromotions'), promotionsLabels, promotionsValues);
    </script>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>