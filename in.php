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
  <title>Finance ERP - Income & Shopping Plan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #1E3A8A; /* Deep Blue */
      --primary-dark: #172554; /* Darker Blue */
      --secondary: #15803D; /* Forest Green */
      --accent: #38BDF8; /* Sky Blue */
      --success: #22C55E; /* Green */
      --warning: #F59E0B; /* Amber */
      --danger: #EF4444; /* Red */
      --light: rgba(255, 255, 255, 0.9); /* Light text */
      --dark: rgba(0, 0, 0, 0.7); /* Dark text */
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
      color: var(--light);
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
      background: rgba(0, 0, 0, 0.2);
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
      color: var(--light);
      font-weight: 600;
    }
    
    .sidebar a {
      color: var(--light);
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
      color: var(--light);
    }
    
    .sidebar a.active {
      background: linear-gradient(135deg, var(--accent), var(--success));
      color: var(--light);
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
      color: var(--light) !important;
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
      color: var(--light);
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
      color: var(--light);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
    }
    
    .btn-outline-primary:hover {
      background: rgba(30, 58, 138, 0.2);
      border-color: var(--primary-dark);
      color: var(--light);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }
    
    .btn-primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      box-shadow: 0 6px 20px rgba(30, 58, 138, 0.3);
    }
    
    .btn-primary:hover {
      background: linear-gradient(135deg, var(--primary-dark), var(--primary));
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(30, 58, 138, 0.4);
    }
    
    .btn-success {
      background: linear-gradient(135deg, var(--success), var(--secondary));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      box-shadow: 0 6px 20px rgba(34, 197, 94, 0.3);
    }
    
    .btn-success:hover {
      background: linear-gradient(135deg, var(--secondary), var(--success));
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(34, 197, 94, 0.4);
    }
    
    .btn-danger {
      background: linear-gradient(135deg, var(--danger), rgba(239, 68, 68, 0.2));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
    }
    
    .btn-danger:hover {
      background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), var(--danger));
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(239, 68, 68, 0.4);
    }
    
    .btn-info {
      background: linear-gradient(135deg, var(--accent), var(--primary));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      box-shadow: 0 6px 20px rgba(56, 189, 248, 0.3);
    }
    
    .btn-info:hover {
      background: linear-gradient(135deg, var(--primary), var(--accent));
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(56, 189, 248, 0.4);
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
      color: var(--light);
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
      color: var(--light);
      text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }
    
    .page-subtitle {
      font-weight: 300;
      opacity: 0.9;
      color: var(--light);
    }
    
    /* Income Display */
    .income-display {
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--glass-border);
      box-shadow: var(--glass-shadow);
      color: var(--light);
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
      color: var(--light);
    }
    
    .income-display h2 {
      font-size: 2.8rem;
      font-weight: 800;
      color: var(--light);
      text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }
    
    .income-display p {
      color: var(--light);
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
      color: var(--light);
      font-size: 15px;
      cursor: pointer;
      transition: var(--transition);
    }
    
    .filter-form select:hover,
    .filter-form select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 8px rgba(30, 58, 138, 0.3);
      background: rgba(255, 255, 255, 0.15);
      outline: none;
    }
    
    .filter-form button {
      padding: 8px 18px;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      color: var(--light);
      border-radius: 12px;
      font-size: 15px;
      cursor: pointer;
      transition: var(--transition);
    }
    
    .filter-form button:hover {
      background: linear-gradient(135deg, var(--primary-dark), var(--primary));
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(30, 58, 138, 0.3);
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
      color: var(--light);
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
      color: var(--light);
      transition: var(--transition);
      font-size: 1rem;
    }
    
    .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 8px rgba(30, 58, 138, 0.3);
      background: rgba(255, 255, 255, 0.15);
      outline: none;
    }
    
    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.7);
    }
    
    .form-label {
      font-weight: 600;
      margin-bottom: 0.7rem;
      color: var(--light);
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
      box-shadow: 0 0 8px rgba(30, 58, 138, 0.3);
    }
    
    .form-check-label {
      color: var(--light);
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
      color: var(--light);
      font-weight: 600;
      padding: 1.2rem;
      text-align: left;
      border-bottom: 1px solid var(--glass-border);
    }
    
    .table td {
      padding: 1.2rem;
      vertical-align: middle;
      border-bottom: 1px solid var(--glass-border);
      color: var(--light);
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
      color: var(--light);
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
      color: var(--light);
    }
    
    .budget-status.bg-success {
      background: linear-gradient(135deg, var(--success), rgba(34, 197, 94, 0.2));
    }
    
    .budget-status.bg-danger {
      background: linear-gradient(135deg, var(--danger), rgba(239, 68, 68, 0.2));
    }
    
    .progress {
      height: 12px;
      border-radius: 10px;
      margin: 15px 0;
      background: rgba(0, 0, 0, 0.2);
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
      background: linear-gradient(135deg, var(--danger), rgba(239, 68, 68, 0.2));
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
      color: var(--light);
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
    
    /* Color Picker Styling */
    .color-picker-container {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 20px;
      padding: 10px;
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      border-radius: 12px;
    }
    
    .color-picker-container label {
      font-weight: 500;
      color: var(--light);
    }
    
    .color-picker-container input[type="color"] {
      width: 40px;
      height: 40px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      background: var(--glass-bg);
      border: 1px solid var(--glass-border);
    }
    
    /* Language Dropdown Styling */
    .language-dropdown-container {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 20px;
      padding: 10px;
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      border-radius: 12px;
    }
    
    .language-dropdown-container select {
      padding: 8px 12px;
      border-radius: 12px;
      border: 1px solid var(--glass-border);
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      color: var(--light);
      font-size: 15px;
      cursor: pointer;
      transition: var(--transition);
      max-width: 200px;
    }
    
    .language-dropdown-container select:hover,
    .language-dropdown-container select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 8px rgba(30, 58, 138, 0.3);
      background: rgba(255, 255, 255, 0.15);
      outline: none;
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
      
      .color-picker-container, .language-dropdown-container {
        flex-wrap: wrap;
        justify-content: center;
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

<!-- Color Picker and Language Dropdown -->


<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top glass">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">
      <i class="fas fa-chart-line"></i> Finance ERP
    </a>
    <div class="d-flex align-items-center">
      <a href="profile.php" class="btn btn-outline-primary btn-sm me-2">
        <i class="fas fa-user"></i> Profile
      </a>
      <a href="logout.php" class="btn btn-danger btn-sm">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
      <div class="container-fluid mb-3">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
      <div class="color-picker-container">
        <label for="bg-color1">Color 1:</label>
        <input type="color" id="bg-color1" value="#1E3A8A">
        <label for="bg-color2">Color 2:</label>
        <input type="color" id="bg-color2" value="#172554">
        <label for="bg-color3">Color 3:</label>
        <input type="color" id="bg-color3" value="#15803D">
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="language-dropdown-container">
        <label for="language-select">Select Language:</label>
        <select id="language-select" class="form-select">
          <option value="af">Afrikaans</option>
          <option value="sq">Albanian</option>
          <option value="am">Amharic</option>
          <option value="ar">Arabic</option>
          <option value="hy">Armenian</option>
          <option value="az">Azerbaijani</option>
          <option value="eu">Basque</option>
          <option value="be">Belarusian</option>
          <option value="bn">Bengali</option>
          <option value="bs">Bosnian</option>
          <option value="bg">Bulgarian</option>
          <option value="ca">Catalan</option>
          <option value="ceb">Cebuano</option>
          <option value="ny">Chichewa</option>
          <option value="zh-CN">Chinese (Simplified)</option>
          <option value="zh-TW">Chinese (Traditional)</option>
          <option value="co">Corsican</option>
          <option value="hr">Croatian</option>
          <option value="cs">Czech</option>
          <option value="da">Danish</option>
          <option value="nl">Dutch</option>
          <option value="en" selected>English</option>
          <option value="eo">Esperanto</option>
          <option value="et">Estonian</option>
          <option value="tl">Filipino</option>
          <option value="fi">Finnish</option>
          <option value="fr">French</option>
          <option value="fy">Frisian</option>
          <option value="gl">Galician</option>
          <option value="ka">Georgian</option>
          <option value="de">German</option>
          <option value="el">Greek</option>
          <option value="gu">Gujarati</option>
          <option value="ht">Haitian Creole</option>
          <option value="ha">Hausa</option>
          <option value="haw">Hawaiian</option>
          <option value="iw">Hebrew</option>
          <option value="hi">Hindi</option>
          <option value="hmn">Hmong</option>
          <option value="hu">Hungarian</option>
          <option value="is">Icelandic</option>
          <option value="ig">Igbo</option>
          <option value="id">Indonesian</option>
          <option value="ga">Irish</option>
          <option value="it">Italian</option>
          <option value="ja">Japanese</option>
          <option value="jw">Javanese</option>
          <option value="kn">Kannada</option>
          <option value="kk">Kazakh</option>
          <option value="km">Khmer</option>
          <option value="ko">Korean</option>
          <option value="ku">Kurdish (Kurmanji)</option>
          <option value="ky">Kyrgyz</option>
          <option value="lo">Lao</option>
          <option value="la">Latin</option>
          <option value="lv">Latvian</option>
          <option value="lt">Lithuanian</option>
          <option value="lb">Luxembourgish</option>
          <option value="mk">Macedonian</option>
          <option value="mg">Malagasy</option>
          <option value="ms">Malay</option>
          <option value="ml">Malayalam</option>
          <option value="mt">Maltese</option>
          <option value="mi">Maori</option>
          <option value="mr">Marathi</option>
          <option value="mn">Mongolian</option>
          <option value="my">Myanmar (Burmese)</option>
          <option value="ne">Nepali</option>
          <option value="no">Norwegian</option>
          <option value="or">Odia</option>
          <option value="ps">Pashto</option>
          <option value="fa">Persian</option>
          <option value="pl">Polish</option>
          <option value="pt">Portuguese</option>
          <option value="pa">Punjabi</option>
          <option value="ro">Romanian</option>
          <option value="ru">Russian</option>
          <option value="sm">Samoan</option>
          <option value="gd">Scots Gaelic</option>
          <option value="sr">Serbian</option>
          <option value="st">Sesotho</option>
          <option value="sn">Shona</option>
          <option value="sd">Sindhi</option>
          <option value="si">Sinhala</option>
          <option value="sk">Slovak</option>
          <option value="sl">Slovenian</option>
          <option value="so">Somali</option>
          <option value="es">Spanish</option>
          <option value="su">Sundanese</option>
          <option value="sw">Swahili</option>
          <option value="sv">Swedish</option>
          <option value="tg">Tajik</option>
          <option value="ta">Tamil</option>
          <option value="te">Telugu</option>
          <option value="th">Thai</option>
          <option value="tr">Turkish</option>
          <option value="uk">Ukrainian</option>
          <option value="ur">Urdu</option>
          <option value="ug">Uyghur</option>
          <option value="uz">Uzbek</option>
          <option value="vi">Vietnamese</option>
          <option value="cy">Welsh</option>
          <option value="xh">Xhosa</option>
          <option value="yi">Yiddish</option>
          <option value="yo">Yoruba</option>
          <option value="zu">Zulu</option>
        </select>
      </div>
    </div>
  </div>
</div>
    </div>
  </div>
</nav>

<!-- Sidebar -->
<div class="sidebar glass">
  <div class="sidebar-header">
    <h5 class="mb-0">Navigation Menu</h5>
  </div>
  <a href="dashboard.php" class="<?php echo ($current_page=='dashboard.php')?'active':''; ?>">
    <i class="fas fa-home"></i> <span>Dashboard</span>
  </a>
  <a href="income.php" class="<?php echo ($current_page=='income.php')?'active':''; ?>">
    <i class="fas fa-money-bill-wave"></i> <span>Income + Shopping Plan</span>
  </a>
  <a href="sss.php" class="<?php echo ($current_page=='add-income.php')?'active':''; ?>">
    <i class="fas fa-plus-circle"></i> <span>Add Income</span>
  </a>
  <a href="submit.php" class="<?php echo ($current_page=='budget.php')?'active':''; ?>">
    <i class="fas fa-chart-pie"></i> <span>Budget</span>
  </a>
  <a href="report.php" class="<?php echo ($current_page=='reports.php')?'active':''; ?>">
    <i class="fas fa-file-alt"></i> <span>Reports</span>
  </a>
  <a href="profile.php" class="<?php echo ($current_page=='profile.php')?'active':''; ?>">
    <i class="fas fa-user-circle"></i> <span>Profile</span>
  </a>
</div>

<!-- Page Content -->
<div class="content">
  <div class="header glass">
    <h1 class="page-title"><i class="fas fa-money-bill-wave me-2"></i> Income & Shopping Planner</h1>
    <p class="page-subtitle">Manage your income and plan your shopping efficiently</p>
  </div>

  <div class="row mb-4">
    <div class="col-md-8 mx-auto">
      <div class="income-display glass">
        <h4><i class="fas fa-wallet me-2"></i> My Monthly Budget</h4>
        <h2 class="display-4 fw-bold"><?php echo number_format($income); ?> PKR</h2>
        <p class="mb-0">Plan your shopping within your budget</p>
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
              echo "<option value='$m' $selected>".date("F", mktime(0,0,0,$m,1))."</option>";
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
        <button type="submit" class="btn btn-primary">Filter</button>
      </form>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-5">
      <div class="card glass">
        <div class="card-header">
          <i class="fas fa-list me-2"></i> Select Items for Your Shopping List
        </div>
        <div class="card-body">
          <form method="post">
            <div class="mb-3">
              <input type="text" id="searchItems" class="form-control" placeholder="Search items...">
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
              <i class="fas fa-calculator me-2"></i> Find Cheapest Plan
            </button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-7">
      <?php if(isset($_POST['items'])): ?>
        <div class="card glass">
          <div class="card-header">
            <i class="fas fa-receipt me-2"></i> Suggested Cheapest Shopping Plan
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>Item</th>
                    <th>Store</th>
                    <th>Price (PKR)</th>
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
                    <td colspan="2" class="fw-bold">TOTAL</td>
                    <td class="fw-bold"><?php echo number_format($total); ?> PKR</td>
                  </tr>
                </tbody>
              </table>
            </div>
            
            <div class="budget-status <?php echo ($total <= $income) ? 'bg-success' : 'bg-danger'; ?> text-white p-3 rounded">
              <?php if($total <= $income): ?>
                <i class="fas fa-check-circle me-2"></i> This shopping list is within your budget!
              <?php else: ?>
                <i class="fas fa-exclamation-circle me-2"></i> This shopping list exceeds your budget by <?php echo number_format($total - $income); ?> PKR
              <?php endif; ?>
            </div>
            
            <div class="mt-3">
              <p class="mb-1">Budget utilization:</p>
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
            <i class="fas fa-info-circle me-2"></i> How It Works
          </div>
          <div class="card-body">
            <p>Select items from the list to create your shopping list. Our system will find the cheapest available prices across stores and create an optimized shopping plan for you.</p>
            <ol>
              <li>Select the items you need to buy</li>
              <li>Click "Find Cheapest Plan"</li>
              <li>We'll show you where to buy each item at the lowest price</li>
              <li>We'll also check if it fits within your monthly budget</li>
            </ol>
            <div class="alert alert-info">
              <i class="fas fa-lightbulb me-2"></i> You haven't selected any items yet. Choose items from the list to get started.
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Google Translate Script -->
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<script>
// Google Translate initialization
function googleTranslateElementInit() {
  new google.translate.TranslateElement({
    pageLanguage: 'en',
    includedLanguages: 'af,sq,am,ar,hy,az,eu,be,bn,bs,bg,ca,ceb,ny,zh-CN,zh-TW,co,hr,cs,da,nl,en,eo,et,tl,fi,fr,fy,gl,ka,de,el,gu,ht,ha,haw,iw,hi,hmn,hu,is,ig,id,ga,it,ja,jw,kn,kk,km,ko,ku,ky,lo,la,lv,lt,lb,mk,mg,ms,ml,mt,mi,mr,mn,my,ne,no,or,ps,fa,pl,pt,pa,ro,ru,sm,gd,sr,st,sn,sd,si,sk,sl,so,es,su,sw,sv,tg,ta,te,th,tr,uk,ur,ug,uz,vi,cy,xh,yi,yo,zu',
    layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
    autoDisplay: false
  }, 'google_translate_element');
}

// Function to change language via dropdown
document.getElementById('language-select').addEventListener('change', function() {
  const lang = this.value;
  const selectField = document.querySelector('select.goog-te-combo');
  if (selectField) {
    selectField.value = lang;
    selectField.dispatchEvent(new Event('change'));
  }
});

// Function to update background gradient
function updateBackgroundGradient() {
  const color1 = document.getElementById('bg-color1').value;
  const color2 = document.getElementById('bg-color2').value;
  const color3 = document.getElementById('bg-color3').value;
  document.body.style.background = `linear-gradient(-45deg, ${color1}, ${color2}, ${color3})`;
}

// Attach event listeners to color pickers
document.querySelectorAll('#bg-color1, #bg-color2, #bg-color3').forEach(input => {
  input.addEventListener('input', updateBackgroundGradient);
});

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

// Initialize background gradient
document.addEventListener('DOMContentLoaded', function() {
  updateBackgroundGradient();
});
</script>
</body>
</html>