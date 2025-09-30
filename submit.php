<?php
session_start();
require_once __DIR__ . '/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Language handling
$languages = [
    'en' => 'English',
    'es' => 'Spanish',
    'fr' => 'French',
    'hi' => 'Hindi',
    'de' => 'German',
    'zh' => 'Chinese (Simplified)',
    'ja' => 'Japanese',
    'ar' => 'Arabic',
    'ru' => 'Russian',
    'pt' => 'Portuguese',
    'it' => 'Italian',
    'nl' => 'Dutch',
    'sv' => 'Swedish',
    'ko' => 'Korean',
    'tr' => 'Turkish',
    'pl' => 'Polish',
    'el' => 'Greek',
    'th' => 'Thai',
    'vi' => 'Vietnamese',
    'bn' => 'Bengali'
];

// Default language
$selected_lang = isset($_GET['lang']) && array_key_exists($_GET['lang'], $languages) ? $_GET['lang'] : 'en';

// Translation array for all 20 languages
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
    'es' => [
        'title' => 'Informe Financiero Mensual',
        'total_income' => 'Ingresos Totales',
        'total_expenses' => 'Gastos Totales',
        'net_savings' => 'Ahorros Netos',
        'income_breakdown' => 'Desglose de Ingresos',
        'expense_breakdown' => 'Desglose de Gastos',
        'category' => 'Categoría',
        'amount' => 'Monto',
        '%_of_total' => '% del Total',
        'generated_on' => 'Generado el',
        'print_report' => 'Imprimir Informe',
        'download_pdf' => 'Descargar PDF',
        'footer_text' => 'Este informe fue generado automáticamente por FinanceTracker Pro.'
    ],
    'fr' => [
        'title' => 'Rapport Financier Mensuel',
        'total_income' => 'Revenus Totaux',
        'total_expenses' => 'Dépenses Totales',
        'net_savings' => 'Épargne Nette',
        'income_breakdown' => 'Répartition des Revenus',
        'expense_breakdown' => 'Répartition des Dépenses',
        'category' => 'Catégorie',
        'amount' => 'Montant',
        '%_of_total' => '% du Total',
        'generated_on' => 'Généré le',
        'print_report' => 'Imprimer le Rapport',
        'download_pdf' => 'Télécharger le PDF',
        'footer_text' => 'Ce rapport a été généré automatiquement par FinanceTracker Pro.'
    ],
    'hi' => [
        'title' => 'मासिक वित्तीय रिपोर्ट',
        'total_income' => 'कुल आय',
        'total_expenses' => 'कुल खर्च',
        'net_savings' => 'शुद्ध बचत',
        'income_breakdown' => 'आय का विवरण',
        'expense_breakdown' => 'खर्च का विवरण',
        'category' => 'श्रेणी',
        'amount' => 'राशि',
        '%_of_total' => 'कुल का %',
        'generated_on' => 'उत्पन्न किया गया',
        'print_report' => 'रिपोर्ट प्रिंट करें',
        'download_pdf' => 'PDF डाउनलोड करें',
        'footer_text' => 'यह रिपोर्ट FinanceTracker Pro द्वारा स्वचालित रूप से उत्पन्न की गई थी।'
    ],
    'de' => [
        'title' => 'Monatlicher Finanzbericht',
        'total_income' => 'Gesamteinnahmen',
        'total_expenses' => 'Gesamtausgaben',
        'net_savings' => 'Nettosparungen',
        'income_breakdown' => 'Einnahmenaufstellung',
        'expense_breakdown' => 'Ausgabenaufstellung',
        'category' => 'Kategorie',
        'amount' => 'Betrag',
        '%_of_total' => '% des Gesamten',
        'generated_on' => 'Erstellt am',
        'print_report' => 'Bericht drucken',
        'download_pdf' => 'PDF herunterladen',
        'footer_text' => 'Dieser Bericht wurde automatisch von FinanceTracker Pro erstellt.'
    ],
    'zh' => [
        'title' => '月度财务报告',
        'total_income' => '总收入',
        'total_expenses' => '总支出',
        'net_savings' => '净储蓄',
        'income_breakdown' => '收入明细',
        'expense_breakdown' => '支出明细',
        'category' => '类别',
        'amount' => '金额',
        '%_of_total' => '占总数的%',
        'generated_on' => '生成日期',
        'print_report' => '打印报告',
        'download_pdf' => '下载PDF',
        'footer_text' => '此报告由FinanceTracker Pro自动生成。'
    ],
    'ja' => [
        'title' => '月次財務報告',
        'total_income' => '総収入',
        'total_expenses' => '総支出',
        'net_savings' => '純貯蓄',
        'income_breakdown' => '収入の内訳',
        'expense_breakdown' => '支出の内訳',
        'category' => 'カテゴリー',
        'amount' => '金額',
        '%_of_total' => '合計の%',
        'generated_on' => '生成日',
        'print_report' => 'レポートを印刷',
        'download_pdf' => 'PDFをダウンロード',
        'footer_text' => 'このレポートはFinanceTracker Proによって自動的に生成されました。'
    ],
    'ar' => [
        'title' => 'تقرير مالي شهري',
        'total_income' => 'إجمالي الدخل',
        'total_expenses' => 'إجمالي المصروفات',
        'net_savings' => 'صافي المدخرات',
        'income_breakdown' => 'تفاصيل الدخل',
        'expense_breakdown' => 'تفاصيل المصروفات',
        'category' => 'الفئة',
        'amount' => 'المبلغ',
        '%_of_total' => '٪ من الإجمالي',
        'generated_on' => 'تم إنشاؤه في',
        'print_report' => 'طباعة التقرير',
        'download_pdf' => 'تحميل PDF',
        'footer_text' => 'تم إنشاء هذا التقرير تلقائيًا بواسطة FinanceTracker Pro.'
    ],
    'ru' => [
        'title' => 'Ежемесячный финансовый отчет',
        'total_income' => 'Общий доход',
        'total_expenses' => 'Общие расходы',
        'net_savings' => 'Чистые сбережения',
        'income_breakdown' => 'Детализация доходов',
        'expense_breakdown' => 'Детализация расходов',
        'category' => 'Категория',
        'amount' => 'Сумма',
        '%_of_total' => '% от общего',
        'generated_on' => 'Сгенерировано',
        'print_report' => 'Печать отчета',
        'download_pdf' => 'Скачать PDF',
        'footer_text' => 'Этот отчет был автоматически сгенерирован FinanceTracker Pro.'
    ],
    'pt' => [
        'title' => 'Relatório Financeiro Mensal',
        'total_income' => 'Renda Total',
        'total_expenses' => 'Despesas Totais',
        'net_savings' => 'Poupança Líquida',
        'income_breakdown' => 'Detalhamento de Renda',
        'expense_breakdown' => 'Detalhamento de Despesas',
        'category' => 'Categoria',
        'amount' => 'Valor',
        '%_of_total' => '% do Total',
        'generated_on' => 'Gerado em',
        'print_report' => 'Imprimir Relatório',
        'download_pdf' => 'Baixar PDF',
        'footer_text' => 'Este relatório foi gerado automaticamente pelo FinanceTracker Pro.'
    ],
    'it' => [
        'title' => 'Rapporto Finanziario Mensile',
        'total_income' => 'Reddito Totale',
        'total_expenses' => 'Spese Totali',
        'net_savings' => 'Risparmio Netto',
        'income_breakdown' => 'Ripartizione del Reddito',
        'expense_breakdown' => 'Ripartizione delle Spese',
        'category' => 'Categoria',
        'amount' => 'Importo',
        '%_of_total' => '% del Totale',
        'generated_on' => 'Generato il',
        'print_report' => 'Stampa Rapporto',
        'download_pdf' => 'Scarica PDF',
        'footer_text' => 'Questo rapporto è stato generato automaticamente da FinanceTracker Pro.'
    ],
    'nl' => [
        'title' => 'Maandelijks Financieel Rapport',
        'total_income' => 'Totaal Inkomen',
        'total_expenses' => 'Totale Uitgaven',
        'net_savings' => 'Netto Spaarbedrag',
        'income_breakdown' => 'Inkomenverdeling',
        'expense_breakdown' => 'Uitgavenverdeling',
        'category' => 'Categorie',
        'amount' => 'Bedrag',
        '%_of_total' => '% van Totaal',
        'generated_on' => 'Gegenereerd op',
        'print_report' => 'Rapport Afdrukken',
        'download_pdf' => 'PDF Downloaden',
        'footer_text' => 'Dit rapport is automatisch gegenereerd door FinanceTracker Pro.'
    ],
    'sv' => [
        'title' => 'Månatlig Finansiell Rapport',
        'total_income' => 'Total Inkomst',
        'total_expenses' => 'Totala Utgifter',
        'net_savings' => 'Nettobesparingar',
        'income_breakdown' => 'Inkomstfördelning',
        'expense_breakdown' => 'Utgiftsfördelning',
        'category' => 'Kategori',
        'amount' => 'Belopp',
        '%_of_total' => '% av Totalt',
        'generated_on' => 'Genererad den',
        'print_report' => 'Skriv ut Rapport',
        'download_pdf' => 'Ladda ner PDF',
        'footer_text' => 'Denna rapport genererades automatiskt av FinanceTracker Pro.'
    ],
    'ko' => [
        'title' => '월간 재무 보고서',
        'total_income' => '총 수입',
        'total_expenses' => '총 지출',
        'net_savings' => '순 저축',
        'income_breakdown' => '수입 내역',
        'expense_breakdown' => '지출 내역',
        'category' => '카테고리',
        'amount' => '금액',
        '%_of_total' => '총액의 %',
        'generated_on' => '생성일',
        'print_report' => '보고서 인쇄',
        'download_pdf' => 'PDF 다운로드',
        'footer_text' => '이 보고서는 FinanceTracker Pro에 의해 자동으로 생성되었습니다.'
    ],
    'tr' => [
        'title' => 'Aylık Finansal Rapor',
        'total_income' => 'Toplam Gelir',
        'total_expenses' => 'Toplam Giderler',
        'net_savings' => 'Net Tasarruflar',
        'income_breakdown' => 'Gelir Dağılımı',
        'expense_breakdown' => 'Gider Dağılımı',
        'category' => 'Kategori',
        'amount' => 'Tutar',
        '%_of_total' => 'Toplamın %',
        'generated_on' => 'Oluşturulma Tarihi',
        'print_report' => 'Raporu Yazdır',
        'download_pdf' => 'PDF İndir',
        'footer_text' => 'Bu rapor FinanceTracker Pro tarafından otomatik olarak oluşturulmuştur.'
    ],
    'pl' => [
        'title' => 'Miesięczny Raport Finansowy',
        'total_income' => 'Całkowity Dochód',
        'total_expenses' => 'Całkowite Wydatki',
        'net_savings' => 'Oszczędności Netto',
        'income_breakdown' => 'Rozkład Dochodów',
        'expense_breakdown' => 'Rozkład Wydatków',
        'category' => 'Kategoria',
        'amount' => 'Kwota',
        '%_of_total' => '% Całkowitego',
        'generated_on' => 'Wygenerowano',
        'print_report' => 'Drukuj Raport',
        'download_pdf' => 'Pobierz PDF',
        'footer_text' => 'Ten raport został automatycznie wygenerowany przez FinanceTracker Pro.'
    ],
    'el' => [
        'title' => 'Μηνιαία Οικονομική Αναφορά',
        'total_income' => 'Συνολικό Εισόδημα',
        'total_expenses' => 'Συνολικά Έξοδα',
        'net_savings' => 'Καθαρό Αποταμίευση',
        'income_breakdown' => 'Ανάλυση Εισοδήματος',
        'expense_breakdown' => 'Ανάλυση Εξόδων',
        'category' => 'Κατηγορία',
        'amount' => 'Ποσό',
        '%_of_total' => '% του Συνόλου',
        'generated_on' => 'Δημιουργήθηκε στις',
        'print_report' => 'Εκτύπωση Αναφοράς',
        'download_pdf' => 'Λήψη PDF',
        'footer_text' => 'Αυτή η αναφορά δημιουργήθηκε αυτόματα από το FinanceTracker Pro.'
    ],
    'th' => [
        'title' => 'รายงานการเงินรายเดือน',
        'total_income' => 'รายได้รวม',
        'total_expenses' => 'ค่าใช้จ่ายรวม',
        'net_savings' => 'เงินออมสุทธิ',
        'income_breakdown' => 'รายละเอียดรายได้',
        'expense_breakdown' => 'รายละเอียดค่าใช้จ่าย',
        'category' => 'หมวดหมู่',
        'amount' => 'จำนวนเงิน',
        '%_of_total' => '% ของยอดรวม',
        'generated_on' => 'สร้างเมื่อ',
        'print_report' => 'พิมพ์รายงาน',
        'download_pdf' => 'ดาวน์โหลด PDF',
        'footer_text' => 'รายงานนี้ถูกสร้างขึ้นโดยอัตโนมัติโดย FinanceTracker Pro.'
    ],
    'vi' => [
        'title' => 'Báo Cáo Tài Chính Hàng Tháng',
        'total_income' => 'Tổng Thu Nhập',
        'total_expenses' => 'Tổng Chi Phí',
        'net_savings' => 'Tiền Tiết Kiệm Ròng',
        'income_breakdown' => 'Phân Tích Thu Nhập',
        'expense_breakdown' => 'Phân Tích Chi Phí',
        'category' => 'Danh Mục',
        'amount' => 'Số Tiền',
        '%_of_total' => '% của Tổng Số',
        'generated_on' => 'Được tạo vào',
        'print_report' => 'In Báo Cáo',
        'download_pdf' => 'Tải PDF',
        'footer_text' => 'Báo cáo này được tạo tự động bởi FinanceTracker Pro.'
    ],
    'bn' => [
        'title' => 'মাসিক আর্থিক প্রতিবেদন',
        'total_income' => 'মোট আয়',
        'total_expenses' => 'মোট ব্যয়',
        'net_savings' => 'নেট সঞ্চয়',
        'income_breakdown' => 'আয়ের বিবরণ',
        'expense_breakdown' => 'ব্যয়ের বিবরণ',
        'category' => 'বিভাগ',
        'amount' => 'পরিমাণ',
        '%_of_total' => 'মোটের %',
        'generated_on' => 'উৎপন্ন হয়েছে',
        'print_report' => 'প্রতিবেদন মুদ্রণ',
        'download_pdf' => 'PDF ডাউনলোড',
        'footer_text' => 'এই প্রতিবেদনটি FinanceTracker Pro দ্বারা স্বয়ংক্রিয়ভাবে উৎপন্ন হয়েছে।'
    ]
];

