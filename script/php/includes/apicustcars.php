<?php
  // connect to the MySQL database with user root
  $pdo = new PDO('mysql:host=localhost;dbname=carcomp2026', 'root', '');
  // prepare a statement that will only select those cars that have been bought by customer with idn
  $statement = $pdo->prepare("SELECT DISTINCT cr.* FROM cars cr WHERE cr.boughtby_fk=:id ORDER BY cr.datebought desc, cr.price desc");
  // sanitize passed parameter contents before using them
  $id = filter_input(INPUT_GET, 'idn', FILTER_SANITIZE_NUMBER_INT);
  // bind all external parameters to the prepared statement then execute the prepared statement
  $statement->bindParam(':id', $id, PDO::PARAM_INT);
  $statement->execute();
  // get all of the records resulting from the SELECT query above as an array of associative arrays
  $rset = $statement->fetchAll (PDO::FETCH_ASSOC);
  // turn the array in to a JSON string and return it to the requestor on the client side
  echo json_encode($rset);
?>