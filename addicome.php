<?php
session_start();
require_once __DIR__ . '/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Check user exists
$stmt = $conn->prepare("SELECT id FROM user WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die("User not found. Please login again.");
}
$stmt->close();

$current_month = intval(date('m'));
$current_year  = intval(date('Y'));

$message = "";
$savings_percentage = 20; // Default 20%

/* -------------------- ADD NEW INCOME + EXPENSES -------------------- */
if (isset($_POST['add_finance'])) {
    $income_amount = floatval($_POST['income_amount']);
    $income_source = trim($_POST['income_source']);
    $income_date   = $_POST['income_date'];
    $savings_percentage = isset($_POST['savings_percentage']) 
        ? intval($_POST['savings_percentage']) : 20;
    $expense_categories = $_POST['expense_category'] ?? [];

    if ($income_amount <= 0) {
        $message = "<div class='alert alert-danger glass'>Income must be greater than zero.</div>";
    } elseif (empty($income_date)) {
        $message = "<div class='alert alert-danger glass'>Please select a valid date.</div>";
    } elseif ($savings_percentage < 0 || $savings_percentage > 100) {
        $message = "<div class='alert alert-danger glass'>Savings percentage must be between 0–100.</div>";
    } else {
        $savings_amount = $income_amount * ($savings_percentage / 100);
        $amount_to_distribute = $income_amount - $savings_amount;

        $categories = array_filter(array_map('trim', $expense_categories));
        $equal_amount = (count($categories) > 0) ? ($amount_to_distribute / count($categories)) : 0;

        $conn->begin_transaction();
        try {
            // Insert income
            $stmt = $conn->prepare("INSERT INTO incom (user_id, amount, source, date) VALUES (?,?,?,?)");
            $stmt->bind_param("idss", $user_id, $income_amount, $income_source, $income_date);
            if (!$stmt->execute()) throw new Exception("Income insert failed: " . $stmt->error);

            // Insert savings
            $stmt = $conn->prepare("INSERT INTO expss (user_id, amount, category, date, is_savings) VALUES (?,?,?,?,1)");
            $savings_cat = "Savings";
            $stmt->bind_param("idss", $user_id, $savings_amount, $savings_cat, $income_date);
            if (!$stmt->execute()) throw new Exception("Savings insert failed: " . $stmt->error);

            // Insert distributed expenses
            if ($equal_amount > 0) {
                $stmt = $conn->prepare("INSERT INTO expss (user_id, amount, category, date, is_savings) VALUES (?,?,?,?,0)");
                foreach ($categories as $cat) {
                    $stmt->bind_param("idss", $user_id, $equal_amount, $cat, $income_date);
                    if (!$stmt->execute()) throw new Exception("Expense insert failed: " . $stmt->error);
                }
            }

            $conn->commit();
            $message = "<div class='alert alert-success glass'>✅ Income & expenses added!<br>
                        Savings ({$savings_percentage}%): Rs. " . number_format($savings_amount, 2) . "<br>
                        Each category: Rs. " . number_format($equal_amount, 2) . "</div>";
        } catch (Exception $e) {
            $conn->rollback();
            $message = "<div class='alert alert-danger glass'>❌ Error: " . $e->getMessage() . "</div>";
        }
    }
}

/* -------------------- FETCH RECENT DATA -------------------- */
$income_result = $conn->query("SELECT * FROM incom WHERE user_id=$user_id ORDER BY date DESC, created_at DESC LIMIT 5");
$expense_result = $conn->query("SELECT * FROM expss WHERE user_id=$user_id AND (is_savings=0 OR is_savings IS NULL) ORDER BY date DESC, created_at DESC LIMIT 5");

/* -------------------- CALCULATE TOTALS -------------------- */
$total_income  = $conn->query("SELECT SUM(amount) as total FROM incom WHERE user_id=$user_id AND MONTH(date)=$current_month AND YEAR(date)=$current_year")->fetch_assoc()['total'] ?? 0;
$total_expense = $conn->query("SELECT SUM(amount) as total FROM expss WHERE user_id=$user_id AND (is_savings=0 OR is_savings IS NULL) AND MONTH(date)=$current_month AND YEAR(date)=$current_year")->fetch_assoc()['total'] ?? 0;
$total_savings = $conn->query("SELECT SUM(amount) as total FROM expss WHERE user_id=$user_id AND is_savings=1 AND MONTH(date)=$current_month AND YEAR(date)=$current_year")->fetch_assoc()['total'] ?? 0;
$net_savings   = $total_income - $total_expense;

// Current month aur year (default)
$month = date('n');  // 1–12
$year = date('Y');   // 2025

// Agar user ne filter form se select kiya ho
if (isset($_POST['month'])) {
    $month = (int) $_POST['month'];
}
if (isset($_POST['year'])) {
    $year = (int) $_POST['year'];
}

// Current logged-in user
$user_id = $_SESSION['user_id'];

// Total Income
$sql_income = $conn->prepare("SELECT IFNULL(SUM(amount),0) as total FROM incom WHERE user_id = ? AND YEAR(date) = ? AND MONTH(date) = ?");
$sql_income->bind_param("iii", $user_id, $year, $month);
$sql_income->execute();
$res_income = $sql_income->get_result()->fetch_assoc();
$total_income = $res_income['total'];

// Total Expenses
$sql_expense = $conn->prepare("SELECT IFNULL(SUM(amount),0) as total FROM expss WHERE user_id = ? AND YEAR(date) = ? AND MONTH(date) = ?");
$sql_expense->bind_param("iii", $user_id, $year, $month);
$sql_expense->execute();
$res_expense = $sql_expense->get_result()->fetch_assoc();
$total_expense = $res_expense['total'];

// Total Savings
$total_savings = $total_income - $total_expense;

// Net Savings
$net_savings = $total_income - $total_expense;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title data-translate="page_title">Finance ERP - Income & Expense Planner</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #0047AB;
      --primary-dark: #003366;
      --secondary: #228B22;
      --accent: #4cc9f0;
      --success: #43e97b;
      --warning: #f4a261;
      --danger: #e63946;
      --light: rgba(255, 255, 255, 0.1);
      --dark: rgba(0, 0, 0, 0.2);
      --glass-bg: rgba(255, 255, 255, 0.1);
      --glass-border: rgba(255, 255, 255, 0.2);
      --glass-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      --sidebar-width: 280px;
      --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(-45deg, var(--primary), var(--primary-dark), var(--secondary), var(--accent), var(--success));
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
      min-height: 100vh;
      color: #fff;
      overflow-x: hidden;
      padding-bottom: 2rem;
    }
    
    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    
    .glass {
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--glass-border);
      box-shadow: var(--glass-shadow);
      border-radius: 15px;
    }
    
    .sidebar {
      width: var(--sidebar-width);
      min-height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      padding-top: 100px;
      z-index: 1000;
      transition: var(--transition);
      transform: translateX(0);
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-right: 1px solid var(--glass-border);
      box-shadow: var(--glass-shadow);
    }
    .sidebar-header {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      padding: 25px;
      text-align: center;
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--glass-border);
      color: #fff;
      font-weight: 600;
    }
    
    .sidebar a {
      color: #fff;
      text-decoration: none;
      display: flex;
      align-items: center;
      padding: 0 25px;
      margin: 8px 20px;
      border-radius: 12px;
      transition: var(--transition);
      height: 55px;
      position: relative;
      overflow: hidden;
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
    }
    
    .sidebar a::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: var(--transition);
    }
    
    .sidebar a:hover::before {
      left: 100%;
    }
    
    .sidebar a:hover {
      background: rgba(255, 255, 255, 0.15);
      transform: translateX(8px) scale(1.02);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
      color: #fff;
    }
    
    .sidebar a.active {
      background: linear-gradient(135deg, var(--accent), var(--success));
      color: #fff;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      font-weight: 500;
      transform: translateX(5px);
      border: 1px solid var(--glass-border);
    }
    
    .sidebar a.active::after {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 4px;
      background: linear-gradient(to bottom, var(--accent), var(--success));
      border-radius: 0 4px 4px 0;
    }
    
    .sidebar i {
      width: 28px;
      margin-right: 15px;
      font-size: 18px;
      transition: var(--transition);
    }
    
    .sidebar a.active i,
    .sidebar a:hover i {
      transform: scale(1.2) rotate(5deg);
      filter: drop-shadow(0 0 8px rgba(255, 255, 255, 0.5));
    }

    /* Language Selector */
    .language-selector {
            position: relative;
        }

        .language-selector select {
            appearance: none;
            padding: 10px 40px 10px 15px;
            border-radius: 12px;
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            color: #fff;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            outline: none;
            transition: var(--transition);
            width: 200px;
        }

        .language-selector select:hover {
            border-color: var(--accent);
            box-shadow: 0 0 15px rgba(76, 201, 240, 0.6);
            background: rgba(255, 255, 255, 0.15);
        }

        .language-selector select:focus {
            border-color: var(--success);
            box-shadow: 0 0 20px rgba(67, 233, 123, 0.6);
        }

        .language-selector::after {
            content: '\f078';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #fff;
            pointer-events: none;
        }

        .language-selector select option {
            background: var(--primary-dark);
            color: #fff;
            padding: 10px;
            font-size: 0.95rem;
        }
    
    /* Navbar Styling */
    .navbar {
      padding: 15px 25px;
      height: 80px;
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--glass-border);
      box-shadow: var(--glass-shadow);
    }
    
    .navbar-brand {
      font-weight: 700;
      color: #fff !important;
      font-size: 1.6rem;
      display: flex;
      align-items: center;
      transition: var(--transition);
    }
    
    .navbar-brand:hover {
      transform: scale(1.05);
      filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));
    }
    
    .navbar-brand i {
      background: linear-gradient(45deg, var(--accent), var(--success));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-right: 12px;
      animation: pulse 2s ease-in-out infinite;
    }
    
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }
     /* Filter Form */
     .filter-form {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 12px;
      margin: 20px 0;
    }
    
    .filter-form select {
      padding: 8px 12px;
      border-radius: 12px;
      border: 1px solid var(--glass-border);
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      color: #fff;
      font-size: 15px;
      cursor: pointer;
      transition: var(--transition);
    }
    
    .filter-form select:hover,
    .filter-form select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 8px rgba(0, 71, 171, 0.3);
      background: rgba(255, 255, 255, 0.15);
      outline: none;
    }
    
    .filter-form button {
      padding: 8px 18px;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      color: #fff;
      border-radius: 12px;
      font-size: 15px;
      cursor: pointer;
      transition: var(--transition);
    }
    
    .filter-form button:hover {
      background: linear-gradient(135deg, var(--primary-dark), var(--primary));
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0, 71, 171, 0.3);
    }
    
    

    
    .content {
      margin-left: calc(var(--sidebar-width) + 30px);
      padding: 40px;
      padding-top: 110px;
      transition: var(--transition);
    }
    
    .navbar {
      padding: 15px 25px;
      height: 80px;
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--glass-border);
      box-shadow: var(--glass-shadow);
    }
    
    .btn {
      border-radius: 12px;
      font-weight: 600;
      padding: 0.8rem 2rem;
      transition: var(--transition);
      border: 1px solid var(--glass-border);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.6rem;
      position: relative;
      overflow: hidden;
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      color: #fff;
    }
    
    .stat-card {
      border-radius: 15px;
      border: 1px solid var(--glass-border);
      padding: 1.5rem;
      margin-bottom: 2rem;
      transition: var(--transition);
      position: relative;
      animation: slideInUp 0.8s ease-out;
      animation-fill-mode: both;
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      box-shadow: var(--glass-shadow);
    }
    
    .header {
      color: #fff;
      padding: 2rem;
      margin-bottom: 2.5rem;
      border-radius: 15px;
      position: relative;
      overflow: hidden;
      animation: slideInDown 0.8s ease-out;
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--glass-border);
      box-shadow: var(--glass-shadow);
    }
    
    @media (max-width: 992px) {
      .sidebar {
        transform: translateX(-100%);
        width: 80px;
      }
      
      .sidebar:hover {
        transform: translateX(0);
        width: var(--sidebar-width);
      }
      
      .content {
        margin-left: 100px;
      }
    }
    
    @media (max-width: 768px) {
      .sidebar {
        width: 0;
        padding-top: 80px;
      }
      
      .content {
        margin-left: 20px;
        padding: 20px;
        padding-top: 90px;
      }
    }
  </style>
