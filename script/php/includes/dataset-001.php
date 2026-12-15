<?php
   $tme = date("Y-m-d H:i:s");
   $owner = "Mr. Laurie Ivor Leitch";
   $email = "laurie.leitch@gmail.com";
   // list of website pages that will have an area to load featured vehilce lists
   $featureListPages = array("index.php", "catalog.php");
   // list of 20 vehicle purchases via this platform in an array of associative arrays, each with keys for: customer name, date bought, year, make and model of vehicle bought, and total price paid for the vehicle.
   $purchases = array (
      array("customer" => "John Doe", "date" => "2024-01-15", "year" => 2024, "vehicle" => "Yantuu Fever II", "price" => 35000),
      array("customer" => "Jane Smith", "date" => "2024-02-20", "year" => 2024, "vehicle" => "Germut Tripper 6", "price" => 28000),
      array("customer" => "Alice Johnson", "date" => "2024-03-05", "year" => 2024, "vehicle" => "Marjuana Long", "price" => 40000),
      array("customer" => "Bob Brown", "date" => "2024-04-10", "year" => 2024, "vehicle" => "Griptron Loader", "price" => 32000),
      array("customer" => "Charlie Davis", "date" => "2025-05-15", "year" => 2024, "vehicle" => "Yantuu Fever I", "price" => 30000),
      array("customer" => "Diana Evans", "date" => "2024-06-20", "year" => 2024, "vehicle" => "Gerreon Freedom", "price" => 27000),
      array("customer" => "Ethan Foster", "date" => "2024-07-25", "year" => 2024, "vehicle" => "Gerreon Camel", "price" => 29000),
      array("customer" => "Fiona Green", "date" => "2026-08-30", "year" => 2024, "vehicle" => "Gerreon XR-320", "price" => 31000),
      array("customer" => "George Harris", "date" => "2024-09-05", "year" => 2024, "vehicle" => "Yantuu Fever II", "price" => 35000),
      array("customer" => "Hannah Ingram", "date" => "2024-10-10", "year" => 2024, "vehicle" => "Germut Tripper 6", "price" => 28000),
      array("customer" => "Ian Jackson", "date" => "2024-11-15", "year" => 2024, "vehicle" => "Marjuana Long", "price" => 40000),
      array("customer" => "Julia King", "date" => "2024-12-20", "year" => 2024, "vehicle" => "Griptron Loader", "price" => 32000),
      array("customer" => "Kevin Lee", "date" => "2025-01-25", "year" => 2025, "vehicle" => "Yantuu Fever I", "price" => 30000),
      array("customer" => "Laura Martinez", "date" => "2025-02-28", "year" => 2025, "vehicle" => "Gerreon Freedom", "price" => 27000),
      array("customer" => "Michael Nelson", "date" => "2025-03-05", "year" => 2024, "vehicle" => "Gerreon Camel", "price" => 29000),
      array("customer" => "Nina Owens", "date" => "2025-04-10", "year" => 2026, "vehicle" => "Gerreon XR-320", "price" => 31000),
      array("customer" => "Oliver Parker", "date" => "2025-05-15", "year" => 2024, "vehicle" => "Yantuu Fever II", "price" => 35000),
      array("customer" => "Paula Quinn", "date" => "2025-06-20", "year" => 2026, "vehicle" => "Germut Tripper 6", "price"=> 28000),
      array("customer" => "Quentin Roberts", "date" => "2025-07-25", "year" => 2025, "vehicle" => "Marjuana Long", "price" => 40000),
      array("customer" => "Rachel Scott", "date" => "2025-08-30", "year" => 2024, "vehicle" => "Griptron Loader", "price" => 32000)
   );
   // list of all vehicles currently in the catalog at the business. Each vehicle is represented as an associative array with keys for name, year, type, and imgloc (image location).
   $vehiclelst = array (
      array("name" => "Yantuu Fever II", "year" => 2026, "type" => ["wagon", "vehicle", "diesel","hatchback", "awd"], "imgloc" => "./images/model-02.png"),
      array("name" => "Germut Tripper 6", "year" => 2024, "type" => ["wagon", "vehicle", "gas", "hatchback", "front-wheel drive"], "imgloc" => "./images/model-01.png"),
      array("name" => "Marjuana Long", "year" => 2027, "type" => ["suv", "vehicle", "awd", "diesel"], "imgloc" => "./images/model-03.png"),
      array("name" => "Griptron Loader", "year" => 2026, "type" => ["crossover", "suv","vehicle", "4wd"], "imgloc" => "./images/model-05.png"),
      array("name" => "Yantuu Fever I", "year" => 2027, "type" => ["sedan", "vehicle", "gas", "front-wheel drive"], "imgloc" => "./images/model-04.png"),
      array("name" => "Gerreon Freedom", "year" => 2025, "type" => ["sedan", "vehicle", "gas", "hatchback"], "imgloc" => "./images/model-07.jpg"),
      array("name" => "Gerreon Camel", "year" => 2027, "type" => ["sedan", "vehicle", "compact", "hybrid"], "imgloc" => "./images/model-06.png"),
      array("name" => "Gerreon XR-320", "year" => 2026, "type" => ["jeep", "vehicle", "compact", "4wd", "convertible", "hybrid"], "imgloc" => "./images/model-08.png")
   );
   // initialize a list of vehicle services for an automobile retail company. Each service is represented as a key-value pair, where the key is the service name and the value is a description of the service.
   $services = array( 
      "Oil Change" => "Regular oil changes to keep your engine running smoothly.",
      "Tire Rotation" => "Rotating your tires to ensure even wear and extend their lifespan.",
      "Brake Inspection" => "Checking your brakes for safety and performance.",
      "Battery Replacement" => "Replacing old or weak batteries to prevent starting issues.",
      "Wheel Alignment" => "Aligning your wheels for better handling and tire longevity.", 
      "3 Month Insurance" => "Providing short-term insurance coverage for your vehicle.",
      "Car Wash" => "Professional car wash services to keep your vehicle looking its best.", 
      "Detailing" => "Comprehensive detailing services to clean and protect your vehicle's interior and exterior.",
      "Roadside Assistance" => "24/7 roadside assistance for emergencies like flat tires or lockouts.",
      "Vehicle Inspection" => "Thorough inspections to ensure your vehicle meets safety and emissions standards.", 
      "Custom Modifications" => "Personalizing your vehicle with custom modifications and upgrades.", 
      "Performance Tuning" => "Optimizing your vehicle's performance for better speed and handling.",
      "Fleet Services" => "Specialized services for businesses with multiple vehicles."
   );
   // function that returns the list of cars as an Array of Objects to be embedded in my JavaScript code for the front end. Each car is represented as an object with properties for name, year, type, and imgloc.
   function getVehicleList() {
      global $vehiclelst; // Access the global variable $vehiclelst
      return json_encode($vehiclelst); // Convert the array to JSON format for JavaScript
   }
   // function that returns the associative array of services as a string to be embedded in my JavaScript code for the front end. Each service is represented as a key-value pair, where the key is the service name and the value is a description of the service.
   function getServiceList() {
      global $services; // Access the global variable $services
      return json_encode($services); // Convert the associative array to JSON format for JavaScript
   }
   // function that returns the list of purchases as an Array of Objects to be embedded in my JavaScript code for the front end. Each purchase is represented as an object with properties for customer, date, year, vehicle, and price.
   function getPurchaseList() {
      global $purchases; // Access the global variable $purchases
      return json_encode($purchases); // Convert the array to JSON format for JavaScript
   }
   // function that returns an onload function call for the body element if the current page is in the list of pages that should have a featured vehicle list. Otherwise, it returns an empty string.
   function getOnloadFunction() {
      global $featureListPages; // Access the global variable $featureListPages
      $currentPage = basename($_SERVER['PHP_SELF']); // Get the current page name
      if (in_array($currentPage, $featureListPages)) {
         return 'onload="getTopNModels(models, 4)"'; // Return the onload function call if the current page is in the list
      }
      return ''; // Return an empty string if the current page is not in the list
   }
   // Function: normalize to lowercase, then filter on "subkey"
   function filterBySubkey(array $input, string $needle = 'subkey'): array
   {
      // 1. Lowercase all keys
      $lowerKeys = array_change_key_case($input, CASE_LOWER);
      // 2. Lowercase all scalar values (strings, numbers).
      //    If a value is not scalar (e.g. array/object), we leave it as-is here.
      $normalized = array_map(function ($value) {
         if (is_string($value)) {
               return mb_strtolower($value);
         }
         if (is_int($value) || is_float($value)) {
               // Convert numbers to string then lowercase (harmless), or just return as-is.
               return $value; // leave numbers unchanged
         }
         return $value;
      }, $lowerKeys);
      // 3. Filter: keep only those entries whose key or value
      //    contains the substring "subkey" (case-insensitive, but
      //    we already normalized to lowercase).
      $needle = mb_strtolower($needle);
      $filtered = array_filter(
         $normalized,
         function ($value, $key) use ($needle) {
               // Normalize key/value to string for the search
               $keyStr   = (string)$key;
               $valueStr = is_scalar($value) ? (string)$value : '';
               return (
                  mb_strpos($keyStr, $needle) !== false ||
                  mb_strpos($valueStr, $needle) !== false
               );
         },
         ARRAY_FILTER_USE_BOTH
      );
      // 4. Return the filtered array
      return $filtered;
   }
?>