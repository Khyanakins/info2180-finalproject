<?php
   include_once './script/php/includes/dataset-001.php'; // Include the dataset file to access $services and other variables

   // redirects in PHP must happen before any output is sent to the browser, including whitespace
   if (!isset($_REQUEST['filterkey']) || $_REQUEST['filterkey'] === '' || $_REQUEST['filterkey'] === null) {
      // Redirect to front page (adjust path as needed)
      header('Location: ./index.php');
      exit;  // very important: stop executing the rest of the script
   }
   $filterkey = $_REQUEST['filterkey'];
?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1" />
      <title>LIL Auto | About Us</title>
      <script>
         // Get the service list from PHP and parse it into a JavaScript object
         const services = <?= getServiceList(); ?>;
      </script>
      <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
      <script src="./jscript/main.js" defer></script>
      <link rel="stylesheet" href="./style/main.css" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
   </head>
   <body <?php echo getOnloadFunction(); ?>>
      <?php include './script/php/includes/header.php'; ?>
      <h1 class="content-title">LIL Auto | About Us</h1>
      <!-- Pargraph that goes in to great details about the business and its history which is focused around vehicle sales and services. -->
      <p>
         This website was created by Mr Laurie Ivor Leitch.<br/>
         The business is a leading automobile manufacturer with branches in most of the Caribbean isles, known for its innovative designs and high-quality vehicles. The company has a rich history of providing exceptional customer service and has built a reputation for reliability and trustworthiness in the automotive industry. With a wide range of vehicles to choose from, including sedans, SUVs, and hybrids, LIL Auto continues to meet the diverse needs of its customers while maintaining a commitment to sustainability and environmental responsibility.
      </p>
      <section id="services">
         <h2>Our Services</h2>
         <p>We offer a variety of services to meet your automotive needs:</p>
         <div id="service-items">
            <?php
            $newlist = filterBySubkey($services, $filterkey);
            foreach ($newlist as $srv => $desc) {
               echo "<div class=\"service-item\"><h4>" . htmlspecialchars($srv) . "</h4>";
               echo "<p>" . htmlspecialchars($desc) . "</p><br/></div>";
            }
            ?>
         </div>
      </section>
      <div id="hidstuff" style="visibility: hidden;">
         <p>
            This is a hidden paragraph that is not visible to users but can be seen in the source code.
         </p>
      </div>
      <?php include './script/php/includes/footer.php'; ?>
   </body>
</html>