</head>

<body>

<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top glass">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">
      <i class="fas fa-chart-line"></i> <span data-translate="navbar_brand">Finance ERP</span>
    </a>
    <div class="d-flex align-items-center">
      <div class="language-selector me-3">
        <select id="languageSelect" onchange="changeLanguage()">
          <option value="en">English</option>
          <option value="ur">Urdu</option>
          <option value="ar">Arabic</option>
          <option value="es">Spanish</option>
          <option value="fr">French</option>
          <option value="de">German</option>
          <option value="zh">Chinese</option>
          <option value="hi">Hindi</option>
          <option value="pt">Portuguese</option>
          <option value="ru">Russian</option>
          <option value="ja">Japanese</option>
          <option value="tr">Turkish</option>
          <option value="it">Italian</option>
          <option value="ko">Korean</option>
          <option value="nl">Dutch</option>
          <option value="pl">Polish</option>
          <option value="sv">Swedish</option>
          <option value="fi">Finnish</option>
          <option value="da">Danish</option>
          <option value="no">Norwegian</option>
        </select>
      </div>
      <a href="profile.php" class="btn btn-outline-primary btn-sm me-2">
        <i class="fas fa-user"></i> <span data-translate="profile">Profile</span>
      </a>
      <a href="logout.php" class="btn btn-danger btn-sm">
        <i class="fas fa-sign-out-alt"></i> <span data-translate="logout">Logout</span>
      </a>
    </div>
  </div>
</nav>

<!-- Sidebar -->
<div class="sidebar glass">
  <div class="sidebar-header">
    <h5 class="mb-0" data-translate="navigation_menu">Navigation Menu</h5>
  </div>
  <a href="dashboard.php">
    <i class="fas fa-home"></i> <span data-translate="dashboard">Dashboard</span>
  </a>
  <a href="income.php" class="active">
    <i class="fas fa-money-bill-wave"></i> <span data-translate="income_expense">Income + Shopping Plan</span>
  </a>
  <a href="add-income.php">
    <i class="fas fa-plus-circle"></i> <span data-translate="add_income">Add Income</span>
  </a>
  <a href="budget.php">
    <i class="fas fa-chart-pie"></i> <span data-translate="budget">Budget</span>
  </a>
  <a href="reports.php">
    <i class="fas fa-file-alt"></i> <span data-translate="reports">Reports</span>
  </a>
  <a href="reminders.php">
    <i class="fas fa-bell"></i> <span data-translate="reminders">Reminders</span>
  </a>
  <a href="profile.php">
    <i class="fas fa-user-circle"></i> <span data-translate="profile">Profile</span>
  </a>
</div>

