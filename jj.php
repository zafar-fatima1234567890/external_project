<?php
// Detect current active page
$current_page = basename($_SERVER['PHP_SELF']);

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $income = floatval($_POST['income']); // user income
    $needs = $income * 0.50;
    $wants = $income * 0.30;
    $savings = $income * 0.20;
}

// Get selected language from GET parameter or default to English
$selectedLang = isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ur', 'es', 'fr', 'de', 'zh-CN', 'ja', 'ar', 'ru', 'pt', 'hi', 'bn', 'pa', 'id', 'tr', 'ko', 'it', 'nl', 'sv', 'pl']) ? $_GET['lang'] : 'en';

// Translation array for 20 languages
$translations = [
    'en' => [
        'finance_erp' => 'Finance ERP',
        'profile' => 'Profile',
        'logout' => 'Logout',
        'navigation_menu' => 'Navigation Menu',
        'dashboard' => 'Dashboard',
        'income_shopping_plan' => 'Income + Shopping Plan',
        'add_income' => 'Add Income',
        'budget' => 'Budget',
        'reports' => 'Reports',
        'page_title' => 'Financial Planning Questions',
        'monthly_income' => 'Monthly Income',
        'next' => 'Next',
        'previous' => 'Previous',
        'submit' => 'Submit',
        'yes' => 'Yes',
        'no' => 'No',
        'budget_recommendation' => 'Your Budget Recommendation',
        'needs' => 'Needs',
        'wants' => 'Wants',
        'savings' => 'Savings',
        'close' => 'Close',
        'questions' => [
            'Do you spend money on Food?',
            'Do you pay House Rent?',
            'Do you spend on Transport?',
            'Do you pay for Education?',
            'Do you spend on Healthcare?',
            'Do you pay Utility Bills?',
            'Do you buy Groceries?',
            'Do you have Loan Payments?',
            'Do you buy Clothing?',
            'Do you spend on Entertainment?',
            'Do you recharge Mobile Balance?',
            'Do you spend on Children Activities?',
            'Do you save Monthly?',
            'Do you invest Money?',
            'Do you keep Emergency Fund?',
            'Do you buy Luxuries?',
            'Do you travel for Fun?',
            'Do you spend on Gadgets?',
            'Do you eat outside often?',
            'Do you spend on Friends/Family Gifts?'
        ]
    ],
    'ur' => [
        'finance_erp' => 'فنانس ای آر پی',
        'profile' => 'پروفائل',
        'logout' => 'لاگ آؤٹ',
        'navigation_menu' => 'نیویگیشن مینو',
        'dashboard' => 'ڈیش بورڈ',
        'income_shopping_plan' => 'آمدنی + خریداری کا منصوبہ',
        'add_income' => 'آمدنی شامل کریں',
        'budget' => 'بجٹ',
        'reports' => 'رپورٹس',
        'page_title' => 'مالی منصوبہ بندی کے سوالات',
        'monthly_income' => 'ماہانہ آمدنی',
        'next' => 'اگلا',
        'previous' => 'پچھلا',
        'submit' => 'جمع کروائیں',
        'yes' => 'جی ہاں',
        'no' => 'نہیں',
        'budget_recommendation' => 'آپ کا بجٹ تجویز',
        'needs' => 'ضروریات',
        'wants' => 'خواہشات',
        'savings' => 'بچت',
        'close' => 'بند کریں',
        'questions' => [
            'کیا آپ کھانے پر پیسہ خرچ کرتے ہیں؟',
            'کیا آپ گھر کا کرایہ ادا کرتے ہیں؟',
            'کیا آپ ٹرانسپورٹ پر خرچ کرتے ہیں؟',
            'کیا آپ تعلیم پر خرچ کرتے ہیں؟',
            'کیا آپ صحت پر خرچ کرتے ہیں؟',
            'کیا آپ یوٹیلیٹی بل ادا کرتے ہیں؟',
            'کیا آپ روزمرہ کی اشیاء خریدتے ہیں؟',
            'کیا آپ قرض کی ادائیگی کرتے ہیں؟',
            'کیا آپ کپڑوں پر خرچ کرتے ہیں؟',
            'کیا آپ تفریح پر خرچ کرتے ہیں؟',
            'کیا آپ موبائل بیلنس پر خرچ کرتے ہیں؟',
            'کیا آپ بچوں کی سرگرمیوں پر خرچ کرتے ہیں؟',
            'کیا آپ ماہانہ بچت کرتے ہیں؟',
            'کیا آپ سرمایہ کاری کرتے ہیں؟',
            'کیا آپ ہنگامی فنڈ رکھتے ہیں؟',
            'کیا آپ پرتعیش چیزیں خریدتے ہیں؟',
            'کیا آپ تفریح کے لئے سفر کرتے ہیں؟',
            'کیا آپ گیجٹس پر خرچ کرتے ہیں؟',
            'کیا آپ اکثر باہر کھانا کھاتے ہیں؟',
            'کیا آپ دوستوں یا رشتہ داروں کے تحائف پر خرچ کرتے ہیں؟'
        ]
    ],
    'es' => [
      'page_title' => 'Preguntas de planificación financiera',
      'monthly_income' => 'Ingresos mensuales',
      'next' => 'Siguiente',
      'previous' => 'Anterior',
      'submit' => 'Enviar',
      'yes' => 'Sí',
      'no' => 'No',
      'budget_recommendation' => 'Tu recomendación de presupuesto',
      'needs' => 'Necesidades',
      'wants' => 'Deseos',
      'savings' => 'Ahorros',
      'close' => 'Cerrar',
      'questions' => [
          '¿Gastas dinero en comida?',
          '¿Pagas alquiler de vivienda?',
          '¿Gastas en transporte?',
          '¿Pagas por educación?',
          '¿Gastas en atención médica?',
          '¿Pagas facturas de servicios públicos?',
          '¿Compras comestibles?',
          '¿Tienes pagos de préstamos?',
          '¿Compras ropa?',
          '¿Gastas en entretenimiento?',
          '¿Recargas saldo de móvil?',
          '¿Gastas en actividades infantiles?',
          '¿Ahorras mensualmente?',
          '¿Inviertes dinero?',
          '¿Mantienes un fondo de emergencia?',
          '¿Compras artículos de lujo?',
          '¿Viajas por diversión?',
          '¿Gastas en dispositivos electrónicos?',
          '¿Comes fuera a menudo?',
          '¿Gastas en regalos para amigos/familia?'
      ]
  ],
  'fr' => [
      'page_title' => 'Questions de planification financière',
      'monthly_income' => 'Revenu mensuel',
      'next' => 'Suivant',
      'previous' => 'Précédent',
      'submit' => 'Soumettre',
      'yes' => 'Oui',
      'no' => 'Non',
      'budget_recommendation' => 'Votre recommandation de budget',
      'needs' => 'Besoins',
      'wants' => 'Désirs',
      'savings' => 'Épargne',
      'close' => 'Fermer',
      'questions' => [
          'Dépensez-vous de l\'argent pour la nourriture ?',
          'Payez-vous un loyer pour le logement ?',
          'Dépensez-vous pour le transport ?',
          'Payez-vous pour l\'éducation ?',
          'Dépensez-vous pour les soins de santé ?',
          'Payez-vous des factures de services publics ?',
          'Achetez-vous des produits d\'épicerie ?',
          'Avez-vous des remboursements de prêt ?',
          'Achetez-vous des vêtements ?',
          'Dépensez-vous pour le divertissement ?',
          'Rechargez-vous le solde de votre mobile ?',
          'Dépensez-vous pour des activités pour enfants ?',
          'Épargnez-vous mensuellement ?',
          'Investissez-vous de l\'argent ?',
          'Maintenez-vous un fonds d\'urgence ?',
          'Achetez-vous des articles de luxe ?',
          'Voyagez-vous pour le plaisir ?',
          'Dépensez-vous pour des gadgets ?',
          'Mangez-vous souvent à l\'extérieur ?',
          'Dépensez-vous pour des cadeaux pour amis/famille ?'
      ]
  ],
  'de' => [
      'page_title' => 'Fragen zur Finanzplanung',
      'monthly_income' => 'Monatliches Einkommen',
      'next' => 'Weiter',
      'previous' => 'Zurück',
      'submit' => 'Absenden',
      'yes' => 'Ja',
      'no' => 'Nein',
      'budget_recommendation' => 'Ihre Budgetempfehlung',
      'needs' => 'Bedürfnisse',
      'wants' => 'Wünsche',
      'savings' => 'Ersparnisse',
      'close' => 'Schließen',
      'questions' => [
          'Geben Sie Geld für Essen aus?',
          'Zahlen Sie Miete für die Wohnung?',
          'Geben Sie Geld für Transport aus?',
          'Zahlen Sie für Bildung?',
          'Geben Sie Geld für Gesundheitsversorgung aus?',
          'Zahlen Sie Versorgungsrechnungen?',
          'Kaufen Sie Lebensmittel?',
          'Haben Sie Kreditrückzahlungen?',
          'Kaufen Sie Kleidung?',
          'Geben Sie Geld für Unterhaltung aus?',
          'Laden Sie Ihr Mobiltelefon auf?',
          'Geben Sie Geld für Kinderaktivitäten aus?',
          'Sparen Sie monatlich?',
          'Investieren Sie Geld?',
          'Halten Sie einen Notfallfonds bereit?',
          'Kaufen Sie Luxusartikel?',
          'Reisen Sie zum Vergnügen?',
          'Geben Sie Geld für Gadgets aus?',
          'Essen Sie oft auswärts?',
          'Geben Sie Geld für Geschenke für Freunde/Familie aus?'
      ]
  ],
  'zh-CN' => [
      'page_title' => '财务规划问题',
      'monthly_income' => '月收入',
      'next' => '下一步',
      'previous' => '上一步',
      'submit' => '提交',
      'yes' => '是',
      'no' => '否',
      'budget_recommendation' => '您的预算推荐',
      'needs' => '需求',
      'wants' => '想要',
      'savings' => '储蓄',
      'close' => '关闭',
      'questions' => [
          '您会在食物上花钱吗？',
          '您支付房租吗？',
          '您在交通上花钱吗？',
          '您为教育付费吗？',
          '您在医疗保健上花钱吗？',
          '您支付水电费吗？',
          '您购买杂货吗？',
          '您有贷款还款吗？',
          '您购买衣服吗？',
          '您在娱乐上花钱吗？',
          '您为手机充值吗？',
          '您在儿童活动上花钱吗？',
          '您每月储蓄吗？',
          '您投资金钱吗？',
          '您保留紧急基金吗？',
          '您购买奢侈品吗？',
          '您为了娱乐而旅行吗？',
          '您在电子产品上花钱吗？',
          '您经常外出就餐吗？',
          '您在朋友/家人礼物上花钱吗？'
      ]
  ],
  'ja' => [
      'page_title' => '財務計画の質問',
      'monthly_income' => '月収',
      'next' => '次へ',
      'previous' => '前へ',
      'submit' => '送信',
      'yes' => 'はい',
      'no' => 'いいえ',
      'budget_recommendation' => 'あなたの予算推奨',
      'needs' => '必要',
      'wants' => '欲しいもの',
      'savings' => '貯蓄',
      'close' => '閉じる',
      'questions' => [
          '食品にお金を使いますか？',
          '家賃を払いますか？',
          '交通費にお金を使いますか？',
          '教育費を払いますか？',
          '医療費にお金を使いますか？',
          '公共料金を払いますか？',
          '食料品を買いますか？',
          'ローンの返済がありますか？',
          '服を買いますか？',
          '娯楽にお金を使いますか？',
          '携帯電話のチャージをしますか？',
          '子供の活動にお金を使いますか？',
          '毎月貯蓄しますか？',
          'お金を投資しますか？',
          '緊急資金を保持しますか？',
          '高級品を買いますか？',
          '楽しみのために旅行しますか？',
          'ガジェットにお金を使いますか？',
          '頻繁に外食しますか？',
          '友達や家族へのプレゼントにお金を使いますか？'
      ]
  ],
  'ar' => [
      'finance_erp' => 'نظام تخطيط الموارد المالية',
      'profile' => 'الملف الشخصي',
      'logout' => 'تسجيل الخروج',
      'navigation_menu' => 'قائمة التنقل',
      'dashboard' => 'لوحة التحكم',
      'income_shopping_plan' => 'الدخل + خطة التسوق',
      'add_income' => 'إضافة دخل',
      'budget' => 'الميزانية',
      'reports' => 'التقارير',
      'page_title' => 'أسئلة التخطيط المالي',
      'monthly_income' => 'الدخل الشهري',
      'next' => 'التالي',
      'previous' => 'السابق',
      'submit' => 'إرسال',
      'yes' => 'نعم',
      'no' => 'لا',
      'budget_recommendation' => 'توصية ميزانيتك',
      'needs' => 'الاحتياجات',
      'wants' => 'الرغبات',
      'savings' => 'المدخرات',
      'close' => 'إغلاق',
      'questions' => [
          'هل تنفق المال على الطعام؟',
          'هل تدفع إيجار المنزل؟',
          'هل تنفق على النقل؟',
          'هل تدفع مقابل التعليم؟',
          'هل تنفق على الرعاية الصحية؟',
          'هل تدفع فواتير المرافق؟',
          'هل تشتري البقالة؟',
          'هل لديك مدفوعات قروض؟',
          'هل تشتري الملابس؟',
          'هل تنفق على الترفيه؟',
          'هل تقوم بشحن رصيد الهاتف؟',
          'هل تنفق على أنشطة الأطفال؟',
          'هل توفر شهريًا؟',
          'هل تستثمر المال؟',
          'هل تحتفظ بصندوق طوارئ؟',
          'هل تشتري الرفاهيات؟',
          'هل تسافر من أجل المتعة؟',
          'هل تنفق على الأجهزة الإلكترونية؟',
          'هل تأكل في الخارج كثيرًا؟',
          'هل تنفق على هدايا الأصدقاء/العائلة؟'
      ]
  ],
  'ru' => [
      'page_title' => 'Вопросы финансового планирования',
      'monthly_income' => 'Ежемесячный доход',
      'next' => 'Далее',
      'previous' => 'Назад',
      'submit' => 'Отправить',
      'yes' => 'Да',
      'no' => 'Нет',
      'budget_recommendation' => 'Ваша рекомендация по бюджету',
      'needs' => 'Потребности',
      'wants' => 'Желания',
      'savings' => 'Сбережения',
      'close' => 'Закрыть',
      'questions' => [
          'Тратите ли вы деньги на еду?',
          'Платите ли вы за аренду жилья?',
          'Тратите ли вы на транспорт?',
          'Платите ли вы за образование?',
          'Тратите ли вы на здравоохранение?',
          'Платите ли вы за коммунальные услуги?',
          'Покупаете ли вы продукты?',
          'Есть ли у вас платежи по кредитам?',
          'Покупаете ли вы одежду?',
          'Тратите ли вы на развлечения?',
          'Пополняете ли вы баланс мобильного телефона?',
          'Тратите ли вы на детские мероприятия?',
          'Сберегаете ли вы ежемесячно?',
          'Инвестируете ли вы деньги?',
          'Держите ли вы фонд на случай чрезвычайных ситуаций?',
          'Покупаете ли вы предметы роскоши?',
          'Путешествуете ли вы ради удовольствия?',
          'Тратите ли вы на гаджеты?',
          'Часто ли вы едите вне дома?',
          'Тратите ли вы на подарки друзьям/семье?'
      ]
  ],
  'pt' => [
      'page_title' => 'Perguntas de Planejamento Financeiro',
      'monthly_income' => 'Renda Mensal',
      'next' => 'Próximo',
      'previous' => 'Anterior',
      'submit' => 'Enviar',
      'yes' => 'Sim',
      'no' => 'Não',
      'budget_recommendation' => 'Sua Recomendação de Orçamento',
      'needs' => 'Necessidades',
      'wants' => 'Desejos',
      'savings' => 'Poupança',
      'close' => 'Fechar',
      'questions' => [
          'Você gasta dinheiro com comida?',
          'Você paga aluguel de casa?',
          'Você gasta com transporte?',
          'Você paga por educação?',
          'Você gasta com saúde?',
          'Você paga contas de serviços públicos?',
          'Você compra mantimentos?',
          'Você tem pagamentos de empréstimos?',
          'Você compra roupas?',
          'Você gasta com entretenimento?',
          'Você recarrega o saldo do celular?',
          'Você gasta com atividades infantis?',
          'Você poupa mensalmente?',
          'Você investe dinheiro?',
          'Você mantém um fundo de emergência?',
          'Você compra itens de luxo?',
          'Você viaja por diversão?',
          'Você gasta com gadgets?',
          'Você come fora frequentemente?',
          'Você gasta com presentes para amigos/família?'
      ]
  ],
  'hi' => [
      'page_title' => 'वित्तीय नियोजन प्रश्न',
      'monthly_income' => 'मासिक आय',
      'next' => 'अगला',
      'previous' => 'पिछला',
      'submit' => 'जमा करें',
      'yes' => 'हाँ',
      'no' => 'नहीं',
      'budget_recommendation' => 'आपका बजट सुझाव',
      'needs' => 'आवश्यकताएँ',
      'wants' => 'इच्छाएँ',
      'savings' => 'बचत',
      'close' => 'बंद करें',
      'questions' => [
          'क्या आप भोजन पर पैसा खर्च करते हैं?',
          'क्या आप घर का किराया देते हैं?',
          'क्या आप परिवहन पर खर्च करते हैं?',
          'क्या आप शिक्षा के लिए भुगतान करते हैं?',
          'क्या आप स्वास्थ्य पर खर्च करते हैं?',
          'क्या आप उपयोगिता बिलों का भुगतान करते हैं?',
          'क्या आप किराने का सामान खरीदते हैं?',
          'क्या आपके पास ऋण भुगतान हैं?',
          'क्या आप कपड़े खरीदते हैं?',
          'क्या आप मनोरंजन पर खर्च करते हैं?',
          'क्या आप मोबाइल बैलेंस रिचार्ज करते हैं?',
          'क्या आप बच्चों की गतिविधियों पर खर्च करते हैं?',
          'क्या आप मासिक बचत करते हैं?',
          'क्या आप पैसा निवेश करते हैं?',
          'क्या आप आपातकालीन निधि रखते हैं?',
          'क्या आप विलासिता की वस्तुएं खरीदते हैं?',
          'क्या आप मनोरंजन के लिए यात्रा करते हैं?',
          'क्या आप गैजेट्स पर खर्च करते हैं?',
          'क्या आप अक्सर बाहर खाना खाते हैं?',
          'क्या आप दोस्तों/परिवार के लिए उपहारों पर खर्च करते हैं?'
      ]
  ],
  'bn' => [
      'page_title' => 'আর্থিক পরিকল্পনা প্রশ্ন',
      'monthly_income' => 'মাসিক আয়',
      'next' => 'পরবর্তী',
      'previous' => 'পূর্ববর্তী',
      'submit' => 'জমা দিন',
      'yes' => 'হ্যাঁ',
      'no' => 'না',
      'budget_recommendation' => 'আপনার বাজেট সুপারিশ',
      'needs' => 'প্রয়োজন',
      'wants' => 'ইচ্ছা',
      'savings' => 'সঞ্চয়',
      'close' => 'বন্ধ করুন',
      'questions' => [
          'আপনি কি খাবারের জন্য টাকা খরচ করেন?',
          'আপনি কি বাড়ির ভাড়া দেন?',
          'আপনি কি পরিবহনে খরচ করেন?',
          'আপনি কি শিক্ষার জন্য অর্থ প্রদান করেন?',
          'আপনি কি স্বাস্থ্যসেবায় খরচ করেন?',
          'আপনি কি ইউটিলিটি বিল পরিশোধ করেন?',
          'আপনি কি মুদি সামগ্রী কিনেন?',
          'আপনার কি ঋণের কিস্তি আছে?',
          'আপনি কি পোশাক কিনেন?',
          'আপনি কি বিনোদনে খরচ করেন?',
          'আপনি কি মোবাইল ব্যালেন্স রিচার্জ করেন?',
          'আপনি কি শিশুদের কার্যকলাপে খরচ করেন?',
          'আপনি কি মাসিক সঞ্চয় করেন?',
          'আপনি কি টাকা বিনিয়োগ করেন?',
          'আপনি কি জরুরি তহবিল রাখেন?',
          'আপনি কি বিলাসবহুল জিনিস কিনেন?',
          'আপনি কি মজার জন্য ভ্রমণ করেন?',
          'আপনি কি গ্যাজেটে খরচ করেন?',
          'আপনি কি প্রায়ই বাইরে খান?',
          'আপনি কি বন্ধু/পরিবারের জন্য উপহারে খরচ করেন?'
      ]
  ],
  'pa' => [
      'page_title' => 'ਵਿੱਤੀ ਯੋਜਨਾ ਸਵਾਲ',
      'monthly_income' => 'ਮਹੀਨਾਵਾਰ ਆਮਦਨ',
      'next' => 'ਅਗਲਾ',
      'previous' => 'ਪਿਛਲਾ',
      'submit' => 'ਜਮ੍ਹਾ ਕਰੋ',
      'yes' => 'ਹਾਂ',
      'no' => 'ਨਹੀਂ',
      'budget_recommendation' => 'ਤੁਹਾਡੀ ਬਜਟ ਸਿਫਾਰਸ਼',
      'needs' => 'ਜ਼ਰੂਰਤਾਂ',
      'wants' => 'ਇੱਛਾਵਾਂ',
      'savings' => 'ਬਚਤ',
      'close' => 'ਬੰਦ ਕਰੋ',
      'questions' => [
          'ਕੀ ਤੁਸੀਂ ਭੋਜਨ ਤੇ ਪੈਸੇ ਖਰਚਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਘਰ ਦਾ ਕਿਰਾਇਆ ਅਦਾ ਕਰਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਆਵਾਜਾਈ ਤੇ ਖਰਚ ਕਰਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਸਿੱਖਿਆ ਲਈ ਭੁਗਤਾਨ ਕਰਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਸਿਹਤ ਤੇ ਖਰਚ ਕਰਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਉਪਯੋਗਤਾ ਬਿੱਲ ਅਦਾ ਕਰਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਕਰਿਆਨੇ ਦੀਆਂ ਵਸਤੂਆਂ ਖਰੀਦਦੇ ਹੋ?',
          'ਕੀ ਤੁਹਾਡੇ ਕੋਲ ਕਰਜ਼ੇ ਦੀ ਅਦਾਇਗੀ ਹੈ?',
          'ਕੀ ਤੁਸੀਂ ਕੱਪੜੇ ਖਰੀਦਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਮਨੋਰੰਜਨ ਤੇ ਖਰਚ ਕਰਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਮੋਬਾਈਲ ਬੈਲੇਂਸ ਰੀਚਾਰਜ ਕਰਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਬੱਚਿਆਂ ਦੀਆਂ ਗਤੀਵਿਧੀਆਂ ਤੇ ਖਰਚ ਕਰਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਮਹੀਨਾਵਾਰ ਬਚਤ ਕਰਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਪੈਸੇ ਦਾ ਨਿਵੇਸ਼ ਕਰਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਐਮਰਜੈਂਸੀ ਫੰਡ ਰੱਖਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਵਿਲਾਸਤੀ ਵਸਤੂਆਂ ਖਰੀਦਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਮਨੋਰੰਜਨ ਲਈ ਯਾਤਰਾ ਕਰਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਗੈਜੇਟਸ ਤੇ ਖਰਚ ਕਰਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਅਕਸਰ ਬਾਹਰ ਖਾਣਾ ਖਾਂਦੇ ਹੋ?',
          'ਕੀ ਤੁਸੀਂ ਦੋਸਤਾਂ/ਪਰਿਵਾਰ ਲਈ ਤੋਹਫਿਆਂ ਤੇ ਖਰਚ ਕਰਦੇ ਹੋ?'
      ]
  ],
  'id' => [
      'page_title' => 'Pertanyaan Perencanaan Keuangan',
      'monthly_income' => 'Pendapatan Bulanan',
      'next' => 'Selanjutnya',
      'previous' => 'Sebelumnya',
      'submit' => 'Kirim',
      'yes' => 'Ya',
      'no' => 'Tidak',
      'budget_recommendation' => 'Rekomendasi Anggaran Anda',
      'needs' => 'Kebutuhan',
      'wants' => 'Keinginan',
      'savings' => 'Tabungan',
      'close' => 'Tutup',
      'questions' => [
          'Apakah Anda menghabiskan uang untuk makanan?',
          'Apakah Anda membayar sewa rumah?',
          'Apakah Anda menghabiskan untuk transportasi?',
          'Apakah Anda membayar untuk pendidikan?',
          'Apakah Anda menghabiskan untuk perawatan kesehatan?',
          'Apakah Anda membayar tagihan utilitas?',
          'Apakah Anda membeli bahan makanan?',
          'Apakah Anda memiliki pembayaran pinjaman?',
          'Apakah Anda membeli pakaian?',
          'Apakah Anda menghabiskan untuk hiburan?',
          'Apakah Anda mengisi ulang saldo ponsel?',
          'Apakah Anda menghabiskan untuk aktivitas anak-anak?',
          'Apakah Anda menabung setiap bulan?',
          'Apakah Anda menginvestasikan uang?',
          'Apakah Anda menyimpan dana darurat?',
          'Apakah Anda membeli barang mewah?',
          'Apakah Anda bepergian untuk bersenang-senang?',
          'Apakah Anda menghabiskan untuk gadget?',
          'Apakah Anda sering makan di luar?',
          'Apakah Anda menghabiskan untuk hadiah teman/keluarga?'
      ]
  ],
  'tr' => [
      'page_title' => 'Finansal Planlama Soruları',
      'monthly_income' => 'Aylık Gelir',
      'next' => 'Sonraki',
      'previous' => 'Önceki',
      'submit' => 'Gönder',
      'yes' => 'Evet',
      'no' => 'Hayır',
      'budget_recommendation' => 'Bütçe Öneriniz',
      'needs' => 'İhtiyaçlar',
      'wants' => 'İstekler',
      'savings' => 'Tasarruflar',
      'close' => 'Kapat',
      'questions' => [
          'Yiyeceklere para harcıyor musunuz?',
          'Ev kirası ödüyor musunuz?',
          'Ulaşım için para harcıyor musunuz?',
          'Eğitim için ödeme yapıyor musunuz?',
          'Sağlık hizmetlerine para harcıyor musunuz?',
          'Kamu hizmet faturalarını ödüyor musunuz?',
          'Market alışverişi yapıyor musunuz?',
          'Kredi ödemeleriniz var mı?',
          'Kıyafet alıyor musunuz?',
          'Eğlence için para harcıyor musunuz?',
          'Telefon bakiyenizi dolduruyor musunuz?',
          'Çocuk aktivitelerine para harcıyor musunuz?',
          'Aylık tasarruf yapıyor musunuz?',
          'Para yatırımı yapıyor musunuz?',
          'Acil durum fonu bulunduruyor musunuz?',
          'Lüks eşyalar alıyor musunuz?',
          'Eğlence için seyahat ediyor musunuz?',
          'Cihazlara para harcıyor musunuz?',
          'Sık sık dışarıda yemek yiyor musunuz?',
          'Arkadaşlara/aileye hediye için para harcıyor musunuz?'
      ]
  ],
  'ko' => [
      'page_title' => '재무 계획 질문',
      'monthly_income' => '월 소득',
      'next' => '다음',
      'previous' => '이전',
      'submit' => '제출',
      'yes' => '예',
      'no' => '아니요',
      'budget_recommendation' => '당신의 예산 추천',
      'needs' => '필요',
      'wants' => '원하는 것',
      'savings' => '저축',
      'close' => '닫기',
      'questions' => [
          '음식에 돈을 쓰시나요?',
          '집세를 내시나요?',
          '교통비에 돈을 쓰시나요?',
          '교육비를 내시나요?',
          '의료비에 돈을 쓰시나요?',
          '공과금 청구서를 내시나요?',
          '식료품을 사시나요?',
          '대출 상환금이 있나요?',
          '옷을 사시나요?',
          '오락에 돈을 쓰시나요?',
          '휴대폰 잔액을 충전하시나요?',
          '어린이 활동에 돈을 쓰시나요?',
          '매달 저축하시나요?',
          '돈을 투자하시나요?',
          '비상금을 보유하시나요?',
          '사치품을 사시나요?',
          '즐거움을 위해 여행하시나요?',
          '전자제품에 돈을 쓰시나요?',
          '외식 자주 하시나요?',
          '친구/가족 선물에 돈을 쓰시나요?'
      ]
  ],
  'it' => [
      'page_title' => 'Domande sulla pianificazione finanziaria',
      'monthly_income' => 'Reddito mensile',
      'next' => 'Avanti',
      'previous' => 'Indietro',
      'submit' => 'Invia',
      'yes' => 'Sì',
      'no' => 'No',
      'budget_recommendation' => 'La tua raccomandazione di bilancio',
      'needs' => 'Bisogni',
      'wants' => 'Desideri',
      'savings' => 'Risparmi',
      'close' => 'Chiudi',
      'questions' => [
          'Spendi soldi per il cibo?',
          'Paghi l\'affitto della casa?',
          'Spendi per il trasporto?',
          'Paghi per l\'istruzione?',
          'Spendi per l\'assistenza sanitaria?',
          'Paghi le bollette delle utenze?',
          'Compri generi alimentari?',
          'Hai pagamenti di prestiti?',
          'Compri vestiti?',
          'Spendi per l\'intrattenimento?',
          'Ricarichi il saldo del cellulare?',
          'Spendi per attività per bambini?',
          'Risparmi mensilmente?',
          'Investi denaro?',
          'Tieni un fondo di emergenza?',
          'Compri articoli di lusso?',
          'Viaggi per divertimento?',
          'Spendi per gadget?',
          'Mangi fuori spesso?',
          'Spendi per regali ad amici/famiglia?'
      ]
  ],
  'nl' => [
      'page_title' => 'Vragen over financiële planning',
      'monthly_income' => 'Maandelijks inkomen',
      'next' => 'Volgende',
      'previous' => 'Vorige',
      'submit' => 'Verzenden',
      'yes' => 'Ja',
      'no' => 'Nee',
      'budget_recommendation' => 'Uw budgetaanbeveling',
      'needs' => 'Behoeften',
      'wants' => 'Wensen',
      'savings' => 'Sparen',
      'close' => 'Sluiten',
      'questions' => [
          'Geef je geld uit aan eten?',
          'Betaal je huur voor een woning?',
          'Geef je geld uit aan vervoer?',
          'Betaal je voor onderwijs?',
          'Geef je geld uit aan gezondheidszorg?',
          'Betaal je nutsrekeningen?',
          'Koop je boodschappen?',
          'Heb je leningbetalingen?',
          'Koop je kleding?',
          'Geef je geld uit aan entertainment?',
          'Laad je je mobiele saldo op?',
          'Geef je geld uit aan kinderactiviteiten?',
          'Spaar je maandelijks?',
          'Investeer je geld?',
          'Houd je een noodfonds aan?',
          'Koop je luxeartikelen?',
          'Reis je voor plezier?',
          'Geef je geld uit aan gadgets?',
          'Eet je vaak buiten de deur?',
          'Geef je geld uit aan cadeaus voor vrienden/familie?'
      ]
  ],
  'sv' => [
      'page_title' => 'Frågor om finansiell planering',
      'monthly_income' => 'Månadsinkomst',
      'next' => 'Nästa',
      'previous' => 'Föregående',
      'submit' => 'Skicka',
      'yes' => 'Ja',
      'no' => 'Nej',
      'budget_recommendation' => 'Din budgetrekommendation',
      'needs' => 'Behov',
      'wants' => 'Önskemål',
      'savings' => 'Sparande',
      'close' => 'Stäng',
      'questions' => [
          'Spenderar du pengar på mat?',
          'Betalar du hyra för bostad?',
          'Spenderar du på transport?',
          'Betalar du för utbildning?',
          'Spenderar du på sjukvård?',
          'Betalar du räkningar för allmännyttiga tjänster?',
          'Köper du livsmedel?',
          'Har du lånebetalningar?',
          'Köper du kläder?',
          'Spenderar du på underhållning?',
          'Laddar du på mobiltelefonens saldo?',
          'Spenderar du på barnaktiviteter?',
          'Sparar du månatligen?',
          'Investerar du pengar?',
          'Håller du en nödfond?',
          'Köper du lyxartiklar?',
          'Reser du för nöjes skull?',
          'Spenderar du på prylar?',
          'Äter du ute ofta?',
          'Spenderar du på presenter till vänner/familj?'
      ]
  ],
  'pl' => [
      'page_title' => 'Pytania dotyczące planowania finansowego',
      'monthly_income' => 'Miesięczny dochód',
      'next' => 'Dalej',
      'previous' => 'Wstecz',
      'submit' => 'Wyślij',
      'yes' => 'Tak',
      'no' => 'Nie',
      'budget_recommendation' => 'Twoja rekomendacja budżetu',
      'needs' => 'Potrzeby',
      'wants' => 'Chęci',
      'savings' => 'Oszczędności',
      'close' => 'Zamknij',
      'questions' => [
          'Czy wydajesz pieniądze na jedzenie?',
          'Czy płacisz czynsz za mieszkanie?',
          'Czy wydajesz na transport?',
          'Czy płacisz za edukację?',
          'Czy wydajesz na opiekę zdrowotną?',
          'Czy płacisz rachunki za media?',
          'Czy kupujesz artykuły spożywcze?',
          'Czy masz spłaty pożyczek?',
          'Czy kupujesz ubrania?',
          'Czy wydajesz na rozrywkę?',
          'Czy doładowujesz saldo telefonu?',
          'Czy wydajesz na zajęcia dla dzieci?',
          'Czy oszczędzasz miesięcznie?',
          'Czy inwestujesz pieniądze?',
          'Czy utrzymujesz fundusz awaryjny?',
          'Czy kupujesz luksusowe przedmioty?',
          'Czy podróżujesz dla przyjemności?',
          'Czy wydajesz na gadżety?',
          'Czy często jesz na mieście?',
          'Czy wydajesz na prezenty dla przyjaciół/rodziny?'
      ]
  ]
];
// Add other languages as provided in the original code (omitted here for brevity)


