<?php
session_start();
include 'db.php';

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
$user_id = $_SESSION['user_id'];

// Get selected language from GET parameter or default to English
$selectedLang = isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ur', 'es', 'fr', 'de', 'zh-CN', 'ja', 'ar', 'ru', 'pt', 'hi', 'bn', 'pa', 'id', 'tr', 'ko', 'it', 'nl', 'sv', 'pl']) ? $_GET['lang'] : 'en';

// Translation array for 20 languages
$translations = [
    'en' => [
        'navigation_menu' => 'Navigation Menu',
        'dashboard' => 'Dashboard',
        'income_shopping_plan' => 'Income + Shopping Plan',
        'add_income' => 'Add Income',
        'budget' => 'Budget',
        'reports' => 'Reports',
        'profile' => 'Profile',
        'finance_dashboard' => 'Financial Reports & Analytics',
        'logged_in_as' => 'Logged in as',
        'income_by_source' => 'Income by Source',
        'expenses_by_category' => 'Expenses by Category',
        'monthly_income_vs_expense' => 'Monthly Income vs Expense',
        'no_income_data' => 'No income data available',
        'no_expense_data' => 'No expense data available',
        'no_monthly_data' => 'No monthly data available',
        'logout' => 'Logout'
    ],
    'ur' => [
        'navigation_menu' => 'نیویگیشن مینو',
        'dashboard' => 'ڈیش بورڈ',
        'income_shopping_plan' => 'آمدنی + خریداری کا منصوبہ',
        'add_income' => 'آمدنی شامل کریں',
        'budget' => 'بجٹ',
        'reports' => 'رپورٹس',
        'profile' => 'پروفائل',
        'finance_dashboard' => 'مالیاتی رپورٹس اور تجزیات',
        'logged_in_as' => 'بطور لاگ ان',
        'income_by_source' => 'ذریعہ کے لحاظ سے آمدنی',
        'expenses_by_category' => 'زمرہ کے لحاظ سے اخراجات',
        'monthly_income_vs_expense' => 'ماہانہ آمدنی بمقابلہ اخراجات',
        'no_income_data' => 'آمدنی کا کوئی ڈیٹا موجود نہیں',
        'no_expense_data' => 'اخراجات کا کوئی ڈیٹا موجود نہیں',
        'no_monthly_data' => 'ماہانہ ڈیٹا موجود نہیں',
        'logout' => 'لاگ آؤٹ'
    ],
    'es' => [
        'navigation_menu' => 'Menú de navegación',
        'dashboard' => 'Tablero',
        'income_shopping_plan' => 'Ingresos + Plan de compras',
        'add_income' => 'Añadir ingresos',
        'budget' => 'Presupuesto',
        'reports' => 'Informes',
        'profile' => 'Perfil',
        'finance_dashboard' => 'Informes y análisis financieros',
        'logged_in_as' => 'Conectado como',
        'income_by_source' => 'Ingresos por fuente',
        'expenses_by_category' => 'Gastos por categoría',
        'monthly_income_vs_expense' => 'Ingresos mensuales vs Gastos',
        'no_income_data' => 'No hay datos de ingresos disponibles',
        'no_expense_data' => 'No hay datos de gastos disponibles',
        'no_monthly_data' => 'No hay datos mensuales disponibles',
        'logout' => 'Cerrar sesión'
    ],
    'fr' => [
        'navigation_menu' => 'Menu de navigation',
        'dashboard' => 'Tableau de bord',
        'income_shopping_plan' => 'Revenus + Plan d’achat',
        'add_income' => 'Ajouter des revenus',
        'budget' => 'Budget',
        'reports' => 'Rapports',
        'profile' => 'Profil',
        'finance_dashboard' => 'Rapports et analyses financiers',
        'logged_in_as' => 'Connecté en tant que',
        'income_by_source' => 'Revenus par source',
        'expenses_by_category' => 'Dépenses par catégorie',
        'monthly_income_vs_expense' => 'Revenus mensuels vs Dépenses',
        'no_income_data' => 'Aucune donnée de revenus disponible',
        'no_expense_data' => 'Aucune donnée de dépenses disponible',
        'no_monthly_data' => 'Aucune donnée mensuelle disponible',
        'logout' => 'Déconnexion'
    ],
    'de' => [
        'navigation_menu' => 'Navigationsmenü',
        'dashboard' => 'Dashboard',
        'income_shopping_plan' => 'Einkommen + Einkaufsplan',
        'add_income' => 'Einkommen hinzufügen',
        'budget' => 'Budget',
        'reports' => 'Berichte',
        'profile' => 'Profil',
        'finance_dashboard' => 'Finanzberichte & Analysen',
        'logged_in_as' => 'Angemeldet als',
        'income_by_source' => 'Einkommen nach Quelle',
        'expenses_by_category' => 'Ausgaben nach Kategorie',
        'monthly_income_vs_expense' => 'Monatliches Einkommen vs Ausgaben',
        'no_income_data' => 'Keine Einkommensdaten verfügbar',
        'no_expense_data' => 'Keine Ausgabendaten verfügbar',
        'no_monthly_data' => 'Keine monatlichen Daten verfügbar',
        'logout' => 'Abmelden'
    ],
    'zh-CN' => [
        'navigation_menu' => '导航菜单',
        'dashboard' => '仪表板',
        'income_shopping_plan' => '收入 + 购物计划',
        'add_income' => '添加收入',
        'budget' => '预算',
        'reports' => '报告',
        'profile' => '个人资料',
        'finance_dashboard' => '财务报告与分析',
        'logged_in_as' => '登录为',
        'income_by_source' => '按来源分类的收入',
        'expenses_by_category' => '按类别分类的支出',
        'monthly_income_vs_expense' => '月收入与支出',
        'no_income_data' => '没有可用的收入数据',
        'no_expense_data' => '没有可用的支出数据',
        'no_monthly_data' => '没有可用的月度数据',
        'logout' => '登出'
    ],
    'ja' => [
        'navigation_menu' => 'ナビゲーションメニュー',
        'dashboard' => 'ダッシュボード',
        'income_shopping_plan' => '収入 + ショッピングプラン',
        'add_income' => '収入を追加',
        'budget' => '予算',
        'reports' => 'レポート',
        'profile' => 'プロフィール',
        'finance_dashboard' => '財務レポートと分析',
        'logged_in_as' => 'としてログイン',
        'income_by_source' => '収入のソース別',
        'expenses_by_category' => 'カテゴリ別の支出',
        'monthly_income_vs_expense' => '月次収入 vs 支出',
        'no_income_data' => '収入データがありません',
        'no_expense_data' => '支出データがありません',
        'no_monthly_data' => '月次データがありません',
        'logout' => 'ログアウト'
    ],
    'ar' => [
        'navigation_menu' => 'قائمة التنقل',
        'dashboard' => 'لوحة القيادة',
        'income_shopping_plan' => 'الدخل + خطة التسوق',
        'add_income' => 'إضافة دخل',
        'budget' => 'الميزانية',
        'reports' => 'التقارير',
        'profile' => 'الملف الشخصي',
        'finance_dashboard' => 'التقارير والتحليلات المالية',
        'logged_in_as' => 'تم تسجيل الدخول باسم',
        'income_by_source' => 'الدخل حسب المصدر',
        'expenses_by_category' => 'النفقات حسب الفئة',
        'monthly_income_vs_expense' => 'الدخل الشهري مقابل النفقات',
        'no_income_data' => 'لا توجد بيانات دخل متاحة',
        'no_expense_data' => 'لا توجد بيانات نفقات متاحة',
        'no_monthly_data' => 'لا توجد بيانات شهرية متاحة',
        'logout' => 'تسجيل الخروج'
    ],
    'ru' => [
        'navigation_menu' => 'Меню навигации',
        'dashboard' => 'Панель управления',
        'income_shopping_plan' => 'Доход + План покупок',
        'add_income' => 'Добавить доход',
        'budget' => 'Бюджет',
        'reports' => 'Отчеты',
        'profile' => 'Профиль',
        'finance_dashboard' => 'Финансовые отчеты и аналитика',
        'logged_in_as' => 'Вошел как',
        'income_by_source' => 'Доход по источникам',
        'expenses_by_category' => 'Расходы по категориям',
        'monthly_income_vs_expense' => 'Ежемесячный доход против расходов',
        'no_income_data' => 'Нет данных о доходах',
        'no_expense_data' => 'Нет данных о расходах',
        'no_monthly_data' => 'Нет месячных данных',
        'logout' => 'Выйти'
    ],
    'pt' => [
        'navigation_menu' => 'Menu de Navegação',
        'dashboard' => 'Painel',
        'income_shopping_plan' => 'Renda + Plano de Compras',
        'add_income' => 'Adicionar Renda',
        'budget' => 'Orçamento',
        'reports' => 'Relatórios',
        'profile' => 'Perfil',
        'finance_dashboard' => 'Relatórios e Análises Financeiras',
        'logged_in_as' => 'Logado como',
        'income_by_source' => 'Renda por Fonte',
        'expenses_by_category' => 'Despesas por Categoria',
        'monthly_income_vs_expense' => 'Renda Mensal vs Despesas',
        'no_income_data' => 'Nenhum dado de renda disponível',
        'no_expense_data' => 'Nenhum dado de despesas disponível',
        'no_monthly_data' => 'Nenhum dado mensal disponível',
        'logout' => 'Sair'
    ],
    'hi' => [
        'navigation_menu' => 'नेविगेशन मेनू',
        'dashboard' => 'डैशबोर्ड',
        'income_shopping_plan' => 'आय + खरीदारी योजना',
        'add_income' => 'आय जोड़ें',
        'budget' => 'बजट',
        'reports' => 'रिपोर्ट्स',
        'profile' => 'प्रोफाइल',
        'finance_dashboard' => 'वित्तीय रिपोर्ट और विश्लेषण',
        'logged_in_as' => 'के रूप में लॉग इन',
        'income_by_source' => 'स्रोत के अनुसार आय',
        'expenses_by_category' => 'श्रेणी के अनुसार खर्च',
        'monthly_income_vs_expense' => 'मासिक आय बनाम खर्च',
        'no_income_data' => 'कोई आय डेटा उपलब्ध नहीं',
        'no_expense_data' => 'कोई खर्च डेटा उपलब्ध नहीं',
        'no_monthly_data' => 'कोई मासिक डेटा उपलब्ध नहीं',
        'logout' => 'लॉगआउट'
    ],
    'bn' => [
        'navigation_menu' => 'নেভিগেশন মেনু',
        'dashboard' => 'ড্যাশবোর্ড',
        'income_shopping_plan' => 'আয় + কেনাকাটার পরিকল্পনা',
        'add_income' => 'আয় যোগ করুন',
        'budget' => 'বাজেট',
        'reports' => 'রিপোর্ট',
        'profile' => 'প্রোফাইল',
        'finance_dashboard' => 'আর্থিক রিপোর্ট এবং বিশ্লেষণ',
        'logged_in_as' => 'হিসাবে লগইন',
        'income_by_source' => 'উৎস অনুযায়ী আয়',
        'expenses_by_category' => 'বিভাগ অনুযায়ী খরচ',
        'monthly_income_vs_expense' => 'মাসিক আয় বনাম খরচ',
        'no_income_data' => 'কোনো আয়ের ডেটা উপলব্ধ নেই',
        'no_expense_data' => 'কোনো খরচের ডেটা উপলব্ধ নেই',
        'no_monthly_data' => 'কোনো মাসিক ডেটা উপলব্ধ নেই',
        'logout' => 'লগআউট'
    ],
    'pa' => [
        'navigation_menu' => 'ਨੈਵੀਗੇਸ਼ਨ ਮੀਨੂ',
        'dashboard' => 'ਡੈਸ਼ਬੋਰਡ',
        'income_shopping_plan' => 'ਆਮਦਨ + ਖਰੀਦਦਾਰੀ ਯੋਜਨਾ',
        'add_income' => 'ਆਮਦਨ ਸ਼ਾਮਲ ਕਰੋ',
        'budget' => 'ਬਜਟ',
        'reports' => 'ਰਿਪੋਰਟਾਂ',
        'profile' => 'ਪ੍ਰੋਫਾਈਲ',
        'finance_dashboard' => 'ਵਿੱਤੀ ਰਿਪੋਰਟਾਂ ਅਤੇ ਵਿਸ਼ਲੇਸ਼ਣ',
        'logged_in_as' => 'ਵਜੋਂ ਲਾਗਇਨ',
        'income_by_source' => 'ਸਰੋਤ ਅਨੁਸਾਰ ਆਮਦਨ',
        'expenses_by_category' => 'ਸ਼੍ਰੇਣੀ ਅਨੁਸਾਰ ਖਰਚ',
        'monthly_income_vs_expense' => 'ਮਹੀਨਾਵਾਰ ਆਮਦਨ ਬਨਾਮ ਖਰਚ',
        'no_income_data' => 'ਕੋਈ ਆਮਦਨ ਡਾਟਾ ਉਪਲਬਧ ਨਹੀਂ',
        'no_expense_data' => 'ਕੋਈ ਖਰਚ ਡਾਟਾ ਉਪਲਬਧ ਨਹੀਂ',
        'no_monthly_data' => 'ਕੋਈ ਮਹੀਨਾਵਾਰ ਡਾਟਾ ਉਪਲਬਧ ਨਹੀਂ',
        'logout' => 'ਲਾਗਆਊਟ'
    ],
    'id' => [
        'navigation_menu' => 'Menu Navigasi',
        'dashboard' => 'Dasbor',
        'income_shopping_plan' => 'Pendapatan + Rencana Belanja',
        'add_income' => 'Tambah Pendapatan',
        'budget' => 'Anggaran',
        'reports' => 'Laporan',
        'profile' => 'Profil',
        'finance_dashboard' => 'Laporan dan Analitik Keuangan',
        'logged_in_as' => 'Masuk sebagai',
        'income_by_source' => 'Pendapatan berdasarkan Sumber',
        'expenses_by_category' => 'Pengeluaran berdasarkan Kategori',
        'monthly_income_vs_expense' => 'Pendapatan Bulanan vs Pengeluaran',
        'no_income_data' => 'Tidak ada data pendapatan yang tersedia',
        'no_expense_data' => 'Tidak ada data pengeluaran yang tersedia',
        'no_monthly_data' => 'Tidak ada data bulanan yang tersedia',
        'logout' => 'Keluar'
    ],
    'tr' => [
        'navigation_menu' => 'Navigasyon Menüsü',
        'dashboard' => 'Gösterge Paneli',
        'income_shopping_plan' => 'Gelir + Alışveriş Planı',
        'add_income' => 'Gelir Ekle',
        'budget' => 'Bütçe',
        'reports' => 'Raporlar',
        'profile' => 'Profil',
        'finance_dashboard' => 'Finansal Raporlar ve Analitik',
        'logged_in_as' => 'Oturum açan',
        'income_by_source' => 'Kaynağa Göre Gelir',
        'expenses_by_category' => 'Kategoriye Göre Giderler',
        'monthly_income_vs_expense' => 'Aylık Gelir vs Giderler',
        'no_income_data' => 'Gelir verisi mevcut değil',
        'no_expense_data' => 'Gider verisi mevcut değil',
        'no_monthly_data' => 'Aylık veri mevcut değil',
        'logout' => 'Çıkış Yap'
    ],
    'ko' => [
        'navigation_menu' => '네비게이션 메뉴',
        'dashboard' => '대시보드',
        'income_shopping_plan' => '소득 + 쇼핑 계획',
        'add_income' => '소득 추가',
        'budget' => '예산',
        'reports' => '보고서',
        'profile' => '프로필',
        'finance_dashboard' => '재무 보고서 및 분석',
        'logged_in_as' => '로그인한 사용자',
        'income_by_source' => '소스별 소득',
        'expenses_by_category' => '카테고리별 지출',
        'monthly_income_vs_expense' => '월 소득 vs 지출',
        'no_income_data' => '소득 데이터가 없습니다',
        'no_expense_data' => '지출 데이터가 없습니다',
        'no_monthly_data' => '월별 데이터가 없습니다',
        'logout' => '로그아웃'
    ],
    'it' => [
        'navigation_menu' => 'Menu di navigazione',
        'dashboard' => 'Dashboard',
        'income_shopping_plan' => 'Reddito + Piano di acquisto',
        'add_income' => 'Aggiungi reddito',
        'budget' => 'Bilancio',
        'reports' => 'Rapporti',
        'profile' => 'Profilo',
        'finance_dashboard' => 'Rapporti e analisi finanziarie',
        'logged_in_as' => 'Accesso effettuato come',
        'income_by_source' => 'Reddito per fonte',
        'expenses_by_category' => 'Spese per categoria',
        'monthly_income_vs_expense' => 'Reddito mensile vs Spese',
        'no_income_data' => 'Nessun dato di reddito disponibile',
        'no_expense_data' => 'Nessun dato di spesa disponibile',
        'no_monthly_data' => 'Nessun dato mensile disponibile',
        'logout' => 'Esci'
    ],
    'nl' => [
        'navigation_menu' => 'Navigatiemenu',
        'dashboard' => 'Dashboard',
        'income_shopping_plan' => 'Inkomen + Winkelplan',
        'add_income' => 'Inkomen toevoegen',
        'budget' => 'Budget',
        'reports' => 'Rapporten',
        'profile' => 'Profiel',
        'finance_dashboard' => 'Financiële rapporten en analyses',
        'logged_in_as' => 'Ingelogd als',
        'income_by_source' => 'Inkomen per bron',
        'expenses_by_category' => 'Uitgaven per categorie',
        'monthly_income_vs_expense' => 'Maandelijks inkomen vs uitgaven',
        'no_income_data' => 'Geen inkomensgegevens beschikbaar',
        'no_expense_data' => 'Geen uitgavengegevens beschikbaar',
        'no_monthly_data' => 'Geen maandelijkse gegevens beschikbaar',
        'logout' => 'Uitloggen'
    ],
    'sv' => [
        'navigation_menu' => 'Navigationsmeny',
        'dashboard' => 'Instrumentpanel',
        'income_shopping_plan' => 'Inkomst + Inköpsplan',
        'add_income' => 'Lägg till inkomst',
        'budget' => 'Budget',
        'reports' => 'Rapporter',
        'profile' => 'Profil',
        'finance_dashboard' => 'Finansiella rapporter och analyser',
        'logged_in_as' => 'Inloggad som',
        'income_by_source' => 'Inkomst per källa',
        'expenses_by_category' => 'Utgifter per kategori',
        'monthly_income_vs_expense' => 'Månadsinkomst vs Utgifter',
        'no_income_data' => 'Inga inkomstdatar tillgängliga',
        'no_expense_data' => 'Inga utgiftsdata tillgängliga',
        'no_monthly_data' => 'Inga månadsdata tillgängliga',
        'logout' => 'Logga ut'
    ],
    'pl' => [
        'navigation_menu' => 'Menu nawigacji',
        'dashboard' => 'Panel',
        'income_shopping_plan' => 'Dochód + Plan zakupów',
        'add_income' => 'Dodaj dochód',
        'budget' => 'Budżet',
        'reports' => 'Raporty',
        'profile' => 'Profil',
        'finance_dashboard' => 'Raporty i analizy finansowe',
        'logged_in_as' => 'Zalogowany jako',
        'income_by_source' => 'Dochód według źródła',
        'expenses_by_category' => 'Wydatki według kategorii',
        'monthly_income_vs_expense' => 'Miesięczny dochód vs Wydatki',
        'no_income_data' => 'Brak dostępnych danych o dochodach',
        'no_expense_data' => 'Brak dostępnych danych o wydatkach',
        'no_monthly_data' => 'Brak dostępnych danych miesięcznych',
        'logout' => 'Wyloguj'
    ]
];