<!-- Page Content -->
<div class="content">
  <div class="container py-4">
    <!-- Header -->
    <div class="header glass">
      <h1 class="page-title"><i class="fas fa-money-bill-wave me-2"></i> <span data-translate="page_title">Income & Expense Planner</span></h1>
      <p class="page-subtitle" data-translate="page_subtitle">Plan your income and expenses to maximize savings</p>
    </div>

    <?php echo $message; ?>

    <!-- Stats -->
    <div class="row stats-row">
      <div class="col-md-3 mb-3">
        <div class="stat-card glass">
          <div class="icon-wrapper"><i class="fas fa-wallet"></i></div>
          <div class="stat-value">Rs. <?php echo number_format($total_income, 2); ?></div>
          <div class="stat-label" data-translate="total_income">Total Income (<?php echo "$month-$year"; ?>)</div>
        </div>
      </div>
      <div class="col-md-3 mb-3">
        <div class="stat-card glass">
          <div class="icon-wrapper"><i class="fas fa-receipt"></i></div>
          <div class="stat-value">Rs. <?php echo number_format($total_expense, 2); ?></div>
          <div class="stat-label" data-translate="total_expenses">Total Expenses (<?php echo "$month-$year"; ?>)</div>
        </div>
      </div>
      <div class="col-md-3 mb-3">
        <div class="stat-card glass">
          <div class="icon-wrapper"><i class="fas fa-piggy-bank"></i></div>
          <div class="stat-value">Rs. <?php echo number_format($total_savings, 2); ?></div>
          <div class="stat-label" data-translate="total_savings">Total Savings (<?php echo "$month-$year"; ?>)</div>
        </div>
      </div>
      <div class="col-md-3 mb-3">
        <div class="stat-card glass">
          <div class="icon-wrapper"><i class="fas fa-chart-line"></i></div>
          <div class="stat-value">Rs. <?php echo number_format($net_savings, 2); ?></div>
          <div class="stat-label" data-translate="net_savings">Net Savings (<?php echo "$month-$year"; ?>)</div>
        </div>
      </div>
    </div>

    <!-- Filter Form -->
    <form class="filter-form" method="POST">
      <select name="month">
        <?php for ($m=1; $m<=12; $m++): ?>
          <option value="<?php echo $m; ?>" <?php if ($m==$month) echo "selected"; ?>>
            <?php echo date("F", mktime(0,0,0,$m,1)); ?>
          </option>
        <?php endfor; ?>
      </select>
      <select name="year">
        <?php for ($y=2020; $y<=2030; $y++): ?>
          <option value="<?php echo $y; ?>" <?php if ($y==$year) echo "selected"; ?>>
            <?php echo $y; ?>
          </option>
        <?php endfor; ?>
      </select>
      <button type="submit" data-translate="filter">Filter</button>
    </form>

    <!-- Finance Form -->
    <div class="card glass">
      <div class="card-header">
        <i class="fas fa-plus-circle me-2"></i>
        <span data-translate="add_income_expenses">Add Income & Plan Expenses</span>
      </div>
      <div class="card-body">
        <form method="post" id="financeForm">
          <!-- Income Section -->
          <h4 class="mb-4"><i class="fas fa-money-bill-wave text-success me-2"></i> <span data-translate="income_details">Income Details</span></h4>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label" data-translate="income_amount">Income Amount (PKR)</label>
              <input type="number" id="income_amount" name="income_amount" class="form-control" required 
                    step="0.01" min="0" oninput="calculateDistribution()">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label" data-translate="income_source">Income Source</label>
              <input type="text" name="income_source" class="form-control" placeholder="Salary, Business, etc.">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label" data-translate="date">Date</label>
              <input type="date" name="income_date" class="form-control" required 
                    value="<?php echo date('Y-m-d'); ?>">
            </div>
          </div>
          
          <hr class="my-4">
          
          <!-- Savings Section -->
          <h4 class="mb-4"><i class="fas fa-piggy-bank text-warning me-2"></i> <span data-translate="savings_plan">Savings Plan</span></h4>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label" data-translate="savings_percentage">Savings Percentage</label>
              <div class="input-group">
                <input type="number" id="savings_percentage" name="savings_percentage" class="form-control savings-input" 
                      min="0" max="100" value="<?php echo $savings_percentage; ?>" oninput="calculateDistribution()">
                <span class="input-group-text">%</span>
              </div>
              <div class="form-text" data-translate="savings_percentage_note">Percentage of income to save before allocating to expenses</div>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" data-translate="savings_amount">Savings Amount</label>
              <div class="form-control-plaintext">
                <strong>Rs. <span id="savings_amount_display">0.00</span></strong>
              </div>
            </div>
          </div>
          
          <hr class="my-4">
          
          <!-- Expenses Section -->
          <h4 class="mb-4"><i class="fas fa-shopping-cart text-danger me-2"></i> <span data-translate="expense_planning">Expense Planning</span></h4>
          <p class="text-muted" data-translate="expense_planning_note">Enter expense categories only. The system will automatically distribute your remaining income equally across all categories after savings.</p>
          
          <div id="expensesContainer">
            <div class="expense-row">
              <div class="row">
                <div class="col-md-10 mb-2">
                  <label class="form-label" data-translate="expense_category">Expense Category</label>
                  <input type="text" name="expense_category[]" class="form-control" placeholder="Groceries, Rent, Utilities, etc." oninput="calculateDistribution()">
                </div>
                <div class="col-md-2 mb-2 d-flex align-items-end">
                  <button type="button" class="btn btn-danger btn-sm mt-2" onclick="removeExpense(this)"><i class="fas fa-times"></i></button>
                </div>
                <div class="col-12">
                  <div class="calculated-amount-display">
                    <small data-translate="allocated_amount">Allocated Amount: Rs. <span class="calculated-amount">0.00</span></small>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <button type="button" class="btn btn-secondary mt-2" onclick="addExpenseField()">
            <i class="fas fa-plus me-1"></i> <span data-translate="add_category">Add Another Category</span>
          </button>
          
          <!-- Calculation Results -->
          <div class="row mt-4">
            <div class="col-md-4">
              <div class="expense-total">
                <span data-translate="total_expenses">Total Expenses</span>: Rs. <span id="totalExpenses">0.00</span>
              </div>
            </div>
            <div class="col-md-4">
              <div class="savings-display">
                <span data-translate="planned_savings">Planned Savings</span>: Rs. <span id="plannedSavings">0.00</span>
              </div>
            </div>
            <div class="col-md-4">
              <div class="bg-info text-white p-3 rounded-3 text-center">
                <strong><span data-translate="remaining">Remaining</span>: Rs. <span id="remainingAmount">0.00</span></strong>
              </div>
            </div>
          </div>
          
          <!-- Expense Category Breakdown -->
          <div class="category-breakdown mt-4" id="categoryBreakdown" style="display: none;">
            <h5><i class="fas fa-chart-pie me-2"></i> <span data-translate="expense_breakdown">Expense Breakdown by Category</span></h5>
            <div id="breakdownContent"></div>
          </div>

          <div class="d-flex gap-2 mt-4">
            <button type="submit" name="add_finance" class="btn btn-success">
              <i class="fas fa-save me-1"></i> <span data-translate="save_income_expenses">Save Income & Expenses</span>
            </button>
            <button type="reset" class="btn btn-secondary" onclick="setTimeout(calculateDistribution, 100)">
              <i class="fas fa-redo me-1"></i> <span data-translate="reset_form">Reset Form</span>
            </button>
          </div>
        </form>
      </div>
    </div>
    <br>
    <br>
    <br>

    <!-- Recent Transactions -->
    <div class="row">
      <div class="col-md-6">
        <div class="card glass">
          <div class="card-header"><i class="fas fa-history me-2"></i> <span data-translate="recent_income">Recent Income</span></div>
          <div class="card-body table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th data-translate="amount">Amount</th>
                  <th data-translate="source">Source</th>
                  <th data-translate="date">Date</th>
                </tr>
              </thead>
              <tbody>
              <?php if($income_result && $income_result->num_rows > 0): ?>
                <?php while($row = $income_result->fetch_assoc()): ?>
                  <tr>
                    <td class="amount-positive">Rs. <?php echo number_format($row['amount'],2); ?></td>
                    <td><?php echo $row['source'] ?: '<span class="text-muted">N/A</span>'; ?></td>
                    <td><?php echo date("M j, Y", strtotime($row['date'])); ?></td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="3" class="text-center" data-translate="no_income_records">No income records found</td></tr>
              <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      
      <div class="col-md-6">
        <div class="card glass">
          <div class="card-header"><i class="fas fa-history me-2"></i> <span data-translate="recent_expenses">Recent Expenses</span></div>
          <div class="card-body table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th data-translate="amount">Amount</th>
                  <th data-translate="category">Category</th>
                  <th data-translate="date">Date</th>
                </tr>
              </thead>
              <tbody>
              <?php if($expense_result && $expense_result->num_rows > 0): ?>
                <?php while($row = $expense_result->fetch_assoc()): ?>
                  <tr>
                    <td class="amount-negative">Rs. <?php echo number_format($row['amount'],2); ?></td>
                    <td><?php echo $row['category'] ?: '<span class="text-muted">N/A</span>'; ?></td>
                    <td><?php echo date("M j, Y", strtotime($row['date'])); ?></td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="3" class="text-center" data-translate="no_expense_records">No expense records found</td></tr>
              <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// 20 Languages Translation Data
