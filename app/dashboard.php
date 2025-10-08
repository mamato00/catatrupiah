<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php 
    // Load user data
    $sql = "SELECT * FROM transactions WHERE user_id = ? ORDER BY transaction_date";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$_SESSION['user_id']])) {
        $user_data = $stmt->fetchAll();
    } else {
        echo "<script>alert('Failed to load data, something went wrong :('); window.location = 'action/logout_action.php';</script>";
    }
    // Initialize variables
    $chart_data = [];
    $balance = 0;
    $total_pengeluaran = 0;
    $total_pemasukan = 0;
    $max_transaction = null;
    $last_transaction = null;
    $current_month = date('Y-m');

    $pemasukan_transaction = [];
    $pengeluaran_transaction = [];

    if($user_data != null) {
        foreach ($user_data as $transaction) {
            $date = $transaction['transaction_date'];
            if (!isset($chart_data[$date])) {
                $chart_data[$date] = 0;
            }

            if ($transaction['category_id'] <= 9 && (strpos($date, $current_month) === 0)) {
                if(isset($pemasukan_transaction[$date]))
                    $pemasukan_transaction[$date] += $transaction['amount'];
                else
                    $pemasukan_transaction[$date] = $transaction['amount'];
            } else if((strpos($date, $current_month) === 0)) {
                if(isset($pengeluaran_transaction[$date]))
                    $pengeluaran_transaction[$date] += $transaction['amount'];
                else
                    $pengeluaran_transaction[$date] = $transaction['amount'];
            }
    
            $amount = ($transaction['category_id'] <= 9) ? $transaction['amount'] : -$transaction['amount'];
            $balance += $amount;
            $chart_data[$date] = $balance;
    
            // Calculate total income and expense
            if ($transaction['category_id'] <= 9 && (strpos($date, $current_month) === 0)) {
                $total_pemasukan += $transaction['amount'];
            } else if((strpos($date, $current_month) === 0)) {
                $total_pengeluaran += $transaction['amount'];
            }
    
            // Find the last transaction
            $last_transaction = $transaction;
    
            // Find the highest transaction bulan ini
            if ((is_null($max_transaction) || abs($transaction['amount']) > abs($max_transaction['amount'])) && (strpos($date, $current_month) === 0)) {
                $max_transaction = $transaction;
            } 
        }
    
        //Get data bulan ini
        $dates = array_keys($chart_data);
        $monthly_data = array_filter($chart_data, function($key) use ($current_month) {
            return strpos($key, $current_month) === 0;
        }, ARRAY_FILTER_USE_KEY);
    
        $dates = array_keys($monthly_data);
        $balances = array_values($monthly_data);

        $pemasukan_dates = array_keys($pemasukan_transaction);
        $pemasukan_amount = array_values($pemasukan_transaction);

        $pengeluaran_dates = array_keys($pengeluaran_transaction);
        $pengeluaran_amount = array_values($pengeluaran_transaction);
    
        // Prepare variables for dashboard display
        $last_date = $last_transaction['transaction_date'];
        $last_amount = $last_transaction['amount'];
        $last_category = $last_transaction['category_id'];
    
        $max_amount = $max_transaction['amount'];
        $max_date = $max_transaction['transaction_date'];
        $max_category = $max_transaction['category_id'];
        
        $dompet = $balance;
    } else {
        $last_date = "-";
        $last_amount = 0;
        $last_category = 0;
        $max_amount = 0;
        $max_date = "-";
        $max_category = 0;
        $dompet = 0;

        $dates = [0];
        $balances = [0];

        $pemasukan_dates = [0];
        $pemasukan_amount = [0];

        $pengeluaran_dates = [0];
        $pengeluaran_amount = [0];
    }
?>