// Current month & year
$month = isset($_POST['month']) ? (int)$_POST['month'] : date('n');
$year = isset($_POST['year']) ? (int)$_POST['year'] : date('Y');

// -------------------- Totals -------------------- //
$sql_income = $conn->prepare("SELECT IFNULL(SUM(amount),0) as total FROM incom WHERE user_id = ? AND YEAR(date) = ? AND MONTH(date) = ?");
$sql_income->bind_param("iii", $user_id, $year, $month);
$sql_income->execute();
$total_income = $sql_income->get_result()->fetch_assoc()['total'];

$sql_expense = $conn->prepare("SELECT IFNULL(SUM(amount),0) as total FROM expss WHERE user_id = ? AND is_savings=0 AND YEAR(date) = ? AND MONTH(date) = ?");
$sql_expense->bind_param("iii", $user_id, $year, $month);
$sql_expense->execute();
$total_expense = $sql_expense->get_result()->fetch_assoc()['total'];

$sql_savings = $conn->prepare("SELECT IFNULL(SUM(amount),0) as total FROM expss WHERE user_id = ? AND is_savings=1 AND YEAR(date) = ? AND MONTH(date) = ?");
$sql_savings->bind_param("iii", $user_id, $year, $month);
$sql_savings->execute();
$total_savings = $sql_savings->get_result()->fetch_assoc()['total'];

