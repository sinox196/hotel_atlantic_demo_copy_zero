// Function to open the Add Reservation Panel
var detailpanel = document.getElementById("guestdetailpanel");

adduseropen = () => {
    detailpanel.style.display = "flex";
    // Trigger calculation to reset or set initial values
    if(typeof window.calculate === 'function') window.calculate();
}

adduserclose = () => {
    detailpanel.style.display = "none";
}

// Search bar logic for the Admin Table
const searchFun = () =>{
    let filter = document.getElementById('search_bar').value.toUpperCase();
    let myTable = document.getElementById("table-data");
    let tr = myTable.getElementsByTagName('tr');

    for(var i = 0; i< tr.length;i++){
        let td = tr[i].getElementsByTagName('td')[1]; // Search by Name column
        if(td){
            let textvalue = td.textContent || td.innerHTML;
            if(textvalue.toUpperCase().indexOf(filter) > -1){
                tr[i].style.display = "";
            }else{
                tr[i].style.display = "none";
            }
        }
    }
}

// --- DYNAMIC PRICING CALCULATION LOGIC ---

document.addEventListener('DOMContentLoaded', () => {
    // Select elements from the Admin Form
    const checkInInput = document.getElementById('cin');
    const checkOutInput = document.getElementById('cout');
    const roomTypeInput = document.getElementById('RoomType');
    const mealInput = document.getElementById('Meal');
    
    // Display Elements
    const numNightsDisplay = document.getElementById('numNights');
    const totalDisplay = document.getElementById('totalPrice');
    const submitBtn = document.getElementById('submitBtn');

    // Make calculate function global to access it from adduseropen
    window.calculate = function() {
        // Ensure inputs exist before trying to read values
        if (!checkInInput || !checkOutInput || !roomTypeInput || !mealInput) return;

        const cinVal = checkInInput.value;
        const coutVal = checkOutInput.value;
        const roomType = roomTypeInput.value;
        const meal = mealInput.value;

        // Basic Validation: Ensure dates are selected
        if (!cinVal || !coutVal) {
            updateDisplay(0, 0);
            toggleButton(false);
            return;
        }

        const d1 = new Date(cinVal);
        const d2 = new Date(coutVal);

        // Validation: Checkout must be after Checkin
        if (d2 <= d1) {
            if(totalDisplay) totalDisplay.textContent = "Invalid Dates";
            toggleButton(false);
            return;
        }

        // Calculate Nights
        const diffTime = Math.abs(d2 - d1);
        const nights = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        // Get Rate based on Room Type and Meal from global window.prices
        let rate = 0;
        if (window.prices && window.prices[roomType] && window.prices[roomType][meal]) {
            rate = window.prices[roomType][meal];
        } else {
            console.warn("Price not found for:", roomType, meal);
        }

        const total = nights * rate;

        // Update UI
        updateDisplay(nights, total);
        toggleButton(true);
    }

    function updateDisplay(nights, total) {
        if(numNightsDisplay) numNightsDisplay.textContent = nights;
        if(totalDisplay) totalDisplay.textContent = total.toFixed(2);
    }

    function toggleButton(enable) {
        if(submitBtn) {
            submitBtn.disabled = !enable;
            // Visual feedback for disabled state
            if(enable) {
                submitBtn.classList.remove('btn-secondary');
                submitBtn.classList.add('btn-success');
                submitBtn.style.cursor = "pointer";
            } else {
                submitBtn.classList.remove('btn-success');
                submitBtn.classList.add('btn-secondary');
                submitBtn.style.cursor = "not-allowed";
            }
        }
    }

    // Attach Listeners to trigger calculation on any change
    if(checkInInput) checkInInput.addEventListener('change', window.calculate);
    if(checkOutInput) checkOutInput.addEventListener('change', window.calculate);
    if(roomTypeInput) roomTypeInput.addEventListener('change', window.calculate);
    if(mealInput) mealInput.addEventListener('change', window.calculate);
});