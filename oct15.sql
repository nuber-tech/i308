/* Exercise 1 */
SELECT s.sdate, b.title
FROM sale as s
JOIN book AS b ON b.ID=s.bookID
JOIN customer AS c ON s.custID=c.ID
WHERE c.name='Dan';

/* Exercise 2 - csbp view NOT a table (need to use SHOW FULL TABLES to see */
CREATE VIEW csbp AS
SELECT c.id AS custid, c.name AS custname, c.phone, b.id AS bookid, b.title, b.price, s.sdate, p.name AS publisher
FROM customer AS c
JOIN sale AS s ON c.id=s.custid
JOIN book AS b ON b.id=s.bookid
LEFT JOIN Publisher AS p ON p.id = b.pubid;

/* Exercise 3 - sort in an order */
SELECT c.name, s.sdate, b.title
FROM customer as c
    JOIN sale AS s ON c.id=s.custid
    JOIN book AS b ON b.id=bookid
ORDER BY s.sdate DESC;

/* Limiting number of rows */
SELECT c.name, s.sdate, b.title
FROM customer as c
    JOIN sale AS s ON c.id=s.custid
    JOIN book AS b ON b.id=bookid
ORDER BY s.sdate DESC
LIMIT 5

/* aggregating and grouping the output */
SELECT v.custname AVG(v.price)
FROM csbp AS v
GROUP BY v.custid;

/* Adding a condition to a group by */
SELECT c.name, COUNT(*)
FROM sale AS s
JOIN customer AS c
ON c.id=s.custid
GROUP BY c.id
HAVING COUNT (*)>2;

/* Adding a condition to a group by */
SELECT c.name, SUM(b.price) AS total_price
FROM sale as sale
JOIN book AS b ON b.id=s.bookid
JOIN customer AS c ON c.id=s.custid
GROUP BY c.id
HAVING SUM(b.price)>=50;