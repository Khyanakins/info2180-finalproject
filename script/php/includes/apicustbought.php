<?php
  // connect to the MySQL database with user root
  $pdo = new PDO('mysql:host=localhost;dbname=carcomp2026', 'root', '');
  // generate a statement that will only select those customers who have bought one or more cars
  $statement = $pdo->query("SELECT DISTINCT cs.idn, cs.lastname, cs.firstname, cs.middlename FROM customers cs INNER JOIN cars cr ON cs.idn=cr.boughtby_fk ORDER BY cs.lastname asc, cs.firstname asc, cs.idn");
  // get all of the records resulting from the SELECT query above as an array of associative arrays
  $rset = $statement->fetchAll (PDO::FETCH_ASSOC);
  // turn the array in to a JSON string and return it to the requestor on the client side
  echo json_encode($rset);
?>