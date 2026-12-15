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
   </head>
   <body <?php echo getOnloadFunction(); ?>>
      <?php include './script/php/includes/header.php'; ?>
      <h1 class="content-title">Welcome to LIL Auto's web space.</h1>
      <p>Introduction:<br/>
      LIL Auto is a leading automobile manufacturer with branches in most of the Caribbean isles, known for its innovative designs and high-quality vehicles.</p>
      <section id="products">
         <h2>My Products</h2>
         <p>Check out these new automobile lines for the islands!</p>
         <p>
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
         </p>
         <p>
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
         </p>
         <div>
            <form id="vehicle-form" onsubmit="return false;">
               <label for="typesel">Select Vehicle Type:</label>
               <select id="typesel" name="typesel">
                  <option value="vehicle">Vehicles</option>
                  <option value="suv">SUV</option>
                  <option value="sedan">Sedan</option>
                  <option value="compact">Compact</option>
                  <option value="wagon">Wagon</option>
                  <option value="hatchback">Hatchback</option>
                  <option value="hybrid">Hybrid</option>
               </select>
               <button type="button" class="btn" onclick="renderVehicleCards(models)">Click me to see vehicles</button>
               <button type="button" class="btn" onmouseover="highlightModels('.model')" onmouseout="clearHighlight('.model')">Highlight Vehicles</button>
               <button type="button" class="btn" id="toggle-featured">Toggle Featured</button><br/><br/>
               Or Highlight vehicles by searching: <input type="text" id="search-input" placeholder="Search vehicles..." />
            </form>
         </div>
         <div id="product-line"></div>
      </section>
      <section id="contactus">
         <h2>Contact Us</h2>
            <form class="contact-form" action="#" method="post">
               <div class="form-row">
                  <label for="name">Full Name</label>
                  <input id="name" name="name" type="text" placeholder="Your full name" required />
               </div>
               <div class="form-row">
                  <label for="email">University Email</label>
                  <input id="email" name="email" type="email" placeholder="you@university.edu" required />
               </div>
               <div class="form-row">
                  <label for="role">I am a...</label>
                  <select id="role" name="role" size="1">
                     <option value="undergrad">Undergraduate student</option>
                     <option value="postgrad">Postgraduate student</option>
                     <option value="staff">University staff</option>
                  </select>
               </div>
               <div class="form-row">
                  <label for="message">Message</label>
                  <textarea id="message" name="message" rows="4"
                              placeholder="How can we help you?"></textarea>
               </div>
               <div class="form-row form-actions">
                  <button type="submit" class="btn primary">Send Message</button>
                  <button type="reset" class="btn secondary">Clear</button>
               </div>
            </form>
      </section>
      <?php include './script/php/includes/footer.php';?>
   </body>
</html>