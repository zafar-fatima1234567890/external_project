<?php
session_start();
require_once __DIR__ . '/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ---------------- Languages ----------------
$languages = [
    'en' => 'English', 'es' => 'Spanish', 'fr' => 'French', 'hi' => 'Hindi',
    'de' => 'German', 'zh' => 'Chinese (Simplified)', 'ja' => 'Japanese',
    'ar' => 'Arabic', 'ru' => 'Russian', 'pt' => 'Portuguese', 'it' => 'Italian',
    'nl' => 'Dutch', 'sv' => 'Swedish', 'ko' => 'Korean', 'tr' => 'Turkish',
    'pl' => 'Polish', 'el' => 'Greek', 'th' => 'Thai', 'vi' => 'Vietnamese',
    'bn' => 'Bengali'
];

// Selected language
$selected_lang = isset($_GET['lang']) && array_key_exists($_GET['lang'], $languages) ? $_GET['lang'] : 'en';

// ---------------- Translations ----------------
$translations = [
    'en' => [
        'title' => 'Monthly Financial Report',
        'total_income' => 'Total Income',
        'total_expenses' => 'Total Expenses',
        'net_savings' => 'Net Savings',
        'income_breakdown' => 'Income Breakdown',
        'expense_breakdown' => 'Expense Breakdown',
        'category' => 'Category',
        'amount' => 'Amount',
        '%_of_total' => '% of Total',
        'generated_on' => 'Generated on',
        'print_report' => 'Print Report',
        'download_pdf' => 'Download PDF',
        'footer_text' => 'This report was generated automatically by FinanceTracker Pro.'
    ],
    // ... keep all other languages here (your existing translations) ...
];

// ---------------- Month & Year ----------------
$month = isset($_POST['month']) ? (int)$_POST['month'] : date('n');
$year = isset($_POST['year']) ? (int)$_POST['year'] : date('Y');

// ---------------- Totals ----------------
$sql_income = $conn->prepare("SELECT IFNULL(SUM(amount),0) as total FROM incom WHERE user_id=? AND YEAR(date)=? AND MONTH(date)=?");
$sql_income->bind_param("iii", $user_id, $year, $month);
$sql_income->execute();
$total_income = $sql_income->get_result()->fetch_assoc()['total'];

$sql_expense = $conn->prepare("SELECT IFNULL(SUM(amount),0) as total FROM expss WHERE user_id=? AND is_savings=0 AND YEAR(date)=? AND MONTH(date)=?");
$sql_expense->bind_param("iii", $user_id, $year, $month);
$sql_expense->execute();
$total_expense = $sql_expense->get_result()->fetch_assoc()['total'];

$sql_savings = $conn->prepare("SELECT IFNULL(SUM(amount),0) as total FROM expss WHERE user_id=? AND is_savings=1 AND YEAR(date)=? AND MONTH(date)=?");
$sql_savings->bind_param("iii", $user_id, $year, $month);
$sql_savings->execute();
$total_savings = $sql_savings->get_result()->fetch_assoc()['total'];

$net_savings = $total_income - $total_expense;

// ---------------- Income Breakdown ----------------
$income_breakdown = $conn->prepare("SELECT source as category, SUM(amount) as total FROM incom WHERE user_id=? AND YEAR(date)=? AND MONTH(date)=? GROUP BY source");
$income_breakdown->bind_param("iii", $user_id, $year, $month);
$income_breakdown->execute();
$income_data = $income_breakdown->get_result();
$income_categories = [];
$income_amounts = [];
while ($row = $income_data->fetch_assoc()) {
    $income_categories[] = htmlspecialchars($row['category']);
    $income_amounts[] = $row['total'];
}

// ---------------- Expense Breakdown ----------------
$expense_breakdown = $conn->prepare("SELECT category, SUM(amount) as total FROM expss WHERE user_id=? AND is_savings=0 AND YEAR(date)=? AND MONTH(date)=? GROUP BY category");
$expense_breakdown->bind_param("iii", $user_id, $year, $month);
$expense_breakdown->execute();
$expense_data = $expense_breakdown->get_result();
$expense_categories = [];
$expense_amounts = [];
while ($row = $expense_data->fetch_assoc()) {
    $expense_categories[] = htmlspecialchars($row['category']);
    $expense_amounts[] = $row['total'];
}

