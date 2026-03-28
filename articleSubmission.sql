CREATE TABLE article_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    campusid VARCHAR(20) NOT NULL,
    grade VARCHAR(20),
    article_link TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
