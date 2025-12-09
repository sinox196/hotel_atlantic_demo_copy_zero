document.addEventListener('DOMContentLoaded', () => {
    const checkInDate = document.getElementById('checkInDate');
    const checkOutDate = document.getElementById('checkOutDate');
    const mealOptions = document.querySelectorAll('.meal-option');
    const lunchOptions = document.querySelectorAll('.lunch-option'); 
    
    const rawRoomType = document.getElementById('displayRoomType') ? document.getElementById('displayRoomType').innerText : 'Suite';
    const displayRoomType = rawRoomType.trim();

    const numNightsSpan = document.getElementById('numNights');
    const rateDisplaySpan = document.getElementById('rateDisplay');
    const lunchTotalDisplay = document.getElementById('lunchTotalDisplay'); 
    const finalTotalSpan = document.getElementById('finalTotal');
    const reserveButton = document.getElementById('reserveButton');

    const bookingForm = document.getElementById('bookingForm');
    const formCheckIn = document.getElementById('formCheckIn');
    const formCheckOut = document.getElementById('formCheckOut');
    const formNumNights = document.getElementById('formNumNights');
    const formFinalTotal = document.getElementById('formFinalTotal');
    const formMealPlan = document.getElementById('formMealPlan');
    const formSelectedLunch = document.getElementById('formSelectedLunch'); 
    const formLunchTotal = document.getElementById('formLunchTotal'); 

    // Use global pricing variable
    if (typeof window.pricing === 'undefined') {
        console.error("Pricing data not loaded.");
        var pricing = {}; 
    } else {
        var pricing = window.pricing;
    }

    const today = new Date().toISOString().split('T')[0];
    if (checkInDate) {
        checkInDate.setAttribute('min', today);
        checkOutDate.setAttribute('min', today);
    }

    function calculatePrice() {
        const checkIn = checkInDate.value;
        const checkOut = checkOutDate.value;
        
        let selectedMeal = 'Logement Simple';
        mealOptions.forEach(option => { if (option.checked) selectedMeal = option.value; });

        let lunchCostPerDay = 0;
        let selectedLunchNames = [];
        lunchOptions.forEach(opt => {
            if (opt.checked) {
                lunchCostPerDay += parseFloat(opt.getAttribute('data-price'));
                selectedLunchNames.push(opt.value);
            }
        });

        if (!checkIn || !checkOut) {
            resetDisplay();
            return;
        }

        const date1 = new Date(checkIn);
        const date2 = new Date(checkOut);
        
        if (date2 <= date1) {
            resetDisplay();
            return;
        }

        const diffTime = Math.abs(date2 - date1);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        let rate = 0;
        if (pricing[displayRoomType] && pricing[displayRoomType][selectedMeal]) {
            rate = pricing[displayRoomType][selectedMeal];
        }

        const totalLunchCost = lunchCostPerDay * diffDays;
        const roomCost = rate * diffDays;
        const total = roomCost + totalLunchCost;

        if (numNightsSpan) numNightsSpan.textContent = diffDays;
        if (rateDisplaySpan) rateDisplaySpan.textContent = rate.toFixed(2);
        if (lunchTotalDisplay) lunchTotalDisplay.textContent = totalLunchCost.toFixed(2);
        if (finalTotalSpan) finalTotalSpan.textContent = total.toFixed(2);
        
        if (reserveButton) reserveButton.disabled = false;

        if (formCheckIn) formCheckIn.value = checkIn;
        if (formCheckOut) formCheckOut.value = checkOut;
        if (formNumNights) formNumNights.value = diffDays;
        if (formMealPlan) formMealPlan.value = selectedMeal;
        if (formSelectedLunch) formSelectedLunch.value = selectedLunchNames.join(', ');
        if (formLunchTotal) formLunchTotal.value = totalLunchCost.toFixed(2);
        if (formFinalTotal) formFinalTotal.value = total.toFixed(2);
    }

    function resetDisplay() {
        if (numNightsSpan) numNightsSpan.textContent = '0';
        if (rateDisplaySpan) rateDisplaySpan.textContent = '...';
        if (lunchTotalDisplay) lunchTotalDisplay.textContent = '0.00';
        if (finalTotalSpan) finalTotalSpan.textContent = '0.00';
        if (reserveButton) reserveButton.disabled = true;
    }

    if (checkInDate) {
        checkInDate.addEventListener('change', () => {
            if (checkInDate.value) {
                const nextDay = new Date(checkInDate.value);
                nextDay.setDate(nextDay.getDate() + 1);
                checkOutDate.setAttribute('min', nextDay.toISOString().split('T')[0]);
                if (checkOutDate.value && new Date(checkOutDate.value) <= new Date(checkInDate.value)) {
                    checkOutDate.value = "";
                }
            }
            calculatePrice();
        });
    }
    
    if (checkOutDate) checkOutDate.addEventListener('change', calculatePrice);
    mealOptions.forEach(opt => opt.addEventListener('change', calculatePrice));
    lunchOptions.forEach(opt => opt.addEventListener('change', calculatePrice));

    if (reserveButton) {
        reserveButton.addEventListener('click', () => {
            if (!reserveButton.disabled) {
                bookingForm.submit();
            }
        });
    }
});