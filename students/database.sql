-- CREATE TABLE users(
--    id INT AUTO_INCREMENT PRIMARY KEY, 
--    name VARCHAR(100) NOT NULL ,
--    email VARCHAR(150) NOT NULL ,
--    password VARCHAR(255) NOT NULL ,
--    level TINYINT NOT NULL ,
--    major VARCHAR(100) NOT NULL ,
--    phone VARCHAR(20) NOT NULL ,
--    role TINYINT NOT NULL DEFAULT 0 CHECK(role IN (0,1)) ,
--    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
-- );

-- 1. جدول المستخدمين (الطلاب، المحاضرين، والأدمن)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    level TINYINT NULL, -- تم جعلها تقبل NULL لأن المحاضر ليس له مستوى دراسي
    major VARCHAR(100) NULL, -- تم جعلها تقبل NULL
    image VARCHAR(255) NULL,
    role TINYINT NOT NULL DEFAULT 0 CHECK(role IN (0, 1, 2)), -- 0 طالب، 1 محاضر، 2 أدمن
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. جدول المساقات والمواد
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(150) NOT NULL,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    teacher_id INT, -- يربط المادة بالمحاضر عبر رقمه
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 3. جدول تسجيل المساقات (الجدول الوسيط لربط الطلاب بالمواد)
CREATE TABLE student_courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,  -- رقم الطالب من جدول users
    course_id INT NOT NULL,   -- رقم المادة من جدول courses
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE(student_id, course_id) -- يمنع تسجيل الطالب في نفس المادة مرتين
);

-- 4. جدول الواجبات والتسليمات
CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    file_path VARCHAR(255) NULL, -- مسار ملف التكليف أو الصورة
    due_date DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- 5. جدول نظام التنبيهات والإشعارات
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL, -- معرف المستخدم المستلم للإشعار
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT DEFAULT 0 CHECK(is_read IN (0, 1)), -- 0 غير مقروء، 1 مقروء
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 6. جدول المحادثات والشات
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,   -- رقم مرسل الرسالة
    receiver_id INT NOT NULL, -- رقم مستقبل الرسالة
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);