<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'header.php';
include 'config.php';

$user_id = $_SESSION['user_id'];

$this_week = date('Y-m-d', strtotime('monday this week'));
$last_week = date('Y-m-d', strtotime('monday last week'));

$appliance_names = [];
$current_week_usage = [];
$previous_week_usage = [];
$trends = [];

$sql = "
SELECT a.appliance_name,
       COALESCE(SUM(CASE WHEN l.week_start = ? THEN l.usage_kwh ELSE 0 END), 0) AS last_week_kwh,
       COALESCE(SUM(CASE WHEN l.week_start = ? THEN l.usage_kwh ELSE 0 END), 0) AS this_week_kwh
FROM appliances a
LEFT JOIN appliance_usage_log l 
    ON a.appliance_name = l.appliance_name AND a.user_id = l.user_id
WHERE a.user_id = ? AND a.status = 1
GROUP BY a.appliance_name
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $last_week, $this_week, $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $appliance_names[] = $row['appliance_name'];
    $previous = (float)$row['last_week_kwh'];
    $current = (float)$row['this_week_kwh'];

    $previous_week_usage[] = $previous;
    $current_week_usage[] = $current;

    if ($current > $previous) {
        $trends[] = "📈";
    } elseif ($current < $previous) {
        $trends[] = "📉";
    } else {
        $trends[] = "➡️";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</head>
<body>
<main class="container mt-4">
    <h2 class="mb-4">Weekly Appliance Usage Trends</h2>
    <p class="alert alert-info">
    This graph shows how much electricity each appliance used this week compared to last week. 
    📈 means increased usage, 📉 means decreased usage, and ➡️ means no change. 
    Scroll down for a detailed table with percentage changes to help you understand your energy habits!
</p>
    <canvas id="applianceTrendChart" width="800" height="400"></canvas>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<script>
const applianceNames = <?php echo json_encode($appliance_names); ?>;
const currentWeekUsage = <?php echo json_encode($current_week_usage); ?>;
const previousWeekUsage = <?php echo json_encode($previous_week_usage); ?>;
const trends = <?php echo json_encode($trends); ?>; // Contains 📈, 📉, ➡️

const ctx = document.getElementById('applianceTrendChart').getContext('2d');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: applianceNames,
        datasets: [
            {
                label: 'Last Week (kWh)',
                data: previousWeekUsage,
                backgroundColor: 'rgba(255, 99, 132, 0.6)', // Pink
            },
            {
                label: 'This Week (kWh)',
                data: currentWeekUsage,
                backgroundColor: 'rgba(30, 144, 255, 0.6)', // Blue
                datalabels: {
                    anchor: 'end',
                    align: 'start',
                    font: {
                        weight: 'bold',
                        size: 14
                    },
                    color: '#000',
                    formatter: function(value, context) {
                        return trends[context.dataIndex]; // 📈 📉 ➡️
                    }
                }
            }
        ]
    },
    options: {
        plugins: {
            title: {
                display: true,
                text: 'Appliance Energy Usage: This Week vs Last Week',
                font: {
                    size: 18
                }
            },
            legend: {
                display: true,
                position: 'top'
            }
        },
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Energy Usage (kWh)'
                }
            }
        }
    },
    plugins: [ChartDataLabels]
});
</script>

    <h3 class="mt-5">Appliance Usage Trend Summary</h3>
<p class="alert alert-secondary">
    <strong>Summary Legend:</strong><br>
    📈 Increased usage from last week (shown in <span style="color:red;">red</span>)<br>
    📉 Decreased usage from last week (shown in <span style="color:green;">green</span>)<br>
    ➡️ No change (shown in gray)<br>
    <strong>“New”</strong> means the appliance was not used at all last week but used this week.