const translations = {
  en: {
    page_title: "Finance ERP - Income & Expense Planner",
    navbar_brand: "Finance ERP",
    profile: "Profile",
    logout: "Logout",
    navigation_menu: "Navigation Menu",
    dashboard: "Dashboard",
    income_expense: "Income + Shopping Plan",
    add_income: "Add Income",
    budget: "Budget",
    reports: "Reports",
    reminders: "Reminders",
    page_subtitle: "Plan your income and expenses to maximize savings",
    total_income: "Total Income",
    total_expenses: "Total Expenses",
    total_savings: "Total Savings",
    net_savings: "Net Savings",
    filter: "Filter",
    add_income_expenses: "Add Income & Plan Expenses",
    income_details: "Income Details",
    income_amount: "Income Amount (PKR)",
    income_source: "Income Source",
    date: "Date",
    savings_plan: "Savings Plan",
    savings_percentage: "Savings Percentage",
    savings_percentage_note: "Percentage of income to save before allocating to expenses",
    savings_amount: "Savings Amount",
    expense_planning: "Expense Planning",
    expense_planning_note: "Enter expense categories only. The system will automatically distribute your remaining income equally across all categories after savings.",
    expense_category: "Expense Category",
    allocated_amount: "Allocated Amount: Rs.",
    add_category: "Add Another Category",
    planned_savings: "Planned Savings",
    remaining: "Remaining",
    expense_breakdown: "Expense Breakdown by Category",
    recent_income: "Recent Income",
    amount: "Amount",
    source: "Source",
    no_income_records: "No income records found",
    recent_expenses: "Recent Expenses",
    category: "Category",
    no_expense_records: "No expense records found",
    save_income_expenses: "Save Income & Expenses",
    reset_form: "Reset Form"
  },
  ur: {
    page_title: "فنانس ERP - آمدنی اور اخراجات کا پلانر",
    navbar_brand: "فنانس ERP",
    profile: "پروفائل",
    logout: "لاگ آؤٹ",
    navigation_menu: "نیویگیشن مینو",
    dashboard: "ڈیش بورڈ",
    income_expense: "آمدنی + خریداری کا منصوبہ",
    add_income: "آمدنی شامل کریں",
    budget: "بجٹ",
    reports: "رپورٹس",
    reminders: "یاد دہانیاں",
    page_subtitle: "اپنی آمدنی اور اخراجات کی منصوبہ بندی کریں تاکہ بچت کو زیادہ سے زیادہ کیا جا سکے",
    total_income: "کل آمدنی",
    total_expenses: "کل اخراجات",
    total_savings: "کل بچت",
    net_savings: "خالص بچت",
    filter: "فلٹر",
    add_income_expenses: "آمدنی شامل کریں اور اخراجات کی منصوبہ بندی کریں",
    income_details: "آمدنی کی تفصیلات",
    income_amount: "آمدنی کی رقم (پاکستانی روپے)",
    income_source: "آمدنی کا ذریعہ",
    date: "تاریخ",
    savings_plan: "بچت کا منصوبہ",
    savings_percentage: "بچت کا فیصد",
    savings_percentage_note: "آمدنی کا فیصد جو اخراجات کے لئے مختص کرنے سے پہلے بچایا جائے",
    savings_amount: "بچت کی رقم",
    expense_planning: "اخراجات کی منصوبہ بندی",
    expense_planning_note: "صرف اخراجات کے زمرے درج کریں۔ سسٹم خود بخود آپ کی باقی ماندہ آمدنی کو بچت کے بعد تمام زمروں میں برابر تقسیم کرے گا۔",
    expense_category: "اخراجات کا زمرہ",
    allocated_amount: "مختص رقم: روپے",
    add_category: "ایک اور زمرہ شامل کریں",
    planned_savings: "منصوبہ بند بچت",
    remaining: "باقی",
    expense_breakdown: "زمرہ کے لحاظ سے اخراجات کی تقسیم",
    recent_income: "حالیہ آمدنی",
    amount: "رقم",
    source: "ذریعہ",
    no_income_records: "آمدنی کے کوئی ریکارڈ نہیں ملے",
    recent_expenses: "حالیہ اخراجات",
    category: "زمرہ",
    no_expense_records: "اخراجات کے کوئی ریکارڈ نہیں ملے",
    save_income_expenses: "آمدنی اور اخراجات محفوظ کریں",
    reset_form: "فارم دوبارہ ترتیب دیں"
  },
  ar: {
    page_title: "ERP المالية - مخطط الدخل والمصروفات",
    navbar_brand: "ERP المالية",
    profile: "الملف الشخصي",
    logout: "تسجيل الخروج",
    navigation_menu: "قائمة التنقل",
    dashboard: "لوحة التحكم",
    income_expense: "الدخل + خطة التسوق",
    add_income: "إضافة دخل",
    budget: "الميزانية",
    reports: "التقارير",
    reminders: "التذكيرات",
    page_subtitle: "خطط لدخلك ومصروفاتك لتعظيم المدخرات",
    total_income: "إجمالي الدخل",
    total_expenses: "إجمالي المصروفات",
    total_savings: "إجمالي المدخرات",
    net_savings: "صافي المدخرات",
    filter: "تصفية",
    add_income_expenses: "إضافة الدخل وتخطيط المصروفات",
    income_details: "تفاصيل الدخل",
    income_amount: "مبلغ الدخل (روبية باكستانية)",
    income_source: "مصدر الدخل",
    date: "التاريخ",
    savings_plan: "خطة الادخار",
    savings_percentage: "نسبة الادخار",
    savings_percentage_note: "نسبة الدخل التي يجب ادخارها قبل تخصيصها للمصروفات",
    savings_amount: "مبلغ الادخار",
    expense_planning: "تخطيط المصروفات",
    expense_planning_note: "أدخل فئات المصروفات فقط. سيقوم النظام تلقائياً بتوزيع دخلك المتبقي بالتساوي على جميع الفئات بعد الادخار.",
    expense_category: "فئة المصروفات",
    allocated_amount: "المبلغ المخصص: روبية",
    add_category: "إضافة فئة أخرى",
    planned_savings: "المدخرات المخطط لها",
    remaining: "المتبقي",
    expense_breakdown: "تفصيل المصروفات حسب الفئة",
    recent_income: "الدخل الحديث",
    amount: "المبلغ",
    source: "المصدر",
    no_income_records: "لم يتم العثور على سجلات دخل",
    recent_expenses: "المصروفات الحديثة",
    category: "الفئة",
    no_expense_records: "لم يتم العثور على سجلات مصروفات",
    save_income_expenses: "حفظ الدخل والمصروفات",
    reset_form: "إعادة تعيين النموذج"
  },
  es: {
    page_title: "ERP Financiero - Planificador de Ingresos y Gastos",
    navbar_brand: "ERP Financiero",
    profile: "Perfil",
    logout: "Cerrar sesión",
    navigation_menu: "Menú de Navegación",
    dashboard: "Tablero",
    income_expense: "Ingresos + Plan de Compras",
    add_income: "Agregar Ingresos",
    budget: "Presupuesto",
    reports: "Informes",
    reminders: "Recordatorios",
    page_subtitle: "Planifica tus ingresos y gastos para maximizar tus ahorros",
    total_income: "Ingresos Totales",
    total_expenses: "Gastos Totales",
    total_savings: "Ahorros Totales",
    net_savings: "Ahorros Netos",
    filter: "Filtrar",
    add_income_expenses: "Agregar Ingresos y Planificar Gastos",
    income_details: "Detalles de Ingresos",
    income_amount: "Monto de Ingresos (PKR)",
    income_source: "Fuente de Ingresos",
    date: "Fecha",
    savings_plan: "Plan de Ahorros",
    savings_percentage: "Porcentaje de Ahorro",
    savings_percentage_note: "Porcentaje de ingresos a ahorrar antes de asignar a gastos",
    savings_amount: "Monto de Ahorros",
    expense_planning: "Planificación de Gastos",
    expense_planning_note: "Ingresa solo las categorías de gastos. El sistema distribuirá automáticamente tus ingresos restantes de manera equitativa entre todas las categorías después de los ahorros.",
    expense_category: "Categoría de Gastos",
    allocated_amount: "Monto Asignado: Rs.",
    add_category: "Agregar Otra Categoría",
    planned_savings: "Ahorros Planificados",
    remaining: "Restante",
    expense_breakdown: "Desglose de Gastos por Categoría",
    recent_income: "Ingresos Recientes",
    amount: "Monto",
    source: "Fuente",
    no_income_records: "No se encontraron registros de ingresos",
    recent_expenses: "Gastos Recientes",
    category: "Categoría",
    no_expense_records: "No se encontraron registros de gastos",
    save_income_expenses: "Guardar Ingresos y Gastos",
    reset_form: "Restablecer Formulario"
  },
  fr: {
    page_title: "ERP Financier - Planificateur de Revenus et Dépenses",
    navbar_brand: "ERP Financier",
    profile: "Profil",
    logout: "Déconnexion",
    navigation_menu: "Menu de Navigation",
    dashboard: "Tableau de bord",
    income_expense: "Revenus + Plan d'Achat",
    add_income: "Ajouter un Revenu",
    budget: "Budget",
    reports: "Rapports",
    reminders: "Rappels",
    page_subtitle: "Planifiez vos revenus et dépenses pour maximiser vos économies",
    total_income: "Revenu Total",
    total_expenses: "Dépenses Totales",
    total_savings: "Économies Totales",
    net_savings: "Économies Netes",
    filter: "Filtrer",
    add_income_expenses: "Ajouter un Revenu et Planifier les Dépenses",
    income_details: "Détails du Revenu",
    income_amount: "Montant du Revenu (PKR)",
    income_source: "Source de Revenu",
    date: "Date",
    savings_plan: "Plan d'Épargne",
    savings_percentage: "Pourcentage d'Épargne",
    savings_percentage_note: "Pourcentage du revenu à épargner avant d'affecter aux dépenses",
    savings_amount: "Montant de l'Épargne",
    expense_planning: "Planification des Dépenses",
    expense_planning_note: "Entrez uniquement les catégories de dépenses. Le système distribuera automatiquement votre revenu restant équitablement entre toutes les catégories après l'épargne.",
    expense_category: "Catégorie de Dépense",
    allocated_amount: "Montant Alloué: Rs.",
    add_category: "Ajouter une Autre Catégorie",
    planned_savings: "Économies Planifiées",
    remaining: "Restant",
    expense_breakdown: "Répartition des Dépenses par Catégorie",
    recent_income: "Revenus Récents",
    amount: "Montant",
    source: "Source",
    no_income_records: "Aucun enregistrement de revenu trouvé",
    recent_expenses: "Dépenses Récentes",
    category: "Catégorie",
    no_expense_records: "Aucun enregistrement de dépense trouvé",
    save_income_expenses: "Enregistrer les Revenus et Dépenses",
    reset_form: "Réinitialiser le Formulaire"
  },
  de: {
    page_title: "Finanz-ERP - Einnahmen- und Ausgabenplaner",
    navbar_brand: "Finanz-ERP",
    profile: "Profil",
    logout: "Abmelden",
    navigation_menu: "Navigationsmenü",
    dashboard: "Dashboard",
    income_expense: "Einkommen + Einkaufsplan",
    add_income: "Einkommen hinzufügen",
    budget: "Budget",
    reports: "Berichte",
    reminders: "Erinnerungen",
    page_subtitle: "Planen Sie Ihre Einnahmen und Ausgaben, um Ersparnisse zu maximieren",
    total_income: "Gesamteinnahmen",
    total_expenses: "Gesamtausgaben",
    total_savings: "Gesamtersparnisse",
    net_savings: "Nettoersparnisse",
    filter: "Filtern",
    add_income_expenses: "Einnahmen hinzufügen und Ausgaben planen",
    income_details: "Einkommensdetails",
    income_amount: "Einkommensbetrag (PKR)",
    income_source: "Einkommensquelle",
    date: "Datum",
    savings_plan: "Sparplan",
    savings_percentage: "Sparprozentsatz",
    savings_percentage_note: "Prozentsatz des Einkommens, der vor der Zuweisung zu Ausgaben gespart werden soll",
    savings_amount: "Sparbetrag",
    expense_planning: "Ausgabenplanung",
    expense_planning_note: "Geben Sie nur Ausgabenkategorien ein. Das System verteilt Ihr verbleibendes Einkommen nach dem Sparen automatisch gleichmäßig auf alle Kategorien.",
    expense_category: "Ausgabenkategorie",
    allocated_amount: "Zugewiesener Betrag: Rs.",
    add_category: "Weitere Kategorie hinzufügen",
    planned_savings: "Geplante Ersparnisse",
    remaining: "Verbleibend",
    expense_breakdown: "Ausgabenaufschlüsselung nach Kategorie",
    recent_income: "Aktuelle Einnahmen",
    amount: "Betrag",
    source: "Quelle",
    no_income_records: "Keine Einkommensaufzeichnungen gefunden",
    recent_expenses: "Aktuelle Ausgaben",
    category: "Kategorie",
    no_expense_records: "Keine Ausgabenaufzeichnungen gefunden",
    save_income_expenses: "Einnahmen und Ausgaben speichern",
    reset_form: "Formular zurücksetzen"
  },
  zh: {
    page_title: "财务ERP - 收入和支出计划器",
    navbar_brand: "财务ERP",
    profile: "个人资料",
    logout: "退出登录",
    navigation_menu: "导航菜单",
    dashboard: "仪表板",
    income_expense: "收入 + 购物计划",
    add_income: "添加收入",
    budget: "预算",
    reports: "报告",
    reminders: "提醒",
    page_subtitle: "规划您的收入和支出以最大化储蓄",
    total_income: "总收入",
    total_expenses: "总支出",
    total_savings: "总储蓄",
    net_savings: "净储蓄",
    filter: "筛选",
    add_income_expenses: "添加收入和计划支出",
    income_details: "收入详情",
    income_amount: "收入金额 (巴基斯坦卢比)",
    income_source: "收入来源",
    date: "日期",
    savings_plan: "储蓄计划",
    savings_percentage: "储蓄百分比",
    savings_percentage_note: "在分配支出之前要储蓄的收入百分比",
    savings_amount: "储蓄金额",
    expense_planning: "支出规划",
    expense_planning_note: "仅输入支出类别。系统将在储蓄后自动将您的剩余收入平均分配到所有类别。",
    expense_category: "支出类别",
    allocated_amount: "分配金额: 卢比",
    add_category: "添加另一个类别",
    planned_savings: "计划储蓄",
    remaining: "剩余",
    expense_breakdown: "按类别划分的支出明细",
    recent_income: "近期收入",
    amount: "金额",
    source: "来源",
    no_income_records: "未找到收入记录",
    recent_expenses: "近期支出",
    category: "类别",
    no_expense_records: "未找到支出记录",
    save_income_expenses: "保存收入和支出",
    reset_form: "重置表单"
  },
  hi: {
    page_title: "वित्त ERP - आय और व्यय योजनाकार",
    navbar_brand: "वित्त ERP",
    profile: "प्रोफाइल",
    logout: "लॉगआउट",
    navigation_menu: "नेविगेशन मेनू",
    dashboard: "डैशबोर्ड",
    income_expense: "आय + खरीदारी योजना",
    add_income: "आय जोड़ें",
    budget: "बजट",
    reports: "रिपोर्ट्स",
    reminders: "अनुस्मारक",
    page_subtitle: "अपनी बचत को अधिकतम करने के लिए अपनी आय और व्यय की योजना बनाएं",
    total_income: "कुल आय",
    total_expenses: "कुल व्यय",
    total_savings: "कुल बचत",
    net_savings: "शुद्ध बचत",
    filter: "फिल्टर",
    add_income_expenses: "आय जोड़ें और व्यय योजना बनाएं",
    income_details: "आय विवरण",
    income_amount: "आय राशि (पाकिस्तानी रुपया)",
    income_source: "आय स्रोत",
    date: "तारीख",
    savings_plan: "बचत योजना",
    savings_percentage: "बचत प्रतिशत",
    savings_percentage_note: "व्यय आवंटित करने से पहले बचत करने के लिए आय का प्रतिशत",
    savings_amount: "बचत राशि",
    expense_planning: "व्यय योजना",
    expense_planning_note: "केवल व्यय श्रेणियां दर्ज करें। सिस्टम बचत के बाद आपकी शेष आय को स्वचालित रूप से सभी श्रेणियों में समान रूप से वितरित करेगा।",
    expense_category: "व्यय श्रेणी",
    allocated_amount: "आवंटित राशि: रु.",
    add_category: "एक और श्रेणी जोड़ें",
    planned_savings: "योजनाबद्ध बचत",
    remaining: "शेष",
    expense_breakdown: "श्रेणी के अनुसार व्यय विभाजन",
    recent_income: "हाल की आय",
    amount: "राशि",
    source: "स्रोत",
    no_income_records: "कोई आय रिकॉर्ड नहीं मिला",
    recent_expenses: "हाल के व्यय",
    category: "श्रेणी",
    no_expense_records: "कोई व्यय रिकॉर्ड नहीं मिला",
    save_income_expenses: "आय और व्यय सहेजें",
    reset_form: "फॉर्म रीसेट करें"
  },
  pt: {
    page_title: "ERP Financeiro - Planejador de Receitas e Despesas",
    navbar_brand: "ERP Financeiro",
    profile: "Perfil",
    logout: "Sair",
    navigation_menu: "Menu de Navegação",
    dashboard: "Painel",
    income_expense: "Renda + Plano de Compras",
    add_income: "Adicionar Renda",
    budget: "Orçamento",
    reports: "Relatórios",
    reminders: "Lembretes",
    page_subtitle: "Planeje suas receitas e despesas para maximizar suas economias",
    total_income: "Renda Total",
    total_expenses: "Despesas Totais",
    total_savings: "Economias Totais",
    net_savings: "Economias Líquidas",
    filter: "Filtrar",
    add_income_expenses: "Adicionar Renda e Planejar Despesas",
    income_details: "Detalhes da Renda",
    income_amount: "Valor da Renda (PKR)",
    income_source: "Fonte de Renda",
    date: "Data",
    savings_plan: "Plano de Economia",
    savings_percentage: "Percentual de Economia",
    savings_percentage_note: "Percentual da renda a ser economizado antes de alocar para despesas",
    savings_amount: "Valor da Economia",
    expense_planning: "Planejamento de Despesas",
    expense_planning_note: "Insira apenas categorias de despesas. O sistema distribuirá automaticamente sua renda restante igualmente entre todas as categorias após a economia.",
    expense_category: "Categoria de Despesa",
    allocated_amount: "Valor Alocado: Rs.",
    add_category: "Adicionar Outra Categoria",
    planned_savings: "Economias Planejadas",
    remaining: "Restante",
    expense_breakdown: "Detalhamento de Despesas por Categoria",
    recent_income: "Rendas Recentes",
    amount: "Valor",
    source: "Fonte",
    no_income_records: "Nenhum registro de renda encontrado",
    recent_expenses: "Despesas Recentes",
    category: "Categoria",
    no_expense_records: "Nenhum registro de despesa encontrado",
    save_income_expenses: "Salvar Rendas e Despesas",
    reset_form: "Redefinir Formulário"
  },
  ru: {
    page_title: "Финансовый ERP - Планировщик доходов и расходов",
    navbar_brand: "Финансовый ERP",
    profile: "Профиль",
    logout: "Выйти",
    navigation_menu: "Меню навигации",
    dashboard: "Панель управления",
    income_expense: "Доходы + План покупок",
    add_income: "Добавить доход",
    budget: "Бюджет",
    reports: "Отчеты",
    reminders: "Напоминания",
    page_subtitle: "Планируйте свои доходы и расходы для максимизации сбережений",
    total_income: "Общий доход",
    total_expenses: "Общие расходы",
    total_savings: "Общие сбережения",
    net_savings: "Чистые сбережения",
    filter: "Фильтр",
    add_income_expenses: "Добавить доход и запланировать расходы",
    income_details: "Детали дохода",
    income_amount: "Сумма дохода (PKR)",
    income_source: "Источник дохода",
    date: "Дата",
    savings_plan: "План сбережений",
    savings_percentage: "Процент сбережений",
    savings_percentage_note: "Процент дохода для сбережения перед распределением на расходы",
    savings_amount: "Сумма сбережений",
    expense_planning: "Планирование расходов",
    expense_planning_note: "Вводите только категории расходов. Система автоматически распределит ваш оставшийся доход поровну между всеми категориями после сбережений.",
    expense_category: "Категория расходов",
    allocated_amount: "Выделенная сумма: рупий",
    add_category: "Добавить другую категорию",
    planned_savings: "Запланированные сбережения",
    remaining: "Остаток",
    expense_breakdown: "Детализация расходов по категориям",
    recent_income: "Недавние доходы",
    amount: "Сумма",
    source: "Источник",
    no_income_records: "Записи о доходах не найдены",
    recent_expenses: "Недавние расходы",
    category: "Категория",
    no_expense_records: "Записи о расходах не найдены",
    save_income_expenses: "Сохранить доходы и расходы",
    reset_form: "Сбросить форму"
  },
  ja: {
    page_title: "財務ERP - 収入と支出プランナー",
    navbar_brand: "財務ERP",
    profile: "プロフィール",
    logout: "ログアウト",
    navigation_menu: "ナビゲーションメニュー",
    dashboard: "ダッシュボード",
    income_expense: "収入 + ショッピング計画",
    add_income: "収入を追加",
    budget: "予算",
    reports: "レポート",
    reminders: "リマインダー",
    page_subtitle: "貯蓄を最大化するために収入と支出を計画する",
    total_income: "総収入",
    total_expenses: "総支出",
    total_savings: "総貯蓄",
    net_savings: "純貯蓄",
    filter: "フィルター",
    add_income_expenses: "収入を追加し支出を計画する",
    income_details: "収入の詳細",
    income_amount: "収入額（パキスタンルピー）",
    income_source: "収入源",
    date: "日付",
    savings_plan: "貯蓄計画",
    savings_percentage: "貯蓄率",
    savings_percentage_note: "支出に割り当てる前に貯蓄する収入の割合",
    savings_amount: "貯蓄額",
    expense_planning: "支出計画",
    expense_planning_note: "支出カテゴリのみ入力してください。システムは貯蓄後に残った収入をすべてのカテゴリに均等に自動分配します。",
    expense_category: "支出カテゴリ",
    allocated_amount: "割り当て額: ルピー",
    add_category: "別のカテゴリを追加",
    planned_savings: "計画貯蓄",
    remaining: "残高",
    expense_breakdown: "カテゴリ別支出内訳",
    recent_income: "最近の収入",
    amount: "金額",
    source: "源泉",
    no_income_records: "収入記録が見つかりません",
    recent_expenses: "最近の支出",
    category: "カテゴリ",
    no_expense_records: "支出記録が見つかりません",
    save_income_expenses: "収入と支出を保存",
    reset_form: "フォームをリセット"
  },
  tr: {
    page_title: "Finans ERP - Gelir ve Gider Planlayıcı",
    navbar_brand: "Finans ERP",
    profile: "Profil",
    logout: "Çıkış Yap",
    navigation_menu: "Gezinme Menüsü",
    dashboard: "Kontrol Paneli",
    income_expense: "Gelir + Alışveriş Planı",
    add_income: "Gelir Ekle",
    budget: "Bütçe",
    reports: "Raporlar",
    reminders: "Hatırlatıcılar",
    page_subtitle: "Tasarrufları en üst düzeye çıkarmak için gelir ve giderlerinizi planlayın",
    total_income: "Toplam Gelir",
    total_expenses: "Toplam Gider",
    total_savings: "Toplam Tasarruf",
    net_savings: "Net Tasarruf",
    filter: "Filtre",
    add_income_expenses: "Gelir Ekle ve Giderleri Planla",
    income_details: "Gelir Detayları",
    income_amount: "Gelir Miktarı (PKR)",
    income_source: "Gelir Kaynağı",
    date: "Tarih",
    savings_plan: "Tasarruf Planı",
    savings_percentage: "Tasarruf Yüzdesi",
    savings_percentage_note: "Giderlere tahsis etmeden önce tasarruf edilecek gelir yüzdesi",
    savings_amount: "Tasarruf Miktarı",
    expense_planning: "Gider Planlama",
    expense_planning_note: "Yalnızca gider kategorilerini girin. Sistem, tasarruftan sonra kalan gelirinizi tüm kategorilere eşit olarak otomatik olarak dağıtacaktır.",
    expense_category: "Gider Kategorisi",
    allocated_amount: "Ayrılan Miktar: Rs.",
    add_category: "Başka Kategori Ekle",
    planned_savings: "Planlanan Tasarruf",
    remaining: "Kalan",
    expense_breakdown: "Kategoriye Göre Gider Dağılımı",
    recent_income: "Son Gelirler",
    amount: "Miktar",
    source: "Kaynak",
    no_income_records: "Gelir kaydı bulunamadı",
    recent_expenses: "Son Giderler",
    category: "Kategori",
    no_expense_records: "Gider kaydı bulunamadı",
    save_income_expenses: "Gelir ve Giderleri Kaydet",
    reset_form: "Formu Sıfırla"
  },
  it: {
    page_title: "ERP Finanziario - Pianificatore di Entrate e Uscite",
    navbar_brand: "ERP Finanziario",
    profile: "Profilo",
    logout: "Disconnetti",
    navigation_menu: "Menu di Navigazione",
    dashboard: "Dashboard",
    income_expense: "Reddito + Piano Acquisti",
    add_income: "Aggiungi Reddito",
    budget: "Budget",
    reports: "Report",
    reminders: "Promemoria",
    page_subtitle: "Pianifica le tue entrate e uscite per massimizzare i risparmi",
    total_income: "Reddito Totale",
    total_expenses: "Spese Totali",
    total_savings: "Risparmi Totali",
    net_savings: "Risparmi Netti",
    filter: "Filtra",
    add_income_expenses: "Aggiungi Entrate e Pianifica Uscite",
    income_details: "Dettagli Entrate",
    income_amount: "Importo Entrata (PKR)",
    income_source: "Fonte di Reddito",
    date: "Data",
    savings_plan: "Piano di Risparmio",
    savings_percentage: "Percentuale di Risparmio",
    savings_percentage_note: "Percentuale del reddito da risparmiare prima di allocare le spese",
    savings_amount: "Importo Risparmio",
    expense_planning: "Pianificazione Spese",
    expense_planning_note: "Inserisci solo le categorie di spesa. Il sistema distribuirà automaticamente il tuo reddito residuo equamente tra tutte le categorie dopo il risparmio.",
    expense_category: "Categoria di Spesa",
    allocated_amount: "Importo Assegnato: Rs.",
    add_category: "Aggiungi un'altra Categoria",
    planned_savings: "Risparmi Pianificati",
    remaining: "Rimanente",
    expense_breakdown: "Ripartizione Spese per Categoria",
    recent_income: "Entrate Recenti",
    amount: "Importo",
    source: "Fonte",
    no_income_records: "Nessun record di entrata trovato",
    recent_expenses: "Uscite Recenti",
    category: "Categoria",
    no_expense_records: "Nessun record di uscita trovato",
    save_income_expenses: "Salva Entrate e Uscite",
    reset_form: "Reimposta Modulo"
  },
  ko: {
    page_title: "재무 ERP - 수입 및 지출 플래너",
    navbar_brand: "재무 ERP",
    profile: "프로필",
    logout: "로그아웃",
    navigation_menu: "내비게이션 메뉴",
    dashboard: "대시보드",
    income_expense: "수입 + 쇼핑 계획",
    add_income: "수입 추가",
    budget: "예산",
    reports: "보고서",
    reminders: "리마인더",
    page_subtitle: "저축을 극대화하기 위해 수입과 지출을 계획하세요",
    total_income: "총 수입",
    total_expenses: "총 지출",
    total_savings: "총 저축",
    net_savings: "순 저축",
    filter: "필터",
    add_income_expenses: "수입 추가 및 지출 계획",
    income_details: "수입 세부 정보",
    income_amount: "수입 금액 (파키스탄 루피)",
    income_source: "수입 원천",
    date: "날짜",
    savings_plan: "저축 계획",
    savings_percentage: "저축 비율",
    savings_percentage_note: "지출에 배분하기 전에 저축할 수입의 비율",
    savings_amount: "저축 금액",
    expense_planning: "지출 계획",
    expense_planning_note: "지출 카테고리만 입력하세요. 시스템은 저축 후 남은 수입을 모든 카테고리에 균등하게 자동 분배합니다.",
    expense_category: "지출 카테고리",
    allocated_amount: "할당 금액: Rs.",
    add_category: "다른 카테고리 추가",
    planned_savings: "계획된 저축",
    remaining: "남은 금액",
    expense_breakdown: "카테고리별 지출 내역",
    recent_income: "최근 수입",
    amount: "금액",
    source: "원천",
    no_income_records: "수입 기록을 찾을 수 없습니다",
    recent_expenses: "최근 지출",
    category: "카테고리",
    no_expense_records: "지출 기록을 찾을 수 없습니다",
    save_income_expenses: "수입 및 지출 저장",
    reset_form: "양식 재설정"
  },
  nl: {
    page_title: "Financieel ERP - Inkomsten en Uitgaven Planner",
    navbar_brand: "Financieel ERP",
    profile: "Profiel",
    logout: "Uitloggen",
    navigation_menu: "Navigatiemenu",
    dashboard: "Dashboard",
    income_expense: "Inkomen + Shopping Plan",
    add_income: "Inkomen Toevoegen",
    budget: "Budget",
    reports: "Rapporten",
    reminders: "Herinneringen",
    page_subtitle: "Plan uw inkomsten en uitgaven om besparingen te maximaliseren",
    total_income: "Totaal Inkomen",
    total_expenses: "Totale Uitgaven",
    total_savings: "Totale Besparingen",
    net_savings: "Netto Besparingen",
    filter: "Filter",
    add_income_expenses: "Inkomen Toevoegen en Uitgaven Plannen",
    income_details: "Inkomen Details",
    income_amount: "Inkomen Bedrag (PKR)",
    income_source: "Inkomstenbron",
    date: "Datum",
    savings_plan: "Spaarplan",
    savings_percentage: "Spaarpercentage",
    savings_percentage_note: "Percentage van het inkomen om te sparen voordat het wordt toegewezen aan uitgaven",
    savings_amount: "Spaarbedrag",
    expense_planning: "Uitgaven Planning",
    expense_planning_note: "Voer alleen uitgavencategorieën in. Het systeem zal uw resterende inkomen automatisch gelijkmatig verdelen over alle categorieën na besparingen.",
    expense_category: "Uitgaven Categorie",
    allocated_amount: "Toegewezen Bedrag: Rs.",
    add_category: "Voeg een andere categorie toe",
    planned_savings: "Geplande Besparingen",
    remaining: "Resterend",
    expense_breakdown: "Uitgaven Verdeling per Categorie",
    recent_income: "Recente Inkomsten",
    amount: "Bedrag",
    source: "Bron",
    no_income_records: "Geen inkomstenregistraties gevonden",
    recent_expenses: "Recente Uitgaven",
    category: "Categorie",
    no_expense_records: "Geen uitgavenregistraties gevonden",
    save_income_expenses: "Inkomen en Uitgaven Opslaan",
    reset_form: "Formulier Resetten"
  },
  pl: {
    page_title: "ERP Finansowy - Planer Dochodów i Wydatków",
    navbar_brand: "ERP Finansowy",
    profile: "Profil",
    logout: "Wyloguj",
    navigation_menu: "Menu nawigacji",
    dashboard: "Panel",
    income_expense: "Dochód + Plan Zakupów",
    add_income: "Dodaj Dochód",
    budget: "Budżet",
    reports: "Raporty",
    reminders: "Przypomnienia",
    page_subtitle: "Zaplanuj swoje dochody i wydatki, aby zmaksymalizować oszczędności",
    total_income: "Całkowity Dochód",
    total_expenses: "Całkowite Wydatki",
    total_savings: "Całkowite Oszczędności",
    net_savings: "Oszczędności Netto",
    filter: "Filtr",
    add_income_expenses: "Dodaj Dochód i Zaplanuj Wydatki",
    income_details: "Szczegóły Dochodu",
    income_amount: "Kwota Dochodu (PKR)",
    income_source: "Źródło Dochodu",
    date: "Data",
    savings_plan: "Plan Oszczędności",
    savings_percentage: "Procent Oszczędności",
    savings_percentage_note: "Procent dochodu do zaoszczędzenia przed przeznaczeniem na wydatki",
    savings_amount: "Kwota Oszczędności",
    expense_planning: "Planowanie Wydatków",
    expense_planning_note: "Wprowadź tylko kategorie wydatków. System automatycznie rozdzieli pozostały dochód równomiernie na wszystkie kategorie po oszczędnościach.",
    expense_category: "Kategoria Wydatku",
    allocated_amount: "Przydzielona Kwota: Rs.",
    add_category: "Dodaj kolejną kategorię",
    planned_savings: "Planowane Oszczędności",
    remaining: "Pozostało",
    expense_breakdown: "Podział Wydatków według Kategorii",
    recent_income: "Ostatnie Dochody",
    amount: "Kwota",
    source: "Źródło",
    no_income_records: "Nie znaleziono zapisów dochodu",
    recent_expenses: "Ostatnie Wydatki",
    category: "Kategoria",
    no_expense_records: "Nie znaleziono zapisów wydatków",
    save_income_expenses: "Zapisz Dochody i Wydatki",
    reset_form: "Resetuj Formularz"
  },
  sv: {
    page_title: "Finansiell ERP - Inkomst- och Utgiftsplanerare",
    navbar_brand: "Finansiell ERP",
    profile: "Profil",
    logout: "Logga ut",
    navigation_menu: "Navigeringsmeny",
    dashboard: "Dashboard",
    income_expense: "Inkomst + Shopping Plan",
    add_income: "Lägg till Inkomst",
    budget: "Budget",
    reports: "Rapporter",
    reminders: "Påminnelser",
    page_subtitle: "Planera dina inkomster och utgifter för att maximera besparingar",
    total_income: "Total Inkomst",
    total_expenses: "Totala Utgifter",
    total_savings: "Totala Besparingar",
    net_savings: "Nettobesparingar",
    filter: "Filter",
    add_income_expenses: "Lägg till Inkomst och Planera Utgifter",
    income_details: "Inkomstdetaljer",
    income_amount: "Inkomstbelopp (PKR)",
    income_source: "Inkomstkälla",
    date: "Datum",
    savings_plan: "Sparplan",
    savings_percentage: "Sparprocent",
    savings_percentage_note: "Procent av inkomsten att spara innan den fördelas till utgifter",
    savings_amount: "Sparbelopp",
    expense_planning: "Utgiftsplanering",
    expense_planning_note: "Ange endast utgiftskategorier. Systemet kommer automatiskt att fördela din återstående inkomst jämnt över alla kategorier efter besparingar.",
    expense_category: "Utgiftskategori",
    allocated_amount: "Tilldelat Belopp: Rs.",
    add_category: "Lägg till annan kategori",
    planned_savings: "Planerade Besparingar",
    remaining: "Återstående",
    expense_breakdown: "Utgiftsuppdelning per Kategori",
    recent_income: "Senaste Inkomster",
    amount: "Belopp",
    source: "Källa",
    no_income_records: "Inga inkomstposter hittades",
    recent_expenses: "Senaste Utgifter",
    category: "Kategori",
    no_expense_records: "Inga utgiftsposter hittades",
    save_income_expenses: "Spara Inkomster och Utgifter",
    reset_form: "Återställ Formulär"
  },
  fi: {
    page_title: "Rahoitus ERP - Tulojen ja Menojen Suunnittelija",
    navbar_brand: "Rahoitus ERP",
    profile: "Profiili",
    logout: "Kirjaudu ulos",
    navigation_menu: "Navigointivalikko",
    dashboard: "Kojelauta",
    income_expense: "Tulot + Ostosuunnitelma",
    add_income: "Lisää Tulo",
    budget: "Budjetti",
    reports: "Raportit",
    reminders: "Muistutukset",
    page_subtitle: "Suunnittele tulosi ja menosi maksimoidaksesi säästöt",
    total_income: "Kokonaistulot",
    total_expenses: "Kokonaismenot",
    total_savings: "Kokonaissäästöt",
    net_savings: "Nettosäästöt",
    filter: "Suodatin",
    add_income_expenses: "Lisää Tulo ja Suunnittele Menot",
    income_details: "Tulon tiedot",
    income_amount: "Tulon määrä (PKR)",
    income_source: "Tulon lähde",
    date: "Päivämäärä",
    savings_plan: "Säästösuunnitelma",
    savings_percentage: "Säästöprosentti",
    savings_percentage_note: "Prosenttiosuus tuloista, joka säästetään ennen kuin se kohdennetaan menoihin",
    savings_amount: "Säästömäärä",
    expense_planning: "Menojen suunnittelu",
    expense_planning_note: "Syötä vain menoluokat. Järjestelmä jakaa automaattisesti jäljellä olevat tulosi tasan kaikkiin luokkiin säästämisen jälkeen.",
    expense_category: "Menoluokka",
    allocated_amount: "Varattu määrä: Rs.",
    add_category: "Lisää toinen luokka",
    planned_savings: "Suunnitellut säästöt",
    remaining: "Jäljellä",
    expense_breakdown: "Menojen jakautuminen luokittain",
    recent_income: "Viimeisimmät tulot",
    amount: "Määrä",
    source: "Lähde",
    no_income_records: "Tulotietueita ei löytynyt",
    recent_expenses: "Viimeisimmät menot",
    category: "Luokka",
    no_expense_records: "Menotietueita ei löytynyt",
    save_income_expenses: "Tallenna Tulot ja Menot",
    reset_form: "Nollaa Lomake"
  },
  da: {
    page_title: "Finansiel ERP - Indtægt og Udgift Planlægger",
    navbar_brand: "Finansiel ERP",
    profile: "Profil",
    logout: "Log ud",
    navigation_menu: "Navigationsmenu",
    dashboard: "Dashboard",
    income_expense: "Indkomst + Shopping Plan",
    add_income: "Tilføj Indkomst",
    budget: "Budget",
    reports: "Rapporter",
    reminders: "Påmindelser",
    page_subtitle: "Planlæg dine indtægter og udgifter for at maksimere opsparinger",
    total_income: "Samlet Indkomst",
    total_expenses: "Samlede Udgifter",
    total_savings: "Samlede Opsparinger",
    net_savings: "Netto Opsparinger",
    filter: "Filter",
    add_income_expenses: "Tilføj Indkomst og Planlæg Udgifter",
    income_details: "Indtægtsdetaljer",
    income_amount: "Indtægtsbeløb (PKR)",
    income_source: "Indkomstkilde",
    date: "Dato",
    savings_plan: "Opsparingsplan",
    savings_percentage: "Opsparingsprocent",
    savings_percentage_note: "Procentdel af indkomsten at spare op, før den tildeles udgifter",
    savings_amount: "Opsparingsbeløb",
    expense_planning: "Udgiftsplanlægning",
    expense_planning_note: "Indtast kun udgiftskategorier. Systemet fordeler automatisk din resterende indkomst ligeligt på alle kategorier efter opsparing.",
    expense_category: "Udgiftskategori",
    allocated_amount: "Tildelt Beløb: Rs.",
    add_category: "Tilføj en anden kategori",
    planned_savings: "Planlagte Opsparinger",
    remaining: "Resterende",
    expense_breakdown: "Udgiftsopdeling efter Kategori",
    recent_income: "Seneste Indtægter",
    amount: "Beløb",
    source: "Kilde",
    no_income_records: "Ingen indtægtsposter fundet",
    recent_expenses: "Seneste Udgifter",
    category: "Kategori",
    no_expense_records: "Ingen udgiftsposter fundet",
    save_income_expenses: "Gem Indtægter og Udgifter",
    reset_form: "Nulstil Formular"
  },
  no: {
    page_title: "Finansiell ERP - Inntekt og Utgift Planlegger",
    navbar_brand: "Finansiell ERP",
    profile: "Profil",
    logout: "Logg ut",
    navigation_menu: "Navigasjonsmeny",
    dashboard: "Dashboard",
    income_expense: "Inntekt + Handlingsplan",
    add_income: "Legg til Inntekt",
    budget: "Budsjett",
    reports: "Rapporter",
    reminders: "Påminnelser",
    page_subtitle: "Planlegg inntekter og utgifter for å maksimere sparing",
    total_income: "Total Inntekt",
    total_expenses: "Totale Utgifter",
    total_savings: "Total Sparing",
    net_savings: "Netto Sparing",
    filter: "Filter",
    add_income_expenses: "Legg til Inntekt og Planlegg Utgifter",
    income_details: "Inntektsdetaljer",
    income_amount: "Inntektsbeløp (PKR)",
    income_source: "Inntektskilde",
    date: "Dato",
    savings_plan: "Spareplan",
    savings_percentage: "Spareprosent",
    savings_percentage_note: "Prosentandel av inntekten å spare før tildeling til utgifter",
    savings_amount: "Sparebeløp",
    expense_planning: "Utgiftsplanlegging",
    expense_planning_note: "Skriv inn kun utgiftskategorier. Systemet vil automatisk fordele din gjenværende inntekt likt på alle kategorier etter sparing.",
    expense_category: "Utgiftskategori",
    allocated_amount: "Tildelt Beløp: Rs.",
    add_category: "Legg til annen kategori",
    planned_savings: "Planlagt Sparing",
    remaining: "Gjenstående",
    expense_breakdown: "Utgiftsfordeling etter Kategori",
    recent_income: "Siste Inntekter",
    amount: "Beløp",
    source: "Kilde",
    no_income_records: "Ingen inntektsposter funnet",
    recent_expenses: "Siste Utgifter",
    category: "Kategori",
    no_expense_records: "Ingen utgiftsposter funnet",
    save_income_expenses: "Lagre Inntekter og Utgifter",
    reset_form: "Tilbakestill Skjema"
  }
}
// Function to change language
function changeLanguage() {
  const lang = document.getElementById('languageSelect').value;
  localStorage.setItem('selectedLanguage', lang);
  
  // Update all elements with data-translate attribute
  document.querySelectorAll('[data-translate]').forEach(element => {
    const key = element.getAttribute('data-translate');
    if (translations[lang][key]) {
      element.textContent = translations[lang][key];
      
      // Special handling for placeholder attributes
      if (element.tagName === 'INPUT' && element.hasAttribute('placeholder')) {
        element.placeholder = translations[lang][key] || element.placeholder;
      }
      
      // Special handling for title attribute
      if (element.tagName === 'TITLE') {
        document.title = translations[lang][key];
      }
    }
  });
  
  // Update dynamic content in expense rows
  document.querySelectorAll('.expense-row .calculated-amount-display small').forEach(small => {
    small.textContent = `${translations[lang]['allocated_amount']} <span class="calculated-amount">${small.querySelector('.calculated-amount').textContent}</span>`;
  });
  
  // Update breakdown content
  updateBreakdownContent(lang);
}

