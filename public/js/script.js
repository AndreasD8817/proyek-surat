// JavaScript untuk interaktivitas tambahan
document.addEventListener("DOMContentLoaded", function () {
  // Fungsi untuk mengaktifkan/menonaktifkan input berdasarkan checkbox
  const handleCheckboxToggle = (checkboxId, inputSelector) => {
    const checkbox = document.getElementById(checkboxId);
    if (checkbox) {
      const featureBox = checkbox.closest(".super-admin-feature");
      const inputField = featureBox.querySelector(inputSelector);

      checkbox.addEventListener("change", function () {
        if (this.checked) {
          inputField.removeAttribute("disabled");
          inputField.focus();
        } else {
          inputField.setAttribute("disabled", "disabled");
          inputField.value = "";
        }
      });
    }
  };

  // Terapkan fungsi untuk kedua fitur super-admin
  handleCheckboxToggle("isManual", 'input[type="number"]:nth-of-type(1)');
  handleCheckboxToggle("isSisipan", 'input[type="number"]:nth-of-type(2)');
});