// Get translations for selected language
$t = $translations[$selectedLang];

// Total Income
$income = $conn->query("SELECT SUM(amount) as total FROM incom WHERE user_id=$user_id")
               ->fetch_assoc()['total'] ?? 0;

// Total Expense
$expense = $conn->query("SELECT SUM(amount) as total FROM expss WHERE user_id=$user_id")
                ->fetch_assoc()['total'] ?? 0;

// Balance
$balance = $income - $expense;

// Recent Income
$recent_income = $conn->query("SELECT amount, source, date 
                               FROM incom
                               WHERE user_id=$user_id 
                               ORDER BY date DESC LIMIT 5");

// Recent Expenses
$recent_expenses = $conn->query("SELECT amount, category, date 
                                 FROM expss 
                                 WHERE user_id=$user_id 
                                 ORDER BY date DESC LIMIT 5");

// Income by Source
$income_result = $conn->query("SELECT source, SUM(amount) as total 
                               FROM incom 
                               WHERE user_id=$user_id 
                               GROUP BY source");
$incomeData = [];
while ($row = $income_result->fetch_assoc()) {
    $incomeData[$row['source']] = (float)$row['total'];
}

// Expense by Category
$expense_result = $conn->query("SELECT category, SUM(amount) as total 
                                FROM expss 
                                WHERE user_id=$user_id 
                                GROUP BY category");
$expenseData = [];
while ($row = $expense_result->fetch_assoc()) {
    $expenseData[$row['category']] = (float)$row['total'];
}

// Monthly Income vs Expense (last 6 months)
$monthlyData = [];
for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $month_name = date('M Y', strtotime("-$i months"));
    
    // Monthly income
    $month_income = $conn->query("SELECT SUM(amount) as total 
                                  FROM incom 
                                  WHERE user_id=$user_id 
                                  AND DATE_FORMAT(date, '%Y-%m') = '$month'")
                         ->fetch_assoc()['total'] ?? 0;
    
    // Monthly expense
    $month_expense = $conn->query("SELECT SUM(amount) as total 
                                   FROM expss 
                                   WHERE user_id=$user_id 
                                   AND DATE_FORMAT(date, '%Y-%m') = '$month'")
                          ->fetch_assoc()['total'] ?? 0;
    
    $monthlyData[$month_name] = [
        'income' => (float)$month_income,
        'expense' => (float)$month_expense
    ];
}
?>

<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($selectedLang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($t['finance_dashboard']); ?> - Finance ERP</title>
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

        .content {
            margin-left: calc(var(--sidebar-width) + 30px);
            padding: 40px;
            padding-top: 110px;
            transition: var(--transition);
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

        .dashboard-card {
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

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }

        .dashboard-card-title {
            font-size: 18px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 15px;
            border-bottom: 1px solid var(--glass-border);
            padding-bottom: 8px;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
        }

        canvas {
            max-height: 300px;
            background: var(--glass-bg);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-radius: 12px;
            border: 1px solid var(--glass-border);
            padding: 10px;
        }

        .no-data-message {
            color: #fff;
            text-align: center;
            padding: 3rem;
            font-weight: 500;
            background: var(--glass-bg);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-radius: 12px;
            border: 1px solid var(--glass-border);
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
        }

        .language-selector {
            position: relative;
            display: inline-flex;
            align-items: center;
        }

        .language-selector select {
            appearance: none;
            padding: 0.8rem 2.5rem 0.8rem 1rem;
            border-radius: 12px;
            background: var(--glass-bg);
            backdrop-filter: blur(8px);
            border: 1px solid var(--glass-border);
            color: #fff;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            outline: none;
            transition: var(--transition);
            min-width: 150px;
            height: 50px; /* Match button height */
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
            font-size: 0.9rem;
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

            .page-title {
                font-size: 2rem;
            }

            .language-selector select {
                font-size: 0.8rem;
                padding: 0.6rem 2rem 0.6rem 0.8rem;
                min-width: 120px;
                height: 34px;
            }
        }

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
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="fas fa-chart-line"></i> Finance ERP
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="profile.php" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($t['profile']); ?>
                </a>
                <a href="logout.php" class="btn btn-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> <?php echo htmlspecialchars($t['logout']); ?>
                </a>
                <div class="language-selector">
                    <select id="languageSelect" onchange="window.location.href='?lang=' + this.value">
                        <option value="en" <?php echo $selectedLang == 'en' ? 'selected' : ''; ?>>English</option>
                        <option value="ur" <?php echo $selectedLang == 'ur' ? 'selected' : ''; ?>>Urdu</option>
                        <option value="es" <?php echo $selectedLang == 'es' ? 'selected' : ''; ?>>Spanish</option>
                        <option value="fr" <?php echo $selectedLang == 'fr' ? 'selected' : ''; ?>>French</option>
                        <option value="de" <?php echo $selectedLang == 'de' ? 'selected' : ''; ?>>German</option>
                        <option value="zh-CN" <?php echo $selectedLang == 'zh-CN' ? 'selected' : ''; ?>>Chinese (Simplified)</option>
                        <option value="ja" <?php echo $selectedLang == 'ja' ? 'selected' : ''; ?>>Japanese</option>
                        <option value="ar" <?php echo $selectedLang == 'ar' ? 'selected' : ''; ?>>Arabic</option>
                        <option value="ru" <?php echo $selectedLang == 'ru' ? 'selected' : ''; ?>>Russian</option>
                        <option value="pt" <?php echo $selectedLang == 'pt' ? 'selected' : ''; ?>>Portuguese</option>
                        <option value="hi" <?php echo $selectedLang == 'hi' ? 'selected' : ''; ?>>Hindi</option>
                        <option value="bn" <?php echo $selectedLang == 'bn' ? 'selected' : ''; ?>>Bengali</option>
                        <option value="pa" <?php echo $selectedLang == 'pa' ? 'selected' : ''; ?>>Punjabi</option>
                        <option value="id" <?php echo $selectedLang == 'id' ? 'selected' : ''; ?>>Indonesian</option>
                        <option value="tr" <?php echo $selectedLang == 'tr' ? 'selected' : ''; ?>>Turkish</option>
                        <option value="ko" <?php echo $selectedLang == 'ko' ? 'selected' : ''; ?>>Korean</option>
                        <option value="it" <?php echo $selectedLang == 'it' ? 'selected' : ''; ?>>Italian</option>
                        <option value="nl" <?php echo $selectedLang == 'nl' ? 'selected' : ''; ?>>Dutch</option>
                        <option value="sv" <?php echo $selectedLang == 'sv' ? 'selected' : ''; ?>>Swedish</option>
                        <option value="pl" <?php echo $selectedLang == 'pl' ? 'selected' : ''; ?>>Polish</option>
                    </select>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar glass">
        <div class="sidebar-header">
            <h5 class="mb-0"><?php echo htmlspecialchars($t['navigation_menu']); ?></h5>
        </div>
        <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
            <i class="fas fa-home"></i> <span><?php echo htmlspecialchars($t['dashboard']); ?></span>
        </a>
        <a href="income.php" class="<?php echo ($current_page == 'income.php') ? 'active' : ''; ?>">
            <i class="fas fa-money-bill-wave"></i> <span><?php echo htmlspecialchars($t['income_shopping_plan']); ?></span>
        </a>
        <a href="add-income.php" class="<?php echo ($current_page == 'add-income.php') ? 'active' : ''; ?>">
            <i class="fas fa-plus-circle"></i> <span><?php echo htmlspecialchars($t['add_income']); ?></span>
        </a>
        <a href="budget.php" class="<?php echo ($current_page == 'budget.php') ? 'active' : ''; ?>">
            <i class="fas fa-chart-pie"></i> <span><?php echo htmlspecialchars($t['budget']); ?></span>
        </a>
        <a href="reports.php" class="<?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>">
            <i class="fas fa-file-alt"></i> <span><?php echo htmlspecialchars($t['reports']); ?></span>
        </a>
        <a href="profile.php" class="<?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">
            <i class="fas fa-user-circle"></i> <span><?php echo htmlspecialchars($t['profile']); ?></span>
        </a>
    </div>

    <!-- Page Content -->
    <div class="content">
        <div class="container">
            <div class="header glass">
                <h2 class="page-title"><i class="fas fa-chart-line me-2"></i><?php echo htmlspecialchars($t['finance_dashboard']); ?></h2>
            </div>
            <div class="row">
                <!-- Income by Source -->
                <div class="col-md-6">
                    <div class="dashboard-card glass">
                        <h5 class="dashboard-card-title"><i class="fas fa-money-bill-wave me-2"></i><?php echo htmlspecialchars($t['income_by_source']); ?></h5>
                        <canvas id="incomeChart"></canvas>
                    </div>
                </div>

                <!-- Expense by Category -->
                <div class="col-md-6">
                    <div class="dashboard-card glass">
                        <h5 class="dashboard-card-title"><i class="fas fa-shopping-cart me-2"></i><?php echo htmlspecialchars($t['expenses_by_category']); ?></h5>
                        <canvas id="expenseChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Monthly Income vs Expense -->
            <div class="row">
                <div class="col-md-12">
                    <div class="dashboard-card glass">
                        <h5 class="dashboard-card-title"><i class="fas fa-calendar-alt me-2"></i><?php echo htmlspecialchars($t['monthly_income_vs_expense']); ?></h5>
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Income Data
        const incomeLabels = <?php echo json_encode(array_keys($incomeData)); ?>;
        const incomeValues = <?php echo json_encode(array_values($incomeData)); ?>;

        // Expense Data
        const expenseLabels = <?php echo json_encode(array_keys($expenseData)); ?>;
        const expenseValues = <?php echo json_encode(array_values($expenseData)); ?>;

        // Monthly Data
        const months = <?php echo json_encode(array_keys($monthlyData)); ?>;
        const incomeMonth = <?php echo json_encode(array_column($monthlyData, 'income')); ?>;
        const expenseMonth = <?php echo json_encode(array_column($monthlyData, 'expense')); ?>;

        // Income Pie Chart
        if (incomeValues.length > 0) {
            new Chart(document.getElementById('incomeChart'), {
                type: 'doughnut',
                data: {
                    labels: incomeLabels,
                    datasets: [{
                        data: incomeValues,
                        backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b']
                    }]
                },
                options: {
                    plugins: {
                        legend: { 
                            position: 'bottom',
                            labels: {
                                color: '#fff',
                                font: {
                                    family: 'Poppins',
                                    size: 12
                                },
                                padding: 20
                            }
                        }
                    },
                    layout: {
                        padding: 10
                    }
                }
            });
        } else {
            document.getElementById('incomeChart').outerHTML = '<p class="no-data-message"><?php echo htmlspecialchars($t['no_income_data']); ?></p>';
        }

        // Expense Pie Chart
        if (expenseValues.length > 0) {
            new Chart(document.getElementById('expenseChart'), {
                type: 'doughnut',
                data: {
                    labels: expenseLabels,
                    datasets: [{
                        data: expenseValues,
                        backgroundColor: ['#ff6384', '#36a2eb', '#ffcd56', '#4bc0c0', '#9966ff']
                    }]
                },
                options: {
                    plugins: {
                        legend: { 
                            position: 'bottom',
                            labels: {
                                color: '#fff',
                                font: {
                                    family: 'Poppins',
                                    size: 12
                                },
                                padding: 20
                            }
                        }
                    },
                    layout: {
                        padding: 10
                    }
                }
            });
        } else {
            document.getElementById('expenseChart').outerHTML = '<p class="no-data-message"><?php echo htmlspecialchars($t['no_expense_data']); ?></p>';
        }

        // Monthly Bar Chart
        if (months.length > 0) {
            new Chart(document.getElementById('monthlyChart'), {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: [
                        {
                            label: '<?php echo htmlspecialchars($t['income_by_source']); ?>',
                            data: incomeMonth,
                            backgroundColor: 'rgba(67, 233, 123, 0.6)',
                            borderColor: 'var(--success)',
                            borderWidth: 1
                        },
                        {
                            label: '<?php echo htmlspecialchars($t['expenses_by_category']); ?>',
                            data: expenseMonth,
                            backgroundColor: 'rgba(230, 57, 70, 0.6)',
                            borderColor: 'var(--danger)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            },
                            ticks: {
                                color: '#fff',
                                font: {
                                    family: 'Poppins'
                                }
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            },
                            ticks: {
                                color: '#fff',
                                font: {
                                    family: 'Poppins'
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            labels: {
                                color: '#fff',
                                font: {
                                    family: 'Poppins',
                                    size: 12
                                }
                            }
                        }
                    }
                }
            });
        } else {
            document.getElementById('monthlyChart').outerHTML = '<p class="no-data-message"><?php echo htmlspecialchars($t['no_monthly_data']); ?></p>';
        }
    </script>
</body>
</html>