// Function to update breakdown content after language change
function updateBreakdownContent(lang) {
  const breakdownContent = document.getElementById('breakdownContent');
  const categoryInputs = document.querySelectorAll('input[name="expense_category[]"]');
  const income = parseFloat(document.getElementById('income_amount').value) || 0;
  const savingsPercentage = parseFloat(document.getElementById('savings_percentage').value) || 0;
  const savingsAmount = income * (savingsPercentage / 100);
  const amountToDistribute = income - savingsAmount;
  let validCategories = 0;
  categoryInputs.forEach(input => {
    if (input.value.trim() !== '') validCategories++;
  });
  const amountPerCategory = validCategories > 0 ? amountToDistribute / validCategories : 0;

  breakdownContent.innerHTML = '';
  
  if ((validCategories > 0 && income > 0) || savingsAmount > 0) {
    document.getElementById('categoryBreakdown').style.display = 'block';
    
    if (savingsAmount > 0) {
      const savingsPercentage = (savingsAmount / income) * 100;
      const savingsItem = document.createElement('div');
      savingsItem.className = 'breakdown-item';
      savingsItem.innerHTML = `
        <div class="breakdown-category d-flex justify-content-between">
          <span><i class="fas fa-piggy-bank me-1"></i> ${translations[lang]['savings_plan']}</span>
          <span>Rs. ${savingsAmount.toFixed(2)} (${savingsPercentage.toFixed(1)}%)</span>
        </div>
        <div class="progress">
          <div class="progress-bar bg-warning" role="progressbar" style="width: ${savingsPercentage}%" 
               aria-valuenow="${savingsPercentage}" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
        <div class="breakdown-details">
          <span>${translations[lang]['allocated_amount'].split(':')[0]}</span>
          <span>${savingsPercentage.toFixed(1)}% of income</span>
        </div>
      `;
      breakdownContent.appendChild(savingsItem);
    }
    
    categoryInputs.forEach(input => {
      const category = input.value.trim();
      if (category !== '') {
        const percentage = (amountPerCategory / income) * 100;
        const distributionPercentage = (amountPerCategory / amountToDistribute) * 100;
        
        const breakdownItem = document.createElement('div');
        breakdownItem.className = 'breakdown-item';
        breakdownItem.innerHTML = `
          <div class="breakdown-category d-flex justify-content-between">
            <span>${category}</span>
            <span>Rs. ${amountPerCategory.toFixed(2)} (${percentage.toFixed(1)}%)</span>
          </div>
          <div class="progress">
            <div class="progress-bar bg-info" role="progressbar" style="width: ${distributionPercentage}%" 
                 aria-valuenow="${distributionPercentage}" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          <div class="breakdown-details">
            <span>${translations[lang]['allocated_amount'].split(':')[0]}</span>
            <span>${distributionPercentage.toFixed(1)}% of remaining income</span>
          </div>
        `;
        breakdownContent.appendChild(breakdownItem);
      }
    });
  } else {
    document.getElementById('categoryBreakdown').style.display = 'none';
  }
}

