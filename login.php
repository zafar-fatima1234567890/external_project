<?php
session_start();
include 'db.php'; // database connection

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please fill all fields.';
    } else {
        $stmt = $conn->prepare("SELECT id, name, password FROM user WHERE email = ?");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $full_name, $hashedPassword);
            $stmt->fetch();

            if (password_verify($password, $hashedPassword)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $full_name;
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "No account found with this email.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title data-i18n="page_title">Finance ERP - Login</title>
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
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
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

    .login-container {
      max-width: 1000px;
      width: 100%;
      display: flex;
      flex-direction: row;
      overflow: hidden;
      animation: slideInDown 0.8s ease-out;
    }

    .login-left {
      flex: 1;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      padding: 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: #fff;
    }

    .login-right {
      flex: 1;
      padding: 40px;
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-left: 1px solid var(--glass-border);
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .logo {
      margin-bottom: 30px;
      text-align: center;
    }

    .logo h1 {
      font-weight: 700;
      font-size: 2rem;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .logo i {
      background: linear-gradient(45deg, var(--accent), var(--success));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-right: 10px;
      font-size: 2.2rem;
      animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }

    .form-title {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 600;
      font-size: 1.8rem;
      color: #fff;
      text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .form-group {
      margin-bottom: 20px;
      position: relative;
    }

    .form-control {
      padding: 12px 15px 12px 45px;
      border-radius: 12px;
      border: 1px solid var(--glass-border);
      background: var(--glass-bg);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      color: #fff;
      font-size: 16px;
      transition: var(--transition);
      height: 50px;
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

    .input-icon {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--accent);
      font-size: 18px;
    }

    .btn-login {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      border: none;
      color: #fff;
      padding: 12px 20px;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 500;
      width: 100%;
      height: 50px;
      transition: var(--transition);
      position: relative;
      overflow: hidden;
    }

    .btn-login::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: var(--transition);
    }

    .btn-login:hover::before {
      left: 100%;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 71, 171, 0.4);
    }

    .register-link {
      text-align: center;
      margin-top: 20px;
      color: rgba(255, 255, 255, 0.9);
    }

    .register-link a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 500;
    }

    .register-link a:hover {
      text-decoration: underline;
    }

    .features-list {
      list-style: none;
      padding: 0;
      margin-top: 30px;
    }

    .features-list li {
      margin-bottom: 15px;
      display: flex;
      align-items: center;
      font-size: 16px;
    }

    .features-list i {
      background: rgba(255, 255, 255, 0.2);
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 10px;
    }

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

    .alert-danger {
      background: linear-gradient(135deg, var(--danger), rgba(230, 57, 70, 0.2));
    }

    .language-select {
      position: fixed;
      top: 20px;
      right: 20px;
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
      z-index: 1000;
    }

    .language-select:hover,
    .language-select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 8px rgba(0, 71, 171, 0.3);
      background: rgba(255, 255, 255, 0.15);
      outline: none;
    }

    @media (max-width: 992px) {
      .login-container {
        flex-direction: column;
      }
      .login-left, .login-right {
        padding: 30px;
      }
    }

    @media (max-width: 576px) {
      .login-left, .login-right {
        padding: 20px;
      }
      .form-title {
        font-size: 1.5rem;
      }
      .language-select {
        top: 10px;
        right: 10px;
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
  <select class="language-select" onchange="changeLanguage(this.value)">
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

  <div class="login-container glass">
    <div class="login-left">
      <h2 data-i18n="welcome_title">Welcome Back</h2>
      <p data-i18n="welcome_subtitle">Sign in to access your financial dashboard</p>
      <ul class="features-list">
        <li><i class="fas fa-chart-pie"></i> <span data-i18n="feature1">Track income and expenses</span></li>
        <li><i class="fas fa-wallet"></i> <span data-i18n="feature2">Manage budgets effectively</span></li>
        <li><i class="fas fa-bell"></i> <span data-i18n="feature3">Set financial reminders</span></li>
        <li><i class="fas fa-file-alt"></i> <span data-i18n="feature4">Generate detailed reports</span></li>
        <li><i class="fas fa-lock"></i> <span data-i18n="feature5">Secure data encryption</span></li>
      </ul>
      <div class="mt-4">
        <p data-i18n="no_account">Don't have an account?</p>
        <a href="register.php" class="btn btn-outline-primary" data-i18n="sign_up">Sign Up</a>
      </div>
    </div>
    
    <div class="login-right">
      <div class="logo">
        <h1><i class="fas fa-chart-line"></i> <span data-i18n="navbar_brand">Finance ERP</span></h1>
      </div>
      <h3 class="form-title" data-i18n="form_title">Sign In to Your Account</h3>

      <?php if ($error): ?>
        <div class="alert alert-danger" data-i18n="[html]error_message"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <i class="fas fa-envelope input-icon"></i>
          <input type="email" name="email" class="form-control" placeholder="Email Address" data-i18n="[placeholder]email" required>
        </div>
        <div class="form-group">
          <i class="fas fa-lock input-icon"></i>
          <input type="password" name="password" class="form-control" placeholder="Password" data-i18n="[placeholder]password" required>
        </div>
        <button type="submit" class="btn btn-login" data-i18n="sign_in">Sign In</button>
        <div class="register-link">
          <span data-i18n="no_account">Don't have an account?</span> <a href="register.php" data-i18n="sign_up">Create Account</a>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Initialize i18next
    i18next.init({
      lng: 'en', // Default language
      resources: {
        en: {
          translation: {
            page_title: "Finance ERP - Login",
            navbar_brand: "Finance ERP",
            welcome_title: "Welcome Back",
            welcome_subtitle: "Sign in to access your financial dashboard",
            feature1: "Track income and expenses",
            feature2: "Manage budgets effectively",
            feature3: "Set financial reminders",
            feature4: "Generate detailed reports",
            feature5: "Secure data encryption",
            no_account: "Don't have an account?",
            sign_up: "Sign Up",
            form_title: "Sign In to Your Account",
            email: "Email Address",
            password: "Password",
            sign_in: "Sign In",
            error_message: "{{error}}",
            error_empty_fields: "Please fill all fields.",
            error_incorrect_password: "Incorrect password.",
            error_no_account: "No account found with this email."
          }
        },
        es: {
          translation: {
            page_title: "ERP Financiero - Inicio de Sesión",
            navbar_brand: "ERP Financiero",
            welcome_title: "Bienvenido de Vuelta",
            welcome_subtitle: "Inicia sesión para acceder a tu panel financiero",
            feature1: "Seguimiento de ingresos y gastos",
            feature2: "Gestiona presupuestos de manera efectiva",
            feature3: "Establece recordatorios financieros",
            feature4: "Genera informes detallados",
            feature5: "Cifrado de datos seguro",
            no_account: "¿No tienes una cuenta?",
            sign_up: "Registrarse",
            form_title: "Inicia Sesión en Tu Cuenta",
            email: "Dirección de Correo Electrónico",
            password: "Contraseña",
            sign_in: "Iniciar Sesión",
            error_message: "{{error}}",
            error_empty_fields: "Por favor, completa todos los campos.",
            error_incorrect_password: "Contraseña incorrecta.",
            error_no_account: "No se encontró ninguna cuenta con este correo electrónico."
          }
        },
        fr: {
          translation: {
            page_title: "ERP Financier - Connexion",
            navbar_brand: "ERP Financier",
            welcome_title: "Bon Retour",
            welcome_subtitle: "Connectez-vous pour accéder à votre tableau de bord financier",
            feature1: "Suivi des revenus et dépenses",
            feature2: "Gérez les budgets efficacement",
            feature3: "Définir des rappels financiers",
            feature4: "Générer des rapports détaillés",
            feature5: "Cryptage sécurisé des données",
            no_account: "Vous n'avez pas de compte ?",
            sign_up: "S'inscrire",
            form_title: "Connectez-vous à Votre Compte",
            email: "Adresse E-mail",
            password: "Mot de Passe",
            sign_in: "Se Connecter",
            error_message: "{{error}}",
            error_empty_fields: "Veuillez remplir tous les champs.",
            error_incorrect_password: "Mot de passe incorrect.",
            error_no_account: "Aucun compte trouvé avec cet e-mail."
          }
        },
        de: {
          translation: {
            page_title: "Finanz-ERP - Anmeldung",
            navbar_brand: "Finanz-ERP",
            welcome_title: "Willkommen Zurück",
            welcome_subtitle: "Melden Sie sich an, um auf Ihr Finanz-Dashboard zuzugreifen",
            feature1: "Verfolge Einnahmen und Ausgaben",
            feature2: "Verwalte Budgets effektiv",
            feature3: "Setze finanzielle Erinnerungen",
            feature4: "Erstelle detaillierte Berichte",
            feature5: "Sichere Datenverschlüsselung",
            no_account: "Haben Sie noch kein Konto?",
            sign_up: "Registrieren",
            form_title: "Melden Sie sich bei Ihrem Konto an",
            email: "E-Mail-Adresse",
            password: "Passwort",
            sign_in: "Anmelden",
            error_message: "{{error}}",
            error_empty_fields: "Bitte füllen Sie alle Felder aus.",
            error_incorrect_password: "Falsches Passwort.",
            error_no_account: "Kein Konto mit dieser E-Mail gefunden."
          }
        },
        it: {
          translation: {
            page_title: "ERP Finanziario - Accesso",
            navbar_brand: "ERP Finanziario",
            welcome_title: "Bentornato",
            welcome_subtitle: "Accedi per accedere alla tua dashboard finanziaria",
            feature1: "Traccia entrate e uscite",
            feature2: "Gestisci i budget in modo efficace",
            feature3: "Imposta promemoria finanziari",
            feature4: "Genera rapporti dettagliati",
            feature5: "Crittografia dei dati sicura",
            no_account: "Non hai un account?",
            sign_up: "Registrati",
            form_title: "Accedi al Tuo Account",
            email: "Indirizzo Email",
            password: "Password",
            sign_in: "Accedi",
            error_message: "{{error}}",
            error_empty_fields: "Per favore, compila tutti i campi.",
            error_incorrect_password: "Password errata.",
            error_no_account: "Nessun account trovato con questa email."
          }
        },
        pt: {
          translation: {
            page_title: "ERP Financeiro - Login",
            navbar_brand: "ERP Financeiro",
            welcome_title: "Bem-vindo de Volta",
            welcome_subtitle: "Faça login para acessar seu painel financeiro",
            feature1: "Acompanhe receitas e despesas",
            feature2: "Gerencie orçamentos de forma eficaz",
            feature3: "Defina lembretes financeiros",
            feature4: "Gere relatórios detalhados",
            feature5: "Criptografia de dados segura",
            no_account: "Não tem uma conta?",
            sign_up: "Inscrever-se",
            form_title: "Faça Login na Sua Conta",
            email: "Endereço de Email",
            password: "Senha",
            sign_in: "Entrar",
            error_message: "{{error}}",
            error_empty_fields: "Por favor, preencha todos os campos.",
            error_incorrect_password: "Senha incorreta.",
            error_no_account: "Nenhuma conta encontrada com este email."
          }
        },
        ru: {
          translation: {
            page_title: "Финансовый ERP - Вход",
            navbar_brand: "Финансовый ERP",
            welcome_title: "С Возвращением",
            welcome_subtitle: "Войдите, чтобы получить доступ к вашей финансовой панели",
            feature1: "Отслеживайте доходы и расходы",
            feature2: "Эффективно управляйте бюджетами",
            feature3: "Устанавливайте финансовые напоминания",
            feature4: "Создавайте подробные отчеты",
            feature5: "Безопасное шифрование данных",
            no_account: "У вас нет аккаунта?",
            sign_up: "Зарегистрироваться",
            form_title: "Войдите в Ваш Аккаунт",
            email: "Адрес Электронной Почты",
            password: "Пароль",
            sign_in: "Войти",
            error_message: "{{error}}",
            error_empty_fields: "Пожалуйста, заполните все поля.",
            error_incorrect_password: "Неверный пароль.",
            error_no_account: "Аккаунт с этим адресом электронной почты не найден."
          }
        },
        zh: {
          translation: {
            page_title: "财务ERP - 登录",
            navbar_brand: "财务ERP",
            welcome_title: "欢迎回来",
            welcome_subtitle: "登录以访问您的财务仪表板",
            feature1: "跟踪收入和支出",
            feature2: "有效管理预算",
            feature3: "设置财务提醒",
            feature4: "生成详细报告",
            feature5: "安全数据加密",
            no_account: "还没有账户？",
            sign_up: "注册",
            form_title: "登录您的账户",
            email: "电子邮件地址",
            password: "密码",
            sign_in: "登录",
            error_message: "{{error}}",
            error_empty_fields: "请填写所有字段。",
            error_incorrect_password: "密码错误。",
            error_no_account: "未找到与此电子邮件关联的账户。"
          }
        },
        ja: {
          translation: {
            page_title: "ファイナンスERP - ログイン",
            navbar_brand: "ファイナンスERP",
            welcome_title: "おかえりなさい",
            welcome_subtitle: "ログインして財務ダッシュボードにアクセス",
            feature1: "収入と支出を追跡",
            feature2: "予算を効果的に管理",
            feature3: "財務リマインダーを設定",
            feature4: "詳細なレポートを生成",
            feature5: "安全なデータ暗号化",
            no_account: "アカウントをお持ちではありませんか？",
            sign_up: "サインアップ",
            form_title: "アカウントにログイン",
            email: "メールアドレス",
            password: "パスワード",
            sign_in: "サインイン",
            error_message: "{{error}}",
            error_empty_fields: "すべてのフィールドに入力してください。",
            error_incorrect_password: "パスワードが正しくありません。",
            error_no_account: "このメールアドレスに関連するアカウントが見つかりません。"
          }
        },
        ko: {
          translation: {
            page_title: "재무 ERP - 로그인",
            navbar_brand: "재무 ERP",
            welcome_title: "다시 오신 것을 환영합니다",
            welcome_subtitle: "로그인하여 재무 대시보드에 접근하세요",
            feature1: "수입 및 지출 추적",
            feature2: "예산을 효과적으로 관리",
            feature3: "재무 알림 설정",
            feature4: "상세 보고서 생성",
            feature5: "안전한 데이터 암호화",
            no_account: "계정이 없으신가요?",
            sign_up: "가입하기",
            form_title: "계정에 로그인",
            email: "이메일 주소",
            password: "비밀번호",
            sign_in: "로그인",
            error_message: "{{error}}",
            error_empty_fields: "모든 필드를 작성해 주세요.",
            error_incorrect_password: "비밀번호가 올바르지 않습니다.",
            error_no_account: "이 이메일과 관련된 계정을 찾을 수 없습니다."
          }
        },
        ar: {
          translation: {
            page_title: "ERP المالي - تسجيل الدخول",
            navbar_brand: "ERP المالي",
            welcome_title: "مرحبًا بعودتك",
            welcome_subtitle: "سجل الدخول للوصول إلى لوحة التحكم المالية الخاصة بك",
            feature1: "تتبع الدخل والمصروفات",
            feature2: "إدارة الميزانيات بفعالية",
            feature3: "تحديد تذكيرات مالية",
            feature4: "إنشاء تقارير مفصلة",
            feature5: "تشفير البيانات بأمان",
            no_account: "ليس لديك حساب؟",
            sign_up: "إنشاء حساب",
            form_title: "سجل الدخول إلى حسابك",
            email: "عنوان البريد الإلكتروني",
            password: "كلمة المرور",
            sign_in: "تسجيل الدخول",
            error_message: "{{error}}",
            error_empty_fields: "يرجى ملء جميع الحقول.",
            error_incorrect_password: "كلمة المرور غير صحيحة.",
            error_no_account: "لم يتم العثور على حساب مع هذا البريد الإلكتروني."
          }
        },
        hi: {
          translation: {
            page_title: "वित्तीय ERP - लॉगिन",
            navbar_brand: "वित्तीय ERP",
            welcome_title: "वापस स्वागत है",
            welcome_subtitle: "अपने वित्तीय डैशबोर्ड तक पहुंचने के लिए लॉगिन करें",
            feature1: "आय और व्यय को ट्रैक करें",
            feature2: "बजट को प्रभावी ढंग से प्रबंधित करें",
            feature3: "वित्तीय रिमाइंडर सेट करें",
            feature4: "विस्तृत रिपोर्ट जनरेट करें",
            feature5: "सुरक्षित डेटा एन्क्रिप्शन",
            no_account: "क्या आपके पास खाता नहीं है?",
            sign_up: "साइन अप करें",
            form_title: "अपने खाते में लॉगिन करें",
            email: "ईमेल पता",
            password: "पासवर्ड",
            sign_in: "साइन इन करें",
            error_message: "{{error}}",
            error_empty_fields: "कृपया सभी फ़ील्ड भरें।",
            error_incorrect_password: "गलत पासवर्ड।",
            error_no_account: "इस ईमेल के साथ कोई खाता नहीं मिला।"
          }
        },
        bn: {
          translation: {
            page_title: "ফিনান্স ERP - লগইন",
            navbar_brand: "ফিনান্স ERP",
            welcome_title: "ফিরে আসার জন্য স্বাগতম",
            welcome_subtitle: "আপনার ফিনান্সিয়াল ড্যাশবোর্ডে প্রবেশ করতে লগইন করুন",
            feature1: "আয় এবং ব্যয় ট্র্যাক করুন",
            feature2: "বাজেট কার্যকরভাবে পরিচালনা করুন",
            feature3: "আর্থিক অনুস্মারক সেট করুন",
            feature4: "বিস্তারিত রিপোর্ট তৈরি করুন",
            feature5: "নিরাপদ ডেটা এনক্রিপশন",
            no_account: "আপনার কি অ্যাকাউন্ট নেই?",
            sign_up: "নিবন্ধন করুন",
            form_title: "আপনার অ্যাকাউন্টে লগইন করুন",
            email: "ইমেল ঠিকানা",
            phone: "ফোন নম্বর",
            password: "পাসওয়ার্ড",
            sign_in: "সাইন ইন",
            error_message: "{{error}}",
            error_empty_fields: "অনুগ্রহ করে সব ক্ষেত্র পূরণ করুন।",
            error_incorrect_password: "ভুল পাসওয়ার্ড।",
            error_no_account: "এই ইমেলের সাথে কোনো অ্যাকাউন্ট পাওয়া যায়নি।"
          }
        },
        tr: {
          translation: {
            page_title: "Finans ERP - Giriş",
            navbar_brand: "Finans ERP",
            welcome_title: "Tekrar Hoş Geldiniz",
            welcome_subtitle: "Finansal kontrol panelinize erişmek için giriş yapın",
            feature1: "Gelir ve giderleri takip edin",
            feature2: "Bütçeleri etkin bir şekilde yönetin",
            feature3: "Finansal hatırlatıcılar ayarlayın",
            feature4: "Ayrıntılı raporlar oluşturun",
            feature5: "Güvenli veri şifreleme",
            no_account: "Hesabınız yok mu?",
            sign_up: "Kaydol",
            form_title: "Hesabınıza Giriş Yapın",
            email: "E-posta Adresi",
            password: "Şifre",
            sign_in: "Giriş Yap",
            error_message: "{{error}}",
            error_empty_fields: "Lütfen tüm alanları doldurun.",
            error_incorrect_password: "Yanlış şifre.",
            error_no_account: "Bu e-posta ile hesap bulunamadı."
          }
        },
        nl: {
          translation: {
            page_title: "Financieel ERP - Inloggen",
            navbar_brand: "Financieel ERP",
            welcome_title: "Welkom Terug",
            welcome_subtitle: "Log in om toegang te krijgen tot uw financiële dashboard",
            feature1: "Volg inkomsten en uitgaven",
            feature2: "Beheer budgetten effectief",
            feature3: "Stel financiële herinneringen in",
            feature4: "Genereer gedetailleerde rapporten",
            feature5: "Veilige gegevensversleuteling",
            no_account: "Heb je nog geen account?",
            sign_up: "Aanmelden",
            form_title: "Log in op Uw Account",
            email: "E-mailadres",
            password: "Wachtwoord",
            sign_in: "Inloggen",
            error_message: "{{error}}",
            error_empty_fields: "Vul alle velden in.",
            error_incorrect_password: "Onjuist wachtwoord.",
            error_no_account: "Geen account gevonden met dit e-mailadres."
          }
        },
        sv: {
          translation: {
            page_title: "Finansiell ERP - Inloggning",
            navbar_brand: "Finansiell ERP",
            welcome_title: "Välkommen Tillbaka",
            welcome_subtitle: "Logga in för att få tillgång till ditt finansiella dashboard",
            feature1: "Spåra inkomster och utgifter",
            feature2: "Hantera budgetar effektivt",
            feature3: "Ställ in finansiella påminnelser",
            feature4: "Generera detaljerade rapporter",
            feature5: "Säker datakryptering",
            no_account: "Har du inget konto?",
            sign_up: "Registrera dig",
            form_title: "Logga in på Ditt Konto",
            email: "E-postadress",
            password: "Lösenord",
            sign_in: "Logga in",
            error_message: "{{error}}",
            error_empty_fields: "Vänligen fyll i alla fält.",
            error_incorrect_password: "Felaktigt lösenord.",
            error_no_account: "Inget konto hittades med denna e-post."
          }
        },
        pl: {
          translation: {
            page_title: "ERP Finansowy - Logowanie",
            navbar_brand: "ERP Finansowy",
            welcome_title: "Witaj Ponownie",
            welcome_subtitle: "Zaloguj się, aby uzyskać dostęp do swojego panelu finansowego",
            feature1: "Śledź dochody i wydatki",
            feature2: "Efektywnie zarządzaj budżetami",
            feature3: "Ustaw przypomnienia finansowe",
            feature4: "Generuj szczegółowe raporty",
            feature5: "Bezpieczne szyfrowanie danych",
            no_account: "Nie masz konta?",
            sign_up: "Zarejestruj się",
            form_title: "Zaloguj się do Swojego Konta",
            email: "Adres E-mail",
            password: "Hasło",
            sign_in: "Zaloguj się",
            error_message: "{{error}}",
            error_empty_fields: "Proszę wypełnić wszystkie pola.",
            error_incorrect_password: "Nieprawidłowe hasło.",
            error_no_account: "Nie znaleziono konta z tym adresem e-mail."
          }
        },
        vi: {
          translation: {
            page_title: "ERP Tài chính - Đăng nhập",
            navbar_brand: "ERP Tài chính",
            welcome_title: "Chào Mừng Trở Lại",
            welcome_subtitle: "Đăng nhập để truy cập bảng điều khiển tài chính của bạn",
            feature1: "Theo dõi thu nhập và chi tiêu",
            feature2: "Quản lý ngân sách hiệu quả",
            feature3: "Đặt lời nhắc tài chính",
            feature4: "Tạo báo cáo chi tiết",
            feature5: "Mã hóa dữ liệu an toàn",
            no_account: "Chưa có tài khoản?",
            sign_up: "Đăng ký",
            form_title: "Đăng nhập vào Tài khoản của Bạn",
            email: "Địa chỉ Email",
            password: "Mật Khẩu",
            sign_in: "Đăng nhập",
            error_message: "{{error}}",
            error_empty_fields: "Vui lòng điền tất cả các trường.",
            error_incorrect_password: "Mật khẩu không đúng.",
            error_no_account: "Không tìm thấy tài khoản với email này."
          }
        },
        th: {
          translation: {
            page_title: "ERP การเงิน - เข้าสู่ระบบ",
            navbar_brand: "ERP การเงิน",
            welcome_title: "ยินดีต้อนรับกลับ",
            welcome_subtitle: "ลงชื่อเข้าใช้เพื่อเข้าถึงแดชบอร์ดการเงินของคุณ",
            feature1: "ติดตามรายได้และค่าใช้จ่าย",
            feature2: "จัดการงบประมาณอย่างมีประสิทธิภาพ",
            feature3: "ตั้งการแจ้งเตือนทางการเงิน",
            feature4: "สร้างรายงานโดยละเอียด",
            feature5: "การเข้ารหัสข้อมูลที่ปลอดภัย",
            no_account: "ยังไม่มีบัญชี?",
            sign_up: "สมัครสมาชิก",
            form_title: "ลงชื่อเข้าใช้บัญชีของคุณ",
            email: "ที่อยู่อีเมล",
            password: "รหัสผ่าน",
            sign_in: "ลงชื่อเข้าใช้",
            error_message: "{{error}}",
            error_empty_fields: "กรุณากรอกข้อมูลในช่องทั้งหมด",
            error_incorrect_password: "รหัสผ่านไม่ถูกต้อง",
            error_no_account: "ไม่พบ	bัญชีที่มีอีเมลนี้"
          }
        },
        fa: {
          translation: {
            page_title: "ERP مالی - ورود",
            navbar_brand: "ERP مالی",
            welcome_title: "خوش آمدید",
            welcome_subtitle: "وارد شوید تا به داشبورد مالی خود دسترسی پیدا کنید",
            feature1: "پیگیری درآمدها و هزینه‌ها",
            feature2: "مدیریت بودجه به طور مؤثر",
            feature3: "تنظیم یادآورهای مالی",
            feature4: "تولید گزارش‌های دقیق",
            feature5: "رمزنگاری امن داده‌ها",
            no_account: "حساب کاربری ندارید؟",
            sign_up: "ثبت نام",
            form_title: "وارد حساب کاربری خود شوید",
            email: "آدرس ایمیل",
            password: "رمز عبور",
            sign_in: "ورود",
            error_message: "{{error}}",
            error_empty_fields: "لطفاً تمام فیلدها را پر کنید.",
            error_incorrect_password: "رمز عبور نادرست است.",
            error_no_account: "هیچ حساب کاربری با این ایمیل یافت نشد."
          }
        }
      }
    }, function(err, t) {
      if (err) return console.error(err);
      updateContent();
    });

    function changeLanguage(lang) {
      i18next.changeLanguage(lang, function(err, t) {
        if (err) return console.error(err);
        updateContent();
      });
    }

    function updateContent() {
      document.querySelectorAll('[data-i18n]').forEach(element => {
        const key = element.getAttribute('data-i18n');
        if (key.startsWith('[placeholder]')) {
          const actualKey = key.replace('[placeholder]', '');
          element.placeholder = i18next.t(actualKey);
        } else if (key.startsWith('[html]')) {
          const actualKey = key.replace('[html]', '');
          const error = '<?php echo addslashes($error); ?>';
          if (actualKey === 'error_message' && error) {
            const errorKey = getErrorKey(error);
            element.innerHTML = i18next.t(errorKey);
          } else {
            element.innerHTML = i18next.t(actualKey);
          }
        } else {
          element.textContent = i18next.t(key);
        }
      });
    }

    function getErrorKey(error) {
      if (error === 'Please fill all fields.') return 'error_empty_fields';
      if (error === 'Incorrect password.') return 'error_incorrect_password';
      if (error === 'No account found with this email.') return 'error_no_account';
      return 'error_message';
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>