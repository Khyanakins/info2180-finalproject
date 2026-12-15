$(document).ready(function() {
   fetch('http://localhost/info2180202610/script/php/includes/apiservices.php')
  .then(response => response.text())
  .then(data => {
      // parse the data into a list of services
      const newlist = JSON.parse(data);
      // go through each service in the list to disply in the browser
      let serviceDiv = document.getElementById('services');
      if (serviceDiv) {
         newlist.forEach(service => {
            // create a new div for each service
            serviceDiv.appendChild(document.createElement('div')).textContent = service.name + ' - ' + service.description;
         });
      }
  })
  .catch(error => {console.log(error);});
});

// function that will show the top N items from a list of vehicles where N and the list are sent as parameters to the function. The function will return an array of the top N items from the list.
function getTopNModels(vehicleArray, N) {
   const modelslst = vehicleArray.slice(0, N);
   // Render the filtered models
   renderVehicleCards(modelslst);
   return modelslst;
}

// set up function to be triggered whenever the select element changes
const typeSelect = document.getElementById("typesel");
typeSelect.onchange = function() {
   // Get the selected value
   var selectedType = this.value;
   // Filter models based on the selected type
   var filteredModels = models.filter(function(model) {
      return model.type.includes(selectedType);
   });
   // Render the filtered models
   renderVehicleCards(filteredModels);
};

// use add listener to toggle-featured button so that it toggles the first and second models as features whenever clicked
const toggleFeaturedButton = document.getElementById("toggle-featured");
toggleFeaturedButton.addEventListener("click", function() {
   toggleFeatured(".model:nth-child(-n + 2)");
});

// use add listener arrow function to search contents of vehicles and highlight the vehicles that match the search term
const searchInput = document.getElementById("search-input");
searchInput.addEventListener("input", (event) => {
   const searchTerm = event.target.value.toLowerCase();
   const modelCards = document.querySelectorAll(".model");
   modelCards.forEach((card) => {
      const modelName = card.innerHTML.toLowerCase(); //card.querySelector("span").textContent.toLowerCase();
      if (modelName.includes(searchTerm)) {
         card.classList.add("highlight");
      } else {
         card.classList.remove("highlight");
      }
   });
});

// Select all elements with a specific value: val for the selector
function getAllModels(val) {
   return document.querySelectorAll(val);
}

// ADD a class (e.g. "highlight") to all selected models
function highlightModels(val) {
   var models = getAllModels(val);
   models.forEach(function(el) {
      el.classList.add("highlight");
   });
}

// REMOVE a class from all selected models
function clearHighlight(val) {
   var models = getAllModels(val);
   models.forEach(function(el) {
      el.classList.remove("highlight");
   });
}

// TOGGLE a class on all selected models
function toggleFeatured(val) {
   var models = getAllModels(val);
   models.forEach(function(el) {
      el.classList.toggle("featured");
   });
}

// adds all classes in array parameter lstClasses to parameter object el
function addClasses(el, lstClasses) {
   lstClasses.forEach(function(cls) {
      el.classList.add(cls);
   });
}

// Renders vehicle cards based on the provided array of vehicle objects
function renderVehicleCards(vehicleArray) {
   // 1. Get the container div
   var container = document.getElementById("product-line");
   if (!container) {
      console.error("Container element with id 'product-line' not found.");
      return;
   }
   // 2. Clear all existing children
   container.innerHTML = "";
   // 3. Loop through the array and create cards
   for (var i = (vehicleArray.length-1); i >= 0; i--) {
      var vehicle = vehicleArray[i];
      // Create the card div
      var card = document.createElement("div");
      card.className = "model";
      // Create the image element
      var img = document.createElement("img");
      img.src = vehicle.imgloc;
      img.alt = vehicle.name;
      // Create the title element
      var title = document.createElement("span");
      title.textContent = vehicle.name;
      // Create a new line element
      var lineBreak1 = document.createElement("br");
      var lineBreak2 = document.createElement("br");
      // Create the year element
      var year = document.createElement("span");
      year.textContent = "Year: " + vehicle.year;
      // Create the types element
      var types = document.createElement("span");
      types.className = "vehicle-types";
      types.textContent = "Types: " + vehicle.type.join(", ");
      // Append image and title to the card
      card.appendChild(img);
      card.appendChild(title);
      card.appendChild(lineBreak1);
      card.appendChild(year);
      card.appendChild(lineBreak2);
      card.appendChild(types);
      // Append the card to the container
      container.appendChild(card);
   }
}