// Function to add new expense field
function addExpenseField() {
  const container = document.getElementById('expensesContainer');
  const newRow = document.createElement('div');
  newRow.className = 'expense-row';
  const lang = document.getElementById('languageSelect').value;
  newRow.innerHTML = `
    <div class="row">
      <div class="col-md-10 mb-2">
        <label class="form-label" data-translate="expense_category">${translations[lang]['expense_category']}</label>
        <input type="text" name="expense_category[]" class="form-control" placeholder="Groceries, Rent, Utilities, etc." oninput="calculateDistribution()">
      </div>
      <div class="col-md-2 mb-2 d-flex align-items-end">
        <button type="button" class="btn btn-danger btn-sm mt-2" onclick="removeExpense(this)"><i class="fas fa-times"></i></button>
      </div>
      <div class="col-12">
        <div class="calculated-amount-display">
          <small data-translate="allocated_amount">${translations[lang]['allocated_amount']} <span class="calculated-amount">0.00</span></small>
        </div>
      </div>
    </div>
  `;
  container.appendChild(newRow);
  calculateDistribution();
}

// Function to remove expense field
function removeExpense(button) {
  const expenseRows = document.querySelectorAll('.expense-row');
  if (expenseRows.length > 1) {
    button.closest('.expense-row').remove();
    calculateDistribution();
  } else {
    const lang = document.getElementById('languageSelect').value;
    alert(translations[lang]['min_category_alert'] || 'You need at least one expense category.');
  }
}

