<?php
session_start();
include("db.php");

// Agar login nahi hai to redirect
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id']; // current logged-in user ka ID
$current_page = basename($_SERVER['PHP_SELF']);

// Income (sirf current user ka)
$sql_income = $conn->prepare("SELECT SUM(amount) as total FROM incom WHERE user_id = ?");
$sql_income->bind_param("i", $user_id);
$sql_income->execute();
$income = $sql_income->get_result()->fetch_assoc()['total'] ?? 0;

// Expense (sirf current user ka)
$sql_expense = $conn->prepare("SELECT SUM(amount) as total FROM expss WHERE user_id = ?");
$sql_expense->bind_param("i", $user_id);
$sql_expense->execute();
$expense = $sql_expense->get_result()->fetch_assoc()['total'] ?? 0;

// Balance
$balance = $income - $expense;
$budget_utilization = $income > 0 ? round(($expense / $income) * 100, 2) : 0;

// Latest Income (user specific)
$sql_latest_income = $conn->prepare("SELECT amount, source, date FROM incom WHERE user_id = ? ORDER BY date DESC LIMIT 5");
$sql_latest_income->bind_param("i", $user_id);
$sql_latest_income->execute();
$latest_income = $sql_latest_income->get_result();

// Latest Expense (user specific)
$sql_latest_expense = $conn->prepare("SELECT amount, category, date FROM expss WHERE user_id = ? ORDER BY date DESC LIMIT 5");
$sql_latest_expense->bind_param("i", $user_id);
$sql_latest_expense->execute();
$latest_expense = $sql_latest_expense->get_result();

// Expense by Category
$sql_category = $conn->prepare("SELECT category, SUM(amount) as total FROM expss WHERE user_id = ? GROUP BY category");
$sql_category->bind_param("i", $user_id);
$sql_category->execute();
$result_category = $sql_category->get_result();

