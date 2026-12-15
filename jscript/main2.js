// whenever the page fully loads
$(document).ready(function() {
   // attempt to use the GET method
   $.ajax("./script/php/includes/apicustbought.php")
   .done(function(result) {
      // change the data from the server in to JavaScript readable array of objects
      customers = JSON.parse(result);
      // start the string for my new select element
      var strOutput = '';
      // go through the array of objects: customers treating each customer therein as cust
      customers.forEach(function (cust) {
         // generate an option element for each customer cust ensuring that their value is their idn
         strOutput += '<option value="' + cust['idn'] + '">';
         strOutput += cust['lastname'] + ", " + cust['firstname'] + "&nbsp;" + cust['middlename'].substr(0,1) + ".";
         strOutput += '</option>';
      });
      // add the new string a the innerHTML contents to the lst-customers element
      $("#lst-customers").html(strOutput);
   })
   .fail(function(result) {
      window.alert("An error has occurred.");
   });
   // whenever someone changes the value of the customer drop-down list
   $("#lst-customers").on("change", function() {
      // first attempt to get the value from the currently selected drop-down select element
      var selVal = $(this).val();
      // stop this process if there is no value currently selected
      if (!selVal) return;
      // clear out all existing cars before adding new ones to the container element
      $("#cars").html('');
      // make an ajax request with the POST method to ./script/php/includes/apicustcars.php
      $.ajax({
         url: "./script/php/includes/apicustcars.php", 
         method: 'GET', 
         data: {
            idn: selVal
         }
      })
      .done(function(result) {
         // whenever completed,
         // change the data from a response string to JavaScript array of objects
         let cars = JSON.parse(result);
         // go through each car within the list of cars identifying each one as cr
         cars.forEach(function (cr) {
            // format the currency for presentability
            let curr_curr = cr.price.toLocaleString('en-US', {
               style: 'currency',
               currency: 'USD'
            });
            // create a new div element for each cr
            var crcard = $(`<div class="car-card ${cr.vehicletype}"></div>`);
            // add contents to the new car div element
            crcard.html(`<span class="year">Year: ${cr.year}</span><br/>
               <span class="make">Make: ${cr.make}</span><br/>
               <span class="model">Model: ${cr.model}</span><br/>
               <span class="colour">Colour: ${cr.colour}</span><br/>
               <span class="vtype">Vehicle Type: ${cr.vehicletype}</span><br/>
               <span class="price">Listing Price: US ${curr_curr}</span><br/>
               <span class="boughton">Date Bought: ${cr.datebought}</span>`
               );
            // append the new car card to the existing car listing container
            $("#cars").append(crcard);
         });
      })
      .fail(function(jqXHR, textStatus, errorThrown) {
         // let the console know of the error that occurred
         console.error('AJAX failed. Error: ', textStatus, errorThrown);
      });
   });
});