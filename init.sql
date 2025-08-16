-- 1. 创建数据库
CREATE DATABASE IF NOT EXISTS prefabricated_love;
USE prefabricated_love;

-- 2. 用户匹配记录表
CREATE TABLE id_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_card CHAR(18) NOT NULL,
    match_result VARCHAR(50) NOT NULL
);

-- 3. 管理员表
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
);

-- 4. 插入初始数据：管理员
INSERT INTO admins (username, password) VALUES ('admin', 'SecurePass123!');

INSERT INTO id_records (id_card, match_result) VALUES 
    ('110101199001011234', 'Lucy'),  
    ('310105199502023456', 'Mike'),    
    ('345678905655677576', 'after');   