CREATE DATABASE IF NOT EXISTS learningapp;

USE learningapp;

CREATE TABLE user_role (
  role_id INT AUTO_INCREMENT PRIMARY KEY,
  role VARCHAR(50) NOT NULL UNIQUE
);

INSERT INTO user_role (role) VALUES
('Student'),
('Admin');


CREATE TABLE user (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  address TEXT,
  user_role_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_role_id) REFERENCES user_role(role_id) ON DELETE RESTRICT
);


INSERT INTO user (name, email, password, phone, address, user_role_id) VALUES
('Admin', 'admin@learningapp.com', 'admin@123', '9999999999', 'Admins Residency, Flat-5600, NY', 2),
('Mark', 'mark@learningapp.com', 'mark@123', '2444444444', 'Marks Residency, Flat-5600, NY', 2),
('Ansh', 'a@gmail.com', 'ans@123', '3123123', 'Some address', 1);


CREATE TABLE subject (
  subject_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO subject (description, name) VALUES
('A Web Development Course provides the essential skills for building modern websites and web applications', 'Web Development'),
('A Java Development Course focuses on mastering Java programming language and enterprise development', 'Java Development'),
('A Database Management System (DBMS) Course covers database design, SQL, and data management principles', 'Database Management System'),
('3D design and game development using Unity engine', 'Unity'),
('User interface and user experience design using Figma', 'Figma'),
('C++ programming language fundamentals and advanced concepts', 'C++'),
('.NET framework development for web and desktop applications', '.NET'),
('Frontend development skills including HTML, CSS, and JavaScript', 'Frontend');


CREATE TABLE subject_enrollment (
  enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
  subject_id INT NOT NULL,
  student_id INT NOT NULL,
  enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (subject_id) REFERENCES subject(subject_id) ON DELETE CASCADE,
  FOREIGN KEY (student_id) REFERENCES user(user_id) ON DELETE CASCADE,
  UNIQUE KEY unique_enrollment (subject_id, student_id)
);


INSERT INTO subject_enrollment (subject_id, student_id, enrollment_date) VALUES
(1, 3, '2024-12-01 02:28:34'),  
(2, 3, '2025-07-24 18:53:13'),  
(3, 3, '2025-07-24 18:51:53');  


CREATE TABLE topics (
  topic_id INT AUTO_INCREMENT PRIMARY KEY,
  subject_id INT NOT NULL,
  name VARCHAR(255) NOT NULL,
  order_number INT DEFAULT 1,
  FOREIGN KEY (subject_id) REFERENCES subject(subject_id) ON DELETE CASCADE
);


INSERT INTO topics (subject_id, name, order_number) VALUES
(1, 'Introduction to Web Development', 1),
(1, 'What is HTTP?', 2),
(1, 'What is HTML?', 3),
(1, 'What is CSS?', 4),
(3, 'What is DBMS?', 1),
(3, 'What is Database Architecture?', 2);


CREATE TABLE webpages (
  webpage_id INT AUTO_INCREMENT PRIMARY KEY,
  topic_id INT NOT NULL,
  content TEXT NOT NULL,
  page_number INT NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (topic_id) REFERENCES topics(topic_id) ON DELETE CASCADE
);


INSERT INTO webpages (topic_id, content, page_number) VALUES
(1, 'Web development, also known as website development, refers to the tasks associated with creating, building, and maintaining websites and web applications that run online on a browser.', 1),
(2, 'The Hypertext Transfer Protocol (HTTP) is an application-layer protocol for transmitting hypermedia documents, such as HTML. It was designed for communication between web browsers and web servers.', 1),
(3, 'HTML is an acronym which stands for Hyper Text Markup Language which is used for creating web pages and web applications. HTML is the standard markup language for creating web pages.', 1),
(4, 'CSS (Cascading Style Sheets) allows you to create great-looking web pages and control the presentation of HTML documents. CSS describes how HTML elements should be displayed.', 1),
(5, 'A Database Architecture is a representation of DBMS design. It helps to design, develop, implement, and maintain the database management system.', 1),
(6, 'Database Management System (DBMS) is software that is used to manage the database. It provides an interface to perform various operations like creation, deletion, modification, etc.', 1);


CREATE TABLE courses (
  course_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE course_details (
  detail_id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  link VARCHAR(512) NOT NULL,
  description VARCHAR(512),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
);

INSERT INTO courses (name) VALUES
('Full Stack Web Development'),
('UI/UX Design'),
('Java Programming'),
('Database Management Systems'),
('Frontend Development');

INSERT INTO course_details (course_id, link, description) VALUES
(1, 'https://www.udemy.com/course/the-web-developer-bootcamp/', 'Comprehensive MERN stack course covering MongoDB, Express, React, and Node.js'),
(1, 'https://developer.mozilla.org/en-US/docs/Web/HTML', 'Learn the basics of HTML on MDN Web Docs'),
(2, 'https://www.coursera.org/learn/user-experience-design', 'Introduction to User Experience Design by University of Michigan'),
(2, 'https://www.linkedin.com/learning/figma-for-ui-ux-designers', 'Learn UI/UX design using Figma'),
(3, 'https://www.edx.org/course/introduction-to-java-programming', 'Java Programming Fundamentals by Microsoft on edX'),
(3, 'https://www.udemy.com/course/spring-hibernate-tutorial/', 'Spring Framework and Hibernate for Java developers'),
(4, 'https://www.coursera.org/learn/database-management', 'Database Management Essentials by University of Colorado'),
(4, 'https://www.udemy.com/course/the-complete-sql-bootcamp/', 'Learn SQL Bootcamp with hands-on exercises'),
(5, 'https://reactjs.org/tutorial/tutorial.html', 'Official React tutorial from reactjs.org'),
(5, 'https://css-tricks.com/snippets/css/complete-guide-grid/', 'Complete Guide to CSS Grid Layout on CSS-Tricks');
