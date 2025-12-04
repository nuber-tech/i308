find dates that book costing more than $15 was bought
first look at tables using view tables;

SELECT b.ID FROM book AS b WHERE b.price > 15;

SELECT s.sdate FROM sale AS s 
WHERE s.bookID IN (SELECT b.ID FROM book AS b WHERE b.price > 15);

customers who never bought a book over $15
SELECT s.custID FROM sale AS s 
WHERE s.bookID NOT IN (SELECT b.ID FROM book AS b WHERE b.price > 15);


