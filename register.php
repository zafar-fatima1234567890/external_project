

<?php
include 'db.php'; 

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['fullName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    if ($fullName === '' || $email === '' || $password === '' || $confirmPassword === '') {
        $error = 'Please fill all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM user WHERE email = ? LIMIT 1");
        if (!$stmt) {
            die("Prepare failed (SELECT): " . $conn->error);
        }
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Email already registered.';
            $stmt->close();
        } else {
            $stmt->close();
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $ins = $conn->prepare("INSERT INTO user (name, email, phone, password) VALUES (?, ?, ?, ?)");
            if (!$ins) {
                die("Prepare failed (INSERT): " . $conn->error);
            }
            $ins->bind_param('ssss', $fullName, $email, $phone, $password_hash);

            if ($ins->execute()) {
                $ins->close();
                header("Location: login.php?registered=1");
                exit;
            } else {
                $error = "Insert failed: " . $ins->error;
                $ins->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title data-i18n="page_title">Finance ERP - Register</title>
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

    .register-container {
      max-width: 1000px;
      width: 100%;
      display: flex;
      flex-direction: row;
      overflow: hidden;
      animation: slideInDown 0.8s ease-out;
    }

    .register-left {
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

    .register-right {
      flex: 1.2;
      padding: 40px;
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-left: 1px solid var(--glass-border);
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

    .btn-register {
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

    .btn-register::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: var(--transition);
    }

    .btn-register:hover::before {
      left: 100%;
    }

    .btn-register:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 71, 171, 0.4);
    }

    .login-link {
      text-align: center;
      margin-top: 20px;
      color: rgba(255, 255, 255, 0.9);
    }

    .login-link a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 500;
    }

    .login-link a:hover {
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

    .form-check-label a {
      color: var(--accent);
      text-decoration: none;
    }

    .form-check-label a:hover {
      text-decoration: underline;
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



    .language-select:hover,
    .language-select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 8px rgba(0, 71, 171, 0.3);
      background: rgba(255, 255, 255, 0.15);
      outline: none;
    }
    .language-selector option {
            background: var(--primary-dark);
            color: #fff;
            padding: 10px;
            font-size: 0.95rem;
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

    @media (max-width: 992px) {
      .register-container {
        flex-direction: column;
      }
      .register-left, .register-right {
        padding: 30px;
      }
    }

    @media (max-width: 576px) {
      .register-left, .register-right {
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

  <div class="register-container glass">
    <div class="register-left">
      <h2 data-i18n="join_title">Join Finance ERP</h2>
      <p data-i18n="join_subtitle">Manage your finances with our powerful tools</p>
      <ul class="features-list">
        <li><i class="fas fa-chart-pie"></i> <span data-i18n="feature1">Track income and expenses</span></li>
        <li><i class="fas fa-wallet"></i> <span data-i18n="feature2">Manage budgets effectively</span></li>
        <li><i class="fas fa-bell"></i> <span data-i18n="feature3">Set financial reminders</span></li>
        <li><i class="fas fa-file-alt"></i> <span data-i18n="feature4">Generate detailed reports</span></li>
        <li><i class="fas fa-lock"></i> <span data-i18n="feature5">Secure data encryption</span></li>
      </ul>
      <div class="mt-4">
        <p data-i18n="already_account">Already have an account?</p>
        <a href="login.php" class="btn btn-outline-primary" data-i18n="sign_in">Sign In</a>
      </div>
    </div>
    
    <div class="register-right">
      <div class="logo">
        <h1><i class="fas fa-chart-line"></i> <span data-i18n="navbar_brand">Finance ERP</span></h1>
      </div>
      <h3 class="form-title" data-i18n="form_title">Create Your Account</h3>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger" data-i18n="[html]error_message"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="post">
        <div class="form-group">
          <i class="fas fa-user input-icon"></i>
          <input type="text" class="form-control" name="fullName" placeholder="Full Name" data-i18n="[placeholder]full_name" required>
        </div>
        
        <div class="form-group">
          <i class="fas fa-envelope input-icon"></i>
          <input type="email" class="form-control" name="email" placeholder="Email Address" data-i18n="[placeholder]email" required>
        </div>
        
        <div class="form-group">
          <i class="fas fa-phone input-icon"></i>
          <input type="tel" class="form-control" name="phone" placeholder="Phone Number" data-i18n="[placeholder]phone">
        </div>
        
        <div class="form-group">
          <i class="fas fa-lock input-icon"></i>
          <input type="password" class="form-control" name="password" placeholder="Password" data-i18n="[placeholder]password" required>
        </div>
        
        <div class="form-group">
          <i class="fas fa-lock input-icon"></i>
          <input type="password" class="form-control" name="confirmPassword" placeholder="Confirm Password" data-i18n="[placeholder]confirm_password" required>
        </div>
        
        <div class="form-group form-check">
          <input type="checkbox" class="form-check-input" id="terms" required>
          <label class="form-check-label" for="terms" data-i18n="[html]terms_label">I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a></label>
        </div>
        
        <button type="submit" class="btn btn-register" data-i18n="create_account">Create Account</button>
        
        <div class="login-link">
          <span data-i18n="already_account">Already have an account?</span> <a href="login.php" data-i18n="sign_in">Sign In</a>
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
            page_title: "Finance ERP - Register",
            navbar_brand: "Finance ERP",
            join_title: "Join Finance ERP",
            join_subtitle: "Manage your finances with our powerful tools",
            feature1: "Track income and expenses",
            feature2: "Manage budgets effectively",
            feature3: "Set financial reminders",
            feature4: "Generate detailed reports",
            feature5: "Secure data encryption",
            already_account: "Already have an account?",
            sign_in: "Sign In",
            form_title: "Create Your Account",
            full_name: "Full Name",
            email: "Email Address",
            phone: "Phone Number",
            password: "Password",
            confirm_password: "Confirm Password",
            terms_label: "I agree to the <a href='#'>Terms & Conditions</a> and <a href='#'>Privacy Policy</a>",
            create_account: "Create Account",
            error_message: "{{error}}",
            error_required_fields: "Please fill all required fields.",
            error_invalid_email: "Invalid email format.",
            error_password_mismatch: "Passwords do not match.",
            error_email_exists: "Email already registered.",
            error_insert_failed: "Insert failed: Database error."
          }
        },
        es: {
          translation: {
            page_title: "ERP Financiero - Registro",
            navbar_brand: "ERP Financiero",
            join_title: "Únete a ERP Financiero",
            join_subtitle: "Administra tus finanzas con nuestras poderosas herramientas",
            feature1: "Seguimiento de ingresos y gastos",
            feature2: "Gestiona presupuestos de manera efectiva",
            feature3: "Establece recordatorios financieros",
            feature4: "Genera informes detallados",
            feature5: "Cifrado de datos seguro",
            already_account: "¿Ya tienes una cuenta?",
            sign_in: "Iniciar Sesión",
            form_title: "Crea Tu Cuenta",
            full_name: "Nombre Completo",
            email: "Dirección de Correo Electrónico",
            phone: "Número de Teléfono",
            password: "Contraseña",
            confirm_password: "Confirmar Contraseña",
            terms_label: "Acepto los <a href='#'>Términos y Condiciones</a> y la <a href='#'>Política de Privacidad</a>",
            create_account: "Crear Cuenta",
            error_message: "{{error}}",
            error_required_fields: "Por favor, completa todos los campos requeridos.",
            error_invalid_email: "Formato de correo electrónico inválido.",
            error_password_mismatch: "Las contraseñas no coinciden.",
            error_email_exists: "El correo electrónico ya está registrado.",
            error_insert_failed: "Fallo en la inserción: Error de base de datos."
          }
        },
        fr: {
          translation: {
            page_title: "ERP Financier - Inscription",
            navbar_brand: "ERP Financier",
            join_title: "Rejoignez ERP Financier",
            join_subtitle: "Gérez vos finances avec nos outils puissants",
            feature1: "Suivi des revenus et dépenses",
            feature2: "Gérez les budgets efficacement",
            feature3: "Définir des rappels financiers",
            feature4: "Générer des rapports détaillés",
            feature5: "Cryptage sécurisé des données",
            already_account: "Vous avez déjà un compte ?",
            sign_in: "Se connecter",
            form_title: "Créez Votre Compte",
            full_name: "Nom Complet",
            email: "Adresse E-mail",
            phone: "Numéro de Téléphone",
            password: "Mot de Passe",
            confirm_password: "Confirmer le Mot de Passe",
            terms_label: "J'accepte les <a href='#'>Conditions Générales</a> et la <a href='#'>Politique de Confidentialité</a>",
            create_account: "Créer un Compte",
            error_message: "{{error}}",
            error_required_fields: "Veuillez remplir tous les champs requis.",
            error_invalid_email: "Format d'email invalide.",
            error_password_mismatch: "Les mots de passe ne correspondent pas.",
            error_email_exists: "L'email est déjà enregistré.",
            error_insert_failed: "Échec de l'insertion : Erreur de base de données."
          }
        },
        de: {
          translation: {
            page_title: "Finanz-ERP - Registrierung",
            navbar_brand: "Finanz-ERP",
            join_title: "Tritt Finanz-ERP bei",
            join_subtitle: "Verwalte deine Finanzen mit unseren leistungsstarken Tools",
            feature1: "Verfolge Einnahmen und Ausgaben",
            feature2: "Verwalte Budgets effektiv",
            feature3: "Setze finanzielle Erinnerungen",
            feature4: "Erstelle detaillierte Berichte",
            feature5: "Sichere Datenverschlüsselung",
            already_account: "Hast du schon ein Konto?",
            sign_in: "Anmelden",
            form_title: "Erstelle Dein Konto",
            full_name: "Vollständiger Name",
            email: "E-Mail-Adresse",
            phone: "Telefonnummer",
            password: "Passwort",
            confirm_password: "Passwort bestätigen",
            terms_label: "Ich stimme den <a href='#'>Allgemeinen Geschäftsbedingungen</a> und der <a href='#'>Datenschutzrichtlinie</a> zu",
            create_account: "Konto erstellen",
            error_message: "{{error}}",
            error_required_fields: "Bitte fülle alle erforderlichen Felder aus.",
            error_invalid_email: "Ungültiges E-Mail-Format.",
            error_password_mismatch: "Die Passwörter stimmen nicht überein.",
            error_email_exists: "E-Mail bereits registriert.",
            error_insert_failed: "Einfügen fehlgeschlagen: Datenbankfehler."
          }
        },
        it: {
          translation: {
            page_title: "ERP Finanziario - Registrazione",
            navbar_brand: "ERP Finanziario",
            join_title: "Unisciti a ERP Finanziario",
            join_subtitle: "Gestisci le tue finanze con i nostri potenti strumenti",
            feature1: "Traccia entrate e uscite",
            feature2: "Gestisci i budget in modo efficace",
            feature3: "Imposta promemoria finanziari",
            feature4: "Genera rapporti dettagliati",
            feature5: "Crittografia dei dati sicura",
            already_account: "Hai già un account?",
            sign_in: "Accedi",
            form_title: "Crea Il Tuo Account",
            full_name: "Nome Completo",
            email: "Indirizzo Email",
            phone: "Numero di Telefono",
            password: "Password",
            confirm_password: "Conferma Password",
            terms_label: "Accetto i <a href='#'>Termini e Condizioni</a> e la <a href='#'>Politica sulla Privacy</a>",
            create_account: "Crea Account",
            error_message: "{{error}}",
            error_required_fields: "Per favore, compila tutti i campi richiesti.",
            error_invalid_email: "Formato email non valido.",
            error_password_mismatch: "Le password non corrispondono.",
            error_email_exists: "Email già registrata.",
            error_insert_failed: "Inserimento fallito: Errore del database."
          }
        },
        pt: {
          translation: {
            page_title: "ERP Financeiro - Registro",
            navbar_brand: "ERP Financeiro",
            join_title: "Junte-se ao ERP Financeiro",
            join_subtitle: "Gerencie suas finanças com nossas ferramentas poderosas",
            feature1: "Acompanhe receitas e despesas",
            feature2: "Gerencie orçamentos de forma eficaz",
            feature3: "Defina lembretes financeiros",
            feature4: "Gere relatórios detalhados",
            feature5: "Criptografia de dados segura",
            already_account: "Já tem uma conta?",
            sign_in: "Entrar",
            form_title: "Crie Sua Conta",
            full_name: "Nome Completo",
            email: "Endereço de Email",
            phone: "Número de Telefone",
            password: "Senha",
            confirm_password: "Confirmar Senha",
            terms_label: "Concordo com os <a href='#'>Termos e Condições</a> e a <a href='#'>Política de Privacidade</a>",
            create_account: "Criar Conta",
            error_message: "{{error}}",
            error_required_fields: "Por favor, preencha todos os campos obrigatórios.",
            error_invalid_email: "Formato de email inválido.",
            error_password_mismatch: "As senhas não correspondem.",
            error_email_exists: "Email já registrado.",
            error_insert_failed: "Falha na inserção: Erro no banco de dados."
          }
        },
        ru: {
          translation: {
            page_title: "Финансовый ERP - Регистрация",
            navbar_brand: "Финансовый ERP",
            join_title: "Присоединяйтесь к Финансовому ERP",
            join_subtitle: "Управляйте своими финансами с помощью наших мощных инструментов",
            feature1: "Отслеживайте доходы и расходы",
            feature2: "Эффективно управляйте бюджетами",
            feature3: "Устанавливайте финансовые напоминания",
            feature4: "Создавайте подробные отчеты",
            feature5: "Безопасное шифрование данных",
            already_account: "Уже есть аккаунт?",
            sign_in: "Войти",
            form_title: "Создайте Ваш Аккаунт",
            full_name: "Полное Имя",
            email: "Адрес Электронной Почты",
            phone: "Номер Телефона",
            password: "Пароль",
            confirm_password: "Подтвердите Пароль",
            terms_label: "Я согласен с <a href='#'>Условиями использования</a> и <a href='#'>Политикой конфиденциальности</a>",
            create_account: "Создать Аккаунт",
            error_message: "{{error}}",
            error_required_fields: "Пожалуйста, заполните все обязательные поля.",
            error_invalid_email: "Неверный формат электронной почты.",
            error_password_mismatch: "Пароли не совпадают.",
            error_email_exists: "Электронная почта уже зарегистрирована.",
            error_insert_failed: "Ошибка вставки: Ошибка базы данных."
          }
        },
        zh: {
          translation: {
            page_title: "财务ERP - 注册",
            navbar_brand: "财务ERP",
            join_title: "加入财务ERP",
            join_subtitle: "使用我们的强大工具管理您的财务",
            feature1: "跟踪收入和支出",
            feature2: "有效管理预算",
            feature3: "设置财务提醒",
            feature4: "生成详细报告",
            feature5: "安全数据加密",
            already_account: "已有账户？",
            sign_in: "登录",
            form_title: "创建您的账户",
            full_name: "全名",
            email: "电子邮件地址",
            phone: "电话号码",
            password: "密码",
            confirm_password: "确认密码",
            terms_label: "我同意<a href='#'>条款和条件</a>及<a href='#'>隐私政策</a>",
            create_account: "创建账户",
            error_message: "{{error}}",
            error_required_fields: "请填写所有必填字段。",
            error_invalid_email: "电子邮件格式无效。",
            error_password_mismatch: "密码不匹配。",
            error_email_exists: "电子邮件已被注册。",
            error_insert_failed: "插入失败：数据库错误。"
          }
        },
        ja: {
          translation: {
            page_title: "ファイナンスERP - 登録",
            navbar_brand: "ファイナンスERP",
            join_title: "ファイナンスERPに参加",
            join_subtitle: "強力なツールで財務を管理",
            feature1: "収入と支出を追跡",
            feature2: "予算を効果的に管理",
            feature3: "財務リマインダーを設定",
            feature4: "詳細なレポートを生成",
            feature5: "安全なデータ暗号化",
            already_account: "すでにアカウントをお持ちですか？",
            sign_in: "サインイン",
            form_title: "アカウントを作成",
            full_name: "フルネーム",
            email: "メールアドレス",
            phone: "電話番号",
            password: "パスワード",
            confirm_password: "パスワードの確認",
            terms_label: "<a href='#'>利用規約</a>および<a href='#'>プライバシーポリシー</a>に同意します",
            create_account: "アカウントを作成",
            error_message: "{{error}}",
            error_required_fields: "すべての必須フィールドに入力してください。",
            error_invalid_email: "無効なメール形式です。",
            error_password_mismatch: "パスワードが一致しません。",
            error_email_exists: "メールアドレスはすでに登録されています。",
            error_insert_failed: "挿入に失敗しました：データベースエラー。"
          }
        },
        ko: {
          translation: {
            page_title: "재무 ERP - 등록",
            navbar_brand: "재무 ERP",
            join_title: "재무 ERP에 가입하세요",
            join_subtitle: "강력한 도구로 재무를 관리하세요",
            feature1: "수입 및 지출 추적",
            feature2: "예산을 효과적으로 관리",
            feature3: "재무 알림 설정",
            feature4: "상세 보고서 생성",
            feature5: "안전한 데이터 암호화",
            already_account: "이미 계정이 있으신가요?",
            sign_in: "로그인",
            form_title: "계정 만들기",
            full_name: "전체 이름",
            email: "이메일 주소",
            phone: "전화번호",
            password: "비밀번호",
            confirm_password: "비밀번호 확인",
            terms_label: "<a href='#'>이용 약관</a> 및 <a href='#'>개인정보 처리방침</a>에 동의합니다",
            create_account: "계정 만들기",
            error_message: "{{error}}",
            error_required_fields: "모든 필수 필드를 작성해 주세요.",
            error_invalid_email: "잘못된 이메일 형식입니다.",
            error_password_mismatch: "비밀번호가 일치하지 않습니다.",
            error_email_exists: "이메일이 이미 등록되어 있습니다.",
            error_insert_failed: "삽입 실패: 데이터베이스 오류."
          }
        },
        ar: {
          translation: {
            page_title: "ERP المالي - التسجيل",
            navbar_brand: "ERP المالي",
            join_title: "انضم إلى ERP المالي",
            join_subtitle: "إدارة شؤونك المالية باستخدام أدواتنا القوية",
            feature1: "تتبع الدخل والمصروفات",
            feature2: "إدارة الميزانيات بفعالية",
            feature3: "تحديد تذكيرات مالية",
            feature4: "إنشاء تقارير مفصلة",
            feature5: "تشفير البيانات بأمان",
            already_account: "هل لديك حساب بالفعل؟",
            sign_in: "تسجيل الدخول",
            form_title: "إنشاء حسابك",
            full_name: "الاسم الكامل",
            email: "عنوان البريد الإلكتروني",
            phone: "رقم الهاتف",
            password: "كلمة المرور",
            confirm_password: "تأكيد كلمة المرور",
            terms_label: "أوافق على <a href='#'>الشروط والأحكام</a> و<a href='#'>سياسة الخصوصية</a>",
            create_account: "إنشاء الحساب",
            error_message: "{{error}}",
            error_required_fields: "يرجى ملء جميع الحقول المطلوبة.",
            error_invalid_email: "تنسيق البريد الإلكتروني غير صالح.",
            error_password_mismatch: "كلمات المرور غير متطابقة.",
            error_email_exists: "البريد الإلكتروني مسجل بالفعل.",
            error_insert_failed: "فشل الإدراج: خطأ في قاعدة البيانات."
          }
        },
        hi: {
          translation: {
            page_title: "वित्तीय ERP - पंजीकरण",
            navbar_brand: "वित्तीय ERP",
            join_title: "वित्तीय ERP में शामिल हों",
            join_subtitle: "हमारे शक्तिशाली उपकरणों के साथ अपने वित्त का प्रबंधन करें",
            feature1: "आय और व्यय को ट्रैक करें",
            feature2: "बजट को प्रभावी ढंग से प्रबंधित करें",
            feature3: "वित्तीय रिमाइंडर सेट करें",
            feature4: "विस्तृत रिपोर्ट जनरेट करें",
            feature5: "सुरक्षित डेटा एन्क्रिप्शन",
            already_account: "क्या आपके पास पहले से खाता है?",
            sign_in: "साइन इन करें",
            form_title: "अपना खाता बनाएं",
            full_name: "पूरा नाम",
            email: "ईमेल पता",
            phone: "फ़ोन नंबर",
            password: "पासवर्ड",
            confirm_password: "पासवर्ड की पुष्टि करें",
            terms_label: "मैं <a href='#'>नियम और शर्तों</a> और <a href='#'>गोपनीयता नीति</a> से सहमत हूँ",
            create_account: "खाता बनाएं",
            error_message: "{{error}}",
            error_required_fields: "कृपया सभी आवश्यक फ़ील्ड भरें।",
            error_invalid_email: "अमान्य ईमेल प्रारूप।",
            error_password_mismatch: "पासवर्ड मेल नहीं खाते।",
            error_email_exists: "ईमेल पहले से पंजीकृत है।",
            error_insert_failed: "सम्मिलन विफल: डेटाबेस त्रुटि।"
          }
        },
        bn: {
          translation: {
            page_title: "ফিনান্স ERP - নিবন্ধন",
            navbar_brand: "ফিনান্স ERP",
            join_title: "ফিনান্স ERP-এ যোগ দিন",
            join_subtitle: "আমাদের শক্তিশালী টুল দিয়ে আপনার অর্থ পরিচালনা করুন",
            feature1: "আয় এবং ব্যয় ট্র্যাক করুন",
            feature2: "বাজেট কার্যকরভাবে পরিচালনা করুন",
            feature3: "আর্থিক অনুস্মারক সেট করুন",
            feature4: "বিস্তারিত রিপোর্ট তৈরি করুন",
            feature5: "নিরাপদ ডেটা এনক্রিপশন",
            already_account: "ইতিমধ্যে একটি অ্যাকাউন্ট আছে?",
            sign_in: "সাইন ইন করুন",
            form_title: "আপনার অ্যাকাউন্ট তৈরি করুন",
            full_name: "পূর্ণ নাম",
            email: "ইমেল ঠিকানা",
            phone: "ফোন নম্বর",
            password: "পাসওয়ার্ড",
            confirm_password: "পাসওয়ার্ড নিশ্চিত করুন",
            terms_label: "আমি <a href='#'>শর্তাবলী</a> এবং <a href='#'>গোপনীয়তা নীতি</a> এর সাথে একমত",
            create_account: "অ্যাকাউন্ট তৈরি করুন",
            error_message: "{{error}}",
            error_required_fields: "অনুগ্রহ করে সব প্রয়োজনীয় ক্ষেত্র পূরণ করুন।",
            error_invalid_email: "অবৈধ ইমেল ফরম্যাট।",
            error_password_mismatch: "পাসওয়ার্ড মেলেনি।",
            error_email_exists: "ইমেল ইতিমধ্যে নিবন্ধিত।",
            error_insert_failed: "সন্নিবেশ ব্যর্থ: ডাটাবেস ত্রুটি।"
          }
        },
        tr: {
          translation: {
            page_title: "Finans ERP - Kayıt",
            navbar_brand: "Finans ERP",
            join_title: "Finans ERP'ye Katıl",
            join_subtitle: "Güçlü araçlarımızla finansınızı yönetin",
            feature1: "Gelir ve giderleri takip edin",
            feature2: "Bütçeleri etkin bir şekilde yönetin",
            feature3: "Finansal hatırlatıcılar ayarlayın",
            feature4: "Ayrıntılı raporlar oluşturun",
            feature5: "Güvenli veri şifreleme",
            already_account: "Zaten bir hesabınız var mı?",
            sign_in: "Giriş Yap",
            form_title: "Hesabınızı Oluşturun",
            full_name: "Tam Ad",
            email: "E-posta Adresi",
            phone: "Telefon Numarası",
            password: "Şifre",
            confirm_password: "Şifreyi Onayla",
            terms_label: "<a href='#'>Kullanım Şartları</a> ve <a href='#'>Gizlilik Politikası</a>'nı kabul ediyorum",
            create_account: "Hesap Oluştur",
            error_message: "{{error}}",
            error_required_fields: "Lütfen tüm gerekli alanları doldurun.",
            error_invalid_email: "Geçersiz e-posta formatı.",
            error_password_mismatch: "Şifreler eşleşmiyor.",
            error_email_exists: "E-posta zaten kayıtlı.",
            error_insert_failed: "Ekleme başarısız: Veritabanı hatası."
          }
        },
        nl: {
          translation: {
            page_title: "Financieel ERP - Registratie",
            navbar_brand: "Financieel ERP",
            join_title: "Sluit je aan bij Financieel ERP",
            join_subtitle: "Beheer je financiën met onze krachtige tools",
            feature1: "Volg inkomsten en uitgaven",
            feature2: "Beheer budgetten effectief",
            feature3: "Stel financiële herinneringen in",
            feature4: "Genereer gedetailleerde rapporten",
            feature5: "Veilige gegevensversleuteling",
            already_account: "Heb je al een account?",
            sign_in: "Inloggen",
            form_title: "Maak Je Account Aan",
            full_name: "Volledige Naam",
            email: "E-mailadres",
            phone: "Telefoonnummer",
            password: "Wachtwoord",
            confirm_password: "Bevestig Wachtwoord",
            terms_label: "Ik ga akkoord met de <a href='#'>Algemene Voorwaarden</a> en het <a href='#'>Privacybeleid</a>",
            create_account: "Account Aanmaken",
            error_message: "{{error}}",
            error_required_fields: "Vul alle verplichte velden in.",
            error_invalid_email: "Ongeldig e-mailformaat.",
            error_password_mismatch: "Wachtwoorden komen niet overeen.",
            error_email_exists: "E-mail is al geregistreerd.",
            error_insert_failed: "Invoegen mislukt: Databasefout."
          }
        },
        sv: {
          translation: {
            page_title: "Finansiell ERP - Registrering",
            navbar_brand: "Finansiell ERP",
            join_title: "Gå med i Finansiell ERP",
            join_subtitle: "Hantera dina finanser med våra kraftfulla verktyg",
            feature1: "Spåra inkomster och utgifter",
            feature2: "Hantera budgetar effektivt",
            feature3: "Ställ in finansiella påminnelser",
            feature4: "Generera detaljerade rapporter",
            feature5: "Säker datakryptering",
            already_account: "Har du redan ett konto?",
            sign_in: "Logga in",
            form_title: "Skapa Ditt Konto",
            full_name: "Fullständigt Namn",
            email: "E-postadress",
            phone: "Telefonnummer",
            password: "Lösenord",
            confirm_password: "Bekräfta Lösenord",
            terms_label: "Jag godkänner <a href='#'>Villkoren</a> och <a href='#'>Integritetspolicyn</a>",
            create_account: "Skapa Konto",
            error_message: "{{error}}",
            error_required_fields: "Vänligen fyll i alla obligatoriska fält.",
            error_invalid_email: "Ogiltigt e-postformat.",
            error_password_mismatch: "Lösenorden matchar inte.",
            error_email_exists: "E-post redan registrerad.",
            error_insert_failed: "Infogning misslyckades: Databasfel."
          }
        },
        pl: {
          translation: {
            page_title: "ERP Finansowy - Rejestracja",
            navbar_brand: "ERP Finansowy",
            join_title: "Dołącz do ERP Finansowego",
            join_subtitle: "Zarządzaj swoimi finansami za pomocą naszych potężnych narzędzi",
            feature1: "Śledź dochody i wydatki",
            feature2: "Efektywnie zarządzaj budżetami",
            feature3: "Ustaw przypomnienia finansowe",
            feature4: "Generuj szczegółowe raporty",
            feature5: "Bezpieczne szyfrowanie danych",
            already_account: "Masz już konto?",
            sign_in: "Zaloguj się",
            form_title: "Utwórz Swoje Konto",
            full_name: "Pełne Imię i Nazwisko",
            email: "Adres E-mail",
            phone: "Numer Telefonu",
            password: "Hasło",
            confirm_password: "Potwierdź Hasło",
            terms_label: "Zgadzam się z <a href='#'>Warunkami Użytkowania</a> oraz <a href='#'>Polityką Prywatności</a>",
            create_account: "Utwórz Konto",
            error_message: "{{error}}",
            error_required_fields: "Proszę wypełnić wszystkie wymagane pola.",
            error_invalid_email: "Nieprawidłowy format e-maila.",
            error_password_mismatch: "Hasła nie są zgodne.",
            error_email_exists: "E-mail już zarejestrowany.",
            error_insert_failed: "Wstawienie nie powiodło się: Błąd bazy danych."
          }
        },
        vi: {
          translation: {
            page_title: "ERP Tài chính - Đăng ký",
            navbar_brand: "ERP Tài chính",
            join_title: "Tham gia ERP Tài chính",
            join_subtitle: "Quản lý tài chính của bạn với các công cụ mạnh mẽ của chúng tôi",
            feature1: "Theo dõi thu nhập và chi tiêu",
            feature2: "Quản lý ngân sách hiệu quả",
            feature3: "Đặt lời nhắc tài chính",
            feature4: "Tạo báo cáo chi tiết",
            feature5: "Mã hóa dữ liệu an toàn",
            already_account: "Đã có tài khoản?",
            sign_in: "Đăng nhập",
            form_title: "Tạo Tài Khoản Của Bạn",
            full_name: "Họ và Tên",
            email: "Địa chỉ Email",
            phone: "Số Điện Thoại",
            password: "Mật Khẩu",
            confirm_password: "Xác Nhận Mật Khẩu",
            terms_label: "Tôi đồng ý với <a href='#'>Điều khoản Sử dụng</a> và <a href='#'>Chính sách Bảo mật</a>",
            create_account: "Tạo Tài Khoản",
            error_message: "{{error}}",
            error_required_fields: "Vui lòng điền tất cả các trường bắt buộc.",
            error_invalid_email: "Định dạng email không hợp lệ.",
            error_password_mismatch: "Mật khẩu không khớp.",
            error_email_exists: "Email đã được đăng ký.",
            error_insert_failed: "Chèn thất bại: Lỗi cơ sở dữ liệu."
          }
        },
        th: {
          translation: {
            page_title: "ERP การเงิน - ลงทะเบียน",
            navbar_brand: "ERP การเงิน",
            join_title: "เข้าร่วม ERP การเงิน",
            join_subtitle: "จัดการการเงินของคุณด้วยเครื่องมืออันทรงพลังของเรา",
            feature1: "ติดตามรายได้และค่าใช้จ่าย",
            feature2: "จัดการงบประมาณอย่างมีประสิทธิภาพ",
            feature3: "ตั้งการแจ้งเตือนทางการเงิน",
            feature4: "สร้างรายงานโดยละเอียด",
            feature5: "การเข้ารหัสข้อมูลที่ปลอดภัย",
            already_account: "มีบัญชีอยู่แล้ว?",
            sign_in: "ลงชื่อเข้าใช้",
            form_title: "สร้างบัญชีของคุณ",
            full_name: "ชื่อเต็ม",
            email: "ที่อยู่อีเมล",
            phone: "หมายเลขโทรศัพท์",
            password: "รหัสผ่าน",
            confirm_password: "ยืนยันรหัสผ่าน",
            terms_label: "ฉันยอมรับ <a href='#'>ข้อกำหนดและเงื่อนไข</a> และ <a href='#'>นโยบายความเป็นส่วนตัว</a>",
            create_account: "สร้างบัญชี",
            error_message: "{{error}}",
            error_required_fields: "กรุณากรอกข้อมูลในช่องที่จำเป็นทั้งหมด",
            error_invalid_email: "รูปแบบอีเมลไม่ถูกต้อง",
            error_password_mismatch: "รหัสผ่านไม่ตรงกัน",
            error_email_exists: "อีเมลนี้ลงทะเบียนแล้ว",
            error_insert_failed: "การแทรกข้อมูลล้มเหลว: ข้อผิดพลาดของฐานข้อมูล"
          }
        },
        fa: {
          translation: {
            page_title: "ERP مالی - ثبت نام",
            navbar_brand: "ERP مالی",
            join_title: "به ERP مالی بپیوندید",
            join_subtitle: "امور مالی خود را با ابزارهای قدرتمند ما مدیریت کنید",
            feature1: "پیگیری درآمدها و هزینه‌ها",
            feature2: "مدیریت بودجه به طور مؤثر",
            feature3: "تنظیم یادآورهای مالی",
            feature4: "تولید گزارش‌های دقیق",
            feature5: "رمزنگاری امن داده‌ها",
            already_account: "قبلاً حساب کاربری دارید؟",
            sign_in: "ورود",
            form_title: "حساب کاربری خود را ایجاد کنید",
            full_name: "نام کامل",
            email: "آدرس ایمیل",
            phone: "شماره تلفن",
            password: "رمز عبور",
            confirm_password: "تأیید رمز عبور",
            terms_label: "من با <a href='#'>شرایط و ضوابط</a> و <a href='#'>سیاست حفظ حریم خصوصی</a> موافقم",
            create_account: "ایجاد حساب",
            error_message: "{{error}}",
            error_required_fields: "لطفاً تمام فیلدهای مورد نیاز را پر کنید.",
            error_invalid_email: "فرمت ایمیل نامعتبر است.",
            error_password_mismatch: "رمزهای عبور مطابقت ندارند.",
            error_email_exists: "ایمیل قبلاً ثبت شده است.",
            error_insert_failed: "درج ناموفق بود: خطای پایگاه داده."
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
      if (error === 'Please fill all required fields.') return 'error_required_fields';
      if (error === 'Invalid email format.') return 'error_invalid_email';
      if (error === 'Passwords do not match.') return 'error_password_mismatch';
      if (error === 'Email already registered.') return 'error_email_exists';
      if (error.startsWith('Insert failed')) return 'error_insert_failed';
      return 'error_message';
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
