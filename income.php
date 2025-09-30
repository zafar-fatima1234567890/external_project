<?php
session_start();
include("db.php");

// Agar user login nahi hai
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// Default current month/year
$currentMonth = isset($_GET['month']) ? (int)$_GET['month'] : date('m');
$currentYear  = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

// ✅ Sirf selected month/year ki income
$incomeQuery = $conn->prepare("
    SELECT SUM(amount) as total 
    FROM incom 
    WHERE user_id = ? 
      AND MONTH(date) = ? 
      AND YEAR(date) = ?
");
$incomeQuery->bind_param("iii", $user_id, $currentMonth, $currentYear);
$incomeQuery->execute();
$result = $incomeQuery->get_result();
$income = $result ? ($result->fetch_assoc()['total'] ?? 0) : 0;

// ✅ Products (sab users ko show karne ke liye, unique item names)
$itemsQuery = $conn->query("SELECT DISTINCT name FROM pro");

// Agar query fail ho jaye to error dikhaye
if (!$itemsQuery) {
    die("Products query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title data-i18n="page_title">Finance ERP - Income & Shopping Plan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/i18next@23.15.1/dist/umd/i18next.min.js"></script>
  <style>
    :root {
      --primary: #0047AB; /* Navy Blue */
      --primary-dark: #003366; /* Dark Blue */
      --secondary: #228B22; /* Forest Green */
      --accent: #4cc9f0; /* Light Blue */
      --success: #43e97b; /* Lime Green */
      --warning: #f4a261; /* Soft Orange */
      --danger: #e63946; /* Soft Red */
      --light: rgba(255, 255, 255, 0.1); /* Glass effect background */
      --dark: rgba(0, 0, 0, 0.2); /* Dark glass overlay */
      --glass-bg: rgba(255, 255, 255, 0.1); /* Glass background */
      --glass-border: rgba(255, 255, 255, 0.2); /* Glass border */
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
    
    /* Floating particles animation */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: 
        radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
      animation: float 20s ease-in-out infinite;
      pointer-events: none;
      z-index: -1;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      33% { transform: translateY(-20px) rotate(120deg); }
      66% { transform: translateY(20px) rotate(240deg); }
    }
    
    /* Glassmorphism utility classes */
    .glass {
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--glass-border);
      box-shadow: var(--glass-shadow);
      border-radius: 15px;
    }
    
    .glass-dark {
      background: var(--dark);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--glass-border);
      box-shadow: var(--glass-shadow);
      border-radius: 15px;
    }
    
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
    
    /* Language Selector */
    .language-select {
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
    
    .language-select:hover,
    .language-select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 8px rgba(0, 71, 171, 0.3);
      background: rgba(255, 255, 255, 0.15);
      outline: none;
    }
    
    /* Content Area */
    .content {
      margin-left: calc(var(--sidebar-width) + 30px);
      padding: 40px;
      padding-top: 110px;
      transition: var(--transition);
    }
    
    /* Buttons */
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
    
    .btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: var(--transition);
    }
    
    .btn:hover::before {
      left: 100%;
    }
    
    .btn-outline-primary {
      background: var(--glass-bg);
      border: 1px solid var(--primary);
      color: #fff;
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
    }
    
    .btn-outline-primary:hover {
      background: rgba(0, 71, 171, 0.2);
      border-color: var(--primary-dark);
      color: #fff;
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }
    
    .btn-primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      box-shadow: 0 6px 20px rgba(0, 71, 171, 0.3);
    }
    
    .btn-primary:hover {
      background: linear-gradient(135deg, var(--primary-dark), var(--primary));
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(0, 71, 171, 0.4);
    }
    
    .btn-success {
      background: linear-gradient(135deg, var(--success), var(--secondary));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      box-shadow: 0 6px 20px rgba(67, 233, 123, 0.3);
    }
    
    .btn-success:hover {
      background: linear-gradient(135deg, var(--secondary), var(--success));
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(67, 233, 123, 0.4);
    }
    
    .btn-danger {
      background: linear-gradient(135deg, var(--danger), rgba(230, 57, 70, 0.2));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      box-shadow: 0 6px 20px rgba(230, 57, 70, 0.3);
    }
    
    .btn-danger:hover {
      background: linear-gradient(135deg, rgba(230, 57, 70, 0.2), var(--danger));
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(230, 57, 70, 0.4);
    }
    
    .btn-info {
      background: linear-gradient(135deg, var(--accent), var(--primary));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      box-shadow: 0 6px 20px rgba(76, 201, 240, 0.3);
    }
    
    .btn-info:hover {
      background: linear-gradient(135deg, var(--primary), var(--accent));
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(76, 201, 240, 0.4);
    }
    
    .btn-secondary {
      background: linear-gradient(135deg, #6c757d, rgba(108, 117, 125, 0.2));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      box-shadow: 0 6px 20px rgba(108, 117, 125, 0.3);
    }
    
    .btn-secondary:hover {
      background: linear-gradient(135deg, rgba(108, 117, 125, 0.2), #6c757d);
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(108, 117, 125, 0.4);
    }
    
    /* Header Styling */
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
    
    .header::before {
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
      from {
        opacity: 0;
        transform: translateY(-50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .page-title {
      font-weight: 800;
      margin-bottom: 0.5rem;
      font-size: 2.5rem;
      color: #fff;
      text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }
    
    .page-subtitle {
      font-weight: 300;
      opacity: 0.9;
      color: #fff;
    }
    
    /* Income Display */
    .income-display {
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--glass-border);
      box-shadow: var(--glass-shadow);
      color: #fff;
      border-radius: 15px;
      padding: 2rem;
      margin-bottom: 2rem;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    
    .income-display::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: var(--transition);
    }
    
    .income-display:hover::before {
      left: 100%;
    }
    
    .income-display:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
    }
    
    .income-display h4 {
      font-weight: 600;
      margin-bottom: 0.8rem;
      font-size: 1.4rem;
      opacity: 0.9;
      color: #fff;
    }
    
    .income-display h2 {
      font-size: 2.8rem;
      font-weight: 800;
      color: #fff;
      text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }
    
    .income-display p {
      color: rgba(255, 255, 255, 0.9);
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
    
    /* Card Styling */
    .card {
      border-radius: 15px;
      border: 1px solid var(--glass-border);
      margin-bottom: 2rem;
      transition: var(--transition);
      animation: fadeIn 1s ease-out;
      animation-fill-mode: both;
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      box-shadow: var(--glass-shadow);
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
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      color: #fff;
      font-weight: 600;
      padding: 1.5rem 2rem;
      border-bottom: 1px solid var(--glass-border);
      border-radius: 15px 15px 0 0;
    }
    
    .card-body {
      padding: 2.5rem;
      background: transparent;
      backdrop-filter: none;
    }
    
    /* Form Elements */
    .form-control {
      border-radius: 12px;
      padding: 0.9rem 1.2rem;
      border: 1px solid var(--glass-border);
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      color: #fff;
      transition: var(--transition);
      font-size: 1rem;
    }
    
    .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 8px rgba(0, 71, 171, 0.3);
      background: rgba(255, 255, 255, 0.15);
      outline: none;
    }
    
    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.7);
    }
    
    .form-label {
      font-weight: 600;
      margin-bottom: 0.7rem;
      color: #fff;
      text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
    }
    
    .form-check-input {
      border: 1px solid var(--glass-border);
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
    }
    
    .form-check-input:checked {
      background-color: var(--primary);
      border-color: var(--primary-dark);
    }
    
    .form-check-input:focus {
      box-shadow: 0 0 8px rgba(0, 71, 171, 0.3);
    }
    
    .form-check-label {
      color: #fff;
      font-weight: 500;
      margin-left: 10px;
      cursor: pointer;
    }
    
    /* Table Styling */
    .table {
      border-collapse: separate;
      border-spacing: 0;
      width: 100%;
      border-radius: 12px;
      overflow: hidden;
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--glass-border);
    }
    
    .table th {
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      color: #fff;
      font-weight: 600;
      padding: 1.2rem;
      text-align: left;
      border-bottom: 1px solid var(--glass-border);
    }
    
    .table td {
      padding: 1.2rem;
      vertical-align: middle;
      border-bottom: 1px solid var(--glass-border);
      color: #fff;
    }
    
    .table tr:last-child td {
      border-bottom: none;
    }
    
    .table tr:nth-child(even) {
      background: rgba(255, 255, 255, 0.05);
    }
    
    .table tr:hover {
      background: rgba(255, 255, 255, 0.15);
      transition: var(--transition);
    }
    
    .table-primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    }
    
    .amount-positive {
      color: var(--success);
      font-weight: 700;
      font-size: 1.1rem;
    }
    
    /* Shopping Planner Specific Styles */
    .item-checkbox {
      padding: 12px 15px;
      margin: 8px 0;
      border-radius: 8px;
      transition: var(--transition);
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      display: flex;
      align-items: center;
    }
    
    .item-checkbox:hover {
      background: rgba(255, 255, 255, 0.15);
      transform: scale(1.02);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    }
    
    .store-badge {
      background: linear-gradient(135deg, var(--success), var(--secondary));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      color: #fff;
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
    }
    
    .budget-status {
      padding: 15px;
      border-radius: 10px;
      margin-top: 20px;
      font-weight: 600;
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      box-shadow: var(--glass-shadow);
      color: #fff;
    }
    
    .budget-status.bg-success {
      background: linear-gradient(135deg, var(--success), rgba(67, 233, 123, 0.2));
    }
    
    .budget-status.bg-danger {
      background: linear-gradient(135deg, var(--danger), rgba(230, 57, 70, 0.2));
    }
    
    .progress {
      height: 12px;
      border-radius: 10px;
      margin: 15px 0;
      background: var(--dark);
      border: 1px solid var(--glass-border);
    }
    
    .progress-bar {
      border-radius: 10px;
      background: linear-gradient(135deg, var(--accent), var(--success));
    }
    
    .progress-bar.bg-success {
      background: linear-gradient(135deg, var(--success), var(--secondary));
    }
    
    .progress-bar.bg-danger {
      background: linear-gradient(135deg, var(--danger), rgba(230, 57, 70, 0.2));
    }
    
    /* Alerts */
    .alert {
      border-radius: 12px;
      border: 1px solid var(--glass-border);
      font-weight: 500;
      padding: 1rem 1.5rem;
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      box-shadow: var(--glass-shadow);
      color: #fff;
    }
    
    .alert-info {
      background: linear-gradient(135deg, var(--accent), var(--primary));
    }
    
    /* Items Container Scrollbar */
    .items-container::-webkit-scrollbar {
      width: 8px;
    }
    
    .items-container::-webkit-scrollbar-track {
      background: var(--glass-bg);
      border-radius: 10px;
    }
    
    .items-container::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      border-radius: 10px;
      border: 1px solid var(--glass-border);
    }
    
    .items-container::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(135deg, var(--secondary), var(--primary));
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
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
      
      .card {
        margin-bottom: 1.5rem;
      }
      
      .header {
        text-align: center;
        padding: 1.5rem;
      }
      
      .page-title {
        font-size: 2rem;
      }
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
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }
    
    ::-webkit-scrollbar-track {
      background: var(--glass-bg);
      border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      border-radius: 10px;
      border: 1px solid var(--glass-border);
    }
    
    ::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(135deg, var(--secondary), var(--primary));
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }
  </style>