<div class="dashboard-items">
                <div class="main-chart">
                    <canvas id="myChart"></canvas>
                </div>
                <div class="card" id="last-transaction">
                    <h4>Transaksi Terakhir Bulan Ini</h4>
                    <?php $img_src = ($last_category <= 9) ? "../images/pemasukan.png" : "../images/pengeluaran.png"; ?>
                    <img src=<?php echo $img_src; ?> alt="Category Image" class="category-image">
                    <h3><?php echo "Rp " . number_format($last_amount, 2, ',', '.'); ?></h3>
                    <h4><?php echo htmlspecialchars($last_date); ?></h4>
                </div>
                <div class="card" id="max-transaction">
                    <h4>Transaksi Tertinggi Bulan Ini</h4>
                    <?php $img_src = ($max_category <= 9) ? "../images/pemasukan.png" : "../images/pengeluaran.png"; ?>
                    <img src=<?php echo $img_src; ?> alt="Category Image" class="category-image">
                    <h3><?php echo "Rp " . number_format($max_amount, 2, ',', '.'); ?></h3>
                    <h4><?php echo htmlspecialchars($max_date); ?></h4>
                </div>
                <div class="card" id="total-pengeluaran">
                    <h2>Total Pengeluaran Bulan Ini</h2>
                    <h2><?php echo "Rp " . number_format($total_pengeluaran, 2, ',', '.'); ?></h2>
                </div>
                <div class="card" id="total-pemasukan">
                    <h2>Total Pemasukan Bulan Ini</h2>
                    <h2><?php echo "Rp " . number_format($total_pemasukan, 2, ',', '.'); ?></h2>
                </div>
                <div class="card" id="dompet">
                    <h2>Dompet</h2>
                    <h3><?php echo "Rp " . number_format($dompet, 2, ',', '.'); ?></h3>
                </div>
</div>

<!-- Script untuk chart -->
<script>
    const ctx = document.getElementById('myChart');

    const dates = <?php echo json_encode($dates); ?>;
    const amounts = <?php echo json_encode($balances); ?>;

    const pemasukan_dates = <?php echo json_encode($pemasukan_dates); ?>;
    const pemasukan_amount = <?php echo json_encode($pemasukan_amount); ?>;

    const pengeluaran_dates = <?php echo json_encode($pengeluaran_dates); ?>;
    const pengeluaran_amount = <?php echo json_encode($pengeluaran_amount); ?>;
    
    function convertToObj(a, b) {
        if (a.length != b.length || 
            a.length == 0 || 
            b.length == 0) {
            return null;
        }
        let obj = {};

        a.forEach((k, i) => 
                { obj[k] = b[i] })
        return obj;
    }

    const chartData = convertToObj(dates, amounts);
    const chartDataPemasukan = convertToObj(pemasukan_dates, pemasukan_amount);
    const chartDataPengeluaran = convertToObj(pengeluaran_dates, pengeluaran_amount);
    Chart.defaults.color = '#fff';

    new Chart(ctx, {
    type: 'line',
    data: {
        labels: dates,
        datasets: [{
            label: 'Saldo',
            data: chartData,
            borderColor: 'rgb(255, 255, 255)',
            backgroundColor: 'rgba(100, 100, 100, 0.2)',
            fill: true,
            borderWidth: 1,
            tension: 0.1
        },
        {
            label: 'Pemasukan',
            data: chartDataPemasukan,
            fill: true,
            borderColor: 'rgb(0, 125, 0)',
            backgroundColor: 'rgba(0, 100, 0, 0.2)',
            borderWidth: 1,
            tension: 0.1
        },
        {
            label: 'Pengeluaran',
            data: chartDataPengeluaran,
            fill: true,
            borderColor: 'rgb(125, 0, 0)',
            borderWidth: 1,
            backgroundColor: 'rgba(100, 0, 0, 0.2)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        plugins: {
        legend: {
            position: 'right',
            labels: {
                font: function(context) {
                var width = context.chart.width;
                var size = Math.round(width / 50);

                return {
                    size: size
                };
            }
            }
        },
        title: {
            display: true,
            text: 'Grafik Saldo Bulan Ini',
            font: {
                size: 24
            }
        }
        },
    },
    });
</script>