// Get translations for selected language
$t = $translations[$selectedLang];
?>

<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($selectedLang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($t['finance_erp']); ?> - <?php echo htmlspecialchars($t['page_title']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            --sidebar-width: 260px;
            --sidebar-item-height: 50px;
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

        .glass {
            background: var(--glass-bg);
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
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-right: 1px solid var(--glass-border);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 80px;
            box-shadow: var(--glass-shadow);
            z-index: 1000;
            transition: all var(--transition);
        }

        .sidebar-header {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding: 20px;
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            text-align: center;
            border-bottom: 1px solid var(--glass-border);
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 0 20px;
            margin: 6px 15px;
            border-radius: 8px;
            transition: all var(--transition);
            height: var(--sidebar-item-height);
            position: relative;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }

        .sidebar a.active {
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            font-weight: 500;
        }

        .sidebar a.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: var(--accent);
            border-radius: 0 4px 4px 0;
        }

        .sidebar i {
            width: 24px;
            margin-right: 12px;
            font-size: 18px;
            transition: all var(--transition);
        }

        .sidebar a.active i,
        .sidebar a:hover i {
            transform: scale(1.1);
        }

        /* Navbar Styling */
        .navbar {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
            box-shadow: var(--glass-shadow);
            padding: 12px 20px;
            height: 70px;
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            z-index: 999;
        }

        .navbar-brand {
            font-weight: 700;
            color: #fff !important;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Content Area */
        .content {
            margin-left: calc(var(--sidebar-width) + 20px);
            padding: 90px 30px 30px;
            transition: all var(--transition);
        }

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

        .container {
            padding: 2rem;
            transition: var(--transition);
        }

        .container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }

        .glass-question {
            margin: 1rem 0;
            padding: 1rem;
            background: var(--glass-bg);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            transition: var(--transition);
        }

        .glass-question:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        .glass-question p {
            margin: 0;
            color: #fff;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
            font-weight: 500;
        }

        .form-control {
            background: var(--glass-bg);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid var(--glass-border);
            color: #fff;
            border-radius: 10px;
            padding: 0.8rem;
            transition: var(--transition);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: var(--accent);
            box-shadow: 0 0 10px rgba(76, 201, 240, 0.5);
            color: #fff;
        }

        input[type="radio"] {
            appearance: none;
            width: 1.2rem;
            height: 1.2rem;
            border: 2px solid var(--glass-border);
            border-radius: 50%;
            background: var(--glass-bg);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            margin-right: 0.5rem;
            transition: var(--transition);
            vertical-align: middle;
        }

        input[type="radio"]:checked {
            background: var(--accent);
            border-color: var(--primary-dark);
            box-shadow: 0 0 8px rgba(76, 201, 240, 0.5);
        }

        label {
            color: #fff;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
            font-weight: 500;
            margin-right: 1rem;
            cursor: pointer;
        }

        .glass-result {
            margin-top: 2rem;
            padding: 1.5rem;
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            box-shadow: var(--glass-shadow);
            transition: var(--transition);
        }

        .btn {
            border-radius: 12px;
            font-weight: 600;
            padding: 0.8rem 2rem;
            transition: var(--transition);
            border: 1px solid var(--glass-border);
            background: var(--glass-bg);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #fff;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: 1px solid var(--glass-border);
            box-shadow: 0 6px 20px rgba(0, 71, 171, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 71, 171, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), var(--warning));
            border: 1px solid var(--glass-border);
            box-shadow: 0 6px 20px rgba(230, 57, 70, 0.3);
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, var(--warning), var(--danger));
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(230, 57, 70, 0.4);
        }

        #languageSelect {
            background: var(--glass-bg);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid var(--glass-border);
            color: #fff;
            padding: 0.5rem;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.9rem;
            cursor: pointer;
        }

        .step {
            display: none;
        }

        .step.active {
            display: block;
        }

        .navigation-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .step-indicator {
            text-align: center;
            margin-bottom: 20px;
            color: #fff;
            font-weight: 500;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
        }

        .modal-content.glass {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            box-shadow: var(--glass-shadow);
            color: #fff;
        }

        .modal-header {
            border-bottom: 1px solid var(--glass-border);
        }

        .modal-title {
            color: #fff;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
        }

        .modal-body p {
            color: #fff;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
            font-weight: 500;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                width: 70px;
            }

            .sidebar:hover {
                transform: translateX(0);
                width: var(--sidebar-width);
            }

            .content {
                margin-left: 90px;
            }

            .navbar {
                left: 70px;
            }

            .sidebar a span {
                display: none;
            }

            .sidebar:hover a span {
                display: inline;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                padding-top: 70px;
            }

            .sidebar:hover {
                width: var(--sidebar-width);
            }

            .content {
                margin-left: 20px;
                padding: 80px 20px 20px;
            }

            .navbar {
                left: 0;
            }

            .container {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>

<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg glass">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">
            <i class="fas fa-chart-line"></i> <?php echo htmlspecialchars($t['finance_erp']); ?>
        </a>
        <div class="d-flex align-items-center">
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
            <a href="profile.php" class="btn btn-primary btn-sm ms-3">
                <i class="fas fa-user"></i> <?php echo htmlspecialchars($t['profile']); ?>
            </a>
            <a href="logout.php" class="btn btn-danger btn-sm ms-2">
                <i class="fas fa-sign-out-alt"></i> <?php echo htmlspecialchars($t['logout']); ?>
            </a>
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
    <div class="container glass">
        <div class="header glass">
            <h2 class="page-title"><i class="fas fa-wallet me-2"></i><?php echo htmlspecialchars($t['page_title']); ?></h2>
        </div>

        <form method="post" id="multiStepForm">
            <!-- Step 1: Income -->
            <div class="step active" id="step1">
                <div class="step-indicator">Step 1 of 5</div>
                <div class="glass-question">
                    <label><b><?php echo htmlspecialchars($t['monthly_income']); ?>:</b></label>
                    <input type="number" name="income" class="form-control" required>
                </div>
                <div class="navigation-buttons">
                    <button type="button" class="btn btn-primary" disabled><?php echo htmlspecialchars($t['previous']); ?></button>
                    <button type="button" class="btn btn-primary" onclick="nextStep(2)"><?php echo htmlspecialchars($t['next']); ?></button>
                </div>
            </div>

            <?php
            // Split questions into 4 steps of 5 questions each
            $steps = array_chunk($t['questions'], 5);
            $totalSteps = count($steps) + 1; // +1 for income step

            for ($i = 0; $i < count($steps); $i++) {
                $stepNumber = $i + 2; // Step 2, 3, 4, 5
                $stepQuestions = $steps[$i];

                echo "<div class='step' id='step$stepNumber'>";
                echo "<div class='step-indicator'>Step $stepNumber of $totalSteps</div>";

                foreach ($stepQuestions as $index => $q) {
                    $qNum = $i * 5 + $index + 1;
                    echo "<div class='glass-question'>
                            <p><b>Q$qNum:</b> " . htmlspecialchars($q) . "</p>
                            <label><input type='radio' name='q$qNum' value='Yes' required> " . htmlspecialchars($t['yes']) . "</label>
                            <label><input type='radio' name='q$qNum' value='No'> " . htmlspecialchars($t['no']) . "</label>
                          </div>";
                }

                echo "<div class='navigation-buttons'>";
                echo "<button type='button' class='btn btn-primary' onclick='prevStep(" . ($stepNumber - 1) . ")'>" . htmlspecialchars($t['previous']) . "</button>";

                if ($stepNumber < $totalSteps) {
                    echo "<button type='button' class='btn btn-primary' onclick='nextStep(" . ($stepNumber + 1) . ")'>" . htmlspecialchars($t['next']) . "</button>";
                } else {
                    echo "<button type='submit' class='btn btn-primary'><i class='fas fa-check me-2'></i>" . htmlspecialchars($t['submit']) . "</button>";
                }

                echo "</div>";
                echo "</div>";
            }
            ?>
        </form>
    </div>
</div>

<!-- Modal for Budget Recommendation -->
<div class="modal fade" id="budgetModal" tabindex="-1" aria-labelledby="budgetModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass">
            <div class="modal-header">
                <h5 class="modal-title" id="budgetModalLabel"><i class="fas fa-chart-line me-2"></i><?php echo htmlspecialchars($t['budget_recommendation']); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?php if (!empty($income)): ?>
                    <p><b><?php echo htmlspecialchars($t['needs']); ?>:</b> <?= number_format($needs, 2) ?> PKR</p>
                    <p><b><?php echo htmlspecialchars($t['wants']); ?>:</b> <?= number_format($wants, 2) ?> PKR</p>
                    <p><b><?php echo htmlspecialchars($t['savings']); ?>:</b> <?= number_format($savings, 2) ?> PKR</p>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal"><?php echo htmlspecialchars($t['close']); ?></button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function nextStep(step) {
        const currentStep = document.querySelector('.step.active');
        const inputs = currentStep.querySelectorAll('input[required]');
        let allFilled = true;

        inputs.forEach(input => {
            if (input.type === 'radio') {
                const name = input.name;
                const radioGroup = currentStep.querySelectorAll(`input[name="${name}"]`);
                let radioChecked = false;

                radioGroup.forEach(radio => {
                    if (radio.checked) radioChecked = true;
                });

                if (!radioChecked) allFilled = false;
            } else if (!input.value) {
                allFilled = false;
            }
        });

        if (!allFilled) {
            alert('Please fill all required fields before proceeding.');
            return;
        }

        document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
        const nextStepElement = document.getElementById('step' + step);
        if (nextStepElement) {
            nextStepElement.classList.add('active');
        }
    }

    function prevStep(step) {
        document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
        const prevStepElement = document.getElementById('step' + step);
        if (prevStepElement) {
            prevStepElement.classList.add('active');
        }
    }

    window.onload = function() {
        <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($income)): ?>
            var myModal = new bootstrap.Modal(document.getElementById('budgetModal'));
            myModal.show();
        <?php endif; ?>
    };
</script>
</body>
</html>