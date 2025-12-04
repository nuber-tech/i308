QUERY 1: 
SELECT CONCAT(R.fname, ' ', R.lname) AS "Name", M.joined_date, T.tname AS team_name
FROM B_rider R
JOIN B_member AS M ON R.id = M.rider_id
JOIN B_team AS T ON M.team_id = T.id
WHERE M.joined_date < '2000-01-01'
ORDER BY M.joined_date;

QUERY 2: /*NOT SAME OUTPUT CHECK THIS*/
SELECT R.race_year, Rs.ev_name AS event, R.weather
FROM B_race AS R
JOIN B_results AS Rs ON R.id = Rs.race_id
WHERE R.weather = 'windy' OR R.weather = 'Light Rain' OR R.weather = 'Heavy Rain'
ORDER BY R.race_year;

QUERY 3: 
SELECT R.race_year, T.tname AS team_name, Rs.fin_time AS finish_time
FROM B_race AS R
JOIN B_results AS Rs ON R.id = Rs.race_id
JOIN B_team AS T ON Rs.team_id = T.id
WHERE Rs.ev_name = 'Little 500' AND R.race_year >= 2000
ORDER BY Rs.fin_time ASC;

QUERY 4: 
 /*NOT SAME OUTPUT CHECK THIS*/
SELECT T.tname AS team_name, CONCAT(R.fname, ' ', R.lname) AS Full_Name, R.hometown
FROM B_rider AS R
JOIN B_member AS M ON R.id = M.rider_id
JOIN B_team T ON M.team_id = T.id
WHERE R.hometown LIKE '%Indiana%';


QUERY 5: 
SELECT R.race_year, T.tname AS team_name, Rs.finish
FROM B_race AS R
JOIN B_results AS Rs ON R.id = Rs.race_id
JOIN B_team AS T ON Rs.team_id = T.id
WHERE Rs.ev_name = 'Little 500' AND R.race_year >= 1975 AND Rs.finish IN (1, 2, 3) 
ORDER BY Rs.finish AND team_name;

QUERY 6: 
 /* Date is messed up here */
SELECT CONCAT(r.fname, ' ', r.lname) AS full_name, r.gender, r.dob, FLOOR(DATEDIFF(CURRENT_DATE(), r.dob)/365) as current_age, t.tname, mem.joined_date
from B_rider as r
join B_member as mem on r.id=mem.rider_id
join B_team as t on t.id=mem.team_id
WHERE mem.leave_date IS NULL
ORDER BY r.lname ASC;

QUERY 7: 
SELECT CONCAT(r.fname, ' ', r.lname) AS full_name, t.tname, FLOOR(DATEDIFF(CURRENT_DATE(), mem.joined_date)/365) as years_riding
from B_rider as r
join B_member as mem on r.id=mem.rider_id
join B_team as t on t.id=mem.team_id
WHERE mem.leave_date IS NULL
ORDER BY years_riding DESC;