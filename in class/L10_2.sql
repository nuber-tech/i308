DROP TABLE IF EXISTS sale;
DROP TABLE IF EXISTS book;
DROP TABLE IF EXISTS customer;

CREATE TABLE customer
(
ID INT,
name VARCHAR(50) NOT NULL,
address VARCHAR(200), 
phone VARCHAR(14),
PRIMARY KEY (ID)
)ENGINE=INNODB;

CREATE TABLE book
(
ID INT AUTO_INCREMENT,
title VARCHAR(256) NOT NULL, 
price DECIMAL(6,2),
PRIMARY KEY (ID)
)ENGINE=INNODB;

CREATE TABLE sale
(
custID INT NOT NULL,
bookID INT NOT NULL,
sdate DATE,
FOREIGN KEY (custID) REFERENCES customer(ID),
FOREIGN KEY (bookID) REFERENCES book(ID)
)ENGINE=INNODB;



INSERT INTO customer 
VALUES	(501, 'Kate', '100 Once Twice Road', '(812) 123-4567'),
	(502, 'Michal', '123 Laburnam Drive', '(555) 222-3333'),
	(503, 'Dan', '2221 E. West Blvd', '(987) 654-3210');

INSERT INTO book
VALUES (1, 'The Ways of Cat', 14.00),
	(2,'World Cricket', 49.95),
	(3, 'Beginning Scheduling', 19.95);
	
INSERT INTO sale
VALUES (501, 1, '2024-06-25'),
	(502, 2, '2024-06-06'),
	(502, 2, '2025-02-24'),
	(503, 3, '2025-05-01'),
	(502, 1, '2024-12-12'),
	(503, 2, '2024-08-12');
