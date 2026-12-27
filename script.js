// No new IDs or classes are needed in index.html.
// Error messages are created and styled by this script.

$(document).ready(function () {

    // Vanilla JavaScript: get the form
    const form = document.getElementById("registrationForm");

    // Turn off the browser's pop-ups so our own messages appear
    form.noValidate = true;

    // All required fields except the gender radio buttons
    const fields = $("#registrationForm").find("input:not([type='radio']), select, textarea");

    // Show a message below a field
    function showError(field, message) {
        clearError(field);

        $("<small></small>")
            .addClass("error-message")
            .text(message)
            .attr("role", "alert")
            .css({ color: "#c62828", marginTop: "4px" })
            .appendTo($(field).closest(".form-group"));

        $(field).attr("aria-invalid", "true").css("border-color", "#c62828");
    }

    // Remove the message from a field
    function clearError(field) {
        $(field).closest(".form-group").find(".error-message").remove();
        $(field).removeAttr("aria-invalid").css("border-color", "");
    }

    // Check one field and return true if it is valid
    function validateField(field) {
        const value = field.value.trim();
        const label = $("label[for='" + field.id + "']").text();

        // Letters typed into a number box, or an incomplete date
        if (field.validity.badInput) {
            showError(field, "Enter a valid " + label + ".");
            return false;
        }

        if (value === "") {
            showError(field, label + " is required.");
            return false;
        }

        if (field.id === "email") {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailPattern.test(value)) {
                showError(field, "Enter a valid email address.");
                return false;
            }
        }

        if (field.id === "mobile") {
            const mobilePattern = /^[6-9][0-9]{9}$/;
        if (!mobilePattern.test(value)) {
                showError(field, "Mobile number must contain exactly 10 digits.");
                return false;
            }
        } else if (!field.validity.valid) {
            // Other rules from the HTML (pattern, min, max)
            showError(field, field.title || "Enter a valid " + label + ".");
            return false;
        }

        // Minimum length, ignoring extra spaces
        if (field.minLength > 0 && value.length < field.minLength) {
            showError(field, label + " must have at least " + field.minLength + " characters.");
            return false;
        }

        clearError(field);
        return true;
    }

    // Check that one gender option is selected
    function validateGender() {
        const radio = document.getElementById("male");

        if ($("input[name='gender']:checked").length === 0) {
            showError(radio, "Please select your gender.");
            return false;
        }

        clearError(radio);
        return true;
    }

    // jQuery: remove a message when the user corrects the field
    fields.on("input change", function () {
        clearError(this);
    });

    $("input[name='gender']").on("change", function () {
        clearError(this);
    });

    // Vanilla JavaScript: validate on submit
    form.addEventListener("submit", function (event) {
        let isValid = true;

        fields.each(function () {
            // Remove extra spaces before sending (number boxes are left as typed)
            if (this.type !== "number") {
                this.value = this.value.trim();
            }

            if (!validateField(this)) {
                isValid = false;
            }
        });

        if (!validateGender()) {
            isValid = false;
        }

        if (!isValid) {
            // Stop submission and go to the first invalid field
            event.preventDefault();
            $("[aria-invalid='true']").first().trigger("focus");
        }

        // If everything is valid, the form goes to process.php
    });
});