$net_savings = $total_income - $total_expense;

// -------------------- Income Breakdown -------------------- //
$income_breakdown = $conn->prepare("SELECT source as category, SUM(amount) as total 
                                    FROM incom
                                    WHERE user_id=? AND YEAR(date)=? AND MONTH(date)=?
                                    GROUP BY source");
$income_breakdown->bind_param("iii", $user_id, $year, $month);
$income_breakdown->execute();
$income_data = $income_breakdown->get_result();
$income_categories = [];
$income_amounts = [];
while ($row = $income_data->fetch_assoc()) {
    $income_categories[] = htmlspecialchars($row['category']);
    $income_amounts[] = $row['total'];
}

// -------------------- Expense Breakdown -------------------- //
$expense_breakdown = $conn->prepare("SELECT category, SUM(amount) as total 
                                     FROM expss 
                                     WHERE user_id=? AND is_savings=0 AND YEAR(date)=? AND MONTH(date)=?
                                     GROUP BY category");
$expense_breakdown->bind_param("iii", $user_id, $year, $month);
$expense_breakdown->execute();
$expense_data = $expense_breakdown->get_result();
$expense_categories = [];
$expense_amounts = [];
while ($row = $expense_data->fetch_assoc()) {
    $expense_categories[] = htmlspecialchars($row['category']);
    $expense_amounts[] = $row['total'];
}

// Detect current active page
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="<?php echo $selected_lang; ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $translations[$selected_lang]['title']; ?> - Finance ERP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    :root {
      --primary: #0047AB; /* Navy Blue for headers, buttons */
      --primary-dark: #003366; /* Dark Blue for deeper accents */
      --secondary: #228B22; /* Forest Green for positive actions */
      --accent: #4cc9f0; /* Light Blue for highlights */
      --success: #43e97b; /* Lime Green for success indicators */
      --warning: #f4a261; /* Soft Orange for warnings */
      --danger: #e63946; /* Soft Red for expenses */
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
      background: rgba(0, 71, 171, 0.2); /* Slightly opaque Navy Blue */
      border-color: var(--primary-dark);
      color: #fff;
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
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
    
    /* Report Specific Styles */
    .dashboard-header {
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
      from {
        opacity: 0;
        transform: translateY(-50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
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
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      box-shadow: var(--glass-shadow);
    }
    
    .stats-card:nth-child(1) { animation-delay: 0.1s; }
    .stats-card:nth-child(2) { animation-delay: 0.2s; }
    .stats-card:nth-child(3) { animation-delay: 0.3s; }
    
    @keyframes slideInUp {
      from {
        opacity: 0;
        transform: translateY(50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .stats-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(45deg, rgba(255, 255, 255, 0.15), transparent);
      opacity: 0;
      transition: var(--transition);
    }
    
    .stats-card:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
    }
    
    .stats-card:hover::before {
      opacity: 1;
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
    
    .income .card-body h3 { color: var(--success); }
    .expenses .card-body h3 { color: var(--danger); }
    .savings .card-body h3 { color: var(--warning); }
    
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
    
    .chart-container {
      position: relative;
      height: 300px;
      width: 100%;
      padding: 1rem;
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-radius: 15px;
      border: 1px solid var(--glass-border);
      box-shadow: var(--glass-shadow);
    }
    
    /* Table Styling */
    .table {
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-radius: 15px;
      overflow: hidden;
      box-shadow: var(--glass-shadow);
      color: #fff;
    }
    
    .table th {
      background: var(--glass-dark);
      color: #fff;
      font-weight: 600;
    }
    
    .table td {
      border-bottom: 1px solid var(--glass-border);
      color: #fff;
    }
    
    /* RTL Support */
    html[lang="ar"] {
      direction: rtl;
    }
    html[lang="ar"] .sidebar {
      left: auto;
      right: 0;
      border-right: none;
      border-left: 1px solid var(--glass-border);
    }
    html[lang="ar"] .content {
      margin-left: 20px;
      margin-right: calc(var(--sidebar-width) + 30px);
    }
    @media (max-width: 992px) {
      html[lang="ar"] .sidebar {
        transform: translateX(100%);
      }
      html[lang="ar"] .sidebar:hover {
        transform: translateX(0);
      }
      html[lang="ar"] .content {
        margin-right: 100px;
      }
    }
    @media (max-width: 768px) {
      html[lang="ar"] .content {
        margin-right: 20px;
      }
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
    
    /* Print Styles */
    @media print {
      .sidebar, .navbar, .actions {
        display: none;
      }
      .content {
        margin-left: 0;
        margin-right: 0;
        padding: 0;
        background: #fff;
        color: #000;
      }
      .stats-card, .card, .table {
        background: #fff;
        border: 1px solid #000;
        box-shadow: none;
        backdrop-filter: none;
      }
      .stats-card h3, .table th, .table td {
        color: #000;
      }
      body::before {
        display: none;
      }
    }
    
    /* Custom Scrollbar */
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
      <i class="fas fa-chart-line"></i> Finance ERP
    </a>
    <div class="d-flex align-items-center">
      <div class="language-selector me-2">
        <select class="form-select" onchange="window.location.href='?lang='+this.value">
          <?php foreach ($languages as $code => $name): ?>
            <option value="<?php echo $code; ?>" <?php echo $selected_lang == $code ? 'selected' : ''; ?>>
              <?php echo $name; ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <a href="profile.php" class="btn btn-outline-primary btn-sm me-2">
        <i class="fas fa-user"></i> Profile
      </a>
      <a href="logout.php" class="btn btn-danger btn-sm">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </div>
</nav>

<!-- Sidebar -->
<div class="sidebar">
  <div class="sidebar-header">
    <h5 class="mb-0">Navigation Menu</h5>
  </div>
  <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
    <i class="fas fa-home"></i> <span>Dashboard</span>
  </a>
  <a href="income.php" class="<?php echo ($current_page == 'income.php') ? 'active' : ''; ?>">
    <i class="fas fa-money-bill-wave"></i> <span>Income + Shopping Plan</span>
  </a>
  <a href="sss.php" class="<?php echo ($current_page == 'sss.php') ? 'active' : ''; ?>">
    <i class="fas fa-plus-circle"></i> <span>Add Income</span>
  </a>
  <!-- <a href="manage-income.php" class="<?php echo ($current_page == 'manage-income.php') ? 'active' : ''; ?>">
    <i class="fas fa-wallet"></i> <span>Manage Income</span>
  </a> -->
  <!-- <a href="add-expense.php" class="<?php echo ($current_page == 'add-expense.php') ? 'active' : ''; ?>">
    <i class="fas fa-minus-circle"></i> <span>Add Expense</span>
  </a> -->
  <!-- <a href="manage-expense.php" class="<?php echo ($current_page == 'manage-expense.php') ? 'active' : ''; ?>">
    <i class="fas fa-receipt"></i> <span>Manage Expenses</span>
  </a> -->
  <a href="budget.php" class="<?php echo ($current_page == 'budget.php') ? 'active' : ''; ?>">
    <i class="fas fa-chart-pie"></i> <span>Budget</span>
  </a>
  <a href="reports.php" class="<?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>">
    <i class="fas fa-file-alt"></i> <span>Reports</span>
  </a>
  <a href="reminders.php" class="<?php echo ($current_page == 'reminders.php') ? 'active' : ''; ?>">
    <i class="fas fa-bell"></i> <span>Reminders</span>
  </a>
  <a href="profile.php" class="<?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">
    <i class="fas fa-user-circle"></i> <span>Profile</span>
  </a>
</div>

<!-- Page Content -->
<div class="content">
  <div class="dashboard-header">
    <h2 class="mb-0"><?php echo $translations[$selected_lang]['title']; ?></h2>
    <p class="mb-0"><?php echo $translations[$selected_lang]['generated_on']; ?>: <span id="current-date"></span></p>
  </div>
  
  <!-- Actions -->
  <div class="actions mb-4">
    <button class="btn btn-outline-primary me-2" onclick="window.print()">
      <i class="fas fa-print"></i> <?php echo $translations[$selected_lang]['print_report']; ?>
    </button>
    <button class="btn btn-outline-primary btn-download-pdf">
      <i class="fas fa-download"></i> <?php echo $translations[$selected_lang]['download_pdf']; ?>
    </button>
  </div>
  
  <!-- Summary Cards -->
  <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
    <div class="col">
      <div class="stats-card income">
        <div class="card-body">
          <h5><?php echo $translations[$selected_lang]['total_income']; ?></h5>
          <h3>₹<?php echo number_format($total_income); ?></h3>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="stats-card expenses">
        <div class="card-body">
          <h5><?php echo $translations[$selected_lang]['total_expenses']; ?></h5>
          <h3>₹<?php echo number_format($total_expense); ?></h3>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="stats-card savings">
        <div class="card-body">
          <h5><?php echo $translations[$selected_lang]['net_savings']; ?></h5>
          <h3>₹<?php echo number_format($net_savings); ?></h3>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Income Breakdown -->
  <div class="card">
    <div class="card-header">
      <?php echo $translations[$selected_lang]['income_breakdown']; ?>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-6 mb-4 mb-md-0">
          <div class="chart-container">
            <canvas id="incomeChart"></canvas>
          </div>
        </div>
        <div class="col-md-6">
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th><?php echo $translations[$selected_lang]['category']; ?></th>
                  <th><?php echo $translations[$selected_lang]['amount']; ?></th>
                  <th><?php echo $translations[$selected_lang]['%_of_total']; ?></th>
                </tr>
              </thead>
              <tbody>
                <?php
                $income_data->data_seek(0); // Reset pointer
                while ($row = $income_data->fetch_assoc()):
                    $percent = ($total_income > 0) ? round(($row['total'] / $total_income) * 100, 1) : 0;
                ?>
                  <tr>
                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                    <td>₹<?php echo number_format($row['total']); ?></td>
                    <td><?php echo $percent; ?>%</td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Expense Breakdown -->
  <div class="card">
    <div class="card-header">
      <?php echo $translations[$selected_lang]['expense_breakdown']; ?>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-6 mb-4 mb-md-0">
          <div class="chart-container">
            <canvas id="expenseChart"></canvas>
          </div>
        </div>
        <div class="col-md-6">
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th><?php echo $translations[$selected_lang]['category']; ?></th>
                  <th><?php echo $translations[$selected_lang]['amount']; ?></th>
                  <th><?php echo $translations[$selected_lang]['%_of_total']; ?></th>
                </tr>
              </thead>
              <tbody>
                <?php
                $expense_data->data_seek(0); // Reset pointer
                while ($row = $expense_data->fetch_assoc()):
                    $percent = ($total_expense > 0) ? round(($row['total'] / $total_expense) * 100, 1) : 0;
                ?>
                  <tr>
                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                    <td>₹<?php echo number_format($row['total']); ?></td>
                    <td><?php echo $percent; ?>%</td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <footer class="mt-5 text-center">
    <p class="glass p-3"><?php echo $translations[$selected_lang]['footer_text']; ?></p>
  </footer>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
  // Set current date
  document.getElementById('current-date').textContent =
    new Date().toLocaleDateString('<?php echo $selected_lang; ?>', {
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    });

  // Income Chart
  const incomeCtx = document.getElementById('incomeChart').getContext('2d');
  new Chart(incomeCtx, {
    type: 'pie',
    data: {
      labels: <?php echo json_encode($income_categories); ?>,
      datasets: [{
        data: <?php echo json_encode($income_amounts); ?>,
        backgroundColor: ['#43e97b', '#4cc9f0', '#f4a261', '#e63946', '#228B22'],
        borderColor: 'rgba(255, 255, 255, 0.2)',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'top',
          labels: { font: { size: 12, family: 'Poppins' }, color: '#fff' }
        }
      }
    }
  });

  // Expense Chart
  const expenseCtx = document.getElementById('expenseChart').getContext('2d');
  new Chart(expenseCtx, {
    type: 'pie',
    data: {
      labels: <?php echo json_encode($expense_categories); ?>,
      datasets: [{
        data: <?php echo json_encode($expense_amounts); ?>,
        backgroundColor: ['#e63946', '#f4a261', '#228B22', '#43e97b', '#4cc9f0'],
        borderColor: 'rgba(255, 255, 255, 0.2)',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'top',
          labels: { font: { size: 12, family: 'Poppins' }, color: '#fff' }
        }
      }
    }
  });

  // PDF Export
  document.querySelector('.btn-download-pdf').onclick = function() {
    const element = document.querySelector('.content');
    html2pdf().from(element).set({
      margin: 1,
      filename: 'Financial_Report.pdf',
      jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
    }).save();
  };
</script>

</body>
</html>