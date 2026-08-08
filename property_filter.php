<?php
require "includes/database_connect.php";

$city_name = isset($_POST["city"]) ? $_POST["city"] : "";
$gender = isset($_POST["gender"]) ? $_POST["gender"] : "";
$budget = isset($_POST["budget"]) ? intval($_POST["budget"]) : 0;

$sql = "SELECT * FROM cities WHERE name = '" . mysqli_real_escape_string($conn, $city_name) . "'";
$result = mysqli_query($conn, $sql);

$city = mysqli_fetch_assoc($result);

if (!$city) {
    echo '<div class="no-property-container"><p>No PG to list</p></div>';
    exit;
}

$city_id = $city["id"];

$sql = "SELECT * FROM properties WHERE city_id = $city_id";

if ($gender != "" && $gender != "all") {
    $gender = mysqli_real_escape_string($conn, $gender);
    $sql .= " AND gender = '$gender'";
}

if ($budget > 0) {
    $sql .= " AND rent <= $budget";
}

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo '<div class="no-property-container"><p>Something went wrong!</p></div>';
    exit;
}

$properties = mysqli_fetch_all($result, MYSQLI_ASSOC);

foreach ($properties as $property) {

    $property_images = glob("img/properties/" . $property["id"] . "/*");

    $image = !empty($property_images)
        ? $property_images[0]
        : "img/logo.png";

    $total_rating =
        (
            $property["rating_clean"] +
            $property["rating_food"] +
            $property["rating_safety"]
        ) / 3;

    $total_rating = round($total_rating, 1);
?>

<div class="property-card property-id-<?= $property["id"] ?> row">

    <div class="image-container col-md-4">
        <img src="<?= $image ?>" />
    </div>

    <div class="content-container col-md-8">

        <div class="row no-gutters justify-content-between">

            <div class="star-container" title="<?= $total_rating ?>">

                <?php
                $rating = $total_rating;

                for ($i = 0; $i < 5; $i++) {

                    if ($rating >= $i + 0.8) {
                ?>
                        <i class="fas fa-star"></i>
                <?php
                    } elseif ($rating >= $i + 0.3) {
                ?>
                        <i class="fas fa-star-half-alt"></i>
                <?php
                    } else {
                ?>
                        <i class="far fa-star"></i>
                <?php
                    }
                }
                ?>

            </div>

        </div>

        <div class="detail-container">

            <div class="property-name">
                <?= $property["name"] ?>
            </div>

            <div class="property-address">
                <?= $property["address"] ?>
            </div>

            <div class="property-gender">

                <?php if ($property["gender"] == "male") { ?>

                    <img src="img/male.png" />

                <?php } elseif ($property["gender"] == "female") { ?>

                    <img src="img/female.png" />

                <?php } else { ?>

                    <img src="img/unisex.png" />

                <?php } ?>

            </div>

        </div>

        <div class="row no-gutters">

            <div class="rent-container col-6">

                <div class="rent">
                    ₹ <?= number_format($property["rent"]) ?>/-
                </div>

                <div class="rent-unit">
                    per month
                </div>

            </div>

            <div class="button-container col-6">

                <a
                    href="property_detail.php?property_id=<?= $property["id"] ?>"
                    class="btn btn-primary">
                    View
                </a>

            </div>

        </div>

    </div>

</div>

<?php
}

if (count($properties) == 0) {
?>

<div class="no-property-container">
    <p>No PG to list</p>
</div>

<?php
}
?>