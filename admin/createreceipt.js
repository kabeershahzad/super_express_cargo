document.addEventListener("DOMContentLoaded", function () {
  const weightInput = document.getElementById("weight");
  const rateInput = document.getElementById("rate");
  const localChargesInput = document.getElementById("local-charges");
  const packingInput = document.getElementById("packing");
  const totalAmountInput = document.getElementById("total-amount");

  // Focus on the "Shipper Name" input field
  const shipperNameInput = document.getElementById("shipper-name");
  if (shipperNameInput) {
    shipperNameInput.focus();
  }

  // Add event listeners to the necessary fields
  weightInput.addEventListener("input", calculateTotalAmount);
  rateInput.addEventListener("input", calculateTotalAmount);
  localChargesInput.addEventListener("input", calculateTotalAmount);
  packingInput.addEventListener("input", calculateTotalAmount);

  // Set sessionStorage values if available
  var city_select = sessionStorage.getItem("city_select") || "";
  if (city_select) {
    document.getElementById("destination").value = city_select;
  }

  var date_select = sessionStorage.getItem("date_select") || "";
  if (date_select) {
    document.getElementById("date").value = date_select;
  }

  function calculateTotalAmount() {
    const weight = parseFloat(weightInput.value) || 0;
    const rate = parseFloat(rateInput.value) || 0;
    const localCharges = parseFloat(localChargesInput.value) || 0;
    const packing = parseFloat(packingInput.value) || 0;

    const totalAmount = weight * rate + localCharges + packing;
    totalAmountInput.value = totalAmount.toFixed(0);
  }

  // Handle receipt number update based on destination
  const destinationSelect = document.getElementById("destination");
const receiptInput = document.getElementById("receipt");

destinationSelect.addEventListener("change", updateReceiptNumber);

function updateReceiptNumber() {
    const destinationValue = destinationSelect.value;
    if (!destinationValue) return;

    generateUniqueReceipt(destinationValue);
}

function generateUniqueReceipt(destination) {
    const randomNumber = generateRandomNumber(7);
    const receiptNumber = `SUPER-${randomNumber}-${destination}`;

    // Now check if receipt number already exists
    fetch('check_receipt.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `receipt_no=${encodeURIComponent(receiptNumber)}`
    })
    .then(response => response.text())
    .then(data => {
        if (data.trim() === 'exists') {
            // If exists, generate again
            generateUniqueReceipt(destination);
        } else {
            // If does not exist, set the value
            sessionStorage.setItem("city_select", destination);
            receiptInput.value = receiptNumber;
        }
    })
    .catch(error => {
        console.error('Error checking receipt number:', error);
    });
}

function generateRandomNumber(digits) {
    const min = Math.pow(10, digits - 1);
    const max = Math.pow(10, digits) - 1;
    return Math.floor(Math.random() * (max - min + 1)) + min;
}

// Initial call
updateReceiptNumber();
  

  // Handle shipper and consignee contact based on checkbox
  const shipperContactInput = document.getElementById("shipper-contact");
  const noNumberCheckbox = document.getElementById("no-number-checkbox");
  const consigneeContactInput = document.getElementById("consignee-contact");
  const noNumberConsigneeCheckbox = document.getElementById("no-number-consignee-checkbox");

  if (noNumberCheckbox) {
    noNumberCheckbox.addEventListener("change", () => {
      if (noNumberCheckbox.checked) {
        shipperContactInput.value = "-";
        shipperContactInput.disabled = true;
      } else {
        shipperContactInput.value = "";
        shipperContactInput.disabled = false;
      }
    });
  }

  if (noNumberConsigneeCheckbox) {
    noNumberConsigneeCheckbox.addEventListener("change", () => {
      if (noNumberConsigneeCheckbox.checked) {
        consigneeContactInput.value = "-";
        consigneeContactInput.disabled = true;
      } else {
        consigneeContactInput.value = "";
        consigneeContactInput.disabled = false;
      }
    });
  }

  // Save the selected date in sessionStorage
  const date_element = document.getElementById("date");
  if (date_element) {
    date_element.addEventListener("change", () => {
      sessionStorage.setItem("date_select", date_element.value);
    });
  }
});
