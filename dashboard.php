<?php
$host = "localhost";
$db   = "DHTsensor";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Latest reading
$latestQuery = "SELECT temperature, humidity, created_at FROM sensor_data ORDER BY created_at DESC LIMIT 1";
$latestResult = $conn->query($latestQuery);
$latest = $latestResult->fetch_assoc();

// History
$historyQuery = "SELECT temperature, humidity, created_at FROM sensor_data ORDER BY created_at DESC LIMIT 10";
$historyResult = $conn->query($historyQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sensor Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: #f4f6f9;
}

.container {
    padding: 20px;
}

h1 {
    text-align: center;
    margin-bottom: 30px;
}

/* Cards */
.cards {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    justify-content: center;
    margin-bottom: 30px;
}

.card {
    flex: 1;
    min-width: 250px;
    max-width: 300px;
    padding: 20px;
    border-radius: 12px;
    color: white;
    text-align: center;
}

.card i {
    font-size: 30px;
    margin-bottom: 10px;
}

.temp-low { background: #3498db; }
.temp-medium { background: #f39c12; }
.temp-high { background: #e74c3c; }

.humidity { background: #2ecc71; }

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

th {
    background: #2c3e50;
    color: white;
}

/* Responsive */
@media(max-width: 600px) {
    .cards {
        flex-direction: column;
        align-items: center;
    }
}
</style>
</head>

<body>
<div class="container">

<h1><i class="fa-solid fa-gauge-high"></i> Sensor Dashboard</h1>

<div class="cards">
    <?php
// Safely get temperature, default to 0 if no data
$temp = $latest['temperature'] ?? 0;

// Determine temperature class
$tempClass = "temp-low";

if ($temp > 30) {
    $tempClass = "temp-high";
} elseif ($temp > 20) {
    $tempClass = "temp-medium";
}
?>

    <div class="card <?php echo $tempClass; ?>">
        <i class="fa-solid fa-temperature-three-quarters"></i>
        <h2>Temperature</h2>
        <p id="tempValue"><?php echo $temp; ?> °C</p>
    </div>

    <div class="card humidity">
        <i class="fa-solid fa-droplet"></i>
        <h2>Humidity</h2>
       <p id="humValue"><?php echo $latest['humidity'] ?? 0; ?> %</p>
    </div>
</div>

<h2><i class="fa-solid fa-table"></i> Historical Data</h2>

<table>
    <thead>
        <tr>
            <th>Temperature (°C)</th>
            <th>Humidity (%)</th>
            <th>Timestamp</th>
        </tr>
    </thead>
    <tbody id="historyTable">
        <?php while($row = $historyResult->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['temperature']; ?></td>
            <td><?php echo $row['humidity']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</div>

<script>
// Auto-refresh every 5 seconds
setInterval(() => {
    fetch('fetch_data.php')
    .then(res => res.json())
    .then(data => {
        document.getElementById("tempValue").innerText = data.latest.temperature + " °C";
        document.getElementById("humValue").innerText = data.latest.humidity + " %";

        let table = "";
        data.history.forEach(row => {
            table += `
                <tr>
                    <td>${row.temperature}</td>
                    <td>${row.humidity}</td>
                    <td>${row.created_at}</td>
                </tr>
            `;
        });

        document.getElementById("historyTable").innerHTML = table;
    });
}, 5000);
</script>

</body>
</html>

<?php $conn->close(); ?>