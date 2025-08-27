const form = document.getElementById("tripForm");
const countryCodeSelect = document.getElementById("countryCode");
const phoneInput = document.getElementById("phone");

// Set default code
function setCode() {
  phoneInput.value = countryCodeSelect.value + " ";
  setCaretToEnd();
}

// Keep cursor at the end
function setCaretToEnd() {
  const val = phoneInput.value;
  phoneInput.setSelectionRange(val.length, val.length);
}

// Change event
countryCodeSelect.addEventListener("change", () => {
  setCode();
});

// Prevent code removal
phoneInput.addEventListener("input", () => {
  if (!phoneInput.value.startsWith(countryCodeSelect.value + " ")) {
    phoneInput.value = countryCodeSelect.value + " ";
  }
  const codeLength = (countryCodeSelect.value + " ").length;
  let beforeCode = phoneInput.value.slice(0, codeLength);
  let afterCode = phoneInput.value.slice(codeLength).replace(/[^0-9]/g, "");
  phoneInput.value = beforeCode + afterCode;
  setCaretToEnd();
});

// Set code on load
setCode();
