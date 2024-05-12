<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Input Field Disable Event</title>
  <style>
    /* Styles for the modal */
    .modal {
      display: none;
      position: fixed;
      z-index: 1;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.4);
    }

    .modal-content {
      background-color: #fefefe;
      margin: 10% auto;
      padding: 20px;
      border: 1px solid #888;
      width: 50%;
      text-align: center; /* Center the buttons */
    }

    .modal-buttons {
      display: flex;
      justify-content: center; /* Center the buttons horizontally */
      margin-top: 20px;
    }

    .modal-buttons button {
      padding: 10px 20px;
      margin: 0 10px; /* Add margin between buttons */
    }
  </style>
</head>
<body>

<form id="my-form">
  <label for="inputField">Input Field:</label>
  <input type="text" id="inputField">
  <button id="disableBtn">Disable Input Field</button>
</form>

<div id="myModal" class="modal">
  <div class="modal-content">
    <p>Security problem detected. Do you want to reload the page?</p>
    <div class="modal-buttons">
      <button id="reloadBtn">Reload</button>
      <button id="skipBtn">Skip</button>
    </div>
  </div>
</div>

<script>
  // Get the input field, disable button, and modal
  const inputField = document.getElementById('inputField');
  const disableBtn = document.getElementById('disableBtn');
  const modal = document.getElementById('myModal');
  const reloadBtn = document.getElementById('reloadBtn');
  const skipBtn = document.getElementById('skipBtn');

  // Add event listener to the disable button
  disableBtn.addEventListener('click', function(event) {
    // Prevent form submission
    event.preventDefault();
    // Disable the input field
    inputField.disabled = true;
    // Display the modal
    modal.style.display = 'block';
  });

  // Reload the page when reload button is clicked
  reloadBtn.addEventListener('click', function() {
    location.reload();
  });

  // Close the modal and stay on the same page when skip button is clicked
  skipBtn.addEventListener('click', function() {
    modal.style.display = 'none';
  });

  // Close the modal if user clicks outside of it
  window.addEventListener('click', function(event) {
    if (event.target == modal) {
      modal.style.display = 'none';
    }
  });

</script>

</body>
</html>
