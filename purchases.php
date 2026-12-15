<?php
   include_once './script/php/includes/dataset-001.php'; // Include the dataset file to access $services and other variables
?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1" />
      <title>LIL Auto | 2026</title>
      <script>
         // Get the vehicle list from PHP and parse it into a JavaScript object
         const models = <?= getVehicleList(); ?>;
      </script>
      <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
      <script src="./jscript/main.js" defer></script>
      <link rel="stylesheet" href="./style/main.css" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous" />
   </head>
   <body <?php echo getOnloadFunction(); ?>>
      <?php include './script/php/includes/header.php'; ?>
      <h1 class="content-title">Purchases Made up to 2026</h1>
      <p>Introduction:<br/>
      This is a list of all purchases made up to the year 2026.</p>
      <section id="purchases">
         <h2>Tabular List of Purchases</h2>
         <!-- a table that lists all purchases made up to the year 2026, with columns for customer, date, year, vehicle, and price. -->
         <table id="purchase-table" class="table w-100 table-striped table-hover table-bordered">
            <thead class="thead-dark">
               <tr>
                  <th>Customer</th>
                  <th>Date</th>
                  <th>Year</th>
                  <th>Vehicle</th>
                  <th>Price</th>
               </tr>
            </thead>
            <tbody id="purchase-table-body">
               <tr>
                  <td>John Doe</td>
                  <td>2026-01-15</td>
                  <td>2026</td>
                  <td>SUV</td>
                  <td>$30,000</td>
               </tr>
               <tr>
                  <td>Jane Smith</td>
                  <td>2026-02-20</td>
                  <td>2026</td>
                  <td>Sedan</td>
                  <td>$25,000</td>
               </tr>
               <tr>
                  <td>Bob Johnson</td>
                  <td>2026-03-10</td>
                  <td>2026</td>
                  <td>Compact</td>
                  <td>$20,000</td>
               </tr>
               <tr>
                  <td>Alice Williams</td>
                  <td>2026-04-05</td>
                  <td>2026</td>
                  <td>Wagon</td>
                  <td>$28,000</td>
               </tr>
            </tbody>
         </table>
      </section>
   </body>
</html>