// Function to calculate distribution in real-time
function calculateDistribution() {
  const income = parseFloat(document.getElementById('income_amount').value) || 0;
  const savingsPercentage = parseFloat(document.getElementById('savings_percentage').value) || 0;
  const categoryInputs = document.querySelectorAll('input[name="expense_category[]"]');
  const lang = document.getElementById('languageSelect').value;
  
  // Calculate savings amount
  const savingsAmount = income * (savingsPercentage / 100);
  
  // Calculate amount to distribute to expenses
  const amountToDistribute = income - savingsAmount;
  
  // Count non-empty categories
  let validCategories = 0;
  categoryInputs.forEach(input => {
    if (input.value.trim() !== '') validCategories++;
  });
  
  // Calculate equal distribution for each category
  const amountPerCategory = validCategories > 0 ? amountToDistribute / validCategories : 0;
  const totalExpenses = amountPerCategory * validCategories;
  const remainingAmount = income - (savingsAmount + totalExpenses);
  
  // Update each category's calculated amount display
  categoryInputs.forEach(input => {
    const amountDisplay = input.closest('.expense-row').querySelector('.calculated-amount');
    const small = input.closest('.expense-row').querySelector('.calculated-amount-display small');
    if (input.value.trim() !== '') {
      amountDisplay.textContent = amountPerCategory.toFixed(2);
      small.innerHTML = `${translations[lang]['allocated_amount']} <span class="calculated-amount">${amountPerCategory.toFixed(2)}</span>`;
    } else {
      amountDisplay.textContent = '0.00';
      small.innerHTML = `${translations[lang]['allocated_amount']} <span class="calculated-amount">0.00</span>`;
    }
  });
  
  // Update totals
  document.getElementById('totalExpenses').textContent = totalExpenses.toFixed(2);
  document.getElementById('plannedSavings').textContent = savingsAmount.toFixed(2);
  document.getElementById('savings_amount_display').textContent = savingsAmount.toFixed(2);
  document.getElementById('remainingAmount').textContent = remainingAmount.toFixed(2);
  
  // Change color based on positive/negative remaining amount
  const remainingElement = document.getElementById('remainingAmount');
  if (remainingAmount < 0) {
    document.querySelector('.bg-info').style.background = 'linear-gradient(135deg, #e63946, rgba(230, 57, 70, 0.2))';
  } else {
    document.querySelector('.bg-info').style.background = 'linear-gradient(135deg, #4cc9f0, #0047AB)';
  }
  
  // Update category breakdown
  updateCategoryBreakdown(categoryInputs, amountPerCategory, amountToDistribute, savingsAmount, income);
}

// Function to update the category breakdown display
function updateCategoryBreakdown(categoryInputs, amountPerCategory, amountToDistribute, savingsAmount, income) {
  const lang = document.getElementById('languageSelect').value;
  updateBreakdownContent(lang);
}

// Initialize language on page load
document.addEventListener('DOMContentLoaded', function() {
  const savedLang = localStorage.getItem('selectedLanguage') || 'en';
  document.getElementById('languageSelect').value = savedLang;
  changeLanguage();
  calculateDistribution();
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>