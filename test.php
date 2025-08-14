<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phone Input with Flags</title>
    <!-- Include country-select CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/country-select-js/3.1.2/css/countrySelect.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/country-select-js/3.1.2/css/flags.min.css" />
    <style>
        .form-container {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #f9f9f9;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Phone Input with Flags</h2>
        <form id="phone-form">
            <input type="text" id="country" placeholder="Select country" required>
            <input type="tel" id="phone" placeholder="Phone number" required>
            <button type="submit">Submit</button>
        </form>
    </div>

    <!-- Include country-select JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/country-select-js/3.1.2/js/countrySelect.min.js"></script>
    <script>
        // Initialize the country-select library
        const countryInput = document.querySelector("#country");
        const phoneInput = document.querySelector("#phone");

        // Apply the country select functionality
        $(countryInput).countrySelect({
            preferredCountries: ["us", "gb", "ke"], // Add preferred countries
        });

        document.querySelector("#phone-form").addEventListener("submit", (e) => {
            e.preventDefault();

            // Get the selected country and phone number
            const selectedCountry = $(countryInput).countrySelect("getSelectedCountryData");
            const phoneNumber = phoneInput.value;

            if (!phoneNumber) {
                alert("Please enter a valid phone number.");
                return;
            }

            alert(`Country: ${selectedCountry.name}, Code: +${selectedCountry.dialCode}, Phone: ${phoneNumber}`);
        });
    </script>
</body>
</html>