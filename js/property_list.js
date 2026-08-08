$(document).ready(function () {
    $(document).on("click", ".is-interested-image", function () {
        var icon = $(this);
        var propertyId = icon.attr("property_id");

        $("#loading").show();
        $.post("api/toggle_interested.php", { property_id: propertyId })
            .done(function (response) {
                if (!response.status) {
                    alert(response.message || "Unable to update shortlist.");
                    return;
                }

                icon.toggleClass("fas", response.is_interested);
                icon.toggleClass("far", !response.is_interested);
                icon.closest(".interested-container").find(".interested-user-count").text(response.interested_count);
            })
            .fail(function (xhr) {
                var response = xhr.responseJSON;
                alert(response && response.message ? response.message : "Please log in to shortlist a property.");
            })
            .always(function () { $("#loading").hide(); });
    });
});

function applyPropertyFilters(filters) {
    var cityId = document.getElementById("property-list").dataset.cityId;
    var query = new URLSearchParams({ city_id: cityId, gender: filters.gender, budget: filters.budget });
    $("#loading").show();

    fetch("api/filter_properties.php?" + query.toString())
        .then(function (response) { return response.json(); })
        .then(function (response) {
            if (!response.status) throw new Error(response.message);
            var visibleIds = response.property_ids.map(String);
            $(".property-card").each(function () {
                $(this).toggle(visibleIds.includes(this.dataset.propertyId));
            });
            $("#no-filter-results").remove();
            if (visibleIds.length === 0) {
                $("#property-list").append('<div id="no-filter-results" class="no-property-container"><p>No PG matches these filters.</p></div>');
            }
        })
        .catch(function (error) { alert(error.message || "Unable to apply filters."); })
        .finally(function () { $("#loading").hide(); });
}

function PropertyFilterPanel() {
    var state = React.useState("");
    var gender = state[0];
    var setGender = state[1];
    var budgetState = React.useState("");
    var budget = budgetState[0];
    var setBudget = budgetState[1];
    var element = React.createElement;

    return element("div", null,
        element("h5", null, "Gender"),
        element("select", { className: "form-control mb-3", value: gender, onChange: function (event) { setGender(event.target.value); } },
            element("option", { value: "" }, "All genders"),
            element("option", { value: "male" }, "Male"),
            element("option", { value: "female" }, "Female"),
            element("option", { value: "unisex" }, "Unisex")),
        element("h5", null, "Maximum monthly rent"),
        element("select", { className: "form-control", value: budget, onChange: function (event) { setBudget(event.target.value); } },
            element("option", { value: "" }, "Any budget"),
            element("option", { value: "5000" }, "Up to ₹5,000"),
            element("option", { value: "10000" }, "Up to ₹10,000"),
            element("option", { value: "15000" }, "Up to ₹15,000")),
        element("div", { className: "modal-footer px-0 mt-3" },
            element("button", { className: "btn btn-success", onClick: function () { applyPropertyFilters({ gender: gender, budget: budget }); $("#filter-modal").modal("hide"); } }, "Apply filters")));
}

var filterRoot = document.getElementById("property-filter-root");
if (filterRoot && window.React && window.ReactDOM) {
    ReactDOM.createRoot(filterRoot).render(React.createElement(PropertyFilterPanel));
}