</head>
<body>

<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top glass">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">
      <i class="fas fa-chart-line"></i> <span data-i18n="navbar_brand">Finance ERP</span>
    </a>
    <div class="d-flex align-items-center">
      <select class="language-select me-2" onchange="changeLanguage(this.value)">
        <option value="en">English</option>
        <option value="es">Español</option>
        <option value="fr">Français</option>
        <option value="de">Deutsch</option>
        <option value="it">Italiano</option>
        <option value="pt">Português</option>
        <option value="ru">Русский</option>
        <option value="zh">中文</option>
        <option value="ja">日本語</option>
        <option value="ko">한국어</option>
        <option value="ar">العربية</option>
        <option value="hi">हिन्दी</option>
        <option value="bn">বাংলা</option>
        <option value="tr">Türkçe</option>
        <option value="nl">Nederlands</option>
        <option value="sv">Svenska</option>
        <option value="pl">Polski</option>
        <option value="vi">Tiếng Việt</option>
        <option value="th">ไทย</option>
        <option value="fa">فارسی</option>
      </select>
      <a href="profile.php" class="btn btn-outline-primary btn-sm me-2">
        <i class="fas fa-user"></i> <span data-i18n="profile">Profile</span>
      </a>
      <a href="logout.php" class="btn btn-danger btn-sm">
        <i class="fas fa-sign-out-alt"></i> <span data-i18n="logout">Logout</span>
      </a>
    </div>
  </div>
</nav>

<!-- Sidebar -->
<div class="sidebar glass">
  <div class="sidebar-header">
    <h5 class="mb-0" data-i18n="sidebar_header">Navigation Menu</h5>
  </div>
  <a href="dashboard.php" class="<?php echo ($current_page=='dashboard.php')?'active':''; ?>">
    <i class="fas fa-home"></i> <span data-i18n="dashboard">Dashboard</span>
  </a>
  <a href="income.php" class="<?php echo ($current_page=='income.php')?'active':''; ?>">
    <i class="fas fa-money-bill-wave"></i> <span data-i18n="income_shopping">Income + Shopping Plan</span>
  </a>
  <a href="sss.php" class="<?php echo ($current_page=='add-income.php')?'active':''; ?>">
    <i class="fas fa-plus-circle"></i> <span data-i18n="add_income">Add Income</span>
  </a>
  <a href="submit.php" class="<?php echo ($current_page=='budget.php')?'active':''; ?>">
    <i class="fas fa-chart-pie"></i> <span data-i18n="budget">Budget</span>
  </a>
  <a href="report.php" class="<?php echo ($current_page=='reports.php')?'active':''; ?>">
    <i class="fas fa-file-alt"></i> <span data-i18n="reports">Reports</span>
  </a>
  <a href="profile.php" class="<?php echo ($current_page=='profile.php')?'active':''; ?>">
    <i class="fas fa-user-circle"></i> <span data-i18n="profile">Profile</span>
  </a>
</div>

