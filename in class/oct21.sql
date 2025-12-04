
SELECT m.item_name, e.fname, e.lname, om.odate
FROM menu as m
JOIN order_detail as od ON m.id=od.menuid
JOIN order_main as om ON od.orderid=om.id
JOIN employee as e ON om.empid=e.id

/* BIG DATA WHAT SOLD */
SELECT m.item_name, SUM(od.qty), SUM(m.price * od.qty)
FROM order_main as o
JOIN order_detail as od ON od.orderid=o.id
JOIN menu as m ON od.menuid = m.id
WHERE o.odate = '2003-11-08'
GROUP BY m.id;

/* Limit results to items that brought in more than $300 */
SELECT m.item_name as item, SUM(od.qty) as quantity,
SUM(od.qty * m.price) AS amount
FROM order_main as o
JOIN order_detail as od ON od.orderid=o.id
JOIN menu AS m ON od.menuid = m.id
WHERE o.odate = '2003-11-08'
    GROUP BY m.id
ORDER BY amount DESC
LIMIT 10;

/* WHODUNNIT */
SELECT CONCAT(e.fname,'', e.lname) AS fullname, es.role
FROM employee AS e
    JOIN emp_shift AS es ON e.id=es.empid
    JOIN order_main AS om ON om.date = es.wdate
        AND om.time_in BETWEEN es.time_in AND es.time_out
WHERE ; 

/* WHODUNNIT JUST US */
SELECT DISTINCT CONCAT(e.fname,'',e.lname) AS fullname, es.wdate
AS date
FROM employee AS e
    JOIN emp_shift AS es ON e.id=es.empid
WHERE es.wdate BETWEEN '2010-05-1' AND '2010-07-31'