// Detect current page
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="<?php echo $selected_lang; ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $translations[$selected_lang]['title']; ?> - Finance ERP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { font-family: 'Poppins', sans-serif; background:#f8f9fa; }
    .summary-card { background:#fff; border-radius:10px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.1); text-align:center; }
    .income .amount{color:green;} .expenses .amount{color:red;} .savings .amount{color:orange;}
    .table{background:#fff; border-radius:10px; overflow:hidden;}
  </style>
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm fixed-top px-3">
  <a class="navbar-brand fw-bold" href="dashboard.php">Finance ERP</a>
  <div class="d-flex">
    <select class="form-select" onchange="window.location.href='?lang='+this.value">
      <?php foreach ($languages as $code => $name): ?>
        <option value="<?php echo $code; ?>" <?php echo $selected_lang == $code ? 'selected' : ''; ?>>
          <?php echo $name; ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
</nav>

<div class="container mt-5 pt-5">
  <h2 class="mb-4"><?php echo $translations[$selected_lang]['title']; ?></h2>

  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="summary-card income">
        <h5><?php echo $translations[$selected_lang]['total_income']; ?></h5>
        <div class="amount"><?php echo number_format($total_income, 2); ?></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="summary-card expenses">
        <h5><?php echo $translations[$selected_lang]['total_expenses']; ?></h5>
        <div class="amount"><?php echo number_format($total_expense, 2); ?></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="summary-card savings">
        <h5><?php echo $translations[$selected_lang]['net_savings']; ?></h5>
        <div class="amount"><?php echo number_format($net_savings, 2); ?></div>
      </div>
    </div>
  </div>

  <!-- Charts -->
  <div class="row g-3 mb-4">
    <div class="col-md-6">
      <canvas id="incomeChart"></canvas>
    </div>
    <div class="col-md-6">
      <canvas id="expenseChart"></canvas>
    </div>
  </div>

  <!-- Income Table -->
  <h4><?php echo $translations[$selected_lang]['income_breakdown']; ?></h4>
  <table class="table table-bordered mb-4">
    <thead>
      <tr>
        <th><?php echo $translations[$selected_lang]['category']; ?></th>
        <th><?php echo $translations[$selected_lang]['amount']; ?></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($income_categories as $i => $cat): ?>
      <tr>
        <td><?php echo $cat; ?></td>
        <td><?php echo number_format($income_amounts[$i], 2); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- Expense Table -->
  <h4><?php echo $translations[$selected_lang]['expense_breakdown']; ?></h4>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th><?php echo $translations[$selected_lang]['category']; ?></th>
        <th><?php echo $translations[$selected_lang]['amount']; ?></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($expense_categories as $i => $cat): ?>
      <tr>
        <td><?php echo $cat; ?></td>
        <td><?php echo number_format($expense_amounts[$i], 2); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="mt-4 d-flex justify-content-between">
    <button class="btn btn-primary" onclick="window.print()"><?php echo $translations[$selected_lang]['print_report']; ?></button>
    <a href="download_pdf.php?month=<?php echo $month; ?>&year=<?php echo $year; ?>&lang=<?php echo $selected_lang; ?>" class="btn btn-danger"><?php echo $translations[$selected_lang]['download_pdf']; ?></a>
  </div>

  <p class="text-muted mt-4"><?php echo $translations[$selected_lang]['footer_text']; ?></p>
</div>

<script>
const incomeCtx = document.getElementById('incomeChart');
new Chart(incomeCtx, {
  type: 'pie',
  data: {
    labels: <?php echo json_encode($income_categories); ?>,
    datasets: [{ data: <?php echo json_encode($income_amounts); ?>,
      backgroundColor: ['#4CAF50','#2196F3','#FFC107','#FF5722','#9C27B0'] }]
  }
});

const expenseCtx = document.getElementById('expenseChart');
new Chart(expenseCtx, {
  type: 'pie',
  data: {
    labels: <?php echo json_encode($expense_categories); ?>,
    datasets: [{ data: <?php echo json_encode($expense_amounts); ?>,
      backgroundColor: ['#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF'] }]
  }
});
</script>
</body>
</html>