<!-- Page Content -->
<div class="content">
  <div class="header glass">
    <h1 class="page-title"><i class="fas fa-money-bill-wave me-2"></i> <span data-i18n="page_title">Income & Shopping Planner</span></h1>
    <p class="page-subtitle" data-i18n="page_subtitle">Manage your income and plan your shopping efficiently</p>
  </div>

  <div class="row mb-4">
    <div class="col-md-8 mx-auto">
      <div class="income-display glass">
        <h4><i class="fas fa-wallet me-2"></i> <span data-i18n="monthly_budget">My Monthly Budget</span></h4>
        <h2 class="display-4 fw-bold"><?php echo number_format($income); ?> PKR</h2>
        <p class="mb-0" data-i18n="budget_plan">Plan your shopping within your budget</p>
      </div>
    </div>
  </div>
  <div class="row mb-4">
    <div class="col-md-8 mx-auto">
      <form method="get" class="filter-form">
        <select name="month" class="form-select me-2" style="width:150px;">
          <?php
          for ($m = 1; $m <= 12; $m++) {
              $selected = ($m == $currentMonth) ? "selected" : "";
              echo "<option value='$m' $selected data-i18n='month_$m'>".date("F", mktime(0,0,0,$m,1))."</option>";
          }
          ?>
        </select>
        <select name="year" class="form-select me-2" style="width:120px;">
          <?php
          for ($y = date('Y')-5; $y <= date('Y')+1; $y++) {
              $selected = ($y == $currentYear) ? "selected" : "";
              echo "<option value='$y' $selected>$y</option>";
          }
          ?>
        </select>
        <button type="submit" class="btn btn-primary" data-i18n="filter">Filter</button>
      </form>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-5">
      <div class="card glass">
        <div class="card-header">
          <i class="fas fa-list me-2"></i> <span data-i18n="select_items">Select Items for Your Shopping List</span>
        </div>
        <div class="card-body">
          <form method="post">
            <div class="mb-3">
              <input type="text" id="searchItems" class="form-control" placeholder="Search items..." data-i18n="[placeholder]search_items" onkeyup="filterItems()">
            </div>
            <div class="items-container" style="max-height: 400px; overflow-y: auto;">
              <?php while($row = $itemsQuery->fetch_assoc()): ?>
                <div class="item-checkbox">
                  <input class="form-check-input" type="checkbox" name="items[]" value="<?php echo $row['name']; ?>" id="item-<?php echo preg_replace('/[^a-zA-Z0-9]/', '-', $row['name']); ?>">
                  <label class="form-check-label ms-2" for="item-<?php echo preg_replace('/[^a-zA-Z0-9]/', '-', $row['name']); ?>">
                    <?php echo $row['name']; ?>
                  </label>
                </div>
              <?php endwhile; ?>
            </div>
            <button type="submit" class="btn btn-primary w-100 mt-3">
              <i class="fas fa-calculator me-2"></i> <span data-i18n="find_cheapest">Find Cheapest Plan</span>
            </button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-7">
      <?php if(isset($_POST['items'])): ?>
        <div class="card glass">
          <div class="card-header">
            <i class="fas fa-receipt me-2"></i> <span data-i18n="cheapest_plan">Suggested Cheapest Shopping Plan</span>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th data-i18n="item">Item</th>
                    <th data-i18n="store">Store</th>
                    <th data-i18n="price">Price (PKR)</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $total = 0;
                  foreach($_POST['items'] as $item){
                    $item = $conn->real_escape_string($item); // ✅ Security fix
                    $cheapest = $conn->query("SELECT store, price 
                                             FROM pro
                                             WHERE name='$item' 
                                             ORDER BY price ASC 
                                             LIMIT 1")->fetch_assoc();

                    echo "<tr>
                            <td>{$item}</td>
                            <td><span class='store-badge'>{$cheapest['store']}</span></td>
                            <td class='fw-bold'>" . number_format($cheapest['price']) . "</td>
                          </tr>";

                    $total += $cheapest['price'];
                  }
                  ?>
                  <tr class="table-primary">
                    <td colspan="2" class="fw-bold" data-i18n="total">TOTAL</td>
                    <td class="fw-bold"><?php echo number_format($total); ?> PKR</td>
                  </tr>
                </tbody>
              </table>
            </div>
            
            <div class="budget-status <?php echo ($total <= $income) ? 'bg-success' : 'bg-danger'; ?> text-white p-3 rounded">
              <?php if($total <= $income): ?>
                <i class="fas fa-check-circle me-2"></i> <span data-i18n="within_budget">This shopping list is within your budget!</span>
              <?php else: ?>
                <i class="fas fa-exclamation-circle me-2"></i> <span data-i18n="exceeds_budget">This shopping list exceeds your budget by <?php echo number_format($total - $income); ?> PKR</span>
              <?php endif; ?>
            </div>
            
            <div class="mt-3">
              <p class="mb-1" data-i18n="budget_utilization">Budget utilization:</p>
              <div class="progress">
                <div class="progress-bar <?php echo ($total <= $income) ? 'bg-success' : 'bg-danger'; ?>" 
                     role="progressbar" 
                     style="width: <?php echo ($income > 0) ? min(100, ($total / $income) * 100) : 0; ?>%" 
                     aria-valuenow="<?php echo ($income > 0) ? ($total / $income) * 100 : 0; ?>" 
                     aria-valuemin="0" 
                     aria-valuemax="100">
                </div>
              </div>
              <div class="d-flex justify-content-between">
                <small>0 PKR</small>
                <small><?php echo number_format($income); ?> PKR</small>
              </div>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="card glass">
          <div class="card-header">
            <i class="fas fa-info-circle me-2"></i> <span data-i18n="how_it_works">How It Works</span>
          </div>
          <div class="card-body">
            <p data-i18n="how_it_works_desc">Select items from the list to create your shopping list. Our system will find the cheapest available prices across stores and create an optimized shopping plan for you.</p>
            <ol>
              <li data-i18n="how_it_works_step1">Select the items you need to buy</li>
              <li data-i18n="how_it_works_step2">Click "Find Cheapest Plan"</li>
              <li data-i18n="how_it_works_step3">We'll show you where to buy each item at the lowest price</li>
              <li data-i18n="how_it_works_step4">We'll also check if it fits within your monthly budget</li>
            </ol>
            <div class="alert alert-info">
              <i class="fas fa-lightbulb me-2"></i> <span data-i18n="no_items_selected">You haven't selected any items yet. Choose items from the list to get started.</span>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<script>
// Language translations object
const translations = {
    en: {
        page_title: "Finance ERP - Income & Shopping Plan",
        navbar_brand: "Finance ERP",
        profile: "Profile",
        logout: "Logout",
        sidebar_header: "Navigation Menu",
        dashboard: "Dashboard",
        income_shopping: "Income + Shopping Plan",
        add_income: "Add Income",
        budget: "Budget",
        reports: "Reports",
        monthly_budget: "My Monthly Budget",
        budget_plan: "Plan your shopping within your budget",
        filter: "Filter",
        select_items: "Select Items for Your Shopping List",
        search_items: "Search items...",
        find_cheapest: "Find Cheapest Plan",
        cheapest_plan: "Suggested Cheapest Shopping Plan",
        item: "Item",
        store: "Store",
        price: "Price (PKR)",
        total: "TOTAL",
        within_budget: "This shopping list is within your budget!",
        exceeds_budget: "This shopping list exceeds your budget by {{amount}} PKR",
        budget_utilization: "Budget utilization:",
        how_it_works: "How It Works",
        how_it_works_desc: "Select items from the list to create your shopping list. Our system will find the cheapest available prices across stores and create an optimized shopping plan for you.",
        how_it_works_step1: "Select the items you need to buy",
        how_it_works_step2: "Click 'Find Cheapest Plan'",
        how_it_works_step3: "We'll show you where to buy each item at the lowest price",
        how_it_works_step4: "We'll also check if it fits within your monthly budget",
        no_items_selected: "You haven't selected any items yet. Choose items from the list to get started.",
        month_1: "January",
        month_2: "February",
        month_3: "March",
        month_4: "April",
        month_5: "May",
        month_6: "June",
        month_7: "July",
        month_8: "August",
        month_9: "September",
        month_10: "October",
        month_11: "November",
        month_12: "December"
    },
    es: {
        page_title: "ERP Financiero - Ingresos y Plan de Compras",
        navbar_brand: "ERP Financiero",
        profile: "Perfil",
        logout: "Cerrar sesión",
        sidebar_header: "Menú de Navegación",
        dashboard: "Tablero",
        income_shopping: "Ingresos + Plan de Compras",
        add_income: "Agregar Ingresos",
        budget: "Presupuesto",
        reports: "Informes",
        monthly_budget: "Mi Presupuesto Mensual",
        budget_plan: "Planifica tus compras dentro de tu presupuesto",
        filter: "Filtrar",
        select_items: "Selecciona Artículos para tu Lista de Compras",
        search_items: "Buscar artículos...",
        find_cheapest: "Encontrar el Plan Más Barato",
        cheapest_plan: "Plan de Compras Más Barato Sugerido",
        item: "Artículo",
        store: "Tienda",
        price: "Precio (PKR)",
        total: "TOTAL",
        within_budget: "¡Esta lista de compras está dentro de tu presupuesto!",
        exceeds_budget: "Esta lista de compras excede tu presupuesto por {{amount}} PKR",
        budget_utilization: "Utilización del presupuesto:",
        how_it_works: "Cómo Funciona",
        how_it_works_desc: "Selecciona artículos de la lista para crear tu lista de compras. Nuestro sistema encontrará los precios más baratos disponibles en las tiendas y creará un plan de compras optimizado para ti.",
        how_it_works_step1: "Selecciona los artículos que necesitas comprar",
        how_it_works_step2: "Haz clic en 'Encontrar el Plan Más Barato'",
        how_it_works_step3: "Te mostraremos dónde comprar cada artículo al precio más bajo",
        how_it_works_step4: "También verificaremos si se ajusta a tu presupuesto mensual",
        no_items_selected: "Aún no has seleccionado ningún artículo. Elige artículos de la lista para comenzar.",
        month_1: "Enero",
        month_2: "Febrero",
        month_3: "Marzo",
        month_4: "Abril",
        month_5: "Mayo",
        month_6: "Junio",
        month_7: "Julio",
        month_8: "Agosto",
        month_9: "Septiembre",
        month_10: "Octubre",
        month_11: "Noviembre",
        month_12: "Diciembre"
    },
    fr: {
        page_title: "ERP Financier - Revenus et Plan d'Achat",
        navbar_brand: "ERP Financier",
        profile: "Profil",
        logout: "Déconnexion",
        sidebar_header: "Menu de Navigation",
        dashboard: "Tableau de bord",
        income_shopping: "Revenus + Plan d'Achat",
        add_income: "Ajouter des revenus",
        budget: "Budget",
        reports: "Rapports",
        monthly_budget: "Mon Budget Mensuel",
        budget_plan: "Planifiez vos achats dans les limites de votre budget",
        filter: "Filtrer",
        select_items: "Sélectionnez les articles pour votre liste d'achats",
        search_items: "Rechercher des articles...",
        find_cheapest: "Trouver le plan le moins cher",
        cheapest_plan: "Plan d'achat le moins cher suggéré",
        item: "Article",
        store: "Magasin",
        price: "Prix (PKR)",
        total: "TOTAL",
        within_budget: "Cette liste d'achats respecte votre budget !",
        exceeds_budget: "Cette liste d'achats dépasse votre budget de {{amount}} PKR",
        budget_utilization: "Utilisation du budget :",
        how_it_works: "Comment ça fonctionne",
        how_it_works_desc: "Sélectionnez des articles dans la liste pour créer votre liste d'achats. Notre système trouvera les prix les plus bas disponibles dans les magasins et créera un plan d'achat optimisé pour vous.",
        how_it_works_step1: "Sélectionnez les articles que vous devez acheter",
        how_it_works_step2: "Cliquez sur 'Trouver le plan le moins cher'",
        how_it_works_step3: "Nous vous montrerons où acheter chaque article au prix le plus bas",
        how_it_works_step4: "Nous vérifierons également si cela respecte votre budget mensuel",
        no_items_selected: "Vous n'avez pas encore sélectionné d'articles. Choisissez des articles dans la liste pour commencer.",
        month_1: "Janvier",
        month_2: "Février",
        month_3: "Mars",
        month_4: "Avril",
        month_5: "Mai",
        month_6: "Juin",
        month_7: "Juillet",
        month_8: "Août",
        month_9: "Septembre",
        month_10: "Octobre",
        month_11: "Novembre",
        month_12: "Décembre"
    },
    de: {
        page_title: "Finanz-ERP - Einkommen & Einkaufsplan",
        navbar_brand: "Finanz-ERP",
        profile: "Profil",
        logout: "Abmelden",
        sidebar_header: "Navigationsmenü",
        dashboard: "Dashboard",
        income_shopping: "Einkommen + Einkaufsplan",
        add_income: "Einkommen hinzufügen",
        budget: "Budget",
        reports: "Berichte",
        monthly_budget: "Mein Monatsbudget",
        budget_plan: "Planen Sie Ihre Einkäufe innerhalb Ihres Budgets",
        filter: "Filtern",
        select_items: "Wählen Sie Artikel für Ihre Einkaufsliste aus",
        search_items: "Artikel suchen...",
        find_cheapest: "Günstigsten Plan finden",
        cheapest_plan: "Vorgeschlagener günstigster Einkaufsplan",
        item: "Artikel",
        store: "Geschäft",
        price: "Preis (PKR)",
        total: "GESAMT",
        within_budget: "Diese Einkaufsliste liegt innerhalb Ihres Budgets!",
        exceeds_budget: "Diese Einkaufsliste überschreitet Ihr Budget um {{amount}} PKR",
        budget_utilization: "Budgetauslastung:",
        how_it_works: "So funktioniert's",
        how_it_works_desc: "Wählen Sie Artikel aus der Liste aus, um Ihre Einkaufsliste zu erstellen. Unser System findet die günstigsten verfügbaren Preise in den Geschäften und erstellt einen optimierten Einkaufsplan für Sie.",
        how_it_works_step1: "Wählen Sie die Artikel aus, die Sie kaufen müssen",
        how_it_works_step2: "Klicken Sie auf 'Günstigsten Plan finden'",
        how_it_works_step3: "Wir zeigen Ihnen, wo Sie jeden Artikel zum niedrigsten Preis kaufen können",
        how_it_works_step4: "Wir prüfen auch, ob es in Ihr monatliches Budget passt",
        no_items_selected: "Sie haben noch keine Artikel ausgewählt. Wählen Sie Artikel aus der Liste, um zu beginnen.",
        month_1: "Januar",
        month_2: "Februar",
        month_3: "März",
        month_4: "April",
        month_5: "Mai",
        month_6: "Juni",
        month_7: "Juli",
        month_8: "August",
        month_9: "September",
        month_10: "Oktober",
        month_11: "Noviembre",
        month_12: "Dezember"
    },
    it: {
        page_title: "ERP Finanziario - Redditi e Piano di Acquisti",
        navbar_brand: "ERP Finanziario",
        profile: "Profilo",
        logout: "Esci",
        sidebar_header: "Menu di Navigazione",
        dashboard: "Dashboard",
        income_shopping: "Redditi + Piano di Acquisti",
        add_income: "Aggiungi Reddito",
        budget: "Budget",
        reports: "Rapporti",
        monthly_budget: "Il Mio Budget Mensile",
        budget_plan: "Pianifica i tuoi acquisti entro il tuo budget",
        filter: "Filtra",
        select_items: "Seleziona Articoli per la Tua Lista della Spesa",
        search_items: "Cerca articoli...",
        find_cheapest: "Trova il Piano Più Economico",
        cheapest_plan: "Piano di Acquisti Più Economico Suggerito",
        item: "Articolo",
        store: "Negozio",
        price: "Prezzo (PKR)",
        total: "TOTALE",
        within_budget: "Questa lista della spesa è entro il tuo budget!",
        exceeds_budget: "Questa lista della spesa supera il tuo budget di {{amount}} PKR",
        budget_utilization: "Utilizzo del budget:",
        how_it_works: "Come Funziona",
        how_it_works_desc: "Seleziona articoli dalla lista per creare la tua lista della spesa. Il nostro sistema troverà i prezzi più economici disponibili nei negozi e creerà un piano di acquisti ottimizzato per te.",
        how_it_works_step1: "Seleziona gli articoli che devi acquistare",
        how_it_works_step2: "Clicca su 'Trova il Piano Più Economico'",
        how_it_works_step3: "Ti mostreremo dove acquistare ogni articolo al prezzo più basso",
        how_it_works_step4: "Controlleremo anche se rientra nel tuo budget mensile",
        no_items_selected: "Non hai ancora selezionato alcun articolo. Scegli articoli dalla lista per iniziare.",
        month_1: "Gennaio",
        month_2: "Febbraio",
        month_3: "Marzo",
        month_4: "Aprile",
        month_5: "Maggio",
        month_6: "Giugno",
        month_7: "Luglio",
        month_8: "Agosto",
        month_9: "Settembre",
        month_10: "Ottobre",
        month_11: "Novembre",
        month_12: "Dicembre"
    },
    pt: {
        page_title: "ERP Financeiro - Renda e Plano de Compras",
        navbar_brand: "ERP Financeiro",
        profile: "Perfil",
        logout: "Sair",
        sidebar_header: "Menu de Navegação",
        dashboard: "Painel",
        income_shopping: "Renda + Plano de Compras",
        add_income: "Adicionar Renda",
        budget: "Orçamento",
        reports: "Relatórios",
        monthly_budget: "Meu Orçamento Mensual",
        budget_plan: "Planeje suas compras dentro do seu orçamento",
        filter: "Filtrar",
        select_items: "Selecione Itens para Sua Lista de Compras",
        search_items: "Pesquisar itens...",
        find_cheapest: "Encontrar o Plano Mais Barato",
        cheapest_plan: "Plano de Compras Mais Barato Sugerido",
        item: "Item",
        store: "Loja",
        price: "Preço (PKR)",
        total: "TOTAL",
        within_budget: "Esta lista de compras está dentro do seu orçamento!",
        exceeds_budget: "Esta lista de compras excede seu orçamento em {{amount}} PKR",
        budget_utilization: "Utilização do orçamento:",
        how_it_works: "Como Funciona",
        how_it_works_desc: "Selecione itens da lista para criar sua lista de compras. Nosso sistema encontrará os preços mais baratos disponíveis nas lojas e criará um plano de compras otimizado para você.",
        how_it_works_step1: "Selecione os itens que você precisa comprar",
        how_it_works_step2: "Clique em 'Encontrar o Plano Mais Barato'",
        how_it_works_step3: "Mostraremos onde comprar cada item pelo preço mais baixo",
        how_it_works_step4: "Também verificaremos se cabe no seu orçamento mensal",
        no_items_selected: "Você ainda não selecionou nenhum item. Escolha itens da lista para começar.",
        month_1: "Janeiro",
        month_2: "Fevereiro",
        month_3: "Março",
        month_4: "Abril",
        month_5: "Maio",
        month_6: "Junho",
        month_7: "Julho",
        month_8: "Agosto",
        month_9: "Setembro",
        month_10: "Outubro",
        month_11: "Novembro",
        month_12: "Dezembro"
    },
    ru: {
        page_title: "Финансовый ERP - Доходы и План Покупок",
        navbar_brand: "Финансовый ERP",
        profile: "Профиль",
        logout: "Выйти",
        sidebar_header: "Меню Навигации",
        dashboard: "Панель управления",
        income_shopping: "Доходы + План Покупок",
        add_income: "Добавить Доход",
        budget: "Бюджет",
        reports: "Отчеты",
        monthly_budget: "Мой Месячный Бюджет",
        budget_plan: "Планируйте покупки в рамках вашего бюджета",
        filter: "Фильтр",
        select_items: "Выберите товары для вашего списка покупок",
        search_items: "Поиск товаров...",
        find_cheapest: "Найти Самый Дешевый План",
        cheapest_plan: "Предложенный Самый Дешевый План Покупок",
        item: "Товар",
        store: "Магазин",
        price: "Цена (PKR)",
        total: "ИТОГО",
        within_budget: "Этот список покупок находится в рамках вашего бюджета!",
        exceeds_budget: "Этот список покупок превышает ваш бюджет на {{amount}} PKR",
        budget_utilization: "Использование бюджета:",
        how_it_works: "Как Это Работает",
        how_it_works_desc: "Выберите товары из списка, чтобы создать свой список покупок. Наша система найдет самые дешевые доступные цены в магазинах и создаст оптимизированный план покупок для вас.",
        how_it_works_step1: "Выберите товары, которые вам нужно купить",
        how_it_works_step2: "Нажмите 'Найти Самый Дешевый План'",
        how_it_works_step3: "Мы покажем, где купить каждый товар по самой низкой цене",
        how_it_works_step4: "Мы также проверим, вписывается ли это в ваш месячный бюджет",
        no_items_selected: "Вы еще не выбрали ни одного товара. Выберите товары из списка, чтобы начать.",
        month_1: "Январь",
        month_2: "Февраль",
        month_3: "Март",
        month_4: "Апрель",
        month_5: "Май",
        month_6: "Июнь",
        month_7: "Июль",
        month_8: "Август",
        month_9: "Сентябрь",
        month_10: "Октябрь",
        month_11: "Ноябрь",
        month_12: "Декабрь"
    },
    zh: {
        page_title: "财务ERP - 收入与购物计划",
        navbar_brand: "财务ERP",
        profile: "个人资料",
        logout: "退出",
        sidebar_header: "导航菜单",
        dashboard: "仪表板",
        income_shopping: "收入 + 购物计划",
        add_income: "添加收入",
        budget: "预算",
        reports: "报告",
        monthly_budget: "我的月度预算",
        budget_plan: "在您的预算内计划购物",
        filter: "筛选",
        select_items: "为您的购物清单选择商品",
        search_items: "搜索商品...",
        find_cheapest: "寻找最便宜的计划",
        cheapest_plan: "建议的最便宜购物计划",
        item: "商品",
        store: "商店",
        price: "价格 (PKR)",
        total: "总计",
        within_budget: "此购物清单在您的预算范围内！",
        exceeds_budget: "此购物清单超出您的预算 {{amount}} PKR",
        budget_utilization: "预算使用率：",
        how_it_works: "如何运作",
        how_it_works_desc: "从列表中选择商品以创建您的购物清单。我们的系统将找到商店中最便宜的可用价格，并为您创建优化的购物计划。",
        how_it_works_step1: "选择您需要购买的商品",
        how_it_works_step2: "点击“寻找最便宜的计划”",
        how_it_works_step3: "我们将显示每个商品的最低价格购买地点",
        how_it_works_step4: "我们还将检查是否符合您的月度预算",
        no_items_selected: "您尚未选择任何商品。从列表中选择商品开始。",
        month_1: "一月",
        month_2: "二月",
        month_3: "三月",
        month_4: "四月",
        month_5: "五月",
        month_6: "六月",
        month_7: "七月",
        month_8: "八月",
        month_9: "九月",
        month_10: "十月",
        month_11: "十一月",
        month_12: "十二月"
    },
    ja: {
        page_title: "ファイナンスERP - 収入とショッピング計画",
        navbar_brand: "ファイナンスERP",
        profile: "プロフィール",
        logout: "ログアウト",
        sidebar_header: "ナビゲーションメニュー",
        dashboard: "ダッシュボード",
        income_shopping: "収入 + ショッピング計画",
        add_income: "収入を追加",
        budget: "予算",
        reports: "レポート",
        monthly_budget: "私の月次予算",
        budget_plan: "予算内でショッピングを計画",
        filter: "フィルター",
        select_items: "ショッピングリストのアイテムを選択",
        search_items: "アイテムを検索...",
        find_cheapest: "最安のプランを見つける",
        cheapest_plan: "提案された最安のショッピングプラン",
        item: "アイテム",
        store: "店舗",
        price: "価格 (PKR)",
        total: "合計",
        within_budget: "このショッピングリストは予算内に収まっています！",
        exceeds_budget: "このショッピングリストは予算を{{amount}} PKR超えています",
        budget_utilization: "予算使用率：",
        how_it_works: "仕組み",
        how_it_works_desc: "リストからアイテムを選択してショッピングリストを作成します。システムが店舗で利用可能な最安価格を見つけ、最適化されたショッピングプランを作成します。",
        how_it_works_step1: "購入する必要のあるアイテムを選択",
        how_it_works_step2: "「最安のプランを見つける」をクリック",
        how_it_works_step3: "各アイテムを最安値で購入できる場所を表示します",
        how_it_works_step4: "月次予算に収まるかどうかも確認します",
        no_items_selected: "まだアイテムを選択していません。リストからアイテムを選んで始めましょう。",
        month_1: "1月",
        month_2: "2月",
        month_3: "3月",
        month_4: "4月",
        month_5: "5月",
        month_6: "6月",
        month_7: "7月",
        month_8: "8月",
        month_9: "9月",
        month_10: "10月",
        month_11: "11月",
        month_12: "12月"
    },
    ko: {
        page_title: "재무 ERP - 소득 및 쇼핑 계획",
        navbar_brand: "재무 ERP",
        profile: "프로필",
        logout: "로그아웃",
        sidebar_header: "내비게이션 메뉴",
        dashboard: "대시보드",
        income_shopping: "소득 + 쇼핑 계획",
        add_income: "소득 추가",
        budget: "예산",
        reports: "보고서",
        monthly_budget: "내 월간 예산",
        budget_plan: "예산 내에서 쇼핑 계획 세우기",
        filter: "필터",
        select_items: "쇼핑 리스트에 추가할 항목 선택",
        search_items: "항목 검색...",
        find_cheapest: "가장 저렴한 계획 찾기",
        cheapest_plan: "제안된 가장 저렴한 쇼핑 계획",
        item: "항목",
        store: "매장",
        price: "가격 (PKR)",
        total: "총계",
        within_budget: "이 쇼핑 리스트는 예산 내에 있습니다!",
        exceeds_budget: "이 쇼핑 리스트는 예산을 {{amount}} PKR 초과합니다",
        budget_utilization: "예산 사용률:",
        how_it_works: "작동 방식",
        how_it_works_desc: "리스트에서 항목을 선택하여 쇼핑 리스트를 작성하세요. 시스템이 매장에서 가장 저렴한 가격을 찾아 최적화된 쇼핑 계획을 작성합니다.",
        how_it_works_step1: "구매해야 할 항목을 선택하세요",
        how_it_works_step2: "'가장 저렴한 계획 찾기'를 클릭하세요",
        how_it_works_step3: "각 항목을 가장 저렴한 가격으로 구매할 수 있는 곳을 보여드립니다",
        how_it_works_step4: "월간 예산에 맞는지 확인합니다",
        no_items_selected: "아직 항목을 선택하지 않았습니다. 리스트에서 항목을 선택하여 시작하세요.",
        month_1: "1월",
        month_2: "2월",
        month_3: "3월",
        month_4: "4월",
        month_5: "5월",
        month_6: "6월",
        month_7: "7월",
        month_8: "8월",
        month_9: "9월",
        month_10: "10월",
        month_11: "11월",
        month_12: "12월"
    },
    ar: {
        page_title: "ERP المالي - الدخل وخطة التسوق",
        navbar_brand: "ERP المالي",
        profile: "الملف الشخصي",
        logout: "تسجيل الخروج",
        sidebar_header: "قائمة التنقل",
        dashboard: "لوحة التحكم",
        income_shopping: "الدخل + خطة التسوق",
        add_income: "إضافة دخل",
        budget: "الميزانية",
        reports: "التقارير",
        monthly_budget: "ميزانيتي الشهرية",
        budget_plan: "خطط لتسوقك ضمن ميزانيتك",
        filter: "تصفية",
        select_items: "اختر العناصر لقائمة التسوق الخاصة بك",
        search_items: "البحث عن العناصر...",
        find_cheapest: "ابحث عن الخطة الأرخص",
        cheapest_plan: "خطة التسوق الأرخص المقترحة",
        item: "عنصر",
        store: "متجر",
        price: "السعر (PKR)",
        total: "الإجمالي",
        within_budget: "قائمة التسوق هذه ضمن ميزانيتك!",
        exceeds_budget: "قائمة التسوق هذه تتجاوز ميزانيتك بمقدار {{amount}} PKR",
        budget_utilization: "استخدام الميزانية:",
        how_it_works: "كيف يعمل",
        how_it_works_desc: "اختر العناصر من القائمة لإنشاء قائمة التسوق الخاصة بك. سيقوم نظامنا بالعثور على أرخص الأسعار المتاحة في المتاجر وإنشاء خطة تسوق مثالية لك.",
        how_it_works_step1: "اختر العناصر التي تحتاج إلى شرائها",
        how_it_works_step2: "انقر على 'ابحث عن الخطة الأرخص'",
        how_it_works_step3: "سنعرض لك مكان شراء كل عنصر بأقل سعر",
        how_it_works_step4: "سنتحقق أيضًا مما إذا كانت تتناسب مع ميزانيتك الشهرية",
        no_items_selected: "لم تختار أي عناصر بعد. اختر عناصر من القائمة للبدء.",
        month_1: "يناير",
        month_2: "فبراير",
        month_3: "مارس",
        month_4: "أبريل",
        month_5: "مايو",
        month_6: "يونيو",
        month_7: "يوليو",
        month_8: "أغسطس",
        month_9: "سبتمبر",
        month_10: "أكتوبر",
        month_11: "نوفمبر",
        month_12: "ديسمبر"
    },
    hi: {
        page_title: "वित्तीय ERP - आय और खरीदारी योजना",
        navbar_brand: "वित्तीय ERP",
        profile: "प्रोफ़ाइल",
        logout: "लॉगआउट",
        sidebar_header: "नेविगेशन मेनू",
        dashboard: "डैशबोर्ड",
        income_shopping: "आय + खरीदारी योजना",
        add_income: "आय जोड़ें",
        budget: "बजट",
        reports: "रिपोर्ट्स",
        monthly_budget: "मेरा मासिक बजट",
        budget_plan: "अपने बजट के भीतर अपनी खरीदारी की योजना बनाएं",
        filter: "फ़िल्टर",
        select_items: "अपनी खरीदारी सूची के लिए आइटम चुनें",
        search_items: "आइटम खोजें...",
        find_cheapest: "सबसे सस्ती योजना खोजें",
        cheapest_plan: "सुझाई गई सबसे सस्ती खरीदारी योजना",
        item: "आइटम",
        store: "स्टोर",
        price: "कीमत (PKR)",
        total: "कुल",
        within_budget: "यह खरीदारी सूची आपके बजट के भीतर है!",
        exceeds_budget: "यह खरीदारी सूची आपके बजट से {{amount}} PKR अधिक है",
        budget_utilization: "बजट उपयोग:",
        how_it_works: "यह कैसे काम करता है",
        how_it_works_desc: "अपनी खरीदारी सूची बनाने के लिए सूची से आइटम चुनें। हमारी प्रणाली स्टोर में उपलब्ध सबसे सस्ती कीमतें ढूंढेगी और आपके लिए एक अनुकूलित खरीदारी योजना बनाएगी।",
        how_it_works_step1: "वे आइटम चुनें जिन्हें आपको खरीदना है",
        how_it_works_step2: "'सबसे सस्ती योजना खोजें' पर क्लिक करें",
        how_it_works_step3: "हम आपको दिखाएंगे कि प्रत्येक आइटम सबसे कम कीमत पर कहां से खरीदें",
        how_it_works_step4: "हम यह भी जांचेंगे कि यह आपके मासिक बजट में फिट बैठता है या नहीं",
        no_items_selected: "आपने अभी तक कोई आइटम नहीं चुना है। शुरू करने के लिए सूची से आइटम चुनें।",
        month_1: "जनवरी",
        month_2: "फरवरी",
        month_3: "मार्च",
        month_4: "अप्रैल",
        month_5: "मई",
        month_6: "जून",
        month_7: "जुलाई",
        month_8: "अगस्त",
        month_9: "सितंबर",
        month_10: "अक्टूबर",
        month_11: "नवंबर",
        month_12: "दिसंबर"
    },
    bn: {
        page_title: "ফাইন্যান্স ERP - আয় এবং শপিং প্ল্যান",
        navbar_brand: "ফাইন্যান্স ERP",
        profile: "প্রোফাইল",
        logout: "লগআউট",
        sidebar_header: "নেভিগেশন মেনু",
        dashboard: "ড্যাশবোর্ড",
        income_shopping: "আয় + শপিং প্ল্যান",
        add_income: "আয় যোগ করুন",
        budget: "বাজেট",
        reports: "রিপোর্ট",
        monthly_budget: "আমার মাসিক বাজেট",
        budget_plan: "আপনার বাজেটের মধ্যে আপনার শপিং প্ল্যান করুন",
        filter: "ফিল্টার",
        select_items: "আপনার শপিং লিস্টের জন্য আইটেম নির্বাচন করুন",
        search_items: "আইটেম খুঁজুন...",
        find_cheapest: "সবচেয়ে সস্তা প্ল্যান খুঁজুন",
        cheapest_plan: "প্রস্তাবিত সবচেয়ে সস্তা শপিং প্ল্যান",
        item: "আইটেম",
        store: "স্টোর",
        price: "দাম (PKR)",
        total: "মোট",
        within_budget: "এই শপিং লিস্টটি আপনার বাজেটের মধ্যে আছে!",
        exceeds_budget: "এই শপিং লিস্টটি আপনার বাজেট {{amount}} PKR অতিক্রম করে",
        budget_utilization: "বাজেট ব্যবহার:",
        how_it_works: "এটি কিভাবে কাজ করে",
        how_it_works_desc: "আপনার শপিং লিস্ট তৈরি করতে লিস্ট থেকে আইটেম নির্বাচন করুন। আমাদের সিস্টেম স্টোরে উপলব্ধ সবচেয়ে সস্তা দাম খুঁজে বের করবে এবং আপনার জন্য একটি অপ্টিমাইজড শপিং প্ল্যান তৈরি করবে।",
        how_it_works_step1: "আপনার যে আইটেমগুলি কিনতে হবে সেগুলি নির্বাচন করুন",
        how_it_works_step2: "'সবচেয়ে সস্তা প্ল্যান খুঁজুন' ক্লিক করুন",
        how_it_works_step3: "আমরা আপনাকে দেখাবো কোথায় প্রতিটি আইটেম সর্বনিম্ন দামে কিনতে হবে",
        how_it_works_step4: "আমরা এও পরীক্ষা করব যে এটি আপনার মাসিক বাজেটের মধ্যে fits কিনা",
        no_items_selected: "আপনি এখনও কোনো আইটেম নির্বাচন করেননি। শুরু করতে লিস্ট থেকে আইটেম নির্বাচন করুন।",
        month_1: "জানুয়ারী",
        month_2: "ফেব্রুয়ারী",
        month_3: "মার্চ",
        month_4: "এপ্রিল",
        month_5: "মে",
        month_6: "জুন",
        month_7: "জুলাই",
        month_8: "আগস্ট",
        month_9: "সেপ্টেম্বর",
        month_10: "অক্টোবর",
        month_11: "নভেম্বর",
        month_12: "ডিসেম্বর"
    },
    tr: {
        page_title: "Finans ERP - Gelir ve Alışveriş Planı",
        navbar_brand: "Finans ERP",
        profile: "Profil",
        logout: "Çıkış Yap",
        sidebar_header: "Navigasyon Menüsü",
        dashboard: "Gösterge Paneli",
        income_shopping: "Gelir + Alışveriş Planı",
        add_income: "Gelir Ekle",
        budget: "Bütçe",
        reports: "Raporlar",
        monthly_budget: "Aylık Bütçem",
        budget_plan: "Alışverişinizi bütçeniz dahilinde planlayın",
        filter: "Filtre",
        select_items: "Alışveriş Listeniz için Ürünleri Seçin",
        search_items: "Ürün ara...",
        find_cheapest: "En Ucuz Planı Bul",
        cheapest_plan: "Önerilen En Ucuz Alışveriş Planı",
        item: "Ürün",
        store: "Mağaza",
        price: "Fiyat (PKR)",
        total: "TOPLAM",
        within_budget: "Bu alışveriş listesi bütçeniz dahilinde!",
        exceeds_budget: "Bu alışveriş listesi bütçenizi {{amount}} PKR aşıyor",
        budget_utilization: "Bütçe kullanımı:",
        how_it_works: "Nasıl Çalışır",
        how_it_works_desc: "Alışveriş listenizi oluşturmak için listeden ürünleri seçin. Sistemimiz mağazalardaki en ucuz fiyatları bulacak ve sizin için optimize edilmiş bir alışveriş planı oluşturacaktır.",
        how_it_works_step1: "Satın almanız gereken ürünleri seçin",
        how_it_works_step2: "'En Ucuz Planı Bul'u tıklayın",
        how_it_works_step3: "Her ürünü en düşük fiyata nereden alacağınızı göstereceğiz",
        how_it_works_step4: "Aylık bütçenize uyup uymadığını da kontrol edeceğiz",
        no_items_selected: "Henüz hiç ürün seçmediniz. Başlamak için listeden ürün seçin.",
        month_1: "Ocak",
        month_2: "Şubat",
        month_3: "Mart",
        month_4: "Nisan",
        month_5: "Mayıs",
        month_6: "Haziran",
        month_7: "Temmuz",
        month_8: "Ağustos",
        month_9: "Eylül",
        month_10: "Ekim",
        month_11: "Kasım",
        month_12: "Aralık"
    },
    nl: {
        page_title: "Financieel ERP - Inkomen en Winkelplan",
        navbar_brand: "Financieel ERP",
        profile: "Profiel",
        logout: "Uitloggen",
        sidebar_header: "Navigatiemenu",
        dashboard: "Dashboard",
        income_shopping: "Inkomen + Winkelplan",
        add_income: "Inkomen Toevoegen",
        budget: "Budget",
        reports: "Rapporten",
        monthly_budget: "Mijn Maandelijkse Budget",
        budget_plan: "Plan uw winkelen binnen uw budget",
        filter: "Filter",
        select_items: "Selecteer Items voor Uw Winkellijst",
        search_items: "Zoek items...",
        find_cheapest: "Vind Goedkoopste Plan",
        cheapest_plan: "Voorgesteld Goedkoopste Winkelplan",
        item: "Item",
        store: "Winkel",
        price: "Prijs (PKR)",
        total: "TOTAAL",
        within_budget: "Deze winkellijst past binnen uw budget!",
        exceeds_budget: "Deze winkellijst overschrijdt uw budget met {{amount}} PKR",
        budget_utilization: "Budgetgebruik:",
        how_it_works: "Hoe Het Werkt",
        how_it_works_desc: "Selecteer items uit de lijst om uw winkellijst te maken. Ons systeem vindt de goedkoopste beschikbare prijzen in winkels en maakt een geoptimaliseerd winkelplan voor u.",
        how_it_works_step1: "Selecteer de items die u moet kopen",
        how_it_works_step2: "Klik op 'Vind Goedkoopste Plan'",
        how_it_works_step3: "We laten u zien waar u elk item tegen de laagste prijs kunt kopen",
        how_it_works_step4: "We controleren ook of het binnen uw maandelijkse budget past",
        no_items_selected: "U heeft nog geen items geselecteerd. Kies items uit de lijst om te beginnen.",
        month_1: "Januari",
        month_2: "Februari",
        month_3: "Maart",
        month_4: "April",
        month_5: "Mei",
        month_6: "Juni",
        month_7: "Juli",
        month_8: "Augustus",
        month_9: "September",
        month_10: "Oktober",
        month_11: "November",
        month_12: "December"
    },
    sv: {
        page_title: "Finans ERP - Inkomst och Shoppingplan",
        navbar_brand: "Finans ERP",
        profile: "Profil",
        logout: "Logga ut",
        sidebar_header: "Navigeringsmeny",
        dashboard: "Instrumentpanel",
        income_shopping: "Inkomst + Shoppingplan",
        add_income: "Lägg till Inkomst",
        budget: "Budget",
        reports: "Rapporter",
        monthly_budget: "Min Månadsbudget",
        budget_plan: "Planera ditt shopping inom din budget",
        filter: "Filtrera",
        select_items: "Välj Varor för Din Shoppinglista",
        search_items: "Sök varor...",
        find_cheapest: "Hitta Billigaste Planen",
        cheapest_plan: "Föreslagen Billigaste Shoppingplan",
        item: "Vara",
        store: "Butik",
        price: "Pris (PKR)",
        total: "TOTALT",
        within_budget: "Denna shoppinglista passar inom din budget!",
        exceeds_budget: "Denna shoppinglista överskrider din budget med {{amount}} PKR",
        budget_utilization: "Budgetanvändning:",
        how_it_works: "Hur Det Fungerar",
        how_it_works_desc: "Välj varor från listan för att skapa din shoppinglista. Vårt system hittar de billigaste tillgängliga priserna i butiker och skapar en optimerad shoppingplan för dig.",
        how_it_works_step1: "Välj de varor du behöver köpa",
        how_it_works_step2: "Klicka på 'Hitta Billigaste Planen'",
        how_it_works_step3: "Vi visar dig var du kan köpa varje vara till lägsta pris",
        how_it_works_step4: "Vi kontrollerar också om det passar inom din månadsbudget",
        no_items_selected: "Du har inte valt några varor än. Välj varor från listan för att komma igång.",
        month_1: "Januari",
        month_2: "Februari",
        month_3: "Mars",
        month_4: "April",
        month_5: "Maj",
        month_6: "Juni",
        month_7: "Juli",
        month_8: "Augusti",
        month_9: "September",
        month_10: "Oktober",
        month_11: "November",
        month_12: "December"
    },
    pl: {
        page_title: "ERP Finansowy - Dochód i Plan Zakupów",
        navbar_brand: "ERP Finansowy",
        profile: "Profil",
        logout: "Wyloguj",
        sidebar_header: "Menu Nawigacji",
        dashboard: "Pulpit",
        income_shopping: "Dochód + Plan Zakupów",
        add_income: "Dodaj Dochód",
        budget: "Budżet",
        reports: "Raporty",
        monthly_budget: "Mój Miesięczny Budżet",
        budget_plan: "Zaplanuj zakupy w ramach budżetu",
        filter: "Filtr",
        select_items: "Wybierz Produkty do Twojej Listy Zakupów",
        search_items: "Szukaj produktów...",
        find_cheapest: "Znajdź Najtańszy Plan",
        cheapest_plan: "Sugerowany Najtańszy Plan Zakupów",
        item: "Produkt",
        store: "Sklep",
        price: "Cena (PKR)",
        total: "SUMA",
        within_budget: "Ta lista zakupów mieści się w Twoim budżecie!",
        exceeds_budget: "Ta lista zakupów przekracza Twój budżet o {{amount}} PKR",
        budget_utilization: "Wykorzystanie budżetu:",
        how_it_works: "Jak To Działa",
        how_it_works_desc: "Wybierz produkty z listy, aby utworzyć listę zakupów. Nasz system znajdzie najtańsze dostępne ceny w sklepach i stworzy zoptymalizowany plan zakupów dla Ciebie.",
        how_it_works_step1: "Wybierz produkty, które musisz kupić",
        how_it_works_step2: "Kliknij 'Znajdź Najtańszy Plan'",
        how_it_works_step3: "Pokażemy Ci, gdzie kupić każdy produkt w najniższej cenie",
        how_it_works_step4: "Sprawdzimy również, czy mieści się to w Twoim miesięcznym budżecie",
        no_items_selected: "Nie wybrałeś jeszcze żadnych produktów. Wybierz produkty z listy, aby rozpocząć.",
        month_1: "Styczeń",
        month_2: "Luty",
        month_3: "Marzec",
        month_4: "Kwiecień",
        month_5: "Maj",
        month_6: "Czerwiec",
        month_7: "Lipiec",
        month_8: "Sierpień",
        month_9: "Wrzesień",
        month_10: "Październik",
        month_11: "Listopad",
        month_12: "Grudzień"
    },
    vi: {
        page_title: "ERP Tài chính - Thu nhập và Kế hoạch Mua sắm",
        navbar_brand: "ERP Tài chính",
        profile: "Hồ sơ",
        logout: "Đăng xuất",
        sidebar_header: "Menu Điều hướng",
        dashboard: "Bảng điều khiển",
        income_shopping: "Thu nhập + Kế hoạch Mua sắm",
        add_income: "Thêm Thu nhập",
        budget: "Ngân sách",
        reports: "Báo cáo",
        monthly_budget: "Ngân sách Hàng tháng của Tôi",
        budget_plan: "Lên kế hoạch mua sắm trong ngân sách của bạn",
        filter: "Bộ lọc",
        select_items: "Chọn Mặt hàng cho Danh sách Mua sắm của Bạn",
        search_items: "Tìm kiếm mặt hàng...",
        find_cheapest: "Tìm Kế hoạch Rẻ nhất",
        cheapest_plan: "Kế hoạch Mua sắm Rẻ nhất Được Đề xuất",
        item: "Mặt hàng",
        store: "Cửa hàng",
        price: "Giá (PKR)",
        total: "TỔNG",
        within_budget: "Danh sách mua sắm này nằm trong ngân sách của bạn!",
        exceeds_budget: "Danh sách mua sắm này vượt quá ngân sách của bạn {{amount}} PKR",
        budget_utilization: "Sử dụng ngân sách:",
        how_it_works: "Cách thức Hoạt động",
        how_it_works_desc: "Chọn mặt hàng từ danh sách để tạo danh sách mua sắm của bạn. Hệ thống của chúng tôi sẽ tìm giá rẻ nhất có sẵn tại các cửa hàng và tạo kế hoạch mua sắm tối ưu cho bạn.",
        how_it_works_step1: "Chọn các mặt hàng bạn cần mua",
        how_it_works_step2: "Nhấp vào 'Tìm Kế hoạch Rẻ nhất'",
        how_it_works_step3: "Chúng tôi sẽ chỉ cho bạn nơi mua mỗi mặt hàng với giá thấp nhất",
        how_it_works_step4: "Chúng tôi cũng sẽ kiểm tra xem nó có phù hợp với ngân sách hàng tháng của bạn không",
        no_items_selected: "Bạn chưa chọn mặt hàng nào. Chọn mặt hàng từ danh sách để bắt đầu.",
        month_1: "Tháng 1",
        month_2: "Tháng 2",
        month_3: "Tháng 3",
        month_4: "Tháng 4",
        month_5: "Tháng 5",
        month_6: "Tháng 6",
        month_7: "Tháng 7",
        month_8: "Tháng 8",
        month_9: "Tháng 9",
        month_10: "Tháng 10",
        month_11: "Tháng 11",
        month_12: "Tháng 12"
    },
    th: {
        page_title: "ERP การเงิน - รายได้และแผนช้อปปิ้ง",
        navbar_brand: "ERP การเงิน",
        profile: "โปรไฟล์",
        logout: "ออกจากระบบ",
        sidebar_header: "เมนูนำทาง",
        dashboard: "แดชบอร์ด",
        income_shopping: "รายได้ + แผนช้อปปิ้ง",
        add_income: "เพิ่มรายได้",
        budget: "งบประมาณ",
        reports: "รายงาน",
        monthly_budget: "งบประมาณรายเดือนของฉัน",
        budget_plan: "วางแผนการช้อปปิ้งภายในงบประมาณของคุณ",
        filter: "ตัวกรอง",
        select_items: "เลือกรายการสำหรับรายการช้อปปิ้งของคุณ",
        search_items: "ค้นหารายการ...",
        find_cheapest: "ค้นหาแผนที่ถูกที่สุด",
        cheapest_plan: "แผนช้อปปิ้งที่ถูกที่สุดที่แนะนำ",
        item: "รายการ",
        store: "ร้านค้า",
        price: "ราคา (PKR)",
        total: "รวม",
        within_budget: "รายการช้อปปิ้งนี้อยู่ในงบประมาณของคุณ!",
        exceeds_budget: "รายการช้อปปิ้งนี้เกินงบประมาณของคุณ {{amount}} PKR",
        budget_utilization: "การใช้งบประมาณ:",
        how_it_works: "วิธีการทำงาน",
        how_it_works_desc: "เลือกรายการจากรายการเพื่อสร้างรายการช้อปปิ้งของคุณ ระบบของเราจะค้นหาราคาที่ถูกที่สุดที่มีในร้านค้าและสร้างแผนช้อปปิ้งที่เหมาะสมที่สุดสำหรับคุณ",
        how_it_works_step1: "เลือกรายการที่คุณต้องการซื้อ",
        how_it_works_step2: "คลิก 'ค้นหาแผนที่ถูกที่สุด'",
        how_it_works_step3: "เราจะแสดงให้คุณเห็นว่าสามารถซื้อแต่ละรายการในราคาต่ำสุดได้ที่ไหน",
        how_it_works_step4: "เราจะตรวจสอบด้วยว่ามันเหมาะกับงบประมาณรายเดือนของคุณหรือไม่",
        no_items_selected: "คุณยังไม่ได้เลือกรายการใด ๆ เลือกรายการจากรายการเพื่อเริ่มต้น",
        month_1: "มกราคม",
        month_2: "กุมภาพันธ์",
        month_3: "มีนาคม",
        month_4: "เมษายน",
        month_5: "พฤษภาคม",
        month_6: "มิถุนายน",
        month_7: "กรกฎาคม",
        month_8: "สิงหาคม",
        month_9: "กันยายน",
        month_10: "ตุลาคม",
        month_11: "พฤศจิกายน",
        month_12: "ธันวาคม"
    },
    fa: {
        page_title: "ERP مالی - درآمد و برنامه خرید",
        navbar_brand: "ERP مالی",
        profile: "پروفایل",
        logout: "خروج",
        sidebar_header: "منوی ناوبری",
        dashboard: "داشبورد",
        income_shopping: "درآمد + برنامه خرید",
        add_income: "افزودن درآمد",
        budget: "بودجه",
        reports: "گزارشات",
        monthly_budget: "بودجه ماهانه من",
        budget_plan: "خریدهای خود را در چارچوب بودجه خود برنامه ریزی کنید",
        filter: "فیلتر",
        select_items: "آیتم ها را برای لیست خرید خود انتخاب کنید",
        search_items: "جستجوی آیتم ها...",
        find_cheapest: "پیدا کردن ارزان ترین برنامه",
        cheapest_plan: "برنامه خرید ارزان ترین پیشنهادی",
        item: "آیتم",
        store: "فروشگاه",
        price: "قیمت (PKR)",
        total: "جمع",
        within_budget: "این لیست خرید در بودجه شما قرار دارد!",
        exceeds_budget: "این لیست خرید بودجه شما را {{amount}} PKR превышает می کند",
        budget_utilization: "استفاده از بودجه:",
        how_it_works: "نحوه کار",
        how_it_works_desc: "آیتم ها را از لیست انتخاب کنید تا لیست خرید خود را ایجاد کنید. سیستم ما ارزان ترین قیمت های موجود در فروشگاه ها را پیدا می کند و یک برنامه خرید بهینه برای شما ایجاد می کند.",
        how_it_works_step1: "آیتم هایی را که باید بخرید انتخاب کنید",
        how_it_works_step2: "روی 'پیدا کردن ارزان ترین برنامه' کلیک کنید",
        how_it_works_step3: "ما به شما نشان خواهیم داد که هر آیتم را با کمترین قیمت از کجا بخرید",
        how_it_works_step4: "ما همچنین بررسی خواهیم کرد که آیا در بودجه ماهانه شما جای می گیرد یا خیر",
        no_items_selected: "شما هنوز هیچ آیتمی انتخاب نکرده اید. برای شروع آیتم ها را از لیست انتخاب کنید.",
        month_1: "ژانویه",
        month_2: "فوریه",
        month_3: "مارس",
        month_4: "آوریل",
        month_5: "مه",
        month_6: "ژوئن",
        month_7: "جولای",
        month_8: "آگوست",
        month_9: "سپتامبر",
        month_10: "اکتبر",
        month_11: "نوامبر",
        month_12: "دسامبر"
    }
};

// Function to change language
function changeLanguage(lang) {
    // Update all elements with data-i18n attribute
    document.querySelectorAll('[data-i18n]').forEach(element => {
        const key = element.getAttribute('data-i18n');
        
        // Handle special cases like [placeholder]search_items
        if (key.startsWith('[') && key.includes(']')) {
            const parts = key.split(']');
            const attr = parts[0].substring(1); // Remove the opening bracket
            const actualKey = parts[1];
            
            if (translations[lang] && translations[lang][actualKey]) {
                element.setAttribute(attr, translations[lang][actualKey]);
            }
        } else {
            if (translations[lang] && translations[lang][key]) {
                element.textContent = translations[lang][key];
            }
        }
    });
    
    // Update dynamic content (like the exceeds_budget message)
    const budgetStatus = document.querySelector('.budget-status');
    if (budgetStatus) {
        const totalElement = document.querySelector('.table-primary td:last-child');
        if (totalElement) {
            const total = parseFloat(totalElement.textContent.replace(/[^0-9.]/g, ''));
            const income = parseFloat('<?php echo $income; ?>');
            
            if (total > income) {
                const amount = (total - income).toLocaleString();
                if (translations[lang] && translations[lang]['exceeds_budget']) {
                    budgetStatus.innerHTML = `<i class="fas fa-exclamation-circle me-2"></i> ${translations[lang]['exceeds_budget'].replace('{{amount}}', amount)}`;
                }
            } else {
                if (translations[lang] && translations[lang]['within_budget']) {
                    budgetStatus.innerHTML = `<i class="fas fa-check-circle me-2"></i> ${translations[lang]['within_budget']}`;
                }
            }
        }
    }
    
    // Update month names in the filter dropdown
    const monthSelect = document.querySelector('select[name="month"]');
    if (monthSelect) {
        for (let i = 0; i < monthSelect.options.length; i++) {
            const monthValue = monthSelect.options[i].value;
            if (translations[lang] && translations[lang][`month_${monthValue}`]) {
                monthSelect.options[i].textContent = translations[lang][`month_${monthValue}`];
            }
        }
    }
    
    // Save selected language to localStorage
    localStorage.setItem('selectedLanguage', lang);
}

// Function to filter items in the shopping list
function filterItems() {
    const input = document.getElementById('searchItems');
    const filter = input.value.toUpperCase();
    const items = document.querySelectorAll('.item-checkbox');
    
    items.forEach(item => {
        const text = item.textContent || item.innerText;
        if (text.toUpperCase().indexOf(filter) > -1) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}

// Initialize language on page load
document.addEventListener('DOMContentLoaded', function() {
    const savedLang = localStorage.getItem('selectedLanguage') || 'en';
    const languageSelect = document.querySelector('.language-select');
    
    if (languageSelect) {
        languageSelect.value = savedLang;
        changeLanguage(savedLang);
    }
});
</script>