$categories = [];
$categoryTotals = [];
while ($row = $result_category->fetch_assoc()) {
    $categories[] = $row['category'];
    $categoryTotals[] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Finance ERP - Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    /* ------------------------------------------- */
    /* ROOT VARIABLES (THEME COLORS) */
    /* ------------------------------------------- */
    :root {
      /* Theme Base Color (Changeable via picker) */
      --theme-base-color: #0047AB; 
      
      /* Dynamic Colors */
      --primary: var(--theme-base-color); 
      --primary-dark: #003366; 
      --accent: #4cc9f0; 

      /* Fixed Colors */
      --success: #43e97b; /* Green for Income/Success */
      --danger: #e63946; /* Red for Expense/Danger */
      --secondary: #228B22; /* Fixed Green used in gradient for contrast */

      /* Glassmorphism */
      --glass-bg: rgba(255, 255, 255, 0.1);
      --glass-border: rgba(255, 255, 255, 0.3);
      --glass-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);
      --sidebar-width: 280px;
      --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    
    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    /* ------------------------------------------- */
    /* BODY & ANIMATION */
    /* ------------------------------------------- */
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(120deg, var(--primary-dark), var(--primary), var(--accent), var(--secondary));
      background-size: 300% 300%;
      animation: gradientShift 20s ease infinite;
      min-height: 100vh;
      color: #fff;
      overflow-x: hidden;
      top: 0px !important; 
    }
    
    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* Particle Background */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><circle cx="50" cy="50" r="10" fill="rgba(255,255,255,0.08)"/></svg>') repeat;
      pointer-events: none;
      opacity: 0.6;
      animation: float 25s infinite linear;
      z-index: -1;
    }

    @keyframes float {
      0% { transform: translate(0, 0); }
      50% { transform: translate(20px, -20px); }
      100% { transform: translate(0, 0); }
    }
    
    /* Glassmorphism Base Class */
    .glass {
      background: var(--glass-bg);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      border: 1px solid var(--glass-border);
      box-shadow: var(--glass-shadow);
      border-radius: 15px;
    }
    
    /* ------------------------------------------- */
    /* LAYOUT & COMPONENTS */
    /* ------------------------------------------- */

    /* Sidebar Styling */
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
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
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
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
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
    
    .sidebar a:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: translateX(3px);
    }
    
    .sidebar a.active {
      background: linear-gradient(135deg, var(--primary), var(--accent));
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
      background: linear-gradient(to bottom, var(--accent), var(--primary));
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
    
    /* Navbar Styling */
    .navbar {
      padding: 15px 25px;
      height: 80px;
      background: var(--glass-bg);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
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
    
    /* Content Area */
    .content {
      margin-left: var(--sidebar-width);
      padding: 20px;
      transition: margin-left 0.3s ease;
      position: relative;
      padding-top: 100px;
    }
    
    /* Buttons */
    .btn-outline-primary {
      background: transparent;
      border: 1px solid var(--primary);
      color: var(--primary);
    }
    
    .btn-outline-primary:hover {
      background: var(--primary);
      color: #fff;
    }
    
    .btn-danger {
      background: var(--danger);
      border: none;
      transition: var(--transition);
    }
    
    .btn-danger:hover {
      background: #b81f2c;
    }
    
    /* Google Translate Styling */
    #google_translate_element {
      margin-right: 15px;
      display: inline-block;
      z-index: 1010;
      line-height: 0;
    }
    
    .goog-te-gadget-simple {
      background-color: var(--primary-dark) !important;
      border: 1px solid var(--accent) !important;
      border-radius: 8px;
      overflow: hidden;
      height: 40px;
      display: flex;
      align-items: center;
      padding: 0 10px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    
    .goog-te-combo {
      color: #fff !important;
      background-color: transparent !important;
      border: none !important;
      font-family: 'Poppins', sans-serif !important;
      font-weight: 500;
      cursor: pointer;
      padding: 5px 0;
    }
    
    .goog-te-gadget-simple .VIpgJd-ZVi9 {
      display: none !important;
    }
    
    .goog-te-gadget-simple a,
    .goog-te-gadget-simple span {
      display: none !important;
    }
    
    .goog-te-gadget {
      font-size: 0 !important;
    }
    
    /* Color Picker Styling */
    #themeColorPicker {
      width: 40px;
      height: 40px;
      padding: 0;
      margin-right: 15px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    
    /* Dashboard Specific Styles */
    .dashboard-header {
      color: #fff;
      padding: 2rem;
      margin-bottom: 2.5rem;
      border-radius: 15px;
      position: relative;
      overflow: hidden;
      animation: slideInDown 0.8s ease-out;
    }
    
    .dashboard-header::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.15), transparent);
      animation: shimmer 3s ease-in-out infinite;
    }
    
    @keyframes shimmer {
      0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
      100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }
    
    @keyframes slideInDown {
      from { opacity: 0; transform: translateY(-50px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .stats-card {
      border-radius: 15px;
      border: 1px solid var(--glass-border);
      overflow: hidden;
      margin-bottom: 2rem;
      transition: var(--transition);
      position: relative;
      animation: slideInUp 0.8s ease-out;
      animation-fill-mode: both;
    }
    
    .stats-card:nth-child(1) { animation-delay: 0.1s; }
    .stats-card:nth-child(2) { animation-delay: 0.2s; }
    .stats-card:nth-child(3) { animation-delay: 0.3s; }
    .stats-card:nth-child(4) { animation-delay: 0.4s; }
    
    @keyframes slideInUp {
      from { opacity: 0; transform: translateY(50px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .stats-card:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
    }
    
    .stats-card .card-body {
      padding: 2rem;
      position: relative;
      z-index: 2;
      background: transparent;
    }
    
    .stats-card h5 {
      font-size: 0.95rem;
      font-weight: 600;
      margin-bottom: 1rem;
      color: #fff;
      opacity: 0.9;
    }
    
    .stats-card h3 {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 0;
      color: #fff;
      text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }
    
    .card {
      border-radius: 15px;
      border: 1px solid var(--glass-border);
      margin-bottom: 2rem;
      transition: var(--transition);
      animation: fadeIn 1s ease-out;
      animation-fill-mode: both;
    }
    
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
    }
    
    .card-header {
      background: var(--glass-bg);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      color: #fff;
      font-weight: 600;
      padding: 1.5rem 2rem;
      border-bottom: 1px solid var(--glass-border);
      border-radius: 15px 15px 0 0;
    }
    
    .card-body {
      padding: 2.5rem;
      background: transparent;
    }
    
    .transaction-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    
    .transaction-list li {
      padding: 1rem 0;
      border-bottom: 1px solid var(--glass-border);
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: var(--transition);
      border-radius: 10px;
      margin-bottom: 0.5rem;
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
    }
    
    .transaction-list li:hover {
      background: rgba(255, 255, 255, 0.15);
      padding-left: 1rem;
      padding-right: 1rem;
      transform: translateX(5px);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }
    
    .transaction-list li:last-child {
      border-bottom: none;
    }
    
    .income-badge {
      background: linear-gradient(135deg, var(--success), var(--secondary));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      color: #fff;
      padding: 0.4rem 1rem;
      border-radius: 25px;
      font-size: 0.85rem;
      font-weight: 600;
      box-shadow: 0 4px 15px rgba(67, 233, 123, 0.3);
    }
    
    .expense-badge {
      background: linear-gradient(135deg, var(--danger), rgba(230, 57, 70, 0.2));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      color: #fff;
      padding: 0.4rem 1rem;
      border-radius: 25px;
      font-size: 0.85rem;
      font-weight: 600;
      box-shadow: 0 4px 15px rgba(230, 57, 70, 0.3);
    }
    
    .reminder-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    
    .reminder-list li {
      padding: 1rem 0;
      border-bottom: 1px solid var(--glass-border);
      display: flex;
      align-items: center;
      transition: var(--transition);
      border-radius: 10px;
      margin-bottom: 0.5rem;
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
    }
    
    .reminder-list li:hover {
      background: rgba(255, 255, 255, 0.15);
      padding-left: 1rem;
      padding-right: 1rem;
      transform: translateX(5px);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }
    
    .reminder-list li:last-child {
      border-bottom: none;
    }
    
    .reminder-list li::before {
      content: "●";
      color: var(--warning);
      font-weight: bold;
      display: inline-block;
      width: 2em;
      font-size: 1.5rem;
      animation: glow 2s ease-in-out infinite alternate;
    }
    
    @keyframes glow {
      from { text-shadow: 0 0 5px var(--warning); }
      to { text-shadow: 0 0 15px var(--warning), 0 0 25px var(--warning); }
    }
    
    .chart-container {
      position: relative;
      height: 300px;
      width: 100%;
      padding: 1rem;
      background: var(--glass-bg);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      border-radius: 15px;
      border: 1px solid var(--glass-border);
      box-shadow: var(--glass-shadow);
    }
    
    .avatar {
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 2px solid var(--glass-border);
      transition: var(--transition);
    }
    
    .avatar:hover {
      transform: scale(1.1) rotate(5deg);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }
    
    /* Responsive Design */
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
      
      .sidebar a span {
        opacity: 0;
      }
      
      .sidebar:hover a span {
        opacity: 1;
      }
    }
    
    @media (max-width: 768px) {
      .sidebar {
        width: 0;
        padding-top: 80px;
      }
      
      .sidebar:hover {
        width: var(--sidebar-width);
      }
      
      .content {
        margin-left: 20px;
        padding: 20px;
        padding-top: 90px;
      }
      
      .dashboard-header {
        text-align: center;
        padding: 1.5rem;
      }
      
      .stats-card h3 {
        font-size: 1.6rem;
      }
      
      .chart-container {
        height: 250px;
      }
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }
    
    ::-webkit-scrollbar-track {
      background: var(--glass-bg);
      border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, var(--primary), var(--accent));
      border-radius: 10px;
      border: 1px solid var(--glass-border);
    }
    
    ::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(135deg, var(--accent), var(--primary));
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }
    
    html[lang="ar"],
    html[lang="ur"] {
      direction: rtl;
    }
    
    html[lang="ar"] .sidebar,
    html[lang="ur"] .sidebar {
      left: auto;
      right: 0;
      border-right: none;
      border-left: 1px solid var(--glass-border);
    }
    
    html[lang="ar"] .content,
    html[lang="ur"] .content {
      margin-left: 20px;
      margin-right: calc(var(--sidebar-width) + 30px);
    }
    
    @media (max-width: 992px) {
      html[lang="ar"] .sidebar,
      html[lang="ur"] .sidebar {
        transform: translateX(100%);
      }
      html[lang="ar"] .sidebar:hover,
      html[lang="ur"] .sidebar:hover {
        transform: translateX(0);
      }
      html[lang="ar"] .content,
      html[lang="ur"] .content {
        margin-right: 100px;
      }
    }
    
    @media (max-width: 768px) {
      html[lang="ar"] .content,
      html[lang="ur"] .content {
        margin-right: 20px;
      }
    }
  </style>
</head>

<body>
<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top glass">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">
      <i class="fas fa-chart-line"></i> <span data-translate="finance_erp">Finance ERP</span>
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <div class="d-flex align-items-center">
        <input type="color" id="themeColorPicker" value="#0047AB" title="Change Theme Color">
        <div id="google_translate_element" class="me-3"></div>
        <a href="profile.php" class="btn btn-outline-primary btn-sm me-2">
          <i class="fas fa-user"></i> <span data-translate="profile">Profile</span>
        </a>
        <a href="logout.php" class="btn btn-danger btn-sm">
          <i class="fas fa-sign-out-alt"></i> <span data-translate="logout">Logout</span>
        </a>
      </div>
    </div>
  </div>
</nav>

<!-- Sidebar -->
<div class="sidebar glass">
  <div class="sidebar-header">
    <h5 class="mb-0" data-translate="navigation_menu">Navigation Menu</h5>
  </div>
  <a href="dashboard.php" class="<?php echo ($current_page=='dashboard.php')?'active':''; ?>">
    <i class="fas fa-home"></i> <span data-translate="dashboard">Dashboard</span>
  </a>
  <a href="income.php" class="<?php echo ($current_page=='income.php')?'active':''; ?>">
    <i class="fas fa-money-bill-wave"></i> <span data-translate="income_shopping_plan">Income + Shopping Plan</span>
  </a>
  <a href="sss.php" class="<?php echo ($current_page=='add-income.php')?'active':''; ?>">
    <i class="fas fa-plus-circle"></i> <span data-translate="add_income">Add Income</span>
  </a>
  <a href="submit.php" class="<?php echo ($current_page=='budget.php')?'active':''; ?>">
    <i class="fas fa-chart-pie"></i> <span data-translate="budget">Budget</span>
  </a>
  <a href="report.php" class="<?php echo ($current_page=='reports.php')?'active':''; ?>">
    <i class="fas fa-file-alt"></i> <span data-translate="reports">Reports</span>
  </a>
  <a href="profile.php" class="<?php echo ($current_page=='profile.php')?'active':''; ?>">
    <i class="fas fa-user-circle"></i> <span data-translate="profile">Profile</span>
  </a>
</div>

<!-- Page Content -->
<div class="content">
  <div class="dashboard-header glass">
    <div class="d-flex justify-content-between align-items-center">
      <h2 class="mb-0"><i class="fas fa-chart-pie me-2"></i><span data-translate="finance_dashboard">Finance Dashboard</span></h2>
      <div class="d-flex align-items-center">
        <div class="me-3">
          <small class="opacity-75" data-translate="logged_in_as">Logged in as</small>
          <div class="fw-bold">User #<?php echo $user_id; ?></div>
        </div>
        <div class="avatar glass rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
          <i class="fas fa-user"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid">
    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md-3 col-sm-6">
        <div class="stats-card glass">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h5><i class="fas fa-money-bill-wave me-2"></i><span data-translate="total_income">Total Income</span></h5>
                <h3><?php echo number_format($income); ?> PKR</h3>
              </div>
              <i class="fas fa-dollar-sign fa-2x opacity-50"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stats-card glass">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h5><i class="fas fa-share-square me-2"></i><span data-translate="total_expense">Total Expense</span></h5>
                <h3><?php echo number_format($expense); ?> PKR</h3>
              </div>
              <i class="fas fa-receipt fa-2x opacity-50"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stats-card glass">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h5><i class="fas fa-wallet me-2"></i><span data-translate="current_balance">Current Balance</span></h5>
                <h3><?php echo number_format($balance); ?> PKR</h3>
              </div>
              <i class="fas fa-balance-scale fa-2x opacity-50"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stats-card glass">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h5><i class="fas fa-chart-line me-2"></i><span data-translate="budget_utilization">Budget Utilization</span></h5>
                <h3><?php echo $budget_utilization; ?>%</h3>
              </div>
              <i class="fas fa-percent fa-2x opacity-50"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts Section -->
    <div class="row">
      <div class="col-lg-6">
        <div class="card glass">
          <div class="card-header">
            <i class="fas fa-chart-bar me-2"></i><span data-translate="income_vs_expense">Income vs Expense</span>
          </div>
          <div class="card-body">
            <div class="chart-container">
              <canvas id="barChart"></canvas>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card glass">
          <div class="card-header">
            <i class="fas fa-chart-pie me-2"></i><span data-translate="expense_by_category">Expense by Category</span>
          </div>
          <div class="card-body">
            <div class="chart-container">
              <canvas id="pieChart"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Reminders and Transactions -->
    <div class="row">
      <div class="col-lg-6">
        <div class="card glass">
          <div class="card-header">
            <i class="fas fa-bell me-2"></i><span data-translate="upcoming_bills_reminders">Upcoming Bills / Reminders</span>
          </div>
          <div class="card-body">
            <ul class="reminder-list">
              <li data-translate="electricity_bill">Electricity Bill Due - 10 Sept</li>
              <li data-translate="gas_bill">Gas Bill Due - 12 Sept</li>
              <li data-translate="internet_bill">Internet Bill Due - 15 Sept</li>
              <li data-translate="credit_card_payment">Credit Card Payment - 18 Sept</li>
              <li data-translate="water_bill">Water Bill Due - 22 Sept</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Recent Transactions -->
      <div class="col-lg-6">
        <div class="card glass">
          <div class="card-header">
            <i class="fas fa-exchange-alt me-2"></i><span data-translate="recent_transactions">Recent Transactions</span>
          </div>
          <div class="card-body">
            <h6 class="mb-3" style="color: var(--success);"><i class="fas fa-arrow-down me-2"></i><span data-translate="income">Income</span></h6>
            <ul class="transaction-list mb-4">
              <?php 
              if ($latest_income->num_rows > 0) {
                while($row = $latest_income->fetch_assoc()){ 
              ?>
                <li>
                  <div>
                    <div class="fw-bold"><?php echo $row['source']; ?></div>
                    <small class="text-muted"><?php echo $row['date']; ?></small>
                  </div>
                  <span class="income-badge">+<?php echo number_format($row['amount']); ?> PKR</span>
                </li>
              <?php 
                }
              } else {
                echo '<li class="text-muted" data-translate="no_income_transactions">No income transactions found</li>';
              }
              ?>
            </ul>
            
            <h6 class="mb-3" style="color: var(--danger);"><i class="fas fa-arrow-up me-2"></i><span data-translate="expense">Expense</span></h6>
            <ul class="transaction-list">
              <?php 
              if ($latest_expense->num_rows > 0) {
                while($row = $latest_expense->fetch_assoc()){ 
              ?>
                <li>
                  <div>
                    <div class="fw-bold"><?php echo $row['category']; ?></div>
                    <small class="text-muted"><?php echo $row['date']; ?></small>
                  </div>
                  <span class="expense-badge">-<?php echo number_format($row['amount']); ?> PKR</span>
                </li>
              <?php 
                }
              } else {
                echo '<li class="text-muted" data-translate="no_expense_transactions">No expense transactions found</li>';
              }
              ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Theme Color Changer Logic
  document.getElementById('themeColorPicker').addEventListener('input', function(e) {
    const root = document.documentElement;
    const newColor = e.target.value;
    
    root.style.setProperty('--theme-base-color', newColor);

    const hexToRgb = hex => {
      const bigint = parseInt(hex.slice(1), 16);
      const r = (bigint >> 16) & 255;
      const g = (bigint >> 8) & 255;
      const b = bigint & 255;
      return [r, g, b];
    };

    const rgbToHex = (r, g, b) => '#' + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1);

    const adjustColor = (hex, percent) => {
      let [r, g, b] = hexToRgb(hex);
      r = Math.max(0, Math.min(255, Math.floor(r * (1 + percent))));
      g = Math.max(0, Math.min(255, Math.floor(g * (1 + percent))));
      b = Math.max(0, Math.min(255, Math.floor(b * (1 + percent))));
      return rgbToHex(r, g, b);
    };
    
    const primaryDark = adjustColor(newColor, -0.3);
    const accentColor = adjustColor(newColor, 0.4);

    root.style.setProperty('--primary', newColor);
    root.style.setProperty('--primary-dark', primaryDark);
    root.style.setProperty('--accent', accentColor);
  });

  // Income vs Expense Bar Chart
  new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
      labels: ['Income', 'Expense', 'Balance'],
      datasets: [{
        label: 'Amount (PKR)',
        data: [<?php echo $income; ?>, <?php echo $expense; ?>, <?php echo $balance; ?>],
        backgroundColor: [
          'rgba(67, 233, 123, 0.7)',
          'rgba(230, 57, 70, 0.7)',
          'rgba(76, 201, 240, 0.7)'
        ],
        borderColor: ['#43e97b', '#e63946', '#4cc9f0'],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: {
          beginAtZero: true,
          ticks: { color: '#fff' },
          grid: { color: 'rgba(255, 255, 255, 0.1)' }
        },
        x: {
          ticks: { color: '#fff' },
          grid: { display: false }
        }
      },
      plugins: {
        legend: { display: false }
      }
    }
  });

  // Expense by Category Pie Chart
  new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: {
      labels: <?php echo json_encode($categories); ?>,
      datasets: [{
        data: <?php echo json_encode($categoryTotals); ?>,
        backgroundColor: [
          'rgba(255, 99, 132, 0.7)',
          'rgba(54, 162, 235, 0.7)',
          'rgba(255, 206, 86, 0.7)',
          'rgba(75, 192, 192, 0.7)',
          'rgba(153, 102, 255, 0.7)',
          'rgba(255, 159, 64, 0.7)'
        ],
        borderColor: '#fff',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'right',
          labels: { color: '#fff' }
        }
      }
    }
  });

  // Google Translate API Initialization
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'en',
      layout: google.translate.TranslateElement.InlineLayout.SELECT,
      autoDisplay: false
    }, 'google_translate_element');
  }
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</body>
</html>