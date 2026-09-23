<?php
include("../Assets/Connection/Connection.php");
session_start();
$shop_id = $_SESSION['sid'];

$productSalesData = array();
$categorySalesData = array();
$total_sales_for_percent = 0;

$selProductSales = "SELECT *, SUM(c.cart_qty * p.product_price) as total_sales
                    FROM tbl_booking b
                    INNER JOIN tbl_cart c ON b.booking_id = c.booking_id
                    INNER JOIN tbl_product p ON c.product_id = p.product_id
                    WHERE p.shop_id = '" . $shop_id . "' AND b.booking_status > 1";

$selCategorySales = "SELECT *, SUM(c.cart_qty * p.product_price) as total_sales
                     FROM tbl_booking b
                     INNER JOIN tbl_cart c ON b.booking_id = c.booking_id
                     INNER JOIN tbl_product p ON c.product_id = p.product_id
                     INNER JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id
                     INNER JOIN tbl_category cat ON s.category_id = cat.category_id
                     WHERE p.shop_id = '" . $shop_id . "' AND b.booking_status > 1";

if (isset($_POST['btn_filter'])) {
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];

    if (!empty($from_date) && !empty($to_date)) {
        $date_filter = " AND b.booking_date BETWEEN '" . $from_date . "' AND '" . $to_date . "'";
        $selProductSales .= $date_filter;
        $selCategorySales .= $date_filter;
    }
}

$selProductSales .= " GROUP BY p.product_id ORDER BY total_sales DESC LIMIT 10"; 
$selCategorySales .= " GROUP BY cat.category_id ORDER BY total_sales DESC";

$productResult = $Con->query($selProductSales);
while ($data = $productResult->fetch_assoc()) {
    $productSalesData[$data['product_name']] = $data['total_sales'];
}

$categoryResult = $Con->query($selCategorySales);
while ($data = $categoryResult->fetch_assoc()) {
    $categorySalesData[$data['category_name']] = $data['total_sales'];
    $total_sales_for_percent += $data['total_sales'];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Sales Flow Analysis</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
</head>
<body>
<h3>Sales Flow Analysis</h3>
<form method="post" action="">
    <table border="1" cellpadding="5">
        <tr>
            <td>From Date:</td>
            <td><input type="date" name="from_date" value="<?php echo isset($_POST['from_date']) ? $_POST['from_date'] : '' ?>" max="<?php echo date('Y-m-d')?>"></td>
            <td>To Date:</td>
            <td><input type="date" name="to_date" value="<?php echo isset($_POST['to_date']) ? $_POST['to_date'] : '' ?>" max="<?php echo date('Y-m-d')?>"></td>
            <td><input type="submit" name="btn_filter" value="Filter Data"></td>
        </tr>
    </table>
</form>
<br>
<table border="0" width="100%">
    <tr>
        <td width="60%" valign="top">
            <canvas id="productSalesChart"></canvas>
        </td>
        <td width="40%" valign="top">
            <canvas id="categorySalesChart"></canvas>
        </td>
    </tr>
</table>

<script>
    Chart.register(ChartDataLabels);

    const productCtx = document.getElementById('productSalesChart').getContext('2d');
    const productSalesChart = new Chart(productCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_keys($productSalesData)); ?>,
            datasets: [{
                label: 'Total Sales',
                data: <?php echo json_encode(array_values($productSalesData)); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y',
            plugins: {
                title: {
                    display: true,
                    text: 'Top 10 Selling Products by Revenue',
                    font: { size: 16 }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.x !== null) {
                                label += new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' }).format(context.parsed.x);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { callback: function(value) { return '₹' + value; } }
                }
            }
        }
    });

    const categoryCtx = document.getElementById('categorySalesChart').getContext('2d');
    const categorySalesChart = new Chart(categoryCtx, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode(array_keys($categorySalesData)); ?>,
            datasets: [{
                label: 'Sales',
                data: <?php echo json_encode(array_values($categorySalesData)); ?>,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)', 'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)', 'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)', 'rgba(255, 159, 64, 0.7)'
                ],
                hoverOffset: 4
            }]
        },
        options: {
            plugins: {
                title: {
                    display: true,
                    text: 'Sales Contribution by Category',
                    font: { size: 16 }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            let value = context.raw;
                            let total = <?php echo $total_sales_for_percent; ?>;
                            let percentage = total > 0 ? ((value / total) * 100).toFixed(2) + '%' : '0%';
                            return label + ': ' + new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' }).format(value) + ' (' + percentage + ')';
                        }
                    }
                },
                datalabels: {
                    formatter: (value, ctx) => {
                        let total = <?php echo $total_sales_for_percent; ?>;
                        let percentage = total > 0 ? ((value / total) * 100).toFixed(1) + '%' : '0%';
                        return percentage;
                    },
                    color: '#fff',
                    font: {
                        weight: 'bold'
                    }
                }
            }
        }
    });
</script>

</body>
</html>
