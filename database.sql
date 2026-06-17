CREATE TABLE users (

id INT AUTO_INCREMENT PRIMARY KEY,

username VARCHAR(100) NOT NULL UNIQUE,

password VARCHAR(255) NOT NULL,

role ENUM('admin','user','viewer') DEFAULT 'user',

storage_limit BIGINT DEFAULT 52428800

);

CREATE TABLE files (

id INT AUTO_INCREMENT PRIMARY KEY,

user_id INT,

filename VARCHAR(255),

filepath VARCHAR(255),

filetype VARCHAR(50),

size BIGINT,

is_public ENUM('yes','no') DEFAULT 'no',

uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

CREATE TABLE settings (

id INT AUTO_INCREMENT PRIMARY KEY,

allowed_extensions TEXT,

max_upload_size BIGINT

);

INSERT INTO users(

username,
password,
role

)

VALUES(

'admin',
MD5('admin123'),
'admin'

);

INSERT INTO settings(

allowed_extensions,
max_upload_size

)

VALUES(

'jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,txt,mp4,mp3',

20971520

);