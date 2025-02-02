<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Device Form</title>
    <script>
        function toggleFields() {
            const deviceType = document.getElementById('deviceType').value;
            const allFields = document.querySelectorAll('.input-field');
            const laptopFields = ['keyboardBrand', 'mouseBrand', 'monitor'];
            const projectorPrinterFields = ['hostname', 'macAddress', 'operatingSystem', 'processor', 'productKey', 'keyboardBrand', 'mouseBrand', 'storage', 'ram', 'monitor'];

            allFields.forEach(field => {
                field.style.display = 'block'; // Show all fields by default
            });

            if (deviceType === 'laptop') {
                laptopFields.forEach(field => {
                    document.getElementById(field).parentElement.style.display = 'none'; // Hide both label and input
                });
            } else if (deviceType === 'projector' || deviceType === 'printer') {
                projectorPrinterFields.forEach(field => {
                    document.getElementById(field).parentElement.style.display = 'none'; // Hide both label and input
                });
            }
        }
    </script>
</head>
<body>
    <form method="POST" action="process_form.php">
        <label for="deviceType">Select Device Type:</label>
        <select id="deviceType" name="deviceType" onchange="toggleFields()">
            <option value="desktop">Desktop</option>
            <option value="laptop">Laptop</option>
            <option value="projector">Projector</option>
            <option value="printer">Printer</option>
        </select>

        <div class="input-field">
            <label for="brand">Brand:</label>
            <input type="text" id="brand" name="brand" required>
        </div>

        <div class="input-field">
            <label for="model">Model:</label>
            <input type="text" id="model" name="model" required>
        </div>

        <div class="input-field">
            <label for="serial">Serial:</label>
            <input type="text" id="serial" name="serial" required>
        </div>

        <div class="input-field">
            <label for="macAddress">MAC Address:</label>
            <input type="text" id="macAddress" name="macAddress">
        </div>

        <div class="input-field">
            <label for="hostname">Hostname:</label>
            <input type="text" id="hostname" name="hostname">
        </div>

        <div class="input-field">
            <label for="location">Location:</label>
            <input type="text" id="location" name="location" required>
        </div>

        <div class="input-field">
            <label for="deviceDetails">Device Details:</label>
            <textarea id="deviceDetails" name="deviceDetails"></textarea>
        </div>

        <div class="input-field">
            <label for="operatingSystem">Operating System:</label>
            <input type="text" id="operatingSystem" name="operatingSystem">
        </div>

        <div class="input-field">
            <label for="productKey">Product Key:</label>
            <input type="text" id="productKey" name="productKey">
        </div>

        <div class="input-field">
            <label for="status">Status:</label>
            <input type="text" id="status" name="status" required>
        </div>

        <div class="input-field">
            <label for="deviceRemarks">Device Remarks:</label>
            <textarea id="deviceRemarks" name="deviceRemarks"></textarea>
        </div>

        <div class="input-field">
            <label for="processor">Processor:</label>
            <input type="text" id="processor" name="processor">
        </div>

        <div class="input-field">
            <label for="keyboardBrand">Keyboard Brand:</label>
            <input type="text" id="keyboardBrand" name="keyboardBrand">
        </div>

        <div class="input-field">
            <label for="mouseBrand">Mouse Brand:</label>
            <input type="text" id="mouseBrand" name="mouseBrand">
        </div>

        <div class="input-field">
            <label for="ram">RAM:</label>
            <input type="text" id="ram" name="ram">
        </div>

        <div class="input-field">
            <label for="storage">Storage:</label>
            <input type="text" id="storage" name="storage">
        </div>

        <div class="input-field">
            <label for="monitor">Monitor:</label>
            <input type="text" id="monitor" name="monitor">
        </div>

        <div class="input-field">
            <label for="pricePerUnit">Price per Unit:</label>
            <input type="text" id="pricePerUnit" name="pricePerUnit" required>
        </div>

        <div class="input-field">
            <label for="supplier">Supplier:</label>
            <input type="text" id="supplier" name="supplier" required>
        </div>

        <div class="input-field">
            <label for="dateOfPurchase">Date of Purchase:</label>
            <input type="date" id="dateOfPurchase" name="dateOfPurchase" required>
        </div>

        <div class="input-field">
            <label for="warranty">Warranty:</label>
            <input type="text" id="warranty" name="warranty">
        </div>

        <button type="submit">Submit</button>
    </form>
</body>
</html>
