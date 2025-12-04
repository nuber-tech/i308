SELECT sdate FROM sale
where CustID IN 
(SELECT ID from customer where Name = 'Dan');

SELECT name 
FROM customer 
WHERE id NOT IN
    (SELECT s.CustID
    FROM sale AS s
    JOIN book AS b ON b.id=s.bookid
    WHERE b.title= 'Beginning Scheduling')

SELECT b.title
FROM book AS b
WHERE NOT EXISTS (
    SELECT *
    FROM sale AS sale
    JOIN customer AS c ON
c.id=s.CustID   
    WHERE b.id = t.bookid   
        AND c.name = 'Dan');