```php
<?php
session_start();
require_once 'db.php';
$id = $_SESSION['last_insert_id'] ?? null;
if (!$id) { echo "Submit first."; exit; }

$res = $conn->query("SELECT * FROM budget_responses WHERE id=" . intval($id));
$data = $res->fetch_assoc();

$income  = floatval($data['income']);
$needs   = floatval($data['needs_current']);
$wants   = floatval($data['wants_current']);
$savings = floatval($data['savings_current']);

// sample average percentages
$avg_needs_pct   = 45;
$avg_wants_pct   = 30;
$avg_savings_pct = 25;

$your_needs_pct   = $income > 0 ? round($needs / $income * 100, 1) : 0;
$your_wants_pct   = $income > 0 ? round($wants / $income * 100, 1) : 0;
$your_savings_pct = $income > 0 ? round($savings / $income * 100, 1) : 0;
$res = $conn->query("SELECT * FROM budget_respon WHERE id=" . intval($id));
$data = $res->fetch_assoc();

// Income = q3
$income = floatval($data['q3']);

// Needs = essential cheezen (q4 food, q5 rent, q8 transport, q9 education, q10 healthcare, q11 utilities, q12 groceries, q13 loan)
$needs = $data['q4'] + $data['q5'] + $data['q8'] + $data['q9'] + $data['q10'] + $data['q11'] + $data['q12'] + $data['q13'];

// Wants = lifestyle cheezen (q6 clothing, q7 entertainment, q17 mobile, q18 children activities)
$wants = $data['q6'] + $data['q7'] + $data['q17'] + $data['q18'];

// Savings = q15 + q16 + q19 (monthly savings + investments + emergency fund)
$savings = $data['q15'] + $data['q16'] + $data['q19'];

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Comparison</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
      padding: 20px;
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

    /* Header Styling */
    .header {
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
      text-align: center;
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

    /* Table Styling */
    .glass-table {
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--glass-border);
      border-radius: 15px;
      box-shadow: var(--glass-shadow);
      overflow: hidden;
      color: #fff;
    }

    .glass-table th,
    .glass-table td {
      border: 1px solid var(--glass-border);
      padding: 1rem;
      color: #fff;
      text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
      text-align: center;
    }

    .glass-table th {
      background: var(--dark);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      font-weight: 600;
    }

    .glass-row {
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      transition: var(--transition);
    }

    .glass-row:hover {
      background: rgba(255, 255, 255, 0.15);
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
    }

    /* Button Styling */
    .btn {
      border-radius: 12px;
      font-weight: 600;
      padding: 0.8rem 2rem;
      transition: var(--transition);
      border: 1px solid var(--glass-border);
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

    .btn-info {
      background: linear-gradient(135deg, var(--accent), rgba(76, 201, 240, 0.2));
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--glass-border);
      box-shadow: 0 6px 20px rgba(76, 201, 240, 0.3);
    }

    .btn-info:hover {
      background: linear-gradient(135deg, rgba(76, 201, 240, 0.2), var(--accent));
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(76, 201, 240, 0.4);
    }

    /* Explanation Styling */
    .explanation {
      color: rgba(255, 255, 255, 0.8);
      font-size: 14px;
      text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--glass-border);
      border-radius: 15px;
      padding: 1rem;
      margin-top: 2rem;
      box-shadow: var(--glass-shadow);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .page-title {
        font-size: 2rem;
      }

      .container {
        padding: 15px;
      }

      .glass-table th,
      .glass-table td {
        padding: 0.8rem;
        font-size: 0.9rem;
      }

      .btn {
        padding: 0.6rem 1.5rem;
        font-size: 0.9rem;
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
<body class="p-4">
<div class="container">
  <div class="header glass">
    <h3 class="page-title"><i class="fas fa-balance-scale me-2"></i>Comparison — Your vs Sample Average</h3>
  </div>
  <table class="glass-table">
    <thead>
      <tr>
        <th>Category</th>
        <th>Your % (of income)</th>
        <th>Sample Avg %</th>
      </tr>
    </thead>
    <tbody>
      <tr class="glass-row"><td>Needs</td><td><?= $your_needs_pct ?>%</td><td><?= $avg_needs_pct ?>%</td></tr>
      <tr class="glass-row"><td>Wants</td><td><?= $your_wants_pct ?>%</td><td><?= $avg_wants_pct ?>%</td></tr>
      <tr class="glass-row"><td>Savings</td><td><?= $your_savings_pct ?>%</td><td><?= $avg_savings_pct ?>%</td></tr>
    </tbody>
  </table>

  <p class="explanation">Note: Sample averages are just example values. Replace with real dataset if available.</p>
  <a href="recommendation.php" class="btn btn-info"><i class="fas fa-lightbulb me-2"></i>Get tailored suggestions</a>
</div>
</body>
</html>
```