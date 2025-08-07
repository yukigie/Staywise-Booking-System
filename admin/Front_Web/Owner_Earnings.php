<?php
require_once('db_con.php');

$sql = "SELECT Total_Night, Total_Cleaning FROM tbl_payment";
$result = $connection->query($sql);

$totalNight = 0;
$totalCleaning = 0;

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $totalNight += $row["Total_Night"];
        $totalCleaning += $row["Total_Cleaning"];
    }
} else {
    echo "0 results";
}
$connection->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Summary of Earnings</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
        }
        .head-title h5, .head-title h6 {
            color: #333;
        }
        .earn h4, .earn h6 {
            color: #333;
        }
    </style>
</head>
<body>

    <!-- Navigation -->

    <?php include 'Owner_Nav.php';?>

<div class="home">
    <div class="head-title">
            <h5>Summary Of Earnings</h5>
            <h6>Check here some of your earnings</h6>
        </div>

   <div class="earn" style="padding-left: 30px;">
    <h6>Monthly Earnings (Deducted by Tax and Service Fee.)</h6>
                <h4 id="totalNight"></h4>
     <h6>Cleaning Fee Earnings</h6>
                <h4 id="totalCleaning"></h4>
    </div>
         
    <!-- Chart container -->
    <div style="width: 60%; margin: auto; margin-left: 500px; margin-top: -150px;">
        <canvas id="earningsChart"></canvas>
    </div>
</div>
    <script>
        $(document).ready(function() {
            var totalNight = <?php echo $totalNight; ?>;
            var totalCleaning = <?php echo $totalCleaning; ?>;

            function numberWithCommas(x) {
                return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

            $('#totalNight').text(numberWithCommas(totalNight));
            $('#totalCleaning').text(numberWithCommas(totalCleaning));

            // Chart.js configuration
            var ctx = document.getElementById('earningsChart').getContext('2d');
            var earningsChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Total Night', 'Total Cleaning'],
                    datasets: [{
                        label: 'Earnings',
                        data: [totalNight, totalCleaning],
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.7)',
                            'rgba(75, 192, 192, 0.7)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(75, 192, 192, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: '#333',
                                callback: function(value) {
                                    return numberWithCommas(value);
                                }
                            }
                        },
                        x: {
                            ticks: {
                                color: '#333'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            labels: {
                                color: '#333'
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
