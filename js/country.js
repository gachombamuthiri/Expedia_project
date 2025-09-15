$(document).ready(function () {
    // Cache elements
    const countrymodal       = $("#countrydetailsmodal"),
        addnewcountrybutton  = $("#addnewcountry"),
        countryidfield       = $("#countryid"),
        countrynamefield     = $("#countryname"),
        savecountrybutton    = $("#savecountry"),
        notifications        = $("#notifications"),
        countiestable        = $("#countriestable"),
        countrynotifications = $("#countrynotifications");

    // Load existing countries on page load
    loadCountries();

    // Show modal when clicking "Add New Country"
    addnewcountrybutton.on("click", function () {
        countryidfield.val(0); // reset ID
        countrynamefield.val(""); // reset name
        notifications.html(""); // clear modal messages
        countrymodal.modal("show");
    });

    // Save country (new or update)
    savecountrybutton.on("click", function () {
        const countryname = countrynamefield.val().trim(),
            countryid = countryidfield.val();

        if (countryname === "") {
            notifications.html("<div class='alert alert-primary'>Please enter country name</div>");
            countrynamefield.focus();
            return;
        }

        $.post(
            "controllers/countryoperations.php",
            {
                savecountry: true,
                countryid: countryid,
                countryname: countryname,
            },
            function (data) {
                if (isJSON(data)) {
                    data = JSON.parse(data);

                    if (data.status === "success") {
                        notifications.html("<div class='alert alert-success'>Country has been saved successfully</div>");
                        countrynamefield.val("");
                        loadCountries();
                    } else if (data.status === "exists") {
                        notifications.html("<div class='alert alert-info'>Country already exists in the system</div>");
                    } else {
                        notifications.html(`<div class='alert alert-danger'>Error: ${data.message}</div>`);
                    }
                } else {
                    notifications.html(`<div class='alert alert-danger'>Unexpected error: ${data}</div>`);
                }
            }
        ).fail(function (xhr) {
            notifications.html(`<div class='alert alert-danger'>Request failed: ${xhr.responseText}</div>`);
        });
    });

    // Clear error/info message when typing
    countrynamefield.on("input", function () {
        notifications.html("");
    });

    // Utility: check if valid JSON
    function isJSON(str) {
        try {
            JSON.parse(str);
            return true;
        } catch {
            return false;
        }
    }

    // Fetch countries and build the table
    function loadCountries() {
        $.getJSON(
            "controllers/countryoperations.php",
            { getcountries: true }
        ).done(function (data) {
            let rows = "";
            data.forEach(function (country, i) {
                rows += `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${country.countryname}</td>
                        <td>${country.cities}</td>
                        <td>${country.airports}</td>
                        <td>${country.airlines}</td>
                        <td>
                            <a href='#' class='editcountry' data-id='${country.id}' data-name='${country.countryname}'>
                                <i class='fas fa-edit fa-lg'></i>
                            </a>
                        </td>
                    </tr>`;
            });
            countiestable.find("tbody").html(rows);
        }).fail(function (xhr) {
            countrynotifications.html(`<div class='alert alert-danger'>${xhr.responseText}</div>`);
        });
    }

    // Handle edit click
    $(document).on("click", ".editcountry", function (e) {
        e.preventDefault();
        const id = $(this).data("id"),
            name = $(this).data("name");

        countryidfield.val(id);
        countrynamefield.val(name);
        notifications.html(""); // clear modal notifications
        countrymodal.modal("show");
    });
});