</p>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Appliance</th>
            <th>Last Week (kWh)</th>
            <th>This Week (kWh)</th>
            <th>Trend</th>
            <th>% Change</th>
        </tr>
    </thead>
    <tbody>
        <?php for ($i = 0; $i < count($appliance_names); $i++): ?>
        <tr>
            <td><?= htmlspecialchars($appliance_names[$i]) ?></td>
            <td><?= $previous_week_usage[$i] ?></td>
            <td><?= $current_week_usage[$i] ?></td>
            <td style="color: <?= $current_week_usage[$i] > $previous_week_usage[$i] ? 'red' : ($current_week_usage[$i] < $previous_week_usage[$i] ? 'green' : 'gray') ?>; font-weight: bold;">
                <?= $trends[$i] ?>
            </td>

            <td>
                <?php
                    $prev = $previous_week_usage[$i];
                    $curr = $current_week_usage[$i];
                    if ($prev == 0 && $curr > 0) {
                        echo "New";
                    } elseif ($prev == 0 && $curr == 0) {
                        echo "-";
                    } else {
                        $percent = (($curr - $prev) / $prev) * 100;
                        echo round($percent, 1) . "%";
                    }
                ?>
            </td>
        </tr>
        <?php endfor; ?>
    </tbody>
</table>

    <h2 class="mt-5">Electricity Usage Report</h2>
    <table class="table table-bordered">
        <tr><th>User</th><th>Reading (kWh)</th><th>Date</th></tr>
        <?php
        $stmt = $conn->prepare("SELECT users.name, meter_readings.reading, meter_readings.reading_date 
                                FROM meter_readings 
                                JOIN users ON meter_readings.user_id = users.id");
        $stmt->execute();
        $readings = $stmt->get_result();
        while ($row = $readings->fetch_assoc()) :
        ?>
            <tr><td><?= htmlspecialchars($row['name']) ?></td><td><?= htmlspecialchars($row['reading']) ?></td><td><?= htmlspecialchars($row['reading_date']) ?></td></tr>
        <?php endwhile; ?>
    </table>

    <h2 class="mt-5">Payments Report</h2>
    <table class="table table-bordered">
        <tr><th>User</th><th>Amount Paid</th><th>Date</th></tr>
        <?php
        $stmt = $conn->prepare("SELECT users.name, payments.amount, payments.payment_date 
                                FROM payments 
                                JOIN users ON payments.user_id = users.id");
        $stmt->execute();
        $payments = $stmt->get_result();
        while ($row = $payments->fetch_assoc()) :
        ?>
            <tr><td><?= htmlspecialchars($row['name']) ?></td><td><?= htmlspecialchars($row['amount']) ?></td><td><?= htmlspecialchars($row['payment_date']) ?></td></tr>
        <?php endwhile; ?>
    </table>
</main>
<div class="text-end mt-4">
<button class="btn btn-warning" onclick="downloadPDF()">📄 Download Report as PDF</button>
</div>

<script>
    async function downloadPDF() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('p', 'mm', 'a4');

        const logoUrl = 'kplc_logo.png';
        const title = "Electricity Usage Report";
        const date = new Date().toLocaleDateString();

        const content = document.querySelector('main');

        // Scroll to top (sometimes needed if you're scrolled halfway)
        window.scrollTo(0, 0);

        // Load logo
        const logoImg = new Image();
        logoImg.src = logoUrl;a

        logoImg.onload = async function () {
            await html2canvas(content, {
                scale: 2,
                useCORS: true,
                scrollY: 0
            }).then((canvas) => {
                const imgData = canvas.toDataURL('image/png');
                const imgWidth = 210; // A4 width in mm
                const pageHeight = 297; // A4 height in mm
                const imgHeight = (canvas.height * imgWidth) / canvas.width;

                let heightLeft = imgHeight;
                let position = 40;

                // Header with logo, title and date
                doc.addImage(logoImg, 'PNG', 10, 10, 30, 15);
                doc.setFontSize(18);
                doc.text(title, 50, 18);
                doc.setFontSize(11);
                doc.text(`Date: ${date}`, 50, 26);

                doc.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                heightLeft -= (pageHeight - position);

                while (heightLeft > 0) {
                    doc.addPage();
                    position = 10;
                    doc.addImage(imgData, 'PNG', 0, position - imgHeight + heightLeft, imgWidth, imgHeight);
                    heightLeft -= pageHeight;
                }

                doc.save('Electricity_Usage_Report.pdf');
            });
        };
    }
</script>

</body>
</html>
