<?php
/**
 * TEST-ONLY bootstrap. Builds an in-file SQLite database that mirrors the
 * MySQL schema closely enough to smoke-test page rendering with the PHP
 * built-in server (auto_prepend_file). NOT used in production.
 */
$dbFile = sys_get_temp_dir() . '/coaching_test.sqlite';
$fresh = !file_exists($dbFile);
$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$GLOBALS['__PDO_OVERRIDE'] = $pdo;

if (!$fresh) { return; }

$pdo->exec("CREATE TABLE admin_users (id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT, password_hash TEXT, must_change_password INTEGER DEFAULT 1, created_at TEXT DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("INSERT INTO admin_users (username,password_hash,must_change_password) VALUES ('admin','" . password_hash('admin123', PASSWORD_DEFAULT) . "',1)");

$pdo->exec("CREATE TABLE site_settings (id INTEGER PRIMARY KEY AUTOINCREMENT, setting_key TEXT UNIQUE, setting_value TEXT)");
$settings = [
  'institute_name'=>'Vidya Path Coaching Centre','tagline'=>'Govt Exam Success','primary_color'=>'#0a1f44',
  'secondary_color'=>'#1e6fff','accent_color'=>'#ff7a00','currency_symbol'=>'Rs.',
  'hero_heading'=>'Build Your Future With The Right Guidance','hero_subheading'=>'Expert-led coaching.',
  'about_content'=>'About us content.','whatsapp_number'=>'919999999999','phone_number'=>'+919999999999',
  'email'=>'info@example.com','address'=>'Test Address','business_hours'=>'Mon-Sat 9-7',
  'map_embed'=>'<iframe src="about:blank"></iframe>','footer_text'=>'Footer text.',
  'facebook_link'=>'https://facebook.com/','instagram_link'=>'https://instagram.com/','youtube_link'=>'https://youtube.com/',
  'default_meta_title'=>'Best Coaching Institute','default_meta_description'=>'Desc','default_meta_keywords'=>'kw',
];
$st = $pdo->prepare("INSERT INTO site_settings (setting_key,setting_value) VALUES (?,?)");
foreach ($settings as $k=>$v) { $st->execute([$k,$v]); }

$pdo->exec("CREATE TABLE seo_settings (id INTEGER PRIMARY KEY AUTOINCREMENT, page_key TEXT, page_name TEXT, meta_title TEXT, meta_description TEXT, meta_keywords TEXT, slug TEXT, canonical_url TEXT, robots_meta TEXT DEFAULT 'index, follow', og_title TEXT, og_description TEXT, og_image TEXT, twitter_title TEXT, twitter_description TEXT, twitter_image TEXT, schema_json TEXT, focus_keyword TEXT, custom_header_scripts TEXT, custom_footer_scripts TEXT, updated_at TEXT DEFAULT CURRENT_TIMESTAMP)");
foreach (['home'=>'Home','about'=>'About','courses'=>'Courses','faculty'=>'Faculty','results'=>'Results','batches'=>'Batches','study-material'=>'Study Material','gallery'=>'Gallery','demo-booking'=>'Demo','blog'=>'Blog','contact'=>'Contact','testimonials'=>'Testimonials','privacy-policy'=>'Privacy','terms'=>'Terms'] as $k=>$n) {
  $pdo->prepare("INSERT INTO seo_settings (page_key,page_name,meta_title) VALUES (?,?,?)")->execute([$k,$n,$n.' Title']);
}

$pdo->exec("CREATE TABLE course_categories (id INTEGER PRIMARY KEY AUTOINCREMENT, category_name TEXT, category_slug TEXT, sort_order INTEGER DEFAULT 0, is_active INTEGER DEFAULT 1, created_at TEXT DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("INSERT INTO course_categories (category_name,category_slug,sort_order) VALUES ('SSC Exams','ssc-exams',1),('Banking Exams','banking-exams',2)");

$pdo->exec("CREATE TABLE faculty (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, photo TEXT, subject TEXT, qualification TEXT, experience TEXT, bio TEXT, specialization TEXT, social_link TEXT, is_active INTEGER DEFAULT 1, created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("INSERT INTO faculty (name,subject,qualification,experience,bio,specialization) VALUES ('Rajesh Sharma','Maths','M.Sc','12+ Years','Bio here','SSC Quant'),('Anjali Verma','English','MA','9+ Years','Bio','Grammar')");

$pdo->exec("CREATE TABLE courses (id INTEGER PRIMARY KEY AUTOINCREMENT, category_id INTEGER, course_name TEXT, course_slug TEXT, course_image TEXT, short_description TEXT, full_description TEXT, duration TEXT, regular_fee REAL, offer_fee REAL, batch_type TEXT, course_mode TEXT DEFAULT 'Offline', eligibility TEXT, syllabus TEXT, study_material_info TEXT, mock_test_info TEXT, faculty_id INTEGER, is_featured INTEGER DEFAULT 0, is_active INTEGER DEFAULT 1, meta_title TEXT, meta_description TEXT, meta_keywords TEXT, schema_json TEXT, created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("INSERT INTO courses (category_id,course_name,course_slug,short_description,full_description,duration,regular_fee,offer_fee,batch_type,course_mode,eligibility,syllabus,faculty_id,is_featured) VALUES (1,'SSC CGL & CHSL','ssc-cgl-chsl','Short desc','<p>Full</p>','6 Months',15000,9999,'Weekend','Hybrid','Graduate','Quant, Reasoning',1,1),(2,'Banking PO','banking-po','Bank desc','<p>Full</p>','6 Months',18000,11999,'Weekend','Online','Graduate','Quant',1,1)");

$pdo->exec("CREATE TABLE batches (id INTEGER PRIMARY KEY AUTOINCREMENT, course_id INTEGER, faculty_id INTEGER, batch_name TEXT, start_date TEXT, end_date TEXT, class_days TEXT, start_time TEXT, end_time TEXT, available_seats INTEGER DEFAULT 0, course_mode TEXT DEFAULT 'Offline', is_active INTEGER DEFAULT 1, created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("INSERT INTO batches (course_id,faculty_id,batch_name,start_date,class_days,start_time,end_time,available_seats,course_mode) VALUES (1,1,'Morning Batch','2026-07-01','Mon, Wed, Fri','07:00:00','09:00:00',25,'Offline')");

$pdo->exec("CREATE TABLE results (id INTEGER PRIMARY KEY AUTOINCREMENT, student_name TEXT, student_photo TEXT, exam_name TEXT, achievement TEXT, course_id INTEGER, result_year TEXT, description TEXT, is_active INTEGER DEFAULT 1, created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("INSERT INTO results (student_name,exam_name,achievement,course_id,result_year,description) VALUES ('Amit Kumar','SSC CGL','Selected ITI',1,'2025','Great coaching')");

$pdo->exec("CREATE TABLE study_materials (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT, category TEXT, description TEXT, file_path TEXT, external_link TEXT, access_type TEXT DEFAULT 'free', is_active INTEGER DEFAULT 1, created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("INSERT INTO study_materials (title,category,description,external_link,access_type) VALUES ('SSC Notes','Free PDF Notes','Notes','#','free'),('Mock Test','Mock Test PDFs','Test','#','enquiry')");

$pdo->exec("CREATE TABLE gallery (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT, image TEXT, category TEXT, sort_order INTEGER DEFAULT 0, is_active INTEGER DEFAULT 1, created_at TEXT DEFAULT CURRENT_TIMESTAMP)");

$pdo->exec("CREATE TABLE testimonials (id INTEGER PRIMARY KEY AUTOINCREMENT, student_name TEXT, photo TEXT, course_name TEXT, rating INTEGER DEFAULT 5, review TEXT, city TEXT, video_url TEXT, is_active INTEGER DEFAULT 1, created_at TEXT DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("INSERT INTO testimonials (student_name,course_name,rating,review,city) VALUES ('Pooja Mehta','Banking PO',5,'Great!','Jaipur')");

$pdo->exec("CREATE TABLE demo_bookings (id INTEGER PRIMARY KEY AUTOINCREMENT, student_name TEXT, parent_name TEXT, phone TEXT, whatsapp TEXT, email TEXT, city TEXT, course_id INTEGER, preferred_batch TEXT, preferred_date TEXT, preferred_time TEXT, class_mode TEXT DEFAULT 'Offline', message TEXT, status TEXT DEFAULT 'new', notes TEXT, follow_up_date TEXT, created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP)");

$pdo->exec("CREATE TABLE admission_enquiries (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, phone TEXT, email TEXT, course_id INTEGER, city TEXT, message TEXT, status TEXT DEFAULT 'new', notes TEXT, follow_up_date TEXT, created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP)");

$pdo->exec("CREATE TABLE blog_posts (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT, slug TEXT, category TEXT, author TEXT, featured_image TEXT, content TEXT, meta_title TEXT, meta_description TEXT, meta_keywords TEXT, canonical_url TEXT, schema_json TEXT, status TEXT DEFAULT 'draft', published_at TEXT, created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("INSERT INTO blog_posts (title,slug,category,author,content,status,published_at) VALUES ('How to Start SSC Prep','how-to-start-ssc-prep','Tips','Admin','<p>Content here</p>','published','2026-06-01 10:00:00')");
