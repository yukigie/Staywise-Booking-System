document.addEventListener("DOMContentLoaded", function() {

  // Get current date
  var currentDate = new Date();
  
  // Set default check-in date to current date
  var checkInInput = document.getElementById("check-in");
  
  // Set default check-out date to five days ahead
  var checkOutInput = document.getElementById("check-out");
  
  // Add event listeners
  checkInInput.addEventListener("change", calculateTotal);
  checkOutInput.addEventListener("change", calculateTotal);

  // Calculate total when page is loaded
  calculateTotal();

});

function calculateTotal() {
  var checkInDate = new Date(document.getElementById("check-in").value);
  var checkOutDate = new Date(document.getElementById("check-out").value);
  var cleaningFee = 1500; // Example cleaning fee
  var taxRate = 1000; // Example tax rate

  var timeDiff = Math.abs(checkOutDate.getTime() - checkInDate.getTime());
  var numOfNights = Math.ceil(timeDiff / (1000 * 3600 * 24));

  var basePricePerNight = parseInt(document.getElementById("PriceNight").textContent); // Get base price per night from element
  var initialPrice = basePricePerNight * numOfNights;
  var totalPrice = initialPrice;
  totalPrice += cleaningFee;
  totalPrice += taxRate;

  document.getElementById("NightTotal").innerHTML = basePricePerNight.toLocaleString() + " ×";
  document.getElementById("NumOfNights").innerHTML = numOfNights + " Nights";
  document.getElementById("total").innerHTML = initialPrice.toLocaleString();
  document.getElementById("Alltotal").innerHTML = totalPrice.toLocaleString();
 
}
