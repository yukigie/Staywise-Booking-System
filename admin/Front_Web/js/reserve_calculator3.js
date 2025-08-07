$(document).ready(function() {
    const unavailableDates = <?php echo json_encode($unavailableDates); ?>;

    function disableUnavailableDates(date) {
        for (let range of unavailableDates) {
            let start = new Date(range.start);
            let end = new Date(range.end);

            if (date >= start && date <= end) {
                return [false, '', 'Unavailable'];
            }
        }
        return [true, '', ''];
    }

    function calculateTotal() {
        var checkInDate = new Date($('#check-in').val());
        var checkOutDate = new Date($('#check-out').val());
        var cleaningFee = 1500; // Example cleaning fee
        var taxRate = 1500; // Example tax rate

        var timeDiff = Math.abs(checkOutDate.getTime() - checkInDate.getTime());
        var numOfNights = Math.ceil(timeDiff / (1000 * 3600 * 24));

        var basePricePerNight = parseInt($('#PriceNight').text()); // Get base price per night from element
        var initialPrice = basePricePerNight * numOfNights;
        var totalPrice = initialPrice;
        totalPrice += cleaningFee;
        totalPrice += taxRate;

        $('#NightTotal').text(basePricePerNight.toLocaleString() + " ×");
        $('#NumOfNights').text(numOfNights + " Nights");
        $('#total').text(initialPrice.toLocaleString());
        $('#Alltotal').text(totalPrice.toLocaleString());
    }

    // Initialize datepickers
    $('#check-in').datepicker({
        minDate: new Date(),
        beforeShowDay: disableUnavailableDates,
        onSelect: function(dateText) {
            let minDate = new Date(dateText);
            minDate.setDate(minDate.getDate() + 1);
            $('#check-out').datepicker('option', 'minDate', minDate);
            calculateTotal();
        }
    });

    $('#check-out').datepicker({
        minDate: new Date(),
        beforeShowDay: disableUnavailableDates,
        onSelect: calculateTotal
    });

    // Get current date
    var currentDate = new Date();
    // Set default check-in date to current date
    var checkInDate = currentDate.toISOString().split('T')[0];
    $('#check-in').val(checkInDate);

    // Set default check-out date to five days ahead
    var checkOutDate = new Date(currentDate);
    checkOutDate.setDate(checkOutDate.getDate() + 5);
    var checkOutDateString = checkOutDate.toISOString().split('T')[0];
    $('#check-out').val(checkOutDateString);

    // Calculate total when page is loaded
    calculateTotal();
});